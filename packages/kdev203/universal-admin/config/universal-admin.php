<?php

return [
    'name' => env('UNIVERSAL_ADMIN_NAME', 'Universal Admin'),

    // Admin panel ka URL prefix: /admin
    'route_prefix' => env('UNIVERSAL_ADMIN_PREFIX', 'admin'),

    // Routes pe lagne wale middleware
    'middleware' => ['web'],
];