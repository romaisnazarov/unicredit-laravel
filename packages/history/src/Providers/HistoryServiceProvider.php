<?php

declare(strict_types=1);

namespace Tech\History\Providers;

use Illuminate\Support\ServiceProvider;

final class HistoryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
    }

    public function register(): void
    {
        foreach ($this->provides() as $provider) {
            $this->app->register($provider);
        }
    }

    /**
     * @return class-string[]
     */
    public function provides(): array
    {
        return [
            PlatformProvider::class
        ];
    }
}
