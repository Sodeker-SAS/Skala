<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


use App\Models\produccion_familias;
use App\Models\produccion_lineas;

date_default_timezone_set('America/Bogota');

class ProduccionFamiliasController extends Controller
{
               /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('produccionFamilias.index');
    }


    public function Listar() {
        $familias="";
        $lineas="";
        try{

            $familias =  DB::table('produccion_familias')
            // ->select('users.*')
            ->selectRaw('produccion_familias.*, produccion_lineas.descripcion as nombreLinea')
            ->join('produccion_lineas', 'produccion_lineas.id', '=', 'produccion_familias.id_produccion_linea')
            ->get();
        // $zonas=DB::
            $lineas= produccion_lineas::get();
            // $familias =  produccion_familias::get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","produccionFamilias"=>$familias, "lineas"=>$lineas]; 
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","produccionFamilias"=>$familias, "lineas"=>$lineas]; 
        }
        return json_encode($mensaje);       
    }


    public function Eliminar(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = produccion_familias::find($datos->id);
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
            $familia = produccion_familias::create([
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
        $familia="";
        try{
            $familia=produccion_familias::find($datos->id);                      
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","familia" => $familia]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error","familia" => $familia]; 
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        $datos=json_decode($_POST['data']);

        try{
            $idUsuario=Auth::user()->id;
            $familia=produccion_familias::find($datos->id);  
            $familia->descripcion=$datos->descripcion;                            
            $familia->id_usuario_modifica=$idUsuario;  
            $familia->id_produccion_linea=$datos->id_produccion_linea;                       
            $familia->save();             
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
}
