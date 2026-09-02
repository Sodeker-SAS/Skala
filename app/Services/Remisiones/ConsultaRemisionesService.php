<?php

namespace App\Services\Remisiones;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Consulta de remisiones para la API v1.
 *
 * Misma forma que ConsultaContratosService: sin alcance por rol, filtros
 * opcionales que se acumulan con AND, orden a elección y paginación solo si se
 * pide.
 *
 * La obra no cuelga de la remisión: se llega por
 * remisiones.id_radicado → radicaciones.idContrato → contratos.idObra.
 */
class ConsultaRemisionesService
{
    /**
     * Estado → nombre con el que se muestra en la aplicación.
     *
     * Son los rótulos que el usuario ve en el listado de remisiones
     * (resources/views/remisiones/index.blade.php), no una traducción propia:
     * si la API los nombrara distinto, la misma remisión tendría dos nombres
     * según dónde se mire.
     */
    public const NOMBRES_ESTADO = [
        0 => 'Borrador',
        1 => 'En Proceso',
        2 => 'Despachado',
        3 => 'Anulado',
    ];

    /**
     * Estados de una remisión a lo largo de su vida.
     */
    public const ESTADOS = [0, 1, 2, 3];

    /**
     * Campo publicado → expresión por la que se ordena. Lista blanca: la
     * expresión nunca sale de lo que llegue por la query string.
     *
     * El consecutivo se ordena por su valor numérico. Se guarda como texto
     * ('001', '002'…), así que comparándolo carácter a carácter '999' quedaría
     * por encima de '1000'.
     */
    public const COLUMNAS_ORDENABLES = [
        'consecutivo' => 'CAST(R.codigo AS UNSIGNED)',
        'fecha' => 'R.fecha',
        'estado' => 'R.estado',
        'nombre_estado' => self::ORDEN_POR_NOMBRE_ESTADO,
        'consecutivo_obra' => 'CT.consecutivo',
        'nombre_obra' => 'O.nombre',
        'consecutivo_radicado' => 'RD.consecutivo',
    ];

    /**
     * Ordenar por nombre_estado ordena alfabéticamente por el rótulo, no por el
     * número: pedir «ordena por nombre» y recibir el orden del flujo de trabajo
     * sería desconcertante.
     */
    private const ORDEN_POR_NOMBRE_ESTADO =
        "CASE R.estado WHEN 0 THEN 'Borrador' WHEN 1 THEN 'En Proceso' WHEN 2 THEN 'Despachado' WHEN 3 THEN 'Anulado' END";

    public const ORDENES = ['asc', 'desc'];

    private const ORDENAR_POR_POR_DEFECTO = 'fecha';

    private const ORDEN_POR_DEFECTO = 'desc';

    /**
     * Filtro de texto → expresión SQL sobre la que se busca.
     */
    private const EXPRESIONES_PARCIALES = [
        'nombre_obra' => 'O.nombre',
    ];

    /**
     * Filtro de código → columna con la que se compara por igualdad.
     *
     * Los tres son identificadores, no textos donde buscar: si coincidieran por
     * fragmento, pedir la obra «1234» traería también la «123456» y no habría
     * forma de pedir solo una. Al comparar por columna directa el motor puede
     * además usar su índice.
     */
    private const COLUMNAS_EXACTAS = [
        'consecutivo' => 'R.codigo',
        'consecutivo_obra' => 'CT.consecutivo',
        'consecutivo_radicado' => 'RD.consecutivo',
    ];

    /**
     * Extremo del rango → operador con el que se compara contra la fecha.
     */
    private const COMPARADORES_RANGO_FECHA = [
        'fecha_desde' => '>=',
        'fecha_hasta' => '<=',
    ];

    /**
     * La fecha se guarda como día (date('Y-m-d')), pero se recorta igual por si
     * alguna fila llegó con hora: así el filtro por día exacto no se la salta.
     */
    private const EXPRESION_FECHA = 'DATE(R.fecha)';

