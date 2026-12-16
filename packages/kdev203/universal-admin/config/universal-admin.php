<?php

return [
    'name' => env('UNIVERSAL_ADMIN_NAME', 'Universal Admin'),

    // Admin panel ka URL prefix: /admin
    'route_prefix' => env('UNIVERSAL_ADMIN_PREFIX', 'admin'),

    // Routes pe lagne wale middleware
    'middleware' => ['web'],

    // Auth guard jisse admin login hoga (host app ke config/auth.php se)
    'guard' => env('UNIVERSAL_ADMIN_GUARD', 'web'),

    // Sidebar menu. 'route' => null matlab module abhi "coming soon" hai.
    'menu' => [
        'Main' => [
            ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'route' => 'universal-admin.dashboard'],
        ],
        'Management' => [
            ['label' => 'Users', 'icon' => 'bi-people', 'route' => null],
            ['label' => 'Roles & Permissions', 'icon' => 'bi-shield-lock', 'route' => null],
        ],
        'Communication' => [
            ['label' => 'Email Templates', 'icon' => 'bi-envelope-paper', 'route' => null],
            ['label' => 'Email Logs', 'icon' => 'bi-envelope-check', 'route' => null],
            ['label' => 'Notifications', 'icon' => 'bi-bell', 'route' => null],
        ],
        'Scheduling' => [
            ['label' => 'Calendar & Meetings', 'icon' => 'bi-calendar-event', 'route' => null],
        ],
        'System' => [
            ['label' => 'Modules', 'icon' => 'bi-puzzle', 'route' => null],
            ['label' => 'Activity Logs', 'icon' => 'bi-activity', 'route' => null],
            ['label' => 'Reports', 'icon' => 'bi-bar-chart-line', 'route' => null],
            ['label' => 'Settings', 'icon' => 'bi-gear', 'route' => null],
            ['label' => 'Backups', 'icon' => 'bi-hdd-stack', 'route' => null],
        ],
    ],
];