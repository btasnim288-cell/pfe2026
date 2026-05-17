<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // ✅ Ajouter ces deux guards
        'candidat' => [
            'driver' => 'session',
            'provider' => 'candidats',
        ],

        'employeur' => [
            'driver' => 'session',
            'provider' => 'employeurs',
        ],

        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        // ✅ Ajouter ces trois providers
        'candidats' => [
            'driver' => 'eloquent',
            'model' => App\Models\Candidat::class,
        ],

        'employeurs' => [
            'driver' => 'eloquent',
            'model' => App\Models\Employeur::class,
        ],

        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'candidats' => [
            'provider' => 'candidats',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'employeurs' => [
            'provider' => 'employeurs',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),
];