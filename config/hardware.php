<?php

return [

    /*
    |--------------------------------------------------------------------------
    | TechAPI
    |--------------------------------------------------------------------------
    */

    'techapi' => [
        'base_url' => env(
            'TECHAPI_BASE_URL',
            'https://gettechapi.github.io/TechAPI'
        ),

        'timeout' => 30,

        'retry_times' => 2,

        'retry_sleep' => 500,
    ],

    /*
    |--------------------------------------------------------------------------
    | Open GPU DB
    |--------------------------------------------------------------------------
    */

    'open_gpu_db' => [
        'runtime_url' => env(
            'OPEN_GPU_DB_URL',
            'https://raw.githubusercontent.com/onepunk/open-gpu-db/main/dist/runtime.json'
        ),

        'timeout' => 60,
    ],

    /*
    |--------------------------------------------------------------------------
    | TechPowerUp
    |--------------------------------------------------------------------------
    |
    | Keep disabled until the intended API access and response
    | schema have been verified.
    |
    */

    'techpowerup' => [
        'enabled' => false,

        'base_url' => env(
            'TECHPOWERUP_BASE_URL',
            'https://www.techpowerup.com/gpu-specs/api/v1'
        ),

        'api_key' => env('TECHPOWERUP_API_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Synchronization
    |--------------------------------------------------------------------------
    */

    'sync' => [
        'batch_size' => 100,
    ],

];