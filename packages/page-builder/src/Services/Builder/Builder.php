<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services\Builder;

use Illuminate\Container\EntryNotFoundException;
use Illuminate\Contracts\Container\CircularDependencyException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Orchid\Attachment\Models\Attachment;
use Str;
use Tech\Icons\Services\IconService;
use Tech\MainKernel\Enums\Language;
use Tech\MainKernel\Services\CookieService;
use Tech\Page\Builder\Exceptions\ComponentViewException;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Repositories\Pages\PageBuilderScriptRepository;
use Tech\Page\Builder\Services\PageSectionBuilderService;
use Tech\Page\Builder\Services\SiteDictionaryService;
use Tech\Various\Content\Repositories\News\NewsRepository;

final class Builder
{
    /** @phpstan-var view-string */
    private string $template = 'page-builder::templates.base';
    private PageBuilder $pageBuilder;
    private Request $request;

    public function __construct(
        private readonly PageSectionBuilderService $pageSectionBuilderService,
        private readonly SiteDictionaryService $siteDictionaryService,
        private readonly IconService $iconService,
        private PageBuilderScriptRepository $pageBuilderScriptRepository,
        private readonly CookieService  $cookieService,
    ) {
    }

    public function setRequest(Request $request): self
    {
        $this->request = $request;
        return $this;
    }

    public function setPageBuilder(PageBuilder $pageBuilder): self
    {
        $this->pageBuilder = $pageBuilder;
        return $this;
    }

    /**
     * @throws EntryNotFoundException
     * @throws CircularDependencyException
     */
    public function run(): View
    {
        $pageSections = $this->pageSectionBuilderService->withCache()->getByPageIdWithThrough(
            $this->pageBuilder->id,
            $this->pageBuilder->site_section_type_id,
            $this->pageBuilder->parent_id
        );

        $registeredSections = app(Sections::class)->get();
        $views = $pageSections->map(function (PageSectionBuilder $sectionBuilder) use ($registeredSections) {
            /** @var ViewContract $factory */
            if (!isset($registeredSections[$sectionBuilder->type])) {
                return null;
            }

            if ($this->pageBuilder->hide_through !== null && $sectionBuilder->through === true) {
                if (array_key_exists($sectionBuilder->type, $this->pageBuilder->hide_through) &&
                    (bool)$this->pageBuilder->hide_through[$sectionBuilder->type] === true) {
                    return null;
                } elseif ((bool)$this->pageBuilder->hide_through['sections'] === true &&
                    !in_array($sectionBuilder->type, ['header:base', 'footer:base'])) {
                    return null;
                }
            }

            $factory = app($registeredSections[$sectionBuilder->type]);
            $factory->setPage($this->pageBuilder);
            $factory->setPageSection($sectionBuilder);

            try {
                $factory->view($this->request);

                if (empty($factory->getTemplate())) {
                    return null;
                }
            } catch (ComponentViewException) {
                return null;
            }

            return $factory;
        })->filter();

        $page = $this->pageBuilder->toArray();

        if (preg_match('/^{[a-zA-Z_]+}$/', $this->pageBuilder->url_pattern)) {
            $this->setDynamicSeo($page);
        }

        $this->loadGlobalIcons();

        $page = $this->setImgRelativeUrl($page);

        $page = $this->cookieService->setCookieAnswer($page, $this->request);

        $page['seo_canonical_alternate'] = $this->generateSeoLinkTags();

        $scripts = $this->pageBuilderScriptRepository->getPlatformPaginationByPageIdWithGlobal($this->pageBuilder->id);

        return view($this->template, [
            'page' => $page,
            'views' => $views,
            'scripts' => $scripts,
        ]);
    }

    private function setImgRelativeUrl(array $page): array
    {
        if (!empty($page['seo_setting']['og_data']['og:image'])) {
            $imageHash = $page['seo_setting']['og_data']['og:image'][0];
            $imageRelativeUrl = Attachment::query()->where('hash', $imageHash)->first()?->url;
            $page['seo_setting']['og_data']['og:image'] = $imageRelativeUrl;
        }

        return $page;
    }

    private function setDynamicSeo(array &$page): void
    {
        $routeRepositoryMap = [
            'news.detail' => [NewsRepository::class, 'findBySlug'],
        ];

        if (!array_key_exists($page['route_name'], $routeRepositoryMap)) {
            return;
        }
        [$repositoryClass, $method] = $routeRepositoryMap[$page['route_name']];

        $url = parse_url(request()->getRequestUri(), PHP_URL_PATH);
        $url = mb_rtrim($url, '/');
        $slug = basename($url);
        $repository = app($repositoryClass);
        $entity = $repository->{$method}($slug);

        if ($entity && $entity->seoSetting) {
            $page['seo_setting'] = array_merge(
                $page['seo_setting'] ?? [],
                $entity->seoSetting->toArray()
            );
        }
    }

    private function generateSeoLinkTags(): array
    {
        /** TODO: Провести рефакторинг в случае добавлении новых языков */
        $currentUrl = url()->current();
        $currentPath = $this->request->path();
        $isEn = Str::startsWith($currentPath, 'en/');
        $currentLang = $isEn ? Language::LANG_EN : Language::LANG_RU;

        $seoTags = [
            'canonical' => $currentUrl,
            'alternates' => []
        ];

        $seoTags['alternates'][] = [
            'page_url' => url($currentLang->value.'/'.$currentPath),
            'page_lang' => $currentLang->seoName()
        ];

        $customAlternate = $this->pageBuilder->seoSetting?->canonical_alternate;
        if (!empty($customAlternate['page_url'])) {
            $seoTags['alternates'][] = $customAlternate;
        } else {
            $altLang = $isEn ? Language::LANG_RU : Language::LANG_EN;
            $altUrl = $isEn
                ? url(str_replace(Language::LANG_EN->value, Language::LANG_RU->value, $currentPath))
                : url('en/'.$currentPath);

            $seoTags['alternates'][] = [
                'page_url' => $altUrl,
                'page_lang' => $altLang->seoName()
            ];
        }

        return $seoTags;
    }

    private function loadGlobalIcons(): void
    {
        $this->iconService->attachUsedIcons(config('page-builder.icons'));
    }
}
