<?php

namespace App\Http\Controllers\api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RemisionesController extends Controller {

    public function getRemisiones(Request $request) {
        $estado = $request->query('estado');

        if ($estado === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'El parámetro estado es obligatorio.'
            ], 400);
        }

        $remisiones = DB::table('remisiones as r')
            ->join('conductores as c', 'r.id_conductor', '=', 'c.id')
            ->join('contratos as ct', 'r.id_contrato', '=', 'ct.id')
            ->join('obras as o', 'ct.idObra', '=', 'o.id')
            ->where('r.estado', $estado)
            ->select(
                'r.id',
                'r.codigo as codigoRemision',
                DB::raw("CONCAT(c.nombre, ' ', c.apellido) as nombreConductor"),
                'r.sello_seguridad as selloSeguridad',
                'r.estado',
                'r.observaciones',
                'ct.consecutivo as consecutivoContrato',
                'o.nombre as nombreObra'
            )
            ->orderBy('r.created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $remisiones
        ]);
    }

    public function getDetallesRemision($id) {

        $remision = DB::table('remisiones as r')
            ->join('conductores as c', 'r.id_conductor', '=', 'c.id')
            ->join('contratos as ct', 'r.id_contrato', '=', 'ct.id')
            ->join('obras as o', 'ct.idObra', '=', 'o.id')
            ->where('r.id', $id)
            ->select(
                'r.id',
                'r.codigo as codigoRemision',
                DB::raw("CONCAT(c.nombre, ' ', c.apellido) as nombreConductor"),
                'r.sello_seguridad as selloSeguridad',
                'r.estado',
                'r.observaciones',
                'ct.consecutivo as consecutivoContrato',
                'o.nombre as nombreObra'
            )
            ->orderBy('r.created_at', 'desc')
            ->first();

        $detalles = DB::table('remisiones_lines as rl')
            ->join('ordenes_produccion_radicados as opr', 'rl.id_orden_produccion', '=', 'opr.id')
            ->leftJoin('produccion_sistemas as ps', 'opr.id_sistema_produccion', '=', 'ps.id')
            ->leftJoin('radicaciones_items as ri', 'opr.id_item_radicado', '=', 'ri.id')
            ->leftJoin('contratos_lines as cl', 'ri.idItemContrato', '=', 'cl.id')
            ->where('rl.id_remision', $id)
            ->select(
                'opr.id as idOrdenProduccion',
                'opr.numero_estructura',
                'opr.orden_produccion',
                'opr.color_aluminio',
                'opr.largo',
                'opr.alto',
                'opr.area',
                'opr.ubicacion',
                'opr.descripcion',
                'ps.descripcion as sistema_produccion',
                'opr.cantidad_estructuras',
                'opr.estado',
                'cl.campo6 as referenciaItem'
            )
            ->get();
    
        return response()->json([
            'status' => 'success',
            'remision' => $remision,
            'detalles' => $detalles
        ]);
    }

    public function recibirOrdenProduccion($idOrden) {
        return response()->json([
            'status' => 'success',
            'message' => 'Orden de producción recibida correctamente.',
            'ordenId' => $idOrden
        ]);
    }
    
}
