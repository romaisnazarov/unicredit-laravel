<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Repositories\Pages;

use Database\Seeders\InitPageSeeder;
use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use My\Module\Nestedset\Collection as NsCollection;
use Tech\History\Repositories\Contracts\FireHistoryContract;
use Tech\Page\Builder\Enums\TechnicalPage;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageBuilderTranslation;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Services\PageBuilderService;
use Tech\Various\Content\Enums\Banners\BannerViewTemplate;
use Tech\Various\Content\Models\Banners\Banner;
use Tech\Various\Content\Views\BannerView;
use Throwable;

/**
 * @phpstan-import-type SeedDataWithTranslation from InitPageSeeder
 */
final class PageBuilderRepository implements FireHistoryContract
{
    public const string ENTITY_NAME = 'page_builder';

    public function __construct(
        private PageBuilder $model
    ) {
    }

    public function getActiveForRouteName(): Collection
    {
        return $this->model->query()
            ->select(['id', 'route_name', 'parent_id'])
            ->where('active', true)
            ->isNotVersion()
            ->get();
    }

    public function getByRouteName(string $routeName): PageBuilder
    {
        return $this->model->query()
            ->where('active', true)
            ->where('route_name', $routeName)
            ->isNotVersion()
            ->first();
    }

    /**
     * @return NsCollection<int, PageBuilder>
     */
    public function getTree(): NsCollection
    {
        return $this->model->query()
            ->with('seoSetting')
            ->select(['id', 'active', 'url_pattern', '_lft', '_rgt', 'parent_id'])
            ->isNotVersion()
            ->orderBy('created_at')
            ->get()
            ->toTree();
    }

    /**
     * Получить дерево страниц с переводами (для getLinks)
     * Оптимизация: загружает переводы сразу через eager loading, чтобы избежать N+1 проблемы
     *
     * @return NsCollection<int, PageBuilder>
     */
    public function getTreeWithTranslations(): NsCollection
    {
        return $this->model->query()
            ->with(['seoSetting', 'tod'])
            ->select(['id', 'active', 'url_pattern', '_lft', '_rgt', 'parent_id'])
            ->isNotVersion()
            ->orderBy('created_at')
            ->get()
            ->toTree();
    }


    public function getForPlatform(string $locale): \Illuminate\Support\Collection
    {
        return $this->model->query()
            ->with(['tod' => static function ($query) use ($locale): void {
                $query->select(['title', 'admin_title', 'page_builder_id', 'locale'])
                    ->selectRaw('CASE WHEN locale = \''.$locale.'\' THEN 1 when locale = \''.config('app.default_locale').'\' then 2 else 3 end s ');
            }])
            ->select(['id', 'active', 'url_pattern', '_lft', '_rgt', 'parent_id'])
            ->isNotVersion()
            ->orderBy('sort')
            ->get();
    }

    /**
     * @return Collection<int, PageBuilder>
     */
    public function getByParentIdWithoutRelations(string $parentId): Collection
    {
        return $this->model::query()->where('parent_id', $parentId)->get();
    }

    /**
     * @return Collection<int, PageBuilder>
     */
    public function getByParentId(?string $parentId = null): Collection
    {
        return $this->model::query()
            ->select(['id', 'active', 'url_pattern', '_lft', '_rgt', 'parent_id', 'created_at', 'updated_at', 'site_section_type_id'])
            ->with([
                'translation_or_default' => static function ($query): void {
                    $query->addSelect(['id', 'title', 'locale', 'page_builder_id']);
                },
                'sectionType' => static function ($query): void {
                    $query->with(['translation_or_default']);
                },
                'seoSetting'
            ])
            ->isNotVersion()
            ->where('parent_id', $parentId)->get();
    }

    public function getByCopyIdForPlatform(?string $id): LengthAwarePaginator
    {
        return $this->model::filters()
            ->select(['id', 'created_at', 'updated_at', 'version_data'])
            ->with('tod')
            ->ofVersion($id)
            ->defaultSort('created_at', 'desc')->paginate();
    }

    public function find(string $id): ?PageBuilder
    {
        return $this->model::query()->where('id', $id)->first();
    }

    public function findFirstById(string $id): ?PageBuilder
    {
        return $this->model::query()
            ->with(['translation_or_default', 'sectionType', 'seoSetting'])
            ->isNotVersion()
            ->where('id', $id)
            ->first();
    }

