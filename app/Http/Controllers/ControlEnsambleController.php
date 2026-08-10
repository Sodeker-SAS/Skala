<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\control_ensamble;
use App\Models\ordenes_produccion_radicados;
use App\Services\NotificacionDevolucionService;
use App\Models\ordenes_produccion_ensamble;
use App\Models\control_troquelado;
use App\Models\ordenes_produccion_ensamble_responsables;
use App\Models\control_calidad;
use App\Models\control_silicona;
use App\Models\User;
use App\Models\solicitudes_materiales;
use App\Models\solicitudes_materiales_lines;
use App\Models\consolidadosMateriales;
use App\Models\ordenes_produccion_detalles;

use App\Services\FlujoProduccionService;
use App\Services\AvanceProcesoService;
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
                    'obras.id as id_obra',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_ensamble.fecha',
                    'control_ensamble.consecutivo'
                )
                ->groupBy(
                    'control_ensamble.id_radicado',
                    'control_ensamble.estado',
                    'obras.id',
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

            // Paso 4: Novedades pendientes de ensamble (proceso = 3) por radicado
            $novedadesPorRadicado = DB::table('ordenes_produccion_radicados_novedades as n')
                ->join('ordenes_produccion_radicados as op', 'n.id_orden_produccion', '=', 'op.id')
                ->whereIn('op.id_radicado', $idsRadicados)
                ->where('n.estado', '1')
                ->where('n.proceso', '3')
                ->select('op.id_radicado', DB::raw('COUNT(n.id) as total'))
                ->groupBy('op.id_radicado')
                ->pluck('total', 'id_radicado');

            foreach ($control_ensamble as $item) {
                $item->novedades_pendientes = (int) ($novedadesPorRadicado[$item->id_radicado] ?? 0);
            }


            $operariosEnsamble = DB::table('users')
                ->select('id', 'name')
                ->where('estado', 1)
                ->whereIn('id', function ($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->whereIn('role_id', [43, 44, 11, 53]);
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
                        'ordenes_produccion_radicados.ciclo_produccion',
                        'ordenes_produccion_radicados.actividad',
                        'ordenes_produccion_radicados.valor_liquidacion_ensamble',
                        'ordenes_produccion_radicados.created_at',
                        DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as sistema_produccion'),
                    )
                    ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                    ->whereNotIn('ordenes_produccion_radicados.actividad', [10, 11, 12, 8, 14, 15])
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
                        // Evaluar habilitadoEnsamble. Solo cuenta el troquelado del ciclo
                        // vigente: si la orden retrocedió, el troquelado de la vuelta
                        // anterior no habilita a ensamblar hasta volver a troquelar
                        $hasFechaFin = DB::table('ordenes_produccion_troquelado')
                            ->where('id_orden_produccion', $item->id)
                            ->where('ciclo', $item->ciclo_produccion ?? 1)
                            ->whereNotNull('fecha_fin')
                            ->exists();

                        $item->habilitadoEnsamble = $item->estado_troquelado == 2 || $hasFechaFin;

                        // Concatenar los nombres con guion
                        $item->nombres_responsables = $responsables
                            ->pluck('nombre_responsable') // solo los nombres
                            ->implode(' - ');             // concatenar con guiones

                        $historialCalidad = DB::table('ordenes_produccion_calidad_historial')
                            ->where('id_orden_produccion', $item->id)
                            ->orderByDesc('id') // ordena del más reciente al más antiguo
                            ->first(['descripcion', 'piezas_devolucion']);
                        $item->formulario_calidad = $historialCalidad->descripcion ?? null;
                        // Piezas (consecutivos) que se devolvieron desde calidad.
                        $item->piezas_devolucion = $historialCalidad->piezas_devolucion ?? null;

                        // Novedades pendientes de ensamble (proceso = 3) para el badge
                        $item->novedades_pendientes = DB::table('ordenes_produccion_radicados_novedades')
                            ->where('id_orden_produccion', $item->id)
                            ->where('estado', '1')
                            ->where('proceso', '3')
                            ->count();

                        //buscar el ordenes_produccion_ensamble el ultimo registro y tomar el campo observaciones
                        $ordenEnsamble = DB::table('ordenes_produccion_ensamble')
                            ->where('id_orden_produccion', $item->id)
                            ->orderByDesc('id') // o cualquier campo relevante
                            ->first();
                        $item->observaciones = $ordenEnsamble ? $ordenEnsamble->observaciones : null;
                        return $item;
                    });
            // En qué proceso está realmente detenida cada orden, para que el estado
            // señale lo que falta y no simplemente el proceso anterior
            $ordenes_produccion_radicados = FlujoProduccionService::agregarProcesoPendiente($ordenes_produccion_radicados);
            // Cuántas piezas van ensambladas y cuántas faltan, para poder
            // finalizar por partes sin pasarse del total de la orden
            $ordenes_produccion_radicados = AvanceProcesoService::agregarAvance($ordenes_produccion_radicados, 'ensamble');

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
            // Asignar responsables no cierra ninguna entrega: si la orden ya tiene
            // entregas parciales solo se actualiza quién ensambla y la observación
            // de la última, para no borrarle su fecha ni su cantidad
            $ciclo = (int) ($ordenProduccion->ciclo_produccion ?: 1);
            $ultimaEntrega = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->id_orden)
                ->where('ciclo', $ciclo)
                ->orderByDesc('id')
                ->first();

            if ($ultimaEntrega) {
                $ultimaEntrega->ids_ensambladores = $ids_responsables;
                $ultimaEntrega->observaciones = $datos->observaciones ?? $ultimaEntrega->observaciones;
                $ultimaEntrega->id_usuario_modifica = Auth::user()->id;
                $ultimaEntrega->updated_at = date('Y-m-d H:i:s');
                $ultimaEntrega->save();
                $registroEnsamble = $ultimaEntrega;
            } else {
                $registroEnsamble = ordenes_produccion_ensamble::create([
                    'id_orden_produccion' => $datos->id_orden,
                    'ciclo'               => $ciclo,
                    'fecha_inicio'        => $responsables[0]->fecha_inicio ?? date('Y-m-d'),
                    'fecha_fin'           => null,
                    'total_dias'          => 0,
                    'ids_ensambladores'   => $ids_responsables,
                    'observaciones'       => $datos->observaciones ?? null,
                    'estado'              => 1,
                    'id_usuario_crea'     => Auth::user()->id,
                    'created_at'          => date('Y-m-d H:i:s'),
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);
            }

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

                $controlEnsamble = control_ensamble::where('id_radicado', $id_radicado)->first();

                // Crear control de calidad
                $existeCalidad = control_calidad::where('id_radicado', $id_radicado)->exists();
                if (!$existeCalidad) {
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
                    $control_calidad->id_control_origen = $controlEnsamble->id;
                    $control_calidad->id_radicado = $id_radicado;
                    $control_calidad->fecha = date('Y-m-d');
                    $control_calidad->consecutivo = $consecutivo;
                    $control_calidad->estado = $estado_calidad;
                    $control_calidad->origen = 1;
                    $control_calidad->id_usuario_crea = Auth::user()->id;
                    $control_calidad->id_usuario_modifica = Auth::user()->id;
                    $control_calidad->created_at = date('Y-m-d H:i:s');
                    $control_calidad->updated_at = date('Y-m-d H:i:s');
                    $control_calidad->save();
                }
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
            $ciclo = (int) ($ordenProduccion->ciclo_produccion ?: 1);

            // La entrega es por piezas: se valida contra lo que falta y no contra
            // la orden completa, para no ensamblar más de lo que existe
            $avance = AvanceProcesoService::avance('ensamble', $ordenProduccion->id);
            $cantidad = isset($datos->cantidad) ? (int) $datos->cantidad : 0;

            if ($cantidad <= 0) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "Debe ingresar la cantidad de piezas ensambladas.",
                    "Tipo" => "warning"
                ]);
            }

            if ($avance['pendiente'] <= 0) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "Esta orden ya tiene todas sus piezas ensambladas.",
                    "Tipo" => "warning"
                ]);
            }

            if ($cantidad > $avance['pendiente']) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "La cantidad supera las piezas pendientes de ensamble ({$avance['pendiente']}).",
                    "Tipo" => "warning"
                ]);
            }

            $esPrimerParcial = $avance['ensamblado'] == 0;
            $totalEnsamblado = $avance['ensamblado'] + $cantidad;
            $ensambleCompleto = $totalEnsamblado >= $avance['total'];

            // Mientras queden piezas la orden sigue en proceso: así ensamble la
            // conserva abierta para las siguientes entregas
            $ordenProduccion->estado_ensamble = $ensambleCompleto ? 2 : 1;
            //cambiar la actividad a 5 solo si es igual a 1 o 2 o 3 o 4
            if (in_array($ordenProduccion->actividad, [1, 2, 3, 4])) {
                $ordenProduccion->actividad = $datos->actividad;
            }
            // El destino se decide en la primera entrega y no se cambia después:
            // cambiarlo dejaría abandonadas las piezas ya enviadas al otro proceso
            if ($esPrimerParcial) {
                $ordenProduccion->origen = $datos->origen; // 1: Calidad, 2: Silicona
            }
            $ordenProduccion->id_usuario_modifica = Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();

            // El destino definitivo es el guardado, que en las entregas siguientes
            // no es el que llegó por POST. De ahí en adelante todo el método
            // (tableros de silicona y calidad incluidos) trabaja con ese.
            $datos->origen = $ordenProduccion->origen;
            $datos->actividad = (int) $ordenProduccion->origen === 2
                ? FlujoProduccionService::ACT_SILICONA
                : FlujoProduccionService::ACT_CALIDAD;

            // Las piezas trabajadas no se reparten: los responsables trabajaron
            // todos sobre las mismas. Se acumulan entrega tras entrega, y la
            // primera del ciclo arranca el conteo de cero (una orden que
            // retrocedió vuelve a ensamblarse completa)
            $responsablesOrden = ordenes_produccion_ensamble_responsables::where('id_orden_produccion', $datos->id_orden)->get();

            foreach ($responsablesOrden as $responsableEnsamble) {
                $responsableEnsamble->cantidad_unidades = $esPrimerParcial
                    ? $cantidad
                    : (int) $responsableEnsamble->cantidad_unidades + $cantidad;

                // La fecha de fin marca el cierre del ensamble, no una entrega parcial
                if ($ensambleCompleto) {
                    $responsableEnsamble->fecha_fin = date('Y-m-d');
                    $responsableEnsamble->total_dias = (strtotime(date('Y-m-d')) - strtotime($responsableEnsamble->fecha_inicio)) / (60 * 60 * 24);
                }

                $responsableEnsamble->id_usuario_modifica = Auth::user()->id;
                $responsableEnsamble->updated_at = date('Y-m-d H:i:s');
                $responsableEnsamble->save();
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

            // Cada entrega deja su propia fila: así queda registrado cuántas piezas
            // se ensamblaron, cuándo y con quiénes, sin borrar las entregas
            // anteriores. La fila abierta que dejó la asignación de responsables se
            // completa en lugar de duplicarla, igual que hace silicona.
            $entregaAbierta = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->id_orden)
                ->where('ciclo', $ciclo)
                ->where('estado', 1)
                ->whereNull('cantidad')
                ->whereNull('fecha_fin')
                ->orderByDesc('id')
                ->first();

            $ultimaEntrega = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->id_orden)
                ->where('ciclo', $ciclo)
                ->where('estado', 1)
                ->whereNotNull('fecha_fin')
                ->orderByDesc('id')
                ->first();

            $fechaFin = date('Y-m-d');
            $fechaInicio = $entregaAbierta->fecha_inicio
                ?? $ultimaEntrega->fecha_fin
                ?? $responsables[0]->fecha_inicio
                ?? $ordenProduccion->fecha_inicio_ensamble
                ?? $fechaFin;

            $datosEntrega = [
                'fecha_inicio'        => $fechaInicio,
                'fecha_fin'           => $fechaFin,
                'total_dias'          => round((strtotime($fechaFin) - strtotime($fechaInicio)) / (60 * 60 * 24)),
                'cantidad'            => $cantidad,
                'ids_ensambladores'   => $ids_responsables,
                'observaciones'       => $datos->observaciones ?? null,
                'estado'              => 1,
                'id_usuario_modifica' => Auth::user()->id,
                'updated_at'          => date('Y-m-d H:i:s'),
            ];

            if ($entregaAbierta) {
                $entregaAbierta->fill($datosEntrega)->save();
                $registroEnsamble = $entregaAbierta;
            } else {
                $registroEnsamble = ordenes_produccion_ensamble::create($datosEntrega + [
                    'id_orden_produccion' => $datos->id_orden,
                    'ciclo'               => $ciclo,
                    'id_usuario_crea'     => Auth::user()->id,
                    'created_at'          => date('Y-m-d H:i:s'),
                ]);
            }

            // Verificar y actualizar estado en control_corte
            $id_radicado = $ordenProduccion->id_radicado;

            $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                // ->where('actividad', '!=', 0)ç
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->pluck('estado_ensamble');

            if ($estadosEnsamble->isNotEmpty()) {
                $estadosEnsamble = $estadosEnsamble->map(fn($estado) => (int) $estado);

                // 👉 Si alguno tiene estado_ensamble = 3 → actualizar a estado 4
                if ($estadosEnsamble->contains(3)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 4,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // ✅ Todos son 2 → actualizar a estado 3
                elseif ($estadosEnsamble->every(fn($estado) => $estado === 2)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // 🔁 Si hay mezcla de 1 y 2 → actualizar a estado 2
                elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
            } else {
                // Si no hay registros activos, se considera que todos están anulados → estado 3
                control_ensamble::where('id_radicado', $id_radicado)
                    ->update([
                        'estado' => 3,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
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
                $control_calidad->id_control_origen = $registroEnsamble->id;
                $control_calidad->id_radicado = $id_radicado;
                $control_calidad->fecha = date('Y-m-d');
                $control_calidad->consecutivo = $consecutivo;
                $control_calidad->estado = $estado_calidad; // Estado inicial
                $control_calidad->origen = $datos->origen; // Origen del control de calidad
                $control_calidad->id_usuario_crea = Auth::user()->id;
                $control_calidad->id_usuario_modifica = Auth::user()->id;
                $control_calidad->created_at = date('Y-m-d H:i:s');
                $control_calidad->updated_at = date('Y-m-d H:i:s');
                $control_calidad->save();
            }elseif ($datos->actividad == 7) {
                $existeSilicona = control_silicona::where('id_radicado', $id_radicado)->exists();
                // Verificar estado_troquelado de las órdenes de producción relacionadas
                $radicadosSilicona = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->where('origen',2)
                    // ->where('actividad', '!=', 0)
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                    ->whereNotNull('orden_produccion')
                    ->pluck('estado_silicona');
                $estado_silicona = 1; // Valor por defecto

                if ($radicadosSilicona->contains(3)) {
                    $estado_silicona = 4;
                } elseif ($radicadosSilicona->every(fn($estado) => $estado == 2)) {
                    $estado_silicona = 3;
                } elseif ($radicadosSilicona->contains(1) || $radicadosSilicona->contains(2)) {
                    $estado_silicona = 2;
                } elseif ($radicadosSilicona->every(fn($estado) => is_null($estado))) {
                    $estado_silicona = 1;
                }
                if (!$existeSilicona) {
                    $control = control_silicona::orderBy('id', 'desc')->first();
                    $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                    $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
                    $control_silicona = new control_silicona();
                    $control_silicona->id_control_ensamble = $registroEnsamble->id;
                    $control_silicona->id_radicado = $id_radicado;
                    $control_silicona->fecha = date('Y-m-d');
                    $control_silicona->consecutivo = $consecutivo;
                    $control_silicona->estado = $estado_silicona; // Estado inicial
                    $control_silicona->id_usuario_crea = Auth::user()->id;
                    $control_silicona->id_usuario_modifica = Auth::user()->id;
                    $control_silicona->created_at = date('Y-m-d H:i:s');
                    $control_silicona->updated_at = date('Y-m-d H:i:s');
                    $control_silicona->save();
                }else{
                    //actualizar el estado,id_usuario_modifica
                    $control_silicona = control_silicona::where('id_radicado', $id_radicado)->first();
                    $control_silicona->estado = $estado_silicona;
                    $control_silicona->id_usuario_modifica = Auth::user()->id;
                    $control_silicona->updated_at = date('Y-m-d H:i:s');
                    $control_silicona->save();
                }
            }
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => $ensambleCompleto
                    ? "Se finalizó el ensamble de manera correcta"
                    : "Se registraron {$cantidad} piezas. Quedan " . ($avance['pendiente'] - $cantidad) . " pendientes de ensamble.",
                "Tipo" => "success",
                "responsables" => $responsables,
                "nombres_responsables" => $nombres_responsables,
                "estado_ensamble" => $ordenProduccion->estado_ensamble,
                "avance" => AvanceProcesoService::avance('ensamble', $ordenProduccion->id)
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
    public function ActualizarEnsamble(){
        try {
            $ids_radicados = control_troquelado::whereIn('estado', [2, 3])
            ->pluck('id_radicado')
            ->toArray();

            foreach ($ids_radicados as $id_radicado) {
                $ordenes_produccion_radicados = ordenes_produccion_radicados::where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    // ->where('actividad', '!=', 0)
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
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

            // Marcar la devolución pendiente como gestionada (soporte informativo).
            DB::table('ordenes_produccion_devoluciones')
                ->where('id_orden_produccion', $ordenProduccion->id)
                ->where('proceso', 'ensamble')
                ->where('estado', 1)
                ->update([
                    'estado'              => 2,
                    'id_usuario_gestiona' => Auth::user()->id,
                    'fecha_gestiona'      => date('Y-m-d H:i:s'),
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);

            $id_radicado = $ordenProduccion->id_radicado;

            // Notificar a control de calidad que la devolución ya fue gestionada.
            NotificacionDevolucionService::devolucionGestionada(
                (int) $id_radicado,
                $ordenProduccion->orden_produccion ?? null,
                'ensamble'
            );

            $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                // ->where('actividad', '!=', 0)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->pluck('estado_ensamble');

            if ($estadosEnsamble->isNotEmpty()) {
                $estadosEnsamble = $estadosEnsamble->map(fn($estado) => (int) $estado);

                // 👉 Si alguno tiene estado_ensamble = 3 → actualizar a estado 4
                if ($estadosEnsamble->contains(3)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 4,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // ✅ Todos son 2 → actualizar a estado 3
                elseif ($estadosEnsamble->every(fn($estado) => $estado === 2)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // 🔁 Si hay mezcla de 1 y 2 → actualizar a estado 2
                elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
            } else {
                // Si no hay registros activos, se considera que todos están anulados → estado 3
                control_ensamble::where('id_radicado', $id_radicado)
                    ->update([
                        'estado' => 3,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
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
    public function ValidarPIN(){
        $datos = json_decode($_POST['data']);
        $pin_acceso = $datos->pin ?? null;
        try {
            // Verificar si el PIN de acceso es válido
            $usuario = DB::table('users')
                ->select('id','name')
                ->where('pin_acceso', $pin_acceso)
                ->first();

            $registroOperario = [
                "id" => $usuario ? $usuario->id : null,
                "nombre" => $usuario ? $usuario->name : null // nota el cambio de "name" a "nombre"
            ];

            if ($usuario) {
                // Si el usuario existe, se considera que el PIN es válido
                $mensaje = [
                    "Titulo" => "Éxito",
                    "Respuesta" => "PIN de acceso válido.",
                    "Tipo" => "success",
                    "registroOperario" => $registroOperario
                ];
            } else {
                // Si no se encuentra el usuario, el PIN es inválido
                $mensaje = [
                    "Titulo" => "¡Alerta!",
                    "Respuesta" => "Acceso denegado. Por favor, contacta al administrador.",
                    "Tipo" => "warning",
                    "registroOperario" => $registroOperario
                ];
            }
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function MostrarOrdenesRadicado(){
        $datos = json_decode($_POST['data']);
        $tipoUser = $datos->tipoUser ?? null;
        $idUsuario = $datos->idUsuario ?? null;
        $ordenes_produccion_radicados = [];
        $materiales = [];
        try {
            $id_radicado = DB::table('control_ensamble')
                ->select('control_ensamble.id_radicado')
                ->where('control_ensamble.id', $datos->id)
                ->value('id_radicado');

            if ($tipoUser == 'ensamble' || $tipoUser == 'ensamblador') {
                $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                    ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                    ->join('ordenes_produccion_ensamble_responsables', 'ordenes_produccion_ensamble_responsables.id_orden_produccion', '=', 'ordenes_produccion_radicados.id')
                    ->select(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.numero_estructura',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_estructuras',
                        'ordenes_produccion_radicados.estado_ensamble',
                        'ordenes_produccion_radicados.actividad',
                        DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as sistema_produccion')
                    )
                    ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                    ->where('ordenes_produccion_ensamble_responsables.id_responsable', $idUsuario)
                    ->whereNotIn('ordenes_produccion_radicados.actividad', [0, 10, 11, 12, 8, 14, 15])
                    ->where('ordenes_produccion_radicados.estado_ensamble', '!=', 2)
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    ->distinct() // Evita duplicados si hay múltiples responsables
                    ->get()
                    ->map(function ($item) {
                        $item->nombres_responsables = DB::table('ordenes_produccion_ensamble_responsables')
                            ->join('users', 'users.id', '=', 'ordenes_produccion_ensamble_responsables.id_responsable')
                            ->where('ordenes_produccion_ensamble_responsables.id_orden_produccion', $item->id)
                            ->pluck('users.name')
                            ->implode(' - ');
                        $item->estadoAcordion = false;
                        $item->materiales = [];
                        $item->seleccionado = false;
                        return $item;
                    });
            }else{
                $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                    ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                    ->select(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.numero_estructura',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_estructuras',
                        'ordenes_produccion_radicados.estado_ensamble',
                        'ordenes_produccion_radicados.actividad',
                        DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as sistema_produccion')
                    )
                    ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                    ->whereNotIn('ordenes_produccion_radicados.actividad', [0, 10, 11, 12, 8, 14, 15])
                    ->where('ordenes_produccion_radicados.estado_ensamble', '!=', 2)
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('ordenes_produccion_ensamble_responsables')
                            ->whereRaw('ordenes_produccion_ensamble_responsables.id_orden_produccion = ordenes_produccion_radicados.id');
                    })
                    ->get()
                    ->map(function ($item) {
                        $item->nombres_responsables = DB::table('ordenes_produccion_ensamble_responsables')
                            ->join('users', 'users.id', '=', 'ordenes_produccion_ensamble_responsables.id_responsable')
                            ->where('ordenes_produccion_ensamble_responsables.id_orden_produccion', $item->id)
                            ->pluck('users.name')
                            ->implode(' - ');
                        $item->estadoAcordion = false;
                        $item->materiales = [];
                        $item->seleccionado = false;
                        return $item;
                    });
            }

            $materiales = DB::table('materiales as m')
                ->leftJoin('solicitudes_materiales_lines as sml', function($join) use ($id_radicado) {
                    $join->on('m.id', '=', 'sml.id_material')
                        ->where('sml.id_radicado', '=', $id_radicado);
                })
                ->where('m.id_radicado', $id_radicado)
                ->where('m.id_categoria_material', 1)
                ->where('m.estado', '!=', 0)
                ->select(
                    'm.id',
                    'm.referencia',
                    'm.id_radicado',
                    'm.descripcion',
                    DB::raw('m.cantidad as cantidad_real'),
                    DB::raw('(m.cantidad - COALESCE(SUM(sml.cantidad_solicitada), 0)) as cantidad'),
                    DB::raw('(m.cantidad - COALESCE(SUM(sml.cantidad_solicitada), 0)) as cantidadold'),
                    DB::raw('false as seleccionado'),
                    DB::raw('0 as cantidad_solicitada')
                )
                ->groupBy('m.id', 'm.referencia', 'm.id_radicado', 'm.descripcion', 'm.cantidad')
                ->get();

            $consecutivo = DB::table('solicitudes_materiales')
                ->orderBy('id', 'desc')
                ->value('consecutivo');
            $consecutivo = $consecutivo ? str_pad((int)$consecutivo + 1, 3, "0", STR_PAD_LEFT) : "001";
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se obtuvieron las órdenes de producción del radicado.",
                "Tipo" => "success",
                "ordenes_produccion_radicados" => $ordenes_produccion_radicados,
                "materiales"=> $materiales,
                "fecha" => date('Y-m-d H:i:s'),
                "consecutivo" => $consecutivo,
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
    public function ListarRadicadosSolicitudMateriales(){
        $datos = json_decode($_POST['data']);
        $tipoUser = $datos->tipoUser ?? null;
        $idUsuario = $datos->idUsuario ?? null;
        $radicados = [];
        try {
            if ($tipoUser == 'ensamble' || $tipoUser == 'ensamblador') {
                $radicados = DB::table('control_ensamble')
                    ->join('ordenes_produccion_radicados', 'ordenes_produccion_radicados.id_radicado', '=', 'control_ensamble.id_radicado')
                    ->join('radicaciones', 'control_ensamble.id_radicado', '=', 'radicaciones.id')
                    ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                    ->join('obras', 'contratos.idObra', '=', 'obras.id')
                    ->whereExists(function ($query) use ($idUsuario) {
                        // Alemnos una ordene_produccion_radicados tenga estado_ensamble diferente a 2
                        $query->select(DB::raw(1))
                            ->from('ordenes_produccion_ensamble_responsables')
                            ->whereRaw('ordenes_produccion_ensamble_responsables.id_orden_produccion = ordenes_produccion_radicados.id')
                            ->where('ordenes_produccion_radicados.estado_ensamble', '!=', 2)
                            ->where('ordenes_produccion_ensamble_responsables.id_responsable', $idUsuario);
                    })
                    ->whereIn("control_ensamble.estado", [2, 4])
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
                    ->orderBy('control_ensamble.consecutivo', 'asc')
                    ->get();
            } else {
                $radicados = DB::table('control_ensamble')
                    ->join('ordenes_produccion_radicados', 'ordenes_produccion_radicados.id_radicado', '=', 'control_ensamble.id_radicado')
                    ->join('radicaciones', 'control_ensamble.id_radicado', '=', 'radicaciones.id')
                    ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                    ->join('obras', 'contratos.idObra', '=', 'obras.id')
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('ordenes_produccion_ensamble_responsables')
                            ->whereRaw('ordenes_produccion_ensamble_responsables.id_orden_produccion = ordenes_produccion_radicados.id');
                    })
                    ->whereIn("control_ensamble.estado", [2, 4])
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('ordenes_produccion_radicados')
                            ->whereRaw('ordenes_produccion_radicados.id_radicado = control_ensamble.id_radicado')
                            ->where('ordenes_produccion_radicados.estado_ensamble', '!=', 2);
                    })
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
                    ->orderBy('control_ensamble.consecutivo', 'asc')
                    ->get();
            }
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se obtuvieron los radicados de ensamble.",
                "Tipo" => "success",
                "radicados" => $radicados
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
    public function ListarSolicitudesMateriales(){
        $datos = json_decode($_POST['data']);
        $tipoUser = $datos->tipoUser ?? Auth::user()->roles->first()->name;
        $idUsuario = $datos->idUsuario ?? null;
        $solicitudes_materiales = [];
        $codigo_radicado = $datos->filtro->codigo_radicado ?? null;
        $referencia_material = $datos->filtro->referencia_material ?? null;
        $descripcion_material = $datos->filtro->descripcion_material ?? null;
        $codigo_solicitud = $datos->filtro->codigo_solicitud ?? null;

        // Normalizar a minúsculas las variables de filtro
        $codigo_radicado = $codigo_radicado != null ? mb_strtolower($codigo_radicado, 'UTF-8') : null;
        $referencia_material = $referencia_material != null ? mb_strtolower($referencia_material, 'UTF-8') : null;
        $descripcion_material = $descripcion_material != null ? mb_strtolower($descripcion_material, 'UTF-8') : null;
        $codigo_solicitud = $codigo_solicitud != null ? mb_strtolower($codigo_solicitud, 'UTF-8') : null;
        $id_solicitante = $datos->filtro->id_solicitante ?? null;
        try {
            if ($tipoUser == 'ensamble' || $tipoUser == 'ensamblador') {
                $query = DB::table('solicitudes_materiales')
                    ->join('radicaciones', 'solicitudes_materiales.id_radicado', '=', 'radicaciones.id')
                    ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                    ->join('obras', 'contratos.idObra', '=', 'obras.id')
                    ->leftJoin('users', 'users.id', '=', 'solicitudes_materiales.id_usuario_crea')
                    ->where("solicitudes_materiales.id_usuario_crea", $idUsuario);

                if (!is_null($codigo_solicitud) && $codigo_solicitud != '') {
                    $query->whereRaw('LOWER(solicitudes_materiales.consecutivo) like ?', ['%' . $codigo_solicitud . '%']);
                }
                if (!is_null($codigo_radicado) && $codigo_radicado != '' && $codigo_solicitud == null) {
                    $query->whereRaw('LOWER(radicaciones.consecutivo) like ?', ['%' . $codigo_radicado . '%']);
                }
                if (
                    (!is_null($referencia_material) && $referencia_material != '' && $codigo_solicitud == null) ||
                    (!is_null($descripcion_material) && $descripcion_material != '' && $codigo_solicitud == null)
                ) {
                    $query
                        ->join('solicitudes_materiales_lines', 'solicitudes_materiales_lines.id_solicitud_material', '=', 'solicitudes_materiales.id')
                        ->join('materiales', 'materiales.id', '=', 'solicitudes_materiales_lines.id_material');
                    
                    if (!is_null($referencia_material) && $referencia_material != '' && $codigo_solicitud == null) {
                        $query->whereRaw('LOWER(materiales.referencia) like ?', ['%' . $referencia_material . '%']);
                    }
                    if (!is_null($descripcion_material) && $descripcion_material != '' && $codigo_solicitud == null) {
                        $query->whereRaw('LOWER(materiales.descripcion) like ?', ['%' . $descripcion_material . '%']);
                    }
                }

                $solicitudes_materiales = $query
                    ->select(
                        'solicitudes_materiales.id',
                        'solicitudes_materiales.consecutivo',
                        'solicitudes_materiales.fecha',
                        'solicitudes_materiales.estado',
                        'obras.nombre as nombre_obra',
                        'radicaciones.consecutivo as consecutivo_radicado',
                        'radicaciones.id as id_radicado',
                        'users.name as nombre_solicitante',
                        'solicitudes_materiales.is_recibido',
                    )
                    ->distinct()
                    ->get();

                // Optimización: una sola consulta para todas las solicitudes con pendiente por recibir (evita N+1)
                $idsSolicitudes = $solicitudes_materiales->pluck('id')->toArray();
                $idsPendienteRecibir = [];
                if (!empty($idsSolicitudes)) {
                    $idsPendienteRecibir = DB::table(DB::raw('solicitudes_materiales_movimientos as smm'))
                        ->join(DB::raw('(
                            SELECT id_solicitud_material, id_material, MAX(created_at) as max_created
                            FROM solicitudes_materiales_movimientos
                            GROUP BY id_solicitud_material, id_material
                        ) as ultimo'), function ($join) {
                            $join->on('smm.id_solicitud_material', '=', 'ultimo.id_solicitud_material')
                                ->on('smm.id_material', '=', 'ultimo.id_material')
                                ->on('smm.created_at', '=', 'ultimo.max_created');
                        })
                        ->whereIn('smm.id_solicitud_material', $idsSolicitudes)
                        ->where('smm.saldo_actual', '>', 0)
                        ->distinct()
                        ->pluck('smm.id_solicitud_material')
                        ->toArray();
                }

                $solicitudes_materiales = $solicitudes_materiales->map(function ($item) use ($idsPendienteRecibir) {
                    $item->seleccionado = false;
                    $item->tiene_pendiente_recibir = in_array($item->id, $idsPendienteRecibir);
                    return $item;
                });

            }else{
                // dd($codigo_solicitud, $codigo_radicado, $referencia_material, $descripcion_material, $id_solicitante);
                // Aplicar los filtros solicitados según los parámetros recibidos
                $query = DB::table('solicitudes_materiales')
                    ->join('radicaciones', 'solicitudes_materiales.id_radicado', '=', 'radicaciones.id')
                    ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                    ->join('obras', 'contratos.idObra', '=', 'obras.id')
                    ->leftJoin('users', 'users.id', '=', 'solicitudes_materiales.id_usuario_crea');

                if (!is_null($codigo_solicitud) && $codigo_solicitud != '') {
                    $query->whereRaw('LOWER(solicitudes_materiales.consecutivo) like ?', ['%' . $codigo_solicitud . '%']);
                }

                // Filtro por consecutivo_radicado si viene diferente de null
                if (!is_null($codigo_radicado) && $codigo_radicado != '' && $codigo_solicitud == null) {
                    $query->whereRaw('LOWER(radicaciones.consecutivo) like ?', ['%' . $codigo_radicado . '%']);
                }
                if (!is_null($id_solicitante) && $id_solicitante != 0 && $codigo_solicitud == null) {
                    $query->where('solicitudes_materiales.id_usuario_crea', $id_solicitante);
                }

                // Para referencia_material o descripcion_material, hay que relacionar solicitudes_materiales_lines y materiales
                if (
                    (!is_null($referencia_material) && $referencia_material != '' && $codigo_solicitud == null) ||
                    (!is_null($descripcion_material) && $descripcion_material != '' && $codigo_solicitud == null)
                ) {
                    $query
                        ->join('solicitudes_materiales_lines', 'solicitudes_materiales_lines.id_solicitud_material', '=', 'solicitudes_materiales.id')
                        ->join('materiales', 'materiales.id', '=', 'solicitudes_materiales_lines.id_material');

                    if (!is_null($referencia_material) && $referencia_material != '' && $codigo_solicitud == null) {
                        $query->whereRaw('LOWER(materiales.referencia) like ?', ['%' . $referencia_material . '%']);
                    }
                    if (!is_null($descripcion_material) && $descripcion_material != '' && $codigo_solicitud == null) {
                        $query->whereRaw('LOWER(materiales.descripcion) like ?', ['%' . $descripcion_material . '%']);
                    }
                }

                $solicitudes_materiales = $query
                    ->select(
                        'solicitudes_materiales.id',
                        'solicitudes_materiales.consecutivo',
                        'solicitudes_materiales.fecha',
                        'solicitudes_materiales.estado',
                        'obras.nombre as nombre_obra',
                        'radicaciones.consecutivo as consecutivo_radicado',
                        'radicaciones.id as id_radicado',
                        'users.name as nombre_solicitante',
                        'solicitudes_materiales.is_recibido'
                    )
                    ->distinct()
                    ->get();

                // Optimización: consultas masivas para evitar N+1
                $idsSolicitudes = $solicitudes_materiales->pluck('id')->toArray();
                $idsPendienteRecibir = [];
                $idsPendienteMercar = [];
                if (!empty($idsSolicitudes)) {
                    // Una sola consulta: solicitudes con al menos un material con saldo_actual > 0 (último movimiento por material)
                    $idsPendienteRecibir = DB::table(DB::raw('solicitudes_materiales_movimientos as smm'))
                        ->join(DB::raw('(
                            SELECT id_solicitud_material, id_material, MAX(created_at) as max_created
                            FROM solicitudes_materiales_movimientos
                            GROUP BY id_solicitud_material, id_material
                        ) as ultimo'), function ($join) {
                            $join->on('smm.id_solicitud_material', '=', 'ultimo.id_solicitud_material')
                                ->on('smm.id_material', '=', 'ultimo.id_material')
                                ->on('smm.created_at', '=', 'ultimo.max_created');
                        })
                        ->whereIn('smm.id_solicitud_material', $idsSolicitudes)
                        ->where('smm.saldo_actual', '>', 0)
                        ->distinct()
                        ->pluck('smm.id_solicitud_material')
                        ->toArray();

                    // Una sola consulta: solicitudes con material pendiente por mercar (cantidad_solicitada > cantidad_mercada)
                    $idsPendienteMercar = DB::table('solicitudes_materiales_lines as sml')
                        ->leftJoin(DB::raw('(
                            SELECT id_solicitud_material, id_material, SUM(cantidad) as cantidad_mercada
                            FROM solicitudes_materiales_movimientos
                            WHERE tipo_movimiento = 1
                            GROUP BY id_solicitud_material, id_material
                        ) as smm'), function ($join) {
                            $join->on('sml.id_solicitud_material', '=', 'smm.id_solicitud_material')
                                ->on('sml.id_material', '=', 'smm.id_material');
                        })
                        ->whereIn('sml.id_solicitud_material', $idsSolicitudes)
                        ->groupBy('sml.id_solicitud_material', 'sml.id_material', 'smm.cantidad_mercada')
                        ->havingRaw('SUM(sml.cantidad_solicitada) > COALESCE(smm.cantidad_mercada, 0)')
                        ->distinct()
                        ->pluck('sml.id_solicitud_material')
                        ->toArray();
                }

                $solicitudes_materiales = $solicitudes_materiales->map(function ($item) use ($idsPendienteRecibir, $idsPendienteMercar) {
                    $item->seleccionado = false;
                    $item->tiene_pendiente_recibir = in_array($item->id, $idsPendienteRecibir);
                    $item->tiene_pendiente_mercar = in_array($item->id, $idsPendienteMercar);
                    return $item;
                });
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se obtuvieron las solicitudes de materiales.",
                "Tipo" => "success",
                "solicitudes_materiales" => $solicitudes_materiales
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    // public function EnviarSolicitudMaterial(){
    //     $datos = json_decode($_POST['data']);
    //     try {
    //         $ultimo = solicitudes_materiales::orderBy('id', 'desc')->first();
    //         $consecutivoNum = $ultimo && is_numeric($ultimo->consecutivo) ? (int)$ultimo->consecutivo + 1 : 1;
    //         $consecutivo = str_pad($consecutivoNum, 3, "0", STR_PAD_LEFT);
    //         $id_usuario = (!empty($datos->idUsuario) && $datos->idUsuario > 0) ? $datos->idUsuario : Auth::user()->id;
    //         $solicitud_material = new solicitudes_materiales();
    //         $solicitud_material->id_radicado = $datos->id_radicado;
    //         $solicitud_material->id_orden_produccion = $datos->id_orden;
    //         $solicitud_material->consecutivo = $consecutivo;
    //         $solicitud_material->fecha = date('Y-m-d');
    //         $solicitud_material->estado = 1; // Estado inicial
    //         $solicitud_material->is_recibido = 0; // inicial
    //         $solicitud_material->id_usuario_crea = $id_usuario ;
    //         $solicitud_material->id_usuario_modifica = $id_usuario ;
    //         $solicitud_material->created_at = date('Y-m-d H:i:s');
    //         $solicitud_material->updated_at = date('Y-m-d H:i:s');
    //         $solicitud_material->save();
    //         foreach ($datos->materiales as $material) {
    //             $solicitud_material_detalle = new solicitudes_materiales_lines();
    //             $solicitud_material_detalle->id_radicado = $datos->id_radicado;
    //             $solicitud_material_detalle->id_solicitud_material = $solicitud_material->id;
    //             $solicitud_material_detalle->id_material = $material->id;
    //             $solicitud_material_detalle->cantidad = $material->cantidad_solicitar;
    //             $solicitud_material_detalle->estado = 1;
    //             $solicitud_material_detalle->id_usuario_crea = $id_usuario;
    //             $solicitud_material_detalle->id_usuario_modifica = $id_usuario;
    //             $solicitud_material_detalle->created_at = date('Y-m-d H:i:s');
    //             $solicitud_material_detalle->updated_at = date('Y-m-d H:i:s');
    //             $solicitud_material_detalle->save();
    //         }

    //         $mensaje = [
    //             "Titulo" => "Éxito",
    //             "Respuesta" => "La solicitud de materiales se ha enviado correctamente.",
    //             "Tipo" => "success"
    //         ];
    //     } catch (\Throwable $th) {
    //         dd($th); // Puedes descomentar esto para debug
    //         $mensaje = [
    //             "Titulo" => "Error",
    //             "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
    //             "Tipo" => "error"
    //         ];
    //     }
    //     return json_encode($mensaje);
    // }
    public function MostrarSolicitudMaterial(){
        $datos = json_decode($_POST['data']);
        $ordenes_produccion_radicados = [];
        $solicitud = null;
        $idSolicitud = $datos->id ?? null;
        try {
            // 1. Obtener la solicitud (cabecera)
            $solicitud = DB::table('solicitudes_materiales')
                ->join('radicaciones', 'solicitudes_materiales.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->leftJoin('users', 'users.id', '=', 'solicitudes_materiales.id_usuario_crea')
                ->select(
                    'solicitudes_materiales.id',
                    'solicitudes_materiales.consecutivo',
                    'solicitudes_materiales.fecha',
                    'solicitudes_materiales.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'users.name as nombre_solicitante',
                    'solicitudes_materiales.is_recibido'
                )
                ->where('solicitudes_materiales.id', $idSolicitud)
                ->first();

            // 2. Obtener órdenes + materiales en una sola consulta
            $ordenesConMateriales = DB::table('solicitudes_materiales_lines')
                ->join('ordenes_produccion_radicados', 'ordenes_produccion_radicados.id', '=', 'solicitudes_materiales_lines.id_orden_produccion')
                ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                ->join('materiales', 'materiales.id', '=', 'solicitudes_materiales_lines.id_material')
                ->where('solicitudes_materiales_lines.id_solicitud_material', $idSolicitud)
                ->select(
                    'ordenes_produccion_radicados.id as id_orden_produccion',
                    'ordenes_produccion_radicados.numero_estructura',
                    'ordenes_produccion_radicados.orden_produccion',
                    'ordenes_produccion_radicados.cantidad_estructuras',
                    'ordenes_produccion_radicados.estado_ensamble',
                    'ordenes_produccion_radicados.actividad',
                    DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as sistema_produccion'),
                    'solicitudes_materiales_lines.id as id_line',
                    'solicitudes_materiales_lines.id_radicado',
                    'materiales.referencia',
                    'materiales.descripcion',
                    'solicitudes_materiales_lines.cantidad_solicitada',
                    'solicitudes_materiales_lines.cantidad_recibida',
                    'solicitudes_materiales_lines.estado',
                    'materiales.id as id_material'
                )
                ->orderBy('materiales.referencia')
                ->orderBy('solicitudes_materiales_lines.estado')
                ->get()
                ->map(function ($item) use ($idSolicitud) {
                    // Consultar el último movimiento para saldo_actual (cantidad mercada)
                    $ultimoMovimiento = DB::table('solicitudes_materiales_movimientos')
                        ->where('id_solicitud_material', $idSolicitud)
                        ->where('id_material', $item->id_material)
                        ->orderByDesc('id')
                        ->first();
                    $item->cantidad_mercada = $ultimoMovimiento ? $ultimoMovimiento->saldo_actual : 0;
                    $item->cantidad_mercadaold = $item->cantidad_mercada; // Guardar el valor original
                    return $item;
                })
                ->groupBy('id_orden_produccion');

            // 3. Armar estructura final
            $ordenes_produccion_radicados = $ordenesConMateriales->map(function ($group) {
                $orden = $group->first();

                return [
                    'id'                    => $orden->id_orden_produccion,
                    'orden_produccion'      => $orden->orden_produccion,
                    'numero_estructura'     => $orden->numero_estructura,
                    'cantidad_estructuras'  => $orden->cantidad_estructuras,
                    'estado_ensamble'       => $orden->estado_ensamble,
                    'actividad'             => $orden->actividad,
                    'sistema_produccion'    => $orden->sistema_produccion,
                    'estadoAcordion'        => true,
                    'seleccionado'          => false,
                    'materiales'            => $group->map(function ($item) {
                        return [
                            'idSolicitudLine'     => $item->id_line,
                            'id_material'         => $item->id_material,
                            'id_radicado'         => $item->id_radicado,
                            'referencia'          => $item->referencia,
                            'descripcion'         => $item->descripcion,
                            'cantidad_solicitada' => $item->cantidad_solicitada,
                            'cantidad_mercada'    => $item->cantidad_mercada ?? 0,
                            'cantidad_mercadaold' => $item->cantidad_mercadaold ?? 0,
                            'cantidad_recibida'   => $item->cantidad_recibida ?? 0,
                            'cantidad_recibir'    => ($item->cantidad_mercada > $item->cantidad_solicitada - $item->cantidad_recibida) ? $item->cantidad_solicitada - $item->cantidad_recibida : $item->cantidad_mercada,
                            'estado'              => $item->estado,
                            'seleccionado'        => false,
                        ];
                    })->values(),
                ];
            })->values();



            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se obtuvieron los detalles de la solicitud de materiales.",
                "Tipo" => "success",
                "ordenes_produccion_radicados" => $ordenes_produccion_radicados,
                "solicitud" => $solicitud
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
    public function ConfirmarCantidadSolicitud(){
        $datos = json_decode($_POST['data']);
        $userId = Auth::id();
        $fechaActual = date("Y-m-d");
        $fechaHoraActual = date("Y-m-d H:i:s");
        $estado = $datos->estado_solicitud;
        DB::beginTransaction();
        try {
                // Insertar en detalles

                DB::table('solicitudes_materiales_lines_detalles')->insert([
                    'id_solicitud_material_line' => $datos->id,
                    'tipo' => 2,
                    'fecha' => $fechaActual,
                    'cantidad' => $datos->cantidad,
                    'id_usuario_crea' => $userId,
                    'id_usuario_modifica' => $userId,
                    'created_at' => $fechaHoraActual,
                    'updated_at' => $fechaHoraActual,
                ]);

                $line = DB::table('solicitudes_materiales_lines')
                    ->select('id_solicitud_material')
                    ->where('id', $datos->id)
                    ->first();
                if ($datos->estado != 2) {
                    // Obtener id_solicitud_material y actualizar la línea
                    DB::table('solicitudes_materiales_lines')
                        ->where('id', $datos->id)
                        ->update([
                            'estado' => $datos->estado,
                            'id_usuario_modifica' => $userId,
                            'updated_at' => $fechaHoraActual,
                        ]);

                    if($datos->estado_solicitud != 2){
                        // Verificar si todas las líneas están completadas
                        $allLinesCompleted = !DB::table('solicitudes_materiales_lines')
                            ->where('id_solicitud_material', $line->id_solicitud_material)
                            ->where('estado', '<>', 4)
                            ->exists();

                        // Actualizar estado de la solicitud principal
                        DB::table('solicitudes_materiales')
                            ->where('id', $line->id_solicitud_material)
                            ->update([
                                'estado' => $allLinesCompleted ? 4 : 3,
                                'updated_at' => $fechaHoraActual,
                                'id_usuario_modifica' => $userId,
                            ]);

                            $estado = $allLinesCompleted ? 4 : 3;

                    }
                }
                // ¿Existe alguna línea donde total gestionado != total confirmado?
                $diffExists = DB::table('solicitudes_materiales_lines as sml')
                ->leftJoin('solicitudes_materiales_lines_detalles as d', 'sml.id', '=', 'd.id_solicitud_material_line')
                ->where('sml.id_solicitud_material', $line->id_solicitud_material)
                ->selectRaw("
                    sml.id,
                    COALESCE(SUM(CASE WHEN d.tipo = 1 THEN d.cantidad ELSE 0 END), 0) AS total_gestionado,
                    COALESCE(SUM(CASE WHEN d.tipo = 2 THEN d.cantidad ELSE 0 END), 0) AS total_confirmado
                ")
                ->groupBy('sml.id')
                ->havingRaw('total_gestionado <> total_confirmado')
                ->exists();

                $allLinesMatched = !$diffExists;

                // Actualizar el campo is_recibido en la solicitud
                DB::table('solicitudes_materiales')
                ->where('id', $line->id_solicitud_material)
                ->update([
                    'is_recibido' => $allLinesMatched ? 1 : 0,
                    'updated_at' => $fechaHoraActual,
                    'id_usuario_modifica' => $userId,
                ]);


                // Obtener todos los registros de solicitudes_materiales_lines_detalles por id_solicitud_material_line
                $solicitudes_materiales_lines_detalles = DB::table('solicitudes_materiales_lines_detalles as sd')
                    ->leftJoin('users', 'sd.id_usuario_crea', '=', 'users.id')
                    ->where('sd.id_solicitud_material_line', $datos->id)
                    ->where('sd.tipo', 2)
                    ->select(
                        'sd.id',
                        'sd.fecha',
                        'sd.cantidad',
                        'users.name as nombre_responsable'
                    )
                    ->get();
            DB::commit();
                return json_encode([
                "Titulo" => "Éxito",
                "Respuesta" => "El material se confirmo correctamente.",
                "Tipo" => "success",
                "solicitudes_materiales_lines_detalles" => $solicitudes_materiales_lines_detalles,
                "estado_solicitud" => $estado
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return json_encode([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.",
                "Tipo" => "error"
            ]);
        }
    }
    public function ConfirmarMaterialSeleccionado(){
        $datos = json_decode($_POST['data'] ?? '{}');
        $userId = Auth::id();
        $fechaActual = date("Y-m-d");
        $fechaHoraActual = date("Y-m-d H:i:s");

        DB::beginTransaction();

        try {
            $idSolicitud = null;
            $detallesPorLinea = [];
            $hayEstado2 = false;

            foreach ($datos->registros as $registro) {
                $estado_solicitud = $registro->estado_solicitud;
                // Insertar en detalles (tipo = 2, confirmación)
                DB::table('solicitudes_materiales_lines_detalles')->insert([
                    'id_solicitud_material_line' => $registro->id,
                    'tipo'=> 2,
                    'fecha' => $fechaActual,
                    'cantidad' => $registro->cantidad,
                    'id_usuario_crea' => $userId,
                    'id_usuario_modifica' => $userId,
                    'created_at' => $fechaHoraActual,
                    'updated_at' => $fechaHoraActual,
                ]);

                // Obtener ID solicitud una sola vez
                if (is_null($idSolicitud)) {
                    $line = DB::table('solicitudes_materiales_lines')
                        ->select('id_solicitud_material')
                        ->where('id', $registro->id)
                        ->first();
                    $idSolicitud = $line->id_solicitud_material ?? null;
                }

                // Flag si algún registro viene en estado 2
                if (isset($registro->estado) && (int)$registro->estado === 2) {
                    $hayEstado2 = true;
                }

                // Actualizar línea con el estado recibido
                DB::table('solicitudes_materiales_lines')
                    ->where('id', $registro->id)
                    ->update([
                        'estado' => $registro->estado,
                        'id_usuario_modifica' => $userId,
                        'updated_at' => $fechaHoraActual,
                    ]);

                // Detalles actualizados de esta línea (solo tipo = 2)
                $detalles = DB::table('solicitudes_materiales_lines_detalles as sd')
                    ->leftJoin('users', 'sd.id_usuario_crea', '=', 'users.id')
                    ->where('sd.id_solicitud_material_line', $registro->id)
                    ->where('sd.tipo', 2)
                    ->select(
                        'sd.id',
                        'sd.fecha',
                        'sd.cantidad',
                        'users.name as nombre_responsable'
                    )
                    ->get();

                $detallesPorLinea[$registro->id] = $detalles;
            }

            // Si alguna línea quedó en estado 2 → solicitud = 2
            // De lo contrario, si TODAS las líneas están en 4 → solicitud = 4
            // Si no, solicitud = 3
            if ($estado_solicitud != 2) {
                $allLinesCompleted = !DB::table('solicitudes_materiales_lines')
                    ->where('id_solicitud_material', $idSolicitud)
                    ->where('estado', '<>', 4)
                    ->exists();
                $estadoSolicitud = $hayEstado2 ? 2 : ($allLinesCompleted ? 4 : 3);
                if ($estadoSolicitud != 2) {
                    DB::table('solicitudes_materiales')
                        ->where('id', $idSolicitud)
                        ->update([
                            'estado' => $estadoSolicitud,
                            'updated_at' => $fechaHoraActual,
                            'id_usuario_modifica' => $userId,
                        ]);
                }
            }else{
                $estadoSolicitud = $estado_solicitud;
            }

            // ¿Existe alguna línea donde total gestionado != total confirmado?
            $diffExists = DB::table('solicitudes_materiales_lines as sml')
                ->leftJoin('solicitudes_materiales_lines_detalles as d', 'sml.id', '=', 'd.id_solicitud_material_line')
                ->where('sml.id_solicitud_material', $idSolicitud)
                ->selectRaw("
                    sml.id,
                    COALESCE(SUM(CASE WHEN d.tipo = 1 THEN d.cantidad ELSE 0 END), 0) AS total_gestionado,
                    COALESCE(SUM(CASE WHEN d.tipo = 2 THEN d.cantidad ELSE 0 END), 0) AS total_confirmado
                ")
                ->groupBy('sml.id')
                ->havingRaw('total_gestionado <> total_confirmado')
                ->exists();

            $allLinesMatched = !$diffExists;

            // Actualizar el campo is_recibido en la solicitud
            DB::table('solicitudes_materiales')
                ->where('id', $idSolicitud)
                ->update([
                    'is_recibido' => $allLinesMatched ? 1 : 0,
                    'updated_at' => $fechaHoraActual,
                    'id_usuario_modifica' => $userId,
                ]);

            DB::commit();

            return response()->json([
                "Titulo" => "Éxito",
                "Respuesta" => "Los materiales fueron confirmados correctamente.",
                "Tipo" => "success",
                "estado_solicitud" => $estadoSolicitud,
                "solicitudes_materiales_lines_detalles" => $detallesPorLinea,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            return response()->json([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.",
                "Tipo" => "error"
            ]);
        }
    }
    public function ListarSolicitudesGestionadas()
    {
        try {
            // Solo las solicitudes que tengan algo pendiente por recibir:
            $idsConPendiente = DB::table('solicitudes_materiales_movimientos')
                ->select('id_solicitud_material')
                ->whereIn('id', function($q) {
                    // Para cada solicitud y material, tomar el id del último movimiento
                    $q->select(DB::raw('MAX(id)'))
                        ->from('solicitudes_materiales_movimientos')
                        ->groupBy('id_solicitud_material', 'id_material');
                })
                ->where('saldo_actual', '>', 0)
                ->groupBy('id_solicitud_material')
                ->pluck('id_solicitud_material')
                ->toArray();

            // Necesitamos obtener la fecha del último movimiento tipo_movimiento = 1 (gestión)
            $movimientosRecientesSub = DB::table('solicitudes_materiales_movimientos as smm')
                ->select(
                    'smm.id_solicitud_material',
                    DB::raw('MAX(smm.updated_at) as fecha_ultimo_movimiento')
                )
                ->where('smm.tipo_movimiento', 1)
                ->whereIn('smm.id_solicitud_material', $idsConPendiente)
                ->groupBy('smm.id_solicitud_material');

            $solicitudes_materiales = DB::table('solicitudes_materiales')
                ->join('radicaciones', 'radicaciones.id', '=', 'solicitudes_materiales.id_radicado')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->leftJoin('users', 'users.id', '=', 'solicitudes_materiales.id_usuario_crea')
                ->leftJoinSub($movimientosRecientesSub, 'movimientos_recientes', function($join) {
                    $join->on('solicitudes_materiales.id', '=', 'movimientos_recientes.id_solicitud_material');
                })
                ->where('solicitudes_materiales.estado', 2)
                ->whereIn('solicitudes_materiales.id', $idsConPendiente)
                ->select(
                    'solicitudes_materiales.id',
                    'solicitudes_materiales.consecutivo',
                    'solicitudes_materiales.fecha',
                    'solicitudes_materiales.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'users.name as nombre_solicitante',
                    'solicitudes_materiales.id_usuario_crea as id_solicitante',
                    DB::raw('movimientos_recientes.fecha_ultimo_movimiento')
                )
                ->orderByDesc(DB::raw('movimientos_recientes.fecha_ultimo_movimiento'))
                ->distinct()
                ->get();

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se obtuvieron las solicitudes gestionadas.",
                "Tipo" => "success",
                "solicitudes_materiales" => $solicitudes_materiales
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    // Solicitudes Materiales Funciones
    public function GuardarSolicitudMaterial(){
        $datos = json_decode($_POST['data']);
        $idUsuario = (!empty($datos->idUsuario) && $datos->idUsuario > 0) ? $datos->idUsuario : Auth::user()->id;
        $idRadicado = $datos->id_radicado ?? null;
        $ordenes_produccion_radicados = $datos->ordenes_produccion ?? [];
        try {
            DB::beginTransaction();
            $ultimo = solicitudes_materiales::orderBy('id', 'desc')->first();
            $consecutivoNum = $ultimo && is_numeric($ultimo->consecutivo) ? (int)$ultimo->consecutivo + 1 : 1;
            $consecutivo = str_pad($consecutivoNum, 3, "0", STR_PAD_LEFT);
            $solicitud_material = new solicitudes_materiales();
            $solicitud_material->id_radicado = $idRadicado;
            $solicitud_material->consecutivo = $consecutivo;
            $solicitud_material->fecha = date('Y-m-d');
            $solicitud_material->estado = 1; // Estado inicial
            $solicitud_material->is_recibido = 0; // inicial
            $solicitud_material->id_usuario_crea = $idUsuario;
            $solicitud_material->id_usuario_modifica = $idUsuario;
            $solicitud_material->created_at = date('Y-m-d H:i:s');
            $solicitud_material->updated_at = date('Y-m-d H:i:s');
            $solicitud_material->save();

            foreach ($ordenes_produccion_radicados as $orden) {
                $idOrdenProduccion = $orden->id ?? null;
                $idSolicitud = $solicitud_material->id;
                $materiales = $orden->materiales ?? [];
                if ($idOrdenProduccion && !empty($materiales)) {

                    foreach ($materiales as $material) {
                        $idMaterial = $material->id ?? null;
                        $cantidadSolicitada = $material->cantidad_solicitada ?? 0;

                        // Nuevo Registro en solicitudes_materiales_lines
                        $solicitud_material_line = new solicitudes_materiales_lines();
                        $solicitud_material_line->id_radicado = $idRadicado;
                        $solicitud_material_line->id_orden_produccion = $idOrdenProduccion;
                        $solicitud_material_line->id_solicitud_material = $idSolicitud;
                        $solicitud_material_line->id_material = $idMaterial;
                        $solicitud_material_line->cantidad_solicitada = $cantidadSolicitada;
                        $solicitud_material_line->estado = 1;
                        $solicitud_material_line->id_usuario_crea = $idUsuario;
                        $solicitud_material_line->id_usuario_modifica = $idUsuario;
                        $solicitud_material_line->created_at = date('Y-m-d H:i:s');
                        $solicitud_material_line->updated_at = date('Y-m-d H:i:s');
                        $solicitud_material_line->save();
                    }
                }
            }
            DB::commit();

            return json_encode([
                "Titulo" => "Éxito",
                "Respuesta" => "La solicitud de materiales se ha guardado correctamente.",
                "Tipo" => "success"
            ]);
        } catch (\Throwable $th) {
            return json_encode([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error",
                "error" => $th->getMessage(), // Opcional: para depuración
            ]);
        }
    }

    public function MostrarSolicitudMaterialAgrupado(){
        $datos = json_decode($_POST['data']);
        $idSolicitud = $datos->id ?? null;
        $solicitudes_materiales_lines = [];
        $solicitud = null;
        try {
            $solicitud = DB::table('solicitudes_materiales')
                ->join('radicaciones', 'solicitudes_materiales.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->leftJoin('users', 'users.id', '=', 'solicitudes_materiales.id_usuario_crea')
                ->select(
                    'solicitudes_materiales.id',
                    'solicitudes_materiales.consecutivo',
                    'solicitudes_materiales.fecha',
                    'solicitudes_materiales.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'users.name as nombre_solicitante',
                    'solicitudes_materiales.is_recibido'
                )
                ->where('solicitudes_materiales.id', $idSolicitud)
                ->first();

            // 🔹 OBTENER LOS SISTEMAS ÚNICOS RELACIONADOS
            $sistemas = DB::table('solicitudes_materiales_lines')
                ->join('ordenes_produccion_radicados', 'solicitudes_materiales_lines.id_orden_produccion', '=', 'ordenes_produccion_radicados.id')
                ->join('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                ->where('solicitudes_materiales_lines.id_solicitud_material', $idSolicitud)
                ->pluck('produccion_sistemas.descripcion')
                ->filter()
                ->unique()
                ->implode(', ');

            $solicitud->sistemas_produccion = $sistemas;


            // Obtener los materiales agrupados
            $solicitudes_materiales_lines = DB::table('solicitudes_materiales_lines')
                ->join('materiales', 'materiales.id', '=', 'solicitudes_materiales_lines.id_material')
                ->where('solicitudes_materiales_lines.id_solicitud_material', $idSolicitud)
                ->select(
                    'materiales.id',
                    'materiales.referencia',
                    'materiales.descripcion',
                    'materiales.codigo as codigo_sap',
                    DB::raw('SUM(solicitudes_materiales_lines.cantidad_solicitada) as cantidad_solicitada'),
                    DB::raw('SUM(COALESCE(solicitudes_materiales_lines.cantidad_recibida, 0)) as cantidad_recibida'),
                    DB::raw('GROUP_CONCAT(solicitudes_materiales_lines.id_orden_produccion) as ids_ordenes_produccion')
                )
                ->groupBy('materiales.id', 'materiales.referencia', 'materiales.descripcion')
                ->get()
                ->map(function ($item) use ($idSolicitud) {
                    // Obtener los estados de las líneas para este material
                    $estados = DB::table('solicitudes_materiales_lines')
                        ->where('id_solicitud_material', $idSolicitud)
                        ->where('id_material', $item->id)
                        ->pluck('estado');

                    // Lógica de estado agrupado
                    if ($estados->every(fn($estado) => $estado == 1)) {
                        $item->estado = 1;
                    } elseif ($estados->contains(2)) {
                        $item->estado = 2;
                    } elseif ($estados->every(fn($estado) => $estado == 3)) {
                        $item->estado = 3;
                    } else {
                        $item->estado = 1; // Si hay mezcla de estados distintos a los anteriores
                    }

                    $item->ids_ordenes_produccion = array_map('intval', explode(',', $item->ids_ordenes_produccion));
                    $item->seleccionado = false;
                    if ($item->estado == 1) {
                        $item->cantidad_mercada = $item->cantidad_solicitada;
                        $item->cantidad_mercadaold = 0;
                    } else {
                        $ultimoMovimiento = DB::table('solicitudes_materiales_movimientos')
                            ->where('id_solicitud_material', $idSolicitud)
                            ->where('id_material', $item->id)
                            ->orderByDesc('id')
                            ->first();
                        $item->cantidad_mercada = $ultimoMovimiento ? $ultimoMovimiento->saldo_actual : 0;
                        $item->cantidad_mercadaold = $item->cantidad_mercada;

                        if($item->cantidad_mercada == 0){
                            $item->cantidad_mercada = $item->cantidad_solicitada - $item->cantidad_recibida;
                        }
                    }

                    return $item;
                });

            return json_encode([
                "Titulo" => "Éxito",
                "Respuesta" => "Se obtuvieron los materiales agrupados correctamente.",
                "Tipo" => "success",
                "solicitud" => $solicitud,
                "materiales_agrupados" => $solicitudes_materiales_lines
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return json_encode([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ]);
        }
    }
    public function GuardarMaterialMercado()
    {
        $datos = json_decode($_POST['data']);
        $idSolicitud = $datos->idSolicitud ?? null;
        $idMaterial = $datos->idMaterial ?? null;
        $nuevoMercado = $datos->cantidadMercada ?? 0;
        $idUsuario = auth()->id();
        $destinatariosSMS = [];
        $is_recibido = 0;

        try {
            DB::beginTransaction();
            if (!$idSolicitud || !$idMaterial) {
                return response()->json([
                    "Titulo" => "Error",
                    "Respuesta" => "ID de solicitud o material no proporcionado.",
                    "Tipo" => "error"
                ]);
            }

            // 1️⃣ Último movimiento del material
            $ultimo = DB::table('solicitudes_materiales_movimientos')
                ->where('id_solicitud_material', $idSolicitud)
                ->where('id_material', $idMaterial)
                ->orderByDesc('id')
                ->first();

            $saldoAnterior = $ultimo ? $ultimo->saldo_actual : 0;

            // 2️⃣ Totales solicitados y recibidos
            $totalSolicitado = DB::table('solicitudes_materiales_lines')
                ->where('id_solicitud_material', $idSolicitud)
                ->where('id_material', $idMaterial)
                ->sum('cantidad_solicitada');

            $totalRecibido = DB::table('solicitudes_materiales_movimientos')
                ->where('id_solicitud_material', $idSolicitud)
                ->where('id_material', $idMaterial)
                ->where('modulo', 2) // producción
                ->sum('cantidad');


            // 4️⃣ Calcular diferencia y determinar tipo de movimiento
            $diferencia = $nuevoMercado - $saldoAnterior;

            if ($diferencia == 0) {
                return response()->json([
                    "Titulo" => "Info",
                    "Respuesta" => "No hay cambios en la cantidad mercada.",
                    "Tipo" => "info"
                ]);
            }

            // Si la diferencia es positiva → entrada (tipo_movimiento = 1)
            // Si la diferencia es negativa → salida (tipo_movimiento = 2)
            $tipoMovimiento = $diferencia > 0 ? 1 : 2;
            $cantidadMovimiento = abs($diferencia);

            // 5️⃣ Calcular el nuevo saldo
            if ($tipoMovimiento == 1) {
                // Entrada (mercado / ajuste positivo)
                $saldoActual = $saldoAnterior + $cantidadMovimiento;
            } else {
                // Salida (ajuste negativo)
                $saldoActual = $saldoAnterior - $cantidadMovimiento;
            }

            // 6️⃣ Insertar nuevo registro de movimiento
            DB::table('solicitudes_materiales_movimientos')->insert([
                'id_solicitud_material' => $idSolicitud,
                'id_material' => $idMaterial,
                'modulo' => 1,
                'tipo_movimiento' => $tipoMovimiento, // 1=Entrada, 2=Salida
                'cantidad' => $cantidadMovimiento,
                'saldo_anterior' => $saldoAnterior,
                'saldo_actual' => $saldoActual,
                'id_usuario_crea' => $idUsuario,
                'id_usuario_modifica' => $idUsuario,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);


            $is_recibido = DB::table('solicitudes_materiales')
                ->where('id', $idSolicitud)
                ->value('is_recibido');

            // 7️⃣ Actualizar estado de solcitud material y lines a 2 yt en solciitud material la bandera de is_recibido a 0
            DB::table('solicitudes_materiales')
                ->where('id', $idSolicitud)
                ->update([
                    'estado' => 2,
                    'is_recibido' => 0,
                    'id_usuario_modifica' => $idUsuario,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            DB::table('solicitudes_materiales_lines')
                ->where('id_solicitud_material', $idSolicitud)
                ->where('id_material', $idMaterial)
                ->where('estado', '<>', 3) // No actualizar si ya está en estado 3
                ->update([
                    'estado' => 2,
                    'id_usuario_modifica' => $idUsuario,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            // Buscar los usuarios con role_id = 43 y tomar el campo telefono
            $destinatariosSMS = DB::table('users')
                ->join('role_user', 'users.id', '=', 'role_user.user_id')
                ->where('role_user.role_id', 43)
                ->whereNotNull('users.telefono')
                ->pluck('users.telefono')
                ->toArray();

            // Consultar el nombre del usuario que creo la solicitud
            $idCreador = DB::table('solicitudes_materiales')
                ->where('id', $idSolicitud)
                ->value('id_usuario_crea');
            $nombreCreador = DB::table('users')
                ->where('id', $idCreador)
                ->value('name');
            $nombreCreador = $nombreCreador ?? 'N/A';
            DB::commit();

            return response()->json([
                "Titulo" => "Éxito",
                "Respuesta" => "Movimiento registrado correctamente.",
                "Tipo" => "success",
                "saldoAnterior" => $saldoAnterior,
                "nuevoSaldo" => $saldoActual,
                "tipoMovimiento" => $tipoMovimiento,
                "cantidadMovimiento" => $cantidadMovimiento,
                "destinatariosSMS" => $destinatariosSMS,
                "is_recibido" => $is_recibido,
                "nombreCreador" => $nombreCreador,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error",
                "error" => $th->getMessage(),
            ]);
        }
    }
    public function MercarMaterialesSeleccionados(){
        $datos = json_decode($_POST['data']);
        $idUsuario = auth()->id();
        $idSolicitud = $datos->idSolicitud ?? null;
        $materiales = $datos->materiales ?? [];
        $destinatariosSMS = [];
        $is_recibido = 0;
        try {
            DB::beginTransaction();

            $is_recibido = DB::table('solicitudes_materiales')
                ->where('id', $idSolicitud)
                ->value('is_recibido');
            foreach ($materiales as $material) {
                $idMaterial = $material->idMaterial ?? null;
                $nuevoMercado = $material->cantidadMercada ?? 0;

                if (!$idSolicitud || !$idMaterial) {
                    DB::rollBack();
                    return response()->json([
                        "Titulo" => "Error",
                        "Respuesta" => "ID de solicitud o material no proporcionado.",
                        "Tipo" => "error"
                    ]);
                }

                // 1️⃣ Último movimiento del material
                $ultimo = DB::table('solicitudes_materiales_movimientos')
                    ->where('id_solicitud_material', $idSolicitud)
                    ->where('id_material', $idMaterial)
                    ->orderByDesc('id')
                    ->first();

                $saldoAnterior = $ultimo ? $ultimo->saldo_actual : 0;

                // 2️⃣ Totales solicitados y recibidos
                $totalSolicitado = DB::table('solicitudes_materiales_lines')
                    ->where('id_solicitud_material', $idSolicitud)
                    ->where('id_material', $idMaterial)
                    ->sum('cantidad_solicitada');

                $totalRecibido = DB::table('solicitudes_materiales_movimientos')
                    ->where('id_solicitud_material', $idSolicitud)
                    ->where('id_material', $idMaterial)
                    ->where('modulo', 2) // producción
                    ->sum('cantidad');

                // 4️⃣ Calcular diferencia y determinar tipo de movimiento
                $diferencia = $nuevoMercado - $saldoAnterior;

                if ($diferencia == 0) {
                    continue; // No hay cambios, pasar al siguiente material
                }
                // Si la diferencia es positiva → entrada (tipo_movimiento = 1)
                // Si la diferencia es negativa → salida (tipo_movimiento = 2)
                $tipoMovimiento = $diferencia > 0 ? 1 : 2;
                $cantidadMovimiento = abs($diferencia);
                // 5️⃣ Calcular el nuevo saldo
                if ($tipoMovimiento == 1) {
                    // Entrada (mercado / ajuste positivo)
                    $saldoActual = $saldoAnterior + $cantidadMovimiento;
                } else {
                    // Salida (ajuste negativo)
                    $saldoActual = $saldoAnterior - $cantidadMovimiento;
                }
                // 6️⃣ Insertar nuevo registro de movimiento
                DB::table('solicitudes_materiales_movimientos')->insert([
                    'id_solicitud_material' => $idSolicitud,
                    'id_material' => $idMaterial,
                    'modulo' => 1,
                    'tipo_movimiento' => $tipoMovimiento, // 1=Entrada, 2=Salida
                    'cantidad' => $cantidadMovimiento,
                    'saldo_anterior' => $saldoAnterior,
                    'saldo_actual' => $saldoActual,
                    'id_usuario_crea' => $idUsuario,
                    'id_usuario_modifica' => $idUsuario,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                // 7️⃣ Actualizar estado de solcitud material y lines a 2 yt en solciitud material la bandera de is_recibido a 0
                DB::table('solicitudes_materiales')
                    ->where('id', $idSolicitud)
                    ->update([
                        'estado' => 2,
                        'is_recibido' => 0,
                        'id_usuario_modifica' => $idUsuario,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                DB::table('solicitudes_materiales_lines')
                    ->where('id_solicitud_material', $idSolicitud)
                    ->where('id_material', $idMaterial)
                    ->where('estado', '<>', 3) // No actualizar si ya está en estado 3
                    ->update([
                        'estado' => 2,
                        'id_usuario_modifica' => $idUsuario,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
            }

            // Buscar los usuarios con role_id = 43 y tomar el campo telefono
            $destinatariosSMS = DB::table('users')
                ->join('role_user', 'users.id', '=', 'role_user.user_id')
                ->where('role_user.role_id', 43)
                ->whereNotNull('users.telefono')
                ->pluck('users.telefono')
                ->toArray();
            // Consultar el nombre del usuario que creo la solicitud
            $idCreador = DB::table('solicitudes_materiales')
                ->where('id', $idSolicitud)
                ->value('id_usuario_crea');
            $nombreCreador = DB::table('users')
                ->where('id', $idCreador)
                ->value('name');
            $nombreCreador = $nombreCreador ?? 'N/A';
            DB::commit();
            return response()->json([
                "Titulo" => "Éxito",
                "Respuesta" => "Los movimientos se registraron correctamente.",
                "Tipo" => "success",
                "destinatariosSMS" => $destinatariosSMS,
                "is_recibido" => $is_recibido,
                "nombreCreador" => $nombreCreador,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error",
                "error" => $th->getMessage(),
            ]);
        }
    }
    public function ConsultarSolicitudesSeleccionadas(){
        $datos = json_decode($_POST['data']);
        $idsSolicitudes = $datos->idsSolicitudes ?? [];
        $solicitudes = [];
        try {
            $solicitudes = DB::table('solicitudes_materiales')
                ->join('radicaciones', 'solicitudes_materiales.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->leftJoin('users', 'users.id', '=', 'solicitudes_materiales.id_usuario_crea')
                ->whereIn('solicitudes_materiales.id', $idsSolicitudes)
                ->select(
                    'solicitudes_materiales.id',
                    'solicitudes_materiales.consecutivo',
                    'solicitudes_materiales.fecha',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'users.name as nombre_solicitante'
                )
                ->get()
                ->map(function ($solicitud) {
                    // Agrupar líneas por material para cada solicitud
                    $materiales = DB::table('solicitudes_materiales_lines')
                        ->join('materiales', 'materiales.id', '=', 'solicitudes_materiales_lines.id_material')
                        ->leftJoin('ordenes_produccion_radicados', 'solicitudes_materiales_lines.id_orden_produccion', '=', 'ordenes_produccion_radicados.id')
                        ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                        ->where('solicitudes_materiales_lines.id_solicitud_material', $solicitud->id)
                        ->select(
                            'materiales.id as id_material',
                            'materiales.referencia',
                            'materiales.descripcion',
                            'materiales.codigo as codigo_sap',
                            DB::raw('SUM(solicitudes_materiales_lines.cantidad_solicitada) as cantidad_solicitada'),
                            DB::raw('SUM(COALESCE(solicitudes_materiales_lines.cantidad_recibida, 0)) as cantidad_recibida'),
                            DB::raw('GROUP_CONCAT(solicitudes_materiales_lines.id_orden_produccion) as ids_ordenes_produccion'),
                            DB::raw('GROUP_CONCAT(DISTINCT produccion_sistemas.descripcion) as sistemas_produccion')
                        )
                        ->groupBy('materiales.id', 'materiales.referencia', 'materiales.descripcion')
                        ->get()
                        ->map(function ($material) use ($solicitud) {
                            // Consultar el último movimiento para saldo_actual (cantidad mercada)
                            $ultimoMovimiento = DB::table('solicitudes_materiales_movimientos')
                                ->where('id_solicitud_material', $solicitud->id)
                                ->where('id_material', $material->id_material)
                                ->orderByDesc('id')
                                ->first();
                            $material->cantidad_mercada = $ultimoMovimiento ? $ultimoMovimiento->saldo_actual : 0;
                            $material->cantidad_mercadaold = $material->cantidad_mercada;
                            return $material;
                        });

                    // 🔹 Consolidar los sistemas únicos de todos los materiales
                    $sistemasUnicos = $materiales
                        ->pluck('sistemas_produccion') // obtenemos todas las cadenas "A,B,C"
                        ->filter() // eliminamos nulls o vacíos
                        ->flatMap(function ($cadena) {
                            return array_map('trim', explode(',', $cadena)); // separamos por coma
                        })
                        ->unique() // quitamos duplicados
                        ->implode(', '); // unimos nuevamente con comas

                    $solicitud->sistemas_produccion = $sistemasUnicos;

                    $solicitud->materiales = $materiales;
                    return $solicitud;
                });
            return json_encode([
                "Titulo" => "Éxito",
                "Respuesta" => "Se obtuvieron las solicitudes seleccionadas correctamente.",
                "Tipo" => "success",
                "solicitudes" => $solicitudes
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return json_encode([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ]);
        }
    }
    public function RecibirMaterial(){
        $datos = json_decode($_POST['data']);
        $idSolicitudLine = $datos->idSolicitudLine ?? null;
        $cantidadRecibir = $datos->cantidadRecibir ?? 0;
        $idUsuario = $datos->idUsuario ?? auth()->id();
        try {
            DB::beginTransaction();
            if (!$idSolicitudLine) {
                return json_encode([
                    "Titulo" => "Error",
                    "Respuesta" => "ID de línea de solicitud no proporcionado.",
                    "Tipo" => "error"
                ]);
            }

            // 1️⃣ Obtener la línea de solicitud
            $line = DB::table('solicitudes_materiales_lines')
                ->where('id', $idSolicitudLine)
                ->first();

            if (!$line) {
                return json_encode([
                    "Titulo" => "Error",
                    "Respuesta" => "Línea de solicitud no encontrada.",
                    "Tipo" => "error"
                ]);
            }

            // 2️⃣ Validar que la cantidad a recibir no exceda la solicitada
            $cantidadSolicitada = $line->cantidad_solicitada;
            $cantidadRecibidaActual = $line->cantidad_recibida ?? 0;
            $nuevaCantidadRecibida = $cantidadRecibidaActual + $cantidadRecibir;

            if ($nuevaCantidadRecibida > $cantidadSolicitada) {
                return json_encode([
                    "Titulo" => "Error",
                    "Respuesta" => "La cantidad a recibir excede la cantidad solicitada.",
                    "Tipo" => "error"
                ]);
            }

            // 3️⃣ Actualizar la línea con la nueva cantidad recibida
            DB::table('solicitudes_materiales_lines')
                ->where('id', $idSolicitudLine)
                ->update([
                    'cantidad_recibida' => $nuevaCantidadRecibida,
                    'estado' => ($nuevaCantidadRecibida == $cantidadSolicitada) ? 3 : 2, // 3=Completado, 2=Parcial
                    'id_usuario_modifica' => $idUsuario,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            // Datos para el movimiento
            $idSolicitud = $line->id_solicitud_material;
            $idMaterial = $line->id_material;
            // Último movimiento del material
            $ultimo = DB::table('solicitudes_materiales_movimientos')
                ->where('id_solicitud_material', $idSolicitud)
                ->where('id_material', $idMaterial)
                ->orderByDesc('id')
                ->first();
            $saldoAnterior = $ultimo ? $ultimo->saldo_actual : 0;
            $saldoActual = $saldoAnterior - $cantidadRecibir;

            // 4️⃣ Insertar en solicitudes_materiales_movimientos de recepción
            DB::table('solicitudes_materiales_movimientos')->insert([
                    'id_solicitud_material' => $idSolicitud,
                    'id_material' => $idMaterial,
                    'modulo' => 2,
                    'tipo_movimiento' => 2, // 1=Entrada, 2=Salida
                    'cantidad' => $cantidadRecibir,
                    'saldo_anterior' => $saldoAnterior,
                    'saldo_actual' => $saldoActual,
                    'id_usuario_crea' => $idUsuario,
                    'id_usuario_modifica' => $idUsuario,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            // 5️⃣ Actualizar el estado de la solicitud principal si todas las líneas están completas
            $linesPendientes = DB::table('solicitudes_materiales_lines')
                ->where('id_solicitud_material', $idSolicitud)
                ->where('estado', '<>', 3) // No completadas
                ->exists();
            $estadoSolicitud = 2;
            if (!$linesPendientes) {
                $estadoSolicitud = 3; // Completada
            }
            DB::table('solicitudes_materiales')
                    ->where('id', $idSolicitud)
                    ->update([
                        'estado' => $estadoSolicitud,
                        'is_recibido' => 1,
                        'id_usuario_modifica' => $idUsuario,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
            // Necesito que busque el material y tome el KeyRiga
            $material = DB::table('materiales')
                ->where('id', $idMaterial)
                ->first();
            $KeyRiga = null;

            if ($material) {
                $KeyRiga = $material->KeyRiga ?? null;
            }
            if ($KeyRiga) {
                // Buscar el registro en la base skala_materiales (usa la conexión del modelo)
                $consolidado = consolidadosMateriales::on('mysql_materiales')->where('KeyRiga', $KeyRiga)->first();

                if ($consolidado) {
                    // Asegurar que cantidad_entregada no sea null
                    $cantidadActual = (int) ($consolidado->cantidad_entregada ?? 0);
                    $cantidadNueva  = $cantidadActual + (int) $cantidadRecibir;

                    // Actualizar campos
                    $consolidado->update([
                        'cantidad_entregada' => $cantidadNueva,
                        'fecha_hora_ultima_entrega' => date('Y-m-d H:i:s'),
                    ]);
                }
            }
            DB::commit();

            return json_encode([
                "Titulo" => "Éxito",
                "Respuesta" => "Material recibido correctamente.",
                "Tipo" => "success",
                "saldoActual" => $saldoActual,
                "cantidadRecibida" => $nuevaCantidadRecibida,
                "estadoLine" => ($nuevaCantidadRecibida == $cantidadSolicitada) ? 3 : 2,
                "estadoSolicitud" => $estadoSolicitud
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return json_encode([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error",
                "error" => $th->getMessage(),
            ]);
        }
    }
    public function RecibirMaterialSeleccionado()
    {
        $datos = json_decode($_POST['data']);
        $idUsuario = $datos->idUsuario ?? auth()->id();
        $materiales = $datos->materiales ?? [];

        try {
            DB::beginTransaction();

            // 🔹 Arreglos para acumular resultados
            $resultadosLines = [];
            $saldosPorMaterial = [];

            foreach ($materiales as $material) {
                $idSolicitudLine = $material->idSolicitudLine ?? null;
                $cantidadRecibir = $material->cantidadRecibir ?? 0;

                if (!$idSolicitudLine) {
                    DB::rollBack();
                    return response()->json([
                        "Titulo" => "Error",
                        "Respuesta" => "ID de línea de solicitud no proporcionado.",
                        "Tipo" => "error"
                    ]);
                }

                // 1️⃣ Obtener la línea de solicitud
                $line = DB::table('solicitudes_materiales_lines')->where('id', $idSolicitudLine)->first();
                if (!$line) {
                    DB::rollBack();
                    return response()->json([
                        "Titulo" => "Error",
                        "Respuesta" => "Línea de solicitud no encontrada.",
                        "Tipo" => "error"
                    ]);
                }

                $cantidadSolicitada = $line->cantidad_solicitada;
                $cantidadRecibidaActual = $line->cantidad_recibida ?? 0;
                $nuevaCantidadRecibida = $cantidadRecibidaActual + $cantidadRecibir;

                // 2️⃣ Validar que no exceda la solicitada
                if ($nuevaCantidadRecibida > $cantidadSolicitada) {
                    DB::rollBack();
                    return response()->json([
                        "Titulo" => "Error",
                        "Respuesta" => "La cantidad a recibir excede la cantidad solicitada.",
                        "Tipo" => "error"
                    ]);
                }

                // 3️⃣ Actualizar línea
                $estadoLine = ($nuevaCantidadRecibida == $cantidadSolicitada) ? 3 : 2; // 3=Completado, 2=Parcial
                DB::table('solicitudes_materiales_lines')
                    ->where('id', $idSolicitudLine)
                    ->update([
                        'cantidad_recibida' => $nuevaCantidadRecibida,
                        'estado' => $estadoLine,
                        'id_usuario_modifica' => $idUsuario,
                        'updated_at' => now(),
                    ]);

                // Datos base para movimiento
                $idSolicitud = $line->id_solicitud_material;
                $idMaterial = $line->id_material;

                // 4️⃣ Obtener saldo anterior (último movimiento del mismo material)
                $ultimoMovimiento = DB::table('solicitudes_materiales_movimientos')
                    ->where('id_solicitud_material', $idSolicitud)
                    ->where('id_material', $idMaterial)
                    ->orderByDesc('id')
                    ->first();

                $saldoAnterior = $ultimoMovimiento ? $ultimoMovimiento->saldo_actual : 0;
                $saldoActual = $saldoAnterior - $cantidadRecibir;

                // Guardar saldo actual en arreglo temporal
                $saldosPorMaterial[$idMaterial] = $saldoActual;

                // 5️⃣ Registrar movimiento
                DB::table('solicitudes_materiales_movimientos')->insert([
                    'id_solicitud_material' => $idSolicitud,
                    'id_material' => $idMaterial,
                    'modulo' => 2,
                    'tipo_movimiento' => 2, // 1=Entrada, 2=Salida
                    'cantidad' => $cantidadRecibir,
                    'saldo_anterior' => $saldoAnterior,
                    'saldo_actual' => $saldoActual,
                    'id_usuario_crea' => $idUsuario,
                    'id_usuario_modifica' => $idUsuario,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // 6️⃣ Guardar resultado de línea actual
                $resultadosLines[] = [
                    'idSolicitudLine' => $idSolicitudLine,
                    'estado' => $estadoLine,
                    'cantidad_recibida' => $nuevaCantidadRecibida,
                ];

                // 7️⃣ Actualizar estado de la solicitud principal
                $linesPendientes = DB::table('solicitudes_materiales_lines')
                    ->where('id_solicitud_material', $idSolicitud)
                    ->where('estado', '<>', 3)
                    ->exists();

                $estadoSolicitud = $linesPendientes ? 2 : 3;
                DB::table('solicitudes_materiales')
                    ->where('id', $idSolicitud)
                    ->update([
                        'estado' => $estadoSolicitud,
                        'is_recibido' => 1,
                        'id_usuario_modifica' => $idUsuario,
                        'updated_at' => now(),
                    ]);

                // Necesito que busque el material y tome el KeyRiga
                $material = DB::table('materiales')
                    ->where('id', $idMaterial)
                    ->first();
                $KeyRiga = null;

                if ($material) {
                    $KeyRiga = $material->KeyRiga ?? null;
                }
                if ($KeyRiga) {
                    // Buscar el registro en la base skala_materiales (usa la conexión del modelo)
                    $consolidado = consolidadosMateriales::on('mysql_materiales')->where('KeyRiga', $KeyRiga)->first();

                    if ($consolidado) {
                        // Asegurar que cantidad_entregada no sea null
                        $cantidadActual = (int) ($consolidado->cantidad_entregada ?? 0);
                        $cantidadNueva  = $cantidadActual + (int) $cantidadRecibir;

                        // Actualizar campos
                        $consolidado->update([
                            'cantidad_entregada' => $cantidadNueva,
                            'fecha_hora_ultima_entrega' => date('Y-m-d H:i:s'),
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                "Titulo" => "Éxito",
                "Respuesta" => "Materiales recibidos correctamente.",
                "Tipo" => "success",
                "estadoSolicitud" => $estadoSolicitud ?? null,
                "lines" => $resultadosLines,
                "saldosPorMaterial" => $saldosPorMaterial
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error",
                "Error" => $th->getMessage(),
            ]);
        }
    }
    public function DistribuirCantidadMaterial(){
        $datos = json_decode($_POST['data']);  // Recibimos los datos enviados por Vue.js
        $ordenesSeleccionadas = $datos->ordenesSeleccionadas ?? [];
        $materiales = $datos->materiales ?? [];
    
        try {
            // Comenzamos a calcular la distribución para cada material
            $resultados = [];
    
            foreach ($materiales as $material) {
                $cantidadTotal = $material->cantidad_solicitada;
    
                if ($cantidadTotal > 0 && count($ordenesSeleccionadas) > 0) {
                    $numOrdenes = count($ordenesSeleccionadas);
    
                    // Verificamos si la cantidad solicitada es entera o tiene decimales
                    $esEntero = floor($cantidadTotal) == $cantidadTotal;  // Verifica si es entero
    
                    // Si es entero, distribuimos sin decimales
                    if ($esEntero) {
                        // La cantidad base será el número entero de la cantidad total dividido por las órdenes seleccionadas
                        $cantidadBase = floor($cantidadTotal / $numOrdenes);  // División exacta para enteros
                        // El residuo será la diferencia entre la cantidad total y la cantidad base por número de órdenes
                        $residuo = $cantidadTotal - ($cantidadBase * $numOrdenes);
    
                        // Si hay residuo, lo distribuimos de manera equitativa entre las órdenes
                        $materialDistribuido = [];
                        foreach ($ordenesSeleccionadas as $orden) {
                            // Asignar la cantidad base a cada orden
                            $materialDistribuido[] = [
                                'orden_id' => $orden->id,
                                'cantidad_solicitada' => $cantidadBase
                            ];
                        }
    
                        // Distribuir el residuo
                        $i = 0;
                        while ($residuo > 0) {
                            // Asignamos 1 unidad extra a las primeras órdenes
                            $materialDistribuido[$i % $numOrdenes]['cantidad_solicitada'] += 1;
                            $residuo -= 1;  // Reducir el residuo
                            $i++;
                        }
    
                    } else {
                        // Si es decimal, distribuimos con decimales
                        $cantidadBase = round($cantidadTotal / $numOrdenes, 2);  // Redondeo a 2 decimales
                        $residuo = round($cantidadTotal - ($cantidadBase * $numOrdenes), 2);  // Redondeo el residuo
    
                        // Guardamos la distribución por material
                        $materialDistribuido = [];
    
                        // Distribuir la cantidad base entre las órdenes seleccionadas
                        foreach ($ordenesSeleccionadas as $orden) {
                            $materialDistribuido[] = [
                                'orden_id' => $orden->id,
                                'cantidad_solicitada' => round($cantidadBase, 2)  // Redondear a 2 decimales
                            ];
                        }
    
                        // Distribuir el residuo de manera equitativa entre las órdenes seleccionadas
                        $i = 0;
                        while ($residuo > 0) {
                            // Si hay residuo, se añade 0.01 unidad a las órdenes cíclicamente
                            $materialDistribuido[$i % $numOrdenes]['cantidad_solicitada'] = round(
                                $materialDistribuido[$i % $numOrdenes]['cantidad_solicitada'] + 0.01, 2
                            );
                            $residuo -= 0.01;  // Reducir el residuo
                            $i++;
                        }
                    }
    
                    // Guardar la distribución de este material
                    $resultados[] = [
                        'material_id' => $material->id,
                        'distribucion' => $materialDistribuido,
                    ];
                }
            }
    
            // Devolver la respuesta con los materiales distribuidos
            return json_encode([
                "Tipo" => "success",
                "Respuesta" => "Cálculos realizados correctamente.",
                "materiales_distribuidos" => $resultados
            ]);
        } catch (\Throwable $th) {
            return json_encode([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error",
                "Error" => $th->getMessage(),
            ]);
        }
    }
      
    

}
