<?php

namespace App\Services\Novedades;

use App\Models\ordenes_produccion_radicados_novedades;
use App\Services\Adjuntos\AlmacenImagenes;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Consulta de las novedades de instalación (proceso 8) para la API v1.
 *
 * Se listan por orden de producción y, si se pide, por pieza. Una novedad sin
 * piezas es de toda la orden, así que también afecta a cualquier pieza: al
 * filtrar por pieza se incluyen, con el mismo criterio con el que Remisiones
 * avisa de novedades pendientes al escanear.
 *
 * El listado no trae los adjuntos, solo cuántos tiene cada novedad: se piden
 * aparte, por el código de una o varias novedades, con adjuntosDe().
 */
class ConsultaNovedadesInstalacionService
{
    /** Proceso → nombre, como los muestra comp-novedades-ordenes.js en la web. */
    public const NOMBRES_PROCESO = [
        1 => 'Corte',
        2 => 'Troquelado',
        3 => 'Ensamble',
        4 => 'Silicona',
        5 => 'Calidad',
        6 => 'Remisiones',
        7 => 'Vidrio',
        8 => 'Instalación',
    ];

    public const NOMBRES_ESTADO = [
        1 => 'Pendiente',
        2 => 'Finalizado',
    ];

    public const POR_PAGINA_POR_DEFECTO = 25;

    public const POR_PAGINA_MAXIMO = 100;

    /** Ninguna orden de producción tiene ese código. */
    public const ERROR_ORDEN_NO_EXISTE = 'orden_no_existe';

    public function __construct(private readonly AlmacenImagenes $almacen) {}

    /**
     * Novedades de la orden, de la más reciente a la más antigua. La paginación
     * solo se aplica si se pide, igual que en el resto de la API v1.
     *
     * Se filtra por pieza después de leer: `piezas` es un arreglo JSON en texto
     * y una orden tiene pocas novedades, así que no vale la pena depender de las
     * funciones JSON de cada motor.
     *
     * @param  array<string,mixed>  $filtros
     * @return array{data:array,meta:array}|string
     */
    public function consultar(array $filtros): array|string
    {
        $idsOrden = DB::table('ordenes_produccion_radicados')
            ->where('orden_produccion', $filtros['orden_produccion'])
            ->pluck('id');

        if ($idsOrden->isEmpty()) {
            return self::ERROR_ORDEN_NO_EXISTE;
        }

        $novedades = $this->consultaBase()
            ->whereIn('N.id_orden_produccion', $idsOrden)
            ->get();

        if (isset($filtros['pieza'])) {
            $pieza = (int) $filtros['pieza'];
            $novedades = $novedades->filter(function ($novedad) use ($pieza) {
                $piezas = $this->piezasDe($novedad->piezas);

                return $piezas === [] || in_array($pieza, $piezas, true);
            })->values();
        }

        if (! isset($filtros['pagina']) && ! isset($filtros['por_pagina'])) {
            return [
                'data' => $this->transformar($novedades),
                'meta' => ['total' => $novedades->count()],
            ];
        }

        $total = $novedades->count();
        $porPagina = (int) ($filtros['por_pagina'] ?? self::POR_PAGINA_POR_DEFECTO);
        $pagina = (int) ($filtros['pagina'] ?? 1);

        return [
            'data' => $this->transformar($novedades->forPage($pagina, $porPagina)->values()),
            'meta' => [
                'pagina' => $pagina,
                'por_pagina' => $porPagina,
                'total' => $total,
                'ultima_pagina' => $total > 0 ? (int) ceil($total / $porPagina) : 1,
            ],
        ];
    }

    /** Una novedad de instalación por su id, o null si no existe o es de otro proceso. */
    public function buscar(int $id): ?array
    {
        $novedad = $this->consultaBase()->where('N.id', $id)->first();

        return $novedad === null ? null : $this->transformar(collect([$novedad]))[0];
    }

    /** @param  int[]  $idsNovedad */
    public function contarAdjuntosDe(array $idsNovedad): int
    {
        return $this->consultaAdjuntosDe($idsNovedad)->count();
    }

    /**
     * Adjuntos de esas novedades con su imagen en base64, uno a uno. Es un
     * generador para que quien responde los escriba a medida que salen y en
     * memoria solo haya una imagen a la vez. Los códigos que no son de
     * novedades de instalación no traen nada.
     *
     * @param  int[]  $idsNovedad
     * @return \Generator<int,array<string,mixed>>
     */
    public function adjuntosDe(array $idsNovedad): \Generator
    {
        $adjuntos = $this->consultaAdjuntosDe($idsNovedad)
            ->select(['A.id', 'A.id_novedad', 'A.nombre', 'A.url', 'A.extension', 'A.tamanomb'])
            ->orderBy('A.id_novedad')
            ->orderBy('A.id')
            ->get();

        foreach ($adjuntos as $adjunto) {
            yield ['codigo_novedad' => (int) $adjunto->id_novedad]
                + $this->transformarAdjunto($adjunto)
                + $this->almacen->leer($adjunto->url);
        }
    }

