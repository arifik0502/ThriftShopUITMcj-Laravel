<?php

return [

    // Two guards sharing the same `users` table (via is_admin flag), so the
    // student-facing "login.php" flow and the "admin-login.php" flow map to
    // web/admin guards. Both guards drive off the User provider; admin-only
    // pages are additionally protected by the EnsureUserIsAdmin middleware
    // rather than trusting the guard alone (defence in depth).
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
