<?php

declare(strict_types=1);

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for database operations. This is
    | the connection which will be utilized unless another connection
    | is explicitly specified when you execute a query / statement.
    |
    */

    'default' => env('DB_CONNECTION', 'pgsql'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Below are all of the database connections defined for your application.
    | An example configuration is provided for each database system which
    | is supported by Laravel. You're free to add / remove connections.
    |
    */

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
            'busy_timeout' => null,
            'journal_mode' => null,
            'synchronous' => null,
        ],

        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'mariadb' => [
            'driver' => 'mariadb',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => 'prefer',
        ],

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            // 'encrypt' => env('DB_ENCRYPT', 'yes'),
            // 'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', 'false'),
        ],

        'opensearch' => [
            'driver'       => 'opensearch',
            'hosts'        => explode(',', env('OS_HOSTS', 'http://localhost:9200')),
            'basic_auth'   => [
                'username' => env('OS_USERNAME', ''),
                'password' => env('OS_PASSWORD', ''),
            ],
            'sig_v4'       => [
                'provider' => env('OS_SIG_V4_PROVIDER'),
                'region'   => env('OS_SIG_V4_REGION'),
                'service'  => env('OS_SIG_V4_SERVICE'),
            ],
            'ssl'          => [
                'cert'          => env('OS_SSL_CERT', ''),
                'cert_password' => env('OS_SSL_CERT_PASSWORD', ''),
                'key'           => env('OS_SSL_KEY', ''),
                'key_password'  => env('OS_SSL_KEY_PASSWORD', ''),
                'ca_bundle' => env('OS_SSL_CA_BUNDLE'),
            ],
            'index_prefix' => env('OS_INDEX_PREFIX', false),
            'options'      => [
                'ssl_verification'    => env('OS_OPT_VERIFY_SSL', true),
                'retires'             => env('OS_OPT_RETRIES'),
                'sniff_on_start'      => env('OS_OPT_SNIFF_ON_START'),
                'port_in_host_header' => env('OS_OPT_PORT_HOST_HEADERS'),
            ],
            'error_log_index' => env('OS_ERROR_INDEX', false),
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run on the database.
    |
    */

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as Memcached. You may define your connection settings here.
    |
    */

    'redis' => [

        'client' => env('REDIS_PWS_CLIENT', 'phpredis-sentinel'),

        'options' => [
            'cluster' => env('REDIS_PWS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PWS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
        ],

        'default' => [
            'sentinel_host' => env('REDIS_SENTINEL_PWS_HOST', '127.0.0.1'),
            'sentinel_port' => (int) env('REDIS_SENTINEL_PWS_PORT', 26379),
            'sentinel_service' => env('REDIS_SENTINEL_PWS_SERVICE', 'mymaster'),
            'sentinel_timeout' => (float) env('REDIS_SENTINEL_PWS_TIMEOUT', 0),
            'sentinel_persistent' => env('REDIS_SENTINEL_PWS_PERSISTENT'),
            'sentinel_retry_interval' => (int) env('REDIS_SENTINEL_PWS_RETRY_INTERVAL', 0),
            'sentinel_read_timeout' => (float) env('REDIS_SENTINEL_PWS_READ_TIMEOUT', 0),
            'sentinel_username' => env('REDIS_SENTINEL_PWS_USERNAME'),
            'sentinel_password' => env('REDIS_SENTINEL_PWS_PASSWORD'),

            'connector_retry_attempts' => env('REDIS_PWS_CONNECTOR_RETRY_ATTEMPTS', 5),
            'connector_retry_delay' => env('REDIS_PWS_CONNECTOR_RETRY_DELAY'),

            'database' => (int) env('REDIS_PWS_DB', 0),

            'host' => env('REDIS_PWS_HOST', '127.0.0.1'),
            'port' => env('REDIS_PWS_PORT', '6379'),
            'username' => env('REDIS_PWS_USERNAME'),
            'password' => env('REDIS_PWS_PASSWORD'),
        ],

        'cache' => [
            'sentinel_host' => env('REDIS_SENTINEL_PWS_HOST', '127.0.0.1'),
            'sentinel_port' => (int) env('REDIS_SENTINEL_PWS_PORT', 26379),
            'sentinel_service' => env('REDIS_SENTINEL_PWS_SERVICE', 'mymaster'),
            'sentinel_timeout' => (float) env('REDIS_SENTINEL_PWS_TIMEOUT', 0),
            'sentinel_persistent' => env('REDIS_SENTINEL_PWS_PERSISTENT'),
            'sentinel_retry_interval' => (int) env('REDIS_SENTINEL_PWS_RETRY_INTERVAL', 0),
            'sentinel_read_timeout' => (float) env('REDIS_SENTINEL_PWS_READ_TIMEOUT', 0),
            'sentinel_username' => env('REDIS_SENTINEL_PWS_USERNAME'),
            'sentinel_password' => env('REDIS_SENTINEL_PWS_PASSWORD'),

            'connector_retry_attempts' => env('REDIS_PWS_CONNECTOR_RETRY_ATTEMPTS', 5),
            'connector_retry_delay' => env('REDIS_PWS_CONNECTOR_RETRY_DELAY'),

            'database' => (int) env('REDIS_PWS_CACHE_DB', 1),

            'host' => env('REDIS_PWS_HOST', '127.0.0.1'),
            'port' => env('REDIS_PWS_PORT', '6379'),
            'username' => env('REDIS_PWS_USERNAME'),
            'password' => env('REDIS_PWS_PASSWORD'),
        ],
    ]
];
