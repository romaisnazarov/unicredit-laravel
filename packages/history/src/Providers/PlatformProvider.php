<?php

declare(strict_types=1);

namespace Tech\History\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use Orchid\Platform\ItemPermission;
use Orchid\Screen\Actions\Menu;
use Tabuna\Breadcrumbs\Trail;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\History\Platform\Screens\HistoryListScreen;
use Tech\MainKernel\Providers\Platform\BasePlatformProvider;

final class PlatformProvider extends BasePlatformProvider
{
    public function routes(Router $router): void
    {
        Route::screen('history', HistoryListScreen::class)
            ->name('platform.systems.history')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('История изменений'));
    }

    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        return [
            Menu::make(__('История изменений'))
                ->sort(9998)
                ->route('platform.systems.history')
                ->icon('clock-history')
                ->permission(PermissionType::HISTORY->value),
        ];
    }

    /**
     * Register permissions for the application.
     *
     * @return ItemPermission[]
     */
    public function permissions(): array
    {
        return [
            ItemPermission::group(__('История изменений'))
                ->addPermission(PermissionType::HISTORY->value, __('Действия в разделе')),
        ];
    }
}
