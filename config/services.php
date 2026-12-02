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

    'razorpay' => [
        'key_id' => env('RAZORPAY_KEY_ID'),
        'key_secret' => env('RAZORPAY_KEY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
    ],

    'payment_flow' => env('PAYMENT_FLOW', 'manual'), // 'manual' or 'gateway'

    'payment_details' => [
        'bank_name' => env('BANK_NAME', 'State Bank of India'),
        'account_name' => env('BANK_ACCOUNT_NAME', "Ananda's Seva Sadana Trust"),
        'account_number' => env('BANK_ACCOUNT_NUMBER', '12345678901'),
        'ifsc_code' => env('BANK_IFSC', 'SBIN0001234'),
        'branch' => env('BANK_BRANCH', 'Main Branch'),
        'upi_id' => env('UPI_ID', 'anandasevasadana@upi'),
    ],

];
