<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\control_calidad;
use App\Models\ordenes_produccion_radicados;
use App\Models\ordenes_produccion_calidad;

class ControlCalidadController extends Controller
{
    public function index()
    {
        // Aquí puedes agregar la lógica para mostrar la vista de control de calidad
        return view('control_calidad.index');
    }
    public function ListarControlCalidad(){
        $control_calidad = [];
        $operariosSupervisores = [];
        try {
            // Paso 1: Obtener los registros principales
            $control_calidad = DB::table('control_calidad')
                ->join('radicaciones', 'control_calidad.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->select(
                    DB::raw('MIN(control_calidad.id) as id'),
                    'control_calidad.id_radicado',
                    'control_calidad.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_calidad.fecha',
                    'control_calidad.consecutivo'
                )
                ->groupBy(
                    'control_calidad.id_radicado',
                    'control_calidad.estado',
                    'obras.nombre',
                    'radicaciones.consecutivo',
                    'control_calidad.fecha',
                    'control_calidad.consecutivo'
                )
                ->get();

            // Paso 2: Obtener todos los adjuntos de tipo 2 en una sola consulta
            $idsRadicados = $control_calidad->pluck('id_radicado')->unique()->toArray();

            $adjuntos = DB::table('ingenierias_adjuntos')
                ->where('tipo_documento', 2)
                ->whereIn('id_radicacion', $idsRadicados)
                ->get()
                ->groupBy('id_radicacion');

            // Paso 3: Asociar los adjuntos a cada item
            foreach ($control_calidad as $item) {
                $item->adjuntos = $adjuntos[$item->id_radicado] ?? collect(); // colección vacía si no hay
            }

            $operariosSupervisores = DB::table('users')
                    ->select('id', 'name')
                    ->whereIn('id', function($query) {
                        $query->select('user_id')
                            ->from('role_user')
                            ->where('role_id', 45);
                    })->get();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control calidad de manera correcta","Tipo"=>"success","control_calidad"=>$control_calidad,"operariosSupervisores"=>$operariosSupervisores];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlCalidad(){
        $datos = json_decode($_POST['data']);
        try {
            $id_radicado = DB::table('control_calidad')
                ->select('control_calidad.id_radicado')
                ->where('control_calidad.id', $datos->id)
                ->value('id_radicado');

                $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                    ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                    ->select(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.numero_estructura',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_estructuras',
                        'ordenes_produccion_radicados.estado_calidad',
                        'ordenes_produccion_radicados.estado_ensamble',
                        'ordenes_produccion_radicados.actividad',
                        'ordenes_produccion_radicados.created_at',
                        DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as sistema_produccion'),
                    )
                    ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    ->groupBy(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_estructuras'
                    )
                    // ->orderByRaw("
                    //     CASE
                    //         WHEN ordenes_produccion_radicados.actividad = 0 THEN 0
                    //         ELSE 1
                    //     END,
                    //     CASE
                    //         -- 0: ensamblados (null o 1) y troquelado = 2
                    //         WHEN (ordenes_produccion_radicados.estado_calidad IS NULL
                    //             OR ordenes_produccion_radicados.estado_calidad = 1)
                    //             AND ordenes_produccion_radicados.estado_troquelado = 2
                    //         THEN 0

                    //         -- 1: ensamblados (null o 1) y troquelado != 2
                    //         WHEN (ordenes_produccion_radicados.estado_calidad IS NULL
                    //             OR ordenes_produccion_radicados.estado_calidad = 1)
                    //             AND ordenes_produccion_radicados.estado_troquelado <> 2
                    //         THEN 1

                    //         -- 2: ensamblado = 2
                    //         WHEN ordenes_produccion_radicados.estado_calidad = 2
                    //         THEN 2

                    //         -- 3: resto de casos (por si hay otros valores)
                    //         ELSE 3
                    //     END
                    // ")
                    ->orderByRaw("
                        CASE
                            -- 0: actividad = 0
                            WHEN ordenes_produccion_radicados.actividad = 0 THEN 0

                            -- 1: estado_ensamble = 3
                            WHEN ordenes_produccion_radicados.estado_ensamble = 3 THEN 1

                            -- 2: estado_calidad IS NULL, 0 o 1
                            WHEN ordenes_produccion_radicados.estado_calidad IS NULL 
                                OR ordenes_produccion_radicados.estado_calidad IN (0, 1) THEN 2

                            -- 3: estado_calidad = 2
                            WHEN ordenes_produccion_radicados.estado_calidad = 2 THEN 3

                            -- 4: cualquier otro caso
                            ELSE 4
                        END
                    ")

                    ->get()
                    ->map(function ($item) {
                         // Obtener los ids_revisadores desde la tabla ordenes_produccion_calidad
                        $ids_revisadores = DB::table('ordenes_produccion_calidad')
                        ->where('id_orden_produccion', $item->id)
                        ->pluck('ids_revisadores')
                        ->flatMap(function ($ids) {
                            return explode(',', $ids);
                        })
                        ->unique()
                        ->values();

                        // Obtener los nombres de los usuarios a partir de los IDs
                        $nombres_responsables = DB::table('users')
                            ->whereIn('id', $ids_revisadores)
                            ->pluck('name')
                            ->join(' - ');

                        $item->formulario_calidad = DB::table('ordenes_produccion_calidad_historial')
                            ->where('id_orden_produccion', $item->id)
                            ->orderByDesc('id')
                            ->value('descripcion');

                        $ordenCalidad = DB::table('ordenes_produccion_calidad')
                            ->where('id_orden_produccion', $item->id)
                            ->orderByDesc('id') // Asegura que sea el último
                            ->first();
                        if ($ordenCalidad) {
                            $item->marca_bodega = $ordenCalidad->marca_bodega == 1;
                            $item->ubicacion = $ordenCalidad->ubicacion ?? null;
                        } else {
                            $item->marca_bodega = null;
                            $item->ubicacion = null;
                        }
                        $item->seleccionado = false;
                        $item->responsables = $ids_revisadores;
                        $item->nombres_responsables = $nombres_responsables;
                        $item->nuevoResponsable = false;
                        $item->codigos_supervisores = null;
                        return $item;
                    });
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function AsignarResponsableCalidad(){
        $datos = json_decode($_POST['data']);
        try {
            $ids_revisadores = implode(',', $datos->ids_responsables);
            $id_orden = $datos->id_orden;
            $codigo_supervisor = $datos->codigo_supervisor ?? null;
            $id_usuario = auth()->user()->id;

            $ordenCalidad = DB::table('ordenes_produccion_calidad')
                ->where('id_orden_produccion', $id_orden)
                ->orderByDesc('id') // Asegura que sea el último
                ->first();

            $date = date('y-m-d H:i:s');

            if ($ordenCalidad) {
                // Actualizar el último registro existente
                DB::table('ordenes_produccion_calidad')
                    ->where('id', $ordenCalidad->id)
                    ->update([
                        'ids_revisadores'     => $ids_revisadores,
                        'codigo_supervisor'   => $codigo_supervisor,
                        'estado'              => 1,
                        'id_usuario_modifica' => $id_usuario,
                        'updated_at'          => $date,
                    ]);
            } else {
                // Insertar un nuevo registro
                DB::table('ordenes_produccion_calidad')->insert([
                    'id_orden_produccion'  => $id_orden,
                    'fecha'                => date('y-m-d'),
                    'ids_revisadores'      => $ids_revisadores,
                    'codigo_supervisor'    => $codigo_supervisor,
                    'estado'               => 1,
                    'id_usuario_crea'      => $id_usuario,
                    'id_usuario_modifica'  => $id_usuario,
                    'created_at'           => $date,
                    'updated_at'           => $date,
                ]);
            }

            //necesito que busqeu en ordenes_produccion_radciados por el id y actualice el campo de estado_calidad a 1 y la actividad a 9 solo si la actividad es igual a 1,2,3,4
            $ordenProduccion = ordenes_produccion_radicados::find($id_orden);
            $ordenProduccion->estado_calidad = 1;
            if (in_array($ordenProduccion->actividad, [1, 2, 3, 4])) {
                $ordenProduccion->actividad = 9; // Cambia la actividad a 9
            }
            $ordenProduccion->save();

            $id_radicado = $ordenProduccion->id_radicado;

            //buscar en control_calidad y actualizar el estado a 2 por el id_radciado
            DB::table('control_calidad')
                ->where('id_radicado', $id_radicado)
                ->where('estado', 1) // Asegurarse de que solo se actualice si el estado es 1
                ->update(['estado' => 2]);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se asigno el responsable de calidad de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function AsignarResponsableMultiple(){
        $datos = json_decode($_POST['data']);
        try {
            //son varias ordenes no solo una
            $ordenesProduccion = ordenes_produccion_radicados::whereIn('id', $datos->ids_ordenes)->get();
            $ids_revisadores = implode(',', $datos->ids_responsables);
            $codigo_supervisor = $datos->codigo_supervisor ?? null;

            foreach ($ordenesProduccion as $ordenProduccion) {
                $id_usuario = auth()->user()->id;

                $ordenCalidad = DB::table('ordenes_produccion_calidad')
                    ->where('id_orden_produccion', $ordenProduccion->id)
                    ->orderByDesc('id')
                    ->first();

                $date = date('Y-m-d H:i:s'); // Usa 'Y' para año completo

                if ($ordenCalidad) {
                    // Actualizar el último registro existente
                    DB::table('ordenes_produccion_calidad')
                        ->where('id', $ordenCalidad->id)
                        ->update([
                            'ids_revisadores'     => $ids_revisadores,
                            'codigo_supervisor'   => $codigo_supervisor,
                            'estado'              => 1,
                            'id_usuario_modifica' => $id_usuario,
                            'updated_at'          => $date,
                        ]);
                } else {
                    // Insertar un nuevo registro
                    DB::table('ordenes_produccion_calidad')->insert([
                        'id_orden_produccion'  => $ordenProduccion->id, // Aquí estaba el error
                        'fecha'                => date('Y-m-d'),
                        'ids_revisadores'      => $ids_revisadores,
                        'codigo_supervisor'    => $codigo_supervisor,
                        'estado'               => 1,
                        'id_usuario_crea'      => $id_usuario,
                        'id_usuario_modifica'  => $id_usuario,
                        'created_at'           => $date,
                        'updated_at'           => $date,
                    ]);
                }
                // Actualizar estado_calidad y actividad solo si corresponde
                $ordenProduccion->estado_calidad = 1;
                if (in_array($ordenProduccion->actividad, [1, 2, 3, 4])) {
                    $ordenProduccion->actividad = 9;
                }
                $ordenProduccion->save();
                $id_radicado = $ordenProduccion->id_radicado;
            }
            //buscar en control_calidad y actualizar el estado a 2 por el id_radciado
            DB::table('control_calidad')
                ->where('id_radicado', $id_radicado)
                ->where('estado', 1) // Asegurarse de que solo se actualice si el estado es 1
                ->update(['estado' => 2]);


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se asigno el responsable/s de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }

        return json_encode($mensaje);

    }
    public function GuardarControlMaterial(){
        $datos = json_decode($_POST['data']);
        try {
            $id_orden = $datos->id_orden;
            $formulario_calidad = $datos->formulario_calidad;
            $id_usuario = auth()->user()->id;
            $date = date('y-m-d H:i:s');
            // 1. Buscar el último registro por id_orden
            $registroAnterior = ordenes_produccion_calidad::where('id_orden_produccion', $id_orden)
                ->orderBy('id', 'desc')
                ->first();

            $registroFinal = null;

            if ($registroAnterior) {
                // 2. Verificar si ese ID ya tiene un historial
                $existeHistorial = DB::table('ordenes_produccion_calidad_historial')
                    ->where('id_orden_calidad', $registroAnterior->id)
                    ->exists();

                if ($existeHistorial) {
                    // 3. Si ya hay historial, duplicar y asociar a nuevo registro
                    $nuevoRegistro = $registroAnterior->replicate();
                    $nuevoRegistro->fecha = date('y-m-d');
                    $nuevoRegistro->ids_revisadores = $registroAnterior->ids_revisadores; // Mantener los revisadores del registro anterior
                    $nuevoRegistro->codigo_supervisor = $registroAnterior->codigo_supervisor; // Mantener el código del supervisor del registro anterior
                    $nuevoRegistro->ubicacion = $datos->ubicacion ?? null; // Mantener la ubicación del nuevo registro
                    $nuevoRegistro->marca_bodega = $datos->marca_bodega; // Convertir a 1 o 0
                    $nuevoRegistro->id_usuario_crea = $id_usuario;
                    $nuevoRegistro->id_usuario_modifica = $id_usuario;
                    $nuevoRegistro->created_at = $date;
                    $nuevoRegistro->updated_at = $date;
                    $nuevoRegistro->save();

                    $registroFinal = $nuevoRegistro;
                } else {
                    //actualizar el registro anterior el campo de ubicacion y marca_bodega
                    $registroAnterior->fecha = date('y-m-d');
                    $registroAnterior->ubicacion = $datos->ubicacion ?? null;
                    $registroAnterior->marca_bodega = $datos->marca_bodega; // Convertir a 1 o 0
                    $registroAnterior->id_usuario_modifica = $id_usuario;
                    $registroAnterior->updated_at = $date; // Actualizar la fecha de modificación
                    $registroAnterior->save();
                    // Mantener el registro anterior como el registro final
                    $registroFinal = $registroAnterior;
                }
            }
            // 1. Armar estructura del historial
            $descripcionArray = [];

            $tieneNo = false; // ← Esta variable nos ayuda a verificar si hay algún "no"

            foreach ($formulario_calidad as $item) {
                $descripcionArray[] = [
                    'id' => $item->id,
                    'descripcion' => $item->descripcion ?? null,
                    'si' => $item->si ?? 0,
                    'no' => $item->no ?? 0,
                    'no_aplica' => $item->no_aplica ?? 0,
                    'observaciones' => $item->observaciones ?? null,
                ];

                // Verifica si hay al menos un "no"
                if (($item->no ?? 0) == 1) {
                    $tieneNo = true;
                }
            }

            $descripcionJson = json_encode($descripcionArray, JSON_UNESCAPED_UNICODE);

            // 2. Guardar el historial
            if ($registroFinal) {
                DB::table('ordenes_produccion_calidad_historial')->insert([
                    'id_orden_calidad' => $registroFinal->id,
                    'id_orden_produccion' => $id_orden,
                    'descripcion' => $descripcionJson,
                    'estado' => 1,
                    'id_usuario_crea' => $id_usuario,
                    'id_usuario_modifica' => $id_usuario,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
            }

            // 3. Actualizar estado de la orden
            $ordenProduccion = ordenes_produccion_radicados::find($id_orden);

            if ($ordenProduccion) {
                if ($tieneNo) {
                    $ordenProduccion->estado_calidad = 1;
                    if (in_array($ordenProduccion->actividad, [1, 2, 3, 4])) {
                        $ordenProduccion->actividad = 9;
                    }
                } else {
                    $ordenProduccion->estado_calidad = 2;

                    if (in_array($ordenProduccion->actividad, [1, 2, 3, 4, 9, 7])) {
                        $ordenProduccion->actividad = 6;
                    }
                }
                $ordenProduccion->updated_at = $date; // Actualizar la fecha de modificación
                $ordenProduccion->id_usuario_modifica = $id_usuario; // Actualizar el usuario que modifica
                $ordenProduccion->save();
            }

            // 4. Actualizar el estado en control_calidad según si hay "no" o no
            $id_radicado = $ordenProduccion->id_radicado;

            $estadoActual = $tieneNo ? 1 : 2;

             // Verificar si todas las órdenes asociadas al radicado ya terminaron el ensamble
            if (isset($id_radicado)) {
                $estadoCalidad = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->where('actividad', '!=', 0)
                    ->pluck('estado_calidad');

                if ($estadoCalidad->isNotEmpty()) {
                    $estadoCalidad = $estadoCalidad->map(fn($estado) => (int) $estado);

                    if ($estadoCalidad->every(fn($estado) => $estado == 2)) {
                        control_calidad::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 3,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                    } elseif ($estadoCalidad->contains(1) || $estadoCalidad->contains(2)) {
                        control_calidad::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 2,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                    }
                }
            }

            if ($tieneNo) {
                //buscar el radicado en control_ensamble y cambiarle el estado a 4
                DB::table('control_ensamble')
                    ->where('id_radicado', $id_radicado)
                    ->update(['estado' => 4]);

                //buscar la orden de produccion radicado y cambiarle el estado_ensamble a 3
                ordenes_produccion_radicados::where('id_radicado', $id_radicado)
                    ->where('id', $id_orden)
                    ->update(['estado_ensamble' => 3]);
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el registro de manera correcta","Tipo"=>"success", "descripcionJson"=>$descripcionJson,"estadoActual"=>$estadoActual];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
}
