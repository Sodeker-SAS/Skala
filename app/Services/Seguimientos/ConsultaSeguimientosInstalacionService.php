<?php

namespace App\Services\Seguimientos;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Consulta de los seguimientos de instalación para la API v1.
 *
 * Solo lee los módulos de instalación de chats_seguimientos, de obra y de
 * remisión. Los filtros son opcionales y se acumulan con AND; la paginación
 * solo se aplica si se pide, igual que en contratos y remisiones.
 *
 * Un seguimiento de remisión también pertenece a la obra de esa remisión
 * (remisión → radicado → contrato): filtrar por código de obra trae los de la
 * obra y los de todas sus remisiones.
 *
 * El listado no trae adjuntos, solo cuántos tiene cada seguimiento: se piden
 * aparte, por el código de uno o varios seguimientos, con adjuntosDe().
 *
 * A diferencia de la creación, aquí un código de obra o una identificación
 * repetidos no son un error: el listado trae los seguimientos de todos los
 * contratos o usuarios que coincidan.
 */
class ConsultaSeguimientosInstalacionService
{
    /** Tipo → nombre con el que se muestra en la web (comp-seguimiento.js). */
    public const NOMBRES_TIPO = [
        1 => 'Comentario',
        2 => 'Compromiso',
        3 => 'Tareas',
    ];

    public const POR_PAGINA_POR_DEFECTO = 25;

    public const POR_PAGINA_MAXIMO = 100;

    /**
     * Filtro → columna con la que se compara por igualdad. Son identificadores:
     * pedir la obra «1234» no debe traer la «123456».
     */
    private const COLUMNAS_EXACTAS = [
        'codigo_obra' => 'CT.consecutivo',
        'codigo_remision' => 'RM.codigo',
        'identificacion_responsable' => 'R.identificacion',
    ];

    /**
     * Contrato del seguimiento: el registro mismo si es de obra, o el de su
     * remisión si es de remisión.
     */
    private const EXPRESION_ID_CONTRATO =
        "CASE WHEN S.modulo = 'instalacion_remision' THEN RD.idContrato ELSE S.idRegistro END";

    /**
     * @param  array<string,mixed>  $filtros
     * @return array{data:array,meta:array}
     */
    public function consultar(array $filtros): array
    {
        $consulta = DB::table('chats_seguimientos as S')
            ->leftJoin('remisiones as RM', function ($union) {
                $union->on('RM.id', '=', 'S.idRegistro')
                    ->where('S.modulo', SeguimientoInstalacionService::MODULOS[SeguimientoInstalacionService::ORIGEN_REMISION]);
            })
            ->leftJoin('radicaciones as RD', 'RD.id', '=', 'RM.id_radicado')
            ->leftJoin('contratos as CT', 'CT.id', '=', DB::raw(self::EXPRESION_ID_CONTRATO))
            ->leftJoin('obras as O', 'O.id', '=', 'CT.idObra')
            ->leftJoin('users as R', 'R.id', '=', 'S.idResponsable')
            ->leftJoin('users as U', 'U.id', '=', 'S.idUsuarioCrea')
            ->whereIn('S.modulo', $this->modulosDe($filtros['origen'] ?? null))
            ->select([
                'S.id',
                'S.modulo',
                'S.descripcion',
                'S.tareas_seguimiento',
                'S.tipoSeguimiento',
                'S.fechaCrea',
                'S.idResponsable',
                'S.idUsuarioCrea',
                'CT.id as id_contrato',
                'CT.consecutivo as codigo_obra',
                'RM.codigo as codigo_remision',
                'O.nombre as nombre_obra',
                'R.identificacion as identificacion_responsable',
                'R.name as nombre_responsable',
                'U.identificacion as identificacion_usuario_crea',
                'U.name as nombre_usuario_crea',
            ])
            // Lo más reciente primero. fechaCrea no lleva hora, así que el id
            // desempata dentro del mismo día.
            ->orderByDesc('S.fechaCrea')
            ->orderByDesc('S.id');

        foreach (self::COLUMNAS_EXACTAS as $filtro => $columna) {
            if (isset($filtros[$filtro])) {
                $consulta->where($columna, $filtros[$filtro]);
            }
        }

        if (! isset($filtros['pagina']) && ! isset($filtros['por_pagina'])) {
            $seguimientos = $consulta->get();

            return [
                'data' => $this->transformar($seguimientos),
                'meta' => ['total' => $seguimientos->count()],
            ];
        }

        $total = (clone $consulta)->count();
        $porPagina = (int) ($filtros['por_pagina'] ?? self::POR_PAGINA_POR_DEFECTO);
        $pagina = (int) ($filtros['pagina'] ?? 1);

        return [
            'data' => $this->transformar($consulta->forPage($pagina, $porPagina)->get()),
            'meta' => [
                'pagina' => $pagina,
                'por_pagina' => $porPagina,
                'total' => $total,
                'ultima_pagina' => $total > 0 ? (int) ceil($total / $porPagina) : 1,
            ],
        ];
    }

