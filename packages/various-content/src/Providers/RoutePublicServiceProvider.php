<?php

declare(strict_types=1);

namespace Tech\Various\Content\Providers;

use Route;
use Tech\MainKernel\Http\Middleware\Localization;
use Tech\MainKernel\Providers\RoutePublicMainKernelServiceProvider;
use Tech\Various\Content\Http\Controllers\CoinController;
use Tech\Various\Content\Http\Controllers\DocumentController;
use Tech\Various\Content\Http\Controllers\PublicDocumentController;
use Tech\Various\Content\Http\Controllers\SearchController;
use Tech\Various\Content\Http\Controllers\NewsController;

class RoutePublicServiceProvider extends RoutePublicMainKernelServiceProvider
{
    protected function registerRoutes(): void
    {
        $this->apiV1();
        $this->publicRoutes();
    }

    protected function apiV1(): void
    {
        Route::prefix('api/v1')
            ->middleware(['api', Localization::class])
            ->group(static function (): void {
                Route::get('/news', [NewsController::class, 'index']);
                Route::get('/news-tags', [NewsController::class, 'tags']);
                Route::get('/coins/{uuid}/modal', [CoinController::class, 'modal']);
                Route::get('/search', [SearchController::class, 'index']);
                Route::get('/search/suggestions', [SearchController::class, 'suggestions']);
                Route::get('/documents/{uuid}', [DocumentController::class, 'showForEditor']);
            });
    }

    protected function publicRoutes(): void
    {
        Route::middleware(['web'])
            ->get('/documents/{filename}', [PublicDocumentController::class, 'download'])
            ->where('filename', '.+')
            ->name('documents.download');
    }
}
