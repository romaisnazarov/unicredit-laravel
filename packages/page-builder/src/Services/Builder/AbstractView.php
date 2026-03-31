<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Builder;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use My\Module\Nestedset\Collection as NsCollection;
use BackedEnum;
use Tech\MainKernel\Enums\Language;
use Tech\Page\Builder\Exceptions\ComponentViewException;
use Tech\Page\Builder\Model\Menu\Menu;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Repositories\Menu\MenuRepository;
use Tech\Page\Builder\Repositories\Pages\SiteSectionTypeRepository;
use LogicException;
use Tech\Page\Builder\Services\Builder\Editable\EditableButton;
use Tech\Page\Builder\Services\Builder\Editable\EditableSectionContract;
use Tech\Page\Builder\Services\PageBuilderService;
use Tech\Various\Content\Services\Platform\ModelSaver;
use Throwable;

abstract class AbstractView implements ViewContract, EditableSectionContract
{
    protected const string EDIT_SECTION_LINK = '//%s:%s/pages/%s/sections/%s/main';

    public string $template = '';

    /** @var BackedEnum|null */
    protected ?string $templateEnum = null;

    /** @var array<string, mixed> */
    public array $data = [];

    protected ?object $dto = null;

    protected PageBuilder $pageBuilder;

    protected PageSectionBuilder $pageSectionBuilder;

    abstract public static function name(): string;

    abstract public static function slug(): string;

    public function modifySectionOnQuery(PageSectionBuilder $section): void
    {
    }

    abstract public function view(Request $request): void;

    abstract public function tabsPlatform(PageSectionBuilder $sectionBuilder): array;

    public function useFullSectionSave(): bool
    {
        return false;
    }

