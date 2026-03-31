<?php

declare(strict_types=1);

namespace Tech\MainKernel\Jobs\Search;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Tech\Various\Content\Models\SearchModel;
use Tech\Various\Content\Services\SearchService;

class SearchReindexJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

    public int $timeout = 600;

    public function __construct(
        private array $excludeIndexes = []
    ) {
    }

    public function handle(SearchService $searchService): void
    {
        $models = $searchService->getSearchableModels();

        foreach ($models as $model) {
            /** @var SearchModel $model */
            $index = $model::searchIndex();

            if (in_array($index, $this->excludeIndexes)) {
                continue;
            }

            $searchService->deleteIndex($index);
            $searchService->ensureIndexExists($index);

            $model::chunkSearchable(500, static function ($items) use ($searchService, $index): void {
                $readyItems = [];

                foreach ($items as $item) {
                    /** @var SearchModel $item */
                    if ($item->isReadyForSearch()) {
                        $readyItems[] = $item;
                    } else {
                        $message = sprintf(
                            "Indexing skipped for %s ID %s. Missing required data or hidden from search.",
                            get_class($item),
                            $item->id,
                        );

                        Log::warning($message);
                    }
                }

                if (!empty($readyItems)) {
                    $searchService->bulkCreateOrUpdateDocuments($readyItems, $index);
                }
            });
        }
    }
}
