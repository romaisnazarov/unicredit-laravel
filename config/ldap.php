<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Default LDAP Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the LDAP connections below you wish
    | to use as your default connection for all LDAP operations. Of
    | course you may add as many connections you'd like below.
    |
    */

    'default' => env('LDAP_CONNECTION', 'default'),

    /*
    |--------------------------------------------------------------------------
    | LDAP Connections
    |--------------------------------------------------------------------------
    |
    | Below you may configure each LDAP connection your application requires
    | access to. Be sure to include a valid base DN - otherwise you may
    | not receive any results when performing LDAP search operations.
    |
    */

    'connections' => [

        'default' => [
            'hosts' => [env('LDAP_HOST', '127.0.0.1')],
            'username' => env('LDAP_USERNAME', 'cn=user,dc=local,dc=com'),
            'password' => env('LDAP_PASSWORD', 'secret'),
            'port' => env('LDAP_PORT', 389),
            'base_dn' => env('LDAP_BASE_DN', 'dc=local,dc=com'),
            'timeout' => env('LDAP_TIMEOUT', 5),
            'use_ssl' => env('LDAP_SSL', false),
            'use_tls' => env('LDAP_TLS', false),
            'use_sasl' => env('LDAP_SASL', false),
            'sasl_options' => [
                // 'mech' => 'GSSAPI',
            ],
            'options' => array_filter([
                LDAP_OPT_X_TLS_CACERTFILE => env('LDAP_OPT_X_TLS_CACERTFILE'),
                LDAP_OPT_X_TLS_CERTFILE => env('LDAP_OPT_X_TLS_CERTFILE'),
                LDAP_OPT_X_TLS_KEYFILE => env('LDAP_OPT_X_TLS_KEYFILE')
            ]),
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | LDAP Logging
    |--------------------------------------------------------------------------
    |
    | When LDAP logging is enabled, all LDAP search and authentication
    | operations are logged using the default application logging
    | driver. This can assist in debugging issues and more.
    |
    */

    'logging' => [
        'enabled' => env('LDAP_LOGGING', true),
        'channel' => env('LOG_CHANNEL', 'stack'),
        'level' => env('LOG_LEVEL', 'info'),
    ],

    /*
    |--------------------------------------------------------------------------
    | LDAP Cache
    |--------------------------------------------------------------------------
    |
    | LDAP caching enables the ability of caching search results using the
    | query builder. This is great for running expensive operations that
    | may take many seconds to complete, such as a pagination request.
    |
    */

    'cache' => [
        'enabled' => env('LDAP_CACHE', false),
        'driver' => env('CACHE_DRIVER', 'file'),
    ],

    /*
    |--------------------------------------------------------------------------
    | LDAP User Search Configuration
    |--------------------------------------------------------------------------
    |
    | Configure how users are searched in LDAP directory.
    | These settings allow customization for different LDAP implementations
    | (Active Directory, OpenLDAP, etc.)
    |
    */

    'user_search' => [
        /*
         * LDAP filter for user search
         * Leave empty to use default objectClasses from User model
         * Example for Active Directory:
         * (&(objectCategory=Person)(!(userAccountControl:1.2.840.113556.1.4.803:=2)))
         * Example for OpenLDAP: leave empty or use objectClasses
         */
        'filter' => env('LDAP_USER_FILTER', ''),

        /*
         * Attributes to search user by login
         * Comma-separated list of LDAP attributes
         * Example: sAMAccountName,mail,userPrincipalName,cn
         */
        'attributes' => array_filter(
            array_map('trim', explode(',', env('LDAP_USER_SEARCH_ATTRIBUTES', 'sAMAccountName,mail,userPrincipalName,cn'))),
            static fn ($attr) => !empty($attr)
        ),

        /*
         * Default email domain for users without mail attribute
         * Used as fallback when generating email from sAMAccountName
         * Example: @imb.ru, @company.com
         */
        'default_email_domain' => env('LDAP_DEFAULT_EMAIL_DOMAIN', '@tmp.ru'),
    ],

    /*
     * LDAP attribute containing user groups/roles
     * For Active Directory: 'memberOf'
     * For OpenLDAP: 'memberOf' or other attribute
     */
    'role_field' => env('LDAP_ROLE_FIELD', 'memberOf'),
];