    /**
     * Los adjuntos se cuentan en una sola consulta para toda la página.
     *
     * @param  \Illuminate\Support\Collection<int,object>  $seguimientos
     */
    private function transformar($seguimientos): array
    {
        $cantidadesAdjuntos = DB::table('chats_seguimientos_adjuntos')
            ->whereIn('idSeguimiento', $seguimientos->pluck('id'))
            ->groupBy('idSeguimiento')
            ->selectRaw('idSeguimiento, COUNT(*) as cantidad')
            ->pluck('cantidad', 'idSeguimiento');

        return $seguimientos->map(function ($seguimiento) use ($cantidadesAdjuntos) {
            $tipo = (int) $seguimiento->tipoSeguimiento;

            return [
                // El id del seguimiento se publica como su código.
                'codigo' => (int) $seguimiento->id,
                'origen' => array_search($seguimiento->modulo, SeguimientoInstalacionService::MODULOS, true),
                'codigo_obra' => $seguimiento->codigo_obra,
                'id_contrato' => $seguimiento->id_contrato !== null ? (int) $seguimiento->id_contrato : null,
                'codigo_remision' => $seguimiento->codigo_remision,
                'nombre_obra' => $seguimiento->nombre_obra,
                'tipo_seguimiento' => $tipo,
                'nombre_tipo_seguimiento' => self::NOMBRES_TIPO[$tipo] ?? null,
                'descripcion' => $seguimiento->descripcion,
                'identificacion_responsable' => $seguimiento->identificacion_responsable,
                'id_responsable' => $seguimiento->idResponsable !== null ? (int) $seguimiento->idResponsable : null,
                'nombre_responsable' => $seguimiento->nombre_responsable,
                'tareas' => $seguimiento->tareas_seguimiento !== null
                    ? json_decode($seguimiento->tareas_seguimiento, true)
                    : null,
                'fecha_crea' => $seguimiento->fechaCrea,
                'identificacion_usuario_crea' => $seguimiento->identificacion_usuario_crea,
                'id_usuario_crea' => $seguimiento->idUsuarioCrea !== null ? (int) $seguimiento->idUsuarioCrea : null,
                'nombre_usuario_crea' => $seguimiento->nombre_usuario_crea,
                'cantidad_adjuntos' => (int) ($cantidadesAdjuntos[$seguimiento->id] ?? 0),
            ];
        })->all();
    }

    /**
     * Módulos a consultar: los dos de instalación, o solo el del origen pedido.
     *
     * @return string[]
     */
    private function modulosDe(?string $origen): array
    {
        return $origen === null
            ? array_values(SeguimientoInstalacionService::MODULOS)
            : [SeguimientoInstalacionService::MODULOS[$origen]];
    }

    private function transformarAdjunto(object $adjunto): array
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
     * Cuántos adjuntos tienen esos seguimientos de instalación.
     *
     * @param  int[]  $idsSeguimiento
     */
    public function contarAdjuntosDe(array $idsSeguimiento): int
    {
        return $this->consultaAdjuntosDe($idsSeguimiento)->count();
    }

    /**
     * Adjuntos de esos seguimientos con su imagen en base64, uno a uno.
     *
     * Es un generador a propósito: quien responde los va escribiendo a medida
     * que salen y en memoria solo hay una imagen a la vez, por grande que sea
     * el lote. Los ids que no son de seguimientos de instalación no traen nada.
     *
     * @param  int[]  $idsSeguimiento
     * @return \Generator<int,array<string,mixed>>
     */
    public function adjuntosDe(array $idsSeguimiento): \Generator
    {
        $adjuntos = $this->consultaAdjuntosDe($idsSeguimiento)
            ->select(['A.id', 'A.idSeguimiento', 'A.nombre', 'A.url', 'A.extension', 'A.tamanomb'])
            ->orderBy('A.idSeguimiento')
            ->orderBy('A.id')
            ->get();

        foreach ($adjuntos as $adjunto) {
            yield ['codigo_seguimiento' => (int) $adjunto->idSeguimiento]
                + $this->transformarAdjunto($adjunto)
                + $this->imagenDe($adjunto->url);
        }
    }

    /** @param  int[]  $idsSeguimiento */
    private function consultaAdjuntosDe(array $idsSeguimiento)
    {
        return DB::table('chats_seguimientos_adjuntos as A')
            ->join('chats_seguimientos as S', 'S.id', '=', 'A.idSeguimiento')
            ->whereIn('S.modulo', SeguimientoInstalacionService::MODULOS)
            ->whereIn('A.idSeguimiento', $idsSeguimiento);
    }

    /**
     * Lee el archivo y lo devuelve en base64. Si ya no está en disco, tipo y
     * contenido llegan en null en vez de fallar el lote completo.
     *
     * @return array{tipo_mime:?string,contenido:?string}
     */
    private function imagenDe(?string $url): array
    {
        // La url guarda el host de quien la creó; en disco la ruta es lo que
        // va después de /storage/.
        $posicion = strpos((string) $url, '/storage/');
        $ruta = $posicion === false ? null : substr($url, $posicion + strlen('/storage/'));

        if ($ruta === null || ! Storage::exists($ruta)) {
            return ['tipo_mime' => null, 'contenido' => null];
        }

        $binario = Storage::get($ruta);
        $tipoMime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($binario);

        return ['tipo_mime' => $tipoMime, 'contenido' => ImagenBase64::comoDataUri($binario, $tipoMime)];
    }
}
