<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\precios_instalaciones_unidades_medidas;

date_default_timezone_set('America/Bogota');

class preciosInstalacionesUnidadesMedidasController extends Controller
{

        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('preciosInstalacionesUnidades.index');
    }


    public function Listar() {
        $precios="";
        try{
            $precios =  precios_instalaciones_unidades_medidas::get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","preciosUnidades"=>$precios];
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","preciosUnidadesx"=>$Precios]; 
        }
        return json_encode($mensaje);
    }


    public function Eliminar(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = precios_instalaciones_unidades_medidas::find($datos->id);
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
            $precio = precios_instalaciones_unidades_medidas::create([
                'descripcion'=>$datos->descripcion,
                'id_usuario_crea'=>$idUsuarioCrea,
                'id_usuario_modifica'=>$idUsuarioCrea,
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
        $precio="";
        try{
            $precio=precios_instalaciones_unidades_medidas::find($datos->id);                      
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","precio" => $precio]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error","precio" => $precio]; 
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        $datos=json_decode($_POST['data']);
        try{
            $precio=precios_instalaciones_unidades_medidas::find($datos->id);  
            $precio->descripcion=$datos->descripcion;                            
            $precio->save();             
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
}
