<?php

declare(strict_types=1);

namespace Tech\Metrics\Facades;

use Illuminate\Support\Facades\Facade;
use Tech\Metrics\Services\MetricsCollectorInterface;

/**
 * Facade for MetricsCollectorInterface.
 *
 * Provides a convenient static interface for recording metrics.
 *
 * @method static void increment(string $namespace, string $metric, array $labels = [])
 * @method static void observe(string $namespace, string $metric, float $value, array $labels = [])
 * @method static mixed getRegistry()
 */
class Metrics extends Facade
{
    /**
     * Get the registered name of the component in the container.
     */
    protected static function getFacadeAccessor(): string
    {
        return MetricsCollectorInterface::class;
    }
}
