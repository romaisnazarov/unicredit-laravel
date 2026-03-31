<?php

declare(strict_types=1);

namespace Tech\MainKernel\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Tech\MainKernel\Jobs\Search\SearchReindexJob;
use Tech\MainKernel\Jobs\News\NewsSearchReindexJob;
use Throwable;

class ReindexSearchCommand extends Command
{
    protected $signature = 'search:reindex {--exclude-indexes= : Exclude specific indexes (comma-separated)}';
    protected $description = 'Dispatch creating all searchable items in opensearch';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle(): int
    {
        try {
            $excludeIndexes = $this->option('exclude-indexes')
                ? explode(',', $this->option('exclude-indexes'))
                : [];

            SearchReindexJob::dispatch($excludeIndexes);
            NewsSearchReindexJob::dispatch();

            $this->info('Reindex started!');

            return self::SUCCESS;
        } catch (Throwable $e) {
            $errorMessage = sprintf(
                'Search reindex failed: %s in %s:%d',
                $e->getMessage(),
                $e->getFile(),
                $e->getLine()
            );

            Log::error($errorMessage, ['exception' => $e]);

            $this->error($errorMessage);
            $this->warn('Check logs for full stack trace.');

            return self::FAILURE;
        }
    }
}
