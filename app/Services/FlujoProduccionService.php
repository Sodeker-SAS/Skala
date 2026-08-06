<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Declara el orden real del flujo productivo y clasifica los movimientos de una
 * orden entre procesos.
 *
 * El código de actividad no sirve para ordenar: silicona es 7 y despacho 6, así
 * que comparar números daría "avance" a un retroceso real. Por eso el orden se
 * declara aquí de forma explícita.
 *
 * Después de ensamble el flujo se bifurca: las órdenes con origen = 2 pasan por
 * silicona antes de calidad, el resto va directo a calidad. Eso no cambia el
 * orden relativo de los procesos, solo si silicona forma parte del recorrido.
 */
class FlujoProduccionService
{
    /** Códigos de actividad de ordenes_produccion_radicados. */
    public const ACT_ANULADO = 0;
    public const ACT_PINTURA = 1;
    public const ACT_CORTE = 2;
    public const ACT_TROQUELADO = 3;
    public const ACT_ENSAMBLE = 4;
    public const ACT_DESPACHO = 6;
    public const ACT_SILICONA = 7;
    public const ACT_CALIDAD = 9;
    public const ACT_DESPACHADO = 13;

    /**
     * Orden real del flujo. La posición es lo que decide si un movimiento es
     * avance o retroceso; el código de actividad solo identifica el proceso.
     */
    private const FLUJO = [
        1 => ['proceso' => 'pintura',    'actividad' => self::ACT_PINTURA],
        2 => ['proceso' => 'corte',      'actividad' => self::ACT_CORTE],
        3 => ['proceso' => 'troquelado', 'actividad' => self::ACT_TROQUELADO],
        4 => ['proceso' => 'ensamble',   'actividad' => self::ACT_ENSAMBLE],
        5 => ['proceso' => 'silicona',   'actividad' => self::ACT_SILICONA],
        6 => ['proceso' => 'calidad',    'actividad' => self::ACT_CALIDAD],
        7 => ['proceso' => 'despacho',   'actividad' => self::ACT_DESPACHO],
        8 => ['proceso' => 'despachado', 'actividad' => self::ACT_DESPACHADO],
    ];

    /**
     * Procesos que tienen tablero y estado propio en la orden. Pintura y
     * despachado no se reabren: pintura no tiene control por radicado y
     * despachado es el final del recorrido, no un proceso.
     */
    private const PROCESOS_REABRIBLES = ['corte', 'troquelado', 'ensamble', 'silicona', 'calidad', 'despacho'];

    /** Columna de estado en la orden para cada proceso. */
    private const CAMPO_ESTADO = [
        'corte'      => 'estado_corte',
        'troquelado' => 'estado_troquelado',
        'ensamble'   => 'estado_ensamble',
        'silicona'   => 'estado_silicona',
        'calidad'    => 'estado_calidad',
        'despacho'   => 'estado_despacho',
    ];

    /** Actividades que están fuera del flujo de planta (material, vidrio, anulado). */
    private const FUERA_DE_FLUJO = [0, 8, 10, 11, 12, 14, 15];

    /** Posición de una actividad dentro del flujo, o null si está fuera. */
    public static function posicion($actividad): ?int
    {
        $actividad = (int) $actividad;
        foreach (self::FLUJO as $posicion => $paso) {
            if ($paso['actividad'] === $actividad) {
                return $posicion;
            }
        }
        return null;
    }

    /** Nombre del proceso de una actividad, o null si está fuera del flujo. */
    public static function proceso($actividad): ?string
    {
        $posicion = self::posicion($actividad);
        return $posicion === null ? null : self::FLUJO[$posicion]['proceso'];
    }

    public static function actividadDeProceso(string $proceso): ?int
    {
        foreach (self::FLUJO as $paso) {
            if ($paso['proceso'] === $proceso) {
                return $paso['actividad'];
            }
        }
        return null;
    }

    public static function campoEstado(string $proceso): ?string
    {
        return self::CAMPO_ESTADO[$proceso] ?? null;
    }

    public static function esReabrible(string $proceso): bool
    {
        return in_array($proceso, self::PROCESOS_REABRIBLES, true);
    }

    public static function estaFueraDeFlujo($actividad): bool
    {
        return in_array((int) $actividad, self::FUERA_DE_FLUJO, true);
    }

    /**
     * Clasifica un cambio de actividad.
     *
     * @return string 'retroceso' | 'avance' | 'sin_cambio' | 'fuera_de_flujo'
     */
    public static function clasificarMovimiento($actividadAnterior, $actividadNueva): string
    {
        if ((int) $actividadAnterior === (int) $actividadNueva) {
            return 'sin_cambio';
        }

        $desde = self::posicion($actividadAnterior);
        $hasta = self::posicion($actividadNueva);

        // Entrar o salir del flujo (anular, pasar a material, etc.) no es un
        // movimiento entre procesos y se maneja aparte
        if ($desde === null || $hasta === null) {
            return 'fuera_de_flujo';
        }

        return $hasta < $desde ? 'retroceso' : 'avance';
    }

