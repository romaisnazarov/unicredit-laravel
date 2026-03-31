<?php

declare(strict_types=1);

namespace Tech\Metrics\Factories;

use Prometheus\Storage\InMemory;
use Prometheus\Storage\Redis;
use InvalidArgumentException;
use Tech\Metrics\Support\RedisMetricsConnection;
use RuntimeException;

/**
 * Class MetricsAdapterFactory
 *
 * Factory to create Prometheus metric storage adapters.
 * Supports 'memory' and 'redis' drivers.
 */
class MetricsAdapterFactory
{
    /**
     * Create a Prometheus storage adapter instance based on the driver.
     *
     * @param string $driver The storage driver to use ('memory' or 'redis').
     *
     * @throws InvalidArgumentException if the driver is unsupported.
     */
    public static function make(string $driver): InMemory|Redis
    {
        return match ($driver) {
            'redis'  => self::createRedisAdapter(),
            'memory' => new InMemory(),
            default  => throw new InvalidArgumentException(
                "Unsupported metrics driver: {$driver}"
            ),
        };
    }

    /**
     * Create a Redis adapter for Prometheus metrics.
     * Automatically handles Sentinel configuration if enabled.
     *
     *
     * @throws RuntimeException If Sentinel is enabled but the master cannot be resolved.
     */
    protected static function createRedisAdapter(): Redis
    {
        $connection = RedisMetricsConnection::resolve();
        return new Redis($connection);
    }
}
