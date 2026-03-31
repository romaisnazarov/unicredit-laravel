<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Providers;

use Response;
use Route;
use Tech\Auth\Platform\Http\Middleware\SyncAuthMiddleware;
use Tech\Exchange\Rates\Http\Controllers\ExchangeRateController;
use Tech\Exchange\Rates\Jobs\ImportExchangeRateJob;
use Tech\MainKernel\Providers\RoutePublicMainKernelServiceProvider;

class RoutePublicServiceProvider extends RoutePublicMainKernelServiceProvider
{
    protected function registerRoutes(): void
    {
        $this->apiV1();
    }

    protected function apiV1(): void
    {
        Route::prefix('api/v1/exchange-rates')->group(static function (): void {
            Route::get('/mcsp/sync', static function () {
                ImportExchangeRateJob::dispatch('mcsp');
                return Response::make(status: 201);
            })->middleware([
                SyncAuthMiddleware::class
            ]);
            Route::get('/site/sync', static function () {
                ImportExchangeRateJob::dispatch('site');
                return Response::make(status: 201);
            })->middleware([
                SyncAuthMiddleware::class
            ]);

            Route::get('/index', [ExchangeRateController::class, 'index']);
            Route::get('/chart', [ExchangeRateController::class, 'chart']);

            Route::get('/index/csv', [ExchangeRateController::class, 'indexCsv']);
            Route::get('/index/xlsx', [ExchangeRateController::class, 'indexXlsx']);

            Route::get('/chart/csv', [ExchangeRateController::class, 'chartCsv']);
            Route::get('/chart/xlsx', [ExchangeRateController::class, 'chartXlsx']);
        });
    }
}
