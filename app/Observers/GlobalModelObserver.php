<?php

declare(strict_types=1);

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Tech\MainKernel\Services\ContentChangeService;

final class GlobalModelObserver
{
    public function __construct(
        private readonly ContentChangeService $changeService
    ) {
    }

    public function created(Model $model): void
    {
        $this->changeService->handleModelEvent($model, 'created');
    }

    public function updated(Model $model): void
    {
        $this->changeService->handleModelEvent($model, 'updated');
    }

    public function deleting(Model $model): void
    {
        $this->changeService->handleModelEvent($model, 'deleted');
    }

    public function restored(Model $model): void
    {
    }
}
