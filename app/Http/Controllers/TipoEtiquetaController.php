<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tipos_etiquetas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TipoEtiquetaController extends Controller
{
    public function index()
    {
        return view('tipos_etiquetas.index');
    }

    public function Listar() {
        $tiposEtiquetas = [];
        try{
            $tiposEtiquetas = DB::table('tipos_etiquetas')->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "tiposEtiquetas" => $tiposEtiquetas
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Guardar(){
        try {
            $IdUsuarioCrea = Auth::user()->id;
            $datos = json_decode($_POST['data']);

            $codigo = $this->normalizarCodigoTipoEtiqueta($datos->codigo ?? '');
            if ($msg = $this->validarFormatoCodigoTipoEtiqueta($codigo)) {
                return json_encode([
                    "titulo" => "Alerta", "mensaje" => $msg, "tipo" => "warning",
                ]);
            }
            if ($this->codigoTipoEtiquetaDuplicado($codigo, null)) {
                return json_encode([
                    "titulo" => "Alerta", "mensaje" => "Ya existe una etiqueta con el mismo código.", "tipo" => "warning",
                ]);
            }

            $tipo_etiqueta = new tipos_etiquetas();
            $tipo_etiqueta->codigo = $codigo;
            $tipo_etiqueta->descripcion = $datos->descripcion;
            $tipo_etiqueta->estado = $datos->estado;
            $tipo_etiqueta->is_agrupable = $datos->is_agrupable;
            $tipo_etiqueta->id_usuario_crea = $IdUsuarioCrea;
            $tipo_etiqueta->id_usuario_modifica = $IdUsuarioCrea;
            $tipo_etiqueta->created_at = date('Y-m-d H:i:s');
            $tipo_etiqueta->updated_at = date('Y-m-d H:i:s');
            $tipo_etiqueta->save();

            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se guardó correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"Algo salió mal, contactese con el administrador del sistema", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Mostrar(){
        $datos = json_decode($_POST['data']);
        try {
            $tipo_etiqueta = tipos_etiquetas::find($datos->id);
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"La respuesta ha sido correcta", "tipo"=>"success", "tipo_etiqueta" => $tipo_etiqueta,
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"Algo salió mal, contactese con el administrador del sistema","tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        try {
            $datos = json_decode($_POST['data']);
            $userId = auth()->id();
            $tipo_etiqueta = tipos_etiquetas::find($datos->id);

            $codigo = $this->normalizarCodigoTipoEtiqueta($datos->codigo ?? '');
            if ($msg = $this->validarFormatoCodigoTipoEtiqueta($codigo)) {
                return response()->json([
                    "titulo" => "Alerta", "mensaje" => $msg, "tipo" => "warning",
                ]);
            }
            if ($this->codigoTipoEtiquetaDuplicado($codigo, (int) $datos->id)) {
                return response()->json([
                    "titulo" => "Alerta", "mensaje" => "Ya existe una etiqueta con el mismo código.", "tipo" => "warning",
                ]);
            }

            $tipo_etiqueta->codigo = $codigo;
            $tipo_etiqueta->descripcion = $datos->descripcion;
            $tipo_etiqueta->estado = $datos->estado;
            $tipo_etiqueta->is_agrupable = $datos->is_agrupable;
            $tipo_etiqueta->id_usuario_modifica = $userId;
            $tipo_etiqueta->updated_at = date('Y-m-d H:i:s');

            $tipo_etiqueta->save();

            $mensaje = [
                "titulo" => "Éxito", "mensaje" => "Se ha actualizado correctamente", "tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo" => "Error", "mensaje" => "Algo salió mal, contactese con el administrador del sistema", "tipo" => "error"
            ];
        }

        return response()->json($mensaje);
    }

    public function Eliminar(){
        $datos = json_decode($_POST['data']);
        try {
            $tipo_etiqueta = tipos_etiquetas::find($datos->id);
            $tipo_etiqueta->delete();
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se ha eliminado correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"Algo salió mal, contactese con el administrador del sistema", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    private function normalizarCodigoTipoEtiqueta($codigo): string
    {
        return strtoupper(trim((string) $codigo));
    }

    private function validarFormatoCodigoTipoEtiqueta(string $codigo): ?string
    {
        if ($codigo === '') {
            return 'Por favor, ingrese código';
        }
        if (!preg_match('/^[A-Z]/', $codigo)) {
            return 'El código debe iniciar con una letra';
        }
        if (!preg_match('/^[A-Z][A-Z0-9]*$/', $codigo)) {
            return 'El código solo puede contener letras y números';
        }
        return null;
    }

    private function codigoTipoEtiquetaDuplicado(string $codigo, ?int $exceptoId): bool
    {
        $q = DB::table('tipos_etiquetas')->whereRaw('UPPER(TRIM(codigo)) = ?', [$codigo]);
        if ($exceptoId !== null) {
            $q->where('id', '!=', $exceptoId);
        }
        return $q->exists();
    }
}
