<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    // ----------------- GUARDS -----------------
    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'teacher' => [   // ✅ Move inside guards
            'driver' => 'session',
            'provider' => 'teachers',
        ],
    ],

    // ----------------- PROVIDERS -----------------
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'teachers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Teacher::class,
        ],
    ],

    // ----------------- PASSWORDS -----------------
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'teachers' => [   // ✅ optional for teacher reset
            'provider' => 'teachers',
            'table' => 'teacher_password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];

