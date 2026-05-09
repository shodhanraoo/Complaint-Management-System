<?php

// config/auth.php
// Defines two guards: 'web' for users, 'manager' for managers/co-managers

return [

    'defaults' => [
        'guard'     => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        // ── User Guard ──────────────────────────────────────────────────────
        'web' => [
            'driver'   => 'session',
            'provider' => 'users',
        ],

        // ── Manager / Co-Manager Guard ───────────────────────────────────────
        'manager' => [
            'driver'   => 'session',
            'provider' => 'managers',
        ],
    ],

    'providers' => [
        // Users (cms_auth.users)
        'users' => [
            'driver' => 'eloquent',
            'model'  => App\Models\User::class,
        ],

        // Managers (cms_auth.managers)
        'managers' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Manager::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
        'managers' => [
            'provider' => 'managers',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
