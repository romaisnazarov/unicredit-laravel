<?php

declare(strict_types=1);

namespace Tech\MainKernel\Providers;

use Tech\MainKernel\Queue\DatabaseConnector;

class QueueServiceProvider extends \Illuminate\Queue\QueueServiceProvider
{
    public function boot(): void
    {
        $manager = $this->app['queue'];
        $manager->addConnector('dc_database', fn () => new DatabaseConnector($this->app['db']));
    }
}
