<?php

declare(strict_types=1);

namespace Tech\Metrics\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;
use Tech\Metrics\Http\Controllers\MetricsController;

/**
 * Class RouteMetricsServiceProvider
 *
 * Registers internal routes for exposing application metrics.
 * Routes are prefixed with "internal-metrics" and handled
 * by the MetricsController.
 */
class RouteMetricsServiceProvider extends RouteServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerRoutes();
    }

    /**
     * Register the metrics routes.
     *
     * Routes are prefixed with 'internal-metrics'.
     * Example endpoint: GET /internal-metrics/
     */
    protected function registerRoutes(): void
    {
        Route::prefix('internal-metrics')
            ->group(static function (): void {
                Route::get('/', [MetricsController::class, 'index']);
            });
    }
}
