<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Models\produccion_capacidades_historial;
use App\Models\produccion_lineas;

date_default_timezone_set('America/Bogota');

use Illuminate\Http\Request;

class ProduccionLineasController extends Controller
{
           /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('produccionLineas.index');
    }


    public function Listar() {
        $lineas="";
        try{
            $lineas =  produccion_lineas::get();
            $enUso = produccion_lineas::IdsEnUso($lineas->pluck('id')->all());
            foreach ($lineas as $linea) {
                $linea->en_uso = in_array($linea->id, $enUso);
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","produccionLineas"=>$lineas]; 
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","produccionLineas"=>$lineas]; 
        }
        return json_encode($mensaje);       
    }


    public function Eliminar(){
        $datos=json_decode($_POST['data']);
        try{
            // Una línea en uso solo se inactiva desde Capacidad instalada
            if (!empty(produccion_lineas::IdsEnUso([$datos->id]))) {
                return json_encode(["Titulo"=>"Alerta","Respuesta"=>"La línea está en uso en órdenes de producción, sistemas, familias o usuarios: no se puede eliminar.","Tipo"=>"warning"]);
            }
            $flight = produccion_lineas::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }


    public function Crear(){
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try{         
            $linea = produccion_lineas::create([
                'descripcion'=>$datos->descripcion,
                'id_usuario_crea'=>$idUsuarioCrea,
                'created_at'=>$fechaCrea,
                'updated_at'=>$fechaCrea                
            ]);               

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Throwable $th){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
            dd($th);
        }
        return json_encode($mensaje);
    }

    
    public function Mostrar(){
        $datos=json_decode($_POST['data']);
        $linea="";
        try{
            $linea=produccion_lineas::find($datos->id);                      
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","linea" => $linea]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error","linea" => $linea]; 
        }
        return json_encode($mensaje);
    }

    // Activa (1) o inactiva (0) la línea; queda en el historial de Capacidad instalada
    public function CambiarEstado(){
        $datos=json_decode($_POST['data']);
        if (!in_array((int) $datos->estado, [0, 1], true)) {
            return json_encode(["Titulo"=>"Alerta","Respuesta"=>"El estado no es válido.","Tipo"=>"warning"]);
        }
        try{
            $idUsuario=Auth::user()->id;
            $fecha=date('Y-m-d H:i:s');
            $linea=produccion_lineas::find($datos->id);
            if ((int) $linea->estado != (int) $datos->estado) {
                DB::transaction(function () use ($linea, $datos, $idUsuario, $fecha) {
                    $linea->estado=(int) $datos->estado;
                    $linea->id_usuario_modifica=$idUsuario;
                    $linea->updated_at=$fecha;
                    $linea->save();
                    produccion_capacidades_historial::Registrar([[
                        'tipo'=>'LINEA',
                        'id_registro'=>$linea->id,
                        'nombre'=>$linea->descripcion,
                        'accion'=>$linea->estado == 1 ? 'ACTIVAR' : 'INACTIVAR',
                        'campo'=>null,
                        'valor_anterior'=>null,
                        'valor_nuevo'=>null,
                    ]], $idUsuario, $fecha);
                });
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se ".($datos->estado == 1 ? "activó" : "inactivó")." la línea de manera correcta","Tipo"=>"success"];
        }catch(\Throwable $th){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        $datos=json_decode($_POST['data']);

        try{
            $idUsuario=Auth::user()->id;
            $linea=produccion_lineas::find($datos->id);  
            $linea->descripcion=$datos->descripcion;                            
            $linea->id_usuario_modifica=$idUsuario;                            
            $linea->save();             
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
}
