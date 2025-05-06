<?php

namespace App\Http\Controllers\api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Models\remisiones_lines;
use App\Models\remisiones_lines_recibidos;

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
                'rl.id as idRemisionLine',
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
                'rl.cantidad as cantidad_estructuras',
                'rl.cantidad_recibida as cantidad_recibida',
                'rl.cantidad_pendiente_recibir as cantidad_pendiente_recibir',
                'opr.estado as estadoOrdenProduccion',
                'rl.estado',
                'cl.campo6 as referenciaItem'
            )
            ->get();
    
        return response()->json([
            'status' => 'success',
            'remision' => $remision,
            'detalles' => $detalles
        ]);
    }

    public function recibirRemisionLine(Request $request) {
        try {
            $id_orden_produccion = $request->input('idOrdenProduccion'); 
            $id_remision_line  = $request->input('idRemisionLine');
            $cantidad = $request->input('cantidad');
            $observaciones = $request->input('observaciones');

            $remision_line = remisiones_lines::find($id_remision_line);

            $recibido_ant = remisiones_lines_recibidos::where('id_remision_line', $id_remision_line)->orderBy('id', 'desc')->first();
            $saldo_inicial = $recibido_ant ? $recibido_ant->saldo_final : $remision_line->cantidad;

            $remision_line_recibido = new remisiones_lines_recibidos();
            $remision_line_recibido->id_remision_line = $id_remision_line;
            $remision_line_recibido->saldo_inicial = $saldo_inicial;
            $remision_line_recibido->cantidad_recibida = $cantidad;
            $remision_line_recibido->saldo_final = $saldo_inicial - $cantidad;
            $remision_line_recibido->observaciones = $observaciones;
            $remision_line_recibido->id_usuario_crea = Auth::id();
            $remision_line_recibido->created_at = date('Y-m-d H:i:s');
            $remision_line_recibido->id_usuario_modifica = Auth::id();
            $remision_line_recibido->updated_at = date('Y-m-d H:i:s');
            $remision_line_recibido->save();

            if ($remision_line) {
                $remision_line->cantidad_recibida += $cantidad;
                $remision_line->cantidad_pendiente_recibir -= $cantidad;
                $remision_line->estado = ($remision_line->cantidad_pendiente_recibir == 0) ? 3 : 2;
                $remision_line->id_usuario_modifica = Auth::id();
                $remision_line->updated_at = date('Y-m-d H:i:s');
                $remision_line->save();
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No se encontró la línea de remisión.'
                ], 404);
            };

            return response()->json([
                'status' => 'success',
                'message' => 'Remisión recibida correctamente.',
                'ordenId' => $id_orden_produccion,
                'remisionLineId' => $id_remision_line,
                'cantidad' => $cantidad,
                'observaciones' => $observaciones,
                'cantidad_pendiente_recibir' => $remision_line->cantidad_pendiente_recibir,
                'estado_remision_line' => $remision_line->estado,
            ]);



        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al recibir la remisión: ' . $th->getMessage()
            ], 500);
        }
        
    }
    
    
}
