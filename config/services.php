<?php

return [
    'ai' => [
        'provider' => env('AI_PROVIDER', 'gemini'),
        'key' => env('AI_API_KEY'),
        'model' => env('AI_MODEL', 'gemini-3-flash-preview'),
        // Gemini only: tried when the main model is busy (5xx) or times out. Empty disables it.
        'fallback_model' => env('AI_FALLBACK_MODEL', 'gemini-3.6-flash'),
        'url' => env('AI_API_URL', 'https://generativelanguage.googleapis.com/v1beta'),
        // Gemini 3 thinking level: minimal | low | medium | high. Lower answers faster.
        'thinking_level' => env('AI_THINKING_LEVEL', 'medium'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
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

];
