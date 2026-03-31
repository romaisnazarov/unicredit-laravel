<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Providers;

use Illuminate\Routing\Router;
use Orchid\Platform\ItemPermission;
use Orchid\Screen\Actions\Menu;
use Tabuna\Breadcrumbs\Trail;
use Tech\Auth\Platform\Platform\Screens\Role\RoleEditScreen;
use Tech\Auth\Platform\Platform\Screens\Role\RoleListScreen;
use Tech\Auth\Platform\Platform\Screens\User\UserEditScreen;
use Tech\Auth\Platform\Platform\Screens\User\UserListScreen;
use Tech\Auth\Platform\Platform\Screens\User\UserProfileScreen;
use Tech\MainKernel\Providers\Platform\BasePlatformProvider;

class PlatformProvider extends BasePlatformProvider
{
    public function routes(Router $router): void
    {
        // Platform > Profile
        $router::screen('profile', UserProfileScreen::class)
            ->name('platform.profile')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push(__('Profile'), route('platform.profile')));

        // Platform > System > Users > User
        $router::screen('users/{user}/edit', UserEditScreen::class)
            ->name('platform.systems.users.edit')
            ->breadcrumbs(fn (Trail $trail, $user) => $trail
                ->parent('platform.systems.users')
                ->push($user->name, route('platform.systems.users.edit', $user)));

        // Platform > System > Users > Create
        $router::screen('users/create', UserEditScreen::class)
            ->name('platform.systems.users.create')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.systems.users')
                ->push(__('Create'), route('platform.systems.users.create')));

        // Platform > System > Users
        $router::screen('users', UserListScreen::class)
            ->name('platform.systems.users')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push(__('Users'), route('platform.systems.users')));

        // Platform > System > Roles > Role
        $router::screen('roles/{role}/edit', RoleEditScreen::class)
            ->name('platform.systems.roles.edit')
            ->breadcrumbs(fn (Trail $trail, $role) => $trail
                ->parent('platform.systems.roles')
                ->push($role->name, route('platform.systems.roles.edit', $role)));

        // Platform > System > Roles > Create
        $router::screen('roles/create', RoleEditScreen::class)
            ->name('platform.systems.roles.create')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent('platform.systems.roles')
                ->push(__('Create'), route('platform.systems.roles.create')));

        // Platform > System > Roles
        $router::screen('roles', RoleListScreen::class)
            ->name('platform.systems.roles')
            ->breadcrumbs(fn (Trail $trail) => $trail
                ->parent(config('platform.index'))
                ->push(__('Roles'), route('platform.systems.roles')));
    }

    public function menu(): array
    {
        return [
            Menu::make(__('Users'))
                ->sort(9999)
                ->icon('bs.people')
                ->route('platform.systems.users')
                ->permission('platform.systems.users')
                ->title(__('Access Controls')),

            Menu::make(__('Роли CMS'))
                ->sort(9999)
                ->icon('bs.lock')
                ->route('platform.systems.roles')
                ->permission('platform.systems.roles'),
        ];
    }

    public function permissions(): array
    {
        return [
            ItemPermission::group(__('System'))
                ->addPermission('platform.systems.roles', __('Roles'))
                ->addPermission('platform.systems.users', __('Users')),
        ];
    }
}
