<?php

namespace App\Http\Controllers;

use App\Models\empresa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

date_default_timezone_set('America/Bogota');

class EmpresasController extends Controller
{
    public function index()
    {
        return view('empresas.index');
    }

    public function Listar()
    {
        $empresas = [];
        try {
            $empresas = DB::table('empresas')
                ->select(
                    'empresas.*',
                    DB::raw('(SELECT COUNT(1) FROM personales WHERE personales.id_empresa = empresas.id) as num_personas')
                )
                ->orderBy('empresas.descripcion')
                ->get();
            $mensaje = [
                'titulo' => 'Éxito',
                'mensaje' => 'Se listó correctamente',
                'tipo' => 'success',
                'empresas' => $empresas,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                'titulo' => 'Error',
                'mensaje' => 'No se listó correctamente',
                'tipo' => 'error',
                'empresas' => $empresas,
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
                    'mensaje' => 'Ingrese la descripción de la empresa.',
                    'tipo' => 'warning',
                ]);
            }
            $existe = empresa::whereRaw('LOWER(descripcion) = ?', [mb_strtolower($desc)])->exists();
            if ($existe) {
                return json_encode([
                    'titulo' => 'Alerta',
                    'mensaje' => 'Ya existe una empresa con esta descripción.',
                    'tipo' => 'warning',
                ]);
            }
            $empresa = new empresa();
            $empresa->descripcion = $desc;
            $empresa->estado = $datos->estado ?? 1;
            $empresa->id_usuario_crea = $userId;
            $empresa->id_usuario_modifica = $userId;
            $empresa->save();
            $mensaje = [
                'titulo' => 'Éxito',
                'mensaje' => 'Se guardó el registro correctamente',
                'tipo' => 'success',
                'id_empresa' => $empresa->id,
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
            $empresa = empresa::find($datos->id);
            $mensaje = [
                'titulo' => 'Éxito',
                'mensaje' => 'La respuesta ha sido correcta',
                'tipo' => 'success',
                'empresa' => $empresa,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                'titulo' => 'Error',
                'mensaje' => 'La respuesta NO ha sido correcta',
                'tipo' => 'error',
                'empresa' => null,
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
                    'mensaje' => 'Ingrese la descripción de la empresa.',
                    'tipo' => 'warning',
                ]);
            }
            $existeOtro = empresa::whereRaw('LOWER(descripcion) = ?', [mb_strtolower($desc)])
                ->where('id', '<>', $datos->id)
                ->exists();
            if ($existeOtro) {
                return json_encode([
                    'titulo' => 'Alerta',
                    'mensaje' => 'Ya existe otra empresa con esta descripción.',
                    'tipo' => 'warning',
                ]);
            }
            $empresa = empresa::find($datos->id);
            $empresa->descripcion = $desc;
            $empresa->estado = $datos->estado ?? null;
            $empresa->id_usuario_modifica = $userId;
            $empresa->save();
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
            if (DB::table('personales')->where('id_empresa', $datos->id)->exists()) {
                return json_encode([
                    'titulo' => 'Alerta',
                    'mensaje' => 'No se puede eliminar: existen personas asignadas a esta empresa.',
                    'tipo' => 'warning',
                ]);
            }
            empresa::find($datos->id)->delete();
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
