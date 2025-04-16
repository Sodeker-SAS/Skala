<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\Notificaciones;

class NotificacionesController extends Controller
{

    public function NuevaNotificacion( Request $request ) {

        try {
            $datos = json_decode(request('data'));
    
            $tipo = $datos->tipo;
            $titulo = $datos->titulo;
            $mensaje = $datos->mensaje; 
            $modulo = $datos->modulo;
            $destinatarios = $datos->destinatarios;
            $id_registro = $datos->idRegistro;
    
            foreach ($destinatarios as $destinatario) {
    
                $user = User::where('email', $destinatario)->first();

                if ($user) {
                    $user->notify(new Notificaciones(
                        $tipo,
                        $titulo,
                        $mensaje,
                        $modulo,
                        $id_registro
                    ));
                }

            };
    
            return response()->json([
                'status' => 'success',
                'message' => 'Notificación enviada correctamente'
            ]);
            
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al enviar la notificación',
                'error' => $th->getMessage()
            ]);
        }
    }

    public function ObtenerNotificacionesUsuario( Request $request ) {
        $datos = json_decode(request('data'));
        try {
            $tipo = $datos->tipo;

            if ($tipo == "all") {
                $notificaciones = auth()->user()->notifications;
            } else if ($tipo == "leidas") {
                $notificaciones = auth()->user()->notifications->where('read_at', '!=', null);
            } else if ($tipo == "no_leidas") {
                $notificaciones = auth()->user()->notifications->where('read_at', null);
            } else if ($tipo == "tipo") {
                $notificaciones = auth()->user()->notifications->where('type', 'App\Notifications\Notificaciones');
            }

        } catch (\Throwable $th) {
            
        }
    }


}
