<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RadicadosController extends Controller
{
    public function getTotalRadicadoContrato(Request $request, $codigo) {
        date_default_timezone_set('America/Bogota');
        // $datos = json_decode($request->input('data'));

        try {
            $totalRadicado = DB::table('radicaciones')
            ->join('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
            ->where('contratos.radicado', '=', $codigo)
            ->sum('radicaciones.valorRadicado');

            $response = [
                "Titulo" => "Éxito",
                "Respuesta" => "Consulta realizada de manera correcta",
                "Tipo" => "success",
                "TotalRadicado" => $totalRadicado
            ];

        } catch (\Throwable $th) {
            // dd($th);
            $response = ["Titulo" => "Error", "Respuesta" => "Error al consultar la información", "Tipo" => "error"];
        }

        return response()->json($response);
    }

    // Consulta los radicados por número de contrato
    public function getRadicadosCodigo (Request $request, $codigo) {
        $tipo = 'codigo';
        $response = $this->getRadicadosList($request, $tipo, $codigo);
        return response()->json($response);
    }

    // Consulta los radicados por número de contrato
    public function getRadicadosContrato (Request $request, $contrato) {
        $tipo = 'contrato';
        $response = $this->getRadicadosList($request, $tipo, $contrato);
        return response()->json($response);
    }

    // Consulta los radicados por fecha de modificación
    public function getRadicadosFecha (Request $request, $fecha, $hora) {
        $tipo = 'fecha';
        $condicion = "$fecha $hora";
        $response = $this->getRadicadosList($request, $tipo, $condicion);
        return response()->json($response);
    }

    private function getRadicadosList(Request $request, $tipo, $condicion) {
        date_default_timezone_set('America/Bogota');

        if ($tipo == 'codigo') {
            $campo = 'R.consecutivo';
            $operador = '=';

        } elseif ($tipo == 'contrato') {
            $campo = 'C.radicado';
            $operador = '=';

        } elseif ($tipo == 'fecha') {
            $campo = 'R.updated_at';
            $operador = '>';
        }
        
        try {
            $radicados = DB::table('radicaciones AS R')
                ->select([
                    'R.id',
                    DB::raw('RIGHT(C.consecutivo, 6) AS contrato'),
                    DB::raw('RIGHT(R.consecutivo, 3) AS radicado'),
                    'L.codigo AS linea',
                    'L.descripcion AS nombre_linea',
                    'TR.codigo AS codigo_tipo',
                    'TR.descripcion AS nombre_tipo',
                    'R.fechaCrea AS fecha',
                    DB::raw('
                        CASE
                            WHEN T.dv IS NOT NULL THEN CONCAT(T.identificacion, "-", T.dv)
                            ELSE T.identificacion
                        END AS identificacion
                    '),
                    DB::raw('
                        CASE
                            WHEN T.razon_social IS NULL THEN CONCAT(T.nombres, " ", T.apellidos)
                            ELSE T.razon_social
                        END AS razon_social
                    '),
                    'U1.identificacion AS id_asesor',
                    'U1.name AS nombre_asesor',
                    'U2.identificacion AS id_medido_por',
                    'U2.name AS nombre_medido_por',
                    'R.totalPlanos AS total_planos',
                    'R.area_radicado AS area_total',
                    'R.valor_radicado_total AS valor_radicado',
                    // 'R.valorRadicadoxM2 AS total_area',
                    // 'R.valorRadicadoxCantidad AS total_cantidad',
                    DB::raw('
                        CASE
                            WHEN R.estado = "0" OR R.estado = "6" THEN false
                            ELSE true
                        END AS ok_comercial
                    '),
                    'R.fecha_ok_comercial',
                    'R.observaciones',
                    DB::raw('
                        CASE
                            WHEN R.estado = "6" THEN true
                            ELSE false
                        END AS anulado
                    '),
                    'R.created_at AS fecha_creacion',
                    'R.updated_at AS fecha_edicion',
                    'R.estado_facturacion AS is_facturado',
                ])
                ->leftJoin('contratos AS C', 'C.id', '=', 'R.idContrato')
                ->leftJoin('lineas AS L', 'C.idLinea', '=', 'L.id')
                ->leftJoin('terceros AS T', 'T.id', '=', 'R.idCliente')
                ->leftJoin('tipos_radicados AS TR', 'TR.id', '=', 'R.idTipo')
                ->leftJoin('users AS U1', 'U1.id', '=', 'R.idAsesor')
                ->leftJoin('users AS U2', 'U2.id', '=', 'R.idMedido')
                ->where($campo, $operador, $condicion)
                ->where('C.idCliente', '!=', 241)
                ->orderBy('R.updated_at', 'asc')
                ->get();

            foreach ($radicados as $key) {
                # Consulta los items del contrato
                $items_radicado = DB::table('radicaciones_items AS RI')
                    ->select([
                        'RI.id',
                        'CL.campo2 AS item',
                        'CL.campo4 AS serie',
                        'CL.campo6 AS tipo',
                        'CL.campo14 AS cantidad',
                        'CL.campo16 AS area',
                        'CL.campo18 AS precio_unitario',
                        'CL.campo20 AS precio_total',
                        'CL.campo22 AS precio_m2',
                        'CL.campo24 AS vidrio',
                        'CL.color',
                        'RI.saldoM2',
                        'RI.saldoCantidad AS saldo_cantidad',
                        'RI.valorxM2 AS saldo_area',
                        'RI.valorxCantidad AS valor_cantidad',
                        'RI.abre_hacia',
                        'RI.pisa_vidrio_por',
                        'RI.vano',
                        'RI.desague',
                        'RI.alfajia',
                        'RI.pisa_vidrio_descripcion',
                        'RI.alfajia_descripcion',
                        'RI.cerradura',
                        'RI.longitud_manija',
                        'RI.saldoValidado',
                        'RI.observaciones',
                        DB::raw('
                            CASE
                                WHEN RI.estadoItem = 1 THEN "ACTIVO"
                                ELSE "INACTIVO"
                            END AS estadoItem
                        ')
                    ])
                    ->leftJoin('contratos_lines AS CL', 'CL.id', '=', 'RI.idItemContrato')
                    ->where('RI.idRadicacion', '=', $key->id)
                    ->get();

                $key->cantidad_items = count($items_radicado);
                $key->items = $items_radicado;

                foreach ($items_radicado as $key2) {
                    # Consulta los lines de los items
                    $lines_item = DB::table('radicaciones_items_detalles')
                        ->select([
                            'cantidad',
                            'largo',
                            'alto',
                            'area'
                        ])
                        ->where('idItemRadicacion', $key2->id)
                        ->get();

                    $key2->cantidad_estructuras = count($lines_item);
                    $key2->estructuras = $lines_item;
                }
            }

            $response = [
                "Titulo" => "Éxito",
                "Respuesta" => "Consulta realizada de manera correcta",
                "Tipo" => "success",
                "registros" => count($radicados),
                "radicados" => $radicados
            ];

        } catch (\Throwable $th) {
            dd($th);
            $response = ["Titulo" => "Error", "Respuesta" => "Error al consultar la información", "Tipo" => "error"];
        }

        return $response;
    }

}
