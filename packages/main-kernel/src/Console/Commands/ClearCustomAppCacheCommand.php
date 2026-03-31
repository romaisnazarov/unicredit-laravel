<?php

declare(strict_types=1);

namespace Tech\MainKernel\Console\Commands;

use Illuminate\Console\Command;
use Tech\MainKernel\Services\CacheInvalidationService;

final class ClearCustomAppCacheCommand extends Command
{
    /** @var string */
    protected $signature = 'cache:clear:custom';

    /** @var string */
    protected $description = 'Clear only custom app cache without session and queue by custom_tag from cache config';

    public function handle(CacheInvalidationService $invalidationService): void
    {
        $invalidationService->flushAppCache();
        $this->info('Success clear custom app cache');
    }
}
