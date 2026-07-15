<?php

return [
    'lipa' => [
        'provider' => 'YAS',
        'number' => '45880346',
        'beneficiary' => 'Romansofts',
    ],

    'formspree' => [
        'payment_proof_url' => env('FORMSPREE_PAYMENT_PROOF_URL', 'https://formspree.io/f/xbdweqol'),
    ],

    'trial_days' => 7,

    'tiers' => [
        'flow_start' => [
            'label' => 'Flow Start',
            'features' => [
                'dashboard',
                'front_desk',
                'dispatch',
                'driver_portal',
                'customers',
                'basic_finance',
            ],
        ],
        'flow_scale' => [
            'label' => 'Flow Scale',
            'features' => [
                'dashboard',
                'front_desk',
                'dispatch',
                'driver_portal',
                'finance',
                'warehouse',
                'reports',
            ],
        ],
        'flow_core' => [
            'label' => 'Flow Core',
            'features' => ['*'],
        ],
        'flow_custom' => [
            'label' => 'Flow Custom',
            'features' => ['custom'],
        ],
    ],
];
