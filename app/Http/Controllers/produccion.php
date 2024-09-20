<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class produccion extends Controller
{
    public function index() {
        return view('produccion.index');
    }

    public function ListarRadicadosPendientesProgramacion() {

        try {

            $radicadosPendientes = DB::table('radicaciones') 
                ->selectRaw('
                    radicaciones.id,
                    radicaciones.idCliente,
                    radicaciones.idContrato,
                    radicaciones.idAsesor,
                    radicaciones.idMedido,
                    radicaciones.idLinea,
                    radicaciones.idTipo,
                    radicaciones.idUsuarioCrea,
                    DATE_FORMAT(radicaciones.fechaCrea, "%e %b, %Y") as fechaCrea,
                    radicaciones.valorRadicado,
                    radicaciones.totalPlanos,
                    radicaciones.observaciones,
                    radicaciones.estado,
                    DATE_FORMAT(radicaciones.fecha_ok_tecnico, "%e %b, %Y") as fecha_ok_tecnico,
                    radicaciones.consecutivo,
                    radicaciones.idsResponsables,
                    radicaciones.nombresResponsables,
                    DATE_FORMAT(radicaciones.fecha_ok_ingenieria, "%e %b, %Y") as fecha_ok_ingenieria,
                    DATE_FORMAT(radicaciones.fecha_inicio_ingenieria, "%e %b, %Y") as fecha_inicio_ingenieria,
                    radicaciones.dias_tecnico,
                    radicaciones.dias_ingenieria,
                    radicaciones.dias_totales_ingenieria,
                    DATE_FORMAT(radicaciones.fecha_anulado, "%e %b, %Y") as fecha_anulado,
                    DATE_FORMAT(radicaciones.fecha_ok_comercial, "%e %b, %Y") as fecha_ok_comercial,
                    obras.nombre as nombre_obra,
                    municipios.municipio,
                    lineas.descripcion as linea')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->join('municipios', 'obras.idMunicipio', '=', 'municipios.id_municipio')
                ->join('lineas', 'radicaciones.idLinea', '=', 'lineas.id')
                ->where('radicaciones.estado', 4)
                ->get();
            // dd($radicadosPendientes);
            $mensaje = ['Titulo' => 'Éxito', 'Respuesta' => 'La información se ha cargado correctamente', 'Tipo' => 'success', 'radicadosPendientes' => $radicadosPendientes];

        } catch (\Throwable $th) {

            $mensaje = ['Titulo' => 'Error', 'Respuesta' => 'Algo salio mal contacte con al administrador del sistema.', 'Tipo' => 'error'];
            dd($th);

        }

        return json_encode($mensaje);
    }

    public function GuardarProgramacionProduccion(){
        $datos = json_decode($_POST['data']);

        $idRadicado = $datos -> idRadicado;
        $fecha = $datos -> fecha;
        $tipoProgramacion = $datos -> tipoProgramacion;

        try {

            // Buscar el registro en la tabla "programacion_producciones"
            $programacion = DB::table('programacion_producciones')
                ->where('idRadicado', $idRadicado)
                ->where('fecha', $fecha)
                ->first();

            if ($programacion) {
                // Si el registro existe, actualizar el campo "tipoProgramacion"
                DB::table('programacion_producciones')
                    ->where('id', $programacion->id)
                    ->update(['tipoProgramacion' => $tipoProgramacion]);
            } else {
                // Si no existe registro, crear uno nuevo con toda la información
                DB::table('programacion_producciones')
                    ->insert([
                        'idRadicado' => $idRadicado,
                        'tipoProgramacion' => $tipoProgramacion,
                        'fecha' => $fecha
                    ]);
            }

        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }

    public function VerProgramaciones() {

        $datos = json_decode($_POST['data']);
        $idRadicado = $datos -> idRadicado;
        $tipoUser = Auth::user()->roles->first()->id;

        switch ($tipoUser) {
            case '9':
                $tipoUser = 1;
                break;
            case '10':
                $tipoUser = 2;
                break;
            case '11':
                $tipoUser = 3;
                break;
            case '12':
                $tipoUser = 5;
                break;
            case '13':
                $tipoUser = 4;
                break;
            default:
                $tipoUser = null;
                break;
        }

        try {
            if ($tipoUser == null) {
                # code...
                $programaciones = DB::table('programacion_producciones')
                    ->where('idRadicado', $idRadicado)
                    ->get();
            } else {
                $programaciones = DB::table('programacion_producciones')
                    ->select('id', 'idRadicado', 'tipoProgramacion', 'fecha')
                    ->where('idRadicado', $idRadicado)
                    ->where('tipoProgramacion', $tipoUser)
                    ->get();
            }

            $mensaje = ['Titulo' => 'Éxito', 'Respuesta' => 'La información se ha cargado correctamente', 'Tipo' => 'success', 'programaciones' => $programaciones];
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }

        return json_encode($mensaje);
    }


}
