<?php

namespace App\Http\Controllers;

use App\Models\programacion_producciones;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

use Illuminate\Http\Request;

class control_planta_controller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    
    public function index() 
    {
        return view('control_planta.index');
    }

    public function ListarRadicadosProduccion(){
        $datos = json_decode($_POST['data']);
        $tipoLista = $datos -> tipo;
        $radicadosPendientes = [];

        $tipoUser = Auth::user()->roles->first()->name;
        try {
            
            switch ($tipoUser) {
                case 'corte':
                    $idTipoUser = 1;
                    break;
                case 'troquelado':
                    $idTipoUser = 2;
                    break;
                case 'silicona':
                    $idTipoUser = 3;
                    break;
                case 'ensamble':
                    $idTipoUser = 4;
                    break;
                case 'pintura':
                    $idTipoUser = 5;
                    break;
                case 'despacho':
                    $idTipoUser = 6;
                default:
                    $idTipoUser = null;
                    break;
            }

            $fechaActual = Carbon::now()->toDateString(); 

            if ($tipoUser == null) {
                # code...
                $radicados = programacion_producciones::selectRaw('DISTINCT idRadicado')
                                        ->where('tipoProgramacion', $idTipoUser)
                                        ->where('estado', $tipoLista)
                                        ->get();
            } else {
                # code...
                
                $radicados = programacion_producciones::selectRaw('DISTINCT idRadicado')
                                        ->where('estado', $tipoLista)
                                        ->get();
            }
            
            
            if ($radicados) {
                # code...
                // Extraer los valores de idRadicado del resultado
                $idRadicados = $radicados->pluck('idRadicado')->toArray();
                $radicadosPendientes = [];

                foreach ($idRadicados as $idRadicado) {
                    # code...
                    $radicadoData = DB::table('radicaciones')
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
                        ->where('radicaciones.id', $idRadicado)
                        ->get();

                        $radicadosPendientes[] = $radicadoData->first();

                }
                } else {
                    # code...
                }

                $materiales = DB::table('area_ensamble_materiales')
                                ->get();
                // dd($materiales);
                
                $mensaje = ['Titulo' => 'Éxito', 'Respuesta' => 'La información se ha cargado correctamente', 'Tipo' => 'success', 'radicadosPendientes' => $radicadosPendientes, 'materiales' => $materiales, "tipoUser" => $tipoUser];

        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }

        return json_encode($mensaje);
    }
}
