<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Proxies de confianza
    |--------------------------------------------------------------------------
    |
    | Quien termina el HTTPS delante de la aplicación. Sin esto, Laravel creería
    | que las visitas llegan por http. Vacío en local; en el servidor, "*" solo
    | si nadie puede llegar a la aplicación sin pasar por el proxy.
    |
    */

    'proxies' => env('TRUSTED_PROXIES') ?: null,

];
