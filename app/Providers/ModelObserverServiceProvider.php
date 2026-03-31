<?php

declare(strict_types=1);

namespace App\Providers;

use App\Observers\CacheInvalidationObserver;
use App\Observers\GlobalModelObserver;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Tech\MainKernel\Services\ContentChangeService;

class ModelObserverServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerCacheInvalidationObservers();

        if (app()->environment('local', 'development')) {
            $this->registerModelObservers();
            $this->setupQueryListener();
        }
    }

    /**
     * Регистрирует обсервер для очистки кеша при изменениях контента.
     * Работает во всех окружениях (включая production).
     */
    private function registerCacheInvalidationObservers(): void
    {
        $models = app(ContentChangeService::class)->getMigratedModels();
        foreach ($models as $model) {
            $model::observe(CacheInvalidationObserver::class);
        }
    }

    /**
     * Регистрирует обсерверы для отслеживания изменений контента (только для dev).
     * Используется для создания миграций между окружениями.
     */
    private function registerModelObservers(): void
    {
        $models = app(ContentChangeService::class)->getMigratedModels();
        foreach ($models as $model) {
            $model::observe(GlobalModelObserver::class);
        }
    }

    /**
     * Настраивает SQL-листенер для отслеживания изменений через SQL (только для dev).
     * Используется для создания миграций между окружениями.
     */
    private function setupQueryListener(): void
    {
        DB::listen(static function (QueryExecuted $query): void {
            app(ContentChangeService::class)->saveContentChangeByQuery($query);
        });
    }
}
