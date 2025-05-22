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
    
    public function Listar(){
        $datos = json_decode($_POST['data']);
        $tipoUser = Auth::user()->roles->first()->id;
        try {
            $radicado = DB::table('radicaciones')->where('consecutivo', $datos->consecutivo_radicado)->first();
            // dd($radicado);
            $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')->where('id_radicado', $radicado->id)->get();
            // dd($ordenes_produccion_radicados);
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listo control corte de manera correcta", "Tipo"=> "success", "ordenes_produccion_radicados" => $ordenes_produccion_radicados,
                "tipoUser" => $tipoUser];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
}