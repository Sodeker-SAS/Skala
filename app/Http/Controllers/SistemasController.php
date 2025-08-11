<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\sistemas;
use App\Models\sistemas_tipologias;
use App\Models\precios_instalaciones_lines;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


date_default_timezone_set('America/Bogota');

class SistemasController extends Controller
{
    public function index()
    {
        return view('sistemas.index');
    }

    public function Listar() {
        $sistemas = [];
        try{
            $sistemas = DB::table('sistemas')
                        ->get();
            foreach ($sistemas as $sistema) {
                $sistema->sistemas_tipologias = DB::table('sistemas_tipologias')
                    ->where('id_sistema', $sistema->id)
                    ->get();
            }
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "sistemas" => $sistemas
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "sistemas" => $sistemas
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarListasPrecios(){
        try{
            $precios_instalaciones = DB::table('precios_instalaciones')->get();
            foreach ($precios_instalaciones as $lista_precios) {
                $lista_precios->precios_instalaciones_lines = DB::table('precios_instalaciones_lines')
                    ->leftJoin('precios_instalaciones_sap_items', 'precios_instalaciones_lines.id_item_sap', '=', 'precios_instalaciones_sap_items.id')
                    ->where('precios_instalaciones_lines.id_precios_instalaciones', $lista_precios->id)
                    ->select(
                        'precios_instalaciones_lines.*',
                        'precios_instalaciones_sap_items.id as id_item_sap',
                        'precios_instalaciones_sap_items.titulo as titulo',
                        'precios_instalaciones_sap_items.codigo_sap as codigo_sap',
                        'precios_instalaciones_sap_items.descripcion as descripcion_item_sap'
                    )
                    ->get();
            }
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "precios_instalaciones" => $precios_instalaciones
            ];
        }catch(\Exception $e){
            dd($e);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "precios_instalaciones" => $precios_instalaciones
            ];
        }
        return json_encode($mensaje);
    }

