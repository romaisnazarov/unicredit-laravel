<?php

declare(strict_types=1);

namespace Tech\MainKernel\Jobs\Search;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Tech\Various\Content\Models\SearchModel;
use Tech\Various\Content\Services\SearchService;

class SearchIndexJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    public function __construct(
        public SearchModel $item,
    ) {
    }

    public function handle(SearchService $searchService): void
    {
        if ($this->item->isReadyForSearch()) {
            $searchService->createOrUpdateDocument($this->item, $this->item::searchIndex());
        } else {
            $message = sprintf(
                "Indexing skipped for %s ID %s. Missing required data or hidden from search. ",
                get_class($this->item),
                $this->item->id,
            );

            Log::warning($message);

            $this->delete();
        }
    }
}
