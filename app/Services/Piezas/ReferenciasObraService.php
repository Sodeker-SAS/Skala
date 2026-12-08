<?php

namespace App\Services\Piezas;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Referencias arquitectónicas de una obra (V-1, PV-2…) con el avance de
 * instalación de sus piezas.
 *
 * Una referencia es una línea de contrato (contratos_lines, `campo6`). Llega a
 * la orden de producción por orden → ítem radicado (id_item_radicado) → línea.
 * Una orden no tiene referencia —y va al grupo «Sin referencia»— cuando no tiene
 * ítem, cuando su ítem o la línea ya no existen, cuando la línea es de otro
 * contrato que el de su radicación (hay órdenes importadas con un ítem fijo de
 * otra obra) o cuando la línea no tiene `campo6`.
 */
class ReferenciasObraService
{
    /** Ningún contrato tiene ese código de obra. */
    public const ERROR_OBRA_NO_EXISTE = 'obra_no_existe';

    /**
     * Añade a una consulta sobre `ordenes_produccion_radicados AS OPR` la
     * columna `id_item_contrato` (null sin referencia válida) y `referencia`.
     * La consulta no debe unir ya RD, RI ni CL.
     */
    public static function conReferencia(Builder $consulta): Builder
    {
        return self::unirReferencia($consulta)
            ->addSelect(DB::raw(self::expresionIdItem().' AS id_item_contrato'))
            ->addSelect(DB::raw('CASE WHEN '.self::condicionValida().' THEN TRIM(CL.campo6) END AS referencia'));
    }

    /**
     * Solo las uniones (RD, RI y CL) sin tocar las columnas, para filtrar con
     * expresionIdItem() o condicionValida() y luego hacer pluck.
     */
    public static function unirReferencia(Builder $consulta): Builder
    {
        return $consulta
            ->leftJoin('radicaciones AS RD', 'RD.id', '=', 'OPR.id_radicado')
            ->leftJoin('radicaciones_items AS RI', 'RI.id', '=', 'OPR.id_item_radicado')
            ->leftJoin('contratos_lines AS CL', function ($join) {
                $join->on('CL.id', '=', 'RI.idItemContrato')
                    ->on('CL.idContrato', '=', 'RD.idContrato');
            });
    }

    /** La expresión SQL del id de la línea de contrato, o NULL. */
    public static function expresionIdItem(): string
    {
        return 'CASE WHEN '.self::condicionValida().' THEN CL.id END';
    }

    /** La línea existe, es del contrato de la radicación y tiene campo6. */
    public static function condicionValida(): string
    {
        return "CL.id IS NOT NULL AND TRIM(COALESCE(CL.campo6, '')) <> ''";
    }

    /**
     * Las referencias de la obra con sus conteos, en orden natural (V-2 antes
     * que V-10) y «Sin referencia» al final si alguna orden quedó sin ella.
     *
     * Conteos por pieza: `total` son todas las piezas de las órdenes
     * (cantidad_estructuras); `recibidas`, las marcadas como recibidas en obra;
     * `pendientes_instalar`, recibidas sin avance; `en_proceso` e `instaladas`
     * según InstalacionPiezaService::estadoLeido.
     *
     * @return array<int,array<string,mixed>>|string
     */
    public function listar(string $codigoObra): array|string
    {
        $contratos = DB::table('contratos')->where('consecutivo', $codigoObra)->pluck('id');

        if ($contratos->isEmpty()) {
            return self::ERROR_OBRA_NO_EXISTE;
        }

        $ordenes = self::conReferencia(DB::table('ordenes_produccion_radicados AS OPR'))
            ->whereIn('RD.idContrato', $contratos)
            ->addSelect('OPR.id', 'OPR.cantidad_estructuras', 'CL.campo4 AS serie', 'CL.campo8 AS ubicacion')
            ->get();

        $grupos = [];
        $grupoDeOrden = [];

        foreach ($ordenes as $orden) {
            $clave = $orden->id_item_contrato === null ? 0 : (int) $orden->id_item_contrato;
            $grupoDeOrden[(int) $orden->id] = $clave;

            $grupos[$clave] ??= [
                'id_item_contrato' => $clave === 0 ? null : $clave,
                'referencia' => $clave === 0 ? null : $orden->referencia,
                'serie' => $clave === 0 ? null : $this->texto($orden->serie),
                'ubicacion' => $clave === 0 ? null : $this->texto($orden->ubicacion),
                'ordenes' => 0,
                'total' => 0,
                'recibidas' => 0,
                'pendientes_instalar' => 0,
                'en_proceso' => 0,
                'instaladas' => 0,
            ];

            $grupos[$clave]['ordenes']++;
            $grupos[$clave]['total'] += max(0, (int) $orden->cantidad_estructuras);
        }

        $this->sumarReportes($grupos, $grupoDeOrden);

        $sinReferencia = $grupos[0] ?? null;
        unset($grupos[0]);

        $lista = array_values($grupos);
        usort($lista, fn ($a, $b) => strnatcasecmp((string) $a['referencia'], (string) $b['referencia']));

        if ($sinReferencia !== null) {
            $lista[] = $sinReferencia;
        }

        return $lista;
    }

    /**
     * Suma a cada grupo lo que Instalación reportó de sus piezas. Va por lotes
     * de órdenes para no armar un IN gigante en obras grandes.
     *
     * @param  array<int,array<string,mixed>>  $grupos
     * @param  array<int,int>  $grupoDeOrden
     */
    private function sumarReportes(array &$grupos, array $grupoDeOrden): void
    {
        foreach (array_chunk(array_keys($grupoDeOrden), 1000) as $ids) {
            $filas = DB::table('ordenes_produccion_piezas')
                ->whereIn('id_orden_produccion', $ids)
                ->get(['id_orden_produccion', 'estado_recibe_obra', 'estado_instalacion', 'porcentaje_instalacion']);

            foreach ($filas as $fila) {
                $grupo = &$grupos[$grupoDeOrden[(int) $fila->id_orden_produccion]];
                $recibida = (int) $fila->estado_recibe_obra === InstalacionPiezaService::RECIBE_OBRA_SI;
                $estado = InstalacionPiezaService::estadoLeido(
                    $fila->estado_instalacion === null ? null : (int) $fila->estado_instalacion,
                    $fila->porcentaje_instalacion === null ? null : (float) $fila->porcentaje_instalacion,
                );

                if ($recibida) {
                    $grupo['recibidas']++;
                }

                match ($estado) {
                    InstalacionPiezaService::INSTALACION_INSTALADA => $grupo['instaladas']++,
                    InstalacionPiezaService::INSTALACION_EN_PROCESO => $grupo['en_proceso']++,
                    default => $recibida ? $grupo['pendientes_instalar']++ : null,
                };

                unset($grupo);
            }
        }
    }

    private function texto(?string $valor): ?string
    {
        $valor = $valor === null ? null : trim($valor);

        return $valor === '' ? null : $valor;
    }
}
