<?php

// portfolio demo: quick sign in buttons, a banner, codes shown on screen
return [
    'enabled' => (bool) env('DEMO_MODE', false),

    // seed the demo customer and sample orders
    'seed' => (bool) env('SEED_DEMO', env('APP_ENV') !== 'production'),

    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@neurocooki.test'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],

    'customer' => [
        'email' => env('DEMO_CUSTOMER_EMAIL', 'customer@neurocooki.test'),
        'password' => env('DEMO_CUSTOMER_PASSWORD', 'password'),
    ],
];
