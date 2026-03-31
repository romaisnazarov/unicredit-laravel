<?php

declare(strict_types=1);

namespace Tech\Page\Builder\Providers;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Route;
use Schema;
use Tech\Auth\Platform\Http\Middleware\CheckPublicTokenMiddleware;
use Tech\Auth\Platform\Http\Middleware\PublicTokenMiddleware;
use Tech\MainKernel\Enums\Language;
use Tech\MainKernel\Http\Middleware\EncryptCookies;
use Tech\MainKernel\Http\Middleware\Localization;
use Tech\MainKernel\Http\Middleware\SecureHeadersMiddleware;
use Tech\MainKernel\Providers\RoutePublicMainKernelServiceProvider;
use Tech\Page\Builder\Http\Controllers\PageBuilderController;
use Tech\Page\Builder\Model\PageBuilders\PageBuilder;
use Tech\Page\Builder\Services\PageBuilderService;

final class RoutePublicServiceProvider extends RoutePublicMainKernelServiceProvider
{
    public function registerRoutes(): void
    {
        $tableName = app(PageBuilder::class)->getTable();

        if (!Schema::hasTable($tableName)) {
            return;
        }

        $commonMiddleware = [
            'web',
            EncryptCookies::class,
            VerifyCsrfToken::class,
            SecureHeadersMiddleware::class,
            Localization::class,
            PublicTokenMiddleware::class
        ];

        $previewMiddleware = array_merge($commonMiddleware, [
            CheckPublicTokenMiddleware::class,
            'throttle:60,1'
        ]);

        Route::middleware($commonMiddleware)
            ->prefix(self::parseLocale())
            ->middleware('throttle:60,1')
            ->group(static function (): void {
                $service = app(PageBuilderService::class);
                $routes = $service->withCache()->getPathToRoutes();
                $mapRouteName = $service->withCache()->getMapForRouteName();

                foreach ($routes as $pageId => $route) {
                    $routeName = $mapRouteName[$pageId] ?? $pageId;
                    Route::get($route, [PageBuilderController::class, 'index'])
                        ->setBindingFields([
                            'page_id' => $pageId,
                            'route_name' => $routeName
                        ])
                        ->name($routeName);
                }

                //todo: check need in this route group
                Route::middleware([
                    CheckPublicTokenMiddleware::class
                ])->get('protect-preview-page/{uuid}/', [PageBuilderController::class, 'preview'])->name('protect.preview.page');
            });

        Route::middleware($previewMiddleware)->get('protect-preview-page/{uuid}/', [PageBuilderController::class, 'preview']);

        Route::get('/ru/{any?}', static fn (?string $any = '') => redirect("/{$any}", 301))
            ->middleware('throttle:60,1')->where('any', '.*');

        Route::get('/editor-exit/{any?}', [PageBuilderController::class, 'exitEditMode'])
            ->middleware('throttle:60,1')->name('editor.exit');
    }

    private static function parseLocale(): ?string
    {
        $locale = request()->segment(1);

        if (
            $locale !== null
            && !Language::isDefault($locale)
            && Language::tryFrom($locale)
        ) {
            return $locale;
        }

        return null;
    }
}
