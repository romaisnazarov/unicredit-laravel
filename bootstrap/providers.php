<?php

declare(strict_types=1);

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\ModelObserverServiceProvider::class,
    PDPhilip\OpenSearch\OpenSearchServiceProvider::class,
    Tech\MainKernel\Providers\MainKernelServiceProvider::class,
    Tech\Metrics\Providers\MetricsServiceProvider::class,
];
