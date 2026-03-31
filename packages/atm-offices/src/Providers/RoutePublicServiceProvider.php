<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Providers;

use Illuminate\Support\Facades\Route;
use Tech\Atm\Office\Http\Controllers\AtmOfficeController;
use Tech\MainKernel\Providers\RoutePublicMainKernelServiceProvider;

class RoutePublicServiceProvider extends RoutePublicMainKernelServiceProvider
{
    protected function registerRoutes(): void
    {
        $this->apiV1();
    }

    protected function apiV1(): void
    {
        Route::prefix('api/v1/atm-office')->group(static function (): void {
            Route::get('/filter', [AtmOfficeController::class, 'filter']);
            Route::post('/by-filter', [AtmOfficeController::class, 'byFilter']);
            Route::get('{uuid}', [AtmOfficeController::class, 'show']);
        });
    }
}
