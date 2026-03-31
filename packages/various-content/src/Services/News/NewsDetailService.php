<?php

declare(strict_types=1);

namespace Tech\Various\Content\Services\News;

use Arr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Tech\Various\Content\Models\News\News;
use Tech\Various\Content\Repositories\News\NewsRepository;
use Tech\Various\Content\Services\NavigationChain\NavigationChain;
use Tech\Various\Content\Services\NavigationChain\NodeChain;

final readonly class NewsDetailService
{
    public function __construct(
        private NewsRepository $newsRepository,
    ) {
    }

    public function getNewsData(Request $request, NavigationChain $navigation): array
    {
        $itemSlug = $this->getRouteParameters($request);
        $newsItem = $this->fetchNewsItem($itemSlug);

        $this->updateNavigation($navigation, $newsItem, $itemSlug);

        return $this->formatNewsData($newsItem);
    }

    private function getRouteParameters(Request $request): string
    {
        $route = $request->route();
        $itemSlug = $route->parameter('slug');
        $route->forgetParameter('slug');
        if ($itemSlug === null) {
            abort(404);
        }

        return $itemSlug;
    }

    private function fetchNewsItem(string $itemSlug): News
    {
        $newsItem = $this->newsRepository->findBySlug($itemSlug);

        if ($newsItem === null) {
            abort(404);
        }

        return $newsItem;
    }

    private function updateNavigation(
        NavigationChain $navigation,
        News $newsItem,
        string $itemSlug
    ): void {
        $newsTitle = $newsItem->tod->title;

        $navigation->add(new NodeChain(
            $newsTitle,
            route('news.detail', [
                'slug' => $itemSlug
            ]),
            'news.detail'
        ));
    }

    private function formatNewsData(News $newsItem): array
    {
        $tod = $newsItem->tod;

        return [
            'title' => $tod->getAttribute('title'),
            'picture_detail' => $tod->pictureDetail(),
            'tags' => $newsItem->tags,
            'date' => Carbon::parse($tod->date)->format('d.m.Y'),
            'contents' => $tod->content !== null ? Arr::get($tod->content, 'blocks', []) : []
        ];
    }
}
