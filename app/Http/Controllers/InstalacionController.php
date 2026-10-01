<?php

namespace App\Http\Controllers;

use App\Models\ordenes_produccion_radicados_novedades;
use App\Services\Piezas\ConsultaPiezasService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstalacionController extends Controller
{
    public function index()
    {
        return view('instalacion.index');
    }

    public function listarRemisionesPorItemContrato()
    {
        $datos=json_decode($_POST['data']);
        $itemContratoId = $datos->itemContratoId;

         $resultado = DB::table('remisiones as rem')
            ->select(
                'rem.id',
                'rem.codigo',
                'rem.fecha',
                'rem.estado',
                DB::raw('SUM(opr.cantidad_estructuras) as cantidad')
            )
            ->join('radicaciones', 'rem.id_radicado', '=', 'radicaciones.id')
            ->join('radicaciones_items', 'radicaciones_items.idRadicacion', '=', 'radicaciones.id')
            ->leftJoin('ordenes_produccion_radicados as opr', 'opr.id_item_radicado', '=', 'radicaciones_items.id')
            ->where('radicaciones_items.idItemContrato', $itemContratoId)
            ->groupBy('rem.id', 'rem.codigo', 'rem.fecha', 'rem.estado')
            ->get();

        return response()->json($resultado);
    }

    public function obtenerInformacionGeneralRemision()
    {
        $datos = json_decode($_POST['data']);
        $remisionId = $datos->remisionId;

        $resultado = DB::table('remisiones as rem')
            ->select(
                'obras.nombre as obra',
                'contratos.consecutivo as codigo_obra',
                'rem.codigo as codigo_remision',
                'municipios.municipio as ciudad',
                'obras.direccion as direccion',
                'rem.fecha as fecha',
                'transportadoras.descripcion as transportadora',
                'conductores.nombre as conductor_nombre',
                'conductores.apellido as conductor_apellido',
                'vehiculos.descripcion as placa_vehiculo',
                'rem.sello_seguridad as sello_seguridad',
                'rem.observaciones as observaciones'
            )
            ->join('radicaciones', 'rem.id_radicado', '=', 'radicaciones.id')
            ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
            ->join('obras', 'contratos.idObra', '=', 'obras.id')
            ->join('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
            ->join('transportadoras', 'rem.id_transportadora', '=', 'transportadoras.id')
            ->join('conductores', 'rem.id_conductor', '=', 'conductores.id')
            ->join('vehiculos', 'rem.id_vehiculo', '=', 'vehiculos.id')
            ->where('rem.id', $remisionId)
            ->first();

        return response()->json($resultado);
    }

    public function listarOrdenesProduccionItemContrato()
    {
        $datos = json_decode($_POST['data']);
        $idContratosLine = $datos->idContratosLine;

        $resultado = DB::table('contratos_lines as cl')
            ->select(
                'opr.orden_produccion as op',
                'opr.alto as H',
                'opr.largo as L',
                'ps.descripcion as sistema',
                'opr.cantidad_estructuras as cantidad',
                'opi.porcentage as porcentaje'
            )
            ->join('radicaciones_items as ri', 'ri.idItemContrato', '=', 'cl.id')
            ->leftJoin('ordenes_produccion_radicados as opr', 'opr.id_item_radicado', '=', 'ri.id')
            ->leftJoin('produccion_sistemas as ps', 'ps.id', '=', 'opr.id_sistema_produccion')
            ->leftJoin('ordenes_produccion_instalacion as opi', 'opi.id_orden_produccion', '=', 'opr.id')
            ->where('cl.id', $idContratosLine)
            ->whereNotNull('opr.id')
            ->get();

        return response()->json($resultado);
    }

    public function listarDetalleArticulosRemision()
    {
        $datos = json_decode($_POST['data']);
        $remisionId = $datos->remisionId;

        $filas = DB::table('remisiones_lines as rl')
            ->select(
                'rl.id as id_remision_line',
                'rl.estado as estado',
                'opd.cantidad as cantidad_por_tipo',
                'te.descripcion as tipo_etiqueta',
                'opr.id as id_orden_produccion',
                'opr.orden_produccion as op',
                'opr.descripcion as descripcion',
                'opr.cantidad_estructuras as cantidad_estructuras',
                'rel.cantidad as cantidad_recibida',
                DB::raw('SUM(opd.cantidad) OVER (PARTITION BY opd.id_orden_produccion) as cantidad_articulos')
            )
            ->join('ordenes_produccion_detalles as opd', 'rl.id_orden_produccion_detalle', '=', 'opd.id')
            ->join('tipos_etiquetas as te', 'opd.id_tipo_etiqueta', '=', 'te.id')
            ->join('ordenes_produccion_radicados as opr', 'opd.id_orden_produccion', '=', 'opr.id')
            ->leftJoin('remisiones_entregas_lines as rel', 'rel.id_remision_line', '=', 'rl.id')
            ->where('rl.id_remision', $remisionId)
            ->get();

        $resultado = $filas->groupBy('id_orden_produccion')->map(function ($items) {
            $primero = $items->first();

            $articulos = $items->map(function ($item) {
                return $item->cantidad_por_tipo . ' ' . strtolower($item->tipo_etiqueta);
            })->join(' - ');

            return [
                'id_remision_line'    => $primero->id_remision_line,
                'id_orden_produccion' => $primero->id_orden_produccion,
                'op'                  => $primero->op,
                'descripcion'         => $primero->descripcion,
                'cantidad_estructuras' => $primero->cantidad_estructuras,
                'cantidad_articulos'  => $primero->cantidad_articulos,
                'articulos'           => $articulos,
                'cantidad_recibida'   => $items->sum('cantidad_recibida'),
                'estado'              => $primero->estado,
            ];
        })->values();

        return response()->json($resultado);
    }

    public function subirCantidadRecibida()
    {
        $datos = json_decode($_POST['data']);
        $idRemisionLine = $datos->id_remision_line;
        $ordenProduccion = $datos->orden_produccion;
        $cantidadRecibida = $datos->cantidad_recibida;

        $actualizado = DB::table('remisiones_entregas_lines as rel')
            ->join('remisiones_lines as rl', 'rel.id_remision_line', '=', 'rl.id')
            ->join('ordenes_produccion_detalles as opd', 'rl.id_orden_produccion_detalle', '=', 'opd.id')
            ->join('ordenes_produccion_radicados as opr', 'opd.id_orden_produccion', '=', 'opr.id')
            ->where('rl.id', $idRemisionLine)
            ->where('opr.orden_produccion', $ordenProduccion)
            ->update([
                'rel.cantidad' => $cantidadRecibida,
                'rel.updated_at' => now(),
            ]);

        return response()->json(['actualizado' => (bool) $actualizado]);
    }

    /**
     * Órdenes de producción del contrato para el tab de Instalación. Solo las que
     * ya tienen código (las NULL son filas de relleno) y no las anuladas
     * (actividad 0), que no llegan a obra.
     */
    public function listarOrdenesProduccionContrato()
    {
        $datos = json_decode($_POST['data']);
        $idContrato = $datos->idContrato;

        // Avance de la orden: promedio del porcentaje de sus piezas. Las piezas sin
        // reporte cuentan como 0 %, por eso se divide entre la cantidad de la orden
        // y no entre las filas reportadas (2 piezas, una al 100 % y otra sin
        // reporte, dan 50 %).
        $porcentajePiezas = DB::table('ordenes_produccion_piezas')
            ->select('id_orden_produccion', DB::raw('SUM(porcentaje_instalacion) as suma_porcentaje'))
            ->groupBy('id_orden_produccion');

        $resultado = DB::table('ordenes_produccion_radicados as opr')
            ->select(
                'opr.id',
                'opr.orden_produccion',
                'opr.descripcion',
                'opr.alto',
                'opr.largo',
                'opr.cantidad_estructuras',
                DB::raw('IF(opr.cantidad_estructuras > 0, LEAST(ROUND(COALESCE(opp.suma_porcentaje, 0) / opr.cantidad_estructuras, 2), 100), 0) as porcentaje_instalacion')
            )
            ->join('radicaciones as rd', 'rd.id', '=', 'opr.id_radicado')
            ->leftJoinSub($porcentajePiezas, 'opp', 'opp.id_orden_produccion', '=', 'opr.id')
            ->where('rd.idContrato', $idContrato)
            ->whereNotNull('opr.orden_produccion')
            ->where('opr.actividad', '!=', 0)
            ->orderBy('opr.orden_produccion')
            ->get();

        return response()->json($resultado);
    }

    /**
     * Piezas de una orden de producción con lo que Instalación reportó de cada
     * una desde la app. Son todas las de la orden (1..cantidad_estructuras), estén
     * en planta o remitidas; las que no tienen fila en ordenes_produccion_piezas
     * salen en 0 %.
     */
    public function listarPiezasOrdenProduccion(ConsultaPiezasService $consultaPiezas)
    {
        $datos = json_decode($_POST['data']);

        $resultado = $consultaPiezas->consultar([
            'orden_produccion' => $datos->ordenProduccion,
            'incluir_planta' => true,
        ]);

        if (is_string($resultado)) {
            return response()->json([]);
        }

        // El servicio (compartido con la API) devuelve 0 cuando no hay estado; la
        // web distingue null (pendiente) de 0 (en proceso), así que se usa el
        // valor tal cual está en la tabla.
        $estados = DB::table('ordenes_produccion_piezas as opp')
            ->join('ordenes_produccion_radicados as opr', 'opr.id', '=', 'opp.id_orden_produccion')
            ->where('opr.orden_produccion', $datos->ordenProduccion)
            ->pluck('opp.estado_instalacion', 'opp.pieza');

        $piezas = array_map(function ($pieza) use ($estados) {
            $pieza['estado_instalacion'] = $estados[$pieza['pieza']] ?? null;

            return $pieza;
        }, $resultado['data']);

        return response()->json($piezas);
    }

    /**
     * Novedades de instalación (proceso 8) del contrato, agrupadas por orden de
     * producción, para verlas en el tab de Instalación. Son de solo lectura: se
     * crean y se finalizan desde la app.
     */
    public function listarNovedadesInstalacionContrato()
    {
        $datos = json_decode($_POST['data']);
        $idContrato = $datos->idContrato;

        $novedades = DB::table('ordenes_produccion_radicados_novedades as n')
            ->select(
                'n.id',
                'n.fecha',
                'n.descripcion',
                'n.piezas',
                'n.estado',
                'n.fecha_cierre',
                'n.observacion_cierre',
                'opr.orden_produccion',
                'opr.descripcion as descripcion_orden',
                'uc.name as usuario_crea',
                'um.name as usuario_cierre'
            )
            ->join('ordenes_produccion_radicados as opr', 'opr.id', '=', 'n.id_orden_produccion')
            ->join('radicaciones as rd', 'rd.id', '=', 'opr.id_radicado')
            ->leftJoin('users as uc', 'uc.id', '=', 'n.id_usuario_crea')
            ->leftJoin('users as um', 'um.id', '=', 'n.id_usuario_modifica')
            ->where('rd.idContrato', $idContrato)
            ->where('n.proceso', ordenes_produccion_radicados_novedades::PROCESO_INSTALACION)
            ->orderBy('opr.orden_produccion')
            ->orderByDesc('n.fecha')
            ->orderByDesc('n.id')
            ->get();

        // La url guarda el host de quien subió el archivo; se sirve desde este
        // mismo servidor con lo que va después de /storage/.
        $adjuntos = DB::table('ordenes_produccion_radicados_novedades_adjuntos')
            ->whereIn('id_novedad', $novedades->pluck('id'))
            ->orderBy('id')
            ->get(['id_novedad', 'nombre', 'url', 'extension', 'tamanomb'])
            ->groupBy('id_novedad')
            ->map(fn ($lista) => $lista->map(fn ($adjunto) => [
                'nombre' => $adjunto->nombre,
                'extension' => $adjunto->extension,
                'tamano_mb' => (float) $adjunto->tamanomb,
                'url' => ($posicion = strpos((string) $adjunto->url, '/storage/')) === false
                    ? $adjunto->url
                    : substr($adjunto->url, $posicion),
            ])->values());

        $resultado = $novedades->groupBy('orden_produccion')->map(function ($lista, $ordenProduccion) use ($adjuntos) {
            return [
                'orden_produccion' => $ordenProduccion,
                'descripcion' => $lista->first()->descripcion_orden,
                'pendientes' => $lista->where('estado', '1')->count(),
                'novedades' => $lista->map(function ($novedad) use ($adjuntos) {
                    $piezas = json_decode((string) $novedad->piezas, true);

                    return [
                        'codigo' => $novedad->id,
                        'fecha' => $novedad->fecha,
                        'descripcion' => $novedad->descripcion,
                        // Sin piezas la novedad es de toda la orden.
                        'piezas' => is_array($piezas) ? array_map('intval', $piezas) : [],
                        'estado' => (int) $novedad->estado,
                        'usuario_crea' => $novedad->usuario_crea,
                        'fecha_cierre' => $novedad->fecha_cierre,
                        'observacion_cierre' => $novedad->observacion_cierre,
                        'usuario_cierre' => $novedad->usuario_cierre,
                        'adjuntos' => $adjuntos[$novedad->id] ?? [],
                    ];
                })->values(),
            ];
        })->values();

        return response()->json($resultado);
    }
}
