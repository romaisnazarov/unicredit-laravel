<?php

declare(strict_types=1);

namespace Tech\Exchange\Rates\Providers;

use Illuminate\Routing\Router;
use Orchid\Platform\ItemPermission;
use Orchid\Screen\Actions\Menu;
use Tabuna\Breadcrumbs\Trail;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\Exchange\Rates\Platform\Screens\CurrencyRateListScreen;
use Tech\MainKernel\Providers\Platform\BasePlatformProvider;

final class PlatformProvider extends BasePlatformProvider
{
    public function routes(Router $router): void
    {
        $router->screen('/currency-rates', CurrencyRateListScreen::class)
            ->name('platform.systems.currency.rate.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Валюты'));
    }

    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        return [
            Menu::make(__('Валюты'))
                ->sort(100)
                ->icon('bs.cash')
                ->route('platform.systems.currency.rate.list')
                ->permission(PermissionType::CURRENCY_LIST->value),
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
            ItemPermission::group(__('Валюты'))
                ->addPermission(PermissionType::CURRENCY_LIST->value, __('Видимость'))
                ->addPermission(PermissionType::CURRENCY_ACTION->value, __('Действия в разделе'))
        ];
    }
}
