<?php
namespace App\Http\Controllers;
use App\Models\precios_instalaciones_categorias;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
class PreciosInstalacionesCategoriasController extends Controller
{
    //
    public function index()
    {
        return view('precios_instalaciones_categorias.index');
    }
    public function Listar() {
        $precios_instalaciones_categorias="";
        try{
            $precios_instalaciones_categorias =  precios_instalaciones_categorias::get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","precios_instalaciones_categorias"=>$precios_instalaciones_categorias]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","precios_instalaciones_categorias"=>$precios_instalaciones_categorias]; 
        }
        return json_encode($mensaje);       
    }
    public function Eliminar(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = precios_instalaciones_categorias::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function Crear(){
        $datos=json_decode($_POST['data']);
        try{     
            
            $id_usuario=Auth::user()->id;
            $precio_instalaciones_categorias = precios_instalaciones_categorias::create([
                'descripcion'=>$datos->descripcion,
                'id_usuario_crea'=>$id_usuario,                
            ]);               
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function Mostrar(){
        $datos=json_decode($_POST['data']);
        $precio_instalaciones_categorias="";
        try{
            $precio_instalaciones_categorias=precios_instalaciones_categorias::find($datos->id);                      
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","precio_instalaciones_categorias" => $precio_instalaciones_categorias]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error","precio_instalaciones_categorias" => $precio_instalaciones_categorias]; 
        }
        return json_encode($mensaje);
    }
    public function Actualizar(){
        $datos=json_decode($_POST['data']);
        try{
            $id_usuario=Auth::user()->id;
            $precio_instalaciones_categorias=precios_instalaciones_categorias::find($datos->id);  
            $precio_instalaciones_categorias->descripcion=$datos->descripcion;     
            $precio_instalaciones_categorias->id_usuario_modifica=$id_usuario;                       
            $precio_instalaciones_categorias->save();             
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
}
