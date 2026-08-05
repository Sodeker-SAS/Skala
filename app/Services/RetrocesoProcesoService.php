<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Devuelve una orden de producción a un proceso anterior del flujo.
 *
 * No es una devolución: la orden no queda marcada como devuelta ni notifica a
 * nadie, simplemente vuelve a un proceso anterior y desde ahí sigue el flujo
 * normal. Por eso abre un ciclo nuevo en lugar de reutilizar el anterior.
 *
 * Nada se borra. Los registros de los procesos ya recorridos quedan con su
 * ciclo, y el ciclo nuevo empieza vacío.
 */
class RetrocesoProcesoService
{
    /** Estado con el que queda la orden en el proceso al que retrocede. */
    private const ESTADO_ORDEN_PENDIENTE = null;

    /**
     * Comprueba si la orden puede retroceder al proceso destino.
     *
     * @return array{permitido: bool, motivo: ?string}
     */
    public static function validar($orden, string $procesoDestino): array
    {
        if ((int) $orden->actividad === FlujoProduccionService::ACT_ANULADO) {
            return ['permitido' => false, 'motivo' => 'La orden está anulada.'];
        }

        if (!FlujoProduccionService::esReabrible($procesoDestino)) {
            return ['permitido' => false, 'motivo' => "El proceso {$procesoDestino} no admite retroceso."];
        }

        if (empty($orden->id_radicado)) {
            return ['permitido' => false, 'motivo' => 'La orden no tiene radicado asociado.'];
        }

        // Una vez remisionada la orden, el despacho es un hecho con transportadora
        // y sello: retroceder dejaría una remisión que despachó algo pendiente
        if (self::tieneRemision($orden->id)) {
            return [
                'permitido' => false,
                'motivo' => 'La orden ya tiene una remisión generada y no puede retroceder.',
            ];
        }

        return ['permitido' => true, 'motivo' => null];
    }

    /** Si alguna pieza de la orden ya quedó incluida en una remisión. */
    public static function tieneRemision($idOrdenProduccion): bool
    {
        return DB::table('remisiones_lines as rl')
            ->join('ordenes_produccion_detalles as opd', 'opd.id', '=', 'rl.id_orden_produccion_detalle')
            ->where('opd.id_orden_produccion', $idOrdenProduccion)
            ->exists();
    }

    /**
     * Ejecuta el retroceso. Debe llamarse dentro de una transacción: toca la
     * orden, los tableros del radicado y el historial, y todo debe ir junto.
     *
     * @return array{ok: bool, motivo: ?string, procesos_reabiertos: array}
     */
    public static function ejecutar($orden, $actividadDestino, ?string $motivo = null, string $origenMovimiento = 'edicion_ordenes'): array
    {
        $procesoDestino = FlujoProduccionService::proceso($actividadDestino);
        $procesoOrigen = FlujoProduccionService::proceso($orden->actividad);

        if ($procesoDestino === null) {
            return ['ok' => false, 'motivo' => 'El proceso destino no pertenece al flujo.', 'procesos_reabiertos' => []];
        }

        $validacion = self::validar($orden, $procesoDestino);
        if (!$validacion['permitido']) {
            return ['ok' => false, 'motivo' => $validacion['motivo'], 'procesos_reabiertos' => []];
        }

        $idRadicado = (int) $orden->id_radicado;
        $campoDestino = FlujoProduccionService::campoEstado($procesoDestino);

        // Estado previo, para dejarlo registrado en el historial
        $estadoOrdenAnterior = $orden->{$campoDestino} ?? null;
        $estadoRadicadoAnterior = ControlProcesoService::estadoActual($procesoDestino, $idRadicado);
        $cicloAnterior = (int) ($orden->ciclo_produccion ?? 1);

        // Los procesos que la orden volverá a recorrer vuelven a quedar pendientes
        // en la orden; sus registros anteriores no se tocan
        $intermedios = FlujoProduccionService::procesosIntermedios(
            $actividadDestino,
            $orden->actividad,
            $orden->origen ?? null
        );

        $cambios = [
            $campoDestino          => self::ESTADO_ORDEN_PENDIENTE,
            'actividad'            => $actividadDestino,
            'ciclo_produccion'     => $cicloAnterior + 1,
            'id_usuario_modifica'  => Auth::id(),
            'updated_at'           => date('Y-m-d H:i:s'),
        ];

        foreach ($intermedios as $proceso) {
            $campo = FlujoProduccionService::campoEstado($proceso);
            if ($campo) {
                $cambios[$campo] = null;
            }
        }

        // Silicona solo lista las órdenes con origen 2; sin esto la orden no
        // aparecería en el módulo al que acaba de retroceder
        if ($procesoDestino === 'silicona') {
            $cambios['origen'] = 2;
        }

        DB::table('ordenes_produccion_radicados')->where('id', $orden->id)->update($cambios);

        // El destino y todos los procesos que faltan por recorrer deben existir
        // como tablero para que los módulos puedan listarlos
        $reabiertos = [];
        foreach (array_merge([$procesoDestino], $intermedios) as $proceso) {
            $creado = ControlProcesoService::asegurarExiste(
                $proceso,
                $idRadicado,
                $proceso === 'despacho'
                    ? ControlesRadicadoService::DESPACHO_PENDIENTE
                    : ControlesRadicadoService::CREADO
            );
            $reabiertos[$proceso] = $creado ? 'creado' : 'reabierto';
        }

        // El estado de cada tablero lo decide el conjunto de órdenes del radicado,
        // no la orden que se movió
        $estadosFinales = ControlesRadicadoService::sincronizar($idRadicado);

        self::registrarMovimiento([
            'id_orden_produccion'      => $orden->id,
            'id_radicado'              => $idRadicado,
            'tipo_movimiento'          => 'RETROCESO',
            'proceso_origen'           => $procesoOrigen,
            'proceso_destino'          => $procesoDestino,
            'actividad_anterior'       => $orden->actividad,
            'actividad_nueva'          => $actividadDestino,
            'estado_orden_anterior'    => $estadoOrdenAnterior,
            'estado_orden_nuevo'       => self::ESTADO_ORDEN_PENDIENTE,
            'estado_radicado_anterior' => $estadoRadicadoAnterior,
            'estado_radicado_nuevo'    => $estadosFinales[$procesoDestino] ?? null,
            'ciclo_anterior'           => $cicloAnterior,
            'ciclo_nuevo'              => $cicloAnterior + 1,
            'procesos_reabiertos'      => json_encode($reabiertos, JSON_UNESCAPED_UNICODE),
            'motivo'                   => $motivo,
            'origen_movimiento'        => $origenMovimiento,
        ]);

        return ['ok' => true, 'motivo' => null, 'procesos_reabiertos' => $reabiertos];
    }

    private static function registrarMovimiento(array $datos): void
    {
        DB::table('ordenes_produccion_movimientos')->insert(array_merge($datos, [
            'id_usuario_crea' => Auth::id(),
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ]));
    }
}
