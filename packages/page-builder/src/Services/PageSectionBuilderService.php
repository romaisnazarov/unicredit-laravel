<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Services;

use Illuminate\Database\Eloquent\Collection;
use Tech\MainKernel\Traits\Cachable;
use Tech\Page\Builder\Model\PageBuilders\PageSectionBuilder;
use Tech\Page\Builder\Repositories\Pages\PageSectionBuilderRepository;

final readonly class PageSectionBuilderService
{
    use Cachable;

    private const string CACHE_KEY = 'page_section_builder';

    private const int CACHE_TTL = 60 * 60 * 24;
    public function __construct(private PageSectionBuilderRepository $repository)
    {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createFromPlatform(array $data): PageSectionBuilder
    {
        $data['active'] = false;

        if (str_contains($data['type'], 'header')) {
            $data['is_header'] = true;
            $data['sort'] = -999;
        }

        if (str_contains($data['type'], 'footer')) {
            $data['is_header'] = false;
            $data['sort'] = 999;
        }

        if ($data['type'] === 'banner' && isset($data['template']) && $data['template'] === 'fullscreen_app') {
            $data['sort'] = 888;
        }

        return $this->repository->create($data);
    }

    /**
     * @return Collection<int, PageSectionBuilder>
     */
    public function getByPageId(string $pageId): Collection
    {
        return $this->repository->getByPageId($pageId);
    }

    /**
     * @return Collection<int, PageSectionBuilder>
     */
    public function getByPageIdWithThrough(string $pageId, string $siteSectionId, ?string $parentId = null, bool $active = true): Collection
    {
        $throughSectionsBySiteSectionType = $this->repository->getThroughSectionsBySiteSectionType($siteSectionId, $parentId, $active);
        $siteForCurrentPage = $this->repository->getByPageId($pageId, $active);

        $beforeCountSections = $siteForCurrentPage->count();

        $throughSectionsBySiteSectionType->each(static function (PageSectionBuilder $section) use ($siteForCurrentPage): void {
            $sectionsForCurrentPageByTypeAndSort = $siteForCurrentPage
                ->where('type', $section->type)
                ->where('sort', $section->sort);

            if ($sectionsForCurrentPageByTypeAndSort->isEmpty()) {
                $siteForCurrentPage->add($section);
            }
        });

        if ($beforeCountSections !== $siteForCurrentPage->count()) {
            $siteForCurrentPage = $siteForCurrentPage->sortBy('sort');
        }

        return $siteForCurrentPage;
    }
}
