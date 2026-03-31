<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;
use Orchid\Platform\Dashboard;
use Tech\Auth\Platform\Http\Controllers\LoginController;
use Tech\MainKernel\Enums\AppScopeEnum;

class AuthPlatformRouteServiceProvider extends RouteServiceProvider
{
    public function map(): void
    {
        match (true) {
            $this->isPrivate() => $this->privateRoutes(),
            $this->isPublic() => $this->publicRoutes()
        };
    }

    protected function privateRoutes(): void
    {
        Route::domain((string)config('platform.domain'))
            ->prefix(Dashboard::prefix('/'))
            ->as('platform.')
            ->middleware(config('platform.middleware.public'))
            ->group(static function (): void {
                Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
                Route::middleware('throttle:60,1')
                    ->post('login', [LoginController::class, 'login'])
                    ->name('login.auth');

                Route::get('lock', [LoginController::class, 'resetCookieLockMe'])->name('login.lock');
                Route::get('auth-callback', [LoginController::class, 'callback'])->name('login.callback');
                Route::get('auth-keycloak', [LoginController::class, 'keycloak'])->name('login.keycloak');
            });
    }

    protected function publicRoutes(): void
    {
    }

    protected function isPrivate(): bool
    {
        return AppScopeEnum::PRIVATE->is(config('app.scope')) || AppScopeEnum::FULL->is(config('app.scope'));
    }

    protected function isPublic(): bool
    {
        return AppScopeEnum::PUBLIC->is(config('app.scope')) || AppScopeEnum::FULL->is(config('app.scope'));
    }
}
