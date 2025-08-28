<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Tenant Database Connection
    |--------------------------------------------------------------------------
    |
    | This configuration is used for connecting to tenant databases.
    |
    */
    'database' => [
        'host' => env('TENANT_DB_HOST', '127.0.0.1'),
        'port' => env('TENANT_DB_PORT', '3306'),
        'database' => env('TENANT_DB_DATABASE', 'riskwise_tenant'),
        'username' => env('TENANT_DB_USERNAME', 'riskwise'),
        'password' => env('TENANT_DB_PASSWORD', 'secret'),
    ],
];