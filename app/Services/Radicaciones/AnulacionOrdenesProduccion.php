<?php

namespace App\Services\Radicaciones;

use App\Models\ordenes_produccion_radicados;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Anulación de órdenes de producción y recálculo de los controles del radicado.
 *
 * Anular una orden es pasarla a la actividad 0. Igual que al anularla desde la
 * base de órdenes de producción, cada orden deja su foto en el historial, los
 * control_* del radicado se recalculan y el despacho se sincroniza.
 */
class AnulacionOrdenesProduccion
{
    public const ACTIVIDAD_ANULADO = 0;

    /** Actividades de la orden que no cuentan para el estado de los controles. */
    public const ACTIVIDADES_EXCLUIDAS = [0, 10, 11, 12, 8, 14, 15];

    /** Anula las órdenes del item del radicado. Devuelve cuántas anuló. */
    public static function anularPorItem($idItemRadicado): int
    {
        return self::anular(
            ordenes_produccion_radicados::where('id_item_radicado', $idItemRadicado)
        );
    }

    /** Anula todas las órdenes del radicado, tengan o no item. Devuelve cuántas anuló. */
    public static function anularPorRadicado($idRadicado): int
    {
        return self::anular(
            ordenes_produccion_radicados::where('id_radicado', $idRadicado)
        );
    }

    private static function anular($consulta): int
    {
        $ordenes = $consulta->where('actividad', '!=', self::ACTIVIDAD_ANULADO)->get();
        if ($ordenes->isEmpty()) {
            return 0;
        }

        DB::transaction(function () use ($ordenes) {
            $ahora = date('Y-m-d H:i:s');
            foreach ($ordenes as $orden) {
                $orden->actividad = self::ACTIVIDAD_ANULADO;
                $orden->id_usuario_modifica = Auth::id();
                $orden->updated_at = $ahora;
                $orden->save();

                DB::table('ordenes_produccion_radicados_historial')->insert([
                    'id_orden_produccion' => $orden->id,
                    'descripcion' => json_encode($orden->fresh()->toArray(), JSON_UNESCAPED_UNICODE),
                    'id_usuario_crea' => Auth::id(),
                    'id_usuario_modifica' => Auth::id(),
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ]);
            }

            foreach ($ordenes->pluck('id_radicado')->filter()->unique() as $idRadicado) {
                self::recalcularControles($idRadicado);
                EstadoDespachoRadicado::sincronizar($idRadicado);
            }
        });

        return $ordenes->count();
    }

    /**
     * Recalcula el estado de los control_* del radicado a partir de sus órdenes.
     *
     * $reactivando: la orden venía anulada. Un control ya finalizado que
     * quedaría en Creado se reabre En proceso.
     */
    public static function recalcularControles($idRadicado, bool $reactivando = false): void
    {
        $procesos = ['corte', 'troquelado', 'ensamble', 'silicona', 'vidrio', 'calidad'];
        foreach ($procesos as $proceso) {
            $campoEstado = "estado_$proceso";
            $tablaControl = "control_$proceso";

            $query = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $idRadicado)
                ->whereNotNull('orden_produccion')
                ->whereNotIn('actividad', self::ACTIVIDADES_EXCLUIDAS);
            if ($proceso == 'silicona') {
                $query->where('origen', 2);
            }
            $estados = $query->pluck($campoEstado);
            if ($estados->isEmpty()) {
                DB::table($tablaControl)
                    ->where('id_radicado', $idRadicado)
                    ->update([
                        'estado' => 3,
                        'id_usuario_modifica' => Auth::id(),
                        'updated_at' =>  date('y-m-d H:i:s')
                    ]);
                continue;
            }

            $estados = $estados->map(fn($estado) => (int) $estado);
            if (in_array($proceso, ['ensamble', 'silicona']) && $estados->contains(3)) {
                $estadoControl = 4;
            } elseif ($estados->every(fn($estado) => $estado == 2)) {
                $estadoControl = 3;
            } elseif ($estados->contains(1) || $estados->contains(2)) {
                $estadoControl = 2;
            } else {
                $estadoControl = 1;
            }

            // Reactivar una orden en un control ya finalizado lo reabre En proceso, no como Creado
            if ($estadoControl == 1 && $reactivando) {
                $estadoActualControl = DB::table($tablaControl)->where('id_radicado', $idRadicado)->value('estado');
                if ($estadoActualControl == 3) {
                    $estadoControl = 2;
                }
            }

            DB::table($tablaControl)->where('id_radicado', $idRadicado)->update(['estado' => $estadoControl, 'id_usuario_modifica' => Auth::id(), 'updated_at' => date('y-m-d H:i:s')]);
        }
    }
}
