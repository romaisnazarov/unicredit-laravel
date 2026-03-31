<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\News;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Tech\MainKernel\Traits\Cachable;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Repositories\Pages\PageBuilderRepository;
use Tech\Page\Builder\Services\PageBuilderService;
use Tech\Various\Content\Filters\NewsFilter;
use Tech\Various\Content\Models\News\News;
use Tech\Various\Content\Repositories\News\NewsRepository;
use Tech\Various\Content\Repositories\News\NewsTagRepository;

final readonly class NewsService
{
    use Cachable;

    private const string CACHE_KEY = 'news';

    public function __construct(
        private NewsRepository $repository,
        private NewsTagRepository $tagRepository,
        private PageBuilderRepository $pageBuilderRepository,
        private PageBuilderService $pageBuilderService,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     * @return LengthAwarePaginator<News>
     */
    public function getByFilterPaginate(array $data, int $perPage): LengthAwarePaginator
    {
        $filter = new NewsFilter(queryParams: $data);

        return $this->repository->getByFilterPaginate($filter, $perPage);
    }

    public function getSearchPaginate(array $searchResult, int $perPage, int $page): LengthAwarePaginator
    {
        return $this->repository->getSearchPaginate($searchResult, $perPage, $page);
    }

    public function getTags(): Collection
    {
        return $this->tagRepository->getActual();
    }

    public function getPathBySlug(?string $slug): ?string
    {
        if (!$slug) {
            return null;
        }

        $pagePath = $this->pageBuilderService->getPathByPageId($this->getNewsParentPage()->id);

        return str_replace('{slug}', $slug, $pagePath);
    }

    private function getNewsParentPage(): PageBuilder
    {
        return $this->pageBuilderRepository->getByRouteName('news.detail');
    }
}
