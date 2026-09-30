<?php

namespace App\Services\Remisiones;

use Carbon\Carbon;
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
        4 => 'En Tránsito',
        5 => 'Recibido Obra',
    ];

    /**
     * Estados de una remisión a lo largo de su vida.
     */
    public const ESTADOS = [0, 1, 2, 3, 4, 5];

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
        'direccion_obra' => 'O.direccion',
        'ciudad_obra' => self::EXPRESION_CIUDAD_OBRA,
        'consecutivo_radicado' => 'RD.consecutivo',
        'transportadora' => 'T.descripcion',
        'conductor' => 'C.name',
        'identificacion_conductor' => 'C.identificacion',
        'placa_vehiculo' => 'V.descripcion',
    ];

    /**
     * Ordenar por nombre_estado ordena alfabéticamente por el rótulo, no por el
     * número: pedir «ordena por nombre» y recibir el orden del flujo de trabajo
     * sería desconcertante.
     */
    private const ORDEN_POR_NOMBRE_ESTADO =
        "CASE R.estado WHEN 0 THEN 'Borrador' WHEN 1 THEN 'En Proceso' WHEN 2 THEN 'Despachado' ".
        "WHEN 3 THEN 'Anulado' WHEN 4 THEN 'En Tránsito' WHEN 5 THEN 'Recibido Obra' END";

    /**
     * Ciudad de la obra, con el mismo criterio que la API de contratos: el
     * municipio de la obra y, si no lo tiene, la copia que guarda el contrato.
     */
    private const EXPRESION_CIUDAD_OBRA = 'COALESCE(MO.municipio, MC.municipio)';

    public const ORDENES = ['asc', 'desc'];

    private const ORDENAR_POR_POR_DEFECTO = 'fecha';

    private const ORDEN_POR_DEFECTO = 'desc';

    /**
     * Filtro de texto → expresión SQL sobre la que se busca.
     */
    private const EXPRESIONES_PARCIALES = [
        'nombre_obra' => 'O.nombre',
        'direccion_obra' => 'O.direccion',
        'ciudad_obra' => self::EXPRESION_CIUDAD_OBRA,
        'transportadora' => 'T.descripcion',
        'conductor' => 'C.name',
    ];

    /**
     * Filtro de código → columna con la que se compara por igualdad.
     *
     * Todos son identificadores, no textos donde buscar: si coincidieran por
     * fragmento, pedir la obra «1234» traería también la «123456» y no habría
     * forma de pedir solo una. Al comparar por columna directa el motor puede
     * además usar su índice.
     */
    private const COLUMNAS_EXACTAS = [
        'consecutivo' => 'R.codigo',
        'consecutivo_obra' => 'CT.consecutivo',
        'consecutivo_radicado' => 'RD.consecutivo',
        'identificacion_conductor' => 'C.identificacion',
        'placa_vehiculo' => 'V.descripcion',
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

    /**
     * Encabezado y detalles de una remisión, buscada por su consecutivo.
     *
     * El encabezado incluye las firmas del transportador y de quien recibe en
     * obra, tal como las guardó FirmaRemisionService, con la fecha de cada una.
     *
     * Devuelve null si no existe, para que el controlador responda 404 sin tener
     * que interpretar un arreglo vacío.
     *
     * @return array{encabezado:array,detalles:array}|null
     */
    public function detalle(string $consecutivo): ?array
    {
        $remision = DB::table('remisiones AS R')
            // La obra se alcanza por el radicado, igual que en el listado.
            ->leftJoin('radicaciones AS RD', 'RD.id', '=', 'R.id_radicado')
            ->leftJoin('contratos AS CT', 'CT.id', '=', 'RD.idContrato')
            ->leftJoin('obras AS O', 'O.id', '=', 'CT.idObra')
            ->leftJoin('municipios AS MO', 'MO.id_municipio', '=', 'O.idMunicipio')
            ->leftJoin('municipios AS MC', 'MC.id_municipio', '=', 'CT.idMunicipio')
            ->leftJoin('transportadoras AS T', 'T.id', '=', 'R.id_transportadora')
            // El conductor es un usuario con rol conductor desde la migracion
            // 2026_09_03_110000: users guarda el nombre completo en `name`.
            ->leftJoin('users AS C', 'C.id', '=', 'R.id_conductor')
            ->leftJoin('vehiculos AS V', 'V.id', '=', 'R.id_vehiculo')
            ->where('R.codigo', $consecutivo)
            ->select([
                'R.id',
                'R.codigo AS consecutivo',
                'O.direccion AS direccion_obra',
                DB::raw(self::EXPRESION_CIUDAD_OBRA.' AS ciudad_obra'),
                'T.descripcion AS transportadora',
                'C.name AS conductor_nombre',
                // En vehiculos la placa se guarda en `descripcion`: VehiculosController
                // valida los duplicados contra esa columna con el mensaje «ya existe
                // un vehículo con la misma placa».
                'V.descripcion AS placa_vehiculo',
                'R.sello_seguridad',
                'R.valor',
                'R.observaciones AS observacion',
                'R.firma_transportador',
                'R.fecha_firma_transportador',
                'R.observacion_transportador',
                'R.firma_recibe_obra',
                'R.fecha_firma_recibe_obra',
                'R.observacion_recibe_obra',
            ])
            ->orderByDesc('R.id')
            ->first();

        if ($remision === null) {
            return null;
        }

        $conductor = trim((string) ($remision->conductor_nombre ?? ''));

        return [
            'encabezado' => [
                // Se repite el consecutivo de la ruta para que la respuesta se
                // pueda guardar o pasar suelta sin arrastrar de dónde salió.
                'consecutivo' => $remision->consecutivo,
                'direccion_obra' => $remision->direccion_obra,
                'ciudad_obra' => $remision->ciudad_obra,
                'transportadora' => $remision->transportadora,
                // Sin conductor la unión queda vacía; se publica null, que es lo
                // que significa.
                'conductor' => $conductor === '' ? null : $conductor,
                'placa_vehiculo' => $remision->placa_vehiculo,
                'sello_seguridad' => $remision->sello_seguridad,
                // decimal(10,2): el driver lo entrega como texto («1500000.00»).
                // Se publica como número para que se pueda sumar y comparar sin
                // convertirlo primero, y sin valor se publica 0: ninguna cifra
                // de la respuesta llega en null.
                'valor' => (float) ($remision->valor ?? 0),
                'observacion' => $remision->observacion,
                // Las firmas se publican tal como se guardaron, en base64 y con
                // el prefijo data:image si venia: quien las pinta las recibe
                // listas para un <img> sin tener que recomponerlas.
                'firma_transportador' => $this->firmaONulo($remision->firma_transportador),
                'fecha_firma_transportador' => $this->comoIso8601($remision->fecha_firma_transportador),
                // Lo que anotó quien firma, si anotó algo. Va junto a su firma y
                // no se confunde con `observacion`, que es la de la remisión.
                'observacion_transportador' => $this->textoONulo($remision->observacion_transportador),
                'firma_recibe_obra' => $this->firmaONulo($remision->firma_recibe_obra),
                'fecha_firma_recibe_obra' => $this->comoIso8601($remision->fecha_firma_recibe_obra),
                'observacion_recibe_obra' => $this->textoONulo($remision->observacion_recibe_obra),
            ],
            'detalles' => $this->detallesDeLaRemision((int) $remision->id),
        ];
    }

    /**
     * Líneas de la remisión.
     *
     * Cada línea apunta a un detalle de orden de producción —una etiqueta—, y de
     * ahí salen la pieza, su tipo de etiqueta y la cantidad. La orden de
     * producción se alcanza a través de ese mismo detalle.
     *
     * El conteo de lo recibido vive en la línea y no en el detalle, porque es de
     * *esta* remisión; por eso sale de RL y no de OPD.
     *
     * @return array<int,array<string,mixed>>
     */
    private function detallesDeLaRemision(int $idRemision): array
    {
        $lineas = DB::table('remisiones_lines AS RL')
            ->leftJoin('ordenes_produccion_detalles AS OPD', 'OPD.id', '=', 'RL.id_orden_produccion_detalle')
            ->leftJoin('ordenes_produccion_radicados AS OPR', 'OPR.id', '=', 'OPD.id_orden_produccion')
            ->leftJoin('tipos_etiquetas AS TE', 'TE.id', '=', 'OPD.id_tipo_etiqueta')
            // Lo de instalación es de la pieza, no de la etiqueta.
            ->leftJoin('ordenes_produccion_piezas AS OPP', function ($join) {
                $join->on('OPP.id_orden_produccion', '=', 'OPD.id_orden_produccion')
                    ->on('OPP.pieza', '=', 'OPD.pieza');
            })
            ->leftJoin('users AS UR', 'UR.id', '=', 'RL.id_usuario_recibe')
            ->where('RL.id_remision', $idRemision)
            ->select([
                'OPD.pieza',
                'OPD.codigo_producto',
                'OPR.orden_produccion',
                'TE.descripcion AS tipo_etiqueta',
                'OPD.cantidad',
                'OPP.porcentaje_instalacion',
                'OPP.estado_instalacion',
                'OPP.estado_recibe_obra',
                'OPD.consecutivo_etiqueta',
                'OPD.id_orden_produccion',
                'OPD.id_tipo_etiqueta',
                'RL.cantidad_recibida',
                'RL.fecha_recepcion',
                'UR.name AS recibido_por',
            ])
            ->orderByRaw('OPD.pieza IS NULL, OPD.pieza')
            ->orderBy('RL.id')
            ->get();

        $totales = $this->totalesDeEtiquetas($lineas);

        return $lineas
            ->map(fn ($linea) => [
                // pieza y cantidad son enteros en la base. Sin el cast, el tipo
                // publicado depende del driver —MySQL devuelve int y SQLite el
                // texto que se insertó— y quien consume no puede fiarse de
                // ninguno de los dos.
                'pieza' => $linea->pieza === null ? null : (int) $linea->pieza,
                'codigo_producto' => $linea->codigo_producto,
                'orden_produccion' => $linea->orden_produccion,
                'tipo_etiqueta' => $linea->tipo_etiqueta,
                // Una cantidad que falta en la base es cero, no un vacío: quien
                // consume suma y compara sin contemplar el caso nulo.
                'cantidad' => (int) ($linea->cantidad ?? 0),
                // Sin reportar equivale a no haber instalado nada: 0, no null.
                'porcentaje_instalacion' => (float) ($linea->porcentaje_instalacion ?? 0),
                // Estados de la pieza: sin reportar, pendiente y no recibida.
                'estado_instalacion' => (int) ($linea->estado_instalacion ?? 0),
                'estado_recibe_obra' => (int) ($linea->estado_recibe_obra ?? 0),
                'consecutivo_etiqueta' => $linea->consecutivo_etiqueta === null
                    ? null
                    : (int) $linea->consecutivo_etiqueta,
                'consecutivo_etiqueta_total' => $totales[$this->claveDeEtiqueta($linea)] ?? null,
                // Sin contar se publica 0, igual que el porcentaje: ninguna
                // cantidad llega en null. Para distinguir «nadie la ha revisado»
                // de «se revisó y no llegó nada» están fecha_recepcion y
                // recibido_por, que siguen siendo nulos mientras no se cuente.
                'cantidad_recibida' => (int) ($linea->cantidad_recibida ?? 0),
                // Ya restado, para que el faltante no dependa de que cada
                // consumidor haga la cuenta. En positivo, como se dice en obra:
                // «faltaron 2». Recibir de más se rechaza al contar, así que no
                // llega a ser negativo.
                'faltante' => (int) ($linea->cantidad ?? 0) - (int) ($linea->cantidad_recibida ?? 0),
                'fecha_recepcion' => $this->comoIso8601($linea->fecha_recepcion),
                'recibido_por' => $linea->recibido_por,
            ])
            ->all();
    }

    /**
     * Una firma guardada como cadena vacia no es una firma: se publica null,
     * que es lo que significa, igual que hace FirmaRemisionService al decidir
     * si ya esta firmada.
     */
    private function firmaONulo(?string $firma): ?string
    {
        return $firma === null || trim($firma) === '' ? null : $firma;
    }

    /**
     * Mismo criterio para las observaciones: en blanco es no haber anotado
     * nada, y así se publica.
     */
    private function textoONulo(?string $texto): ?string
    {
        return $texto === null || trim($texto) === '' ? null : trim($texto);
    }

    /**
     * Las fechas se publican en ISO 8601, igual que las de las firmas.
     */
    private function comoIso8601(?string $fecha): ?string
    {
        return $fecha === null ? null : Carbon::parse($fecha)->toIso8601String();
    }

    /**
     * Cuántas etiquetas componen el juego al que pertenece cada línea, para que
     * una etiqueta pueda leerse como «la 6 de 13».
     *
     * El total es el consecutivo **más alto** del juego —misma orden, pieza y
     * tipo de etiqueta—, no cuántas filas hay: es lo que hace la aplicación
     * (remisionesController@ListarEtiquetasOrdenProduccion) y es lo correcto,
     * porque si se anula una etiqueta intermedia el juego sigue numerado hasta
     * 13 aunque queden menos filas.
     *
     * Se resuelve en una sola consulta agrupada en vez de una subconsulta
     * correlacionada por fila.
     *
     * @param  \Illuminate\Support\Collection<int,object>  $lineas
     * @return array<string,int>
     */
    private function totalesDeEtiquetas($lineas): array
    {
        $idsOrden = $lineas->pluck('id_orden_produccion')->filter()->unique()->all();

        if ($idsOrden === []) {
            return [];
        }

        $filas = DB::table('ordenes_produccion_detalles')
            ->whereIn('id_orden_produccion', $idsOrden)
            ->groupBy('id_orden_produccion', 'pieza', 'id_tipo_etiqueta')
            ->select([
                'id_orden_produccion',
                'pieza',
                'id_tipo_etiqueta',
                DB::raw('MAX(consecutivo_etiqueta) AS total'),
            ])
            ->get();

        $totales = [];

        foreach ($filas as $fila) {
            if ($fila->total !== null) {
                $totales[$this->claveDeEtiqueta($fila)] = (int) $fila->total;
            }
        }

        return $totales;
    }

    /**
     * Identifica el juego de etiquetas al que pertenece una fila. La pieza puede
     * ser nula, así que se usa un centinela en vez de dejar que dos nulos se
     * confundan con una cadena vacía.
     */
    private function claveDeEtiqueta(object $fila): string
    {
        return implode('|', [
            $fila->id_orden_produccion ?? '∅',
            $fila->pieza ?? '∅',
            $fila->id_tipo_etiqueta ?? '∅',
        ]);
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
            ->leftJoin('municipios AS MO', 'MO.id_municipio', '=', 'O.idMunicipio')
            ->leftJoin('municipios AS MC', 'MC.id_municipio', '=', 'CT.idMunicipio')
            ->leftJoin('transportadoras AS T', 'T.id', '=', 'R.id_transportadora')
            // El conductor es un usuario con rol conductor desde la migracion
            // 2026_09_03_110000: users guarda el nombre completo en `name`.
            ->leftJoin('users AS C', 'C.id', '=', 'R.id_conductor')
            ->leftJoin('vehiculos AS V', 'V.id', '=', 'R.id_vehiculo')
            ->select([
                'R.codigo AS consecutivo',
                DB::raw(self::EXPRESION_FECHA.' AS fecha'),
                'R.estado',
                'CT.consecutivo AS consecutivo_obra',
                'O.nombre AS nombre_obra',
                'O.direccion AS direccion_obra',
                DB::raw(self::EXPRESION_CIUDAD_OBRA.' AS ciudad_obra'),
                'RD.consecutivo AS consecutivo_radicado',
                'T.descripcion AS transportadora',
                'C.name AS conductor',
                'C.identificacion AS identificacion_conductor',
                // En vehiculos la placa se guarda en `descripcion`: es lo que
                // VehiculosController valida como duplicado con el mensaje «ya
                // existe un vehiculo con la misma placa».
                'V.descripcion AS placa_vehiculo',
            ]);
    }

    /**
     * Cada campo publicado se puede filtrar por su propio nombre. El nombre de
     * la obra, la transportadora y el nombre del conductor buscan por
     * coincidencia parcial; los consecutivos, la identificación del conductor,
     * la placa y el estado, por valor exacto; la fecha, por día exacto o por
     * rango.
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
            'direccion_obra' => $remision->direccion_obra,
            'ciudad_obra' => $remision->ciudad_obra,
            'consecutivo_radicado' => $remision->consecutivo_radicado,
            // Los datos del despacho pueden faltar mientras la remisión está en
            // borrador: sin la unión el campo llega vacío, y en blanco significa
            // lo mismo que ausente, así que se publica null.
            'transportadora' => $this->textoONulo($remision->transportadora),
            'conductor' => $this->textoONulo($remision->conductor),
            'identificacion_conductor' => $this->textoONulo($remision->identificacion_conductor),
            'placa_vehiculo' => $this->textoONulo($remision->placa_vehiculo),
        ];
    }
}
