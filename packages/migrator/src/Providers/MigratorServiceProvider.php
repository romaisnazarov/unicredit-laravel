<?php

declare(strict_types=1);

namespace Tech\Migrator\Providers;

use Illuminate\Support\ServiceProvider;
use Tech\Migrator\Console\Commands\CreateMigrationCommand;
use Tech\Migrator\Console\Commands\CreateMigrationsFromDatabase;
use Tech\Migrator\Console\Commands\MigrationPint;
use Tech\Migrator\Console\Commands\ShowCanMigrationCommand;
use Tech\Migrator\Services\RegisterMigration;

final class MigratorServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->singleton(RegisterMigration::class);

        $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
        $this->commands([
            CreateMigrationCommand::class,
            CreateMigrationsFromDatabase::class,
            ShowCanMigrationCommand::class,
            MigrationPint::class,
        ]);
    }
}
