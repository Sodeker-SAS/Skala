<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\remisiones;
use App\Models\contratos;
use App\Models\remisiones_lines;
use App\Models\ordenes_produccion_despachos;
class remisionesController extends Controller
{
    public function index()
    {
        return view('remisiones.index');
    }
    
    public function ListarRemisiones(){
        try {
            $remisiones = DB::table('remisiones')
                        ->leftJoin('transportadoras', 'remisiones.id_transportadora', 'transportadoras.id')
                        ->leftJoin('conductores', 'remisiones.id_conductor', 'conductores.id')
                        ->leftJoin('vehiculos', 'remisiones.id_placa', 'vehiculos.id')
                        ->leftJoin('contratos', 'remisiones.id_contrato', 'contratos.id')
                        ->leftJoin('obras', 'contratos.idObra', 'obras.id')
                        // ->leftJoin('radicaciones', 'contratos.id', '=', 'radicaciones.idContrato')
                        ->select('remisiones.*', 'transportadoras.descripcion as transportadora', 'conductores.nombre as nombre_conductor',
                        'conductores.apellido as apellido_conductor', 'vehiculos.descripcion as placa', 'obras.nombre as nombre_obra', 
                        // 'radicaciones.consecutivo as codigo_radicado'
                        )
                        ->orderBy('remisiones.created_at', 'desc')
                        ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listaron Remisiones de manera correcta", "Tipo"=> "success", "remisiones" => $remisiones
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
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
                                'radicaciones.idContrato as idContrato',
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
                            // ->where('ordenes_produccion_radicados.orden_produccion', 421997)
                            ->select(
                                'ordenes_produccion_radicados.id as id',
                                'ordenes_produccion_radicados.orden_produccion as orden_produccion',
                                'ordenes_produccion_radicados.numero_estructura as numero_estructura',
                                'ordenes_produccion_radicados.descripcion as descripcion',
                                'ordenes_produccion_radicados.cantidad_estructuras as cantidad_estructuras',
                                // 'ordenes_produccion_radicados.id_contrato as id_contrato',
                                // 'obras.direccion as direccion_obra',
                                // 'obras.idMunicipio as idMunicipio',
                                // 'ordenes_produccion_radicados.observacion as observacion'
                            )
                            ->get()
                            
                            ->map(function ($item) {
                                // Calcular la cantidad despachada para esta orden de la tabla de ordenes_produccion_despachos
                                // $cantidad_despachada = DB::table('ordenes_produccion_despachos')
                                // ->where('id_orden_produccion', $item->id)
                                // ->sum('cantidad');
                                // Ahora se calcula con remisiones_lines
                                $cantidad_despachada = DB::table('remisiones_lines')
                                ->where('id_orden_produccion', $item->id)
                                ->sum('cantidad');
                                // Calcular el pendiente
                                $item->pendiente = $item->cantidad_estructuras - $cantidad_despachada;
                                $item->entregado =  $cantidad_despachada;
                                $item->observacion = "";
                                $item->cantidad = "";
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

    public function Guardar(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        // dd($datos);
        try {
            $nuevoCodigo = null;
            $remision = new remisiones();
            $remision->codigo = $nuevoCodigo;
            $remision->id_contrato = $datos->id_contrato;
            $remision->id_transportadora = null;
            $remision->fecha = $datos->fecha;
            $remision->ciudad = $datos->ciudad;
            $remision->id_conductor = null;
            $remision->id_placa = null;
            $remision->sello_seguridad = null;
            $remision->observaciones = null;
            $remision->valor = null;
            $remision->estado = $datos->estado;
            $remision->direccion = $datos->direccion;
            $remision->id_usuario_crea = $userId;
            $remision->id_usuario_modifica = $userId;
            $remision->created_at = date('Y-m-d H:i:s');
            $remision->updated_at = date('Y-m-d H:i:s');
            $remision->save();

            foreach ($datos->remisiones_lines as $item) {
                $linea = new remisiones_lines();
                $linea->id_remision = $remision->id;
                $linea->id_orden_produccion = $item->id;
                $linea->descripcion = $item->descripcion;
                $linea->cantidad = $item->cantidad; // o $item->cantidad si corresponde
                $linea->observacion = $item->observacion ?? null;
                $linea->estado = 1; //El estado que toma es En Planta
                $remision->id_usuario_crea = $userId;
                $remision->id_usuario_modifica = $userId;
                $linea->created_at = date('Y-m-d H:i:s');
                $linea->updated_at = date('Y-m-d H:i:s');
                $linea->save();
                //Acá busco en la tabla OPD para actualizar la cantidad a medida de la cantidad que viene en los lines
                // $orden_produccion_despacho = ordenes_produccion_despachos::where('id_orden_produccion', $item->id)->first(); //SI no existe?
                // $cantidad_opd = $orden_produccion_despacho->cantidad;
                // $orden_produccion_despacho->cantidad = $cantidad_opd + $item->cantidad;
                // $orden_produccion_despacho->save();
            }
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se guardó el registro correctamente", "tipo"=>"success", "id_remision" => $remision->id
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"No se guardó el registro correctamente", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Mostrar(){
        $datos = json_decode($_POST['data']);
        try {
            // $usuarios = User::find($datos->id);
            $remision = DB::table('remisiones')
                        ->leftJoin('transportadoras', 'remisiones.id_transportadora', 'transportadoras.id')
                        ->leftJoin('conductores', 'remisiones.id_conductor', 'conductores.id')
                        ->leftJoin('vehiculos', 'remisiones.id_placa', 'vehiculos.id')
                        ->leftJoin('contratos', 'remisiones.id_contrato', 'contratos.id')
                        ->leftJoin('obras', 'contratos.idObra', 'obras.id')
                        ->select('remisiones.*', 'transportadoras.descripcion as transportadora', 'conductores.nombre as nombre_conductor',
                        'conductores.apellido as apellido_conductor', 'vehiculos.descripcion as placa', 'obras.nombre as nombre_obra', 'contratos.consecutivo as consecutivo',
                        'contratos.nombreCliente as nombre_cliente')
                        ->where('remisiones.id', '=', $datos->id)
                        ->first();
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"La respuesta ha sido correcta", "tipo"=>"success", "remision" => $remision
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"La respuesta NO ha sido correcta", "tipo"=>"error", "remision" => $remision
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarContratosRemisiones(){
        try {
            $contratos = DB::table('contratos')->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listaron Contratos de manera correcta", "Tipo"=> "success", "contratos" => $contratos
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        // dd($datos);
        try {
            // $orden_produccion = ordenes_produccion_radicados::where('orden_produccion', $datos->remisiones_lines->)->first();

            $remision = remisiones::find($datos->id);
            $remision->codigo = $datos->codigo;
            $remision->id_contrato = $datos->id_contrato;
            $remision->id_transportadora = $datos->id_transportadora;
            $remision->fecha = $datos->fecha;
            $remision->ciudad = $datos->ciudad_obra;
            $remision->id_conductor = $datos->id_conductor;
            $remision->id_placa = $datos->id_vehiculo;
            $remision->sello_seguridad = $datos->sello_seguridad;
            $remision->observaciones = $datos->observaciones;
            $remision->valor = $datos->valor;
            $remision->estado = $datos->estado;
            $remision->direccion = $datos->direccion_obra;
            $remision->id_usuario_modifica = $userId;
            $remision->updated_at = date('Y-m-d H:i:s');
            $remision->save();
            //Actualiza estado del line
            foreach($datos->remisiones_lines as $item){
                $remision_line = remisiones_lines::find($item->id);
                $remision_line->estado = 2;
                $remision_line->save();
            }
            //Crea registro en ordens_produccion_despacho
            foreach ($datos->remisiones_lines as $item) {
                // Buscar si ya existe un despacho con ese id_orden_produccion
                $orden_produccion_despacho = ordenes_produccion_despachos::where('id_orden_produccion', $item->id_orden_produccion)->first();
            
                if ($orden_produccion_despacho) {
                    // Ya existe, actualizar campos necesarios
                    $orden_produccion_despacho->cantidad = $item->cantidad;
                    $orden_produccion_despacho->fecha = $datos->fecha;
                    $orden_produccion_despacho->id_usuario_modifica = $userId;
                    $orden_produccion_despacho->updated_at = date('Y-m-d H:i:s');
                } else {
                    // No existe, crear nuevo
                    $orden_produccion_despacho = new ordenes_produccion_despachos();
                    $orden_produccion_despacho->id_orden_produccion = $item->id_orden_produccion;
                    $orden_produccion_despacho->fecha = $datos->fecha;
                    $orden_produccion_despacho->numero_remision = null;
                    $orden_produccion_despacho->cantidad = $item->cantidad;
                    $orden_produccion_despacho->observaciones = null;
                    $orden_produccion_despacho->estado = 1;
                    $orden_produccion_despacho->multiple = null;
                    $orden_produccion_despacho->id_usuario_crea = $userId;
                    $orden_produccion_despacho->id_usuario_modifica = $userId;
                    $orden_produccion_despacho->created_at = date('Y-m-d H:i:s');
                    $orden_produccion_despacho->updated_at = date('Y-m-d H:i:s');
                }
                $orden_produccion_despacho->save();
            }
            
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se ha actualizado correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"No se ha actualizado correctamente", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarRemisionesLines(){
        $datos = json_decode($_POST['data']);
        try {
            $remisiones_lines = DB::table('remisiones_lines')
                        ->leftJoin('ordenes_produccion_radicados', 'remisiones_lines.id_orden_produccion', 'ordenes_produccion_radicados.id')
                        ->where('remisiones_lines.id_remision', $datos->id_remision)
                        ->select('remisiones_lines.id', 'remisiones_lines.descripcion', 'remisiones_lines.cantidad', 'remisiones_lines.observacion', 'remisiones_lines.estado', 'ordenes_produccion_radicados.orden_produccion as orden_produccion',
                        'remisiones_lines.id_orden_produccion')
                        ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listaron Remisiones Lines de manera correcta", "Tipo"=> "success", "remisiones_lines" => $remisiones_lines
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function EliminarRemisionLine(){
        $datos = json_decode($_POST['data']);
        try {
            $remision_line = remisiones_lines::find($datos->id);
            $remision_line->delete();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se eliminó de manera correcta", "Tipo"=> "success", "id_remision" => $remision_line->id_remision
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