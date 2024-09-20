<?php

namespace App\Http\Controllers;
use App\Models\productos_arketipos;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
//imports excel
use App\Imports\ProductosArketiposImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ProductosArketiposController extends Controller
{
    public function index()
    {
        return view('productos_arketipos.index');
    }
    public function Listar()
    {
        $listaProductos = "";
        $datos = json_decode($_POST['data']);
        try {
            // $listaProductos =  productos::all();



            $contador=100;    
            
            if ($datos->contador!=0) {
                $contador=$datos->contador;
            }

        
            $countRecord= productos_arketipos::count();    
            // dd($countRecord);



            $listaProductos=DB::table('productos_arketipos')
                            ->selectRaw('id,codigo,valor,decimales,nombre')
                            // ->limit($contador)
                            ->orderBy('id','Desc')
                            ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success", "listaProductos" => $listaProductos,"countRecord"=> $countRecord];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "listaProductos" => $listaProductos,"countRecord"=> $countRecord];
        }
        return json_encode($mensaje);
    }
    public function Guardar()
    {
        $datos = json_decode($_POST['data']);
        //imprime los datos que llegan.
        // dd($datos);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('');
        try {
            if ($datos -> decimales=="" || $datos -> decimales=="undefined" || $datos -> decimales==null ) {
                $datos -> decimales='00';
            }
            if (intval($datos -> decimales)==0) {
                $datos -> decimales='00';
            }
            if (intval($datos -> decimales) > 99) {
                $datos -> decimales='99';
            }
            //es el modelo porque se inserta por eloquent
            $listaProductos = productos_arketipos::create([
                'descripcion' => $datos -> descripcion,
                'nombre' => $datos -> nombre,
                'codigo' => $datos -> codigo,
                'valor' => $datos -> valor,
                // 'decimales' => $datos -> decimales,
                'idUsuarioCrea' => $idUsuarioCrea,
                'fechaCrea' => $fechaCrea,
                'categoria' => $datos->categoria,
                'largo'=> $datos->largo,
                'ancho'=> $datos->ancho,
                'alto' => $datos->alto,     
            ]);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "El registro se guardó correctamente", "Tipo" => "success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function Eliminar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $productos = productos_arketipos::find($datos->id);
            $productos->delete();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se eliminó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function Mostrar()
    {
        $datos = json_decode($_POST['data']);
        $productos = "";
        try {
            $productos = productos_arketipos::find($datos->id);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success", "productos" => $productos];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta", "Tipo" => "error", "productos" => $productos];
        }
        return json_encode($mensaje);
    }
    public function Actualizar()
    {
        $datos = json_decode($_POST['data']);
        try {
            if ($datos -> decimales=="" || $datos -> decimales=="undefined" || $datos -> decimales==null ) {
                $datos -> decimales='00';
            }
            if (intval($datos -> decimales)==0) {
                $datos -> decimales='00';
            }
            if (intval($datos -> decimales) > 99) {
                $datos -> decimales='99';
            }
            $productos = productos_arketipos::find($datos->id);
            $productos -> descripcion = $datos -> descripcion;
            $productos -> nombre = $datos -> nombre;
            $productos -> codigo = $datos -> codigo;
            $productos -> valor = $datos -> valor;
            $productos ->categoria = $datos->categoria;
            $productos ->largo= $datos->largo;
            $productos ->ancho= $datos->ancho;
            $productos ->alto = $datos->alto;  
            // $productos -> decimales = $datos -> decimales;
            $productos -> save();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se actualizó el registro de manera correcta", "Tipo" => "error"];
        }
        return json_encode($mensaje);
        //para imprimir de en la consola en network
        //dd($datos); 
    }
    // public function GenerarPago()
    // {
    // }


    public function importProductos(Request $request) 
    {

        try {
            $archivoExcel=request()->file('fileDato');           
               
            Excel::import(new ProductosArketiposImport, $archivoExcel);
            
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se cargaron los registros de manera correcta", "Tipo" => "success"];

        } catch (\Throwable $th) {
          
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con el adminstrador, L127", "Tipo" => "error"];

        }
        return json_encode($mensaje);
        
        
    }
}
