<?php

namespace App\Exports;

use App\Exports\XlsxEnStreaming as Xlsx;
use Carbon\Carbon;

/**
 * Reporte "Exportar" de la base de órdenes de producción.
 *
 * Replica las columnas que armaba ExcelJS en el navegador. Recibe las órdenes
 * ya enriquecidas con cortadores y ensambladores como un iterable (un generador
 * que las trae por lotes) y las escribe una a una, así que la memoria no crece
 * con el número de órdenes.
 */
class BaseOrdenesProduccionExport
{
    // Encabezado => [ancho, estilo de sus celdas]
    private const COLUMNAS = [
        'CÓDIGO OBRA' => [14, Xlsx::ESTILO_CENTRADO],
        'NOMBRE OBRA' => [45, Xlsx::ESTILO_NORMAL],
        'EST.' => [7, Xlsx::ESTILO_CENTRADO],
        'N. OP' => [12, Xlsx::ESTILO_CENTRADO],
        'FECHA ELAB' => [13, Xlsx::ESTILO_CENTRADO],
        'DÍAS' => [7, Xlsx::ESTILO_CENTRADO],
        'CIUDAD' => [20, Xlsx::ESTILO_NORMAL],
        'SISTEMA' => [18, Xlsx::ESTILO_CENTRADO],
        'COLOR' => [24, Xlsx::ESTILO_NORMAL],
        'DESCRIPCIÓN' => [45, Xlsx::ESTILO_NORMAL],
        'REMISIÓN' => [18, Xlsx::ESTILO_CENTRADO],
        'CANT.' => [9, Xlsx::ESTILO_CENTRADO],
        'LARGO' => [9, Xlsx::ESTILO_CENTRADO],
        'ALTO' => [9, Xlsx::ESTILO_CENTRADO],
        'UNIT.' => [11, Xlsx::ESTILO_CENTRADO_DECIMAL],
        'TOTAL' => [13, Xlsx::ESTILO_CENTRADO_DECIMAL],
        'LÍNEA' => [8, Xlsx::ESTILO_CENTRADO],
        'CORTADOR/ES' => [35, Xlsx::ESTILO_NORMAL],
        'ENSAMBLADOR/ES' => [35, Xlsx::ESTILO_NORMAL],
        'ACTIVIDAD' => [13, Xlsx::ESTILO_CENTRADO],
    ];

    private const COLUMNA_CANTIDAD = 11;
    private const COLUMNA_TOTAL = 15;

    protected iterable $ordenes;

    public function __construct(iterable $ordenes)
    {
        $this->ordenes = $ordenes;
    }

    /**
     * Genera el archivo y devuelve la ruta del .xlsx temporal.
     */
    public function generar(): string
    {
        $xlsx = new Xlsx(array_column(self::COLUMNAS, 0));
        $estilos = array_column(self::COLUMNAS, 1);

        $xlsx->agregarFila(array_keys(self::COLUMNAS), Xlsx::ESTILO_DESTACADO);

        $cantidadTotal = 0;
        $areaTotal = 0;

        foreach ($this->ordenes as $orden) {
            $cantidad = (int) ($orden['cantidad_estructuras'] ?? 0);
            $cantidadTotal += $cantidad;
            // Igual que el pie de la grilla: SUM(opr.area * opr.cantidad_estructuras)
            $areaTotal += (float) ($orden['area'] ?? 0) * $cantidad;

            $xlsx->agregarFila($this->fila($orden, $cantidad), $estilos);
        }

        $totales = array_fill(0, count(self::COLUMNAS), null);
        $totales[0] = 'TOTALES';
        $totales[self::COLUMNA_CANTIDAD] = $cantidadTotal;
        $totales[self::COLUMNA_TOTAL] = $areaTotal;

        $estilosTotales = array_fill(0, count(self::COLUMNAS), Xlsx::ESTILO_DESTACADO);
        $estilosTotales[self::COLUMNA_TOTAL] = Xlsx::ESTILO_DESTACADO_DECIMAL;
        $xlsx->agregarFila($totales, $estilosTotales);

        return $xlsx->cerrar('Reporte Base Ordenes');
    }

    private function fila(array $orden, int $cantidad): array
    {
        $largo = (float) ($orden['largo'] ?? 0);
        $alto = (float) ($orden['alto'] ?? 0);
        $areaUnitaria = ($largo * $alto) / 1000000;

        return [
            $orden['consecutivo_radicado'] ?? '',
            $this->mayusculas($orden['nombre_obra'] ?? ''),
            str_pad((string) ($orden['numero_estructura'] ?: ''), 3, '0', STR_PAD_LEFT),
            $orden['orden_produccion'] ?? '',
            $orden['fecha_ok_ingenieria'] ?? '',
            $this->dias($orden['fecha_ok_ingenieria'] ?? null, $orden['fecha_despacho'] ?? null),
            $this->mayusculas($orden['nombre_municipio'] ?? ''),
            $this->mayusculas($orden['sistema_produccion'] ?? ''),
            $this->mayusculas($orden['color_aluminio'] ?: ($orden['color_aluminio_import'] ?: 'SIN DEFINIR')),
            $this->mayusculas($orden['descripcion'] ?? ''),
            $this->mayusculas($orden['all_remisiones'] ?: 'SIN DEFINIR'),
            $cantidad,
            $largo,
            $alto,
            $areaUnitaria,
            $areaUnitaria * $cantidad,
            $this->mayusculas($orden['linea_produccion'] ?? ''),
            $this->nombres($orden['cortadores'] ?? []),
            $this->nombres($orden['ensambladores'] ?? []),
            $this->mayusculas($this->actividad($orden)),
        ];
    }

    // Días desde el OK de ingeniería hasta el despacho, o hasta hoy si no ha salido.
    private function dias($inicio, $fin)
    {
        if (!$inicio) {
            return '';
        }

        $desde = Carbon::parse($inicio)->startOfDay();
        $hasta = $fin ? Carbon::parse($fin)->startOfDay() : Carbon::today();

        return $desde->diffInDays($hasta, false);
    }

    // Mismos nombres que la grilla (ObtenerActividadGeneral en base_ordenes_produccion.js)
    private const ACTIVIDADES = [
        '0' => 'Anulado',
        '1' => 'Pintura',
        '2' => 'Corte',
        '3' => 'Troquelado',
        '4' => 'Ensamble',
        '6' => 'Despacho',
        '7' => 'Silicona',
        '8' => 'Vidrio',
        '9' => 'Calidad',
        '10' => 'Laminas',
        '11' => 'Material',
        '12' => 'Inox',
        '13' => 'Despachado',
        '14' => 'Contrato Externo',
        '15' => 'Aluminio',
    ];

    // La actividad en la que está la orden, la misma que muestra la grilla.
    private function actividad(array $orden): string
    {
        $actividad = $orden['actividad'] ?? null;
        if ($actividad === null || $actividad === '') {
            return 'Sin definir';
        }

        return self::ACTIVIDADES[(string) $actividad] ?? 'Sin definir';
    }

    private function nombres(array $usuarios): string
    {
        if (empty($usuarios)) {
            return 'SIN DEFINIR';
        }

        return $this->mayusculas(implode(', ', array_map(fn ($usuario) => $usuario->name, $usuarios)));
    }

    private function mayusculas($texto): string
    {
        return mb_strtoupper((string) $texto, 'UTF-8');
    }
}
