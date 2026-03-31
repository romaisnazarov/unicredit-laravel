<?php

declare(strict_types=1);

namespace Tech\Metrics\Support;

use RedisSentinel;
use RuntimeException;

/**
 * Class RedisMetricsConnector
 *
 * Provides a unified way to connect to Redis used specifically for metrics.
 * Automatically handles Sentinel configuration for production environments.
 *
 * This helper should be used in commands or services that need
 * to store temporary metric-related data directly in Redis.
 */
/**
 * Provides unified Redis connection configuration for metrics.
 *
 * Used by both:
 *  - Prometheus Redis adapter
 *  - Custom runtime metrics storage (e.g., leak detection)
 */
class RedisMetricsConnection
{
    /**
     * Resolve connection details for metrics Redis (host, port, password, etc.)
     *
     * @return array{host: string, port: int, password?: ?string, database?: int, timeout?: float, read_timeout?: float, persistent_connections?: bool}
     */
    public static function resolve(): array
    {
        $config = config('metrics.redis', []);
        $isSentinel = (bool)($config['sentinel'] ?? false);

        if ($isSentinel) {
            $sentinel = new RedisSentinel([
                'host' => $config['sentinel_host'] ?? '127.0.0.1',
                'port' => (int)($config['sentinel_port'] ?? 26379),
            ]);

            $service = $config['sentinel_service'] ?? 'mymaster';
            $master = $sentinel->getMasterAddrByName($service);

            if (!is_array($master) || count($master) < 2) {
                throw new RuntimeException(
                    sprintf("Unable to resolve Redis master for service '%s' via Sentinel.", $service)
                );
            }

            [$host, $port] = $master;
        } else {
            $host = $config['host'] ?? '127.0.0.1';
            $port = (int)($config['port'] ?? 6379);
        }

        return [
            'host' => $host,
            'port' => $port,
            'password' => $config['password'] ?? null,
            'database' => (int)($config['database'] ?? 0),
            'timeout' => (float)($config['timeout'] ?? 0.1),
            'read_timeout' => (float)($config['read_timeout'] ?? 10.0),
            'persistent_connections' => (bool)($config['persistent'] ?? false),
        ];
    }
}
