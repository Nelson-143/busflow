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

    'africastalking' => [
        'username' => env('AFRICASTALKING_USERNAME'),
        'api_key' => env('AFRICASTALKING_API_KEY'),
        'from' => env('AFRICASTALKING_FROM'),
        'enqueue' => env('AFRICASTALKING_ENQUEUE', true),
        'default_country_code' => env('AFRICASTALKING_DEFAULT_COUNTRY_CODE', '255'),
    ],

    'zoho' => [
        'client_id' => env('ZOHO_CLIENT_ID', env('ZOHO_BOOKS_CLIENT_ID')),
        'client_secret' => env('ZOHO_CLIENT_SECRET', env('ZOHO_BOOKS_CLIENT_SECRET')),
        'redirect_uri' => env('ZOHO_REDIRECT_URI', rtrim((string) env('APP_URL'), '/').'/books/zoho/callback'),
        'accounts_url' => env('ZOHO_ACCOUNTS_URL', 'https://accounts.zoho.com'),
        'books_url' => env('ZOHO_BOOKS_URL', 'https://books.zoho.com'),
        'books_api_url' => env('ZOHO_BOOKS_API_URL', 'https://www.zohoapis.com/books/v3'),
    ],

];
