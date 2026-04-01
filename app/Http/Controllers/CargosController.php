<?php

namespace App\Http\Controllers;

use App\Models\cargo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

date_default_timezone_set('America/Bogota');

class CargosController extends Controller
{
    public function index()
    {
        return view('cargos.index');
    }

    public function Listar()
    {
        $cargos = [];
        try {
            $cargos = DB::table('cargos')
                ->select(
                    'cargos.*',
                    DB::raw('(SELECT COUNT(1) FROM personales WHERE personales.id_cargo = cargos.id) as num_personas')
                )
                ->orderBy('cargos.descripcion')
                ->get();
            $mensaje = [
                'titulo' => 'Éxito',
                'mensaje' => 'Se listó correctamente',
                'tipo' => 'success',
                'cargos' => $cargos,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                'titulo' => 'Error',
                'mensaje' => 'No se listó correctamente',
                'tipo' => 'error',
                'cargos' => $cargos,
            ];
        }

        return json_encode($mensaje);
    }

    public function Guardar()
    {
        $datos = json_decode($_POST['data']);
        $userId = Auth::id();
        try {
            $desc = trim($datos->descripcion ?? '');
            if ($desc === '') {
                return json_encode([
                    'titulo' => 'Alerta',
                    'mensaje' => 'Ingrese la descripción del cargo.',
                    'tipo' => 'warning',
                ]);
            }
            $existe = cargo::whereRaw('LOWER(descripcion) = ?', [mb_strtolower($desc)])->exists();
            if ($existe) {
                return json_encode([
                    'titulo' => 'Alerta',
                    'mensaje' => 'Ya existe un cargo con esta descripción.',
                    'tipo' => 'warning',
                ]);
            }
            $cargo = new cargo();
            $cargo->descripcion = $desc ?? null;
            $cargo->estado = $datos->estado ?? null;
            $cargo->id_usuario_crea = $userId;
            $cargo->id_usuario_modifica = $userId;
            $cargo->created_at = date('Y-m-d H:i:s');
            $cargo->updated_at = date('Y-m-d H:i:s');
            $cargo->save();
            $mensaje = [
                'titulo' => 'Éxito',
                'mensaje' => 'Se guardó el registro correctamente',
                'tipo' => 'success',
                'id_cargo' => $cargo->id,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                'titulo' => 'Error',
                'mensaje' => 'No se guardó el registro correctamente',
                'tipo' => 'error',
            ];
        }

        return json_encode($mensaje);
    }

    public function Mostrar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $cargo = cargo::find($datos->id);
            $mensaje = [
                'titulo' => 'Éxito',
                'mensaje' => 'La respuesta ha sido correcta',
                'tipo' => 'success',
                'cargo' => $cargo,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                'titulo' => 'Error',
                'mensaje' => 'La respuesta NO ha sido correcta',
                'tipo' => 'error',
                'cargo' => null,
            ];
        }

        return json_encode($mensaje);
    }

    public function Actualizar()
    {
        $datos = json_decode($_POST['data']);
        $userId = Auth::id();
        try {
            $desc = trim($datos->descripcion ?? '');
            if ($desc === '') {
                return json_encode([
                    'titulo' => 'Alerta',
                    'mensaje' => 'Ingrese la descripción del cargo.',
                    'tipo' => 'warning',
                ]);
            }
            $existeOtro = cargo::whereRaw('LOWER(descripcion) = ?', [mb_strtolower($desc)])
                ->where('id', '<>', $datos->id)
                ->exists();
            if ($existeOtro) {
                return json_encode([
                    'titulo' => 'Alerta',
                    'mensaje' => 'Ya existe otro cargo con esta descripción.',
                    'tipo' => 'warning',
                ]);
            }
            $cargo = cargo::find($datos->id);
            $cargo->descripcion = $desc ?? null;
            $cargo->estado = $datos->estado ?? null;
            $cargo->id_usuario_modifica = $userId;
            $cargo->updated_at = date('Y-m-d H:i:s');
            $cargo->save();
            $mensaje = [
                'titulo' => 'Éxito',
                'mensaje' => 'Se ha actualizado correctamente',
                'tipo' => 'success',
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                'titulo' => 'Error',
                'mensaje' => 'No se ha actualizado correctamente',
                'tipo' => 'error',
            ];
        }

        return json_encode($mensaje);
    }

    public function Eliminar()
    {
        $datos = json_decode($_POST['data']);
        try {
            if (DB::table('personales')->where('id_cargo', $datos->id)->exists()) {
                return json_encode([
                    'titulo' => 'Alerta',
                    'mensaje' => 'No se puede eliminar: existen personas asignadas a este cargo.',
                    'tipo' => 'warning',
                ]);
            }
            cargo::find($datos->id)->delete();
            $mensaje = [
                'titulo' => 'Éxito',
                'mensaje' => 'Se ha eliminado correctamente.',
                'tipo' => 'success',
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                'titulo' => 'Error',
                'mensaje' => 'Algo salió mal, contacte al administrador del sistema',
                'tipo' => 'error',
            ];
        }

        return json_encode($mensaje);
    }
}
