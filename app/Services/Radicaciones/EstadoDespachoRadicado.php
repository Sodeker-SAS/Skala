<?php

namespace App\Services\Radicaciones;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Estado de despacho de un radicado a partir de sus órdenes de producción.
 *
 * Un radicado está despachado cuando todas sus órdenes que cuentan tienen
 * estado_despacho = 2. Esa misma regla mueve dos cosas que deben ir juntas:
 * control_despachos.estado (Pendiente/Despachado en remisiones) y
 * radicaciones.estado entre En planta (9) y Despachado (11).
 *
 * El radicado solo se mueve entre 9 y 11: si está suspendido, anulado o en
 * cualquier otro estado, el despacho de sus órdenes no lo cambia.
 */
class EstadoDespachoRadicado
{
    public const EN_PLANTA = 9;
    public const DESPACHADO = 11;

    /** Actividades de la orden que no cuentan para el despacho del radicado. */
    public const ACTIVIDADES_EXCLUIDAS = [0, 10, 11, 12, 8, 14, 15];

    /**
     * Recalcula control_despachos y el estado del radicado.
     *
     * Devuelve el estado de despacho resultante: 2 despachado, 1 pendiente.
     */
    public static function sincronizar($idRadicado): int
    {
        $estados = self::estadosOrdenes($idRadicado);
        $estadoDespacho = self::estadoDespacho($estados);

        DB::table('control_despachos')
            ->where('id_radicado', $idRadicado)
            ->update([
                'estado'              => $estadoDespacho,
                'id_usuario_modifica' => Auth::id(),
                'updated_at'          => date('Y-m-d H:i:s'),
            ]);

        self::sincronizarRadicado($idRadicado, $estados);

        return $estadoDespacho;
    }

    /**
     * Mueve el radicado entre En planta y Despachado según sus órdenes.
     *
     * Devuelve el estado nuevo, o null si no cambió.
     */
    public static function sincronizarRadicado($idRadicado, ?Collection $estados = null): ?int
    {
        $estados = $estados ?? self::estadosOrdenes($idRadicado);
        $actual = DB::table('radicaciones')->where('id', $idRadicado)->value('estado');
        $nuevo = self::estadoRadicado($actual, $estados);

        if ($nuevo === null) {
            return null;
        }

        DB::table('radicaciones')
            ->where('id', $idRadicado)
            ->update([
                'estado'              => $nuevo,
                'id_usuario_modifica' => Auth::id(),
                'updated_at'          => date('Y-m-d H:i:s'),
            ]);

        return $nuevo;
    }

    /** estado_despacho de las órdenes del radicado que cuentan para el despacho. */
    public static function estadosOrdenes($idRadicado): Collection
    {
        return DB::table('ordenes_produccion_radicados')
            ->where('id_radicado', $idRadicado)
            ->whereNotIn('actividad', self::ACTIVIDADES_EXCLUIDAS)
            ->whereNotNull('orden_produccion')
            ->pluck('estado_despacho');
    }

    /**
     * Estado de control_despachos: 2 si todas las órdenes están despachadas.
     *
     * Sin órdenes que cuenten también da 2, como lo calculaba remisiones.
     */
    public static function estadoDespacho(Collection $estados): int
    {
        return $estados->every(fn ($estado) => $estado == 2) ? 2 : 1;
    }

    /**
     * Estado al que debe pasar el radicado, o null si se queda como está.
     *
     * Sin órdenes que cuenten no hay con qué decidir y el radicado se queda
     * como está: ni se da por despachado ni se devuelve a planta uno que se
     * pasó a mano (radicados anteriores al sistema de órdenes).
     */
    public static function estadoRadicado($estadoActual, Collection $estados): ?int
    {
        if ($estados->isEmpty()) {
            return null;
        }

        $despachado = $estados->every(fn ($estado) => $estado == 2);

        if ($estadoActual == self::EN_PLANTA && $despachado) {
            return self::DESPACHADO;
        }
        if ($estadoActual == self::DESPACHADO && !$despachado) {
            return self::EN_PLANTA;
        }

        return null;
    }
}
