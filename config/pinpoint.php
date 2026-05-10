<?php

return [
    /*
    |--------------------------------------------------------------------------
    | PinPoint Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for PinPoint application including API keys and settings
    |
    */

    'service_area' => [
        'city' => 'Butuan City',
        'province' => 'Agusan del Norte',
        'zip_code' => '8600',
    ],

    'api_keys' => [
        // Geoapify is used for distance calculations (free tier friendly)
        'geoapify' => env('GEOAPIFY_API_KEY', null),
        'mapbox' => env('MAPBOX_ACCESS_TOKEN', null),
        'opencage' => env('OPENCAGE_API_KEY', null),
    ],

    'map' => [
        'provider' => env('MAP_PROVIDER', 'mapbox'), // 'mapbox' or 'google'
        'default_zoom' => 13,
        'default_center' => [
            'lat' => 8.9475, // Butuan City approximate coordinates
            'lng' => 125.5406,
        ],
    ],

    'fare' => [
        'base_fare' => 10.00,
        'currency' => 'PHP',
        'currency_symbol' => '₱',
    ],

    'routes' => [
        'active_routes' => ['R1', 'R2', 'R3', 'R4', 'R5', 'R6', 'R7'],
    ],
];