    public const POR_PAGINA_POR_DEFECTO = 25;

    public const POR_PAGINA_MAXIMO = 100;

    /**
     * La paginación solo se aplica si el consumidor envía `pagina` o
     * `por_pagina`. Sin ellos se devuelve el listado completo y `meta` trae
     * únicamente el total.
     *
     * Los filtros de valor llegan siempre como arreglo, aunque traigan un solo
     * valor: el controlador los normaliza.
     *
     * @param  array<string,mixed>  $filtros
     * @return array{data:array,meta:array}
     */
    public function consultar(array $filtros): array
    {
        $consulta = $this->consultaBase();

        $this->aplicarFiltros($consulta, $filtros);
        $this->aplicarOrden($consulta, $filtros);

        if (! $this->pidePaginacion($filtros)) {
            $remisiones = $consulta->get();

            return [
                'data' => $remisiones->map(fn ($remision) => $this->transformar($remision))->all(),
                'meta' => ['total' => $remisiones->count()],
            ];
        }

        $total = (clone $consulta)->count();

        $porPagina = (int) ($filtros['por_pagina'] ?? self::POR_PAGINA_POR_DEFECTO);
        $pagina = (int) ($filtros['pagina'] ?? 1);

        $remisiones = $consulta->forPage($pagina, $porPagina)->get();

        return [
            'data' => $remisiones->map(fn ($remision) => $this->transformar($remision))->all(),
            'meta' => [
                'pagina' => $pagina,
                'por_pagina' => $porPagina,
                'total' => $total,
                'ultima_pagina' => $total > 0 ? (int) ceil($total / $porPagina) : 1,
            ],
        ];
    }

    private function consultaBase(): Builder
    {
        // Todos los joins por la izquierda: una remisión que todavía no tiene
        // radicado no desaparece del listado, llega con la obra en null. Con
        // joins internos se caería sin que el consumidor pudiera notarlo.
        return DB::table('remisiones AS R')
            ->leftJoin('radicaciones AS RD', 'RD.id', '=', 'R.id_radicado')
            ->leftJoin('contratos AS CT', 'CT.id', '=', 'RD.idContrato')
            ->leftJoin('obras AS O', 'O.id', '=', 'CT.idObra')
            ->select([
                'R.codigo AS consecutivo',
                DB::raw(self::EXPRESION_FECHA.' AS fecha'),
                'R.estado',
                'CT.consecutivo AS consecutivo_obra',
                'O.nombre AS nombre_obra',
                'RD.consecutivo AS consecutivo_radicado',
            ]);
    }

    /**
     * Cada campo publicado se puede filtrar por su propio nombre. El nombre de
     * la obra busca por coincidencia parcial; los consecutivos y el estado, por
     * valor exacto; la fecha, por día exacto o por rango.
     *
     * Varios valores del mismo filtro se combinan con OR; filtros distintos, con
     * AND.
     *
     * @param  array<string,mixed>  $filtros
     */
    private function aplicarFiltros(Builder $consulta, array $filtros): void
    {
        foreach (self::COLUMNAS_EXACTAS as $filtro => $columna) {
            if (! empty($filtros[$filtro])) {
                $consulta->whereIn($columna, (array) $filtros[$filtro]);
            }
        }

        foreach (self::EXPRESIONES_PARCIALES as $filtro => $expresion) {
            if (! empty($filtros[$filtro])) {
                $this->filtrarParcial($consulta, $expresion, (array) $filtros[$filtro]);
            }
        }

        if (! empty($filtros['fecha'])) {
            $dias = (array) $filtros['fecha'];
            $marcadores = implode(', ', array_fill(0, count($dias), '?'));

            $consulta->whereRaw(self::EXPRESION_FECHA." IN ({$marcadores})", $dias);
        }

        foreach (self::COMPARADORES_RANGO_FECHA as $filtro => $comparador) {
            if (! empty($filtros[$filtro])) {
                $consulta->whereRaw(self::EXPRESION_FECHA." {$comparador} ?", [$filtros[$filtro]]);
            }
        }

        // isset y no empty: el estado 0 (borrador) es un valor legítimo que
        // empty() descartaría.
        if (isset($filtros['estado'])) {
            $consulta->whereIn('R.estado', (array) $filtros['estado']);
        }

        if (isset($filtros['nombre_estado'])) {
            $consulta->whereIn('R.estado', $this->estadosDesdeNombres((array) $filtros['nombre_estado']));
        }
    }