    public function quitarAcentos($texto) {
        $acentos = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'ñ' => 'n', 'Ñ' => 'N','#' => ''
        ];
        return strtr($texto, $acentos);
    }

    public function Guardar(Request $request){
        try {
            $request = Request::capture();
            $host = $request->getHost();
            $hostWithProtocol = $request->getSchemeAndHttpHost();
            $IdUsuarioCrea = Auth::user()->id;
            $string = $request->data;
            $datos = json_decode($string);
            $tipologias = $datos->tipologias ?? [];
            // dd($datos);

            $sistema = new sistemas();
            // $sistema->nombre = $nombreDelArchivo;
            $sistema->descripcion = $datos->descripcion;
            $sistema->grosor_maximo = $datos->grosor_maximo;
            $sistema->id_item_precio_ensamble = $datos->id_item_ensamble;
            $sistema->id_item_precio_instalacion = $datos->id_item_instalacion;
            $sistema->id_sistema_categoria = $datos->id_sistema_categoria;
            $sistema->id_usuario_crea = $IdUsuarioCrea;
            $sistema->id_usuario_modifica = $IdUsuarioCrea;
            $sistema->created_at = date('Y-m-d H:i:s');
            $sistema->updated_at = date('Y-m-d H:i:s');
            $sistema->save();

            if ($request->hasFile('fileDato')) {
                // dd('entro');
                $file = $request->file('fileDato');
                $extension = $file->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $nombreCompletoArchivo = $file->getClientOriginalName();
                $nombreDelArchivo = pathinfo($nombreCompletoArchivo, \PATHINFO_FILENAME);
                $nombreDelArchivo = $this->quitarAcentos($nombreDelArchivo);
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;

                // Ahora que tienes el ID del registro, lo puedes incluir en la ruta
                $rutaCarpeta = '/documentos/AdjuntosSistemas/' . $sistema->id;

                // Verifica si la carpeta existe, si no, la crea
                if (!Storage::exists($rutaCarpeta)) {
                    Storage::makeDirectory($rutaCarpeta);
                }

                // Guarda el archivo en la ruta definida
                $path = $file->storeAs($rutaCarpeta, $compPic1);

                // Genera la URL del archivo
                $urlArchivo = $hostWithProtocol . '/storage/' . $path;
                // Actualiza el registro con la URL del archivo y otros detalles
                $sistema->nombre_adjunto = $nombreCompletoArchivo;
                $sistema->url_adjunto = $urlArchivo;
                // $sistema->extension = strtolower($extension);
                // $sistema->tamanomb = round($tamañoEnMegas, 2);
                $sistema->save();
            }

            if (count($tipologias) > 0) {
                foreach ($tipologias as $tipologia) {
                    $sistemas_tipologia = new sistemas_tipologias();
                    $sistemas_tipologia->id_sistema = $sistema->id;
                    $sistemas_tipologia->descripcion = $tipologia->descripcion;
                    $sistemas_tipologia->id_usuario_crea = $IdUsuarioCrea;
                    $sistemas_tipologia->id_usuario_modifica = $IdUsuarioCrea;
                    $sistemas_tipologia->created_at = date('Y-m-d H:i:s');
                    $sistemas_tipologia->updated_at = date('Y-m-d H:i:s');
                    $sistemas_tipologia->save();
                }
            }
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se guardo el registro correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"No se guardo el registro correctamente", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function obtenerExtension($nombreArchivo) {
        $extension = pathinfo($nombreArchivo, PATHINFO_EXTENSION);
        return strtolower($extension);
    }

    public function Mostrar(){
        $datos = json_decode($_POST['data']);
        try {
            $sistema = DB::table('sistemas')
                        ->leftJoin('precios_instalaciones_lines as pil1', 'sistemas.id_item_precio_ensamble', '=', 'pil1.id')
                        ->leftJoin('precios_instalaciones_lines as pil2', 'sistemas.id_item_precio_instalacion', '=', 'pil2.id')
                        ->where('sistemas.id', $datos->id)
                        ->select(
                            'sistemas.*',
                            'pil1.id as id_ensamble',
                            'pil1.id_precios_instalaciones as id_precios_instalaciones_ensamble',
                            'pil1.id_item_sap as id_item_sap_ensamble',
                            'pil1.valor as valor_ensamble',
                            'pil2.id as id_instalacion',
                            'pil2.id_precios_instalaciones as id_precios_instalaciones_instalacion',
                            'pil2.id_item_sap as id_item_sap_instalacion',
                            'pil2.valor as valor_instalacion'
                        )
                        ->first();
            // dd($sistema);

            $tipologias = sistemas_tipologias::where('id_sistema', $datos->id)->get();
                // ->map(function ($item) {
                //     $item->guardar = true;
                //     return $item;
                // })
                // ->toArray();
            $extension = $this->obtenerExtension($sistema->nombre_adjunto);
            $adjuntos = [];
            if ($sistema->nombre_adjunto && $sistema->url_adjunto) {
                $adjuntos[] = [
                    "id_registro" => $sistema->id,
                    "nombre_adjunto" => $sistema->nombre_adjunto,
                    "url_adjunto" => $sistema->url_adjunto,
                    "extension" => $extension,
                ];
            }
            // dd($sistema, $adjuntos);
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"La respuesta ha sido correcta", "tipo"=>"success", "sistema" => $sistema, "adjuntos" => $adjuntos, "tipologias" => $tipologias
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"La respuesta NO ha sido correcta", "tipo"=>"error", "sistema" => $sistema
            ];
        }
        return json_encode($mensaje);
    }

    public function Actualizar(Request $request){
        try {
            $request = Request::capture();
            $hostWithProtocol = $request->getSchemeAndHttpHost();
            $string = $request->data;
            $datos = json_decode($string);
            $tipologias = $datos->tipologias ?? [];
            $userId = auth()->id();
            // dd($datos->id);
            $sistema = sistemas::find($datos->id);

            $sistema->descripcion = $datos->descripcion;
            $sistema->grosor_maximo = $datos->grosor_maximo;
            $sistema->id_item_precio_ensamble = $datos->id_item_ensamble;
            $sistema->id_item_precio_instalacion = $datos->id_item_instalacion;
            $sistema->id_sistema_categoria = $datos->id_sistema_categoria;
            $sistema->id_usuario_modifica = $userId;
            $sistema->updated_at = date('Y-m-d H:i:s');

            if ($request->hasFile('fileDato')) {
                $file = $request->file('fileDato');
                $extension = $file->getClientOriginalExtension();
                $nombreCompletoArchivo = $file->getClientOriginalName();
                $nombreDelArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                $nombreDelArchivo = $this->quitarAcentos($nombreDelArchivo);
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;

                $rutaCarpeta = '/documentos/AdjuntosSistemas/' . $sistema->id;
                if (!Storage::exists($rutaCarpeta)) {
                    Storage::makeDirectory($rutaCarpeta);
                }

                $path = $file->storeAs($rutaCarpeta, $compPic1);
                $urlArchivo = $hostWithProtocol . '/storage/' . $path;

                $sistema->nombre_adjunto = $nombreCompletoArchivo;
                $sistema->url_adjunto = $urlArchivo;
            }
            $sistema->save();
            // === Sincronización de tipologías ===
            $idsExistentes = sistemas_tipologias::where('id_sistema', $sistema->id)->pluck('id')->toArray();
            $idsDelRequest = [];

            foreach ($tipologias as $tipologia) {
                if (!empty($tipologia->id)) {
                    $idsDelRequest[] = $tipologia->id;
                }

                if (!empty($tipologia->id) && in_array($tipologia->id, $idsExistentes)) {
                    sistemas_tipologias::where('id', $tipologia->id)->update([
                        'descripcion' => $tipologia->descripcion,
                        'id_usuario_modifica' => $userId,
                        'updated_at' => now(),
                    ]);
                } else {
                    sistemas_tipologias::create([
                        'id_sistema' => $sistema->id,
                        'descripcion' => $tipologia->descripcion,
                        'id_usuario_crea' => $userId,
                        'id_usuario_modifica' => $userId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $idsParaEliminar = array_diff($idsExistentes, $idsDelRequest);
            if (!empty($idsParaEliminar)) {
                sistemas_tipologias::whereIn('id', $idsParaEliminar)->delete();
            }

            $mensaje = [
                "titulo" => "Éxito", "mensaje" => "Se ha actualizado correctamente", "tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo" => "Error", "mensaje" => "No se ha actualizado correctamente", "tipo" => "error"
            ];
        }

        return response()->json($mensaje);
    }

    public function Eliminar(){
        $datos = json_decode($_POST['data']);
        try {
            $rutaArchivo = $datos->url_adjunto;
            $parteDespuesDelDominio = parse_url($rutaArchivo, PHP_URL_PATH);
            $rutaRelativa = str_replace('/storage', '', $parteDespuesDelDominio);
            if (Storage::exists($rutaRelativa)) {
                Storage::delete($rutaRelativa);
            }
            $sistema = sistemas::find($datos->id);
            sistemas_tipologias::where('id_sistema', $sistema->id)->delete();
            $sistema->delete();
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se ha eliminado correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"Algo salió mal, contactese con el administrador del sistema", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ELiminarAdjuntoSistemas(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try {
            $sistema = sistemas::find($datos->id);
            $sistema->url_adjunto = null;
            $sistema->nombre_adjunto = null;
            $sistema->save();
            $rutaArchivo = $datos->url_adjunto;
            $parteDespuesDelDominio = parse_url($rutaArchivo, PHP_URL_PATH);
            $rutaRelativa = str_replace('/storage', '', $parteDespuesDelDominio);
            if (Storage::exists($rutaRelativa)) {
                Storage::delete($rutaRelativa);
            }
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se ha eliminado correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"Algo salió mal, contactese con el administrador del sistema", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }
    public function ListarSistemasCategorias() {
        try {
            $sistemas_categorias = DB::table('sistemas_categorias')->get();
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se listó correctamente",
                "Tipo" => "success",
                "sistemas_categorias" => $sistemas_categorias
            ];
        } catch (\Exception $e) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.",
                "Tipo" => "error",
                "categorias" => []
            ];
        }
        return json_encode($mensaje);
    }
}
