<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'primary_model' => env('GEMINI_PRIMARY_MODEL', 'gemini-3.5-flash'),
        'fallback_model' => env('GEMINI_FALLBACK_MODEL', 'gemini-3.5-flash-lite'),
        'timeout' => (int) env('GEMINI_TIMEOUT', 15),
        'description_version' => (int) env('GEMINI_DESCRIPTION_VERSION', 1),
        'rate_limit_per_minute' => (int) env('GEMINI_RATE_LIMIT_PER_MINUTE', 10),
        'retry_cooldown_seconds' => (int) env('GEMINI_RETRY_COOLDOWN_SECONDS', 60),
        'lock_ttl_seconds' => (int) env('GEMINI_LOCK_TTL_SECONDS', 30),
    ],

    'serper' => [
        'api_key' => env('SERPER_API_KEY'),
    ],

];