    public function findFirstVersionById(string $id): ?PageBuilder
    {
        return $this->model::query()
            ->with(['translation_or_default', 'sectionType', 'seoSetting'])
            ->version($id)
            ->first();
    }

    /**
     * @return LengthAwarePaginator<PageBuilder>
     */
    public function getPlatformPagination(): LengthAwarePaginator
    {
        return $this->model::query()
            ->with(['translation_or_default', 'sectionType', 'seoSetting'])
            ->isNotVersion()
            ->defaultSort('sort', 'asc')
            ->paginate();
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed>|null $translation
     *
     * @throws Throwable
     */
    public function saveFromPlatform(PageBuilder $model, array $data, array $translation = null, array $seoSetting, array $versionData, array $publishSchedule): PageBuilder
    {
        $service = app(PageBuilderService::class);
        return DB::transaction(static function () use ($model, $data, $translation, $seoSetting, $service, $publishSchedule) {
            if ($model->exists && !app()->environment('local', 'development')) {
                // Если модель является версией, используем её copy_id, иначе её собственный ID
                // Это гарантирует, что версия создается от правильной основной страницы
                if ($model->checkIsVersion()) {
                    $key = $model->copy_id;
                } else {
                    $key = $model->getKey();
                }

                if ($key === null) {
                    // Если copy_id null и это версия - это ошибка, сохраняем напрямую
                    $model->fill($data)->save();
                } else {
                    $newModel = $service->makeVersion($key, $data);
                    // Если версия не создалась, сохраняем исходную модель напрямую
                    if ($newModel === null) {
                        $model->fill($data)->save();
                    } else {
                        $model = $newModel;
                    }
                }
            } else {
                $model->fill($data)->save();
            }

            if ($translation !== null) {
                if ($model->translation) {
                    $model->translation()->update($translation);
                } else {
                    $model->translation()->create($translation);
                }
            }

            if ($seoSetting !== null) {
                if ($model->seoSetting) {
                    $model->seoSetting->update($seoSetting);
                } else {
                    $model->seoSetting()->create($seoSetting);
                }
            }

            if (!empty($publishSchedule)) {
                if ($model->publishSchedule) {
                    $model->publishSchedule->update($publishSchedule);
                } else {
                    $model->publishSchedule()->create($publishSchedule);
                }
            }

            return $model;
        }, 2);
    }

    public function saveVersionData(PageBuilder $model, array $data): bool
    {
        return $model->update(['version_data' => $data]);
    }

    public function getModel(): PageBuilder
    {
        return $this->model;
    }

    public function delete(string|Model $item): mixed
    {
        if ($item instanceof Model) {
            return $item->delete();
        }

        return $this->model::whereId($item)->delete();
    }

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function findRecordById(string $id): ?array
    {
        return $this->model::query()
            ->select(['id', 'active', 'sort', 'url_pattern', '_lft', '_rgt', 'parent_id', 'site_section_type_id', 'search_index', 'route_name'])
            ->with(['translation' => static function (HasOne|Relation $query): void {
                $query->select(['id', 'title', 'description', 'page_builder_id', 'locale', 'navigation_name']);
            }])
            ->where('id', $id)
            ->first()
            ?->toArray();
    }

    public function getAll(array $select = ['id']): Collection
    {
        return $this->model::isNotVersion()
            ->select($select)
            ->with(['translation_or_default', 'tod'])
            ->get();
    }

    /**
     * @phpstan-param SeedDataWithTranslation $data
     */
    public function insertWithLang(array $data): void
    {
        foreach ($data['items'] as $item) {
            $this->model::create($item);
        }

        app(PageBuilderTranslation::class)->insert($data['translations']);
    }

    public function findByIdWithLockForUpdate(array $id): Collection
    {
        return $this->model::query()->whereIn('id', $id)->lockForUpdate()->get();
    }
    public function getById(array $id): Collection
    {
        return $this->model::query()->with(['translation_or_default','seoSetting'])
            ->where('active', true)
            ->whereIn('id', $id)
            ->get();
    }

    public function saveAsRoot(PageBuilder $model): bool
    {
        return $model->saveAsRoot();
    }

    public function addParent(PageBuilder $model, PageBuilder $parent): bool
    {
        return $model->appendToNode($parent)->save();
    }

    public function findNodesFromLeaf(string $id): array
    {
        $table = $this->model->getTable();
        $tablePrefix = DB::getTablePrefix();

        $query = <<<SQL
WITH RECURSIVE path_cte(id, parent_id, depth, updated_at, is_last) AS (
    SELECT
        p.id,
        p.parent_id,
        1::INT AS depth,
        p.updated_at,
        CASE WHEN EXISTS (
            SELECT 1 FROM {$tablePrefix}{$table} AS child
            WHERE child.parent_id = p.id
            AND child.is_draft_version = false
            AND child.copy_id IS NULL
        ) THEN NULL ELSE p.id END AS is_last
    FROM {$tablePrefix}{$table} AS p
    WHERE p.id = ?::uuid
    AND p.is_draft_version = false
    AND p.copy_id IS NULL

    UNION ALL

    SELECT
        parent.id,
        parent.parent_id,
        c.depth + 1 AS depth,
        parent.updated_at,
        CASE WHEN EXISTS (
            SELECT 1 FROM {$tablePrefix}{$table} AS child
            WHERE child.parent_id = parent.id
            AND child.is_draft_version = false
            AND child.copy_id IS NULL
        ) THEN NULL ELSE parent.id END AS is_last
    FROM {$tablePrefix}{$table} AS parent
    INNER JOIN path_cte AS c ON parent.id = c.parent_id
    WHERE parent.is_draft_version = false
    AND parent.copy_id IS NULL
)
SELECT
    leaf.id,
    leaf.parent_id,
    leaf.depth,
    (SELECT string_agg(p.id::TEXT, ',' ORDER BY p.depth DESC)
     FROM path_cte p) AS path,
    leaf.updated_at,
    leaf.is_last
FROM path_cte AS leaf
WHERE leaf.depth = 1
ORDER BY leaf.updated_at;
SQL;

        return DB::select($query, [$id]);
    }

    public function getActiveForUrlPattern(): Collection
    {
        return $this->model->query()
            ->select(['id', 'url_pattern', 'parent_id', 'site_section_type_id', 'updated_at'])
            ->where('active', true)
            ->with(['parentPage', 'sectionType', 'seoSetting'])
            ->where(static function (Builder $query): void {
                $query
                    ->whereDoesntHave('seoSetting')
                    ->orWhereHas('seoSetting', static function ($relation): void {
                        $relation->where('hide_from_sitemap', false);
                    });
            })
            ->whereNotIn('id', TechnicalPage::allIds())
            ->isNotVersion()
            ->get();
    }

    public function getPreviousVersion(PageBuilder $model): float
    {
        $targetId = $model->copy_id ?? $model->getKey();

        $latestPage = $this->model->query()
            ->where(static function (Builder $query) use ($targetId): void {
                $query->where('copy_id', $targetId)
                    ->orWhere('id', $targetId);
            })
            ->whereNotNull('version_data')
            ->latest('updated_at')
            ->first();

        // Валидация структуры version_data
        if ($latestPage && $this->isValidVersionData($latestPage->version_data)) {
            $version = (float)$latestPage->version_data['version'];
            return round($version, 1) + 0.1;
        }

        return 1.1;
    }

    /**
     * Проверка валидности структуры version_data
     */
    public function isValidVersionData(mixed $versionData): bool
    {
        if (!is_array($versionData)) {
            return false;
        }

        // Проверяем наличие обязательного поля 'version'
        if (!isset($versionData['version']) || $versionData['version'] === null) {
            return false;
        }

        // Проверяем, что version является числом
        return !(!is_numeric($versionData['version']));
    }

    public function getVersionsById(string $id): Collection
    {
        return $this->model::ofVersion($id)->get();
    }

    public function getHeroBannerAttachmentId(PageBuilder $model): ?int
    {
        /** @var PageSectionBuilder|null $section */
        $section = $model->sections()
            ->where('type', BannerView::slug())
            ->where('template', BannerViewTemplate::HERO)
            ->first();

        if (!$section) {
            return null;
        }

        /** @var Banner $banner */
        $banner = $section->banners()->first();

        return $banner?->tod?->attachments()->first()?->id;
    }
}
