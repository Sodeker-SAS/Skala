<?php

namespace App\Services\ControlPintura;

/**
 * Regla única de estados del control de pintura, compartida por el registro de
 * firmas (ControlPinturaController@GuardarEntregaPerfil) y por el comando de
 * sincronización (pintura:sincronizar-estados), para que no puedan divergir.
 *
 * Flujo en cascada:
 *   proceso 1 = almacén de pintura recibe, contra la cantidad alistada
 *   proceso 2 = el pintor entrega, contra lo que recibió el proceso 1
 *   proceso 3 = almacén de accesorios recibe, contra lo que entregó el proceso 2
 *
 * Un proceso solo se cierra (estado 2) si cubrió su base y el anterior ya cerró.
 */
class EstadosLineaPintura
{
    /** Margen para comparar cantidades sin que un decimal impida cerrar. */
    private const TOLERANCIA = 0.0001;

    public const PENDIENTE = 1;
    public const COMPLETADO = 2;

    /** Campo de control_pintura_lines que corresponde a cada proceso. */
    public const CAMPOS = [
        1 => 'estado_recibe_pintura',
        2 => 'estado_pintura',
        3 => 'estado_almacen',
    ];

    /**
     * Cantidad contra la que cierra un proceso.
     *
     * @param array $totales Sumas de firmas por proceso: [1 => float, 2 => float, 3 => float]
     */
    public static function base(float $cantidadAlistada, array $totales, int $idProceso): float
    {
        if ($idProceso == 1) {
            return $cantidadAlistada;
        }

        return (float) $totales[$idProceso - 1];
    }

    /**
     * Estados de los tres procesos a partir de las firmas registradas.
     *
     * @return array [1 => int, 2 => int, 3 => int]
     */
    public static function calcular(float $cantidadAlistada, array $totales): array
    {
        $estados = [];
        $anteriorCompleto = true;

        foreach ([1, 2, 3] as $proceso) {
            $base = self::base($cantidadAlistada, $totales, $proceso);
            $completo = $anteriorCompleto && $totales[$proceso] >= $base - self::TOLERANCIA;
            $estados[$proceso] = $completo ? self::COMPLETADO : self::PENDIENTE;
            $anteriorCompleto = $completo;
        }

        return $estados;
    }

    /**
     * Un estado en NULL significa "sin iniciar" y el módulo lo distingue de
     * "pendiente" (1): el guardado masivo (RecibirTodaLaOrden) solo toma las
     * líneas cuyo estado sigue en NULL. Por eso un NULL solo se escribe cuando
     * el proceso queda completado; nunca se rellena con 1.
     */
    public static function debeActualizar($estadoActual, int $estadoNuevo): bool
    {
        if ($estadoActual === null || $estadoActual === '') {
            return $estadoNuevo === self::COMPLETADO;
        }

        return (int) $estadoActual !== $estadoNuevo;
    }

    /**
     * Estado del encabezado. No toca controles anulados (0) ni borradores (4),
     * ni controles que todavía no tienen ningún movimiento registrado.
     */
    public static function estadoEncabezado(int $estadoActual, int $lineasPendientes, bool $tieneMovimientos): int
    {
        if (!in_array($estadoActual, [1, 2, 3], true) || !$tieneMovimientos) {
            return $estadoActual;
        }

        return $lineasPendientes === 0 ? 3 : 2;
    }
}
