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
            ->select('rem.codigo', 'rem.fecha', 'rem.estado')
            ->join('radicaciones', 'rem.id_radicado', '=', 'radicaciones.id')
            ->join('radicaciones_items', 'radicaciones_items.idRadicacion', '=', 'radicaciones.id')
            ->where('radicaciones_items.idItemContrato', $itemContratoId)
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

    public function listarDetalleArticulosRemision()
    {
        $datos = json_decode($_POST['data']);
        $remisionId = $datos->remisionId;

        $resultado = DB::table('remisiones_lines as rl')
            ->select(
                'rl.id as id_remision_line',
                'rl.estado as estado',
                'opd.id as id_orden_produccion_detalle',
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

        return response()->json($resultado);
    }
}
