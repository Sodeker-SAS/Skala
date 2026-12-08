<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;

/**
 * Escenario compartido de instalación por referencia: una obra (contrato) con
 * su radicación y remisión despachada, líneas de contrato (referencias) y
 * órdenes colgadas de ellas por el ítem radicado.
 */
abstract class InstalacionPorReferenciaTestCase extends ApiV1TestCase
{
    protected int $idRemision;

    protected int $idRadicado;

    protected int $idContrato;

    protected function obra(string $codigo = 'OB-1'): void
    {
        $this->idRemision = $this->crearRemision([
            'consecutivo' => 'R-'.$codigo,
            'consecutivo_obra' => $codigo,
            'consecutivo_radicado' => 'RAD-'.$codigo,
            'estado' => 2,
        ]);
        $this->idRadicado = (int) DB::table('remisiones')->where('id', $this->idRemision)->value('id_radicado');
        $this->idContrato = (int) DB::table('radicaciones')->where('id', $this->idRadicado)->value('idContrato');
    }

    /** Línea de contrato (referencia) con su ítem radicado. Devuelve [idLinea, idItemRadicado]. */
    protected function referencia(?string $campo6, ?int $idContrato = null, string $serie = 'PRACTIKA', string $ubicacion = 'ALCOBA'): array
    {
        $idLinea = DB::table('contratos_lines')->insertGetId([
            'idContrato' => $idContrato ?? $this->idContrato,
            'campo4' => $serie,
            'campo6' => $campo6,
            'campo8' => $ubicacion,
        ]);

        $idItem = DB::table('radicaciones_items')->insertGetId([
            'idRadicacion' => $this->idRadicado,
            'idItemContrato' => $idLinea,
        ]);

        return [$idLinea, $idItem];
    }

    /**
     * Orden de la obra con `cantidad` piezas; las `remitidas` primeras llevan
     * etiqueta en la remisión despachada.
     */
    protected function orden(string $codigo, ?int $idItem, int $cantidad, ?int $remitidas = null, array $extra = []): int
    {
        for ($pieza = 1; $pieza <= ($remitidas ?? $cantidad); $pieza++) {
            $this->agregarLineaRemision($this->idRemision, [
                'orden_produccion' => $codigo,
                'pieza' => $pieza,
                'codigo_producto' => $codigo.'PZA'.$pieza,
            ]);
        }

        if (! DB::table('ordenes_produccion_radicados')->where('orden_produccion', $codigo)->exists()) {
            DB::table('ordenes_produccion_radicados')->insert(['orden_produccion' => $codigo]);
        }

        DB::table('ordenes_produccion_radicados')->where('orden_produccion', $codigo)->update($extra + [
            'id_radicado' => $this->idRadicado,
            'id_item_radicado' => $idItem,
            'cantidad_estructuras' => $cantidad,
        ]);

        return (int) DB::table('ordenes_produccion_radicados')->where('orden_produccion', $codigo)->value('id');
    }

    /** Fila de ordenes_produccion_piezas tal como la dejaría la app. */
    protected function reporte(int $idOrden, int $pieza, int $recibida = 1, ?float $porcentaje = null, ?int $estado = null, array $procesos = []): void
    {
        DB::table('ordenes_produccion_piezas')->insert([
            'id_orden_produccion' => $idOrden,
            'pieza' => $pieza,
            'estado_recibe_obra' => $recibida,
            'porcentaje_instalacion' => $porcentaje,
            'estado_instalacion' => $estado,
            'proceso_instalacion' => $procesos === [] ? null : json_encode($procesos),
        ]);
    }
}
