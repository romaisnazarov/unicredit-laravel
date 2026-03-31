<?php

declare(strict_types=1);

namespace Tech\Monitor\Providers;

use Illuminate\Support\ServiceProvider;
use Schedule;
use Tech\Monitor\Commands\ReportSupervisorStatus;
use Tech\Monitor\Commands\ServerCommandCommand;

class MonitorServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');

            $this->commands([
                ReportSupervisorStatus::class,
                ServerCommandCommand::class,
            ]);

            //Schedule::command(ReportSupervisorStatus::class)->everyMinute();
            Schedule::command(ServerCommandCommand::class)->everyMinute();
        }
    }

    public function register(): void
    {
        foreach ($this->provides() as $provider) {
            $this->app->register($provider);
        }
    }

    public function provides(): array
    {
        return [
            EventServiceProvider::class,
            PlatformProvider::class,
        ];
    }
}
