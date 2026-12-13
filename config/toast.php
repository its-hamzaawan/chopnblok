<?php

declare(strict_types=1);

return [
    'enabled' => env('TOAST_API_ENABLED', false),

    'base_url' => rtrim(
        (string) env(
            'TOAST_API_BASE_URL',
            'https://ws-api.toasttab.com'
        ),
        '/'
    ),

    'client_id' => env('TOAST_API_CLIENT_ID'),

    'client_secret' => env('TOAST_API_CLIENT_SECRET'),

    'restaurant_guid' => env('TOAST_RESTAURANT_GUID'),

    'timeout' => (int) env('TOAST_API_TIMEOUT', 15),

    'connect_timeout' => (int) env(
        'TOAST_API_CONNECT_TIMEOUT',
        5
    ),

    'retry_times' => (int) env(
        'TOAST_API_RETRY_TIMES',
        3
    ),

    'retry_sleep_ms' => (int) env(
        'TOAST_API_RETRY_SLEEP_MS',
        200
    ),

    'token_ttl_buffer' => (int) env(
        'TOAST_API_TOKEN_TTL_BUFFER',
        120
    ),

    'verify_ssl' => filter_var(
        env('TOAST_API_VERIFY_SSL', true),
        FILTER_VALIDATE_BOOL
    ),
];