<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Providers;

use Illuminate\Auth\AuthManager;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Orchid\Platform\Models\Role;
use SocialiteProviders\Keycloak\Provider;
use SocialiteProviders\Manager\SocialiteWasCalled;
use Tech\Auth\Platform\AuthProviders\MultiAuthProvider;
use Tech\Auth\Platform\Console\Commands\CreateAdminCommand;
use Tech\Auth\Platform\Console\Commands\MakeUserAdminCommand;
use Tech\Auth\Platform\Models\User;
use Tech\Auth\Platform\Observers\RoleObserver;
use Tech\Auth\Platform\Observers\UserObserver;

class AuthPlatformServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'auth-platform');

        User::observe(UserObserver::class);
        Role::observe(RoleObserver::class);

        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
            $this->commands([
                MakeUserAdminCommand::class,
                CreateAdminCommand::class,
            ]);
        }
    }
    /**
     * @throws BindingResolutionException
     */
    public function register(): void
    {
        Event::listen(static function (SocialiteWasCalled $event): void {
            $event->extendSocialite('keycloak', Provider::class);
        });

        $this->app->make(AuthManager::class)->provider('multi-provider', static fn () => new MultiAuthProvider());

        foreach ($this->provides() as $provider) {
            $this->app->register($provider);
        }
    }

    public function provides(): array
    {
        return [
            AuthPlatformRouteServiceProvider::class,
            PlatformProvider::class
        ];
    }
}
