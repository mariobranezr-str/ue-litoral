<?php

return [

    /*
    | Cuenta inicial del director (brief §3). SuperadminSeeder la usa una sola vez:
    | cambiar estos valores después no modifica una cuenta ya creada.
    */
    'superadmin' => [
        'username' => env('SUPERADMIN_USERNAME') ?: 'director',
        'email' => env('SUPERADMIN_EMAIL') ?: null,
        'password' => env('SUPERADMIN_PASSWORD'),
    ],

];
