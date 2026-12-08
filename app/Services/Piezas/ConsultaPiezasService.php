<?php

namespace App\Services\Piezas;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Listado de piezas de órdenes de producción con lo que Instalación reportó de
 * cada una.
 *
 * Una pieza es el consecutivo de 1 a `cantidad_estructuras` de su orden: así
 * numera Calidad las etiquetas. Por defecto solo salen las que ya están en una
 * remisión válida —las que Instalación puede marcar—; con `incluir_planta`
 * salen todas, tengan o no etiquetas todavía.
 *
 * Cada pieza trae la referencia arquitectónica de su orden (ver
 * ReferenciasObraService) y se puede filtrar por ella, por las que faltan por
 * instalar o por estado de instalación.
 */
class ConsultaPiezasService
{
    public const POR_PAGINA_POR_DEFECTO = 25;

    public const POR_PAGINA_MAXIMO = 100;

    /** Ninguna orden de producción tiene ese código. */
    public const ERROR_ORDEN_NO_EXISTE = 'orden_no_existe';

    /** Ninguna remisión tiene ese código. */
    public const ERROR_REMISION_NO_EXISTE = 'remision_no_existe';

    /** Ningún contrato tiene ese código de obra. */
    public const ERROR_OBRA_NO_EXISTE = 'obra_no_existe';

    public const UBICACION_REMISION = 'remision';

    public const UBICACION_PLANTA = 'planta';

    /**
     * @param  array<string,mixed>  $filtros
     * @return array{data:array,meta:array}|string
     */
    public function consultar(array $filtros): array|string
    {
        if (isset($filtros['codigo_remision'])
            && ! DB::table('remisiones')->where('codigo', $filtros['codigo_remision'])->exists()) {
            return self::ERROR_REMISION_NO_EXISTE;
        }

        // Las de esa remisión, si se filtra por ella. Una remisión que existe
        // pero no está en un estado válido no lleva nada: lista vacía, no 404.
        $piezasDeLaRemision = isset($filtros['codigo_remision'])
            ? $this->piezasPorOrden($this->lineasRemitidas()->where('R.codigo', $filtros['codigo_remision']))
            : null;

        $idsOrden = $this->ordenesDeLosFiltros($filtros, $piezasDeLaRemision);

        if (is_string($idsOrden)) {
            return $idsOrden;
        }

        $piezas = $idsOrden === []
            ? []
            : $this->filtrarPorInstalacion($this->piezas($idsOrden, $filtros, $piezasDeLaRemision), $filtros);

        return $this->paginar($piezas, $filtros);
    }

    /**
     * Órdenes que cumplen todos los filtros enviados, igual que en el listado
     * de novedades: la del código, las que tienen piezas en la remisión y las
     * de la obra (orden → radicado → contrato). Un código que no existe
     * devuelve su error; códigos que existen pero no coinciden entre sí dan una
     * lista vacía.
     *
     * @param  array<string,mixed>  $filtros
     * @param  array<int,array<int,true>>|null  $piezasDeLaRemision
     * @return int[]|string
     */
    private function ordenesDeLosFiltros(array $filtros, ?array $piezasDeLaRemision): array|string
    {
        $conjuntos = [];

        if (isset($filtros['orden_produccion'])) {
            $ids = DB::table('ordenes_produccion_radicados')
                ->where('orden_produccion', $filtros['orden_produccion'])
                ->pluck('id')->map(fn ($id) => (int) $id)->all();

            if ($ids === []) {
                return self::ERROR_ORDEN_NO_EXISTE;
            }

            $conjuntos[] = $ids;
        }

        if ($piezasDeLaRemision !== null) {
            $conjuntos[] = array_keys($piezasDeLaRemision);
        }

        if (isset($filtros['codigo_obra'])) {
            $contratos = DB::table('contratos')->where('consecutivo', $filtros['codigo_obra'])->pluck('id');

            if ($contratos->isEmpty()) {
                return self::ERROR_OBRA_NO_EXISTE;
            }

            $consulta = ReferenciasObraService::unirReferencia(DB::table('ordenes_produccion_radicados AS OPR'))
                ->whereIn('RD.idContrato', $contratos);

            // «Sin referencia» solo tiene sentido dentro de una obra (el
            // controlador lo exige), así que se resuelve aquí.
            if (! empty($filtros['sin_referencia'])) {
                $consulta->whereRaw(ReferenciasObraService::expresionIdItem().' IS NULL');
            }

            $conjuntos[] = $consulta->pluck('OPR.id')->map(fn ($id) => (int) $id)->all();
        }

        if (isset($filtros['id_item_contrato'])) {
            // Por la línea directamente (usa índices) y luego que sea válida.
            $conjuntos[] = ReferenciasObraService::unirReferencia(DB::table('ordenes_produccion_radicados AS OPR'))
                ->where('CL.id', (int) $filtros['id_item_contrato'])
                ->whereRaw(ReferenciasObraService::condicionValida())
                ->pluck('OPR.id')->map(fn ($id) => (int) $id)->all();
        }

        return array_values(array_intersect(...$conjuntos));
    }