    /**
     * Procesos que quedan entre el destino y el origen de un retroceso, es decir
     * los que la orden tendrá que volver a recorrer.
     *
     * Silicona solo se incluye si la orden pasa por silicona (origen = 2); si no,
     * no forma parte de su recorrido y no debe tocarse.
     *
     * @return string[] en orden de flujo, sin incluir el proceso destino
     */
    public static function procesosIntermedios($actividadDestino, $actividadOrigen, $origenOrden = null): array
    {
        $desde = self::posicion($actividadDestino);
        $hasta = self::posicion($actividadOrigen);

        if ($desde === null || $hasta === null || $hasta <= $desde) {
            return [];
        }

        $llevaSilicona = (int) $origenOrden === 2;
        $procesos = [];

        for ($posicion = $desde + 1; $posicion <= $hasta; $posicion++) {
            $proceso = self::FLUJO[$posicion]['proceso'];

            if (!self::esReabrible($proceso)) {
                continue;
            }
            if ($proceso === 'silicona' && !$llevaSilicona) {
                continue;
            }

            $procesos[] = $proceso;
        }

        return $procesos;
    }

    /** Procesos reabribles declarados, en orden de flujo. */
    public static function procesosReabribles(): array
    {
        return self::PROCESOS_REABRIBLES;
    }

    /** Nombre legible de cada proceso, para mostrar en pantalla. */
    private const NOMBRE_PROCESO = [
        'corte'      => 'Corte',
        'troquelado' => 'Troquelado',
        'ensamble'   => 'Ensamble',
        'silicona'   => 'Silicona',
        'calidad'    => 'Calidad',
        'despacho'   => 'Despacho',
    ];

    public static function nombreProceso(?string $proceso): ?string
    {
        return $proceso ? (self::NOMBRE_PROCESO[$proceso] ?? $proceso) : null;
    }

    /**
     * Primer proceso del flujo que la orden todavía no terminó, recorriendo en el
     * orden real. Es donde está realmente detenida: de nada sirve decir "pendiente
     * troquelado" si lo que falta es cortar.
     *
     * Silicona solo cuenta para las órdenes que la llevan (origen = 2).
     *
     * @return string|null null si ya terminó todo el flujo
     */
    public static function primerProcesoPendiente($orden): ?string
    {
        $llevaSilicona = (int) (is_array($orden) ? ($orden['origen'] ?? 0) : ($orden->origen ?? 0)) === 2;

        foreach (self::PROCESOS_REABRIBLES as $proceso) {
            if ($proceso === 'silicona' && !$llevaSilicona) {
                continue;
            }

            $campo = self::CAMPO_ESTADO[$proceso];
            $estado = is_array($orden) ? ($orden[$campo] ?? null) : ($orden->$campo ?? null);

            if ((int) $estado !== 2) {
                return $proceso;
            }
        }

        return null;
    }

    /**
     * Agrega a cada orden del listado en qué proceso está realmente detenida.
     *
     * Los módulos mostraban "pendiente" del proceso inmediatamente anterior, que no
     * siempre es el que falta: una orden en ensamble puede estar esperando corte.
     * Se resuelve con una sola consulta para todo el listado.
     */
    public static function agregarProcesoPendiente($ordenes)
    {
        $ordenes = collect($ordenes);
        $ids = $ordenes->pluck('id')->filter()->unique()->all();

        if (empty($ids)) {
            return $ordenes;
        }

        $estados = DB::table('ordenes_produccion_radicados')
            ->whereIn('id', $ids)
            ->get([
                'id', 'origen', 'estado_corte', 'estado_troquelado', 'estado_ensamble',
                'estado_silicona', 'estado_calidad', 'estado_despacho',
            ])
            ->keyBy('id');

        return $ordenes->map(function ($item) use ($estados) {
            $id = is_array($item) ? ($item['id'] ?? null) : ($item->id ?? null);
            $proceso = ($id && $estados->has($id))
                ? self::primerProcesoPendiente($estados->get($id))
                : null;

            if (is_array($item)) {
                $item['proceso_pendiente'] = $proceso;
                $item['proceso_pendiente_nombre'] = self::nombreProceso($proceso);
            } else {
                $item->proceso_pendiente = $proceso;
                $item->proceso_pendiente_nombre = self::nombreProceso($proceso);
            }

            return $item;
        });
    }
}