    /** Adjunto sin su imagen: la respuesta de la creación y el lote la suman aparte. */
    public function transformarAdjunto(object $adjunto): array
    {
        return [
            'codigo' => (int) $adjunto->id,
            'nombre' => $adjunto->nombre,
            'url' => $adjunto->url,
            'extension' => $adjunto->extension,
            'tamano_mb' => (float) $adjunto->tamanomb,
        ];
    }

    /**
     * Piezas guardadas como arreglo JSON. Vacío o nulo significa toda la orden.
     *
     * @return int[]
     */
    public function piezasDe(?string $json): array
    {
        $piezas = $json ? json_decode($json, true) : [];

        return is_array($piezas) ? array_values(array_map('intval', $piezas)) : [];
    }

    private function consultaBase(): Builder
    {
        return DB::table('ordenes_produccion_radicados_novedades AS N')
            ->join('ordenes_produccion_radicados AS OPR', 'OPR.id', '=', 'N.id_orden_produccion')
            ->leftJoin('users AS UC', 'UC.id', '=', 'N.id_usuario_crea')
            ->leftJoin('users AS UM', 'UM.id', '=', 'N.id_usuario_modifica')
            ->where('N.proceso', ordenes_produccion_radicados_novedades::PROCESO_INSTALACION)
            ->select([
                'N.id',
                'OPR.orden_produccion',
                'N.proceso',
                'N.fecha',
                'N.descripcion',
                'N.piezas',
                'N.estado',
                'N.fecha_cierre',
                'N.proceso_cierre',
                'N.observacion_cierre',
                'UC.identificacion AS identificacion_usuario_crea',
                'UC.name AS nombre_usuario_crea',
                'UM.identificacion AS identificacion_usuario_cierre',
                'UM.name AS nombre_usuario_cierre',
            ])
            ->orderByDesc('N.fecha')
            ->orderByDesc('N.id');
    }

    /**
     * Los adjuntos se cuentan en una sola consulta para toda la página.
     *
     * @param  \Illuminate\Support\Collection<int,object>  $novedades
     */
    private function transformar($novedades): array
    {
        $cantidadesAdjuntos = DB::table('ordenes_produccion_radicados_novedades_adjuntos')
            ->whereIn('id_novedad', $novedades->pluck('id'))
            ->groupBy('id_novedad')
            ->selectRaw('id_novedad, COUNT(*) as cantidad')
            ->pluck('cantidad', 'id_novedad');

        return $novedades->map(function ($novedad) use ($cantidadesAdjuntos) {
            $piezas = $this->piezasDe($novedad->piezas);
            $procesoCierre = $novedad->proceso_cierre !== null ? (int) $novedad->proceso_cierre : null;

            return [
                // El id de la novedad se publica como su código.
                'codigo' => (int) $novedad->id,
                'orden_produccion' => $novedad->orden_produccion,
                'proceso' => (int) $novedad->proceso,
                'nombre_proceso' => self::NOMBRES_PROCESO[(int) $novedad->proceso] ?? null,
                'fecha' => $this->comoIso8601($novedad->fecha),
                'descripcion' => $novedad->descripcion,
                'piezas' => $piezas,
                'toda_la_orden' => $piezas === [],
                'estado' => (int) $novedad->estado,
                'nombre_estado' => self::NOMBRES_ESTADO[(int) $novedad->estado] ?? null,
                'fecha_cierre' => $this->comoIso8601($novedad->fecha_cierre),
                'proceso_cierre' => $procesoCierre,
                'nombre_proceso_cierre' => $procesoCierre !== null ? (self::NOMBRES_PROCESO[$procesoCierre] ?? null) : null,
                'observacion_cierre' => $novedad->observacion_cierre,
                'identificacion_usuario_crea' => $novedad->identificacion_usuario_crea,
                'nombre_usuario_crea' => $novedad->nombre_usuario_crea,
                'identificacion_usuario_cierre' => $novedad->identificacion_usuario_cierre,
                'nombre_usuario_cierre' => $novedad->nombre_usuario_cierre,
                'cantidad_adjuntos' => (int) ($cantidadesAdjuntos[$novedad->id] ?? 0),
            ];
        })->all();
    }

    /** @param  int[]  $idsNovedad */
    private function consultaAdjuntosDe(array $idsNovedad): Builder
    {
        return DB::table('ordenes_produccion_radicados_novedades_adjuntos AS A')
            ->join('ordenes_produccion_radicados_novedades AS N', 'N.id', '=', 'A.id_novedad')
            ->where('N.proceso', ordenes_produccion_radicados_novedades::PROCESO_INSTALACION)
            ->whereIn('A.id_novedad', $idsNovedad);
    }

    /** Las fechas se publican en ISO 8601, en la zona de la aplicación (Bogotá). */
    private function comoIso8601(?string $fecha): ?string
    {
        return $fecha === null ? null : Carbon::parse($fecha)->toIso8601String();
    }
}
