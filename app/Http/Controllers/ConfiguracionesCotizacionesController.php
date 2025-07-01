<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\configiuraciones_cotizaciones;

class ConfiguracionesCotizacionesController extends Controller
{
    public function index()
    {
        // Aquí puedes implementar la lógica para mostrar las configuraciones de cotizaciones
        return view('configuraciones_cotizaciones.index');
    }
    public function Listar(){
        $datos = json_decode($_POST['data']);
        $configuraciones_cotizaciones = [];
        try {
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "configuraciones_cotizaciones" => $configuraciones_cotizaciones
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "configuraciones_cotizaciones" => $configuraciones_cotizaciones
            ];
        }
        return json_encode($mensaje);
    }
}
