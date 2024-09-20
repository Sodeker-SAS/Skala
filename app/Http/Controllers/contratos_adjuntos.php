<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class contratos_adjuntos extends Controller
{
    public function Listar() {
        $contratos="";
        try{
            $contratos =  contratos::get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","contratos"=>$contratos]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","contratos"=>$contratos]; 
        }
        return json_encode($mensaje);       
    }


    public function Eliminar(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = contratos::find($datos->id);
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
            $contrato = contratos::create([
                'name' => $datos->name,
                'description'=>$datos->descripcion                
            ]);               
                       

             $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success"]; 
           }catch(\Exception $e){
               $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
           }
        return json_encode($mensaje);
    }

    
    public function Mostrar(){
        $datos=json_decode($_POST['data']);
        $contrato="";
        try{
               $contrato=contratos::find($datos->id);                      
               $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","contrato"=>$contrato]; 
           }catch(\Exception $e){
               $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error","contrato"=>$contrato]; 
           }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        $datos=json_decode($_POST['data']);
        try{
                $contrato=contratos::find($datos->id);  
                $contrato->name=$datos->name; 
                $contrato->description=$datos->descripcion;                            
                $contrato->save();             
               $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"]; 
           }catch(\Exception $e){
               $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"]; 
           }
        return json_encode($mensaje);
        //para imprimir de en la consola en network
        //dd($datos); 
    }
}
