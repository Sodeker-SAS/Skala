<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Synology DSM API Credentials
    |--------------------------------------------------------------------------
    |
    | SYNO_HOST: Host o IP de tu NAS (sin protocolo ni puertos)
    | SYNO_PORT: Puerto de WebAPI (5000 para HTTP, 5001 para HTTPS)
    | SYNO_HTTPS: true si usas HTTPS
    | SYNO_WEBAPI_PATH: normalmente "/webapi"
    |
    */

    'host'        => env('SYNO_HOST'),
    'port'        => env('SYNO_PORT'),
    'https'       => env('SYNO_HTTPS'),
    'webapi_path' => env('SYNO_WEBAPI_PATH'),

    'user'        => env('SYNO_USER'),
    'pass'        => env('SYNO_PASS'),

    // Nombre de sesión que usarás al autenticarte
    'session'     => env('SYNO_SESSION'),
];
