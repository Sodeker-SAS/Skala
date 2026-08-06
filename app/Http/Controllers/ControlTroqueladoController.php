<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\control_troquelado;
use App\Models\control_corte;
use App\Models\control_ensamble;
use App\Models\User;
use App\Models\ordenes_produccion_radicados;
use App\Services\NotificacionDevolucionService;
use App\Models\ordenes_produccion_troquelado;
use App\Services\FlujoProduccionService;
date_default_timezone_set('America/Bogota');

class ControlTroqueladoController extends Controller
{
    public function index()
    {
        return view('control_troquelado.index');
    }
    public function ListarControlTroquelado(){
        $control_troquelado = [];
        try {
            $control_troquelado = DB::table('control_troquelado')
                ->join('radicaciones', 'control_troquelado.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->select(
                    DB::raw('MIN(control_troquelado.id) as id'), // o MAX si prefieres
                    'control_troquelado.id_radicado',
                    'control_troquelado.estado',
                    'obras.id as id_obra',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_troquelado.fecha',
                    'control_troquelado.consecutivo'
                )
                ->groupBy('control_troquelado.id_radicado', 'control_troquelado.estado', 'obras.id', 'obras.nombre', 'radicaciones.consecutivo')
                ->get();
            // Paso 2: Obtener todos los adjuntos de tipo 2 en una sola consulta
            $idsRadicados = $control_troquelado->pluck('id_radicado')->unique()->toArray();

            $adjuntos = DB::table('ingenierias_adjuntos')
                ->where('tipo_documento', 2)
                ->whereIn('id_radicacion', $idsRadicados)
                ->get()
                ->groupBy('id_radicacion');

            // Paso 3: Asociar los adjuntos a cada item
            foreach ($control_troquelado as $item) {
                $item->adjuntos = $adjuntos[$item->id_radicado] ?? collect(); // colección vacía si no hay
            }

            // Paso 4: Novedades pendientes de troquelado (proceso = 2) por radicado
            $novedadesPorRadicado = DB::table('ordenes_produccion_radicados_novedades as n')
                ->join('ordenes_produccion_radicados as op', 'n.id_orden_produccion', '=', 'op.id')
                ->whereIn('op.id_radicado', $idsRadicados)
                ->where('n.estado', '1')
                ->where('n.proceso', '2')
                ->select('op.id_radicado', DB::raw('COUNT(n.id) as total'))
                ->groupBy('op.id_radicado')
                ->pluck('total', 'id_radicado');

            foreach ($control_troquelado as $item) {
                $item->novedades_pendientes = (int) ($novedadesPorRadicado[$item->id_radicado] ?? 0);
            }

            $operariosTroquelado = DB::table('users')
                ->select('id', 'name')
                ->where('estado', 1)
                ->whereIn('id', function($query) {
                    $query->select('user_id')
                          ->from('role_user')
                          ->whereIn('role_id', [41, 42]);
                })
                ->get();
            
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control troquelado de manera correcta","Tipo"=>"success","control_troquelado"=>$control_troquelado,"operariosTroquelado"=>$operariosTroquelado];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlTroquelado(){
        $datos = json_decode($_POST['data']);
        try {
            $id_radicado = DB::table('control_troquelado')
                ->select('control_troquelado.id_radicado')
                ->where('control_troquelado.id', $datos->id)
                ->value('id_radicado');

                $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                    ->leftJoin('ordenes_produccion_troquelado', 'ordenes_produccion_radicados.id', '=', 'ordenes_produccion_troquelado.id_orden_produccion')
                    ->select(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.numero_estructura',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_perfiles_total',
                        'ordenes_produccion_radicados.estado_troquelado',
                        DB::raw('GROUP_CONCAT(DISTINCT ordenes_produccion_troquelado.ids_troqueladores SEPARATOR ",") as all_troqueladores'),
                        'ordenes_produccion_radicados.ids_troqueladores as ids_troqueladores_radicado',
                        'ordenes_produccion_radicados.fecha_inicio_troquelado',
                        'ordenes_produccion_radicados.estado_corte',
                        'ordenes_produccion_radicados.ciclo_produccion',
                        'ordenes_produccion_radicados.actividad',
                    )
                    ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                    ->whereNotIn('ordenes_produccion_radicados.actividad', [10, 11, 12, 8, 14, 15])
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    ->groupBy(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_perfiles_total'
                    )
                    ->orderByRaw('
                        CASE
                            WHEN ordenes_produccion_radicados.actividad = 0 THEN 0
                            ELSE 1
                        END,
                        CASE
                            WHEN ordenes_produccion_radicados.estado_troquelado = 3 THEN 0
                            WHEN ordenes_produccion_radicados.estado_troquelado IS NULL OR ordenes_produccion_radicados.estado_troquelado = 0 THEN 1
                            WHEN ordenes_produccion_radicados.estado_troquelado = 1 THEN 1
                            WHEN ordenes_produccion_radicados.estado_troquelado = 2 THEN 2
                            ELSE 3
                        END,
                        CASE
                            WHEN (ordenes_produccion_radicados.estado_troquelado IS NULL OR ordenes_produccion_radicados.estado_troquelado IN (0, 1)) AND ordenes_produccion_radicados.estado_corte != 2 THEN 0
                            WHEN (ordenes_produccion_radicados.estado_troquelado IS NULL OR ordenes_produccion_radicados.estado_troquelado IN (0, 1)) AND ordenes_produccion_radicados.estado_corte = 2 THEN 1
                            ELSE 2
                        END
                    ')

                    ->get()
                    ->map(function ($item) {
                        $item->seleccionado = false;
                        // Si no viene nada desde ordenes_produccion_corte, usamos el campo directo de radicados
                        $troqueladores_raw =  !empty($item->ids_troqueladores_radicado) ? $item->ids_troqueladores_radicado : $item->all_troqueladores;

                        if (!empty($troqueladores_raw)) {
                            $ids = array_filter(explode(',', $troqueladores_raw));
                            $ids = array_unique(array_map('intval', $ids));
                            $nombres = User::whereIn('id', $ids)->pluck('name')->toArray();
                        } else {
                            $ids = [];
                            $nombres = [];
                        }

                        $item->nuevos_troquelador = false;
                        $item->ids_troquelador = $ids;
                        $item->nombre_troquelador = implode(' - ', $nombres);

                        // Motivo de la devolución (formulario de calidad más reciente de la orden)
                        $historialCalidad = DB::table('ordenes_produccion_calidad_historial')
                            ->where('id_orden_produccion', $item->id)
                            ->orderByDesc('id')
                            ->first(['descripcion', 'piezas_devolucion']);
                        $item->formulario_calidad = $historialCalidad->descripcion ?? null;
                        // Piezas (consecutivos) que se devolvieron desde calidad.
                        $item->piezas_devolucion = $historialCalidad->piezas_devolucion ?? null;

                        // Novedades pendientes de troquelado (proceso = 2) para el badge
                        $item->novedades_pendientes = DB::table('ordenes_produccion_radicados_novedades')
                            ->where('id_orden_produccion', $item->id)
                            ->where('estado', '1')
                            ->where('proceso', '2')
                            ->count();
                        // Evaluar habilitadoTroquelado. Solo cuenta el corte del ciclo
                        // vigente: si la orden retrocedió, el corte de la vuelta anterior
                        // no habilita a troquelar de nuevo hasta volver a cortar
                        $hasFechaFin = DB::table('ordenes_produccion_corte')
                            ->where('id_orden_produccion', $item->id)
                            ->where('ciclo', $item->ciclo_produccion ?? 1)
                            ->whereNotNull('fecha_fin')
                            ->exists();

                        $item->habilitadoTroquelado = $item->estado_corte == 2 || $hasFechaFin;
                        return $item;
                    });
            // En qué proceso está realmente detenida cada orden, para que el estado
            // señale lo que falta y no simplemente el proceso anterior
            $ordenes_produccion_radicados = FlujoProduccionService::agregarProcesoPendiente($ordenes_produccion_radicados);

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ReenviarDevolucionesTroquelado(){
        $datos = json_decode($_POST['data']);
        try {
            $ordenProduccion = ordenes_produccion_radicados::find($datos->id_orden);
            // Confirmar la devolución: la orden vuelve a quedar finalizada en troquelado y avanza al siguiente proceso
            $ordenProduccion->estado_troquelado = 2;
            $ordenProduccion->id_usuario_modifica = Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();

            // Marcar la devolución pendiente como gestionada (soporte informativo).
            DB::table('ordenes_produccion_devoluciones')
                ->where('id_orden_produccion', $ordenProduccion->id)
                ->where('proceso', 'troquelado')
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
                'troquelado'
            );

            $estadosTroquelado = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->pluck('estado_troquelado');

            if ($estadosTroquelado->isNotEmpty()) {
                $estadosTroquelado = $estadosTroquelado->map(fn($estado) => (int) $estado);

                // 👉 Si alguno tiene estado_troquelado = 3 → la devolución sigue pendiente → estado 4
                if ($estadosTroquelado->contains(3)) {
                    control_troquelado::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 4,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // ✅ Todos son 2 → finalizado → estado 3
                elseif ($estadosTroquelado->every(fn($estado) => $estado === 2)) {
                    control_troquelado::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // 🔁 Si hay mezcla de 1 y 2 → en proceso → estado 2
                elseif ($estadosTroquelado->contains(1) || $estadosTroquelado->contains(2)) {
                    control_troquelado::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
            } else {
                // Si no hay registros activos, se consideran todos anulados → estado 3
                control_troquelado::where('id_radicado', $id_radicado)
                    ->update([
                        'estado' => 3,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se gestionó la devolución de manera correcta.",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function GuardarTroqueladorControlTroquelado(){
        $datos = json_decode($_POST['data']);
        try {
            //buscar en ordenes_produccion_radicados y actualizar ids_troqueladores
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id_orden)->first();
            // if ( $ordenProduccion->ids_troqueladores == null || $ordenProduccion->ids_troqueladores == '') {
            //     $ordenProduccion->fecha_inicio_troquelado = date('Y-m-d');
            // }
            $ordenProduccion->ids_troqueladores = implode(',', $datos->ids_troquelador);
            $ordenProduccion->save();
            // $fecha_inicio_troquelado = $ordenProduccion->fecha_inicio_troquelado;
            // control_troquelado::where('id_radicado', $ordenProduccion->id_radicado)
            // ->where('estado', 1)
            // ->update([
            //     'estado' => 1,
            //     'id_usuario_modifica' => Auth::user()->id,
            //     'updated_at' => date('Y-m-d H:i:s')
            // ]);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el detalle de manera correcta","Tipo"=>"success","id_radicado"=>$ordenProduccion->id_radicado];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function AsignarTroqueladorMultiple(){
        $datos = json_decode($_POST['data']);
        try {
            //son varias ordenes no solo una
            $ordenesProduccion = ordenes_produccion_radicados::whereIn('id', $datos->ids_ordenes)->get();
            foreach ($ordenesProduccion as $ordenProduccion) {
                $ordenProduccion->estado_troquelado = 1;
                if ($ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 1) {
                    $ordenProduccion->actividad = 3;
                }
                if ( $ordenProduccion->fecha_inicio_troquelado == null || $ordenProduccion->fecha_inicio_troquelado == '') {
                    $ordenProduccion->fecha_inicio_troquelado = date('Y-m-d');
                }
                $ordenProduccion->ids_troqueladores = implode(',', $datos->ids_troquelador);
                $ordenProduccion->id_usuario_modifica =  Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();
                control_troquelado::where('id_radicado', $ordenProduccion->id_radicado)
                ->where('estado', 1)
                ->update([
                    'estado' => 2,
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

                // Buscar si ya existe un registro en ordenes_produccion_troquelado abierto
                $troqueladoExistente = ordenes_produccion_troquelado::where('id_orden_produccion', $ordenProduccion->id)
                    ->whereNotNull('fecha_inicio')
                    ->whereNull('fecha_fin')
                    ->first();

                $troqueladores = implode(',', $datos->ids_troquelador);

                if ($troqueladoExistente) {
                    // Existe, actualizamos los troqueladores
                    $troqueladoExistente->ids_troqueladores = $troqueladores;
                    $troqueladoExistente->id_usuario_modifica = Auth::user()->id;
                    $troqueladoExistente->updated_at = date('Y-m-d H:i:s');
                    $troqueladoExistente->save();
                } else {
                    // No existe, creamos uno nuevo
                    ordenes_produccion_troquelado::create([
                        'id_orden_produccion' => $ordenProduccion->id,
                        'fecha_inicio' => $ordenProduccion->fecha_inicio_troquelado,
                        'fecha_fin' => null,
                        'total_dias' => 0,
                        'total_piezas' => 0,
                        'ids_troqueladores' => $troqueladores,
                        'observaciones' => null,
                        'estado' => 1,
                        'id_usuario_crea' => Auth::user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se asigno el troquelador/es de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }

        return json_encode($mensaje);

    }
    public function AsignarTroquelador(){
        $datos = json_decode($_POST['data']);
        try {
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id_orden)->first();
            $ordenProduccion->estado_troquelado = 1;
            if ($ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 1) {
                $ordenProduccion->actividad = 3;
            }
            if ( $ordenProduccion->fecha_inicio_troquelado == null || $ordenProduccion->fecha_inicio_troquelado == '') {
                $ordenProduccion->fecha_inicio_troquelado = date('Y-m-d');
            }
            $ordenProduccion->ids_troqueladores = implode(',', $datos->ids_troquelador);
            $ordenProduccion->id_usuario_modifica =  Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();

            control_troquelado::where('id_radicado', $ordenProduccion->id_radicado)
                ->where('estado', 1)
                ->update([
                    'estado' => 2,
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

            $troqueladores = implode(',', $datos->ids_troquelador);

            // Buscar si ya existe un troquelado abierto
            $troqueladoExistente = ordenes_produccion_troquelado::where('id_orden_produccion', $datos->id_orden)
                ->whereNotNull('fecha_inicio')
                ->whereNull('fecha_fin')
                ->first();
            if ($troqueladoExistente) {
                // Si existe, actualizamos los troqueladores
                $troqueladoExistente->ids_troqueladores = $troqueladores;
                $troqueladoExistente->id_usuario_modifica = Auth::user()->id;
                $troqueladoExistente->updated_at = date('Y-m-d H:i:s');
                $troqueladoExistente->save();
            } else {
                // Si no existe, creamos uno nuevo
                ordenes_produccion_troquelado::create([
                    'id_orden_produccion' => $datos->id_orden,
                    'fecha_inicio' => $ordenProduccion->fecha_inicio_troquelado,
                    'fecha_fin' => null,
                    'total_dias' => 0,
                    'total_piezas' => 0,
                    'ids_troqueladores' => $troqueladores,
                    'observaciones' => null,
                    'estado' => 1,
                    'id_usuario_crea' => Auth::user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se asigno el troquelador/es de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarDetalleControlTroquelado(){
        $datos = json_decode($_POST['data']);
        try {
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id_orden)->first();
            $ordenProduccion->estado_troquelado = $datos->estado_troquelado;
            if ($ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 1 || $ordenProduccion->actividad == 3) {
                $ordenProduccion->actividad = $datos->estado_troquelado == 1 ? 3 : 4;
            }
            $ordenProduccion->id_usuario_modifica =  Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();
            // Buscar si ya existe un registro pendiente de finalizar
            $registroTroquelado = ordenes_produccion_troquelado::where('id_orden_produccion', $datos->id_orden)
                ->whereNotNull('fecha_inicio')
                ->whereNull('fecha_fin')
                ->first();

            $fechaInicio = $datos->fecha_inicio ?? $ordenProduccion->fecha_inicio_troquelado;
            $fechaFin = date('Y-m-d');
            $troqueladores = implode(',', $datos->ids_troquelador);
            $totalDias = round((strtotime($fechaFin) - strtotime($fechaInicio)) / (60 * 60 * 24));

            if ($registroTroquelado) {
                // Si existe, actualizar
                $registroTroquelado->update([
                    'fecha_fin' => $fechaFin,
                    'total_dias' => $totalDias,
                    'total_piezas' => $datos->cantidad ?? null,
                    'ids_troqueladores' => $troqueladores,
                    'observaciones' => $datos->observaciones,
                    'estado' => 1,
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            } else {
                // Si no existe, crear
                $registroTroquelado = ordenes_produccion_troquelado::create([
                    'id_orden_produccion' => $datos->id_orden,
                    'fecha_inicio' => $fechaInicio,
                    'fecha_fin' => $fechaFin,
                    'total_dias' => $totalDias,
                    'total_piezas' => $datos->cantidad,
                    'ids_troqueladores' => $troqueladores,
                    'observaciones' => $datos->observaciones,
                    'estado' => 1,
                    'id_usuario_crea' => Auth::user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
            // Verificar y actualizar estado en control_corte
            $id_radicado = $ordenProduccion->id_radicado;

            $estadosTroquelado = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                // ->where('actividad', '!=', 0)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                // ->where('estado', 2)
                ->pluck('estado_troquelado');
                // dd($estadosCorte);

            if ($estadosTroquelado->isNotEmpty()) {
                // if ($estadosTroquelado->contains(2)) {
                    // Generar orden de ensamble si no existe
                    $existe = control_ensamble::where('id_radicado', $id_radicado)->exists();
                    if (!$existe) {
                        // Buscar una orden de troquelado cualquiera con ese id_radicado
                        $troquelado = control_troquelado::where('id_radicado', $id_radicado)->orderBy('id')->first();
                        $control = control_ensamble::orderBy('id', 'desc')->first();
                        $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                        $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

                        // Verificar estado_troquelado de las órdenes de producción relacionadas
                        $radicadosEnsamble = DB::table('ordenes_produccion_radicados')
                            ->where('id_radicado', $id_radicado)
                            ->whereNotNull('orden_produccion')
                            // ->where('actividad', '!=', 0)
                            ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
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
                // }
                // Convertimos todos los valores a enteros (null será 0)
                $estadosTroquelado = $estadosTroquelado->map(fn($estado) => (int) $estado);
                if ($estadosTroquelado->every(fn($estado) => $estado == 2)) {
                    // Todos son 2 (nulls convertidos a 0 evitarán esta condición)
                    control_troquelado::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' =>  date('Y-m-d H:i:s')
                        ]);
                } elseif ($estadosTroquelado->contains(1) || $estadosTroquelado->contains(2)) {
                    // Al menos uno es 1 o 2 → estado = 2
                    control_troquelado::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' =>  date('Y-m-d H:i:s')
                        ]);
                }
                // Si no todos son 2 y ninguno es 1 o 2 → no hacer nada
            } else {
                // Si no hay registros activos, se considera que todos están anulados → estado 3
                control_troquelado::where('id_radicado', $id_radicado)
                    ->update([
                        'estado' => 3,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el registro de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function generarTroqueladoDesdeCorte()
    {
        // Obtener los id_radicado que cumplen con la condición:
        // Al menos una orden_produccion_radicado con estado_corte = 2 y id_orden_produccion no nulo
        $radicadosValidos = DB::table('ordenes_produccion_radicados')
            ->whereNotNull('orden_produccion')
            ->where('estado_corte', 2)
            // ->where('actividad', '!=', 0)
            ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
            ->distinct()
            ->pluck('id_radicado');

        // Filtrar órdenes de corte por estado = 3 y que pertenezcan a esos id_radicado válidos
        $ordenesAgrupadas = control_corte::where('estado', 3)
            ->whereIn('id_radicado', $radicadosValidos)
            ->select(DB::raw('MIN(id) as id'), 'id_radicado')
            ->groupBy('id_radicado')
            ->get();

        $contador = 0;

        foreach ($ordenesAgrupadas as $orden) {
            // Validar si ya existe en control_troquelado un registro con ese id_radicado
            $existe = control_troquelado::where('id_radicado', $orden->id_radicado)->exists();
            if (!$existe) {
                // Buscar una orden de corte cualquiera con ese id_radicado
                $corte = control_corte::where('id_radicado', $orden->id_radicado)->orderBy('id')->first();
                $control = control_troquelado::orderBy('id', 'desc')->first();
                $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

                // Verificar estado_troquelado de las órdenes de producción relacionadas
                $radicados = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $orden->id_radicado)
                    ->whereNotNull('orden_produccion')
                    // ->where('actividad', '!=', 0)
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                    ->pluck('estado_troquelado');

                $estado_troquelado = 1; // Valor por defecto

                if ($radicados->every(fn($estado) => $estado == 2)) {
                    $estado_troquelado = 3;
                } elseif ($radicados->contains(1) || $radicados->contains(2)) {
                    $estado_troquelado = 2;
                } elseif ($radicados->every(fn($estado) => is_null($estado))) {
                    $estado_troquelado = 1;
                }

                control_troquelado::create([
                    'consecutivo'         => $consecutivo,
                    'fecha'               => date('Y-m-d'),
                    'id_control_corte'    => $corte->id,
                    'id_radicado'         => $orden->id_radicado,
                    'estado'              => $estado_troquelado,
                    'id_usuario_crea'     => Auth::user()->id,
                    'created_at'          => date('Y-m-d H:i:s'),
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);

                $contador++;
            }
        }

        return response()->json([
            'mensaje' => "Se crearon $contador registros en control_troquelado.",
        ]);
    }
    public function FinalizarOrdenTroquelado(){
        $datos = json_decode($_POST['data']);
        try{
            $id_orden = $datos->id_orden;
            $estado_troquelado = $datos->estado_troquelado;
            $ordenProduccion = ordenes_produccion_radicados::find($id_orden);
            $ordenProduccion->estado_troquelado = $estado_troquelado;
            if (in_array($ordenProduccion->actividad, [1, 2, 3]) && $estado_troquelado == 2) {
                $ordenProduccion->actividad = 4; // Cambia la actividad a 9
            }
            $ordenProduccion->id_usuario_modifica = Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();
            //buscar el ultimo registro en ordenes_produccion_troquelado y actalizar la fecha fin y total dias
            $ordenTroquelado = DB::table('ordenes_produccion_troquelado')
                ->where('id_orden_produccion', $id_orden)
                ->orderByDesc('id')
                ->first();
            $date = date('Y-m-d H:i:s');
            $totalDias = round((strtotime($date) - strtotime($ordenTroquelado->fecha_inicio)) / (60 * 60 * 24));
            if ($ordenTroquelado) {
                // Actualizar el último registro existente
                DB::table('ordenes_produccion_troquelado')
                    ->where('id', $ordenTroquelado->id)
                    ->whereNull('fecha_fin')
                    ->update([
                        'fecha_fin'           => $date,
                        'total_dias'          => $totalDias,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at'          => $date,
                    ]);
            }
            $id_radicado = $ordenProduccion->id_radicado;
            // Actualizar el estado en control_troquelado
            $estadosTroquelado = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                // ->where('actividad', '!=', 0)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->pluck('estado_troquelado');

            if ($estadosTroquelado->isNotEmpty()) {
                $estadosTroquelado = $estadosTroquelado->map(fn($estado) => (int) $estado);

                if ($estadosTroquelado->every(fn($estado) => $estado == 2)) {
                    control_troquelado::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // Si hay mezcla de 1 y 2 → actualizar a estado 2
                elseif ($estadosTroquelado->contains(1) || $estadosTroquelado->contains(2)) {
                    control_troquelado::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
            } else {
                // Si no hay registros activos, se considera que todos están anulados → estado 3
                control_troquelado::where('id_radicado', $id_radicado)
                    ->update([
                        'estado' => 3,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
            }
            // Generar control de ensamble si aplica
            $existeEnsamble = control_ensamble::where('id_radicado', $id_radicado)->exists();
            if ($estado_troquelado == 2 && !$existeEnsamble) {
                $control = control_ensamble::orderBy('id', 'desc')->first();
                $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
                $radicadosEnsamble = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->pluck('estado_ensamble');
                $estado_ensamble = 1;
                if ($radicadosEnsamble->every(fn($estado) => $estado == 2)) {
                    $estado_ensamble = 3;
                } elseif ($radicadosEnsamble->contains(1) || $radicadosEnsamble->contains(2)) {
                    $estado_ensamble = 2;
                } elseif ($radicadosEnsamble->every(fn($estado) => is_null($estado))) {
                    $estado_ensamble = 1;
                }
                // ⚠️ Obtener correctamente el ID de control_troquelado para id_control_origen
                $idTroquelado = control_troquelado::where('id_radicado', $id_radicado)->value('id');
                $control_ensamble = new control_ensamble();
                $control_ensamble->id_control_ensamble = $idTroquelado;
                $control_ensamble->id_radicado = $id_radicado;
                $control_ensamble->fecha = date('Y-m-d');
                $control_ensamble->consecutivo = $consecutivo;
                $control_ensamble->estado = $estado_ensamble;
                $control_ensamble->id_usuario_crea = $id_usuario;
                $control_ensamble->id_usuario_modifica = $id_usuario;
                $control_ensamble->created_at = $date;
                $control_ensamble->updated_at = $date;
                $control_ensamble->save();
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se finalizó la orden de troquelado de manera correcta.",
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
