<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\contratos;

class ContratosController extends Controller
{

    public function getContrato(Request $request, $codigo) {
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
            dd($th);
            $response = ["Titulo" => "Error", "Respuesta" => "Error al consultar la información", "Tipo" => "error"];
        }

        return response()->json($response);
    }

    // Consulta el contrato por código
    public function getContratosCodigo (Request $request, $codigo) {
        $tipo = 'codigo';
        $response = $this->getContratosList($request, $tipo, $codigo);
        return response()->json($response);
    }

    // Consulta el contrato por fecha
    public function getContratosFecha (Request $request, $fecha, $hora) {
        $tipo = 'fecha';
        $condicion = "$fecha $hora";
        $response = $this->getContratosList($request, $tipo, $condicion);
        return response()->json($response);
    }

    private function getContratosList(Request $request, $tipo, $condicion) {
        date_default_timezone_set('America/Bogota');

        if ($tipo == 'codigo') {
            $campo = 'C.consecutivo';
            // $campo = 'C.radicado';
            $operador = '=';

        } elseif ($tipo == 'fecha') {
            $campo = 'C.updated_at';
            $operador = '>';
        }

        try {
            $contratos = DB::table('contratos AS C')
                ->select([
                    'C.id',
                    DB::raw('RIGHT(C.consecutivo, 6) AS codigo'),
                    'O.nombre AS nombre_obra',
                    'O.direccion AS direccion_obra',
                    'M.municipio AS nombre_municipio',
                    'P.descripcion AS nombre_pais',
                    'M.codigo_dian AS codigo_municipio',
                    'L.codigo AS linea',
                    'L.descripcion AS nombre_linea',
                    DB::raw('
                        CASE
                            WHEN T.dv IS NOT NULL AND T.dv != "" THEN CONCAT(T.identificacion, "-", T.dv)
                            ELSE T.identificacion
                        END AS identificacion
                    '),
                    DB::raw('
                        CASE
                            WHEN T.razon_social IS NULL THEN CONCAT(T.nombres, " ", T.apellidos)
                            ELSE T.razon_social
                        END AS razon_social
                    '),
                    // 'C.asesor_identificacion',
                    'C.created_at AS fecha_creacion',
                    'C.updated_at AS fecha_edicion'
                ])
                ->leftJoin('lineas AS L', 'C.idLinea', '=', 'L.id')
                ->leftJoin('terceros AS T', 'C.idCliente', '=', 'T.id')
                ->leftJoin('obras AS O', 'O.id', '=', 'C.idObra')
                ->leftJoin('municipios AS M', 'M.id_municipio', '=', 'C.idMunicipio')
                ->leftJoin('paises AS P', 'P.id', '=', 'C.id_pais')
                ->where($campo, $operador, $condicion)
                // ->where('C.estado', '=', 'RADICADO')
                ->whereIn('C.estado', ['RADICADO', 'FINALIZADO'])
                ->where('C.idCliente', '!=', 241)
                ->orderBy('C.updated_at', 'asc')
                ->get();

            foreach ($contratos as $key) {
                # Consulta los totales del contrato
                $totales_contrato = DB::table('contratos_totales AS CT')
                        ->latest('CT.id')
                        ->select([
                            'TI.codigo',
                            'TI.porcentaje',
                            'CT.porcentaje_iva',
                            'CT.iva',
                            DB::raw('
                                CASE
                                    WHEN CT.sub_total_2 IS NULL OR CT.sub_total_2 = 0 THEN CT.subTotal
                                    ELSE CT.sub_total_2
                                END AS precio_total
                            ')
                            // 'CT.sub_total_2 AS precio_total'
                        ])
                        ->leftJoin('tipos_iva AS TI', 'TI.id', '=', 'CT.idTipoIva')
                        ->where('CT.idContrato', '=', $key->id)
                        ->first();

                if ($totales_contrato) {
                    $key->tipo_iva = $totales_contrato->codigo;
                    // $key->porcentaje_iva = $totales_contrato->porcentaje;
                    $key->porcentaje_iva = $totales_contrato->porcentaje_iva;
                    $key->valor_iva = $totales_contrato->iva;
                    $key->total_contrato = $totales_contrato->precio_total;

                } else {
                    $key->tipo_iva = "";
                    $key->porcentaje_iva = 0;
                    $key->total_contrato = 0;
                }

                # Consulta los asesores del contrato
                $asesores_contrato = DB::table('contratos_participantes AS CP')
                        ->latest('CP.id')
                        ->select([
                            'U.identificacion',
                            'U.name'
                        ])
                        ->leftJoin('users AS U', 'U.id', '=', 'CP.idUsuario')
                        ->leftJoin('role_user AS RU', 'U.id', '=', 'RU.user_id')
                        ->where('CP.idContrato', '=', $key->id)
                        ->where('RU.role_id', '=', '3')
                        ->first();

                $participantes_contrato = DB::table('contratos_participantes AS CP')
                        ->select([
                            'U.identificacion',
                            'U.name AS usuario',
                            'R.name       AS rol'
                        ])
                        ->leftJoin('users AS U', 'U.id',      '=', 'CP.idUsuario')
                        ->leftJoin('role_user AS RU', 'RU.user_id', '=', 'U.id')
                        ->leftJoin('roles AS R',      'R.id',     '=', 'RU.role_id')
                        ->where('CP.idContrato', $key->id)
                        ->latest('CP.id')
                        ->get();


                if ($asesores_contrato) {
                    $key->asesor_identificacion = $asesores_contrato->identificacion;
                    $key->asesor_nombre = $asesores_contrato->name;
                } else {
                    $key->asesor_identificacion = "";
                    $key->asesor_nombre = "";
                }

                if ($participantes_contrato->isEmpty()) {
                    $key->participantes = [];
                } else {
                    $key->participantes = $participantes_contrato;
                }

                # Consulta los items del contrato
                $items_contrato = DB::table('contratos_lines')
                    ->select([
                        'id',
                        'campo2 AS item',
                        'campo4 AS serie',
                        'campo6 AS tipo',
                        'campo8 AS ubicacion',
                        'campo14 AS cantidad',
                        'campo10 AS largo',
                        'campo12 AS alto',
                        'campo16 AS area',
                        'campo18 AS precio_unitario',
                        'campo20 AS precio_total',
                        'campo22 AS precio_m2',
                        'campo26 AS descripcion',
                        'campo24 AS vidrio',
                        'campo28 AS m2_vidrio',
                        'color',
                        DB::raw('
                            CASE
                                WHEN estado = 1 THEN "ACTIVO"
                                ELSE "INACTIVO"
                            END AS estado
                        ')
                    ])
                    ->where('idContrato', '=', $key->id)
                    ->get();

                $key->cantidad_items = count($items_contrato);
                $key->items = $items_contrato;
            }

            $response = [
                "Titulo" => "Éxito",
                "Respuesta" => "Consulta realizada de manera correcta",
                "Tipo" => "success",
                "registros" => count($contratos),
                "contratos" => $contratos
            ];

        } catch (\Throwable $th) {
            dd($th);
            $response = ["Titulo" => "Error", "Respuesta" => "Error al consultar la información", "Tipo" => "error"];
        }

        return response()->json($response);
    }

    // Actualizar el estado del contrato por codigo
    public function setFinalizarContratos(Request $request, $codigo) {
        date_default_timezone_set('America/Bogota');
        // $datos = json_decode($request->input('data'));

        try {
            $contrato = contratos::where('radicado', $codigo)->first();

            if ($contrato) {
                $contrato->estado = 'FINALIZADO';
                $contrato->save();

                $response = [
                    "Titulo" => "Éxito",
                    "Respuesta" => "El contrato ha sido finalizado de forma correcta.",
                    "Tipo" => "success"
                ];

            } else {
                $response = ["Titulo" => "Error", "Respuesta" => "No se encontró el contrato", "Tipo" => "error"];
            }

        } catch (\Throwable $th) {
            dd($th);
            $response = ["Titulo" => "Error", "Respuesta" => "Error al consultar la información", "Tipo" => "error"];
        }

        return response()->json($response);
    }


    public function ListarContratosApiPrueba(Request $request){
        try {
            $contratos = contratos::all();

            return response()->json($contratos);
        } catch (\Throwable $th) {
            dd($th);
        }
    }
}
