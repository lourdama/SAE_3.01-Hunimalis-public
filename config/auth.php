<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'professionnels',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'professionnels',
        ],
        'client' => [
            'driver' => 'session',
            'provider' => 'clients',
        ],
        'employe' => [
            'driver' => 'session',
            'provider' => 'employes',
        ],
    ],

    'providers' => [
        'professionnels' => [
            'driver' => 'eloquent',
            'model' => App\Models\Professionnel::class,
        ],
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
        'clients' => [
            'driver' => 'eloquent',
            'model' => App\Models\Client::class,
        ],
        'employes' => [
            'driver' => 'eloquent',
            'model' => App\Models\Employe::class,
        ],
    ],

    'passwords' => [
        'professionnels' => [
            'provider' => 'professionnels',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
        'clients' => [
            'provider' => 'clients',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
        'employes' => [
            'provider' => 'employes',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];