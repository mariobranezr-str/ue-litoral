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

    /*
    | Contraseña de las cuentas ficticias de DemoUserSeeder. Solo se usa en local.
    */
    'demo_password' => env('DEMO_USERS_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Modo demostración
    |--------------------------------------------------------------------------
    |
    | Con APP_DEMO=true se apagan el doble factor, las passkeys y el cambio
    | obligatorio de contraseña, y cualquiera entra como director con un clic.
    | NUNCA con datos reales. Un valor que no se entienda cuenta como false.
    |
    */

    'demo' => filter_var(env('APP_DEMO', false), FILTER_VALIDATE_BOOL),

];
