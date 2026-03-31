<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Request;
use Tech\Auth\Platform\Http\Context\Context;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->singleton(Context::class, static fn () => new Context()->run());
        Request::macro('getContext', static fn () => app(Context::class));
    }
}
