<?php

return [

    'defaults' => [
        'guard' => 'petugas',
        'passwords' => 'petugas',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'petugas',
        ],
        'petugas' => [
            'driver' => 'session',
            'provider' => 'petugas',
        ],
        'user' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    'providers' => [
        'petugas' => [
            'driver' => 'eloquent',
            'model' => App\Models\Petugas::class,
        ],
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
    ],

    'passwords' => [
        'petugas' => [
            'provider' => 'petugas',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
