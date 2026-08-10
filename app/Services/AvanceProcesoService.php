<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Cuántas piezas de una orden lleva trabajadas cada proceso y cuántas le faltan.
 *
 * Ensamble dejó de ser todo o nada: una orden de 28 piezas puede entregar 10 hoy
 * y 18 después. Eso obliga a que silicona y calidad también cuenten piezas, o
 * revisarían dos veces el mismo parcial, o tomarían la suma de dos parciales
 * como si fuera una sola entrega.
 *
 * El modelo es una cadena: lo que un proceso recibe es lo que el anterior ya
 * procesó, y lo que puede trabajar ahora es lo recibido menos lo que él mismo
 * lleva procesado. Ensamble es el primer eslabón y recibe la orden completa.
 *
 *     ensamble  recibe el total de la orden
 *     silicona  recibe lo que ensamble procesó
 *     calidad   recibe lo que silicona procesó (origen = 2) o lo de ensamble
 *
 * Cada proceso anota sus piezas en una fila propia por entrega o revisión, así
 * que lo procesado es la suma de esas filas. Tres reglas viven aquí para que los
 * cuatro módulos cuenten igual:
 *
 * 1. Solo cuenta el ciclo vigente. Si la orden retrocedió, lo trabajado en la
 *    vuelta anterior no es trabajo hecho de esta vuelta y el pendiente vuelve a
 *    ser lo recibido. Es el mismo criterio de corte y troquelado.
 *
 * 2. Las órdenes cerradas antes de los parciales no tienen cantidad anotada. Su
 *    estado_{proceso} = 2 ya dice que el proceso las terminó completas, así que
 *    se cuentan como el total y no como cero, o aparecerían con todo pendiente.
 *
 * 3. Lo procesado nunca supera el total de la orden. Silicona lleva la cantidad
 *    a mano desde antes del cambio y hay unas decenas de filas con más piezas
 *    que las de la orden; sin el tope darían pendientes negativos.
 */
class AvanceProcesoService
{
    /** Estado de proceso en la orden que significa "terminado". */
    private const PROCESO_FINALIZADO = 2;

    /**
     * Dónde anota cada proceso sus piezas y en qué columna de la orden lleva su
     * estado.
     *
     * Calidad anota en el historial y no en ordenes_produccion_calidad porque el
     * encabezado es una sola fila por orden que se reescribe en cada guardado,
     * mientras el historial ya es una fila por revisión.
     */
    private const PROCESOS = [
        'ensamble' => ['tabla' => 'ordenes_produccion_ensamble',           'estado' => 'estado_ensamble'],
        'silicona' => ['tabla' => 'ordenes_produccion_silicona',           'estado' => 'estado_silicona'],
        'calidad'  => ['tabla' => 'ordenes_produccion_calidad_historial',  'estado' => 'estado_calidad'],
    ];

    /**
     * A dónde salen las piezas al terminar el ensamble. Lo decide la primera
     * entrega y queda en ordenes_produccion_radicados.origen, que es el único
     * campo donde se guarda esa elección.
     */
    private const DESTINO = [
        1 => 'Calidad',
        2 => 'Silicona',
    ];

    /** Columnas de la orden que hacen falta para calcular cualquier avance. */
    private const CAMPOS_ORDEN = [
        'id', 'cantidad_estructuras', 'ciclo_produccion', 'origen',
        'estado_ensamble', 'estado_silicona', 'estado_calidad',
    ];

    /**
     * Avance de un proceso sobre una orden.
     *
     * Además de los datos del proceso pedido siempre devuelve el bloque de
     * ensamble, porque las compuertas de silicona y calidad preguntan si
     * ensamble ya entregó algo.
     *
     * @return array{proceso:string, total:int, recibido:int, procesado:int, pendiente:int, por_llegar:int, habilitado:bool, completo:bool, ensamblado:int, pendiente_ensamble:int, ensamble_disponible:bool, destino:?string}
     */
    public static function avance(string $proceso, int $idOrden): array
    {
        $orden = DB::table('ordenes_produccion_radicados')
            ->where('id', $idOrden)
            ->first(self::CAMPOS_ORDEN);

        if (!$orden) {
            return self::vacio($proceso);
        }

        $ciclo = (int) ($orden->ciclo_produccion ?: 1);
        $procesos = self::procesosNecesarios($proceso, $orden->origen);
        $procesado = [];

        foreach ($procesos as $nombre) {
            $procesado[$nombre] = self::sumaCruda($nombre, [$idOrden], $ciclo)[$idOrden] ?? 0;
        }

        return self::calcular($proceso, $orden, $procesado);
    }

