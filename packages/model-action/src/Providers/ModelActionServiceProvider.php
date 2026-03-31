<?php

declare(strict_types=1);

namespace Tech\Model\Action\Providers;

use Illuminate\Support\ServiceProvider;
use Tech\Model\Action\Console\Commands\ShowRelationTreeCommand;
use Tech\Model\Action\Services\Virtual\VirtualTreeRegistry;

class ModelActionServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->singleton(VirtualTreeRegistry::class, static fn () => new VirtualTreeRegistry());
    }

    public function register(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                ShowRelationTreeCommand::class
            ]);
        }
    }
}
