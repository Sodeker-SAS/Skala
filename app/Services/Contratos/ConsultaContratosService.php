<?php

namespace App\Services\Contratos;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Consulta de contratos para la API v1.
 *
 * El alcance por usuario lo decide quien llama (ver App\Support\AlcanceContratos):
 * si pasa un usuario, solo salen los contratos que ese usuario creó o en los que
 * participa; sin usuario, todos. Los filtros se aplican siempre dentro de ese
 * alcance.
 */
class ConsultaContratosService
{
    /**
     * Estados que puede tener un contrato a lo largo de su vida.
     */
    public const ESTADOS = ['CREADO', 'RADICADO', 'FINALIZADO', 'ANULADO'];

    /**
     * Campo publicado → expresión por la que se ordena. Es una lista blanca: la
     * expresión nunca sale de lo que llegue por la query string, así que el
     * ORDER BY no es interpolable desde fuera.
     *
     * fecha_creacion ordena por el timestamp completo, no por el día recortado,
     * para que dos contratos del mismo día no queden en orden arbitrario.
     */
    public const COLUMNAS_ORDENABLES = [
        'consecutivo' => 'C.consecutivo',
        'nombre_obra' => 'O.nombre',
        'direccion' => 'O.direccion',
        'ciudad' => 'COALESCE(MO.municipio, MC.municipio)',
        'fecha_creacion' => 'COALESCE(C.fechaCrea, C.created_at)',
        'estado' => 'C.estado',
        'total_remisiones' => 'COALESCE(RM.total_remisiones, 0)',
    ];

    public const ORDENES = ['asc', 'desc'];

    private const ORDENAR_POR_POR_DEFECTO = 'fecha_creacion';

    private const ORDEN_POR_DEFECTO = 'desc';

    /**
     * Extremo del rango → operador con el que se compara contra la fecha de
     * creación. El día exacto va aparte porque admite varios valores.
     */
    private const COMPARADORES_RANGO_FECHA = [
        'fecha_creacion_desde' => '>=',
        'fecha_creacion_hasta' => '<=',
    ];

    /**
     * Filtro de texto → expresión SQL sobre la que se busca. La ciudad usa la
     * misma expresión que se publica, para que filtrar por lo que se ve no
     * dependa de cuál de los dos municipios acabó resolviéndose.
     */
    private const EXPRESIONES_PARCIALES = [
        'nombre_obra' => 'O.nombre',
        'direccion' => 'O.direccion',
        'ciudad' => 'COALESCE(MO.municipio, MC.municipio)',
    ];

    /**
     * Filtro de código → columna con la que se compara por igualdad.
     *
     * Un consecutivo es un identificador, no un texto donde buscar: si
     * coincidiera por fragmento, pedir el contrato «1234» traería también el
     * «123456» y no habría forma de pedir solo uno. Al comparar por columna
     * directa el motor puede además usar su índice.
     */
    private const COLUMNAS_EXACTAS = [
        'consecutivo' => 'C.consecutivo',
    ];

    /**
     * Fecha de creación publicada y filtrable. Se recorta a día porque fechaCrea
     * es un timestamp: comparar sin DATE() dejaría fuera todo lo creado después
     * de la medianoche del día buscado.
     */
    private const EXPRESION_FECHA_CREACION = 'DATE(COALESCE(C.fechaCrea, C.created_at))';

    public const POR_PAGINA_POR_DEFECTO = 25;

    public const POR_PAGINA_MAXIMO = 100;

    /**
     * Valor de contratos_participantes.estado cuando al miembro se le quitó el
     * contrato (EliminarMiembroContrato). Se filtra por el negado en vez de por
     * "estado = 1" porque la columna no está en $fillable del modelo: los
     * registros creados por updateOrCreate se quedan con el valor por defecto de
     * la tabla, y un filtro por igualdad los dejaría fuera.
     */
    private const PARTICIPANTE_ELIMINADO = 2;

