<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\clasificacion_cotizaciones;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

date_default_timezone_set('America/Bogota');

class ClasificacionCotizacionController extends Controller
{
    public function Listar(){
        $clasificaciones_cotizaciones = [];
        try{
            $clasificaciones_cotizaciones = DB::table('clasificacion_cotizaciones')->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "clasificaciones_cotizaciones" => $clasificaciones_cotizaciones
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal contacte con al administrador del sistema.", "Tipo" => "error", "clasificaciones_cotizaciones" => $clasificaciones_cotizaciones
            ];
        }
        return json_encode($mensaje);
    }
}
