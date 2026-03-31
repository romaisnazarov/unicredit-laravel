<?php

declare(strict_types=1);

namespace Tech\MainKernel\Jobs\News;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Tech\Various\Content\Services\News\NewsSearchService;

class NewsSearchDeleteJob implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    public function __construct(
        public string $id,
    ) {
    }

    public function handle(NewsSearchService $searchService): void
    {
        $searchService->deleteDocument($this->id);
    }
}
