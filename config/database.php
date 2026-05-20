<?php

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

    'default' => env('DB_CONNECTION', 'sqlite'),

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

        'survival_mariadb' => [
            'driver' => 'mariadb',
            'url' => env('SURVIVAL_DB_URL'),
            'host' => env('SURVIVAL_DB_HOST', '127.0.0.1'),
            'port' => env('SURVIVAL_DB_PORT', '3306'),
            'database' => env('SURVIVAL_DB_DATABASE', 'laravel'),
            'username' => env('SURVIVAL_DB_USERNAME', 'root'),
            'password' => env('SURVIVAL_DB_PASSWORD', ''),
            'unix_socket' => env('SURVIVAL_DB_SOCKET', ''),
            'charset' => env('SURVIVAL_DB_CHARSET', 'utf8mb4'),
            'collation' => env('SURVIVAL_DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'skyblock_mariadb' => [
            'driver' => 'mariadb',
            'url' => env('SKYBLOCK_DB_URL'),
            'host' => env('SKYBLOCK_DB_HOST', '127.0.0.1'),
            'port' => env('SKYBLOCK_DB_PORT', '3306'),
            'database' => env('SKYBLOCK_DB_DATABASE', 'laravel'),
            'username' => env('SKYBLOCK_DB_USERNAME', 'root'),
            'password' => env('SKYBLOCK_DB_PASSWORD', ''),
            'unix_socket' => env('SKYBLOCK_DB_SOCKET', ''),
            'charset' => env('SKYBLOCK_DB_CHARSET', 'utf8mb4'),
            'collation' => env('SKYBLOCK_DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'creative_mariadb' => [
            'driver' => 'mariadb',
            'url' => env('CREATIVE_DB_URL'),
            'host' => env('CREATIVE_DB_HOST', '127.0.0.1'),
            'port' => env('CREATIVE_DB_PORT', '3306'),
            'database' => env('CREATIVE_DB_DATABASE', 'laravel'),
            'username' => env('CREATIVE_DB_USERNAME', 'root'),
            'password' => env('CREATIVE_DB_PASSWORD', ''),
            'unix_socket' => env('CREATIVE_DB_SOCKET', ''),
            'charset' => env('CREATIVE_DB_CHARSET', 'utf8mb4'),
            'collation' => env('CREATIVE_DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'hardcore_mariadb' => [
            'driver' => 'mariadb',
            'url' => env('HARDCORE_DB_URL'),
            'host' => env('HARDCORE_DB_HOST', '127.0.0.1'),
            'port' => env('HARDCORE_DB_PORT', '3306'),
            'database' => env('HARDCORE_DB_DATABASE', 'laravel'),
            'username' => env('HARDCORE_DB_USERNAME', 'root'),
            'password' => env('HARDCORE_DB_PASSWORD', ''),
            'unix_socket' => env('HARDCORE_DB_SOCKET', ''),
            'charset' => env('HARDCORE_DB_CHARSET', 'utf8mb4'),
            'collation' => env('HARDCORE_DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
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

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
        ],

    ],

];
