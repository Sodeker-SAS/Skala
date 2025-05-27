<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\remisiones;
use App\Models\contratos;
use App\Models\remisiones_lines;
class remisionesController extends Controller
{
    public function index()
    {
        return view('remisiones.index');
    }
    
    public function ListarRadicadosRemisiones(){
        $tipoUser = Auth::user()->roles->first()->id;
        try {
            $idsRadicados = DB::table('ordenes_produccion_radicados')
                            ->whereIn('actividad', [6, 13])
                            ->distinct()
                            ->pluck('id_radicado');

            $radicados = DB::table('radicaciones')
                            // ->join('ordenes_produccion_radicados', 'radicaciones.id', '=', 'ordenes_produccion_radicados.id_radicado')
                            ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                            ->join('obras', 'contratos.idObra', '=', 'obras.id')
                            ->join('municipios', 'obras.idMunicipio', 'municipios.id_municipio')
                            ->leftJoin('control_despachos', 'radicaciones.id', 'control_despachos.id_radicado')
                            ->whereIn('radicaciones.id', $idsRadicados)
                            ->select(
                                'radicaciones.id as id',
                                'radicaciones.consecutivo as codigo_radicado',
                                'obras.nombre as nombre_obra',
                                'municipios.municipio as municipio_obra',
                                'obras.direccion as direccion_obra',
                                'radicaciones.estado as estado',
                                'control_despachos.estado as estado'
                            )
                            ->get();

            // $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
            //                 ->join('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
            //                 ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
            //                 ->join('obras', 'contratos.idObra', '=', 'obras.id')
            //                 // ->join('municipios', 'obras.idMunicipio', 'municipios.id_municipio')
            //                 ->whereIn('ordenes_produccion_radicados.actividad', [6, 13])
            //                 ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
            //                 ->select(
            //                     'ordenes_produccion_radicados.orden_produccion as codigo_orden',
            //                     'ordenes_produccion_radicados.numero_estructura as numero_estructura',
            //                     'ordenes_produccion_radicados.descripcion as descripcion',
            //                     'ordenes_produccion_radicados.cantidad_estructuras as cantidad_estructuras',
            //                     // 'ordenes_produccion_radicados.observacion as observacion'
            //                 )
            //                 ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listo control corte de manera correcta", "Tipo"=> "success", "radicados" => $radicados, "tipoUser" => $tipoUser];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarOrdenesProduccionRadicados(){
        $datos = json_decode($_POST['data']);
        $tipoUser = Auth::user()->roles->first()->id;
        try {
            $radicado = DB::table('radicaciones')->where('consecutivo', $datos->codigo_radicado)->first();

            $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                            ->join('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
                            ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                            ->join('obras', 'contratos.idObra', '=', 'obras.id')
                            // ->join('municipios', 'obras.idMunicipio', 'municipios.id_municipio')
                            ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                            ->whereIn('ordenes_produccion_radicados.actividad', [6, 13])
                            ->where('ordenes_produccion_radicados.id_radicado', $radicado->id)
                            ->select(
                                'ordenes_produccion_radicados.id as id',
                                'ordenes_produccion_radicados.orden_produccion as orden_produccion',
                                'ordenes_produccion_radicados.numero_estructura as numero_estructura',
                                'ordenes_produccion_radicados.descripcion as descripcion',
                                'ordenes_produccion_radicados.cantidad_estructuras as cantidad_estructuras',
                                // 'ordenes_produccion_radicados.observacion as observacion'
                            )
                            ->get()
                            ->map(function ($item) {
                                $item->seleccionado = false; // 👈 Booleano real
                                return $item;
                            });
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listaron OPs de manera correcta", "Tipo"=> "success", "ordenes_produccion_radicados" => $ordenes_produccion_radicados,
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarOrdenesProduccionRadicadosFiltro(){
        try {
            $obras = DB::table('radicaciones')
                    ->leftJoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                    ->leftJoin('obras', 'contratos.idObra', '=', 'obras.id')
                    ->leftJoin('ordenes_produccion_radicados', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    ->select(
                        'radicaciones.id as id',
                        'radicaciones.consecutivo as consecutivo',
                        'obras.nombre as nombre_obra'
                    )
                    ->groupBy('radicaciones.id', 'radicaciones.consecutivo', 'obras.nombre')
                    ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listaron Radicados de manera correcta", "Tipo"=> "success", "obras" => $obras,
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
}