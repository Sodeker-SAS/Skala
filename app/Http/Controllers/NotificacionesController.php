<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\Notificaciones;
use Illuminate\Support\Facades\Auth;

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

    public function ObtenerNotificacionesUsuario(Request $request) {
        try {
            $datos = json_decode(request('data'));
            $tipo = $datos->tipo;

            $user = Auth::user();

            $notificacionesQuery = $user->notifications()
                ->orderByRaw('CASE WHEN read_at IS NULL THEN 0 ELSE 1 END')
                ->orderBy('created_at', 'desc');

            if ($tipo != 'todo') {
                $notificacionesQuery->where('data->tipo', $tipo);
            }

            $notificaciones = $notificacionesQuery->get();

            // Contar cuántas no están leídas, según el tipo (o todas si es "todo")
            $cantidadNoLeidas = $notificaciones->whereNull('read_at')->count();

            // Formatear solo los campos deseados
            $notificaciones = $notificaciones->map(function ($noti) {
                return [
                    'id'             => $noti->id,
                    'created_at'     => $noti->created_at,
                    'data'           => $noti->data,
                    'read_at'        => $noti->read_at,
                    'notifiable_id'  => $noti->notifiable_id,
                ];
            });

            return response()->json([
                'status' => 'success',
                'notificaciones' => $notificaciones,
                'cantidad_no_leidas' => $cantidadNoLeidas,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener las notificaciones',
                'error' => $th->getMessage(),
            ]);
        }
    }




    public function ObtenerCantidadNotificaciones() {
        try {
            $user = Auth::user();
            $notificaciones = $user->notifications()->where('read_at', null)->count();

            return response()->json([
                'status' => 'success',
                'cantidad' => $notificaciones,
                'user_id' => $user->id,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener la cantidad de notificaciones',
                'error' => $th->getMessage()
            ]);
        }
    }

    public function MarcarNotificacionLeida(Request $request) {
        try {
            $datos = json_decode(request('data'));

            $id = $datos->id;

            $user = Auth::user();
            $notificacion = $user->notifications()->where('id', $id)->first();
            if ($notificacion) {
                $notificacion->markAsRead();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Notificación marcada como leída',
                    'notificacion' => $notificacion
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Notificación no encontrada'
                ]);
            }

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al marcar la notificación como leída',
                'error' => $th->getMessage()
            ]);
        }
    }


}