    /**
     * La paginación es opcional: solo se aplica si el consumidor envía `pagina`
     * o `por_pagina`. Sin ellos se devuelve el listado completo y `meta` trae
     * únicamente el total.
     *
     * Los filtros de valor —textos, día exacto, estado e identificación del
     * participante— llegan siempre como arreglo, aunque traigan un solo valor:
     * el controlador los normaliza.
     *
     * @param  array<string,mixed>  $filtros
     * @param  int|null  $idUsuario  Acota a los contratos propios de ese usuario;
     *                               null no acota.
     * @return array{data:array,meta:array}
     */
    public function consultar(array $filtros, ?int $idUsuario = null): array
    {
        $consulta = $this->consultaBase();

        if ($idUsuario !== null) {
            $this->acotarAlUsuario($consulta, $idUsuario);
        }

        $this->aplicarFiltros($consulta, $filtros);

        $this->aplicarOrden($consulta, $filtros);

        if (! $this->pidePaginacion($filtros)) {
            $contratos = $consulta->get();

            return [
                'data' => $contratos->map(fn ($contrato) => $this->transformar($contrato))->all(),
                'meta' => ['total' => $contratos->count()],
            ];
        }

        // Con paginación hace falta el total real, que no se puede deducir de la
        // página devuelta: es una consulta aparte.
        $total = (clone $consulta)->count();

        $porPagina = (int) ($filtros['por_pagina'] ?? self::POR_PAGINA_POR_DEFECTO);
        $pagina = (int) ($filtros['pagina'] ?? 1);

        $contratos = $consulta->forPage($pagina, $porPagina)->get();

        return [
            'data' => $contratos->map(fn ($contrato) => $this->transformar($contrato))->all(),
            'meta' => [
                'pagina' => $pagina,
                'por_pagina' => $porPagina,
                'total' => $total,
                'ultima_pagina' => $total > 0 ? (int) ceil($total / $porPagina) : 1,
            ],
        ];
    }

    /**
     * Contratos propios: los que el usuario creó o en los que es participante
     * activo. Es la misma regla del listado web para los roles que no ven todo,
     * salvo que aquí no se compara contratos.idCliente con el id del usuario:
     * idCliente apunta a terceros, no a users, y esa comparación mezclaría
     * contratos de un cliente que solo comparte el número de id.
     */
    private function acotarAlUsuario(Builder $consulta, int $idUsuario): void
    {
        $consulta->where(fn (Builder $propios) => $propios
            ->where('C.idUsuarioCrea', $idUsuario)
            ->orWhereIn('C.id', fn (Builder $participa) => $participa
                ->select('CP.idContrato')
                ->from('contratos_participantes AS CP')
                ->where('CP.idUsuario', $idUsuario)
                ->where(fn (Builder $activo) => $activo
                    ->where('CP.estado', '<>', self::PARTICIPANTE_ELIMINADO)
                    ->orWhereNull('CP.estado'))));
    }

    /**
     * Ordena por el campo pedido, o por fecha de creación descendente si no se
     * pide ninguno. El id descendente va siempre de desempate: sin él, dos filas
     * con el mismo valor podrían cambiar de orden entre una página y la
     * siguiente, y la paginación repetiría o se saltaría registros.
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
            ->orderByDesc('C.id');
    }

    /**
     * Basta con uno de los dos parámetros para activar la paginación: el que
     * falte toma su valor por defecto.
     */
    private function pidePaginacion(array $filtros): bool
    {
        return isset($filtros['pagina']) || isset($filtros['por_pagina']);
    }

    private function consultaBase(): Builder
    {
        return DB::table('contratos AS C')
            ->leftJoin('obras AS O', 'O.id', '=', 'C.idObra')
            // Dos joins al mismo catálogo, no uno sobre una expresión: son por
            // clave primaria, así que el motor los resuelve por índice.
            // Se prefiere el municipio de la obra porque es de donde sale la
            // dirección que se publica; contratos.idMunicipio es una copia que
            // se toma al crear el contrato y queda vieja si luego editan la obra.
            ->leftJoin('municipios AS MO', 'MO.id_municipio', '=', 'O.idMunicipio')
            ->leftJoin('municipios AS MC', 'MC.id_municipio', '=', 'C.idMunicipio')
            // Remisiones de la obra en cualquier estado, las mismas que trae el
            // listado de remisiones filtrado por su consecutivo_obra. Se cuentan
            // una vez, agrupadas, y se unen como tabla derivada: como
            // subconsulta correlacionada se repetiría el conteo por contrato.
            ->leftJoinSub(
                DB::table('remisiones AS R')
                    ->join('radicaciones AS RD', 'RD.id', '=', 'R.id_radicado')
                    ->whereNotNull('RD.idContrato')
                    ->groupBy('RD.idContrato')
                    ->select(['RD.idContrato AS id_contrato', DB::raw('COUNT(*) AS total_remisiones')]),
                'RM',
                'RM.id_contrato',
                '=',
                'C.id'
            )
            ->select([
                'C.id',
                'C.consecutivo',
                'O.nombre AS nombre_obra',
                'O.direccion AS direccion_obra',
                DB::raw('COALESCE(MO.municipio, MC.municipio) AS nombre_municipio'),
                DB::raw(self::EXPRESION_FECHA_CREACION.' AS fecha_creacion'),
                'C.estado',
                DB::raw('COALESCE(RM.total_remisiones, 0) AS total_remisiones'),
            ])
            // Un contrato sin cliente es un borrador que la web depura a diario:
            // no es información publicable.
            ->whereNotNull('C.idCliente');
    }

