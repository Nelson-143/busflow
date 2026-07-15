<?php

return [
    'name' => env('PRODUCT_NAME', 'BusFlow'),
    'tagline' => env('PRODUCT_TAGLINE', 'Simple for passengers. Focused for staff. Powerful for operators.'),
    'description' => env(
        'PRODUCT_DESCRIPTION',
        'BusFlow connects passenger booking, parcel transport, branches, fleet operations, payments, and reconciliation for intercity bus companies.'
    ),
    'operator_host' => env('OPERATOR_HOST', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
    'support_email' => env('PRODUCT_SUPPORT_EMAIL', env('MAIL_FROM_ADDRESS')),
];