    /**
     * Piezas que un proceso lleva procesadas en el ciclo vigente de la orden,
     * con las reglas de compatibilidad y tope aplicadas.
     */
    public static function procesado(string $proceso, int $idOrden): int
    {
        return self::avance($proceso, $idOrden)['procesado'];
    }

    /**
     * Agrega el avance de un proceso a cada orden de un listado.
     *
     * Los datos de la orden se releen aquí en lugar de exigirlos en el select de
     * cada módulo: así silicona y calidad no tienen que tocar sus consultas, que
     * ya son largas y con groupBy delicados. Es el mismo enfoque de
     * FlujoProduccionService::agregarProcesoPendiente.
     */
    public static function agregarAvance($ordenes, string $proceso = 'ensamble')
    {
        $ordenes = collect($ordenes);
        $ids = $ordenes->pluck('id')->filter()->unique()->all();

        if (empty($ids)) {
            return $ordenes;
        }

        $datosOrden = DB::table('ordenes_produccion_radicados')
            ->whereIn('id', $ids)
            ->get(self::CAMPOS_ORDEN)
            ->keyBy('id');

        // Una consulta por proceso involucrado para todo el listado, en lugar de
        // una por orden. Calidad necesita los tres porque su proceso anterior
        // depende del origen de cada orden.
        $sumas = [];
        foreach (self::procesosNecesarios($proceso, null) as $nombre) {
            $sumas[$nombre] = self::sumaCruda($nombre, $ids);
        }

        return $ordenes->map(function ($item) use ($datosOrden, $sumas, $proceso) {
            $id = is_array($item) ? ($item['id'] ?? null) : ($item->id ?? null);
            $orden = $id ? $datosOrden->get($id) : null;

            if (!$orden) {
                return self::asignar($item, self::vacio($proceso), $proceso);
            }

            $procesado = [];
            foreach ($sumas as $nombre => $valores) {
                $procesado[$nombre] = (int) ($valores[$id] ?? 0);
            }

            return self::asignar($item, self::calcular($proceso, $orden, $procesado), $proceso);
        });
    }

    /**
     * Si la orden tiene piezas que este proceso ya puede trabajar. Es la
     * compuerta de silicona y calidad: antes exigían que el proceso anterior
     * estuviera cerrado, ahora basta que haya piezas entregadas y sin procesar.
     */
    public static function tienePiezasDisponibles(string $proceso, int $idOrden): bool
    {
        $avance = self::avance($proceso, $idOrden);

        return $proceso === 'ensamble'
            ? $avance['ensamble_disponible']
            : $avance['pendiente'] > 0;
    }

    /** Nombre del proceso del que este recibe las piezas. */
    public static function procesoAnterior(string $proceso, $origen): ?string
    {
        if ($proceso === 'silicona') {
            return 'ensamble';
        }
        if ($proceso === 'calidad') {
            return (int) $origen === 2 ? 'silicona' : 'ensamble';
        }

        return null;
    }

    /**
     * Procesos cuyas sumas hacen falta para calcular el avance del pedido.
     *
     * Con $origen null (listados, donde cada orden puede tener el suyo) se
     * incluyen todos los anteriores posibles.
     */
    private static function procesosNecesarios(string $proceso, $origen): array
    {
        if ($proceso === 'ensamble') {
            return ['ensamble'];
        }
        if ($proceso === 'silicona') {
            return ['ensamble', 'silicona'];
        }
        if ($origen === null) {
            return ['ensamble', 'silicona', 'calidad'];
        }

        return [self::procesoAnterior('calidad', $origen), 'calidad'];
    }

    /**
     * Suma sin reglas de las piezas anotadas por un proceso, por orden y solo del
     * ciclo vigente de cada una.
     *
     * @return \Illuminate\Support\Collection<int,int> cantidad por id de orden
     */
    private static function sumaCruda(string $proceso, array $ids, ?int $ciclo = null)
    {
        $tabla = self::PROCESOS[$proceso]['tabla'];

        $consulta = DB::table($tabla . ' as p')
            ->whereIn('p.id_orden_produccion', $ids)
            ->where('p.estado', 1)
            ->select('p.id_orden_produccion', DB::raw('COALESCE(SUM(p.cantidad), 0) as total'))
            ->groupBy('p.id_orden_produccion');

        if ($ciclo !== null) {
            $consulta->where('p.ciclo', $ciclo);
        } else {
            $consulta->join('ordenes_produccion_radicados as opr', function ($join) {
                $join->on('opr.id', '=', 'p.id_orden_produccion')
                    ->on('p.ciclo', '=', 'opr.ciclo_produccion');
            });
        }

        return $consulta->pluck('total', 'id_orden_produccion');
    }

