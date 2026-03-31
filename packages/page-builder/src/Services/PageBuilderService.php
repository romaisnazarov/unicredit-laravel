<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services;

use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Psr\SimpleCache\InvalidArgumentException;
use Tech\MainKernel\Jobs\Search\SearchDeleteJob;
use Tech\MainKernel\Jobs\Sitemap\UpdateSitemapFileJob;
use Tech\Model\Action\Services\ModelCloner;
use Tech\MainKernel\Traits\Cachable;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Repositories\Pages\PageBuilderRepository;
use Str;
use Tech\Page\Builder\Repositories\SeoSettingRepository;
use Throwable;

final readonly class PageBuilderService
{
    use Cachable;

    public const string CACHE_KEY = 'page_builder';
    public const int CACHE_TTL = 60 * 60 * 24;

    public function __construct(
        protected PageBuilderRepository $pageBuilderRepository,
        protected ModelCloner           $modelCloner,
        protected Connection            $connection,
        protected SeoSettingRepository  $seoSettingRepository,
    ) {
    }

    public function getNodesFromLeaf(string $id): ?Collection
    {
        $mainLeaf = $this->pageBuilderRepository->findNodesFromLeaf($id);
        if (empty($mainLeaf)) {
            return null;
        }

        $first = reset($mainLeaf);
        $ids = explode(',', $first->path);
        $pages = $this->pageBuilderRepository->getById($ids);

        if ($pages->isEmpty()) {
            return null;
        }
        $pages = $pages->keyBy('id');

        $leafs = collect();

        foreach ($ids as $currentId) {
            $leafs->add($pages->get($currentId));
        }

        return $leafs;
    }

    public function findById(string $id): ?PageBuilder
    {
        return $this->pageBuilderRepository->findFirstById($id);
    }

    public function findVersionById(string $id): ?PageBuilder
    {
        return $this->pageBuilderRepository->findFirstVersionById($id);
    }

    public function findByIdCached(string $id, string $locale): ?PageBuilder
    {
        $key = implode('_', [$locale, self::CACHE_KEY, $id]);

        return $this->withCacheByKey(
            key: $key,
            tags: [self::CACHE_KEY],
            ttl: self::CACHE_TTL
        )->findById($id);
    }

    public function getMapForRouteName(): array
    {
        try {
            return $this->pageBuilderRepository->getActiveForRouteName()->pluck('route_name', 'id')->toArray();
        } catch (QueryException) {
            return [];
        }
    }

    /**
     * @return array<string, string>
     */
    public function getPathToRoutes(): array
    {
        try {
            $tree = $this->pageBuilderRepository->getTree();
        } catch (QueryException) {
            return [];
        }

        $path = [];

        $traverse = static function ($pages, $prefix = []) use (&$traverse, &$path): void {
            foreach ($pages as $page) {
                if (!empty($prefix)) {
                    $path[$page->id] = $prefix;
                }
                $path[$page->id][] = $page->url_pattern;
                if ($page->children->isNotEmpty()) {
                    $traverse($page->children, $path[$page->id]);
                }
                if ($page->active === false && $page->seoSetting?->redirect_page_builder_id === null) {
                    unset($path[$page->id]);
                }
            }
        };

        $traverse($tree);

        return array_filter(array_map(static fn ($c) => preg_replace('|(/+)|s', '/', str_replace('#', '/', sprintf('/%s/', implode('/', $c)))), $path));
    }

    public function getPathByPageId(?string $id): ?string
    {
        if (!$id) {
            return null;
        }

        $routes = $this->getPathToRoutes();
        return $routes[$id] ?? null;
    }

    /**
     * @throws InvalidArgumentException
     */
    public function getMapForRouteNameCached(): array
    {
        $key = self::CACHE_KEY.'_map_route_name';

        return $this->withCacheByKey(
            key: $key,
            tags: [self::CACHE_KEY],
            ttl: self::CACHE_TTL
        )->getMapForRouteName();
    }

    /**
     * @return array<string, string>
     *
     * @throws InvalidArgumentException
     */
    public function getPathToRoutesCached(): array
    {
        $key = self::CACHE_KEY.'_path_to_routes';

        return $this->withCacheByKey(
            key: $key,
            tags: [self::CACHE_KEY],
            ttl: self::CACHE_TTL
        )->getPathToRoutes();
    }

    /**
     * @return array<string, string>
     */
    public function getLinks(): array
    {
        try {
            $tree = $this->pageBuilderRepository->getTreeWithTranslations();
        } catch (QueryException) {
            return [];
        }

        $links = [];

        $traverse = static function ($pages, $prefix = []) use (&$links, &$traverse): void {
            /** @var PageBuilder $page */
            foreach ($pages as $page) {
                if (!empty($prefix)) {
                    if ($prefix === '/') {
                        $currentPageUrlPattern = $prefix.$page->url_pattern;
                    } else {
                        $currentPageUrlPattern = $prefix.'/'.$page->url_pattern;
                    }
                } else {
                    $currentPageUrlPattern = $page->url_pattern;

                    if ($currentPageUrlPattern === '#') {
                        $currentPageUrlPattern = '/';
                    }

                    if (!str_starts_with($currentPageUrlPattern, '/')) {
                        $currentPageUrlPattern = '/'.$currentPageUrlPattern;
                    }
                }

                if ($page->tod) {
                    $links[$currentPageUrlPattern] = $page->tod->title;
                }

                if ($page->children->isNotEmpty()) {
                    $traverse($page->children, $currentPageUrlPattern);
                }

                if ($page->active === false) {
                    unset($links[$currentPageUrlPattern]);
                }
            }
        };

        $traverse($tree);

        return $links;
    }

    /**
     * @throws InvalidArgumentException
     */
    public function getTreeForPlatform(): \My\Module\Nestedset\Collection
    {
        $locale = app()->getLocale();
        $path = $this->withCache()->getPathToRoutes();

        $items = $this->pageBuilderRepository->getForPlatform($locale);
        $items->map(static function (PageBuilder $item) use ($path) {
            $item->setAttribute('url', $path[$item->getKey()] ?? null);
            $item->setAttribute('edit_url', route('platform.systems.pages.main', $item->getKey()));
            return $item;
        });
        return $items->toTree();
    }

    /**
     * @throws Throwable
     */
    public function moveNodeTree(string $id, ?string $parentId = null): bool
    {
        return $this->connection->transaction(function () use ($id, $parentId) {
            $items = $this->pageBuilderRepository->findByIdWithLockForUpdate(array_filter([$id, $parentId]))->keyBy('id');

            /**
             * @var $node ?PageBuilder
             * @var $parent ?PageBuilder
             * */
            $node = $items[$id] ?? null;
            $parent = $items[$parentId] ?? null;

            if ($node === null) {
                return false;
            }

            if ($parent === null && is_string($parentId)) {
                return false;
            }

            if ($parent === null) {
                return $this->pageBuilderRepository->saveAsRoot($node);
            }

            return $this->pageBuilderRepository->addParent($node, $parent);
        }, 2);
    }

    /**
     * @throws Throwable
     */
    public function makeVersion(string $id, array $data): ?PageBuilder
    {
        return $this->connection->transaction(function () use ($id, $data) {
            $items = $this->pageBuilderRepository->findByIdWithLockForUpdate([$id]);
            if ($items->isEmpty()) {
                return null;
            }
            /**
             * @var $item PageBuilder
             * */
            $item = $items->first();

            // Проверка: нельзя создавать версию от версии
            if ($item->checkIsVersion()) {
                return null;
            }

            $cloneId = Str::uuid()->toString();
            unset($data['route_name'], $data['publishSchedule']);

            // Получаем чистый route_name (без префиксов версий)
            $cleanRouteName = $this->getCleanRouteName($item->getAttribute('route_name'));

            // Сохраняем parent_id, так как replicate() по умолчанию его исключает
            $parentId = $item->getAttribute('parent_id');

            return $this->modelCloner->deepClone($item, [
                'id' => $cloneId,
                'is_draft_version' => true,
                'copy_id' => $item->getKey(),
                'parent_id' => $parentId,
                'route_name' => sprintf('%s|%s', $cloneId, $cleanRouteName),
                $item->getLftName() => $item->getAttribute($item->getLftName()),
                $item->getRgtName() => $item->getAttribute($item->getRgtName()),
                ...$data,
                'version_data' => $this->getVersionData($item)
            ]);
        });
    }

    /**
     * @throws Throwable
     *                   TODO: проверить реализацию и убрать комменты
     */
    public function swap(string $pageCopyId, string $pageId, ?string $author = null): bool
    {
        return $this->connection->transaction(function () use ($pageCopyId, $pageId, $author) {
            $mapSwapPages = $this->pageBuilderRepository->findByIdWithLockForUpdate([$pageCopyId, $pageId])->keyBy('id');

            /**
             * @var PageBuilder $copyPage
             * @var PageBuilder $mainPage
             * */
            $copyPage = $mapSwapPages->get($pageCopyId);
            $mainPage = $mapSwapPages->get($pageId);

            if ($copyPage === null || $mainPage === null) {
                return false;
            }

            // Проверка валидности: copyPage должна быть версией mainPage
            $expectedCopyId = $mainPage->getKey();
            if ($copyPage->copy_id !== $expectedCopyId || !$copyPage->is_draft_version) {
                return false;
            }

            $versions = $this->pageBuilderRepository->getVersionsById($pageId)->except($pageCopyId);

            // Получаем дочерние страницы основной страницы
            $childrenMainPage = $this->pageBuilderRepository->getByParentIdWithoutRelations($mainPage->getKey());

            // Получаем дочерние страницы версии (если есть)
            $childrenCopyPage = $this->pageBuilderRepository->getByParentIdWithoutRelations($copyPage->getKey());

            // Валидация version_data
            if (!$this->pageBuilderRepository->isValidVersionData($mainPage->version_data)) {
                $versionData = $this->getVersionData($mainPage, 1.0, author: $author);
            } else {
                $versionData = $mainPage->version_data;
            }

            $mainPosition = ['_lft' => $mainPage->getLft(), '_rgt' => $mainPage->getRgt()];

            // Получаем чистый route_name для основной страницы
            $cleanMainRouteName = $this->getCleanRouteName($mainPage->getAttribute('route_name'));

            $mainPage->forceFill([
                'route_name' => sprintf('%s|%s', $mainPage->getKey(), $cleanMainRouteName),
                'copy_id' => $copyPage->getKey(),
                'is_draft_version' => true,
                'version_data' => $versionData,
                '_lft' => $copyPage->getAttribute('_lft'),
                '_rgt' => $copyPage->getAttribute('_rgt'),
            ]);

            // Получаем чистый route_name для версии (без префикса)
            $cleanCopyRouteName = $this->getCleanRouteName($copyPage->getAttribute('route_name'));

            $copyPage->forceFill([
                'route_name' => $cleanCopyRouteName,
                'copy_id' => null,
                'is_draft_version' => false,
                ...$mainPosition
            ]);

            // Обновляем другие версии без обновления updated_at
            // Используем прямой SQL-запрос, чтобы не трогать updated_at у версий, которые не изменились реально
            foreach ($versions as $version) {
                /** @var PageBuilder $version */
                // Обновляем версию без обновления updated_at через прямой SQL-запрос
                $routeName = sprintf('%s|%s', $version->getKey(), $cleanCopyRouteName);
                $updated = DB::table($this->pageBuilderRepository->getModel()->getTable())
                    ->where('id', $version->getKey())
                    ->update([
                        'route_name' => $routeName,
                        'copy_id' => $copyPage->getKey(),
                    ]);

                if ($updated !== 1) {
                    $this->connection->rollBack();
                    return false;
                }
            }

            // mainPage становится версией - не обновляем updated_at, так как она не изменилась реально
            // copyPage становится основной страницей - обновляем updated_at, так как это реальное изменение
            if (!$mainPage->saveQuietly() || !$copyPage->save()) {
                $this->connection->rollBack();
                return false;
            }

            SearchDeleteJob::dispatch($mainPage);

            // Перемещаем дочерние страницы основной страницы к новой основной странице
            $childrenMainPage->each(function (PageBuilder $page) use ($copyPage): void {
                $this->pageBuilderRepository->addParent($page, $copyPage);
            });

            // Перемещаем дочерние страницы версии к новой основной странице
            $childrenCopyPage->each(function (PageBuilder $page) use ($copyPage): void {
                $this->pageBuilderRepository->addParent($page, $copyPage);
            });

            dispatch(new UpdateSitemapFileJob())->afterCommit();
            return true;
        }, 2);
    }

    public function getRedirectPage(PageBuilder $page): PageBuilder|null
    {
        $redirectPage = null;

        $pageSeoSetting = $this->seoSettingRepository->getFirstByPageId($page->id);

        if ($pageSeoSetting) {
            $targetPage = $pageSeoSetting->redirectPageBuilder()->first();

            if ($pageSeoSetting->redirect && $targetPage) {
                $redirectPage = $this->withCache()->findById($targetPage->id);
            }
        }

        return $redirectPage;
    }

    public function getVersionData(PageBuilder $page, ?float $version = null, ?string $title = null, ?string $description = null, ?string $author = null): array
    {
        $version = $version ?? $this->pageBuilderRepository->getPreviousVersion($page);

        if ($title === null) {
            $pageTitle = $page->getTitle() ?? '';
            $title = $pageTitle ? $pageTitle.' v.'.$version : 'v.'.$version;
        }

        if ($author === null) {
            $author = auth()->user()->name ?? auth()->user()->email ?? 'system';
        }

        return [
            'version' => $version,
            'title' => $title,
            'author' => $author,
            'description' => $description,
        ];
    }

    /**
     * Получить чистый route_name без префиксов версий
     * Формат route_name для версий: "versionId|originalRouteName"
     */
    private function getCleanRouteName(?string $routeName): string
    {
        if ($routeName === null) {
            return '';
        }

        // Если route_name содержит префикс версии (формат: "id|route_name")
        if (str_contains($routeName, '|')) {
            $parts = explode('|', $routeName, 2);
            // Возвращаем часть после первого "|"
            return $parts[1] ?? $routeName;
        }

        return $routeName;
    }

    public function getLinksForPageMenuMapping(?array $linksForMap)
    {
        return $this->pageBuilderRepository->getAll(['id', 'site_section_type_id'])
            ->loadMissing(['sectionType.translation_or_default'])
            ->map(static function ($item) use ($linksForMap) {
                $linksForMap = $linksForMap[$item->id] ?? null;
                $item->link = $linksForMap ? '/{locale}'.$linksForMap : null;

                return $item;
            })
            ->filter(static fn ($item) => !$item->checkIsVersion());
    }

    public function getPageOptionsForMenu($links)
    {
        return $links->mapWithKeys(static function ($item) {
            $pageTitle = $item->tod?->title ?? $item->id;
            $sectionTitle = $item->sectionType?->translation_or_default?->title ?? null;

            if ($sectionTitle) {
                $displayTitle = $pageTitle.' - '.$sectionTitle;
            } else {
                $displayTitle = $pageTitle;
            }

            return [$item->id => $displayTitle];
        });
    }
}
