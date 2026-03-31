<?php

declare(strict_types=1);

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Tech\MainKernel\Services\CacheInvalidationService;

final readonly class CacheInvalidationObserver
{
    public function __construct(
        private CacheInvalidationService $cacheInvalidationService
    ) {
    }

    public function created(Model $model): void
    {
        $this->invalidateCache($model);
    }

    public function updated(Model $model): void
    {
        $this->invalidateCache($model);
    }

    public function deleted(Model $model): void
    {
        $this->invalidateCache($model);
    }

    public function restored(Model $model): void
    {
        $this->invalidateCache($model);
    }

    private function invalidateCache(Model $model): void
    {
        //todo: log need for test cache. Remove after test success
        $transactionLevel = DB::transactionLevel();
        $modelClass = get_class($model);
        $modelId = $model->getKey();

        if ($transactionLevel > 0) {
            DB::afterCommit(function () use ($modelClass, $modelId): void {
                if (app()->isLocal()) {
                    Log::info('Cache invalidation executed after transaction commit', [
                        'model' => $modelClass,
                        'id' => $modelId,
                    ]);
                }

                $this->cacheInvalidationService->flushAppCache();
            });

            return;
        }

        $this->cacheInvalidationService->flushAppCache();
    }
}