    /**
     * Arma el avance a partir de las sumas crudas, aplicando las tres reglas.
     *
     * @param  array<string,int>  $procesado  suma cruda por proceso
     */
    private static function calcular(string $proceso, $orden, array $procesado): array
    {
        $total = (int) ($orden->cantidad_estructuras ?? 0);

        $efectivo = function (string $nombre) use ($orden, $procesado, $total): int {
            $cantidad = (int) ($procesado[$nombre] ?? 0);
            $campoEstado = self::PROCESOS[$nombre]['estado'];

            // Regla 2: cerrado antes de los parciales, sin cantidad anotada
            if ((int) ($orden->$campoEstado ?? 0) === self::PROCESO_FINALIZADO) {
                $cantidad = max($cantidad, $total);
            }

            // Regla 3: nunca más de lo que tiene la orden
            return min($cantidad, $total);
        };

        $ensamblado = $efectivo('ensamble');
        $anterior = self::procesoAnterior($proceso, $orden->origen ?? null);

        $recibido = $anterior === null ? $total : $efectivo($anterior);
        $propio = $proceso === 'ensamble' ? $ensamblado : $efectivo($proceso);

        // Un proceso no puede haber trabajado más de lo que recibió, salvo en las
        // órdenes viejas que saltaron un proceso intermedio: hay órdenes con
        // origen = 2 que cerraron calidad sin pasar por silicona, y su cadena de
        // recibidos quedó en cero. Ahí manda lo que dice el estado del proceso.
        $recibido = max($recibido, $propio);

        return [
            'proceso'    => $proceso,
            'total'      => $total,
            'recibido'   => $recibido,
            'procesado'  => $propio,
            'pendiente'  => max($recibido - $propio, 0),
            'por_llegar' => max($total - $recibido, 0),
            'habilitado' => $recibido > 0,
            'completo'   => $total > 0 && $propio >= $total,

            // Bloque de ensamble: lo consultan las compuertas de silicona y
            // calidad, que preguntan si ya hay piezas entregadas
            'ensamblado'          => $ensamblado,
            'pendiente_ensamble'  => max($total - $ensamblado, 0),
            'ensamble_disponible' => $ensamblado > 0,
            'destino'             => self::DESTINO[(int) ($orden->origen ?? 0)] ?? null,
        ];
    }

    private static function vacio(string $proceso): array
    {
        return [
            'proceso'             => $proceso,
            'total'               => 0,
            'recibido'            => 0,
            'procesado'           => 0,
            'pendiente'           => 0,
            'por_llegar'          => 0,
            'habilitado'          => false,
            'completo'            => false,
            'ensamblado'          => 0,
            'pendiente_ensamble'  => 0,
            'ensamble_disponible' => false,
            'destino'             => null,
        ];
    }

    /**
     * Nombres con los que el front lee el avance.
     *
     * El bloque de ensamble conserva los nombres que ya usan las vistas; el del
     * proceso pedido usa nombres genéricos porque cada módulo solo muestra el
     * suyo y así el marcado es igual en silicona y en calidad.
     */
    private static function asignar($item, array $avance, string $proceso)
    {
        $campos = [
            'total_piezas_ensamble'       => $avance['total'],
            'total_ensamblado'            => $avance['ensamblado'],
            'cantidad_pendiente_ensamble' => $avance['pendiente_ensamble'],
            'ensamble_disponible'         => $avance['ensamble_disponible'],
            'destino_ensamble'            => $avance['destino'],
        ];

        if ($proceso !== 'ensamble') {
            $campos += [
                'piezas_recibidas'  => $avance['recibido'],
                'piezas_procesadas' => $avance['procesado'],
                'piezas_pendientes' => $avance['pendiente'],
                'piezas_por_llegar' => $avance['por_llegar'],
                'proceso_habilitado' => $avance['habilitado'],
                'proceso_completo'  => $avance['completo'],
            ];
        }

        foreach ($campos as $campo => $valor) {
            if (is_array($item)) {
                $item[$campo] = $valor;
            } else {
                $item->$campo = $valor;
            }
        }

        return $item;
    }
}
