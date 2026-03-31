<?php

declare(strict_types=1);

namespace Tech\MainKernel\Jobs\News;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Tech\Various\Content\Repositories\News\NewsRepository;
use Tech\Various\Content\Services\News\NewsSearchService;

class NewsSearchReindexJob implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    public int $timeout = 600;

    public function __construct(
    ) {
    }

    public function handle(NewsSearchService $searchService, NewsRepository $repository): void
    {
        $index = 'news_index';
        $searchService->deleteIndex($index);
        $searchService->ensureIndexExists($index);

        $news = $repository->getAllRecords();
        $readyNews = [];

        foreach ($news as $item) {
            $readyNews[] = $item;
        }

        if (!empty($readyNews)) {
            $chunks = array_chunk($readyNews, 200);
            foreach ($chunks as $chunk) {
                $searchService->bulkCreateOrUpdateDocuments($chunk, $index);
            }
        }
    }
}
