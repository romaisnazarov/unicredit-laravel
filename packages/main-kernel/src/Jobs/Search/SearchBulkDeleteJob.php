<?php

declare(strict_types=1);

namespace Tech\MainKernel\Jobs\Search;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Bus\Queueable;
use Tech\Various\Content\Models\SearchModel;
use Tech\Various\Content\Services\SearchService;

class SearchBulkDeleteJob implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    /**
     * @param class-string<SearchModel> $modelClass
     */
    public function __construct(
        public string $modelClass,
        public array $ids
    ) {
    }

    public function handle(SearchService $searchService): void
    {
        $searchService->bulkDeleteDocuments($this->modelClass, $this->ids);
    }
}
