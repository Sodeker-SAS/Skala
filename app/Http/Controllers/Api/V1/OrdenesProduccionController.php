<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdenesProduccionController extends Controller
{
    public function getFinalizadas() {
        
        $registros = DB::table('ordenes_produccion_radicados as opr')
                ->leftjoin('radicaciones_items as ri', 'opr.id_item_radicado', '=', 'ri.id')
                ->join('radicaciones as r', 'opr.id_radicado', '=', 'r.id')
                ->join('contratos as c', 'opr.id_contrato', '=', 'c.id')
                ->join('obras as o', 'c.idObra', '=', 'o.id')
                ->join('municipios as m', 'c.idMunicipio', '=', 'm.id_municipio')
                ->leftjoin('contratos_lines as cl', 'ri.idItemContrato', '=', 'cl.id')
                ->leftJoin('produccion_lineas as prl', 'opr.id_produccion_linea', '=', 'prl.id')
                ->leftJoin('produccion_sistemas as sp', 'opr.id_sistema_produccion', '=', 'sp.id')
                ->leftJoin('ordenes_produccion_corte as opc', 'opr.id', '=', 'opc.id_orden_produccion')
                ->leftJoin('ordenes_produccion_troquelado as opt', 'opr.id', '=', 'opt.id_orden_produccion')
                ->leftJoin('ordenes_produccion_ensamble as ope', 'opr.id', '=', 'ope.id_orden_produccion')
                ->leftJoin('ordenes_produccion_despachos as opd', 'opr.id', '=', 'opd.id_orden_produccion')
                ->select([  
                    'opr.id',
                    'opr.id_item_radicado',
                    'opr.numero_estructura',
                    'opr.orden_produccion',
                    'opr.largo',
                    'opr.alto',
                    'opr.area',
                    'opr.color_aluminio as color_aluminio_import',
                    'opr.ubicacion', 
                    'opr.cantidad_perfiles_total as cantidad_perfiles',
                    'opr.cantidad_estructuras', 
                    'opr.descripcion',
                    'opr.id_sistema_produccion',
                    'opr.fecha_despacho',
                    'opr.estado',
                    'opr.actividad',
                    DB::raw('CASE WHEN opr.estado_pintura = 0 THEN NULL ELSE opr.estado_pintura END as estado_pintura'),
                    DB::raw('CASE WHEN opr.estado_corte = 0 THEN NULL ELSE opr.estado_corte END as estado_corte'),
                    DB::raw('CASE WHEN opr.estado_troquelado = 0 THEN NULL ELSE opr.estado_troquelado END as estado_troquelado'),
                    DB::raw('CASE WHEN opr.estado_ensamble = 0 THEN NULL ELSE opr.estado_ensamble END as estado_ensamble'),
                    DB::raw('CASE WHEN opr.estado_liquidacion_ensamble = 0 THEN NULL ELSE opr.estado_liquidacion_ensamble END as estado_liquidacion_ensamble'),
                    DB::raw('CASE WHEN opr.estado_silicona = 0 THEN NULL ELSE opr.estado_silicona END as estado_silicona'),
                    DB::raw('CASE WHEN opr.estado_calidad = 0 THEN NULL ELSE opr.estado_calidad END as estado_calidad'),
                    DB::raw('CASE WHEN opr.estado_despacho = 0 THEN NULL ELSE opr.estado_despacho END as estado_despacho'),
                    'cl.color as color_aluminio',
                    'opr.id_usuario_crea',
                    DB::raw('DATE(opr.created_at) as created_at'),
                    'opr.id_usuario_modifica',
                    DB::raw('DATE(opr.updated_at) as updated_at'),
                    'r.id as id_radicado',
                    'r.consecutivo as consecutivo_radicado',
                    'r.fechaCrea as fecha_radicado',
                    'r.fecha_bajar_planta',
                    'r.fecha_ok_ingenieria',
                    'o.nombre as nombre_obra',
                    'o.id as id_obra',
                    'm.municipio as nombre_municipio',
                    DB::raw('COALESCE(sp.descripcion, "Sin definir") as sistema_produccion'),
                    'prl.descripcion as linea_produccion',
                    DB::raw('GROUP_CONCAT(DISTINCT opc.ids_cortadores SEPARATOR ",") as all_cortadores'),
                    DB::raw('GROUP_CONCAT(DISTINCT opt.ids_troqueladores SEPARATOR ",") as all_troqueladores'),
                    DB::raw('GROUP_CONCAT(DISTINCT ope.ids_ensambladores SEPARATOR ",") as all_ensambladores'),
                    DB::raw('GROUP_CONCAT(DISTINCT opd.numero_remision SEPARATOR "-") as all_remisiones')
                ])
                ->where('opr.estado', 3)
                ->whereNotNull('opr.orden_produccion')
                ->groupBy('opr.id') // Agrupamos por el id de la orden para evitar duplicados
                ->orderBy('r.fecha_ok_ingenieria', 'asc')
                ->get()
                ->map(function ($orden) {
                    // Convertimos all_cortadores, all_troqueladores y all_ensambladores en arrays y eliminamos duplicados
                    $idsCortadores = array_unique(explode(',', $orden->all_cortadores ?? ''));
                    $idsTroqueladores = array_unique(explode(',', $orden->all_troqueladores ?? ''));
                    // $idsEnsambladores = array_unique(explode(',', $orden->all_ensambladores));
                    $idsEnsambladores = array_unique(explode(',', $orden->all_ensambladores ?? ''));

                    // Consultamos la información de los cortadores
                    $cortadores = DB::table('users')
                        ->whereIn('id', $idsCortadores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();

                    // Consultamos la información de los troqueladores
                    $troqueladores = DB::table('users')
                        ->whereIn('id', $idsTroqueladores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();

                    // Consultamos la información de los ensambladores
                    $ensambladores = DB::table('users')
                        ->whereIn('id', $idsEnsambladores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();

                    // Convertimos $orden a un array y agregamos los arrays de cortadores, troqueladores y ensambladores
                    $orden->editar_actividad = false;
                    $ordenArray = (array) $orden;
                    $ordenArray['cortadores'] = $cortadores;
                    $ordenArray['troqueladores'] = $troqueladores;
                    $ordenArray['ensambladores'] = $ensambladores;

                    return $ordenArray;
                })
                ->toArray();

        return response()->json([
            'status' => 'success',
            'data' => $registros
        ]);
    }
}
