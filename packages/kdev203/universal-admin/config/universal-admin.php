<?php

return [
    'name' => env('UNIVERSAL_ADMIN_NAME', 'Universal Admin'),

    // Admin panel ka URL prefix: /admin
    'route_prefix' => env('UNIVERSAL_ADMIN_PREFIX', 'admin'),

    // Routes pe lagne wale middleware
    'middleware' => ['web'],

    // Auth guard jisse admin login hoga (host app ke config/auth.php se)
    'guard' => env('UNIVERSAL_ADMIN_GUARD', 'web'),

    // Is role ko saari permissions automatically milti hain
    'super_admin_role' => 'Super Admin',

    /*
    |--------------------------------------------------------------------------
    | Modules & Permissions
    |--------------------------------------------------------------------------
    | Permission naam: "{module}.{action}" (jaise users.view).
    | Naya module yahan add karo, role matrix me khud aa jayega.
    | Phir `php artisan universal-admin:sync-permissions` chalao.
    */
    'modules' => [
        'admin'           => ['label' => 'Admin Panel',          'actions' => ['access']],
        'users'           => ['label' => 'Users',                'actions' => ['view', 'create', 'edit', 'delete']],
        'roles'           => ['label' => 'Roles & Permissions',  'actions' => ['view', 'create', 'edit', 'delete']],
        'email_templates' => ['label' => 'Email Templates',      'actions' => ['view', 'create', 'edit', 'delete']],
        'email_logs'      => ['label' => 'Email Logs',           'actions' => ['view', 'delete']],
        'notifications'   => ['label' => 'Notifications',        'actions' => ['view', 'delete']],
        'meetings'        => ['label' => 'Calendar & Meetings',  'actions' => ['view', 'create', 'edit', 'delete']],
        'modules'         => ['label' => 'Modules',              'actions' => ['view', 'create', 'delete']],
        'activity_logs'   => ['label' => 'Activity Logs',        'actions' => ['view', 'delete']],
        'reports'         => ['label' => 'Reports',              'actions' => ['view', 'export']],
        'settings'        => ['label' => 'Settings',             'actions' => ['view', 'edit']],
        'backups'         => ['label' => 'Backups',              'actions' => ['view', 'create', 'download', 'delete']],
    ],

    // Sidebar menu. 'route' => null matlab module abhi "coming soon" hai.
    // 'can' = ye permission ho tabhi item dikhega. 'active' = active highlight ka route pattern.
    'menu' => [
        'Main' => [
            ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'route' => 'universal-admin.dashboard'],
        ],
        'Management' => [
           ['label' => 'Users', 'icon' => 'bi-people', 'route' => 'universal-admin.users.index', 'active' => 'universal-admin.users.*', 'can' => 'users.view'],
            ['label' => 'Roles & Permissions', 'icon' => 'bi-shield-lock', 'route' => 'universal-admin.roles.index', 'active' => 'universal-admin.roles.*', 'can' => 'roles.view'],
        ],
        'Communication' => [
            ['label' => 'Email Templates', 'icon' => 'bi-envelope-paper', 'route' => 'universal-admin.email-templates.index', 'active' => 'universal-admin.email-templates.*', 'can' => 'email_templates.view'],
            ['label' => 'Email Logs', 'icon' => 'bi-envelope-check', 'route' => 'universal-admin.email-logs.index', 'active' => 'universal-admin.email-logs.*', 'can' => 'email_logs.view'],
            ['label' => 'Notifications', 'icon' => 'bi-bell', 'route' => 'universal-admin.notifications.index', 'active' => 'universal-admin.notifications.*', 'can' => 'notifications.view'],
        ],
        'Scheduling' => [
            ['label' => 'Calendar & Meetings', 'icon' => 'bi-calendar-event', 'route' => null, 'can' => 'meetings.view'],
        ],
        'System' => [
            ['label' => 'Modules', 'icon' => 'bi-puzzle', 'route' => null, 'can' => 'modules.view'],
            ['label' => 'Activity Logs', 'icon' => 'bi-activity', 'route' => 'universal-admin.activity-logs.index', 'active' => 'universal-admin.activity-logs.*', 'can' => 'activity_logs.view'],
            ['label' => 'Reports', 'icon' => 'bi-bar-chart-line', 'route' => null, 'can' => 'reports.view'],
            ['label' => 'Settings', 'icon' => 'bi-gear', 'route' => 'universal-admin.settings.edit', 'active' => 'universal-admin.settings.*', 'can' => 'settings.view'],
            ['label' => 'Backups', 'icon' => 'bi-hdd-stack', 'route' => null, 'can' => 'backups.view'],
        ],
    ],
];