    /**
     * `pendientes_instalar`: recibidas en obra y aún no instaladas (pendientes
     * y en proceso). `estado_instalacion`: el estado tal como se lee
     * (InstalacionPiezaService::estadoLeido), no el valor crudo de la columna.
     *
     * @param  array<int,array<string,mixed>>  $piezas
     * @param  array<string,mixed>  $filtros
     * @return array<int,array<string,mixed>>
     */
    private function filtrarPorInstalacion(array $piezas, array $filtros): array
    {
        $pendientes = ! empty($filtros['pendientes_instalar']);
        $estado = isset($filtros['estado_instalacion']) ? (int) $filtros['estado_instalacion'] : null;

        if (! $pendientes && $estado === null) {
            return $piezas;
        }

        return array_values(array_filter($piezas, function (array $pieza) use ($pendientes, $estado) {
            $leido = InstalacionPiezaService::estadoLeido($pieza['estado_instalacion'], $pieza['porcentaje_instalacion']);

            if ($pendientes && ($pieza['estado_recibe_obra'] !== InstalacionPiezaService::RECIBE_OBRA_SI
                || $leido === InstalacionPiezaService::INSTALACION_INSTALADA)) {
                return false;
            }

            return $estado === null || $leido === $estado;
        }));
    }

    /**
     * Las piezas de esas órdenes, ya transformadas, ordenadas por orden y pieza.
     *
     * @param  int[]  $idsOrden
     * @param  array<string,mixed>  $filtros
     * @param  array<int,array<int,true>>|null  $piezasDeLaRemision
     * @return array<int,array<string,mixed>>
     */
    private function piezas(array $idsOrden, array $filtros, ?array $piezasDeLaRemision): array
    {
        $ordenes = $this->ordenes($idsOrden);
        $remisiones = $this->remisionesPorPieza($idsOrden);
        $reportes = $this->reportesPorPieza($idsOrden);
        $etiquetas = $this->etiquetasPorPieza($idsOrden);

        $resultado = [];

        foreach ($ordenes as $orden) {
            $id = (int) $orden->id;

            if ($piezasDeLaRemision !== null) {
                // Con remisión, solo las que van en ella: ya están remitidas, así
                // que incluir_planta no cambia nada.
                $numeros = array_keys($piezasDeLaRemision[$id] ?? []);
            } elseif (! empty($filtros['incluir_planta'])) {
                // Todas las de la orden. Se suman las que tengan etiqueta por si
                // alguna quedó con un número fuera de cantidad_estructuras: si
                // existe en la base, no debe desaparecer del listado.
                // range(1, 0) no es vacío en PHP, es [1, 0]: sin cantidad no se
                // inventan piezas.
                $cantidad = (int) $orden->cantidad_estructuras;

                $numeros = array_values(array_unique(array_merge(
                    $cantidad > 0 ? range(1, $cantidad) : [],
                    array_keys($etiquetas[$id] ?? [])
                )));
            } else {
                $numeros = array_keys($remisiones[$id] ?? []);
            }

            if (isset($filtros['pieza'])) {
                $numeros = array_values(array_intersect($numeros, [(int) $filtros['pieza']]));
            }

            sort($numeros);

            foreach ($numeros as $numero) {
                $resultado[] = $this->transformar(
                    $orden,
                    $numero,
                    $etiquetas[$id][$numero] ?? 0,
                    $remisiones[$id][$numero] ?? [],
                    $reportes[$id][$numero] ?? null
                );
            }
        }

        return $resultado;
    }

