<?php

declare(strict_types=1);

return [
    'cookie_name' => env('GUEST_TOKEN_COOKIE', 'guest_token'),
    'cookie_minutes' => (int) env('GUEST_TOKEN_COOKIE_MINUTES', 60 * 24 * 180),
    'cookie_domain' => env('GUEST_TOKEN_COOKIE_DOMAIN'),
    'cookie_secure' => filter_var(env('GUEST_TOKEN_COOKIE_SECURE', false), FILTER_VALIDATE_BOOL),
    'cookie_same_site' => env('GUEST_TOKEN_COOKIE_SAME_SITE', 'lax'),
];
