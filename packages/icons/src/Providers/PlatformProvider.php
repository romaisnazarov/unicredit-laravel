<?php

declare(strict_types=1);

namespace Tech\Icons\Providers;

use Illuminate\Routing\Router;
use Orchid\Platform\ItemPermission;
use Orchid\Screen\Actions\Menu;
use Tabuna\Breadcrumbs\Trail;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Icons\Orchid\Screens\IconListScreen;
use Tech\MainKernel\Providers\Platform\BasePlatformProvider;

final class PlatformProvider extends BasePlatformProvider
{
    public function routes(Router $router): void
    {
        $router->screen('icons', IconListScreen::class)
            ->name('platform.icons.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Иконки'));
    }

    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        return [
            Menu::make(__('Иконки'))
                ->icon('bs.scissors')
                ->route('platform.icons.list')
                ->sort(config('svg-reuser.menu_sort', 999))
                ->permission(PermissionType::CONTENT_LIST->value),
        ];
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
        return [
            '/vendor/svg-reuser/platform.css'
        ];
    }

    public function scripts(): array
    {
        return [
            '/vendor/svg-reuser/platform.js'
        ];
    }
}
