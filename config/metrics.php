<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Metrics Storage Driver
    |--------------------------------------------------------------------------
    |
    | Defines where the collected metrics will be stored.
    | Supported: "memory", "redis"
    |
    | Default is "memory", which keeps metrics in application memory.
    | If you want persistence or multi-instance sharing, use "redis".
    |
    */
    'driver' => env('METRICS_DRIVER', 'memory'),

    /*
    |--------------------------------------------------------------------------
    | Redis Connection Settings
    |--------------------------------------------------------------------------
    |
    | When using the "redis" driver, these settings define the Redis
    | connection details used for storing metrics. Each environment
    | variable can be customized per deployment.
    |
    | - host: Redis server hostname or IP.
    | - port: Redis server port (default: 6379).
    | - database: Redis database index used specifically for metrics.
    | - username: Optional authentication for Redis.
    | - password: Optional authentication for Redis.
    |
    */
    'redis' => [
        'client' => env('METRICS_REDIS_PWS_CLIENT', 'phpredis'),

        // DEV
        'host' => env('REDIS_PWS_METRICS_HOST', '127.0.0.1'),
        'port' => env('REDIS_PWS_METRICS_PORT', 6379),
        'database' => (int)env('REDIS_PWS_METRICS_DB', 3),
        'username' => env('REDIS_PWS_METRICS_USERNAME', null),
        'password' => env('REDIS_PWS_METRICS_PASSWORD', null),

        // PROD
        'sentinel' => str_contains(env('METRICS_REDIS_PWS_CLIENT', ''), 'sentinel'),
        'sentinel_host' => env('METRICS_REDIS_PWS_SENTINEL_HOST', env('METRICS_REDIS_PWS_HOST', '127.0.0.1')),
        'sentinel_port' => (int)env('METRICS_REDIS_PWS_SENTINEL_PORT', 26379),
        'sentinel_service' => env('METRICS_REDIS_PWS_SENTINEL_SERVICE', 'mymaster'),
        'sentinel_timeout' => (float)env('METRICS_REDIS_PWS_SENTINEL_TIMEOUT', 0),
        'sentinel_persistent' => env('METRICS_REDIS_PWS_SENTINEL_PERSISTENT', false),
        'sentinel_retry_interval' => (int)env('METRICS_REDIS_PWS_SENTINEL_RETRY_INTERVAL', 0),
        'sentinel_read_timeout' => (float)env('METRICS_REDIS_PWS_SENTINEL_READ_TIMEOUT', 0),
        'sentinel_username' => env('METRICS_REDIS_PWS_SENTINEL_USERNAME'),
        'sentinel_password' => env('METRICS_REDIS_PWS_SENTINEL_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Monitored Queues
    |--------------------------------------------------------------------------
    |
    | List of Laravel queues that should be monitored for backlog size.
    | These queues will be checked by MetricsQueueBacklogCommand, and
    | the number of pending jobs will be pushed as metrics.
    |
    | Example:
    |   ['default', 'emails', 'notifications']
    |
    */
    'queues' => [
        'default'
    ]
];
