<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Recalcula los tableros de control de un radicado (control_corte, control_troquelado,
 * control_ensamble, control_silicona, control_vidrio, control_calidad y control_despachos)
 * a partir del estado de sus órdenes de producción.
 *
 * Se usa sobre todo al anular una orden: al dejar de contar como trabajo pendiente, un
 * proceso puede quedarse sin nada por gestionar y debe cerrarse solo, sin importar si
 * venía en creado, en proceso o en devolución. Por eso se revisan todos los procesos y
 * no únicamente el de la actividad en la que estaba la orden: el radicado pudo quedar
 * abierto en una etapa anterior o posterior.
 *
 * Cada proceso decide qué órdenes le corresponden; los estados que se leen de la orden
 * son: null/0 sin empezar, 1 en proceso, 2 finalizado y 3 devolución.
 */
class ControlesRadicadoService
{
    /** Estados de los tableros. control_despachos es la excepción, ver más abajo. */
    public const CREADO = 1;
    public const EN_PROCESO = 2;
    public const FINALIZADO = 3;
    public const DEVOLUCION = 4;

    /** control_despachos solo distingue pendiente de finalizado. */
    public const DESPACHO_PENDIENTE = 1;
    public const DESPACHO_FINALIZADO = 2;

    /**
     * Actividades cuyas órdenes no pasan por los procesos de planta (anulado, vidrio,
     * lámina, material, inox, contrato externo y aluminio): no son trabajo pendiente.
     */
    private const ACTIVIDADES_SIN_PROCESO = [0, 8, 10, 11, 12, 14, 15];

    /**
     * Procesos que comparten el mismo conjunto de órdenes y la misma escala de estados.
     * Solo ensamble y silicona reflejan la devolución en el tablero.
     */
    private const PROCESOS = [
        'corte'      => ['tabla' => 'control_corte',      'campo' => 'estado_corte',      'devolucion' => false],
        'troquelado' => ['tabla' => 'control_troquelado', 'campo' => 'estado_troquelado', 'devolucion' => false],
        'ensamble'   => ['tabla' => 'control_ensamble',   'campo' => 'estado_ensamble',   'devolucion' => true],
        'silicona'   => ['tabla' => 'control_silicona',   'campo' => 'estado_silicona',   'devolucion' => true],
        'calidad'    => ['tabla' => 'control_calidad',    'campo' => 'estado_calidad',    'devolucion' => false],
    ];

    /**
     * Recalcula todos los tableros del radicado.
     *
     * @return array<string,int> estado aplicado por proceso, para trazabilidad
     */
    public static function sincronizar(?int $idRadicado): array
    {
        if (empty($idRadicado)) {
            return [];
        }

        $aplicados = [];

        foreach (self::PROCESOS as $proceso => $config) {
            $estados = self::estadosDeOrdenes($idRadicado, $config['campo'], $proceso === 'silicona');
            $aplicados[$proceso] = self::aplicarEstado(
                $config['tabla'],
                $idRadicado,
                self::resolverEstado($estados, $config['devolucion'])
            );
        }

        $aplicados['vidrio'] = self::aplicarEstado(
            'control_vidrio',
            $idRadicado,
            self::resolverEstado(self::estadosDeVidrio($idRadicado), true)
        );

        $aplicados['despacho'] = self::aplicarEstado(
            'control_despachos',
            $idRadicado,
            self::resolverEstadoDespacho($idRadicado)
        );

        return $aplicados;
    }

    /**
     * Órdenes que cuentan como trabajo pendiente para los procesos de planta. Silicona
     * además solo aplica a las órdenes de origen 2.
     */
    private static function estadosDeOrdenes(int $idRadicado, string $campo, bool $soloOrigenSilicona): Collection
    {
        return DB::table('ordenes_produccion_radicados')
            ->where('id_radicado', $idRadicado)
            ->whereNotNull('orden_produccion')
            ->whereNotIn('actividad', self::ACTIVIDADES_SIN_PROCESO)
            ->when($soloOrigenSilicona, fn($q) => $q->where('origen', 2))
            ->pluck($campo);
    }

    /**
     * Vidrio no se rige por la actividad sino por el consolidado: solo cuentan las
     * órdenes que tienen consolidado de vidrio propio (tipo_orden = 1).
     */
    private static function estadosDeVidrio(int $idRadicado): Collection
    {
        return DB::table('ordenes_produccion_radicados as opr')
            ->where('opr.id_radicado', $idRadicado)
            ->whereNotNull('opr.orden_produccion')
            ->where('opr.actividad', '!=', 0)
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('consolidado_vidrios as cv')
                    ->where('cv.tipo_orden', 1)
                    ->whereColumn('cv.id_orden_produccion', 'opr.id');
            })
            ->pluck('opr.estado_vidrio');
    }

    /**
     * Sin órdenes que gestionar el proceso queda finalizado: es el caso de la anulación,
     * donde la última orden pendiente deja de contar.
     */
    private static function resolverEstado(Collection $estados, bool $reflejaDevolucion): int
    {
        if ($estados->isEmpty()) {
            return self::FINALIZADO;
        }

        $estados = $estados->map(fn($estado) => (int) $estado);

        if ($reflejaDevolucion && $estados->contains(3)) {
            return self::DEVOLUCION;
        }

        if ($estados->every(fn($estado) => $estado === 2)) {
            return self::FINALIZADO;
        }

        if ($estados->contains(1) || $estados->contains(2)) {
            return self::EN_PROCESO;
        }

        return self::CREADO;
    }

    private static function resolverEstadoDespacho(int $idRadicado): int
    {
        $estados = self::estadosDeOrdenes($idRadicado, 'estado_despacho', false);

        if ($estados->isEmpty()) {
            return self::DESPACHO_FINALIZADO;
        }

        return $estados->every(fn($estado) => (int) $estado === 2)
            ? self::DESPACHO_FINALIZADO
            : self::DESPACHO_PENDIENTE;
    }

    /** Actualiza el tablero; si el radicado no tiene ese control, no afecta filas. */
    private static function aplicarEstado(string $tabla, int $idRadicado, int $estado): int
    {
        DB::table($tabla)
            ->where('id_radicado', $idRadicado)
            ->update([
                'estado' => $estado,
                'id_usuario_modifica' => Auth::id(),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return $estado;
    }
}
