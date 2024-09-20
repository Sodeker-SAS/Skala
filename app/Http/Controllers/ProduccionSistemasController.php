<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\produccion_sistemas;
use App\Models\produccion_lineas;

date_default_timezone_set('America/Bogota');


class ProduccionSistemasController extends Controller
{
                /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('produccionSistemas.index');
    }


    public function Listar() {
        $sistemas="";
        $lineas="";
        try{

            $sistemas =  DB::table('produccion_sistemas')
            // ->select('users.*')
            ->selectRaw('produccion_sistemas.*, produccion_lineas.descripcion as nombreLinea')
            ->join('produccion_lineas', 'produccion_lineas.id', '=', 'produccion_sistemas.id_produccion_linea')
            ->get();
        // $zonas=DB::
            $lineas= produccion_lineas::get();
            // $familias =  produccion_familias::get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","produccionSistemas"=>$sistemas, "lineas"=>$lineas]; 
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","produccionSistemas"=>$sistemas, "lineas"=>$lineas]; 
        }
        return json_encode($mensaje);       
    }


    public function Eliminar(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = produccion_sistemas::find($datos->id);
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
            $sistema = produccion_sistemas::create([
                'descripcion'=>$datos->descripcion,
                'id_usuario_crea'=>$idUsuarioCrea,
                'created_at'=>$fechaCrea,
                'updated_at'=>$fechaCrea,
                'id_produccion_linea'=>$datos->id_produccion_linea,         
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
        $sistema="";
        try{
            $sistema=produccion_sistemas::find($datos->id);                      
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","sistema" => $sistema]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error","sistema" => $sistema]; 
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        $datos=json_decode($_POST['data']);

        try{
            $idUsuario=Auth::user()->id;
            $sistema=produccion_sistemas::find($datos->id);  
            $sistema->descripcion=$datos->descripcion;                            
            $sistema->id_usuario_modifica=$idUsuario;  
            $sistema->id_produccion_linea=$datos->id_produccion_linea;                       
            $sistema->save();             
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
}
