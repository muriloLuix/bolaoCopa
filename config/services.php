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

    // Footballdata.io — chave fica SÓ no servidor (nunca no browser). Consumida pelo
    // proxy App\Http\Controllers\FootballdataController (rota GET /api/footballdata/*).
    'footballdata' => [
        'key' => env('FOOTBALLDATA_KEY'),
        'base_url' => env('FOOTBALLDATA_BASE_URL', 'https://footballdata.io/api/v1'),
        'wc_league_id' => env('FOOTBALLDATA_WC_LEAGUE_ID'),
        // Token para sync manual em GET /atualizar-api?token=...
        'sync_secret' => env('FOOTBALLDATA_SYNC_SECRET'),
    ],

];