    /**
     * Cada campo publicado se puede filtrar por su propio nombre. Los textos
     * descriptivos —obra, dirección, ciudad— buscan por coincidencia parcial; el
     * consecutivo, el estado y la identificación del participante, por valor
     * exacto; la fecha de creación, por día exacto o por rango.
     *
     * Varios valores del mismo filtro se combinan con OR; filtros distintos, con
     * AND. Así `estado[]=CREADO&estado[]=RADICADO&ciudad=MANIZALES` significa
     * «creados o radicados, y además de Manizales».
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

        if (! empty($filtros['fecha_creacion'])) {
            $dias = (array) $filtros['fecha_creacion'];
            $marcadores = implode(', ', array_fill(0, count($dias), '?'));

            $consulta->whereRaw(self::EXPRESION_FECHA_CREACION." IN ({$marcadores})", $dias);
        }

        // Los extremos del rango son inclusivos y cada uno funciona por separado:
        // solo `desde` deja el rango abierto por arriba, y solo `hasta`, por abajo.
        foreach (self::COMPARADORES_RANGO_FECHA as $filtro => $comparador) {
            if (! empty($filtros[$filtro])) {
                $consulta->whereRaw(
                    self::EXPRESION_FECHA_CREACION." {$comparador} ?",
                    [$filtros[$filtro]]
                );
            }
        }

        if (! empty($filtros['estado'])) {
            $consulta->whereIn('C.estado', (array) $filtros['estado']);
        }

        if (! empty($filtros['identificacion_participante'])) {
            $consulta->whereIn('C.id', function (Builder $participa) use ($filtros) {
                $participa
                    ->select('CP.idContrato')
                    ->from('contratos_participantes AS CP')
                    ->join('users AS U', 'U.id', '=', 'CP.idUsuario')
                    ->whereIn('U.identificacion', (array) $filtros['identificacion_participante'])
                    ->where(fn (Builder $activo) => $activo
                        ->where('CP.estado', '<>', self::PARTICIPANTE_ELIMINADO)
                        ->orWhereNull('CP.estado'));
            });
        }
    }

    /**
     * Coincidencia parcial sin distinguir mayúsculas. Varios valores del mismo
     * filtro se unen con OR dentro de su propio grupo, para que el AND con los
     * demás filtros siga aplicando al conjunto y no solo al último valor.
     *
     * Se comparan ambos lados en minúscula en vez de confiar en la colación:
     * `contratos` y `obras` son latin1 y el resto de la base utf8mb4, así que el
     * mismo LIKE se comportaría distinto según la columna.
     *
     * Los comodines que vengan en el valor se escapan con `!` —un carácter, no
     * la contrabarra— porque MySQL y SQLite no tratan igual `ESCAPE '\\'`.
     * Sin esto, buscar la dirección literal «50%» traería cualquier cosa.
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

    private function transformar(object $contrato): array
    {
        return [
            'consecutivo' => $contrato->consecutivo,
            'nombre_obra' => $contrato->nombre_obra,
            'direccion' => $contrato->direccion_obra,
            'ciudad' => $contrato->nombre_municipio,
            'fecha_creacion' => $contrato->fecha_creacion,
            'estado' => $contrato->estado,
            // Entero siempre: MySQL devuelve el COUNT como número y SQLite
            // según cómo lo arme el driver.
            'total_remisiones' => (int) $contrato->total_remisiones,
        ];
    }
}
