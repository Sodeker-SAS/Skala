<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\DB;

/**
 * Etiqueta cada registro de proceso con el ciclo productivo de su orden.
 *
 * Una orden que retrocede a un proceso anterior abre un ciclo nuevo, y los
 * registros que se generen a partir de ahí pertenecen a esa segunda vuelta. Sin
 * esta marca, las filas de una pasada y otra quedarían mezcladas: las tablas de
 * proceso ya guardan varias filas por orden y nada distinguiría a cuál
 * corresponden.
 *
 * Se rellena solo al crear, y solo si quien inserta no lo indicó.
 */
trait RegistraCicloProduccion
{
    protected static function bootRegistraCicloProduccion(): void
    {
        static::creating(function ($registro) {
            if (!empty($registro->ciclo) || empty($registro->id_orden_produccion)) {
                return;
            }

            $registro->ciclo = DB::table('ordenes_produccion_radicados')
                ->where('id', $registro->id_orden_produccion)
                ->value('ciclo_produccion') ?: 1;
        });
    }
}
