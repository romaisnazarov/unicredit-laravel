<?php

declare(strict_types=1);

namespace Tech\Atm\Office\Providers;

use Illuminate\Routing\Router;
use Orchid\Platform\ItemPermission;
use Orchid\Screen\Actions\Menu;
use Tabuna\Breadcrumbs\Trail;
use Tech\Atm\Office\Model\Attribute;
use Tech\Atm\Office\Platform\Screens\Attributes\AttributeEditScreen;
use Tech\Atm\Office\Platform\Screens\Attributes\AttributeListScreen;
use Tech\Atm\Office\Platform\Screens\Import\ImportEditScreen;
use Tech\Atm\Office\Platform\Screens\Import\ImportListScreen;
use Tech\Atm\Office\Platform\Screens\Schedule\LabelListScreen;
use Tech\Atm\Office\Platform\Screens\Schedule\ScheduleEditScreen;
use Tech\Atm\Office\Platform\Screens\Schedule\ScheduleListScreen;
use Tech\Atm\Office\Platform\Screens\SegmentsTime\SegmentTimeListScreen;
use Tech\Auth\Platform\Enums\PermissionType;
use Tech\MainKernel\Providers\Platform\BasePlatformProvider;

class PlatformProvider extends BasePlatformProvider
{
    public function routes(Router $router): void
    {
        $router->screen('/atm-offices/attributes', AttributeListScreen::class)
            ->name('platform.systems.atm-office.attribute.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Атрибуты'));

        $router->screen('/atm-offices/attributes/create', AttributeEditScreen::class)
            ->name('platform.systems.atm-office.attribute.create')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Создание атрибута'));

        $router->screen('/atm-offices/attributes/{attribute}/edit', AttributeEditScreen::class)
            ->name('platform.systems.atm-office.attribute.edit')
            ->breadcrumbs(fn (Trail $trail, Attribute $attribute) => $trail
                ->parent(config('platform.index'))
                ->push('Редактирование атрибута '.$attribute->tod?->name));

        $router->screen('/imports/{import}/edit', ImportEditScreen::class)
            ->name('platform.systems.import.edit')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Редактирование импорта'));

        $router->screen('/imports', ImportListScreen::class)
            ->name('platform.systems.import.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Импорты'));

        $router->screen('/atm-offices/segments-time', SegmentTimeListScreen::class)
            ->name('platform.systems.atm-office.segments.time.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Сегменты времени'));

        $router->screen('/atm-offices/schedule', ScheduleListScreen::class)
            ->name('platform.systems.atm-office.schedule.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Расписания'));

        $router->screen('/atm-offices/schedule/create', ScheduleEditScreen::class)
            ->name('platform.systems.atm-office.schedule.create')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Создание расписания'));

        $router->screen('/atm-offices/schedule/{schedule}/edit', ScheduleEditScreen::class)
            ->name('platform.systems.atm-office.schedule.edit')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Редактирование расписания'));

        $router->screen('/atm-offices/schedule-label', LabelListScreen::class)
            ->name('platform.systems.atm-office.schedule.label.list')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push('Лейблы расписания'));
    }

    public function menu(): array
    {
        return [
            Menu::make(__('Офисы и банкоматы'))
                ->active(['*atm-offices*', 'import*'])
                ->icon('bs.building')
                ->sort(100)
                ->list([
                    Menu::make(__('Атрибуты'))->route('platform.systems.atm-office.attribute.list'),
                    Menu::make(__('Сегменты времени'))->route('platform.systems.atm-office.segments.time.list'),
                    Menu::make(__('Импорты'))->route('platform.systems.import.list'),
                    Menu::make(__('Расписания'))->route('platform.systems.atm-office.schedule.list'),
                    Menu::make(__('Лейблы расписания'))->route('platform.systems.atm-office.schedule.label.list'),
                ])
                ->permission(PermissionType::ATM_LIST->value),
        ];
    }

    public function permissions(): array
    {
        return [
            ItemPermission::group(__('Офисы и банкоматы'))
                ->addPermission(PermissionType::ATM_LIST->value, 'Видимость')
                ->addPermission(PermissionType::ATM_CREATE->value, 'Создание')
                ->addPermission(PermissionType::ATM_UPDATE->value, 'Обновление')
                ->addPermission(PermissionType::ATM_DELETE->value, 'Удаление'),
        ];
    }
}
