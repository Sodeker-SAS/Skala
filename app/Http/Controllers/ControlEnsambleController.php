<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\control_ensamble;
use App\Models\ordenes_produccion_radicados;
use App\Models\ordenes_produccion_ensamble;
use App\Models\control_troquelado;
use App\Models\ordenes_produccion_ensamble_responsables;
use App\Models\control_calidad;
use App\Models\User;
date_default_timezone_set('America/Bogota');
class ControlEnsambleController extends Controller
{
    public function index()
    {
        return view('control_ensamble.index');
    }
    public function ListarControlEnsamble(){
        $control_ensamble = [];
        try {
            // Paso 1: Obtener los registros principales
            $control_ensamble = DB::table('control_ensamble')
                ->join('radicaciones', 'control_ensamble.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->select(
                    DB::raw('MIN(control_ensamble.id) as id'),
                    'control_ensamble.id_radicado',
                    'control_ensamble.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_ensamble.fecha',
                    'control_ensamble.consecutivo'
                )
                ->groupBy(
                    'control_ensamble.id_radicado',
                    'control_ensamble.estado',
                    'obras.nombre',
                    'radicaciones.consecutivo',
                    'control_ensamble.fecha',
                    'control_ensamble.consecutivo'
                )
                ->get();

            // Paso 2: Obtener todos los adjuntos de tipo 2 en una sola consulta
            $idsRadicados = $control_ensamble->pluck('id_radicado')->unique()->toArray();

            $adjuntos = DB::table('ingenierias_adjuntos')
                ->where('tipo_documento', 2)
                ->whereIn('id_radicacion', $idsRadicados)
                ->get()
                ->groupBy('id_radicacion');

            // Paso 3: Asociar los adjuntos a cada item
            foreach ($control_ensamble as $item) {
                $item->adjuntos = $adjuntos[$item->id_radicado] ?? collect(); // colección vacía si no hay
            }


            $operariosEnsamble = DB::table('users')
                ->select('id', 'name')
                ->whereIn('id', function($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->where('role_id', 43);
                })
                ->orWhereIn('id', function($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->where('role_id', 44);
                })
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control ensamble de manera correcta","Tipo"=>"success","control_ensamble"=>$control_ensamble,"operariosEnsamble"=>$operariosEnsamble];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlEnsamble(){
        $datos = json_decode($_POST['data']);
        try {
            $id_radicado = DB::table('control_ensamble')
                ->select('control_ensamble.id_radicado')
                ->where('control_ensamble.id', $datos->id)
                ->value('id_radicado');

                $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                    ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                    ->select(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.numero_estructura',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_estructuras',
                        'ordenes_produccion_radicados.estado_ensamble',
                        'ordenes_produccion_radicados.estado_troquelado',
                        'ordenes_produccion_radicados.actividad',
                        'ordenes_produccion_radicados.valor_liquidacion_ensamble',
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
                    ->orderByRaw("
                        CASE
                            WHEN ordenes_produccion_radicados.actividad = 0 THEN 0
                            WHEN ordenes_produccion_radicados.estado_ensamble = 3 THEN 1
                            WHEN ordenes_produccion_radicados.estado_ensamble IS NULL 
                                OR ordenes_produccion_radicados.estado_ensamble IN (0, 1) THEN 2
                            WHEN ordenes_produccion_radicados.estado_troquelado IS NULL 
                                OR ordenes_produccion_radicados.estado_troquelado = 0 THEN 3
                            WHEN ordenes_produccion_radicados.estado_ensamble = 2 THEN 4
                            ELSE 5
                        END
                    ")
                    ->get()
                    ->map(function ($item) {
                        $item->seleccionado = false;

                        // Obtener los responsables asociados a esta orden de producción
                        $responsables = DB::table('ordenes_produccion_ensamble_responsables')
                            ->join('users', 'users.id', '=', 'ordenes_produccion_ensamble_responsables.id_responsable')
                            ->select(
                                'ordenes_produccion_ensamble_responsables.id',
                                'ordenes_produccion_ensamble_responsables.id_responsable',
                                'users.name as nombre_responsable',
                                'ordenes_produccion_ensamble_responsables.valor_liquidacion',
                                'ordenes_produccion_ensamble_responsables.cantidad_unidades',
                                'ordenes_produccion_ensamble_responsables.fecha_inicio',
                                'ordenes_produccion_ensamble_responsables.fecha_fin',
                            )
                            ->where('ordenes_produccion_ensamble_responsables.id_orden_produccion', $item->id)
                            ->get();

                        $item->responsables = $responsables;
                        // Evaluar habilitadoTroquelado
                        $hasFechaFin = DB::table('ordenes_produccion_troquelado')
                            ->where('id_orden_produccion', $item->id)
                            ->whereNotNull('fecha_fin')
                            ->exists();

                        $item->habilitadoEnsamble = $item->estado_troquelado == 2 || $hasFechaFin;

                        // Concatenar los nombres con guion
                        $item->nombres_responsables = $responsables
                            ->pluck('nombre_responsable') // solo los nombres
                            ->implode(' - ');             // concatenar con guiones

                        $item->formulario_calidad = DB::table('ordenes_produccion_calidad_historial')
                            ->where('id_orden_produccion', $item->id)
                            ->orderByDesc('id') // ordena del más reciente al más antiguo
                            ->value("descripcion");
                        return $item;
                    });
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function AsignarEnsambladorMultiple()
    {
        $datos = json_decode($_POST['data']);

        try {
            // Recorremos cada orden con su respectivo valor de liquidación
            foreach ($datos->ordenes as $ordenData) {
                $ordenProduccion = ordenes_produccion_radicados::find($ordenData->id);

                if (!$ordenProduccion) {
                    continue; // Saltar si no se encuentra la orden
                }

                $ordenProduccion->estado_ensamble = 1;

                if (in_array($ordenProduccion->actividad, [1, 2, 3])) {
                    $ordenProduccion->actividad = 4;
                }

                if (empty($ordenProduccion->fecha_liquidacion_ensamble)) {
                    $ordenProduccion->fecha_liquidacion_ensamble = date('Y-m-d');
                }

                $ordenProduccion->valor_liquidacion_ensamble = $ordenData->valor_liquidacion_ensamble;
                $ordenProduccion->estado_liquidacion_ensamble = 2;

                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();

                $id_radicado = $ordenProduccion->id_radicado;

                // Verificar si ya existe un ensamble abierto para esta orden
                $ensambleExistente = ordenes_produccion_ensamble::where('id_orden_produccion', $ordenProduccion->id)
                    ->whereNotNull('fecha_inicio')
                    ->whereNull('fecha_fin')
                    ->first();

                $ensambladores = implode(',', $datos->ids_ensamblador);

                if ($ensambleExistente) {
                    // Ya existe, se actualizan los ensambladores
                    $ensambleExistente->ids_ensambladores = $ensambladores;
                    $ensambleExistente->id_usuario_modifica = Auth::user()->id;
                    $ensambleExistente->updated_at = date('Y-m-d H:i:s');
                    $ensambleExistente->save();
                } else {
                    // No existe, se crea un nuevo registro de ensamble
                    ordenes_produccion_ensamble::create([
                        'id_orden_produccion' => $ordenProduccion->id,
                        'fecha_inicio' => date('Y-m-d'),
                        'fecha_fin' => null,
                        'total_dias' => 0,
                        'total_unidades' => 0,
                        'ids_ensambladores' => $ensambladores,
                        'estado' => 1,
                        'id_usuario_crea' => Auth::user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // Actualizar estado en control_ensamble (último id_radicado procesado)
            if (isset($id_radicado)) {
                control_ensamble::where('id_radicado', $id_radicado)
                    ->where('estado', 1)
                    ->update([
                        'estado' => 2,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se asignó el/los ensamblador/es de manera correcta.",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            // dd($th); // Puedes descomentar esto para debug
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }

        return json_encode($mensaje);
    }

    public function AsignarResponsableEnsamble()
    {
        $datos = json_decode($_POST['data']);

        // dd($datos);
        try {
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id_orden)->first();

            if ($ordenProduccion && empty($ordenProduccion->fecha_inicio_ensamble)) {
                $ordenProduccion->fecha_inicio_ensamble = date('Y-m-d');
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            }

            if ($ordenProduccion && in_array($ordenProduccion->actividad, [1, 2, 3])) {
                $ordenProduccion->actividad = 4; // Cambiar a 4 para indicar que se asignó un responsable
            }
            if ($ordenProduccion->fecha_liquidacion_ensamble == null || $ordenProduccion->fecha_liquidacion_ensamble == '') {
                $ordenProduccion->fecha_liquidacion_ensamble = date('Y-m-d');
            }
            $ordenProduccion->valor_liquidacion_ensamble = $datos->valor_liquidacion_ensamble;
            $ordenProduccion->estado_liquidacion_ensamble = 2; // Cambiar a 1 para indicar que se asignó un responsable
            $ordenProduccion->estado_ensamble = 1;
            $ordenProduccion->save();

            // Eliminar responsables anteriores
            ordenes_produccion_ensamble_responsables::where('id_orden_produccion', $datos->id_orden)->delete();

            // Crear nuevos responsables
            foreach ($datos->responsables as $responsable) {
                ordenes_produccion_ensamble_responsables::create([
                    'id_orden_produccion' => $datos->id_orden,
                    'id_responsable' => $responsable->id_responsable,
                    'fecha_inicio' => $ordenProduccion->fecha_inicio_ensamble ?? date('Y-m-d'),
                    'valor_liquidacion' => $responsable->valor_liquidacion,
                    'estado' => 1,
                    'id_usuario_crea' => Auth::user()->id,
                    'id_usuario_modifica' => Auth::user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }

            $responsables = ordenes_produccion_ensamble_responsables::where('id_orden_produccion', $datos->id_orden)
                ->join('users', 'users.id', '=', 'ordenes_produccion_ensamble_responsables.id_responsable')
                ->select(
                    'ordenes_produccion_ensamble_responsables.id',
                    'ordenes_produccion_ensamble_responsables.id_responsable',
                    'users.name as nombre_responsable',
                    'ordenes_produccion_ensamble_responsables.valor_liquidacion',
                    'ordenes_produccion_ensamble_responsables.cantidad_unidades',
                    'ordenes_produccion_ensamble_responsables.fecha_inicio',
                    'ordenes_produccion_ensamble_responsables.fecha_fin',
                )
                ->get();

            $nombres_responsables = $responsables
                ->pluck('nombre_responsable')
                ->implode(' - ');

            //necesito los ids_responsables separadospor coma
            $ids_responsables = $responsables
                ->pluck('id_responsable')
                ->implode(',');
            $registroEnsamble = ordenes_produccion_ensamble::updateOrCreate(
                ['id_orden_produccion' => $datos->id_orden], // Condición para encontrar el registro
                [
                    'fecha_inicio'        => $responsables[0]->fecha_inicio ?? date('Y-m-d'),
                    'fecha_fin'           => $responsables[0]->fecha_fin ?? null,
                    'total_dias'          => $responsables[0]->total_dias ?? 0,
                    'ids_ensambladores'   => $ids_responsables,
                    'observaciones'       => null,
                    'estado'              => 1,
                    'id_usuario_crea'     => Auth::user()->id,
                    'created_at'          => date('Y-m-d H:i:s'),
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]
            );

            $id_radicado = $ordenProduccion->id_radicado;

            // Actualizar estado en control_ensamble (último id_radicado procesado)
            if (isset($id_radicado)) {
                control_ensamble::where('id_radicado', $id_radicado)
                    ->where('estado', 1)
                    ->update([
                        'estado' => 2,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
            }
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se asignó el/los responsable/es de manera correcta",
                "Tipo" => "success","responsables"=>$responsables,"nombres_responsables"=>$nombres_responsables
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }

        return json_encode($mensaje);
    }
    public function FinalizarEnsamble(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try {
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id_orden)->first();
            $ordenProduccion->estado_ensamble = 2;
            //cambiar la actividad a 5 solo si es igual a 1 o 2 o 3 o 4
            if (in_array($ordenProduccion->actividad, [1, 2, 3, 4])) {
                $ordenProduccion->actividad = $datos->actividad;
            }
            $ordenProduccion->id_usuario_modifica = Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();

            //recorrer $datos->responsables buscar por el id del registro y actualizar cantidad_unidades, fecha_fin y total de dias 
            foreach ($datos->responsables as $responsable) {
                $responsableEnsamble = ordenes_produccion_ensamble_responsables::where('id', $responsable->id)
                    ->where('id_orden_produccion', $datos->id_orden)
                    ->first();

                if ($responsableEnsamble) {
                    $responsableEnsamble->cantidad_unidades = $responsable->cantidad_unidades;
                    $responsableEnsamble->fecha_fin = date('Y-m-d');
                    $responsableEnsamble->total_dias = (strtotime(date('Y-m-d')) - strtotime($responsableEnsamble->fecha_inicio)) / (60 * 60 * 24);
                    $responsableEnsamble->id_usuario_modifica = Auth::user()->id;
                    $responsableEnsamble->updated_at = date('Y-m-d H:i:s');
                    $responsableEnsamble->save();
                }
            }

            $responsables = ordenes_produccion_ensamble_responsables::where('id_orden_produccion', $datos->id_orden)
                ->join('users', 'users.id', '=', 'ordenes_produccion_ensamble_responsables.id_responsable')
                ->select(
                    'ordenes_produccion_ensamble_responsables.id',
                    'ordenes_produccion_ensamble_responsables.id_responsable',
                    'users.name as nombre_responsable',
                    'ordenes_produccion_ensamble_responsables.valor_liquidacion',
                    'ordenes_produccion_ensamble_responsables.cantidad_unidades',
                    'ordenes_produccion_ensamble_responsables.fecha_inicio',
                    'ordenes_produccion_ensamble_responsables.fecha_fin',
                )
                ->get();

            $nombres_responsables = $responsables
                ->pluck('nombre_responsable')
                ->implode(' - ');

            //necesito los ids_responsables separadospor coma
            $ids_responsables = $responsables
                ->pluck('id_responsable')
                ->implode(',');

            //necesito que cree un registro en ordenes_produccion_ensamble
            $registroEnsamble = ordenes_produccion_ensamble::updateOrCreate(
                ['id_orden_produccion' => $datos->id_orden], // Condición para encontrar el registro
                [
                    'fecha_inicio'        => $responsables[0]->fecha_inicio ?? date('Y-m-d'),
                    'fecha_fin'           => $responsables[0]->fecha_fin ?? null,
                    'total_dias'          => $responsables[0]->total_dias ?? 0,
                    'ids_ensambladores'   => $ids_responsables,
                    'observaciones'       => null,
                    'estado'              => 1,
                    'id_usuario_crea'     => Auth::user()->id,
                    'created_at'          => date('Y-m-d H:i:s'),
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]
            );

            // Verificar y actualizar estado en control_corte
            $id_radicado = $ordenProduccion->id_radicado;

            $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->where('actividad', '!=', 0)
                ->pluck('estado_ensamble');

            if ($estadosEnsamble->isNotEmpty()) {
                $estadosEnsamble = $estadosEnsamble->map(fn($estado) => (int) $estado);

                // 👉 Si alguno tiene estado_ensamble = 3 → actualizar a estado 4
                if ($estadosEnsamble->contains(3)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 4,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => now()
                        ]);
                }
                // ✅ Todos son 2 → actualizar a estado 3
                elseif ($estadosEnsamble->every(fn($estado) => $estado === 2)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => now()
                        ]);
                }
                // 🔁 Si hay mezcla de 1 y 2 → actualizar a estado 2
                elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => now()
                        ]);
                }
            }
            $existeCalidad = control_calidad::where('id_radicado', $id_radicado)->exists();
            //Generar Orden de calidad
            if ($datos->actividad == 9 && !$existeCalidad) {
                $control = control_calidad::orderBy('id', 'desc')->first();
                $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
                // Verificar estado_troquelado de las órdenes de producción relacionadas
                $radicadosCalidad = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->pluck('estado_calidad');

                $estado_calidad = 1; // Valor por defecto

                if ($radicadosCalidad->every(fn($estado) => $estado == 2)) {
                    $estado_calidad = 3;
                } elseif ($radicadosCalidad->contains(1) || $radicadosCalidad->contains(2)) {
                    $estado_calidad = 2;
                } elseif ($radicadosCalidad->every(fn($estado) => is_null($estado))) {
                    $estado_calidad = 1;
                }
                $control_calidad = new control_calidad();
                $control_calidad->id_control_ensamble = $registroEnsamble->id;
                $control_calidad->id_radicado = $id_radicado;
                $control_calidad->fecha = date('Y-m-d');
                $control_calidad->consecutivo = $consecutivo;
                $control_calidad->estado = $estado_calidad; // Estado inicial
                $control_calidad->id_usuario_crea = Auth::user()->id;
                $control_calidad->id_usuario_modifica = Auth::user()->id;
                $control_calidad->created_at = date('Y-m-d H:i:s');
                $control_calidad->updated_at = date('Y-m-d H:i:s');
                $control_calidad->save();
            }
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se finalizó el ensamble de manera correcta",
                "Tipo" => "success","responsables"=>$responsables,"nombres_responsables"=>$nombres_responsables
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function GuardarObservacionesControlEnsamble(){
        $datos = json_decode($_POST['data']);
        try {
            $ordenProduccion = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->id_orden)
                ->orderByDesc('id') // o cualquier campo relevante
                ->first();

            if ($ordenProduccion) {
                $ordenProduccion->observaciones = $datos->observaciones;
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el registro de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function FinalizarEnsambleMultiple()
    {
        $datos = json_decode($_POST['data']);

        try {
            foreach ($datos->ordenes as $ordenData) {
                $ordenProduccion = ordenes_produccion_radicados::find($ordenData->id);

                if (!$ordenProduccion) {
                    continue; // O puedes lanzar un error si prefieres
                }

                $ordenProduccion->estado_ensamble = 2;

                if (in_array($ordenProduccion->actividad, [1, 2, 3, 4])) {
                    $ordenProduccion->actividad = $datos->actividad;
                }

                if (empty($ordenProduccion->fecha_liquidacion_ensamble)) {
                    $ordenProduccion->fecha_liquidacion_ensamble = date('Y-m-d');
                }

                $ordenProduccion->valor_liquidacion_ensamble = $ordenData->valor_liquidacion_ensamble;
                $ordenProduccion->estado_liquidacion_ensamble = 2;
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();

                // Guardamos el último id_radicado para usarlo después
                $id_radicado = $ordenProduccion->id_radicado;

                //generar orden de control calidad
                $existeCalidad = control_calidad::where('id_radicado', $id_radicado)->exists();
                if ($datos->actividad == 9 && !$existeCalidad) {
                    $ensamble = control_ensamble::where('id_radicado', $id_radicado)->first();
                    $control = control_calidad::orderBy('id', 'desc')->first();
                    $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                    $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
                    // Verificar estado_troquelado de las órdenes de producción relacionadas
                    $radicadosCalidad = DB::table('ordenes_produccion_radicados')
                        ->where('id_radicado', $id_radicado)
                        ->whereNotNull('orden_produccion')
                        ->pluck('estado_calidad');

                    $estado_calidad = 1; // Valor por defecto

                    if ($radicadosCalidad->every(fn($estado) => $estado == 2)) {
                        $estado_calidad = 3;
                    } elseif ($radicadosCalidad->contains(1) || $radicadosCalidad->contains(2)) {
                        $estado_calidad = 2;
                    } elseif ($radicadosCalidad->every(fn($estado) => is_null($estado))) {
                        $estado_calidad = 1;
                    }
                    control_calidad::create([
                        'id_control_ensamble' => $ensamble->id,
                        'id_radicado' => $id_radicado,
                        'fecha' => date('Y-m-d'),
                        'consecutivo' => $consecutivo,
                        'estado' => $estado_calidad, // Estado inicial
                        'id_usuario_crea' => Auth::user()->id,
                        'id_usuario_modifica' => Auth::user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // Verificar si todas las órdenes asociadas al radicado ya terminaron el ensamble
            if (isset($id_radicado)) {

                $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->where('actividad', '!=', 0)
                    ->pluck('estado_ensamble');
    
                if ($estadosEnsamble->isNotEmpty()) {
                    $estadosEnsamble = $estadosEnsamble->map(fn($estado) => (int) $estado);
    
                    // 👉 Si alguno tiene estado_ensamble = 3 → actualizar a estado 4
                    if ($estadosEnsamble->contains(3)) {
                        control_ensamble::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 4,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => now()
                            ]);
                    }
                    // ✅ Todos son 2 → actualizar a estado 3
                    elseif ($estadosEnsamble->every(fn($estado) => $estado === 2)) {
                        control_ensamble::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 3,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => now()
                            ]);
                    }
                    // 🔁 Si hay mezcla de 1 y 2 → actualizar a estado 2
                    elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
                        control_ensamble::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 2,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => now()
                            ]);
                    }
                }
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se finalizó el ensamble de manera correcta",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th); // Quitar en producción
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }

        return json_encode($mensaje);
    }
    public function ActualizarEnsamble(){
        try {
            $ids_radicados = control_troquelado::whereIn('estado', [2, 3])
            ->pluck('id_radicado')
            ->toArray();

            foreach ($ids_radicados as $id_radicado) {
                $ordenes_produccion_radicados = ordenes_produccion_radicados::where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->where('actividad', '!=', 0)
                    ->get();

                $tieneTroqueladoCompletado = false;

                foreach ($ordenes_produccion_radicados as $orden) {
                    if ($orden->estado_troquelado == 2) {
                        $tieneTroqueladoCompletado = true;
                        break;
                    }

                    $existeFechaFin = DB::table('ordenes_produccion_troquelado')
                        ->where('id_orden_produccion', $orden->id)
                        ->whereNotNull('fecha_fin')
                        ->exists();

                    if ($existeFechaFin) {
                        $tieneTroqueladoCompletado = true;
                        break;
                    }
                }

                $troquelado = control_troquelado::where('id_radicado', $id_radicado)->orderBy('id')->first();
                $control = control_ensamble::orderBy('id', 'desc')->first();
                $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

                // Verificar estado_troquelado de las órdenes de producción relacionadas
                $radicadosEnsamble = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->pluck('estado_ensamble');

                $estado_ensamble = 1; // Valor por defecto

                if ($radicadosEnsamble->every(fn($estado) => $estado == 2)) {
                    $estado_ensamble = 3;
                } elseif ($radicadosEnsamble->contains(1) || $radicadosEnsamble->contains(2)) {
                    $estado_ensamble = 2;
                } elseif ($radicadosEnsamble->every(fn($estado) => is_null($estado))) {
                    $estado_ensamble = 1;
                }

                control_ensamble::create([
                    'consecutivo'         => $consecutivo,
                    'fecha'               =>  date('Y-m-d'),
                    'id_control_troquelado'    => $troquelado->id,
                    'id_radicado'         => $id_radicado,
                    'estado'              => $estado_ensamble,
                    'id_usuario_crea'     => Auth::user()->id,
                    'created_at'          =>  date('Y-m-d H:i:s'),
                    'updated_at'          =>  date('Y-m-d H:i:s'),
                ]);
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el control de ensamble de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ReenviarDevoluviones(){
        $datos = json_decode($_POST['data']);
        try {
            $ordenProduccion = ordenes_produccion_radicados::find($datos->id_orden);
            $ordenProduccion->estado_ensamble = 2; // Cambiar a 1 para indicar que se está reenviando
            $ordenProduccion->id_usuario_modifica = Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();

            $id_radicado = $ordenProduccion->id_radicado;

            $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->where('actividad', '!=', 0)
                ->pluck('estado_ensamble');

            if ($estadosEnsamble->isNotEmpty()) {
                $estadosEnsamble = $estadosEnsamble->map(fn($estado) => (int) $estado);

                // 👉 Si alguno tiene estado_ensamble = 3 → actualizar a estado 4
                if ($estadosEnsamble->contains(3)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 4,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => now()
                        ]);
                }
                // ✅ Todos son 2 → actualizar a estado 3
                elseif ($estadosEnsamble->every(fn($estado) => $estado === 2)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => now()
                        ]);
                }
                // 🔁 Si hay mezcla de 1 y 2 → actualizar a estado 2
                elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => now()
                        ]);
                }
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se reenvió la devolución de manera correcta.",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th); // Puedes descomentar esto para debug
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }


}
