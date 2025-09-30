<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

use App\Models\precios_instalaciones;
use App\Models\precios_instalaciones_lines;
use App\Models\precios_instalaciones_recargos;
use App\Models\precios_instalaciones_historial;
date_default_timezone_set('America/Bogota');

class PreciosInstalacionesController extends Controller
{
    public function index()
    {
        return view('precios_instalaciones.index');
    }
    public function ListarDatosIniciales(){
        $municipios = "";
        $items_sap = "";
        try {
            $municipios = DB::table('municipios')->distinct()
                ->leftJoin('departamentos', 'departamentos.id_departamento', '=', 'municipios.departamento_id')
                ->selectRaw('municipios.*, departamentos.departamento')
                ->get();
            $items_sap = DB::table('precios_instalaciones_sap_items')
                        ->leftJoin('precios_instalaciones_categorias', 'precios_instalaciones_sap_items.id_categoria', '=', 'precios_instalaciones_categorias.id')
                        ->leftJoin('precios_instalaciones_unidades_medidas', 'precios_instalaciones_sap_items.id_unidad_medida', '=', 'precios_instalaciones_unidades_medidas.id')
                        ->select(
                            'precios_instalaciones_sap_items.*',
                            'precios_instalaciones_categorias.descripcion as categoria',
                            'precios_instalaciones_unidades_medidas.descripcion as unidad_medida'
                        )
                        // ->where('precios_instalaciones_sap_items.estado', '=', 1)
                        ->orderBy('precios_instalaciones_sap_items.updated_at', 'desc')
                        ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se listo de manera correcta", "Tipo" => "success", "municipios" => $municipios,"items_sap" => $items_sap];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "municipios" => $municipios,"items_sap" => $items_sap];
        }
        return json_encode($mensaje);
    }
    public function CrearIdListadoPrecios(){
        try {
            $id_usuario = Auth::id();
            $cotizacion = precios_instalaciones::create([
                'id_usuario_crea' =>$id_usuario,
                'id_usuario_modifica' =>$id_usuario,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if ($cotizacion) {
                $idCreacion = precios_instalaciones::all()->last()->id;
            }
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se listo de manera correcta", "Tipo" => "success", "idCreacion" => $idCreacion];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "idCreacion" => $idCreacion];
        }
        return json_encode($mensaje);
    }
    // public function GuardarListaPrecios(){
    //     $datos = json_decode($_POST['data']);
    //     try {
    //         $id_usuario = Auth::id();
    //         $fecha_actual = date('Y-m-d H:i:s');
    //         $precios_instalacion = null;
    //         // dd($datos);
    //         // Crear o actualizar la lista de precios
    //         if (!isset($datos->id)) {
    //             $precios_instalacion = precios_instalaciones::create([
    //                 'nombre' => $datos->nombre,
    //                 'tipo' => $datos->tipo,
    //                 'descripcion' => $datos->descripcion,
    //                 'ids_municipios' => json_encode($datos->ids_municipios),
    //                 'fecha_inicio' => $datos->fecha_inicio,
    //                 'fecha_fin' => $datos->fecha_fin,
    //                 'estado' => $datos->estado,
    //                 'id_usuario_crea' => $id_usuario,
    //                 'id_usuario_modifica' => $id_usuario,
    //                 'created_at' => $fecha_actual,
    //                 'updated_at' => $fecha_actual,
    //             ]);
    //         } else {
    //             $precios_instalacion = precios_instalaciones::find($datos->id);
    //             $precios_instalacion->update([
    //                 'nombre' => $datos->nombre,
    //                 'tipo' => $datos->tipo,
    //                 'descripcion' => $datos->descripcion,
    //                 'ids_municipios' => json_encode($datos->ids_municipios),
    //                 'fecha_inicio' => $datos->fecha_inicio,
    //                 'fecha_fin' => $datos->fecha_fin,
    //                 'estado' => $datos->estado,
    //                 'id_usuario_modifica' => $id_usuario,
    //                 'updated_at' => $fecha_actual,
    //             ]);
    //         }
    //         // Obtener ID correcto para las líneas (nuevo o existente)
    //         $idLista = $precios_instalacion->id;
    //          // 2) Indexar líneas existentes por id_item_sap
    //         $existentes = precios_instalaciones_lines::where('id_precios_instalaciones', $idLista)
    //                     ->get()
    //                     ->keyBy('id_item_sap'); // <-- clave es el item SAP

    //         // 3) Normalizar entrada y recoger ids SAP entrantes
    //         $entrantes = collect($datos->precios_instalaciones_lines ?? [])
    //             ->mapWithKeys(function ($line) {
    //                 // $line->id == id de precios_instalaciones_sap_items
    //                 return [(int)$line->id => [
    //                     'valor' => (string)$line->valor, // si viene string decimal
    //                 ]];
    //             });

    //         $idsSapEntrantes = $entrantes->keys()->all();

    //         // 4) Upsert manual por id_item_sap
    //         foreach ($entrantes as $idItemSap => $payload) {
    //             if ($existentes->has($idItemSap)) {
    //                 // Actualizar solo si cambió algo (opcional)
    //                 $line = $existentes->get($idItemSap);
    //                 if ($line->valor != $payload['valor']) {
    //                     // Guardar en historial antes de actualizar
    //                     precios_instalaciones_historial::create([
    //                         'id_precio_instalacion' => $idLista,
    //                         'fecha'                 => $fecha_actual,
    //                         'descripcion'           => json_encode([
    //                             'id_item_sap'                    => $line->id_item_sap,
    //                             'id_precios_instalaciones_lines' => $line->id,
    //                             'valor_anterior'                 => $line->valor,
    //                             'valor_nuevo'                    => $payload['valor'],
    //                             'id_usuario_modifica'            => $id_usuario,
    //                         ]),
    //                         'id_usuario_crea'     => $id_usuario,
    //                         'id_usuario_modifica' => $id_usuario,
    //                         'created_at'          => $fecha_actual,
    //                         'updated_at'          => $fecha_actual,
    //                     ]);
    //                     // Actualizar línea
    //                     $line->update([
    //                         'valor'               => $payload['valor'],
    //                         'id_usuario_modifica' => $id_usuario,
    //                         'updated_at'          => $fecha_actual,
    //                     ]);
    //                 }
    //             } else {
    //                 // Crear nueva línea
    //                 precios_instalaciones_lines::create([
    //                     'id_precios_instalaciones' => $idLista,
    //                     'id_item_sap'              => $idItemSap,
    //                     'valor'                    => $payload['valor'],
    //                     'id_usuario_crea'          => $id_usuario,
    //                     'id_usuario_modifica'      => $id_usuario,
    //                     'created_at'               => $fecha_actual,
    //                     'updated_at'               => $fecha_actual,
    //                 ]);
    //             }
    //         }

    //         // 5) Eliminar las líneas que ya no vienen en el payload
    //         if (!empty($idsSapEntrantes)) {
    //             precios_instalaciones_lines::where('id_precios_instalaciones', $idLista)
    //                 ->whereNotIn('id_item_sap', $idsSapEntrantes)
    //                 ->delete();
    //         } else {
    //             // Si viene vacío, borra todas las líneas de esa lista
    //             precios_instalaciones_lines::where('id_precios_instalaciones', $idLista)->delete();
    //         }
    //         $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se guardó de manera correcta", "Tipo" => "success"];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salió mal. Contacte con el administrador del sistema.", "Tipo" => "error"];
    //     }
    //     return json_encode($mensaje);
    // }
    public function GuardarListaPrecios() {
        $datos = json_decode($_POST['data']);
        $id_usuario = Auth::id();
        $fecha_actual = now();
        try {
            DB::beginTransaction();
            $precios_instalacion = null;
            // Crear o actualizar cabecera
            if (!isset($datos->id)) {
                $precios_instalacion = precios_instalaciones::create([
                    'nombre'             => $datos->nombre,
                    'tipo'               => $datos->tipo,
                    'descripcion'        => $datos->descripcion,
                    'ids_municipios'     => json_encode($datos->ids_municipios),
                    'fecha_inicio'       => $datos->fecha_inicio,
                    'fecha_fin'          => $datos->fecha_fin,
                    'estado'             => $datos->estado,
                    'id_usuario_crea'    => $id_usuario,
                    'id_usuario_modifica'=> $id_usuario,
                    'created_at'         => $fecha_actual,
                    'updated_at'         => $fecha_actual,
                ]);
            } else {
                $precios_instalacion = precios_instalaciones::findOrFail($datos->id);
                $precios_instalacion->update([
                    'nombre'             => $datos->nombre,
                    'tipo'               => $datos->tipo,
                    'descripcion'        => $datos->descripcion,
                    'ids_municipios'     => json_encode($datos->ids_municipios),
                    'fecha_inicio'       => $datos->fecha_inicio,
                    'fecha_fin'          => $datos->fecha_fin,
                    'estado'             => $datos->estado,
                    'id_usuario_modifica'=> $id_usuario,
                    'updated_at'         => $fecha_actual,
                ]);
            }
            $idLista = $precios_instalacion->id;
            // Indexar líneas existentes
            $existentes = precios_instalaciones_lines::where('id_precios_instalaciones', $idLista)
                ->get()
                ->keyBy('id_item_sap');
            // Normalizar entrada
            $entrantes = collect($datos->precios_instalaciones_lines ?? [])
                ->mapWithKeys(function ($line) {
                    return [(int)$line->id => [
                        'valor' => (string)$line->valor,
                    ]];
                });
            $idsSapEntrantes = $entrantes->keys()->all();
            // Upsert de líneas
            foreach ($entrantes as $idItemSap => $payload) {
                if ($existentes->has($idItemSap)) {
                    $line = $existentes->get($idItemSap);
                    if ($line->valor != $payload['valor']) {
                        // Guardar historial
                        precios_instalaciones_historial::create([
                            'id_precio_instalacion' => $idLista,
                            'fecha'                 => $fecha_actual,
                            'descripcion'           => json_encode([
                                'id_precios_instalaciones_lines' => $line->id,
                                'id_item_sap'                     => $line->id_item_sap,
                                'valor_anterior'                  => $line->valor,
                                'valor_nuevo'                     => $payload['valor'],
                                'id_usuario_modifica'             => $id_usuario,
                            ]),
                            'id_usuario_crea'     => $id_usuario,
                            'id_usuario_modifica' => $id_usuario,
                            'created_at'          => $fecha_actual,
                            'updated_at'          => $fecha_actual,
                        ]);
                        $line->update([
                            'valor'               => $payload['valor'],
                            'id_usuario_modifica' => $id_usuario,
                            'updated_at'          => $fecha_actual,
                        ]);
                    }
                } else {
                    precios_instalaciones_lines::create([
                        'id_precios_instalaciones' => $idLista,
                        'id_item_sap'              => $idItemSap,
                        'valor'                    => $payload['valor'],
                        'id_usuario_crea'          => $id_usuario,
                        'id_usuario_modifica'      => $id_usuario,
                        'created_at'               => $fecha_actual,
                        'updated_at'               => $fecha_actual,
                    ]);
                }
            }
            // Eliminar líneas que no llegaron
            if (!empty($idsSapEntrantes)) {
                precios_instalaciones_lines::where('id_precios_instalaciones', $idLista)
                    ->whereNotIn('id_item_sap', $idsSapEntrantes)
                    ->delete();
            } else {
                precios_instalaciones_lines::where('id_precios_instalaciones', $idLista)->delete();
            }
            DB::commit();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se guardó de manera correcta", "Tipo" => "success"];
        } catch (\Throwable $th) {
            DB::rollBack();
            report($th); // opcional: log de error
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salió mal. Contacte con el administrador del sistema.", "Tipo" => "error"];
        }
        return response()->json($mensaje);
    }
    public function ListarListasPrecios(){
        try {
            $precios_instalaciones = DB::table('precios_instalaciones')
                                    ->whereNotNull('nombre') // Esto es equivalente a where('nombre', '!=', null)
                                    ->orderByDesc('updated_at')
                                    ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se listo de manera correcta", "Tipo" => "success", "precios_instalaciones" => $precios_instalaciones];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "precios_instalaciones" => $precios_instalaciones];
        }
        return json_encode($mensaje);
    }
    public function MostrarListaPrecios(){
        $datos = json_decode($_POST['data']);
        $precios_instalaciones = "";
        $precios_instalacion_lines = [];
        try {
            $precios_instalaciones = DB::table('precios_instalaciones')
                ->where('id', $datos->id)
                ->first();
            $precios_instalaciones->ids_municipios = json_decode($precios_instalaciones->ids_municipios);
            $precios_instalacion_lines = precios_instalaciones_lines::where('id_precios_instalaciones', $datos->id)->get();

            $items_sap = [];
            foreach ($precios_instalacion_lines as $line) {
                $item = DB::table('precios_instalaciones_sap_items')
                        ->leftJoin('precios_instalaciones_categorias', 'precios_instalaciones_sap_items.id_categoria', '=', 'precios_instalaciones_categorias.id')
                        ->leftJoin('precios_instalaciones_unidades_medidas', 'precios_instalaciones_sap_items.id_unidad_medida', '=', 'precios_instalaciones_unidades_medidas.id')
                        ->select(
                            'precios_instalaciones_sap_items.*',
                            'precios_instalaciones_categorias.descripcion as categoria',
                            'precios_instalaciones_unidades_medidas.descripcion as unidad_medida'
                        )
                        ->where('precios_instalaciones_sap_items.id', $line->id_item_sap)
                        ->first();
                // Añadir el valor desde la línea
                if ($item) {
                    $item->valor = $line->valor;
                    $items_sap[] = $item;
                }
            }
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se listo de manera correcta", "Tipo" => "success", "precios_instalaciones" => $precios_instalaciones,
            "precios_instalacion_lines" => $items_sap
        ];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "precios_instalaciones" => $precios_instalaciones,
            "precios_instalacion_lines" => $items_sap
        ];
        }
        return json_encode($mensaje);
    }
    public function EliminarListaPrecios(){
        $datos = json_decode($_POST['data']);
        try {
            $precios_instalacion = precios_instalaciones::find($datos->id);
            $precios_instalacion->delete();
            //necesito que busque en la tabla precios_instalaciones_lines y elimine los registros que tengan el id_precios_instalaciones = $datos->id
            $precios_instalacion_lines = precios_instalaciones_lines::where('id_precios_instalaciones', $datos->id);
            $precios_instalacion_lines->delete();
            //necesito que busque en la tabla precios_instalaciones_recargos y elimine los registros que tengan el id_precios_instalaciones = $datos->id
            $precios_instalacion_recargos = precios_instalaciones_recargos::where('id_precios_instalaciones', $datos->id);
            $precios_instalacion_recargos->delete();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se elimino de manera correcta", "Tipo" => "success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function ListarRecargos(){
        $datos = json_decode($_POST['data']);
        $precios_instalaciones_recargos = "";
        try {
            $precios_instalaciones_recargos = DB::table('precios_instalaciones_recargos')
                                        ->where('id_precios_instalaciones', $datos->id_precios_instalaciones)
                                        ->orderByDesc('updated_at')
                                        ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se listo de manera correcta", "Tipo" => "success", "precios_instalaciones_recargos" => $precios_instalaciones_recargos];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "precios_instalaciones_recargos" => $precios_instalaciones_recargos];
        }
        return json_encode($mensaje);
    }
    public function GuardarRecargo(){
        $datos = json_decode($_POST['data']);
        try {
            $id_usuario = Auth::id();
            $precios_instalaciones_recargos = new precios_instalaciones_recargos();
            $precios_instalaciones_recargos->id_precios_instalaciones = $datos->id_precios_instalaciones;
            $precios_instalaciones_recargos->item = $datos->item;
            $precios_instalaciones_recargos->codigo_sap = $datos->codigo_sap;
            $precios_instalaciones_recargos->descripcion = $datos->descripcion;
            $precios_instalaciones_recargos->porcentaje = $datos->porcentaje;
            $precios_instalaciones_recargos->estado = $datos->estado;
            $precios_instalaciones_recargos->id_usuario_crea = $id_usuario;
            $precios_instalaciones_recargos->id_usuario_modifica = $id_usuario;
            $precios_instalaciones_recargos->created_at = date('Y-m-d H:i:s');
            $precios_instalaciones_recargos->updated_at = date('Y-m-d H:i:s');
            $precios_instalaciones_recargos->save();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se guardo de manera correcta", "Tipo" => "success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarRecargo(){
        $datos = json_decode($_POST['data']);
        $precios_instalaciones_recargos = "";
        try {
            $precios_instalaciones_recargos = DB::table('precios_instalaciones_recargos')
                                            ->where('id', $datos->id)
                                            ->first();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se listo de manera correcta", "Tipo" => "success", "precios_instalaciones_recargos" => $precios_instalaciones_recargos];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "precios_instalaciones_recargos" => $precios_instalaciones_recargos];
        }
        return json_encode($mensaje);
    }
    public function ActualizarRecargo(){
        $datos = json_decode($_POST['data']);
        try {
            $id_usuario = Auth::id();
            $precios_instalaciones_recargos = precios_instalaciones_recargos::find($datos->id);
            $precios_instalaciones_recargos->item = $datos->item;
            $precios_instalaciones_recargos->codigo_sap = $datos->codigo_sap;
            $precios_instalaciones_recargos->descripcion = $datos->descripcion;
            $precios_instalaciones_recargos->porcentaje = $datos->porcentaje;
            $precios_instalaciones_recargos->estado = $datos->estado;
            $precios_instalaciones_recargos->id_usuario_modifica = $id_usuario;
            $precios_instalaciones_recargos->updated_at = date('Y-m-d H:i:s');
            $precios_instalaciones_recargos->save();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizo de manera correcta", "Tipo" => "success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public  function EliminarRecargo(){
        $datos = json_decode($_POST['data']);
        try {
            $precios_instalaciones_recargos = precios_instalaciones_recargos::find($datos->id);
            $precios_instalaciones_recargos->delete();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se elimino de manera correcta", "Tipo" => "success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function DuplicarListaPrecios(){
        $datos = json_decode($_POST['data']);
        $id_usuario = Auth::id();
        $fecha_actual = now();

        DB::beginTransaction();
        try {
            // 1. Obtener lista original
            $original = DB::table('precios_instalaciones')->where('id', $datos->id)->first();
            if (!$original) throw new \Exception("Lista original no encontrada");

            // Decodificar municipios
            $original->ids_municipios = json_decode($original->ids_municipios);

            // 2. Crear nueva lista (encabezado)
            $nueva = precios_instalaciones::create([
                'nombre' => $original->nombre . " (Copia)",
                'tipo' => $original->tipo,
                'descripcion' => $original->descripcion,
                'ids_municipios' => json_encode($original->ids_municipios),
                'fecha_inicio' => $original->fecha_inicio,
                'fecha_fin' => $original->fecha_fin,
                'estado' => 1, // se puede forzar a activa o copiar el valor original
                'id_usuario_crea' => $id_usuario,
                'id_usuario_modifica' => $id_usuario,
                'created_at' => $fecha_actual,
                'updated_at' => $fecha_actual,
            ]);

            // 3. Obtener líneas originales
            $lines_originales = precios_instalaciones_lines::where('id_precios_instalaciones', $original->id)->get();

            // 4. Insertar nuevas líneas
            foreach ($lines_originales as $line) {
                precios_instalaciones_lines::create([
                    'id_precios_instalaciones' => $nueva->id,
                    'id_item_sap' => $line->id_item_sap,
                    'valor' => $line->valor,
                    'id_usuario_crea' => $id_usuario,
                    'id_usuario_modifica' => $id_usuario,
                    'created_at' => $fecha_actual,
                    'updated_at' => $fecha_actual,
                ]);
            }

            DB::commit();

            return response()->json([
                "Titulo" => "Éxito",
                "Respuesta" => "La lista fue duplicada correctamente.",
                "Tipo" => "success",
                "nueva_lista_id" => $nueva->id,
            ]);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                "Titulo" => "Error",
                "Respuesta" => "Error al duplicar la lista: " . $th->getMessage(),
                "Tipo" => "error"
            ]);
        }
    }
    public function InactivarListaPrecios(){
        $datos = json_decode($_POST['data']);
        $id_usuario = Auth::id();
        try {
            $precios_instalacion = precios_instalaciones::find($datos->id);
            $precios_instalacion->estado = 0; // Inactivo
            $precios_instalacion->id_usuario_modifica = $id_usuario;
            $precios_instalacion->updated_at = date('Y-m-d H:i:s');
            $precios_instalacion->save();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se inactivó de manera correcta", "Tipo" => "success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
}