    /**
     * Las órdenes con su obra, en el orden en que se listan.
     *
     * @param  int[]  $idsOrden
     */
    private function ordenes(array $idsOrden): Collection
    {
        return ReferenciasObraService::conReferencia(DB::table('ordenes_produccion_radicados AS OPR'))
            ->leftJoin('contratos AS CT', 'CT.id', '=', 'RD.idContrato')
            ->leftJoin('obras AS O', 'O.id', '=', 'CT.idObra')
            ->whereIn('OPR.id', $idsOrden)
            ->orderBy('OPR.orden_produccion')
            ->orderBy('OPR.id')
            ->addSelect([
                'OPR.id',
                'OPR.orden_produccion',
                'OPR.descripcion',
                'OPR.cantidad_estructuras',
                'OPR.ubicacion AS ubicacion_obra',
                'OPR.alto',
                'OPR.largo',
                'CT.consecutivo AS codigo_obra',
                'O.nombre AS nombre_obra',
            ])
            ->get();
    }

    /**
     * Códigos de las remisiones válidas donde va cada pieza: orden → pieza →
     * [códigos]. Una pieza está en una remisión si alguna de sus etiquetas lo
     * está.
     *
     * @param  int[]  $idsOrden
     * @return array<int,array<int,string[]>>
     */
    private function remisionesPorPieza(array $idsOrden): array
    {
        $filas = $this->lineasRemitidas()
            ->whereIn('OPD.id_orden_produccion', $idsOrden)
            ->distinct()
            ->orderBy('R.id')
            ->get(['OPD.id_orden_produccion', 'OPD.pieza', 'R.id AS id_remision', 'R.codigo']);

        $porPieza = [];

        foreach ($filas as $fila) {
            $porPieza[(int) $fila->id_orden_produccion][(int) $fila->pieza][(int) $fila->id_remision] = (string) $fila->codigo;
        }

        foreach ($porPieza as $orden => $piezas) {
            foreach ($piezas as $pieza => $codigos) {
                $porPieza[$orden][$pieza] = array_values($codigos);
            }
        }

        return $porPieza;
    }

    /**
     * Lo reportado por Instalación: orden → pieza → fila de ordenes_produccion_piezas.
     *
     * @param  int[]  $idsOrden
     * @return array<int,array<int,object>>
     */
    private function reportesPorPieza(array $idsOrden): array
    {
        $porPieza = [];

        foreach (DB::table('ordenes_produccion_piezas')->whereIn('id_orden_produccion', $idsOrden)->get() as $fila) {
            $porPieza[(int) $fila->id_orden_produccion][(int) $fila->pieza] = $fila;
        }

        return $porPieza;
    }

    /**
     * Etiquetas en remisiones en un estado válido: el mismo criterio con el
     * que Instalación puede marcar la pieza.
     */
    private function lineasRemitidas()
    {
        return DB::table('ordenes_produccion_detalles AS OPD')
            ->join('remisiones_lines AS RL', 'RL.id_orden_produccion_detalle', '=', 'OPD.id')
            ->join('remisiones AS R', 'R.id', '=', 'RL.id_remision')
            ->whereNotNull('OPD.pieza')
            ->whereIn('R.estado', InstalacionPiezaService::ESTADOS_REMISION_VALIDOS);
    }

    /**
     * Cuántas etiquetas tiene cada pieza, de todos los tipos y estén o no en
     * una remisión: orden → pieza → total. Una pieza sin etiquetas no aparece.
     *
     * @param  int[]  $idsOrden
     * @return array<int,array<int,int>>
     */
    private function etiquetasPorPieza(array $idsOrden): array
    {
        $filas = DB::table('ordenes_produccion_detalles')
            ->whereIn('id_orden_produccion', $idsOrden)
            ->whereNotNull('pieza')
            ->groupBy('id_orden_produccion', 'pieza')
            ->get(['id_orden_produccion', 'pieza', DB::raw('COUNT(*) AS total')]);

        $porPieza = [];

        foreach ($filas as $fila) {
            $porPieza[(int) $fila->id_orden_produccion][(int) $fila->pieza] = (int) $fila->total;
        }

        return $porPieza;
    }

