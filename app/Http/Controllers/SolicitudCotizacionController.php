<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\solicitudes_cotizaciones;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Normalizer;

use App\Models\solicitudes_cotizaciones_adjuntos;
use App\Models\cotizaciones;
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
            $query = DB::table('solicitudes_cotizaciones')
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
                        ->selectRaw('EXISTS(SELECT 1 FROM cotizaciones c WHERE c.id_solicitud_cotizacion = solicitudes_cotizaciones.id AND c.estado != 5) as tiene_cotizacion');

            $puedeVerTodo = Auth::user()->roles()->whereIn('roles.id', [1, 14])->exists();
            if (!$puedeVerTodo) {
                $query->where('solicitudes_cotizaciones.id_presupuestador', Auth::user()->id);
            }

            $solicitudes_cotizaciones = $query->get();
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
        // $tipoUser = Auth::user()->roles->first()->id;
        $datos = json_decode($_POST['data']);
        $tipoUser = Auth::user()->roles->first()->name;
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

            $adjuntos = DB::table('solicitudes_cotizaciones_adjuntos')
                        ->where('solicitudes_cotizaciones_adjuntos.id_solicitud', '=', $solicitud->id)
                        ->get();

            // Cotización ya asociada a esta solicitud (se excluyen las anuladas -> estado 5)
            $cotizacion_asociada = DB::table('cotizaciones')
                        ->where('id_solicitud_cotizacion', $solicitud->id)
                        ->where('estado', '!=', 5)
                        ->select('id', 'codigo')
                        ->orderBy('id', 'desc')
                        ->first();

            // Crear un array para los adjuntos con sus extensiones
            $adjuntos_resultado = [];
            foreach ($adjuntos as $adjunto) {
                $extension = $adjunto->extension;
                $adjuntos_resultado[] = [
                    "id_registro" => $adjunto->id,
                    "nombre_adjunto" => $adjunto->nombre,
                    "url_adjunto" => $adjunto->url,
                    "extension" => $extension,
                    "tipo" => $adjunto->tipo,
                ];
            }
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"La respuesta ha sido correcta", "tipo"=>"success", "solicitud" => $solicitud, "adjuntos" => $adjuntos_resultado, "tipo_user" => $tipoUser, "cotizacion_asociada" => $cotizacion_asociada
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

    public function ListarPresupuestadores(){
        $presupuestadores = [];
        try{
            $presupuestadores = DB::table('users')
                                ->leftJoin('role_user', 'users.id', 'role_user.user_id')
                                ->where('role_user.role_id', '=', 17)
                                ->select('users.*')
                                ->get();
            // dd($presupuestadores);
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "presupuestadores" => $presupuestadores
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal contacte con al administrador del sistema.", "Tipo" => "error", "presupuestadores" => $presupuestadores
            ];
        }
        return json_encode($mensaje);
    }

    public function AsignarPresupuestador(){
        $datos = json_decode($_POST['data']);
        $mensaje = []; // Inicializa la variable $mensaje para evitar el error de variable indefinida
        try{
            DB::transaction(function() use ($datos, &$mensaje) { // Pasamos $mensaje por referencia
                $presupuestador = DB::table('users')->where('id', $datos->id_presupuestador)->select('users.*')->first();
                $solicitud = solicitudes_cotizaciones::find($datos->id);
                $solicitud->id_presupuestador = $datos->id_presupuestador;
                $solicitud->fecha_asignacion_presupuestador = now();
                $solicitud->estado_presupuesto = 1; //En Presupuesto
                $solicitud->estado = 1;
                $solicitud->save();

                // Asigna el mensaje dentro de la transacción
                $mensaje = [
                    "Titulo" => "Éxito",
                    "Respuesta" => "Se asignó presupuestador correctamente",
                    "Tipo" => "success",
                    "presupuestador" => $presupuestador,
                    "solicitud" => $solicitud
                ];
            });
        } catch(\Exception $e){
            dd($e);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contacte con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ActualizarEstado(){
        $datos = json_decode($_POST['data']);
        try{
            $solicitud = solicitudes_cotizaciones::find($datos->id);
            $solicitud->estado_presupuesto = $datos->estado_presupuesto;
            $solicitud->save();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Estado actualizado correctamente", "Tipo" => "success"
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal contacte con al administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function SubirAdjuntoCotizacion(Request $request) {
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        $string = $request->data;
        $datos = json_decode($string);
        $idUsuarioCrea = Auth::user()->id;
        $tipoUser = Auth::user()->roles->first()->name;
        try {
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $nombreCompletoArchivo = $file->getClientOriginalName();
                    $nombreArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                    $nombreArchivo= $this->quitarAcentos($nombreArchivo);
                    $extension = $file->getClientOriginalExtension();
                    $tamañoEnBytes = $file->getSize();
                    $tamanoEnMegas = $tamañoEnBytes / 1048576;
                    $nombreAlmacenado = str_replace(' ', '_', $nombreArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                    // Almacenar en el sistema de archivos (puedes cambiar 'documentos' por tu directorio deseado)
                    $file->storeAs('documentos/cotizaciones', $nombreAlmacenado);
                    $parteUrl = $hostWithProtocol . '/storage/documentos/cotizaciones/';
                    $fecha = date('Y-m-d');
                    // dd($nombreAlmacenado, $parteUrl . $nombreAlmacenado, $extension, $tamanoEnMegas);
                    $registroAdjunto = solicitudes_cotizaciones_adjuntos::create([
                        'id_solicitud' => $datos->id_solicitud,
                        'nombre' => $nombreAlmacenado,
                        'url' => $parteUrl . $nombreAlmacenado,
                        'extension' => $extension,
                        'tamanomb' => $tamanoEnMegas,
                        'tipo' => 2,
                        'id_usuario_crea' => $idUsuarioCrea,
                        'id_usuario_modifica' => $idUsuarioCrea,
                        'created_at' => $fecha,
                        'updated_at' => $fecha,
                    ]);
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el adjunto de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            // dd($e);
        }
        return json_encode($mensaje);
    }

    public function quitarAcentos($texto) {
        // Normalizar el texto para asegurarse de que los caracteres estén en su forma canónica
        $texto = Normalizer::normalize($texto, Normalizer::FORM_C);
        $acentos = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'ñ' => 'n', 'Ñ' => 'N', '#' => '', ' ' => '_'
        ];
        return strtr($texto, $acentos);
    }

    public function GuardarCodigoCotizacion(){
        $datos = json_decode($_POST['data']);
        try{
            $solicitud = solicitudes_cotizaciones::find($datos->id);
            $solicitud->codigo_cotizacion = $datos->codigo_cotizacion;
            $solicitud->save();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Código de cotización guardado correctamente", "Tipo" => "success"
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal contacte con al administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarSolicitudesAsociadas(){
        $userId = Auth::user()->id;
        $solicitudes = [];
        try{
            $solicitudes = DB::table('solicitudes_cotizaciones')
                                ->leftJoin('obras', 'solicitudes_cotizaciones.id_obra', 'obras.id')
                                ->where('solicitudes_cotizaciones.id_presupuestador', '=', $userId)
                                ->select('solicitudes_cotizaciones.*', 'obras.nombre as nombre_obra')
                                ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "solicitudes" => $solicitudes
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal contacte con al administrador del sistema.", "Tipo" => "error", "solicitudes" => $solicitudes
            ];
        }
        return json_encode($mensaje);
    }

    public function ActualizarCodigoSolicitudCotizacion(){
        $datos = json_decode($_POST['data']);
        $idSolicitud = $datos->idSolicitud ?? $datos->idSolicitudAnterior;
        try{
            $cotizacion = cotizaciones::where('id', $datos->idCotizacion)->first();
            $cotizacion->id_solicitud_cotizacion = $datos->idSolicitud ?? null;
            $cotizacion->save();

            $solicitud = solicitudes_cotizaciones::find($idSolicitud);
            $solicitud->codigo_cotizacion = $datos->codigoCotizacion ?? null;
            $solicitud->save();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Código de solicitud de cotización guardado correctamente", "Tipo" => "success"
            ];
        }catch(\Exception $e){
            // dd($e);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal contacte con al administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
}