    /**
     * Traduce los nombres de estado a sus números, sin distinguir mayúsculas.
     *
     * @param  array<int,string>  $nombres
     * @return array<int,int>
     */
    private function estadosDesdeNombres(array $nombres): array
    {
        $porNombre = [];

        foreach (self::NOMBRES_ESTADO as $estado => $nombre) {
            $porNombre[mb_strtolower($nombre)] = $estado;
        }

        $estados = [];

        foreach ($nombres as $nombre) {
            $clave = mb_strtolower(trim((string) $nombre));

            if (array_key_exists($clave, $porNombre)) {
                $estados[] = $porNombre[$clave];
            }
        }

        return $estados;
    }

    /**
     * Coincidencia parcial sin distinguir mayúsculas. Varios valores del mismo
     * filtro se unen con OR dentro de su propio grupo, para que el AND con los
     * demás filtros aplique al conjunto y no solo al último valor.
     *
     * Los comodines que vengan en el valor se escapan con `!` —un carácter, no
     * la contrabarra— porque MySQL y SQLite no tratan igual `ESCAPE '\\'`.
     *
     * @param  array<int,string>  $valores
     */
    private function filtrarParcial(Builder $consulta, string $expresion, array $valores): void
    {
        $consulta->where(function (Builder $grupo) use ($expresion, $valores) {
            foreach ($valores as $valor) {
                $valor = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower((string) $valor));

                $grupo->orWhereRaw("LOWER({$expresion}) LIKE ? ESCAPE '!'", ['%'.$valor.'%']);
            }
        });
    }

    /**
     * Ordena por el campo pedido, o por fecha descendente si no se pide ninguno.
     * El desempate va siempre: la fecha es un día sin hora, así que sin él dos
     * remisiones del mismo día podrían cambiar de posición entre páginas.
     *
     * @param  array<string,mixed>  $filtros
     */
    private function aplicarOrden(Builder $consulta, array $filtros): void
    {
        $campo = $filtros['ordenar_por'] ?? self::ORDENAR_POR_POR_DEFECTO;
        $orden = $filtros['orden'] ?? self::ORDEN_POR_DEFECTO;

        $expresion = self::COLUMNAS_ORDENABLES[$campo] ?? self::COLUMNAS_ORDENABLES[self::ORDENAR_POR_POR_DEFECTO];
        $direccion = in_array($orden, self::ORDENES, true) ? $orden : self::ORDEN_POR_DEFECTO;

        $consulta
            ->orderByRaw($expresion.' '.$direccion)
            ->orderByDesc('R.id');
    }

    /**
     * Basta con uno de los dos parámetros para activar la paginación: el que
     * falte toma su valor por defecto.
     *
     * @param  array<string,mixed>  $filtros
     */
    private function pidePaginacion(array $filtros): bool
    {
        return isset($filtros['pagina']) || isset($filtros['por_pagina']);
    }

    private function transformar(object $remision): array
    {
        return [
            'consecutivo' => $remision->consecutivo,
            'fecha' => $remision->fecha,
            'estado' => $remision->estado === null ? null : (int) $remision->estado,
            'nombre_estado' => self::NOMBRES_ESTADO[$remision->estado] ?? null,
            'consecutivo_obra' => $remision->consecutivo_obra,
            'nombre_obra' => $remision->nombre_obra,
            'consecutivo_radicado' => $remision->consecutivo_radicado,
        ];
    }
}
