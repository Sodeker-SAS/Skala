<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\solicitudes_cotizaciones;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

date_default_timezone_set('America/Bogota');

class SolicitudCotizacionController extends Controller
{
    public function index()
    {
        return view('solicitudes_cotizaciones.index');
    }

    public function Listar() {
        $solicitudes_cotizaciones = [];
        try{
            $solicitudes_cotizaciones = DB::table('solicitudes_cotizaciones')
                                        ->leftJoin('obras', 'solicitudes_cotizaciones.id_obra', 'obras.id')
                                        ->leftJoin('users', 'solicitudes_cotizaciones.id_presupuestador', 'users.id')
                                        ->leftJoin('users as u', 'solicitudes_cotizaciones.id_usuario_crea', 'u.id')
                                        ->leftJoin('terceros', 'solicitudes_cotizaciones.id_tercero', 'terceros.id')
                                        ->select(
                                            'solicitudes_cotizaciones.*',
                                            'obras.nombre as obra',
                                            'users.name as presupuestador',
                                            'u.name as asesor',
                                            'terceros.nombres as tercero',
                                        )
                                        ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "solicitudes_cotizaciones" => $solicitudes_cotizaciones
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal contacte con al administrador del sistema.", "Tipo" => "error", "solicitudes_cotizaciones" => $solicitudes_cotizaciones
            ];
        }
        return json_encode($mensaje);
    }

    public function Mostrar(){
        $datos = json_decode($_POST['data']);
        $tipoUser = Auth::user()->roles->first()->id;
        try {
            $solicitud = DB::table('solicitudes_cotizaciones')
                        ->leftJoin('obras', 'solicitudes_cotizaciones.id_obra', 'obras.id')
                        ->leftJoin('users', 'solicitudes_cotizaciones.id_presupuestador', 'users.id')
                        ->leftJoin('users as u', 'solicitudes_cotizaciones.id_usuario_crea', 'u.id')
                        ->leftJoin('terceros', 'solicitudes_cotizaciones.id_tercero', 'terceros.id')
                        ->select(
                            'solicitudes_cotizaciones.*',
                            'obras.nombre as obra',
                            'users.name as presupuestador',
                            'u.name as asesor',
                            'terceros.nombres as tercero',
                        )
                        ->where('solicitudes_cotizaciones.id', $datos->id)
                        ->first();

            // $extension = $this->obtenerExtension($solicitud->nombre_adjunto);
            $adjuntos = [];
            // if ($solicitud->nombre_adjunto && $solicitud->url_adjunto) {
            //     $adjuntos[] = [
            //         "id_registro" => $solicitud->id,
            //         "nombre_adjunto" => $solicitud->nombre_adjunto,
            //         "url_adjunto" => $solicitud->url_adjunto,
            //         "extension" => $extension,
            //     ];
            // }
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"La respuesta ha sido correcta", "tipo"=>"success", "solicitud" => $solicitud, "adjuntos" => $adjuntos, "tipo_user" => $tipoUser
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"La respuesta NO ha sido correcta", "tipo"=>"error", "solicitud" => $solicitud
            ];
        }
        return json_encode($mensaje);
    }

    public function obtenerExtension($nombreArchivo) {
        $extension = pathinfo($nombreArchivo, PATHINFO_EXTENSION);
        return strtolower($extension);
    }
}
