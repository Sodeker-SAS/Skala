<?php

namespace App\Http\Controllers;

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
}
