<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Instrumentación temporal de SQL
    |--------------------------------------------------------------------------
    |
    | Desactivada por completo salvo que SQL_DEBUG=true en el .env.
    | Pensada para diagnosticar picos de carga y detectar N+1 sin desplegar
    | código: se prende, se observa el log y se apaga.
    |
    */

    // Interruptor maestro. Ausente o false => el provider no registra nada.
    'enabled' => env('SQL_DEBUG', false),

    // Solo se loguea la consulta individual que supere estos milisegundos.
    'threshold_ms' => env('SQL_DEBUG_THRESHOLD_MS', 500),

    // Si una petición ejecuta más de N consultas, se loguea el resumen (N+1).
    'count_threshold' => env('SQL_DEBUG_COUNT_THRESHOLD', 100),

];
