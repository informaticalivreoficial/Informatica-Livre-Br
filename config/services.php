<?php

return [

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
    'paghiper' => [
        'api_key' => env('PAGHIPER_API_KEY'),
        'token' => env('PAGHIPER_API_TOKEN'),
        'url' => env('PAGHIPER_API_URL'),
        'notification_url' => env('PAGHIPER_NOTIFICATION_URL'),
    ],

    'pagbank' => [
        'token' => env('PAGBANK_TOKEN'),
        'webhook_token' => env('PAGBANK_WEBHOOK_TOKEN') ?: env('PAGBANK_TOKEN'),
        'sandbox' => env('PAGBANK_SANDBOX', true),
        'url' => env(
            'PAGBANK_URL',
            env('PAGBANK_SANDBOX', true)
                ? 'https://sandbox.api.pagseguro.com'
                : 'https://api.pagseguro.com'
        ),
    ],

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'cloudflare' => [
        'token' => env('CLOUDFLARE_API_TOKEN'),
        'zone_id' => env('CLOUDFLARE_ZONE_ID'),
    ],

    'social' => [
        'webhook_url' => env('MAKE_SOCIAL_WEBHOOK_URL'),
        'facebook_page' => env('CLIENT_SOCIAL_FACEBOOK_PAGE'),
        'facebook_author' => env('CLIENT_SOCIAL_FACEBOOK_AUTHOR'),
        'facebook_app' => env('CLIENT_SOCIAL_FACEBOOK_APP'),
        'twitter_creator' => env('CLIENT_SOCIAL_TWITTER_CREATOR'),
        'twitter_publisher' => env('CLIENT_SOCIAL_TWITTER_PUBLISHER'),
    ],

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
    ],

];