    /**
     * Orden → pieza → true, a partir de una consulta sobre etiquetas (OPD).
     *
     * @return array<int,array<int,true>>
     */
    private function piezasPorOrden($consulta): array
    {
        $porOrden = [];

        foreach ($consulta->distinct()->get(['OPD.id_orden_produccion', 'OPD.pieza']) as $fila) {
            $porOrden[(int) $fila->id_orden_produccion][(int) $fila->pieza] = true;
        }

        return $porOrden;
    }

    /**
     * @param  string[]  $remisiones
     * @return array<string,mixed>
     */
    private function transformar(object $orden, int $pieza, int $totalEtiquetas, array $remisiones, ?object $reporte): array
    {
        return [
            'orden_produccion' => $orden->orden_produccion,
            'pieza' => $pieza,
            'total_piezas' => $orden->cantidad_estructuras === null ? null : (int) $orden->cantidad_estructuras,
            'descripcion' => $orden->descripcion,
            // 0 en una pieza de planta a la que Calidad aún no le generó etiquetas.
            'total_etiquetas' => $totalEtiquetas,
            'ubicacion' => $remisiones === [] ? self::UBICACION_PLANTA : self::UBICACION_REMISION,
            'remisiones' => $remisiones,
            'codigo_obra' => $orden->codigo_obra,
            'nombre_obra' => $orden->nombre_obra,
            // Referencia arquitectónica (V-1…); null = «Sin referencia».
            'id_item_contrato' => $orden->id_item_contrato === null ? null : (int) $orden->id_item_contrato,
            'referencia' => $orden->referencia,
            // Dónde va en la obra (de la orden). `ubicacion` ya dice planta o remisión.
            'ubicacion_obra' => $this->textoONulo($orden->ubicacion_obra),
            'alto' => $this->numeroONulo($orden->alto),
            'largo' => $this->numeroONulo($orden->largo),
            // Sin reporte todo vale 0, igual que en la consulta de etiqueta:
            // quien consume compara sin contemplar el caso vacío. Las fechas sí
            // quedan nulas, que es lo que distingue «nadie lo ha reportado».
            'estado_recibe_obra' => (int) ($reporte->estado_recibe_obra ?? 0),
            'fecha_recibe_obra' => $this->comoIso8601($reporte->fecha_recibe_obra ?? null),
            'porcentaje_instalacion' => (float) ($reporte->porcentaje_instalacion ?? 0),
            'estado_instalacion' => (int) ($reporte->estado_instalacion ?? 0),
            'fecha_instalacion' => $this->comoIso8601($reporte->fecha_instalacion ?? null),
            'proceso_instalacion' => InstalacionPiezaService::procesosDe($reporte->proceso_instalacion ?? null),
        ];
    }

    /**
     * La paginación solo se aplica si se pide, igual que en el resto de la API v1.
     *
     * @param  array<int,array<string,mixed>>  $piezas
     * @param  array<string,mixed>  $filtros
     * @return array{data:array,meta:array}
     */
    private function paginar(array $piezas, array $filtros): array
    {
        $total = count($piezas);

        if (! isset($filtros['pagina']) && ! isset($filtros['por_pagina'])) {
            return ['data' => $piezas, 'meta' => ['total' => $total]];
        }

        $porPagina = (int) ($filtros['por_pagina'] ?? self::POR_PAGINA_POR_DEFECTO);
        $pagina = (int) ($filtros['pagina'] ?? 1);

        return [
            'data' => array_slice($piezas, ($pagina - 1) * $porPagina, $porPagina),
            'meta' => [
                'pagina' => $pagina,
                'por_pagina' => $porPagina,
                'total' => $total,
                'ultima_pagina' => $total > 0 ? (int) ceil($total / $porPagina) : 1,
            ],
        ];
    }

    private function textoONulo(?string $valor): ?string
    {
        $valor = $valor === null ? null : trim($valor);

        return $valor === '' ? null : $valor;
    }

    /** alto y largo son texto en la base; se publican como número (mm). */
    private function numeroONulo($valor): ?float
    {
        return is_numeric($valor) ? (float) $valor : null;
    }

    private function comoIso8601(?string $fecha): ?string
    {
        return $fecha === null ? null : Carbon::parse($fecha)->toIso8601String();
    }
}
