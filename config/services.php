<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS, OpenWeather, Open-Meteo, and Nominatim.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Weather & Geocoding External APIs
    |--------------------------------------------------------------------------
    */
    'open_meteo' => [
        'base_url' => env('OPEN_METEO_BASE_URL', 'https://api.open-meteo.com/v1'),
        'timeout'  => (int) env('EXTERNAL_API_TIMEOUT', 5),
    ],

    'openweathermap' => [
        'api_key'  => env('OPENWEATHER_API_KEY', ''),
        'base_url' => env('OPENWEATHER_BASE_URL', 'https://api.openweathermap.org/data/2.5'),
        'timeout'  => (int) env('EXTERNAL_API_TIMEOUT', 5),
    ],

    'nominatim' => [
        'base_url'   => env('NOMINATIM_BASE_URL', 'https://nominatim.openstreetmap.org'),
        'user_agent' => env('NOMINATIM_USER_AGENT', 'CargoTrace-Platform/1.0'),
        'timeout'    => (int) env('EXTERNAL_API_TIMEOUT', 5),
    ],

];
