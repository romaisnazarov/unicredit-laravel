<?php

declare(strict_types=1);

namespace Tech\MainKernel\Jobs\News;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Tech\Various\Content\Models\News\News;
use Tech\Various\Content\Services\News\NewsSearchService;

class NewsSearchIndexJob implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    public function __construct(
        protected News $news,
    ) {
    }

    public function handle(NewsSearchService $searchService): void
    {
        $searchService->createOrUpdateDocument($this->news, 'news_index');
    }
}
