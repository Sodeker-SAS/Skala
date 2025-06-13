<?php

namespace App\Http\Controllers;
use App\Models\obras;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class ObrasController extends Controller
{
    public function Listar() {

        $datos=json_decode($_POST['data']); 
        $obras="";
        $municipios="";
        $tiposIdentificacion="";
        try{ 



            $contratos=DB::table('contratos')
                    ->selectRaw('idObra,idCliente')
                    ->get();

            foreach ($contratos as $key) {
                $registro=obras::find($key->idObra);
                if ($registro) {
                    # code...
                    $idCliente=$key->idCliente;
                    $registro->idTercero=$idCliente;
                    $registro->save();
                }
            }

            $obras=DB::table('obras')
                ->selectRaw('obras.*,municipios.municipio,departamentos.departamento')
                ->leftJoin('municipios', 'municipios.id_municipio', '=', 'obras.idMunicipio')
                ->leftJoin('departamentos', 'departamentos.id_departamento', '=', 'municipios.departamento_id')
                ->where('obras.idTercero','=',$datos->idTercero)
                ->get();

            
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","obras"=>$obras]; 
        }catch(\Exception $e){
            // dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","obras"=>$obras]; 
        }
        return json_encode($mensaje);       
    }
    
    public function Eliminar(){

        $datos=json_decode($_POST['data']);
        try{
            $flight = obras::find($datos->id);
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

            $nombreUsuario = Auth::user()->name;
            $IdUsuarioCrea = Auth::user()->id;
            $fecha = date("Y-m-d");       
            
            if (!isset($datos -> nombre_lugar_exterior)) {
                $datos -> nombre_lugar_exterior=null;
            }
            obras::create([               
                'nombre'=> $datos->nombre,
                'direccion'=> $datos->direccion,
                'idMunicipio'=> $datos->idMunicipio,
                'idUsuarioCrea'=> $IdUsuarioCrea,
                'idTercero'=> $datos->idTercero,
                'fechaCrea'=> $fecha,
                'nombreContacto' => $datos -> nombreContacto,
                'correoContacto' => $datos -> correoContacto,
                'telefonoContacto' => $datos -> telefonoContacto,
                'nombre_lugar_exterior'=>$datos->nombre_lugar_exterior,
            ]);

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    public function Mostrar(){

        $datos=json_decode($_POST['data']);
        $obra="";

        try{
            $obra=obras::find($datos->id);                      
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","obra"=>$obra]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error","obra"=>$obra]; 
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){

        $datos=json_decode($_POST['data']);
        try{

            if (!isset($datos -> nombre_lugar_exterior)) {
                $datos -> nombre_lugar_exterior=null;
            }
            $obra=obras::find($datos->id); 
            $obra->nombre= $datos->nombre;
            $obra->direccion= $datos->direccion;
            $obra->idMunicipio= $datos->idMunicipio;      
            $obra->nombre_lugar_exterior=$datos->nombre_lugar_exterior;        
            $obra->save();             

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    public function GuardarObraProspecto(Request $request) {
        try {
            $datos = json_decode($request->data);

            $obra = new obras();
            $obra->nombre = $datos->nombre;
            $obra->direccion = $datos->direccion;
            $obra->idMunicipio = $datos->idCiudad;
            $obra->idTercero = $datos->idTercero;
            $obra->idUsuarioCrea = Auth::user()->id;
            $obra->fechaCrea = date('Y-m-d');
            $obra->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Obra creada correctamente',
                'obra' => $obra
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo crear la obra: ' . $th->getMessage()
            ]);
        }
    }
}
