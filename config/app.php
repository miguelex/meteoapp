<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'Meteo App'),
    'env' => env('APP_ENV', 'development'),
    'debug' => env('APP_DEBUG', true),
    'url' => env('APP_URL', 'http://localhost:8000'),

    'api' => [
        'openmeteo' => env('OPENMETEO_URL', 'https://api.open-meteo.com/v1'),
        'geocoding' => env('GEOCODING_URL', 'https://geocoding-api.open-meteo.com/v1'),
    ],
];
