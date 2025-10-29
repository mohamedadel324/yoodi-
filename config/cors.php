<?php

return [
    'paths' => ['api/*', 'filament/*', 'storage/*'], // Ensure these paths are covered.

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'], // Replace '*' with 'https://your-domain.com' for better security.

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
