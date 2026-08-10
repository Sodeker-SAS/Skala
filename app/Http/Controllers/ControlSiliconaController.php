<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\ordenes_produccion_radicados;
use App\Services\NotificacionDevolucionService;
use App\Models\control_silicona;
use App\Models\control_calidad;
use App\Services\FlujoProduccionService;
use App\Services\AvanceProcesoService;
date_default_timezone_set('America/Bogota');
class ControlSiliconaController extends Controller
{
    public function index()
    {
        // Logic to display the silicone control page
        return view('control_silicona.index');
    }
    public function ListarControlSilicona(){
        $control_silicona = [];
        $operariosSilicona = [];
        try {
            // Paso 1: Obtener los registros principales
            $control_silicona = DB::table('control_silicona')
                ->join('radicaciones', 'control_silicona.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->select(
                    DB::raw('MIN(control_silicona.id) as id'),
                    'control_silicona.id_radicado',
                    'control_silicona.estado',
                    'obras.id as id_obra',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_silicona.fecha',
                    'control_silicona.consecutivo'
                )
                ->groupBy(
                    'control_silicona.id_radicado',
                    'control_silicona.estado',
                    'obras.id',
                    'obras.nombre',
                    'radicaciones.consecutivo',
                    'control_silicona.fecha',
                    'control_silicona.consecutivo'
                )
                ->get();

            // Paso 2: Obtener todos los adjuntos de tipo 2 en una sola consulta
            $idsRadicados = $control_silicona->pluck('id_radicado')->unique()->toArray();

            $adjuntos = DB::table('ingenierias_adjuntos')
                ->where('tipo_documento', 2)
                ->whereIn('id_radicacion', $idsRadicados)
                ->get()
                ->groupBy('id_radicacion');

            // Paso 3: Asociar los adjuntos a cada item
            foreach ($control_silicona as $item) {
                $item->adjuntos = $adjuntos[$item->id_radicado] ?? collect(); // colección vacía si no hay
            }

            // Paso 4: Novedades pendientes de silicona (proceso = 4) por radicado
            $novedadesPorRadicado = DB::table('ordenes_produccion_radicados_novedades as n')
                ->join('ordenes_produccion_radicados as op', 'n.id_orden_produccion', '=', 'op.id')
                ->whereIn('op.id_radicado', $idsRadicados)
                ->where('n.estado', '1')
                ->where('n.proceso', '4')
                ->select('op.id_radicado', DB::raw('COUNT(n.id) as total'))
                ->groupBy('op.id_radicado')
                ->pluck('total', 'id_radicado');

            foreach ($control_silicona as $item) {
                $item->novedades_pendientes = (int) ($novedadesPorRadicado[$item->id_radicado] ?? 0);
            }


            $operariosSilicona = DB::table('users')
                ->select('id', 'name')
                ->where('estado', 1)
                ->whereIn('id', function ($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->whereIn('role_id', [53, 11, 44, 43]);
                })
                ->get();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control silicona de manera correcta","Tipo"=>"success","control_silicona"=>$control_silicona,"operariosSilicona"=>$operariosSilicona];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlSilicona(){
        $datos = json_decode($_POST['data']);
        try {
            $id_radicado = DB::table('control_silicona')
                ->select('control_silicona.id_radicado')
                ->where('control_silicona.id', $datos->id)
                ->value('id_radicado');

                $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                    ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                    ->select(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.numero_estructura',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_estructuras',
                        'ordenes_produccion_radicados.estado_ensamble',
                        'ordenes_produccion_radicados.estado_silicona',
                        'ordenes_produccion_radicados.actividad',
                        'ordenes_produccion_radicados.valor_liquidacion_ensamble',
                        'ordenes_produccion_radicados.created_at',
                        DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as sistema_produccion'),
                        'ordenes_produccion_radicados.origen',
                    )
                    ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                    ->where('ordenes_produccion_radicados.origen', 2)
                    ->whereNotIn('ordenes_produccion_radicados.actividad', [10, 11, 12, 8, 14, 15])
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    ->groupBy(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_estructuras'
                    )
                    ->orderByRaw("
                        CASE
                            -- 0: actividad = 0
                            WHEN ordenes_produccion_radicados.actividad = 0 THEN 0

                            -- 1: estado_silicona = 3
                            WHEN ordenes_produccion_radicados.estado_silicona = 3 THEN 1

                            -- 3: origen diferente de 2
                            WHEN ordenes_produccion_radicados.origen != 2 THEN 3

                            -- 4: ensamble no ha entregado ninguna pieza todavía. Con
                            -- entregas parciales no basta estado_ensamble != 2: una
                            -- orden a medio ensamblar ya tiene piezas que siliconar y
                            -- debe quedar arriba, no en la cola de otros procesos
                            WHEN (ordenes_produccion_radicados.estado_ensamble IS NULL
                                    OR ordenes_produccion_radicados.estado_ensamble IN (0, 1))
                                AND NOT EXISTS (
                                    SELECT 1 FROM ordenes_produccion_ensamble ope
                                    WHERE ope.id_orden_produccion = ordenes_produccion_radicados.id
                                        AND ope.ciclo = ordenes_produccion_radicados.ciclo_produccion
                                        AND ope.estado = 1
                                        AND ope.cantidad > 0
                                ) THEN 4

                            -- 2: estado_silicona IS NULL, 0 o 1
                            WHEN ordenes_produccion_radicados.estado_silicona IS NULL
                                OR ordenes_produccion_radicados.estado_silicona IN (0, 1) THEN 2
                            -- 5: estado_silicona = 2
                            WHEN ordenes_produccion_radicados.estado_silicona = 2 THEN 5

                            -- 6: cualquier otro caso
                            ELSE 6
                        END
                    ")
                    ->get()
                    ->map(function ($item) {
                        $item->seleccionado = false;
                        $item->nuevoResponsable = false;

                        // Obtener los ids_responsables desde la tabla ordenes_produccion_silicona
                        $ids_responsables = DB::table('ordenes_produccion_silicona')
                            ->where('id_orden_produccion', $item->id)
                            ->pluck('ids_responsables')
                            ->flatMap(function ($ids) {
                                return explode(',', $ids);
                            })
                            ->unique()
                            ->values();
                        // Obtener los nombres de los usuarios a partir de los IDs
                        $nombres_responsables = DB::table('users')
                                ->whereIn('id', $ids_responsables)
                                ->pluck('name')
                                ->join(' - ');
                        $item->responsables = $ids_responsables;
                        $item->nombres_responsables = $nombres_responsables;
                        $historialCalidad = DB::table('ordenes_produccion_calidad_historial')
                            ->where('id_orden_produccion', $item->id)
                            ->orderByDesc('id') // ordena del más reciente al más antiguo
                            ->first(['descripcion', 'piezas_devolucion']);
                        $item->formulario_calidad = $historialCalidad->descripcion ?? null;
                        // Piezas (consecutivos) que se devolvieron desde calidad.
                        $item->piezas_devolucion = $historialCalidad->piezas_devolucion ?? null;

                        // Novedades pendientes de silicona (proceso = 4) para el badge
                        $item->novedades_pendientes = DB::table('ordenes_produccion_radicados_novedades')
                            ->where('id_orden_produccion', $item->id)
                            ->where('estado', '1')
                            ->where('proceso', '4')
                            ->count();
                        return $item;
                    });
            // En qué proceso está realmente detenida cada orden, para que el estado
            // señale lo que falta y no simplemente el proceso anterior
            $ordenes_produccion_radicados = FlujoProduccionService::agregarProcesoPendiente($ordenes_produccion_radicados);
            // Silicona puede empezar con las piezas que ensamble ya entregó, sin
            // esperar a que la orden entera esté ensamblada. El avance trae lo que
            // silicona recibió, lo que ya lleva hecho y lo que le falta, para
            // que dos parciales no se revisen como si fueran uno
            $ordenes_produccion_radicados = AvanceProcesoService::agregarAvance($ordenes_produccion_radicados, 'silicona');

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function AsignarResponsableSilicona(){
        $datos = json_decode($_POST['data']);
        try {
            $ids_responsables = implode(',', $datos->ids_responsables);
            $id_orden = $datos->id_orden;
            $id_usuario = auth()->user()->id;

            // Solo se reasigna sobre un registro abierto. Desde que silicona trabaja
            // por parciales, el último registro puede ser una tanda ya cerrada y
            // pisarle los responsables borraría a quien la hizo: en ese caso se abre
            // una tanda nueva
            $ordenSilicona = DB::table('ordenes_produccion_silicona')
                ->where('id_orden_produccion', $id_orden)
                ->whereNull('fecha_fin')
                ->orderByDesc('id')
                ->first();

            $date = date('y-m-d H:i:s');

            if ($ordenSilicona) {
                // Actualizar el registro abierto
                DB::table('ordenes_produccion_silicona')
                    ->where('id', $ordenSilicona->id)
                    ->update([
                        'ids_responsables'     => $ids_responsables,
                        'estado'              => 1,
                        'id_usuario_modifica' => $id_usuario,
                        'updated_at'          => $date,
                    ]);
            } else {
                // Insertar un nuevo registro
                DB::table('ordenes_produccion_silicona')->insert([
                    'id_orden_produccion'  => $id_orden,
                    'ciclo'                => DB::table('ordenes_produccion_radicados')->where('id', $id_orden)->value('ciclo_produccion') ?: 1,
                    'fecha_inicio'                => date('y-m-d'),
                    'ids_responsables'      => $ids_responsables,
                    'estado'               => 1,
                    'id_usuario_crea'      => $id_usuario,
                    'id_usuario_modifica'  => $id_usuario,
                    'created_at'           => $date,
                    'updated_at'           => $date,
                ]);
            }

            //necesito que busqeu en ordenes_produccion_radciados por el id y actualice el campo de estado_silicona a 1 y la actividad a 9 solo si la actividad es igual a 1,2,3,4
            $ordenProduccion = ordenes_produccion_radicados::find($id_orden);
            $ordenProduccion->estado_silicona = 1;
            if (in_array($ordenProduccion->actividad, [1, 2, 3, 4])) {
                $ordenProduccion->actividad = 7; // Cambia la actividad a 9
            }
            $ordenProduccion->save();

            $id_radicado = $ordenProduccion->id_radicado;

            //buscar en control_silicona y actualizar el estado a 2 por el id_radciado
            DB::table('control_silicona')
                ->where('id_radicado', $id_radicado)
                ->where('estado', 1) // Asegurarse de que solo se actualice si el estado es 1
                ->update(['estado' => 2]);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se asigno el responsable de silicona de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    /**
     * Asigna responsable(s) a una orden que está en DEVOLUCIÓN en silicona,
     * manteniendo estado_silicona = 3. Se usa cuando una orden se devolvió a
     * silicona sin haber pasado antes por el proceso (por lo tanto sin
     * responsable): primero se debe asignar el responsable y solo después se
     * permite reenviar la devolución.
     */
    public function AsignarResponsableDevolucionSilicona(){
        $datos = json_decode($_POST['data']);
        try {
            $ids_responsables = implode(',', $datos->ids_responsables);
            $id_orden = $datos->id_orden;
            $id_usuario = auth()->user()->id;
            $date = date('y-m-d H:i:s');

            $ordenSilicona = DB::table('ordenes_produccion_silicona')
                ->where('id_orden_produccion', $id_orden)
                ->orderByDesc('id')
                ->first();

            if ($ordenSilicona) {
                DB::table('ordenes_produccion_silicona')
                    ->where('id', $ordenSilicona->id)
                    ->update([
                        'ids_responsables'    => $ids_responsables,
                        'id_usuario_modifica' => $id_usuario,
                        'updated_at'          => $date,
                    ]);
            } else {
                DB::table('ordenes_produccion_silicona')->insert([
                    'id_orden_produccion' => $id_orden,
                    'ciclo'                => DB::table('ordenes_produccion_radicados')->where('id', $id_orden)->value('ciclo_produccion') ?: 1,
                    'fecha_inicio'        => date('y-m-d'),
                    'ids_responsables'    => $ids_responsables,
                    'estado'              => 1,
                    'id_usuario_crea'     => $id_usuario,
                    'id_usuario_modifica' => $id_usuario,
                    'created_at'          => $date,
                    'updated_at'          => $date,
                ]);
            }

            // No se altera estado_silicona (permanece 3 = devolución) ni el
            // estado de control_silicona (permanece 4 = devolución).

            $responsables = array_values(array_filter(array_map('intval', $datos->ids_responsables)));
            $nombres = DB::table('users')->whereIn('id', $responsables)->pluck('name')->implode(' - ');

            $mensaje = [
                "Titulo"    => "Éxito",
                "Respuesta" => "Se asignó el responsable de la devolución de manera correcta",
                "Tipo"      => "success",
                "responsables"        => $responsables,
                "nombres_responsables" => $nombres,
            ];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function AsignarResponsableMultipleSilicona(){
        $datos = json_decode($_POST['data']);
        try {
            //son varias ordenes no solo una
            $ordenesProduccion = ordenes_produccion_radicados::whereIn('id', $datos->ids_ordenes)->get();
            $ids_responsables = implode(',', $datos->ids_responsables);

            foreach ($ordenesProduccion as $ordenProduccion) {
                $id_usuario = auth()->user()->id;

                $ordenSilicona = DB::table('ordenes_produccion_silicona')
                    ->where('id_orden_produccion', $ordenProduccion->id)
                    ->whereNull('fecha_fin')
                    ->orderByDesc('id')
                    ->first();

                $date = date('Y-m-d H:i:s'); // Usa 'Y' para año completo

                if ($ordenSilicona) {
                    // Actualizar el último registro existente
                    DB::table('ordenes_produccion_silicona')
                        ->where('id', $ordenSilicona->id)
                        ->whereNull('fecha_fin') // Asegurarse de que sea el último registro activo
                        ->update([
                            'ids_responsables'     => $ids_responsables,
                            'estado'              => 1,
                            'id_usuario_modifica' => $id_usuario,
                            'updated_at'          => $date,
                        ]);
                } else {
                    // Insertar un nuevo registro
                    DB::table('ordenes_produccion_silicona')->insert([
                        'id_orden_produccion'  => $ordenProduccion->id, // Aquí estaba el error
                        'ciclo'                => DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccion->id)->value('ciclo_produccion') ?: 1,
                        'fecha_inicio'                => date('Y-m-d'),
                        'ids_responsables'      => $ids_responsables,
                        'estado'               => 1,
                        'id_usuario_crea'      => $id_usuario,
                        'id_usuario_modifica'  => $id_usuario,
                        'created_at'           => $date,
                        'updated_at'           => $date,
                    ]);
                }
                // Actualizar estado_silicona y actividad solo si corresponde
                $ordenProduccion->estado_silicona = 1;
                if (in_array($ordenProduccion->actividad, [1, 2, 3, 4])) {
                    $ordenProduccion->actividad = 7;
                }
                $ordenProduccion->save();
                $id_radicado = $ordenProduccion->id_radicado;
            }
            //buscar en control_silicona y actualizar el estado a 2 por el id_radciado
            DB::table('control_silicona')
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
    public function GuardarDetalleControlSilicona(){
        $datos = json_decode($_POST['data']);
        try {
            $id_orden = $datos->id_orden;
            $id_usuario = auth()->user()->id;
            $date = date('Y-m-d H:i:s');
            $ids_responsables = implode(',', $datos->ids_responsables);
            $fecha_vencimiento = $datos->fecha_vencimiento ?? null;
            $lote = $datos->lote ?? null;

            // El registro es por piezas: se valida contra lo que ensamble entregó y
            // silicona todavía no ha trabajado, para no siliconar dos veces el mismo
            // parcial ni más piezas de las que llegaron
            $avance = AvanceProcesoService::avance('silicona', $id_orden);
            $cantidad = isset($datos->cantidad) ? (int) $datos->cantidad : 0;

            if ($cantidad <= 0) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "Debe ingresar la cantidad de piezas trabajadas.",
                    "Tipo" => "warning"
                ]);
            }

            if ($avance['recibido'] <= 0) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "Ensamble todavía no ha entregado piezas de esta orden.",
                    "Tipo" => "warning"
                ]);
            }

            if ($avance['pendiente'] <= 0) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "Esta orden ya tiene siliconadas las {$avance['recibido']} piezas que ensamble entregó.",
                    "Tipo" => "warning"
                ]);
            }

            if ($cantidad > $avance['pendiente']) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "La cantidad supera las piezas pendientes de silicona ({$avance['pendiente']}).",
                    "Tipo" => "warning"
                ]);
            }

            // Mientras queden piezas de la orden sin siliconar, silicona sigue
            // abierta: el estado lo decide el conteo y no el botón que se pulsó
            $siliconaCompleta = ($avance['procesado'] + $cantidad) >= $avance['total'];
            $estado_silicona = $siliconaCompleta ? 2 : 1;
            // Verificar si ya existe un registro activo para esta orden
            $ordenSilicona = DB::table('ordenes_produccion_silicona')
                ->where('id_orden_produccion', $id_orden)
                ->whereNull('fecha_fin')
                ->orderByDesc('id')
                ->first();
            $orden = DB::table('ordenes_produccion_silicona')
                ->where('id_orden_produccion', $id_orden)
                ->orderByDesc('id')
                ->first();
            $fechaInicio = $ordenSilicona ? $ordenSilicona->fecha_inicio : $orden->fecha_inicio ?? date('Y-m-d');
            $fechaFin = date('Y-m-d');
            $totalDias = round((strtotime($fechaFin) - strtotime($fechaInicio)) / (60 * 60 * 24));
            $idSilicona = null;
            if ($ordenSilicona) {
                // Actualizar registro existente
                DB::table('ordenes_produccion_silicona')
                    ->where('id', $ordenSilicona->id)
                    ->whereNull('fecha_fin')
                    ->update([
                        'fecha_fin'           => $fechaFin,
                        'ids_responsables'    => $ids_responsables,
                        'fecha_vencimiento' => $fecha_vencimiento,
                        'lote'                => $lote,
                        'observaciones'       => $datos->observaciones,
                        'cantidad'            => $cantidad,
                        'tipo'                => $datos->tipo,
                        'total_dias'          => $totalDias,
                        'id_usuario_modifica' => $id_usuario,
                        'updated_at'          => $date,
                    ]);
                $idSilicona = $ordenSilicona->id;
            } else {
                // Insertar nuevo registro
                $idSilicona = DB::table('ordenes_produccion_silicona')->insertGetId([
                    'id_orden_produccion'  => $id_orden,
                    'ciclo'                => DB::table('ordenes_produccion_radicados')->where('id', $id_orden)->value('ciclo_produccion') ?: 1,
                    'fecha_inicio'         => $fechaFin,
                    'fecha_fin'            => $fechaFin,
                    'estado'               => 1,
                    'fecha_vencimiento'    => $fecha_vencimiento,
                    'lote'                 => $lote,
                    'ids_responsables'     => $ids_responsables,
                    'cantidad'             => $cantidad,
                    'tipo'                 => $datos->tipo,
                    'total_dias'           => $totalDias,
                    'observaciones'        => $datos->observaciones,
                    'id_usuario_crea'      => $id_usuario,
                    'id_usuario_modifica'  => $id_usuario,
                    'created_at'           => $date,
                    'updated_at'           => $date,
                ]);
            }
            // Actualizar estado_silicona en ordenes_produccion_radicados
            $ordenProduccion = ordenes_produccion_radicados::find($id_orden);
            $ordenProduccion->estado_silicona = $estado_silicona;
            // Las piezas siliconadas pasan a calidad desde el primer parcial, aunque
            // silicona siga abierta por las que faltan: es el mismo criterio con el
            // que ensamble mueve la orden al entregar su primera tanda
            if (in_array($ordenProduccion->actividad, [1, 2, 3, 4, 7])) {
                $ordenProduccion->actividad = 9;
            }
            $ordenProduccion->save();
            $id_radicado = $ordenProduccion->id_radicado;
            // Evaluar estado global silicona
            $estadoSilicona = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                // ->where('actividad', '!=', 0)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->where('origen', 2)
                ->pluck('estado_silicona');
            if ($estadoSilicona->isNotEmpty()) {
                $estadoSilicona = $estadoSilicona->map(fn($estado) => (int) $estado);
                if ($estadoSilicona->every(fn($estado) => $estado == 2)) {
                    control_silicona::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => $id_usuario,
                            'updated_at' => $date
                        ]);
                } elseif ($estadoSilicona->contains(1) || $estadoSilicona->contains(2)) {
                    control_silicona::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => $id_usuario,
                            'updated_at' => $date
                        ]);
                }
            }
            // Generar control de calidad si aplica. Se crea con el primer parcial y
            // no al cerrar silicona: si esperara el cierre, las piezas ya siliconadas
            // no tendrían dónde revisarse hasta que llegaran todas
            $existeCalidad = control_calidad::where('id_radicado', $id_radicado)->exists();
            if (!$existeCalidad) {
                $control = control_calidad::orderBy('id', 'desc')->first();
                $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
                $radicadosCalidad = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->pluck('estado_calidad');
                $estado_calidad = 1;
                if ($radicadosCalidad->every(fn($estado) => $estado == 2)) {
                    $estado_calidad = 3;
                } elseif ($radicadosCalidad->contains(1) || $radicadosCalidad->contains(2)) {
                    $estado_calidad = 2;
                } elseif ($radicadosCalidad->every(fn($estado) => is_null($estado))) {
                    $estado_calidad = 1;
                }
                $control_calidad = new control_calidad();
                $control_calidad->id_control_origen = $idSilicona;
                $control_calidad->id_radicado = $id_radicado;
                $control_calidad->fecha = date('Y-m-d');
                $control_calidad->consecutivo = $consecutivo;
                $control_calidad->estado = $estado_calidad;
                $control_calidad->origen = 2;
                $control_calidad->id_usuario_crea = $id_usuario;
                $control_calidad->id_usuario_modifica = $id_usuario;
                $control_calidad->created_at = $date;
                $control_calidad->updated_at = $date;
                $control_calidad->save();
            }
            $avanceNuevo = AvanceProcesoService::avance('silicona', $id_orden);
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => $siliconaCompleta
                    ? "Se finalizó la silicona de manera correcta."
                    : "Se registraron {$cantidad} piezas. Quedan {$avanceNuevo['pendiente']} recibidas por siliconar y {$avanceNuevo['por_llegar']} por llegar de ensamble.",
                "Tipo" => "success",
                "estado_silicona" => $estado_silicona,
                "avance" => $avanceNuevo,
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ReenviarDevoluvionesSilicona(){
        $datos = json_decode($_POST['data']);
        try {
            $ordenProduccion = ordenes_produccion_radicados::find($datos->id_orden);
            $ordenProduccion->estado_silicona = 2; // Cambiar a 1 para indicar que se está reenviando
            $ordenProduccion->id_usuario_modifica = Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();

            // Marcar la devolución pendiente como gestionada (soporte informativo).
            DB::table('ordenes_produccion_devoluciones')
                ->where('id_orden_produccion', $ordenProduccion->id)
                ->where('proceso', 'silicona')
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
                'silicona'
            );

            $estadosSilicona = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                // ->where('actividad', '!=', 0)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->where('origen', 2)
                ->pluck('estado_silicona');

            if ($estadosSilicona->isNotEmpty()) {
                $estadosSilicona = $estadosSilicona->map(fn($estado) => (int) $estado);

                // Si alguno tiene estado_Silicona = 3 → actualizar a estado 4
                if ($estadosSilicona->contains(3)) {
                    control_silicona::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 4,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // Todos son 2 → actualizar a estado 3
                elseif ($estadosSilicona->every(fn($estado) => $estado == 2)) {
                    control_silicona::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // Si hay mezcla de 1 y 2 → actualizar a estado 2
                elseif ($estadosSilicona->contains(1) || $estadosSilicona->contains(2)) {
                    control_silicona::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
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
    public function FinalizarOrdenSilicona(){
        $datos = json_decode($_POST['data']);
        try{
            $id_orden = $datos->id_orden;
            $estado_silicona = $datos->estado_silicona;

            // Cerrar silicona con piezas sin trabajar dejaría fuera del proceso a las
            // que faltan: la orden tiene que seguir pendiente hasta que pasen todas
            $avance = AvanceProcesoService::avance('silicona', $id_orden);
            if ((int) $estado_silicona === 2 && !$avance['completo']) {
                $faltan = $avance['total'] - $avance['procesado'];
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "No se puede finalizar: faltan {$faltan} de las {$avance['total']} piezas de la orden por siliconar.",
                    "Tipo" => "warning"
                ]);
            }

            $ordenProduccion = ordenes_produccion_radicados::find($id_orden);
            $ordenProduccion->estado_silicona = $estado_silicona;
            if (in_array($ordenProduccion->actividad, [1, 2, 3, 4, 7]) && $estado_silicona == 2) {
                $ordenProduccion->actividad = 9; // Cambia la actividad a 9
            } else if (in_array($ordenProduccion->actividad, [1, 2, 3, 4]) && $estado_silicona != 2) {
                $ordenProduccion->actividad = 7; // Cambia la actividad a 7
            }
            $ordenProduccion->id_usuario_modifica = Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();
            //buscar el ultimo registro en ordenes_produccion_silicona y actalizar la fecha fin y total dias
            $ordenSilicona = DB::table('ordenes_produccion_silicona')
                ->where('id_orden_produccion', $id_orden)
                ->orderByDesc('id')
                ->first();
            $date = date('Y-m-d H:i:s');
            $totalDias = round((strtotime($date) - strtotime($ordenSilicona->fecha_inicio)) / (60 * 60 * 24));
            if ($ordenSilicona) {
                // Actualizar el último registro existente
                DB::table('ordenes_produccion_silicona')
                    ->where('id', $ordenSilicona->id)
                    ->whereNull('fecha_fin')
                    ->update([
                        'fecha_fin'           => $date,
                        'total_dias'          => $totalDias,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at'          => $date,
                    ]);
            }
            $id_radicado = $ordenProduccion->id_radicado;
            // Actualizar el estado en control_silicona
            $estadosSilicona = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                // ->where('actividad', '!=', 0)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->where('origen', 2)
                ->pluck('estado_silicona');

            if ($estadosSilicona->isNotEmpty()) {
                $estadosSilicona = $estadosSilicona->map(fn($estado) => (int) $estado);

                // Si alguno tiene estado_Silicona = 3 → actualizar a estado 4
                if ($estadosSilicona->contains(3)) {
                    control_silicona::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 4,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // Todos son 2 → actualizar a estado 3
                elseif ($estadosSilicona->every(fn($estado) => $estado == 2)) {
                    control_silicona::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // Si hay mezcla de 1 y 2 → actualizar a estado 2
                elseif ($estadosSilicona->contains(1) || $estadosSilicona->contains(2)) {
                    control_silicona::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
            }
            // Generar control de calidad si aplica
            $existeCalidad = control_calidad::where('id_radicado', $id_radicado)->exists();
            if ($estado_silicona == 2 && !$existeCalidad) {
                $control = control_calidad::orderBy('id', 'desc')->first();
                $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
                $radicadosCalidad = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->pluck('estado_calidad');
                $estado_calidad = 1;
                if ($radicadosCalidad->every(fn($estado) => $estado == 2)) {
                    $estado_calidad = 3;
                } elseif ($radicadosCalidad->contains(1) || $radicadosCalidad->contains(2)) {
                    $estado_calidad = 2;
                } elseif ($radicadosCalidad->every(fn($estado) => is_null($estado))) {
                    $estado_calidad = 1;
                }
                // Obtener correctamente el ID de control_silicona para id_control_origen
                $idSilicona = control_silicona::where('id_radicado', $id_radicado)->value('id');
                $control_calidad = new control_calidad();
                $control_calidad->id_control_origen = $idSilicona;
                $control_calidad->id_radicado = $id_radicado;
                $control_calidad->fecha = date('Y-m-d');
                $control_calidad->consecutivo = $consecutivo;
                $control_calidad->estado = $estado_calidad;
                $control_calidad->origen = 2;
                $control_calidad->id_usuario_crea = $id_usuario;
                $control_calidad->id_usuario_modifica = $id_usuario;
                $control_calidad->created_at = $date;
                $control_calidad->updated_at = $date;
                $control_calidad->save();
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se finalizó la orden de silicona de manera correcta.",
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
