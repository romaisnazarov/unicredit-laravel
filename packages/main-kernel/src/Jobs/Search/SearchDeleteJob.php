<?php

declare(strict_types=1);

namespace Tech\MainKernel\Jobs\Search;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Bus\Queueable;
use Tech\Various\Content\Models\SearchModel;
use Tech\Various\Content\Services\SearchService;

class SearchDeleteJob implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    public function __construct(
        public SearchModel $item,
    ) {
    }

    public function handle(SearchService $searchService): void
    {
        $searchService->deleteDocument($this->item);
    }
}
