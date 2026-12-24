<?php

return [
    'hosted' => env('HOSTED_DEMO', false),
    // Optional local-only seed password. Without it, each new demo account gets a random password.
    'seed_password' => env('DEMO_SEED_PASSWORD'),
];