    public function savePlatform(Request $request, PageSectionBuilder $sectionBuilder): bool
    {
        if (!$this->useFullSectionSave()) {
            return false;
        }

        $modelSaver = app(ModelSaver::class);
        $data = $request->collect('section');
        $dataForSave = $modelSaver->prepareData($data);
        $modelSaver->saveFromPlatform($sectionBuilder, $dataForSave);

        return true;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function setDto(object $dto): void
    {
        $this->dto = $dto;
    }

    public function getDto(): ?object
    {
        return $this->dto;
    }

    public function getTemplate(): string
    {
        return $this->template;
    }

    public function searchIndex(PageBuilder $page, PageSectionBuilder $sectionBuilder, array &$searchPages): bool
    {
        return false;
    }

    public function setPage(PageBuilder $pageBuilder): self
    {
        $this->pageBuilder = $pageBuilder;
        return $this;
    }

    public function setPageSection(PageSectionBuilder $pageSectionBuilder): self
    {
        $this->pageSectionBuilder = $pageSectionBuilder;
        return $this;
    }

    /**
     * @param list<string> $urlSegments
     * @return list<array<string, mixed>>
     */
    protected function languages(string $locale, array $urlSegments): array
    {
        if (Language::tryFrom((string)reset($urlSegments)) !== null) {
            array_shift($urlSegments);
        }

        return array_map(static fn (Language $l) => [
            'name' => $l->publicName(),
            'code' => $l->value,
            'is_current' => $l->value === $locale,
            'url' => '/'.implode('/', [$l->value, ...$urlSegments]),
            'home_url' => '/'.$l->value
        ], Language::cases());
    }

    /**
     * @param list<array<string, mixed>|array{is_current: bool, ...}> $languages
     * @return array<string, mixed>
     */
    protected function findCurrentLanguage(array $languages): array
    {
        $language = array_filter($languages, static fn (array $l) => $l['is_current']);

        if ($language) {
            $language = reset($language);
        }

        return $language;
    }

    /**
     * @return array<string, mixed>
     */
    protected function prepareSiteSections(): array
    {
        if (
            !property_exists($this, 'siteSectionTypeRepository')
            || !$this->siteSectionTypeRepository instanceof SiteSectionTypeRepository
        ) {
            throw new LogicException('this method needs the menuRepository property');
        }

        return $this->siteSectionTypeRepository
            ->getWithTopPages()
            ->reject(static fn ($siteSection) => $siteSection->code === 'general')
            ->map(function ($siteSection) {
                $siteSection->setAttribute(
                    'is_current',
                    $siteSection->id === $this->pageBuilder->site_section_type_id
                );

                $url = preg_replace('|(/+)|s', '/', str_replace(
                    '#',
                    '/',
                    sprintf('/%s/', $siteSection->getAttribute('top_page')
                        ->getAttribute('url_pattern'))
                ));

                $siteSection->setAttribute(
                    'url',
                    str_replace([
                        '{locale}',
                    ], [
                        app()->getLocale(),
                    ], $url)
                );

                return $siteSection;
            })->toArray();
    }

    /**
     * @param list<string> $typesId
     * @return Collection<(int|string), non-empty-array<mixed>>
     */
    protected function getMapPositionMenuByTypesId(array $typesId): Collection
    {
        if (!property_exists($this, 'menuRepository') || !$this->menuRepository instanceof MenuRepository) {
            throw new LogicException('this method needs the menuRepository property');
        }

        $menuItems = $this->menuRepository->getByTypesId($typesId);

        if ($menuItems->isNotEmpty()) {
            $menuItems->map(static function ($menu) {
                $rawUrl = $menu->getAttribute('url');

                if (empty($rawUrl)) {
                    return $menu;
                }

                if (preg_match('/^https?:\/\//', $rawUrl)) {
                    $menu->setAttribute('url', $rawUrl);
                    return $menu;
                }

                $urlPath = sprintf('/%s/', $rawUrl);

                if (preg_match('/#([a-fA-F0-9]{8})\/?$/', $urlPath)) {
                    $processedUrl = $urlPath;
                } else {
                    $processedUrl = preg_replace('|#|', '/', $urlPath);
                }
                $processedUrl = preg_replace('|(/+)|s', '/', $processedUrl);
                $processedUrl = mb_rtrim($processedUrl, '/');

                $processedUrl = str_replace(
                    '{locale}',
                    app()->getLocale(),
                    $processedUrl
                );

                $menu->setAttribute('url', $processedUrl);
                return $menu;
            });
        }

        /** @var NsCollection<string, NsCollection<int, Menu>> $groupMenuTreeByTypeId */
        $groupMenuTreeByTypeId = $menuItems->toTree()->groupBy('menu_type_id');

        $currentPageBuilder = $this->pageBuilder ?? null;


        return $this->pageSectionBuilder
            ->pivot_menu_types
            ->pluck('menu_type_id', 'position')
            ->map(static function (string $typeId) use ($currentPageBuilder, $groupMenuTreeByTypeId) {
                $menus = $groupMenuTreeByTypeId->get($typeId);
                if (!$menus) {
                    return null;
                }

                $processedMenus = $menus->map(static fn ($menu) => self::addMenuFlags($menu, $currentPageBuilder));

                return $processedMenus->toArray();
            })
            ->filter();
    }

    private static function addMenuFlags(Menu $item, ?PageBuilder $currentPageBuilder): Menu
    {
        $currentUri = mb_ltrim(request()->decodedPath(), '/');
        $currentUri .= request()->query() ? '?'.Arr::query(request()->query()) : '';
        $existSecondChild = $item->children->containsStrict(
            static fn (Menu $child) => $child->children->isNotEmpty()
        );

        $checkResult = self::checkMenuActive($item, $currentUri, $currentPageBuilder);
        $isCurrent = $checkResult;
        $isActive = !empty($currentUri) && self::checkMenuTopActive($item, $currentUri);

        if ($item->children->isNotEmpty()) {
            foreach ($item->children as $child) {
                self::addMenuFlags($child, $currentPageBuilder);

                if ($child->getAttribute('is_current')) {
                    $isCurrent = true;
                    $isActive = true;
                }
            }
        }

        $item->setAttribute('exist_second_child', $existSecondChild);
        $item->setAttribute('is_current', $isCurrent);
        $item->setAttribute('is_active', $isActive);

        return $item;
    }

    private static function checkMenuTopActive(Menu $item, string $currentUri): bool
    {
        $url = $item->url;
        if (empty($url)) {
            return false;
        }

        if (preg_match('/^https?:\/\//', $url)) {
            return false;
        }

        $itemUrl = mb_trim($url, '/');
        return $itemUrl !== '' && str_contains($currentUri, $itemUrl);
    }


    private static function checkMenuActive(Menu $item, string $currentUri, ?PageBuilder $currentPageBuilder = null): bool
    {
        $menuPageBuilderId = $item->getAttribute('page_builder_id');

        if ($menuPageBuilderId && $currentPageBuilder) {
            $currentPageId = $currentPageBuilder->id;

            if ($currentPageId === $menuPageBuilderId) {
                return true;
            }

            if (self::isCurrentPageChildOfMenuPage($currentPageBuilder, $menuPageBuilderId)) {
                return true;
            }

            foreach ($item->children as $child) {
                if (self::checkMenuActive($child, $currentUri, $currentPageBuilder)) {
                    return true;
                }
            }

            return false;
        }

        if (
            $menuPageBuilderId &&
            !$currentPageBuilder &&
            app()->environment('local')
        ) {
            Log::warning('Menu has page_builder_id but currentPageBuilder is null', [
                'menu_id' => $item->id,
                'menu_page_builder_id' => $menuPageBuilderId,
            ]);
        }

        $url = $item->url;
        if (empty($url)) {
            return false;
        }

        if (preg_match('/^https?:\/\//', $url)) {
            return false;
        }

        $itemUrl = mb_ltrim($url, '/');

        foreach (array_column(Language::cases(), 'value') as $value) {
            if (str_starts_with($itemUrl, $value.'/')) {
                $itemUrl = mb_substr($itemUrl, mb_strlen($value) + 1);
                break;
            } elseif ($itemUrl === $value) {
                $itemUrl = '';
                break;
            }
        }

        $anchorPos = mb_strpos($itemUrl, '#');
        if ($anchorPos !== false) {
            $itemUrl = mb_substr($itemUrl, 0, $anchorPos);
        }

        $queryPos = mb_strpos($itemUrl, '?');
        if ($queryPos !== false) {
            $itemUrl = mb_substr($itemUrl, 0, $queryPos);
        }

        $itemUrl = mb_rtrim($itemUrl, '/');

        $normalizedCurrentUri = $currentUri;
        foreach (array_column(Language::cases(), 'value') as $value) {
            if (str_starts_with($normalizedCurrentUri, $value.'/')) {
                $normalizedCurrentUri = mb_substr($normalizedCurrentUri, mb_strlen($value) + 1);
                break;
            } elseif ($normalizedCurrentUri === $value) {
                $normalizedCurrentUri = '';
                break;
            }
        }

        $queryPos = mb_strpos($normalizedCurrentUri, '?');
        if ($queryPos !== false) {
            $normalizedCurrentUri = mb_substr($normalizedCurrentUri, 0, $queryPos);
        }

        $normalizedCurrentUri = mb_rtrim($normalizedCurrentUri, '/');

        if ($itemUrl !== '' && str_starts_with($normalizedCurrentUri, $itemUrl)) {
            $nextChar = mb_substr($normalizedCurrentUri, mb_strlen($itemUrl), 1);
            if ($nextChar === '' || $nextChar === '/') {
                return true;
            }
        }

        foreach ($item->children as $child) {
            if (self::checkMenuActive($child, $currentUri, $currentPageBuilder)) {
                return true;
            }
        }

        return false;
    }

    protected function currentSectionTopPageUrl(?array $sections): ?string
    {
        if (empty($sections)) {
            return null;
        }

        foreach ($sections as $section) {
            if (!empty($section['is_current'])) {
                $urlPattern = data_get($section, 'top_page.url_pattern');

                if (empty($urlPattern) || $urlPattern === '#') {
                    return data_get($section, 'url', '/');
                }

                return $urlPattern;
            }
        }

        return null;
    }

    /**
     * @throws ComponentViewException
     */
    protected function fail(): void
    {
        throw new ComponentViewException();
    }

    protected function defineTemplateCase(?BackedEnum $defaultCase = null): ?BackedEnum
    {
        if ($this->templateEnum === null) {
            return null;
        }
        if (!empty($this->pageSectionBuilder->template)) {
            return $this->templateEnum::tryFrom($this->pageSectionBuilder->template);
        }

        if ($defaultCase !== null) {
            return $defaultCase;
        }

        return null;
    }

    public function editableButtons(): ?Collection
    {
        $availableDomains = config('platform.available_domains');

        $domain = reset($availableDomains);
        $port = config('platform.port');

        $pageId = $this->pageSectionBuilder->getAttribute('page_builder_id');
        $sectionId = $this->pageSectionBuilder->getKey();

        return Collection::make([
            new EditableButton(
                'Edit',
                sprintf(self::EDIT_SECTION_LINK, $domain, $port, $pageId, $sectionId),
                '_blank'
            )
        ]);
    }

    /**
     * Проверяет, является ли текущая страница дочерней страницей страницы меню
     */
    private static function isCurrentPageChildOfMenuPage(PageBuilder $currentPage, string $menuPageId): bool
    {
        if ($currentPage->checkIsVersion()) {
            return false;
        }

        $parentId = $currentPage->parent_id;
        $pageBuilderService = app(PageBuilderService::class);

        while ($parentId) {
            if ($parentId === $menuPageId) {
                return true;
            }

            try {
                $parent = $pageBuilderService->withCache()->findById($parentId, app()->getLocale());
                if (!$parent || $parent->checkIsVersion()) {
                    break;
                }

                $parentId = $parent->parent_id;
            } catch (Throwable) {
                break;
            }
        }

        return false;
    }
}
