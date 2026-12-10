<?php

use App\Models\User;

return [


    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],



    'guards' => [
        //EMPLOYER

         'employe' => [
        'driver' => 'session',
        'provider' => 'employes',
    ],

        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    'client' => [
        'driver' => 'session',
        'provider' => 'dossiers',
],
    ],


    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        //EMPLOYER

    'employes' => [
        'driver' => 'eloquent',
        'model' => App\Models\Employe::class,
    ],

        'dossiers' => [
    'driver' => 'eloquent',
    'model' => App\Models\Dossier::class,
],

    ],



    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
