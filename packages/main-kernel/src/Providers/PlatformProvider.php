<?php

declare(strict_types=1);

namespace Tech\MainKernel\Providers;

use Illuminate\Routing\Router;
use Orchid\Platform\ItemPermission;
use Orchid\Screen\Actions\Menu;
use Route;
use Tabuna\Breadcrumbs\Trail;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\MainKernel\Http\Controllers\Platform\Api\EditorUploadController;
use Tech\MainKernel\Http\Controllers\Platform\Api\SortableController;
use Tech\MainKernel\Http\Controllers\Platform\LocalizationController;
use Tech\MainKernel\Platform\Screens\ChangelogScreen;
use Tech\MainKernel\Platform\Screens\ContentMigrationScreen;
use Tech\MainKernel\Providers\Platform\BasePlatformProvider;

final class PlatformProvider extends BasePlatformProvider
{
    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        $items = [
            Menu::make('Общий контент')
                ->slug('share-content')
                ->icon('list')
                ->sort(50)
                ->permission(PermissionType::CONTENT_LIST->value),
        ];
        if (app()->environment('local', 'development')) {
            $items = [
                ...$items,
                Menu::make(__('Контент для миграций'))
                    ->sort(9999)
                    ->route('platform.content-migration')
            ];
        }

        return $items;
    }

    /**
     * Register permissions for the application.
     *
     * @return ItemPermission[]
     */
    public function permissions(): array
    {
        return [];
    }

    public function stylesheets(): array
    {
        return ['/vendor/orchid/css/custom.css'];
    }

    public function routes(Router $router): void
    {
        Route::post('platform/localization', LocalizationController::class)->name('platform.localization.change');
        Route::post('/systems/editor/upload-image', [EditorUploadController::class, 'uploadImage'])->name('dashboard.editor.upload.image');
        Route::post('/systems/editor/upload-video', [EditorUploadController::class, 'uploadVideo'])->name('dashboard.editor.upload.video');
        Route::post('systems/editor/fetch-image', [EditorUploadController::class, 'fetchImage'])->name('dashboard.editor.fetch.image');
        Route::post('/systems/editor/image-list', [EditorUploadController::class, 'imageList'])->name('dashboard.editor.image.list');
        Route::delete('/systems/editor/image/', [EditorUploadController::class, 'imageDelete'])->name('dashboard.editor.image.delete');
        Route::post('/systems/sorting', [SortableController::class, 'saveSortOrder'])->name('platform.systems.sorting');
        // Main
        Route::screen('/main', ChangelogScreen::class)
            ->name(config('platform.index'))
            ->breadcrumbs(
                static fn (Trail $trail) => $trail
                    ->push('Главная', route(config('platform.index')))
            );
        if (app()->environment('local', 'development')) {
            Route::screen('/content-migration', ContentMigrationScreen::class)
                ->name('platform.content-migration')
                ->breadcrumbs(fn (Trail $trail) => $trail
                    ->parent(config('platform.index'))
                    ->push('Контент для миграций'));
        }
    }
}
