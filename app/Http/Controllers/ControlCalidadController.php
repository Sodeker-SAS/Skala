<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\control_calidad;
use App\Models\ordenes_produccion_radicados;
use App\Models\ordenes_produccion_calidad;
use App\Models\control_ensamble;
use App\Models\control_silicona;
use App\Models\control_despachos;
use App\Models\User;
use App\Services\NotificacionDevolucionService;
use App\Services\FlujoProduccionService;
use App\Services\AvanceProcesoService;
date_default_timezone_set('America/Bogota');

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
            // Subconsultas agregadas por id_radicado (una sola pasada cada una, sin correlación por fila)
            $subqFechaFinalizacion = DB::table('ordenes_produccion_radicados as opr')
                ->join('ordenes_produccion_calidad as opc', 'opc.id_orden_produccion', '=', 'opr.id')
                ->whereNotNull('opr.orden_produccion')
                ->groupBy('opr.id_radicado')
                ->select('opr.id_radicado', DB::raw('MAX(opc.fecha) as fecha_finalizacion'));

            $subqPendientesCalidad = DB::table('ordenes_produccion_radicados as opr')
                ->where(function ($q) {
                    $q->whereNull('opr.estado_calidad')
                        ->orWhereIn('opr.estado_calidad', [0, 1]);
                })
                ->where('opr.actividad', '!=', 0)
                ->where('opr.estado_ensamble', 2)
                ->whereRaw('(opr.origen != 2 OR opr.estado_silicona = 2)')
                // No contar órdenes en estado Devolución (estado proceso = 3)
                ->where(function ($q) {
                    $q->where(function ($qCorte) {
                        $qCorte->whereNull('opr.estado_corte')
                            ->orWhere('opr.estado_corte', '!=', 3);
                    })
                    ->where(function ($qTroquelado) {
                        $qTroquelado->whereNull('opr.estado_troquelado')
                            ->orWhere('opr.estado_troquelado', '!=', 3);
                    })
                    ->where(function ($qSilicona) {
                        $qSilicona->whereNull('opr.estado_silicona')
                            ->orWhere('opr.estado_silicona', '!=', 3);
                    })
                    ->where(function ($qVidrio) {
                        $qVidrio->whereNull('opr.estado_vidrio')
                            ->orWhere('opr.estado_vidrio', '!=', 3);
                    });
                })
                ->groupBy('opr.id_radicado')
                ->select('opr.id_radicado', DB::raw('COUNT(*) as cantidad_ordenes_pendientes_calidad'));

            $subqOrdenesDevolucion = DB::table('ordenes_produccion_radicados as opr')
                ->whereNotNull('opr.orden_produccion')
                ->where(function ($q) {
                    $q->where('opr.estado_corte', 3)
                        ->orWhere('opr.estado_troquelado', 3)
                        ->orWhere('opr.estado_ensamble', 3)
                        ->orWhere('opr.estado_silicona', 3);
                })
                ->where('opr.actividad', '!=', 0)
                ->groupBy('opr.id_radicado')
                ->select('opr.id_radicado', DB::raw('1 as tiene_ordenes_devolucion'));

            // Consulta principal con LEFT JOIN a las agregaciones (evita N subconsultas por fila)
            $control_calidad = DB::table('control_calidad')
                ->join('radicaciones', 'control_calidad.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->leftJoinSub($subqFechaFinalizacion, 'ff', 'ff.id_radicado', '=', 'control_calidad.id_radicado')
                ->leftJoinSub($subqPendientesCalidad, 'pc', 'pc.id_radicado', '=', 'control_calidad.id_radicado')
                ->leftJoinSub($subqOrdenesDevolucion, 'od', 'od.id_radicado', '=', 'control_calidad.id_radicado')
                ->select(
                    DB::raw('MIN(control_calidad.id) as id'),
                    'control_calidad.id_radicado',
                    'control_calidad.estado',
                    'obras.id as id_obra',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_calidad.fecha',
                    'control_calidad.consecutivo',
                    DB::raw('MAX(ff.fecha_finalizacion) as fecha_finalizacion'),
                    DB::raw('COALESCE(MAX(pc.cantidad_ordenes_pendientes_calidad), 0) as cantidad_ordenes_pendientes_calidad'),
                    DB::raw('MAX(CASE WHEN od.id_radicado IS NOT NULL THEN 1 ELSE 0 END) as tiene_ordenes_devolucion')
                )
                ->groupBy(
                    'control_calidad.id_radicado',
                    'control_calidad.estado',
                    'obras.id',
                    'obras.nombre',
                    'radicaciones.consecutivo',
                    'control_calidad.fecha',
                    'control_calidad.consecutivo'
                )
                ->get();

            // Paso 2: Obtener todos los adjuntos de tipo 2 en una sola consulta
            $idsRadicados = $control_calidad->pluck('id_radicado')->unique()->toArray();

            $adjuntos = $idsRadicados
                ? DB::table('ingenierias_adjuntos')
                    ->where('tipo_documento', 2)
                    ->whereIn('id_radicacion', $idsRadicados)
                    ->get()
                    ->groupBy('id_radicacion')
                : collect();

            // Paso 3: Asociar los adjuntos y normalizar tiene_ordenes_devolucion a boolean
            foreach ($control_calidad as $item) {
                $item->adjuntos = $adjuntos[$item->id_radicado] ?? collect();
                $item->tiene_ordenes_devolucion = (bool) ($item->tiene_ordenes_devolucion ?? 0);
            }

            // Paso 4: Novedades pendientes de calidad (proceso = 5) por radicado
            $novedadesPorRadicado = $idsRadicados
                ? DB::table('ordenes_produccion_radicados_novedades as n')
                    ->join('ordenes_produccion_radicados as op', 'n.id_orden_produccion', '=', 'op.id')
                    ->whereIn('op.id_radicado', $idsRadicados)
                    ->where('n.estado', '1')
                    ->where('n.proceso', '5')
                    ->select('op.id_radicado', DB::raw('COUNT(n.id) as total'))
                    ->groupBy('op.id_radicado')
                    ->pluck('total', 'id_radicado')
                : collect();

            foreach ($control_calidad as $item) {
                $item->novedades_pendientes = (int) ($novedadesPorRadicado[$item->id_radicado] ?? 0);
            }

            $operariosSupervisores = DB::table('users')
                ->join('role_user', 'users.id', '=', 'role_user.user_id')
                ->where('users.estado', 1)
                ->where('role_user.role_id', 45)
                ->select('users.id', 'users.name')
                ->distinct()
                ->get();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control calidad de manera correcta","Tipo"=>"success","control_calidad"=>$control_calidad,"operariosSupervisores"=>$operariosSupervisores];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlCalidad(){
        $datos = json_decode($_POST['data']);
        try {
            $id_radicado = DB::table('control_calidad')
                ->where('control_calidad.id', $datos->id)
                ->value('id_radicado');

            $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                ->leftJoin('ordenes_produccion_corte', 'ordenes_produccion_radicados.id', '=', 'ordenes_produccion_corte.id_orden_produccion')
                ->select(
                    'ordenes_produccion_radicados.id',
                    'ordenes_produccion_radicados.numero_estructura',
                    'ordenes_produccion_radicados.orden_produccion',
                    'ordenes_produccion_radicados.cantidad_estructuras',
                    'ordenes_produccion_radicados.estado_calidad',
                    'ordenes_produccion_radicados.estado_corte',
                    'ordenes_produccion_radicados.estado_troquelado',
                    'ordenes_produccion_radicados.estado_ensamble',
                    'ordenes_produccion_radicados.estado_vidrio',
                    'ordenes_produccion_radicados.actividad',
                    'ordenes_produccion_radicados.created_at',
                    DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as sistema_produccion'),
                    'ordenes_produccion_radicados.origen',
                    'ordenes_produccion_radicados.estado_silicona',
                    'ordenes_produccion_radicados.ubicacion as ubicacion_estructura',
                    DB::raw('GROUP_CONCAT(DISTINCT ordenes_produccion_corte.ids_cortadores SEPARATOR ",") as all_cortadores'),
                    'ordenes_produccion_radicados.ids_cortadores as ids_cortadores_radicado',
                )
                ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                ->whereNotIn('ordenes_produccion_radicados.actividad', [10, 11, 12, 8, 14, 15])
                ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                ->groupBy(
                    'ordenes_produccion_radicados.id',
                    'ordenes_produccion_radicados.numero_estructura',
                    'ordenes_produccion_radicados.orden_produccion',
                    'ordenes_produccion_radicados.cantidad_estructuras',
                    'ordenes_produccion_radicados.estado_calidad',
                    'ordenes_produccion_radicados.estado_corte',
                    'ordenes_produccion_radicados.estado_troquelado',
                    'ordenes_produccion_radicados.estado_ensamble',
                    'ordenes_produccion_radicados.estado_vidrio',
                    'ordenes_produccion_radicados.actividad',
                    'ordenes_produccion_radicados.created_at',
                    'produccion_sistemas.descripcion',
                    'ordenes_produccion_radicados.origen',
                    'ordenes_produccion_radicados.estado_silicona',
                    'ordenes_produccion_radicados.ubicacion',
                    'ordenes_produccion_radicados.ids_cortadores'
                )
                ->orderByRaw("
                    CASE
                        WHEN ordenes_produccion_radicados.actividad = 0 THEN 0
                        -- 1: En devolución en cualquier proceso (corte, troquelado, ensamble, silicona o vidrio)
                        WHEN ordenes_produccion_radicados.estado_corte = 3
                            OR ordenes_produccion_radicados.estado_troquelado = 3
                            OR ordenes_produccion_radicados.estado_ensamble = 3
                            OR ordenes_produccion_radicados.estado_silicona = 3
                            OR ordenes_produccion_radicados.estado_vidrio = 3 THEN 1
                        -- 2: En proceso en calidad (responsable asignado)
                        WHEN ordenes_produccion_radicados.estado_calidad = 1 THEN 2
                        -- 3: Lista para calidad pero sin responsable asignado. Con
                        -- entregas parciales basta que el proceso anterior haya
                        -- entregado piezas del ciclo vigente: exigir su cierre dejaría
                        -- ordenes revisables en la cola de otros procesos
                        WHEN (ordenes_produccion_radicados.estado_calidad IS NULL OR ordenes_produccion_radicados.estado_calidad IN (0, ''))
                            AND ((ordenes_produccion_radicados.origen = 1
                                    AND (ordenes_produccion_radicados.estado_ensamble = 2
                                        OR EXISTS (
                                            SELECT 1 FROM ordenes_produccion_ensamble ope
                                            WHERE ope.id_orden_produccion = ordenes_produccion_radicados.id
                                                AND ope.ciclo = ordenes_produccion_radicados.ciclo_produccion
                                                AND ope.estado = 1
                                                AND ope.cantidad > 0
                                        )))
                                OR (ordenes_produccion_radicados.origen = 2
                                    AND (ordenes_produccion_radicados.estado_silicona = 2
                                        OR EXISTS (
                                            SELECT 1 FROM ordenes_produccion_silicona ops
                                            WHERE ops.id_orden_produccion = ordenes_produccion_radicados.id
                                                AND ops.ciclo = ordenes_produccion_radicados.ciclo_produccion
                                                AND ops.estado = 1
                                                AND ops.cantidad > 0
                                        )))) THEN 3
                        -- 4: Pendiente en otros procesos (ensamble o silicona segun el origen)
                        WHEN (ordenes_produccion_radicados.origen = 1 AND ordenes_produccion_radicados.estado_ensamble != 2)
                            OR (ordenes_produccion_radicados.origen = 2 AND ordenes_produccion_radicados.estado_silicona != 2) THEN 4
                        -- 5: Finalizada en calidad
                        WHEN ordenes_produccion_radicados.estado_calidad = 2 THEN 5
                        ELSE 6
                    END
                ")
                ->get();

            $ordenIds = $ordenes_produccion_radicados->pluck('id')->unique()->values();

            // Habilita la devolución al área de vidrio solo si el radicado está en
            // control_vidrio y tiene consolidados de vidrio (tipo_orden = 1) ligados
            // por id_orden_produccion a sus órdenes de producción (mismo filtro del
            // listado de control vidrio).
            $permiteDevolucionVidrio = DB::table('control_vidrio')
                    ->where('id_radicado', $id_radicado)
                    ->exists()
                && DB::table('consolidado_vidrios as cv')
                    ->join('ordenes_produccion_radicados as opr', 'cv.id_orden_produccion', '=', 'opr.id')
                    ->where('opr.id_radicado', $id_radicado)
                    ->where('cv.tipo_orden', 1)
                    ->exists();

            // Carga en batch para evitar N+1
            $calidadPorOrden = DB::table('ordenes_produccion_calidad')
                ->whereIn('id_orden_produccion', $ordenIds)
                ->get()
                ->groupBy('id_orden_produccion');

            $calidadHistorialPorOrden = DB::table('ordenes_produccion_calidad_historial')
                ->whereIn('id_orden_produccion', $ordenIds)
                ->orderByDesc('id')
                ->get()
                ->unique('id_orden_produccion')
                ->keyBy('id_orden_produccion');

            $ensambleRespPorOrden = DB::table('ordenes_produccion_ensamble_responsables')
                ->join('users', 'users.id', '=', 'ordenes_produccion_ensamble_responsables.id_responsable')
                ->whereIn('ordenes_produccion_ensamble_responsables.id_orden_produccion', $ordenIds)
                ->select(
                    'ordenes_produccion_ensamble_responsables.id_orden_produccion',
                    'users.name as nombre_responsable'
                )
                ->get()
                ->groupBy('id_orden_produccion');

            $fechasSilicona = DB::table('ordenes_produccion_silicona')
                ->whereIn('id_orden_produccion', $ordenIds)
                ->select('id_orden_produccion', DB::raw('MAX(fecha_fin) as fecha_fin'))
                ->groupBy('id_orden_produccion')
                ->pluck('fecha_fin', 'id_orden_produccion');

            $fechasEnsambleResp = DB::table('ordenes_produccion_ensamble_responsables')
                ->whereIn('id_orden_produccion', $ordenIds)
                ->select('id_orden_produccion', DB::raw('MAX(fecha_fin) as fecha_fin'))
                ->groupBy('id_orden_produccion')
                ->pluck('fecha_fin', 'id_orden_produccion');

            $fechasEnsamble = DB::table('ordenes_produccion_ensamble')
                ->whereIn('id_orden_produccion', $ordenIds)
                ->select('id_orden_produccion', DB::raw('MAX(fecha_fin) as fecha_fin'))
                ->groupBy('id_orden_produccion')
                ->pluck('fecha_fin', 'id_orden_produccion');

            $ordenesConEtiquetasActivas = DB::table('ordenes_produccion_detalles')
                ->whereIn('id_orden_produccion', $ordenIds)
                ->where('estado', 1)
                ->distinct()
                ->pluck('id_orden_produccion');

            // Última devolución registrada por orden (soporte informativo): permite saber
            // a qué proceso se devolvió y quién la hizo/gestionó, aun después de gestionada.
            $devolucionesPorOrden = DB::table('ordenes_produccion_devoluciones as d')
                ->leftJoin('users as ud', 'ud.id', '=', 'd.id_usuario_devuelve')
                ->leftJoin('users as ug', 'ug.id', '=', 'd.id_usuario_gestiona')
                ->whereIn('d.id_orden_produccion', $ordenIds)
                ->select(
                    'd.id_orden_produccion',
                    'd.proceso',
                    'd.piezas_devolucion',
                    'd.estado',
                    'd.fecha_devuelve',
                    'd.fecha_gestiona',
                    'ud.name as usuario_devuelve',
                    'ug.name as usuario_gestiona'
                )
                ->orderByDesc('d.id')
                ->get()
                ->unique('id_orden_produccion')
                ->keyBy('id_orden_produccion');

            // Recolectar IDs de usuarios (cortadores y revisadores)
            $idsUsuarios = collect();
            foreach ($ordenes_produccion_radicados as $item) {
                $cortadores_raw = !empty($item->all_cortadores) ? $item->all_cortadores : ($item->ids_cortadores_radicado ?? '');
                if (!empty($cortadores_raw)) {
                    $ids = array_filter(explode(',', $cortadores_raw));
                    $idsUsuarios = $idsUsuarios->merge(array_map('intval', $ids));
                }
                $registrosCalidad = $calidadPorOrden->get($item->id, collect());
                foreach ($registrosCalidad as $r) {
                    if (!empty($r->ids_revisadores)) {
                        $idsUsuarios = $idsUsuarios->merge(array_map('intval', explode(',', $r->ids_revisadores)));
                    }
                }
            }
            $idsUsuarios = $idsUsuarios->unique()->filter()->values();
            $nombresUsuarios = $idsUsuarios->isEmpty() ? collect() : User::whereIn('id', $idsUsuarios)->pluck('name', 'id');

            $fechaActual = date('Y-m-d H:i:s');

            $ordenes_produccion_radicados = $ordenes_produccion_radicados->map(function ($item) use (
                $calidadPorOrden,
                $calidadHistorialPorOrden,
                $ensambleRespPorOrden,
                $fechasSilicona,
                $fechasEnsambleResp,
                $fechasEnsamble,
                $ordenesConEtiquetasActivas,
                $nombresUsuarios,
                $devolucionesPorOrden,
                $fechaActual,
                $permiteDevolucionVidrio
            ) {
                $item->tiene_etiquetas_activas = $ordenesConEtiquetasActivas->contains($item->id);
                $item->permite_devolucion_vidrio = $permiteDevolucionVidrio;

                $devolucion = $devolucionesPorOrden->get($item->id);
                $item->ultima_devolucion = $devolucion ? [
                    'proceso'          => $devolucion->proceso,
                    'estado'           => (int) $devolucion->estado,
                    'usuario_devuelve' => $devolucion->usuario_devuelve,
                    'fecha_devuelve'   => $devolucion->fecha_devuelve,
                    'usuario_gestiona' => $devolucion->usuario_gestiona,
                    'fecha_gestiona'   => $devolucion->fecha_gestiona,
                ] : null;
                $registrosCalidad = $calidadPorOrden->get($item->id, collect());
                $ids_revisadores = $registrosCalidad
                    ->pluck('ids_revisadores')
                    ->filter()
                    ->flatMap(fn ($ids) => explode(',', $ids))
                    ->unique()
                    ->values()
                    ->map(fn ($id) => (int) $id)
                    ->filter()
                    ->values();

                $item->nombres_ensambladores = $ensambleRespPorOrden
                    ->get($item->id, collect())
                    ->pluck('nombre_responsable')
                    ->implode(' - ');

                $cortadores_raw = !empty($item->all_cortadores) ? $item->all_cortadores : ($item->ids_cortadores_radicado ?? '');
                if (!empty($cortadores_raw)) {
                    $ids = array_unique(array_map('intval', array_filter(explode(',', $cortadores_raw))));
                    $nombres = collect($ids)->map(fn ($id) => $nombresUsuarios->get($id))->filter()->values()->all();
                    $item->nombre_cortador = implode(' - ', $nombres);
                } else {
                    $item->nombre_cortador = '';
                }

                $item->nombres_responsables = $ids_revisadores->map(fn ($id) => $nombresUsuarios->get($id))->filter()->implode(' - ');

                $historial = $calidadHistorialPorOrden->get($item->id);
                $item->formulario_calidad = $historial?->descripcion ?? null;
                $item->piezasDevolucion = $historial?->piezas_devolucion ?? [];
                $item->fecha_finalizacion_calidad = $item->estado_calidad == 2
                    ? ($registrosCalidad->max('fecha') ?? $fechaActual)
                    : $fechaActual;

                $ordenCalidad = $registrosCalidad->sortByDesc('id')->first();
                if ($ordenCalidad) {
                    $item->marca_bodega = $ordenCalidad->marca_bodega == 1;
                    $item->ubicacion = $ordenCalidad->ubicacion ?? null;
                    $item->observaciones = $ordenCalidad->observaciones ?? null;
                } else {
                    $item->marca_bodega = null;
                    $item->ubicacion = null;
                    $item->observaciones = null;
                }

                $item->seleccionado = false;
                $item->responsables = $ids_revisadores->values()->all();
                $item->nuevoResponsable = false;
                $item->codigos_supervisores = null;

                // Novedades pendientes de calidad (proceso = 5) para el badge
                $item->novedades_pendientes = DB::table('ordenes_produccion_radicados_novedades')
                    ->where('id_orden_produccion', $item->id)
                    ->where('estado', '1')
                    ->where('proceso', '5')
                    ->count();

                if ($item->origen == 2) {
                    $item->fecha_finalizacion_ensamble = $fechasSilicona->get($item->id);
                } else {
                    $item->fecha_finalizacion_ensamble = $fechasEnsambleResp->get($item->id) ?? $fechasEnsamble->get($item->id);
                }

                return $item;
            });

            // En qué proceso está realmente detenida cada orden, para que el estado
            // señale lo que falta y no simplemente el proceso anterior
            $ordenes_produccion_radicados = FlujoProduccionService::agregarProcesoPendiente($ordenes_produccion_radicados);
            // Calidad puede revisar las piezas que el proceso anterior ya entregó,
            // sin esperar a que la orden entera pase. El avance trae lo recibido, lo
            // ya revisado y lo que falta, para que dos parciales no se revisen como
            // si fueran uno
            $ordenes_produccion_radicados = AvanceProcesoService::agregarAvance($ordenes_produccion_radicados, 'calidad');

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control calidad de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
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
            $codigo_supervisor = $datos->codigos_supervisores ?? null;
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
                    'ciclo'                => DB::table('ordenes_produccion_radicados')->where('id', $id_orden)->value('ciclo_produccion') ?: 1,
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
                        'ciclo'                => DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccion->id)->value('ciclo_produccion') ?: 1,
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
            DB::beginTransaction();
            $id_orden = $datos->id_orden;
            $formulario_calidad = $datos->formulario_calidad;
            $id_usuario = auth()->user()->id;
            $date = date('y-m-d H:i:s');

            // La revisión es por piezas: desde que ensamble entrega parciales, calidad
            // puede recibir 12 hoy y 6 después, y hay que saber cuántas cubre esta
            // revisión para no revisar dos veces el mismo parcial
            $avance = AvanceProcesoService::avance('calidad', $id_orden);
            $ciclo = (int) (DB::table('ordenes_produccion_radicados')
                ->where('id', $id_orden)
                ->value('ciclo_produccion') ?: 1);

            // El registro de calidad de la base de órdenes no pide cantidad: allí la
            // revisión se entiende sobre todo lo que el proceso anterior entregó
            $cantidad = isset($datos->cantidad) ? (int) $datos->cantidad : $avance['pendiente'];

            if ($avance['recibido'] <= 0) {
                DB::rollBack();
                return json_encode([
                    "Titulo" => "¡Alerta!",
                    "Respuesta" => "Todavía no hay piezas entregadas de esta orden para revisar.",
                    "Tipo" => "warning",
                ]);
            }

            if ($avance['pendiente'] <= 0) {
                DB::rollBack();
                return json_encode([
                    "Titulo" => "¡Alerta!",
                    "Respuesta" => "Esta orden ya tiene revisadas las {$avance['recibido']} piezas entregadas. Faltan {$avance['por_llegar']} por llegar del proceso anterior.",
                    "Tipo" => "warning",
                ]);
            }

            if ($cantidad <= 0) {
                DB::rollBack();
                return json_encode([
                    "Titulo" => "¡Alerta!",
                    "Respuesta" => "Debe ingresar la cantidad de piezas revisadas.",
                    "Tipo" => "warning",
                ]);
            }

            if ($cantidad > $avance['pendiente']) {
                DB::rollBack();
                return json_encode([
                    "Titulo" => "¡Alerta!",
                    "Respuesta" => "La cantidad supera las piezas pendientes de revisión ({$avance['pendiente']}).",
                    "Tipo" => "warning",
                ]);
            }
            //si el modulo es ordenes de produccion verificar si ya existe elencabezado o si no crearlo
            if ($datos->modulo == "ordenes-produccion") {
                // Buscar si ya existe un registro en la tabla 'ordenes_produccion_calidad' para la orden actual
                $registroCalidad = ordenes_produccion_calidad::where('id_orden_produccion', $id_orden)->first();

                if ($registroCalidad) {
                    // Si existe, actualizar los campos correspondientes
                    $registroCalidad->ids_revisadores = $datos->ids_revisadores;
                    $registroCalidad->codigo_supervisor = $datos->codigo_supervisor ?? null;
                    $registroCalidad->estado = 1;
                    $registroCalidad->id_usuario_modifica = $id_usuario;
                    $registroCalidad->updated_at = $date;
                    $registroCalidad->save();
                } else {
                    // Si no existe, crear un nuevo registro
                    ordenes_produccion_calidad::create([
                        'id_orden_produccion'  => $id_orden,
                        'fecha'                => date('Y-m-d'),
                        'ids_revisadores'      => $datos->ids_revisadores,
                        'codigo_supervisor'    => $datos->codigo_supervisor ?? null,
                        'estado'               => 1,
                        'id_usuario_crea'      => $id_usuario,
                        'id_usuario_modifica'  => $id_usuario,
                        'created_at'           => $date,
                        'updated_at'           => $date,
                    ]);
                }
            }
            // 1. Buscar el último registro por id_orden
            $registroAnterior = ordenes_produccion_calidad::where('id_orden_produccion', $id_orden)
                ->orderBy('id', 'desc')
                ->first();

            $registroFinal = null;

            if ($registroAnterior) {
                //actualizar el registro anterior el campo de ubicacion y marca_bodega
                $registroAnterior->fecha = date('y-m-d');
                $registroAnterior->ubicacion = $datos->ubicacion ?? null;
                $registroAnterior->marca_bodega = $datos->marca_bodega; // Convertir a 1 o 0
                $registroAnterior->observaciones = $datos->observaciones ?? null;
                $registroAnterior->id_usuario_modifica = $id_usuario;
                $registroAnterior->updated_at = $date; // Actualizar la fecha de modificación
                $registroAnterior->save();
                // Mantener el registro anterior como el registro final
                $registroFinal = $registroAnterior;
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
                    'novedades' => $item->novedades ?? null,
                ];

                // Verifica si hay al menos un "no"
                if (($item->no ?? 0) == 1) {
                    $tieneNo = true;
                }
            }

            $descripcionJson = json_encode($descripcionArray, JSON_UNESCAPED_UNICODE);
            $piezasDevolucion = json_encode($datos->piezas ?? [], JSON_UNESCAPED_UNICODE);

            // Procesos a los que se puede devolver una orden desde control de calidad.
            // Cada proceso mapea a su tabla de control, a su columna de estado en
            // ordenes_produccion_radicados y al enlace con el control del proceso
            // anterior (fk/tabla_previa), usado al crear el registro si no existe.
            $procesosDevolucion = [
                'corte'      => ['tabla' => 'control_corte',      'campo_estado' => 'estado_corte',      'fk' => null,                    'tabla_previa' => null],
                'troquelado' => ['tabla' => 'control_troquelado', 'campo_estado' => 'estado_troquelado', 'fk' => 'id_control_corte',      'tabla_previa' => 'control_corte'],
                'ensamble'   => ['tabla' => 'control_ensamble',   'campo_estado' => 'estado_ensamble',   'fk' => 'id_control_troquelado', 'tabla_previa' => 'control_troquelado'],
                'silicona'   => ['tabla' => 'control_silicona',   'campo_estado' => 'estado_silicona',   'fk' => 'id_control_ensamble',   'tabla_previa' => 'control_ensamble'],
                'vidrio'     => ['tabla' => 'control_vidrio',     'campo_estado' => 'estado_vidrio',     'fk' => null,                    'tabla_previa' => null],
            ];
            $procesoDevolucion = $datos->proceso_devolucion ?? null;

            // Si hay algún "no", el proceso de devolución es obligatorio y debe ser válido.
            if ($tieneNo && (!$procesoDevolucion || !isset($procesosDevolucion[$procesoDevolucion]))) {
                DB::rollBack();
                return json_encode([
                    "Titulo" => "¡Alerta!",
                    "Respuesta" => "Debe seleccionar un proceso de producción válido para devolver la orden.",
                    "Tipo" => "warning",
                ]);
            }

            // Una revisión con devolución no adelanta el contador: esas piezas
            // regresan al proceso anterior y hay que volver a revisarlas cuando
            // vuelvan, así que no cuentan como revisadas.
            $piezasRevisadas = $tieneNo ? 0 : $cantidad;
            $calidadCompleta = !$tieneNo && ($avance['procesado'] + $cantidad) >= $avance['total'];

            // 2. Guardar el historial
            $idHistorialCalidad = null;
            if ($registroFinal) {
                $idHistorialCalidad = DB::table('ordenes_produccion_calidad_historial')->insertGetId([
                    'id_orden_calidad' => $registroFinal->id,
                    'id_orden_produccion' => $id_orden,
                    'ciclo' => $ciclo,
                    'cantidad' => $piezasRevisadas ?: null,
                    'descripcion' => $descripcionJson,
                    'estado' => 1,
                    'piezas_devolucion' => $piezasDevolucion,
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
                    // Mientras queden piezas de la orden sin revisar, calidad sigue
                    // abierta y la orden no pasa a despacho: si cerrara con el primer
                    // parcial, las piezas que faltan se quedarían sin revisión
                    $ordenProduccion->estado_calidad = $calidadCompleta ? 2 : 1;

                    if ($calidadCompleta && in_array($ordenProduccion->actividad, [1, 2, 3, 4, 9, 7])) {
                        $ordenProduccion->actividad = 6;
                    }
                }
                $ordenProduccion->updated_at = $date; // Actualizar la fecha de modificación
                $ordenProduccion->id_usuario_modifica = $id_usuario; // Actualizar el usuario que modifica
                $ordenProduccion->save();
            }

            // 4. Actualizar el estado en control_calidad según si hay "no" o no
            $id_radicado = $ordenProduccion->id_radicado;

            $estadoActual = $calidadCompleta ? 2 : 1;

             // Verificar si todas las órdenes asociadas al radicado ya terminaron el ensamble
            if (isset($id_radicado)) {
                $estadoCalidad = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    // ->where('actividad', '!=', 0)
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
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
                }else {
                    // Si no hay registros activos, se considera que todos están anulados → estado 3
                    control_calidad::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
            }

            if ($tieneNo) {
                // La devolución al área de vidrio solo aplica si el radicado está en
                // control_vidrio y tiene consolidados de vidrio (tipo_orden = 1)
                // relacionados por id_orden_produccion con las órdenes del radicado
                // (mismo filtro del listado de control vidrio).
                if ($procesoDevolucion === 'vidrio') {
                    $radicadoEnControlVidrio = DB::table('control_vidrio')
                        ->where('id_radicado', $id_radicado)
                        ->exists();

                    $tieneConsolidadosVidrio = DB::table('consolidado_vidrios as cv')
                        ->join('ordenes_produccion_radicados as opr', 'cv.id_orden_produccion', '=', 'opr.id')
                        ->where('opr.id_radicado', $id_radicado)
                        ->where('cv.tipo_orden', 1)
                        ->exists();

                    if (!$radicadoEnControlVidrio || !$tieneConsolidadosVidrio) {
                        DB::rollBack();
                        return json_encode([
                            "Titulo" => "¡Alerta!",
                            "Respuesta" => "No es posible devolver a Vidrio: el radicado no está en control vidrio o no tiene consolidados de vidrio relacionados.",
                            "Tipo" => "warning",
                        ]);
                    }
                }

                $config = $procesosDevolucion[$procesoDevolucion];

                // El radicado puede no existir en el control del proceso destino
                // (p. ej. una orden que no pasó por silicona). Si existe, se marca en
                // devolución (estado 4); si no, se crea el registro de control en ese
                // estado para que el proceso pueda gestionarlo.
                $existeControl = DB::table($config['tabla'])
                    ->where('id_radicado', $id_radicado)
                    ->exists();

                if ($existeControl) {
                    DB::table($config['tabla'])
                        ->where('id_radicado', $id_radicado)
                        ->update([
                            'estado'              => 4,
                            'id_usuario_modifica' => $id_usuario,
                            'updated_at'          => $date,
                        ]);
                } else {
                    // Consecutivo global del proceso (mismo patrón que los demás controles).
                    $ultimoConsecutivo = DB::table($config['tabla'])
                        ->orderByDesc('id')
                        ->value('consecutivo');
                    $consecutivoControl = str_pad(((int) $ultimoConsecutivo) + 1, 3, '0', STR_PAD_LEFT);

                    // Enlace opcional al control del proceso anterior del mismo radicado.
                    $idControlPrevio = null;
                    if (!empty($config['tabla_previa']) && !empty($config['fk'])) {
                        $idControlPrevio = DB::table($config['tabla_previa'])
                            ->where('id_radicado', $id_radicado)
                            ->orderByDesc('id')
                            ->value('id');
                    }

                    $nuevoControl = [
                        'consecutivo'         => $consecutivoControl,
                        'fecha'               => date('Y-m-d'),
                        'id_radicado'         => $id_radicado,
                        'estado'              => 4,
                        'id_usuario_crea'     => $id_usuario,
                        'id_usuario_modifica' => $id_usuario,
                        'created_at'          => date('Y-m-d H:i:s'),
                        'updated_at'          => date('Y-m-d H:i:s'),
                    ];
                    if (!empty($config['fk'])) {
                        $nuevoControl[$config['fk']] = $idControlPrevio;
                    }

                    DB::table($config['tabla'])->insert($nuevoControl);
                }

                //buscar la orden de produccion radicado y cambiarle el estado del proceso seleccionado a 3
                $actualizacionOrden = [
                    $config['campo_estado'] => 3,
                    'id_usuario_modifica'   => $id_usuario,
                    'updated_at'            => $date,
                ];
                // Al devolver a silicona, la orden debe quedar con origen 2 para que el
                // módulo de silicona la liste (allí se filtran las órdenes con origen = 2),
                // aun cuando la orden nunca haya pasado por silicona.
                if ($procesoDevolucion === 'silicona') {
                    $actualizacionOrden['origen'] = 2;
                }
                ordenes_produccion_radicados::where('id_radicado', $id_radicado)
                    ->where('id', $id_orden)
                    ->update($actualizacionOrden);

                // Registrar la devolución en el historial de devoluciones (soporte informativo).
                // Conserva a qué proceso se devolvió y quién lo hizo, aunque el proceso
                // luego resetee estado_{proceso} a 2 al gestionarla.
                DB::table('ordenes_produccion_devoluciones')->insert([
                    'id_orden_produccion'        => $id_orden,
                    'id_radicado'                => $id_radicado,
                    'proceso'                    => $procesoDevolucion,
                    'piezas_devolucion'          => $piezasDevolucion,
                    'id_orden_calidad_historial' => $idHistorialCalidad,
                    'estado'                     => 1,
                    'id_usuario_devuelve'        => $id_usuario,
                    'fecha_devuelve'             => $date,
                    'created_at'                 => $date,
                    'updated_at'                 => $date,
                ]);

                // Notificar al proceso destino (supervisores + administradores).
                NotificacionDevolucionService::devolucionGenerada(
                    $procesoDevolucion,
                    (int) $id_radicado,
                    $ordenProduccion->orden_produccion ?? null
                );
            }elseif ($calidadCompleta) {
                // Cerrar el proceso anterior solo cuando calidad revisó toda la orden.
                // Con una revisión parcial esto daría por ensamblada (o siliconada) una
                // orden a la que todavía le faltan piezas por entregar.
                if ($datos->origen == 1) {
                    ordenes_produccion_radicados::where('id_radicado', $id_radicado)
                    ->where('id', $id_orden)
                    ->update([
                        'estado_ensamble'     => 2,
                        'id_usuario_modifica' => $id_usuario,
                        'updated_at'          => $date,
                    ]);
                    $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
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
                    }
                }else{
                    ordenes_produccion_radicados::where('id_radicado', $id_radicado)
                        ->where('id', $id_orden)
                        ->update([
                            'estado_silicona'     => 2,
                            'id_usuario_modifica' => $id_usuario,
                            'updated_at'          => $date,
                        ]);

                    $estadosSilicona = DB::table('ordenes_produccion_radicados')
                        ->where('id_radicado', $id_radicado)
                        ->whereNotNull('orden_produccion')
                        ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                        // Solo las órdenes que llevan silicona: las demás nunca van a
                        // tener estado_silicona en 2 y dejarían el tablero abierto siempre
                        ->where('origen', 2)
                        ->pluck('estado_silicona');

                    if ($estadosSilicona->isNotEmpty()) {
                        $estadosSilicona = $estadosSilicona->map(fn($estado) => (int) $estado);

                        // 👉 Si alguno tiene estado_silicona = 3 → actualizar a estado 4
                        if ($estadosSilicona->contains(3)) {
                            control_silicona::where('id_radicado', $id_radicado)
                                ->update([
                                    'estado' => 4,
                                    'id_usuario_modifica' => Auth::user()->id,
                                    'updated_at' => date('Y-m-d H:i:s')
                                ]);
                        }
                        // ✅ Todos son 2 → actualizar a estado 3
                        elseif ($estadosSilicona->every(fn($estado) => $estado === 2)) {
                            control_silicona::where('id_radicado', $id_radicado)
                                ->update([
                                    'estado' => 3,
                                    'id_usuario_modifica' => Auth::user()->id,
                                    'updated_at' => date('Y-m-d H:i:s')
                                ]);
                        }
                        // 🔁 Si hay mezcla de 1 y 2 → actualizar a estado 2
                        elseif ($estadosSilicona->contains(1) || $estadosSilicona->contains(2)) {
                            control_silicona::where('id_radicado', $id_radicado)
                                ->update([
                                    'estado' => 2,
                                    'id_usuario_modifica' => Auth::user()->id,
                                    'updated_at' => date('Y-m-d H:i:s')
                                ]);
                        }
                    }
                }
            }
            // El control de despachos se abre cuando la orden ya está revisada
            // completa: un parcial aprobado todavía no es una orden despachable
            if ($calidadCompleta) {
                $id_control_calidad = control_calidad::where('id_radicado', $id_radicado)->value('id');
                // Verificar si ya existe un registro para este radicado en control_despachos
                $existeDespacho = control_despachos::where('id_radicado', $id_radicado)->exists();
                if (!$existeDespacho) {
                    // Generar consecutivo
                    $consecutivo = control_despachos::orderBy('id', 'desc')->first();
                    $consecutivo = $consecutivo ? (int) $consecutivo->consecutivo + 1 : 1;
                    $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
                    $radicadosDespacho = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                    ->whereNotNull('orden_produccion')
                    ->pluck('estado_despacho');

                    $estado_despacho = 1; // Valor por defecto

                    if ($radicadosDespacho->every(fn($estado) => $estado == 2)) {
                        $estado_despacho = 2;
                    }else{
                        $estado_despacho = 1;
                    }
                    control_despachos::create([
                        'id_control_calidad' => $id_control_calidad,
                        'id_radicado' => $id_radicado,
                        'fecha' => date('Y-m-d'),
                        'consecutivo' => $consecutivo,  
                        'estado' => $estado_despacho,
                        'id_usuario_crea' => Auth::user()->id,
                        'id_usuario_modifica' => Auth::user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }
            DB::commit();
            $avanceNuevo = AvanceProcesoService::avance('calidad', $id_orden);
            $respuesta = "Se guardo el registro de manera correcta";
            if (!$tieneNo && !$calidadCompleta) {
                $respuesta = "Se revisaron {$cantidad} piezas. Quedan {$avanceNuevo['pendiente']} recibidas por revisar y {$avanceNuevo['por_llegar']} por llegar del proceso anterior.";
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>$respuesta,"Tipo"=>"success", "descripcionJson"=>$descripcionJson,"estadoActual"=>$estadoActual, "piezasDevolucion"=>$piezasDevolucion, "avance"=>$avanceNuevo];
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    //Funcion de generar ordenes de calidad desde 0
    public function CrearOrdenesControlCalidad()
    {
        try {
            $noProcesadas = [];
    
            $ordenes = DB::table('ordenes_produccion_radicados as opr')
                ->leftJoin('control_ensamble as ce', 'ce.id_radicado', '=', 'opr.id_radicado')
                ->leftJoin('control_silicona as cs', 'cs.id_radicado', '=', 'opr.id_radicado')
                ->whereNotNull('opr.orden_produccion')
                ->where('opr.actividad', 9)
                ->select('opr.id_radicado', 'cs.id as id_control_silicona', 'ce.id as id_control_ensamble')
                ->distinct()
                ->get();
    
            foreach ($ordenes as $orden) {
                $id_radicado = $orden->id_radicado;
    
                // Verificar si ya existe un control de calidad para este radicado
                $existeCalidad = control_calidad::where('id_radicado', $id_radicado)->exists();
                if ($existeCalidad) continue;
    
                // Determinar origen y id_control_origen
                if ($orden->id_control_silicona) {
                    $id_control_origen = $orden->id_control_silicona;
                    $origen = 2;
                } elseif ($orden->id_control_ensamble) {
                    $id_control_origen = $orden->id_control_ensamble;
                    $origen = 1;
                } else {
                    // No existe ni en silicona ni en ensamble
                    $noProcesadas[] = $id_radicado;
                    continue;
                }
    
                // Generar consecutivo
                $ultimo = control_calidad::orderBy('id', 'desc')->first();
                $consecutivo = $ultimo ? (int) $ultimo->consecutivo + 1 : 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
    
                // Calcular estado_calidad para el radicado
                $estados = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                    ->pluck('estado_calidad');
    
                $estado_calidad = 1;
                if ($estados->every(fn($e) => $e == 2)) {
                    $estado_calidad = 3;
                } elseif ($estados->contains(1) || $estados->contains(2)) {
                    $estado_calidad = 2;
                }
    
                // Crear el control de calidad
                control_calidad::create([
                    'id_control_origen'   => $id_control_origen,
                    'id_radicado'         => $id_radicado,
                    'fecha'               => date('Y-m-d'),
                    'consecutivo'         => $consecutivo,
                    'estado'              => $estado_calidad,
                    'origen'              => $origen,
                    'id_usuario_crea'     => Auth::id(),
                    'id_usuario_modifica' => Auth::id(),
                    'created_at'          => date('Y-m-d H:i:s'),
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);
            }
    
            // Mostrar array de radicados que no se pudieron procesar
            return response()->json([
                'status' => 'finalizado',
                'no_procesadas' => $noProcesadas,
                'total_no_procesadas' => count($noProcesadas),
            ]);
    
        } catch (\Throwable $th) {
            report($th);
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Ocurrió un error al crear las órdenes de calidad.',
                'error' => $th->getMessage(),
            ], 500);
        }
    }
    // public function GuardarEtiquetasGeneradas()
    // {
    //     $datos = json_decode($_POST['data']);
    //     $etiquetas = $datos->etiquetas ?? [];
    //     DB::beginTransaction();
    //     try {
    //         foreach ($etiquetas as $etiqueta) {
    //             DB::table('ordenes_produccion_detalles')->insert([
    //                 'id_orden_produccion' => $etiqueta->id_orden_produccion,
    //                 'id_tipo_etiqueta' => $etiqueta->id_tipo_etiqueta,
    //                 'pieza' => $etiqueta->numero_estructura,
    //                 'consecutivo_etiqueta' => $etiqueta->indice,
    //                 'codigo_producto' => $etiqueta->codigo_producto,
    //                 'estado' => 1,
    //                 'id_usuario_crea' => Auth::id(),
    //                 'id_usuario_modifica' => Auth::id(),
    //                 'created_at' => date('Y-m-d H:i:s'),
    //                 'updated_at' => date('Y-m-d H:i:s'),
    //             ]);
    //         }
    //         DB::commit();
    //         $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardaron las etiquetas de manera correcta","Tipo"=>"success"];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         DB::rollBack();
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"Ocurrió un error al guardar las etiquetas","Tipo"=>"error"];
    //     }
    //     return json_encode($mensaje);
    // }
    public function GuardarEtiquetasGeneradas()
    {
        $datos = json_decode($_POST['data']);
        $etiquetas = $datos->etiquetas ?? [];
        $fechaActual = date('Y-m-d');

        DB::beginTransaction();

        try {

            $respuestaEtiquetas = [];

            // Agrupar por orden + tipo + pieza
            $grupos = collect($etiquetas)->groupBy(function ($e) {
                return $e->id_orden_produccion . '_' .
                    $e->id_tipo_etiqueta . '_' .
                    $e->numero_estructura;
            });

            foreach ($grupos as $grupo) {

                $base = $grupo->first();

                $ultimoConsecutivo = DB::table('ordenes_produccion_detalles')
                    ->where('id_orden_produccion', $base->id_orden_produccion)
                    ->where('id_tipo_etiqueta', $base->id_tipo_etiqueta)
                    ->where('pieza', $base->numero_estructura)
                    ->max('consecutivo_etiqueta');

                $ultimoConsecutivo = $ultimoConsecutivo ?? 0;

                $cantidad = $grupo->count();
                $totalFinal = $ultimoConsecutivo + $cantidad;

                for ($i = 1; $i <= $cantidad; $i++) {

                    $consecutivoReal = $ultimoConsecutivo + $i;

                    $codigoProducto =
                        $base->orden_produccion .
                        'PZA' .
                        $base->numero_estructura .
                        $base->codido_tipo_etiqueta .
                        $consecutivoReal;

                    DB::table('ordenes_produccion_detalles')->insert([
                        'id_orden_produccion' => $base->id_orden_produccion,
                        'id_tipo_etiqueta' => $base->id_tipo_etiqueta,
                        'pieza' => $base->numero_estructura,
                        'consecutivo_etiqueta' => $consecutivoReal,
                        'codigo_producto' => $codigoProducto,
                        'estado' => 1,
                        'cantidad_impresiones'=> 1,
                        'observaciones' => $base->observaciones,
                        'cantidad' => $base->cantidad,
                        'id_usuario_crea' => Auth::id(),
                        'id_usuario_modifica' => Auth::id(),
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                    $orden_produccion = ordenes_produccion_radicados::find($base->id_orden_produccion);
                    if ($orden_produccion->actividad == 6 || $orden_produccion->actividad == 13) {
                        $orden_produccion->actividad = 6;
                        $orden_produccion->estado_despacho = 1;
                        $orden_produccion->id_usuario_modifica = Auth::id();
                        $orden_produccion->updated_at = date('Y-m-d H:i:s');
                        $orden_produccion->save();
                        DB::table('control_despachos')->where('id_radicado', $orden_produccion->id_radicado)->update(['estado' => 1]);
                    }

                    // 👇 etiqueta final que vuelve al frontend
                    $respuestaEtiquetas[] = [
                        ... (array) $base,
                        'indice' => $consecutivoReal,
                        'cantidad_etiquetas' => $totalFinal,
                        'codigo_producto' => $codigoProducto,
                    ];
                }
            }

            DB::commit();

            return response()->json([
                "Tipo" => "success",
                "Titulo" => "Éxito",
                "Respuesta" => "Etiquetas generadas correctamente",
                "etiquetas" => $respuestaEtiquetas,
                "fecha" => $fechaActual
            ]);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                "Tipo" => "error",
                "Titulo" => "Error",
                "Respuesta" => "Ocurrió un error al generar las etiquetas",
                "fecha" => $fechaActual
            ]);
        }
    }

    public function ObtenerFechaColombia()
    {
        try {
            $ahoraColombia = date('Y-m-d');
            $ahoraColombiaHora = date('Y-m-d H:i:s');

            return response()->json([
                "Tipo" => "success",
                "fecha" => $ahoraColombia,
                "fecha_hora" => $ahoraColombiaHora,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                "Tipo" => "error",
                "Titulo" => "Error",
                "Respuesta" => "No fue posible obtener la fecha del servidor",
            ]);
        }
    }


    public function ListarTiposEtiquetas(){
        $tipos_etiquetas = [];
        try {
            $tipos_etiquetas = DB::table('tipos_etiquetas')->where('estado', 1)->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listaron los tipos de etiquetas de manera correcta","Tipo"=>"success","tipos_etiquetas"=>$tipos_etiquetas];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Ocurrió un error al listar los tipos de etiquetas","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarEtiquetasGeneradas(){
        $etiquetas_generadas = [];
        $datos = json_decode($_POST['data'] ?? '{}');
        $estado = isset($datos->estado) ? strval($datos->estado) : 'todos';
        try {
            $tamanoLote = 500;
            $baseQuery = DB::table('ordenes_produccion_detalles as opd')
                ->join('ordenes_produccion_radicados as opr', 'opd.id_orden_produccion', '=', 'opr.id')
                ->join('radicaciones as r', 'opr.id_radicado', '=', 'r.id')
                ->join('contratos as c', 'r.idContrato', '=', 'c.id')
                ->join('obras as o', 'c.idObra', '=', 'o.id')
                ->leftJoin('tipos_etiquetas as te', 'opd.id_tipo_etiqueta', '=', 'te.id')
                ->leftJoin('users as uc', 'opd.id_usuario_crea', '=', 'uc.id')
                ->leftJoin('users as um', 'opd.id_usuario_modifica', '=', 'um.id');

            if ($estado !== 'todos' && in_array($estado, ['0', '1', '2', '3'], true)) {
                $baseQuery->where('opd.estado', intval($estado));
            }

            // Calcula el consecutivo total por orden/tipo en una sola consulta agregada.
            $maximosConsecutivoPorOrdenTipo = DB::table('ordenes_produccion_detalles as opd')
                ->select(
                    'opd.id_orden_produccion',
                    'opd.id_tipo_etiqueta',
                    DB::raw('MAX(opd.consecutivo_etiqueta) as max_consecutivo_etiqueta')
                )
                ->when($estado !== 'todos' && in_array($estado, ['0', '1', '2', '3'], true), function ($query) use ($estado) {
                    $query->where('opd.estado', intval($estado));
                })
                ->groupBy('opd.id_orden_produccion', 'opd.id_tipo_etiqueta')
                ->get();

            $maximosConsecutivoPorOrdenTipoMap = [];
            foreach ($maximosConsecutivoPorOrdenTipo as $item) {
                $llave = $item->id_orden_produccion . '_' . $item->id_tipo_etiqueta;
                $maximosConsecutivoPorOrdenTipoMap[$llave] = (int) $item->max_consecutivo_etiqueta;
            }

            $radicadosAgrupados = [];
            (clone $baseQuery)
                ->select(
                    'r.id as id_radicado',
                    'r.consecutivo as consecutivo_radicado',
                    'o.nombre as nombre_obra',
                    'opr.id as id_orden_produccion',
                    'opr.orden_produccion',
                    'opr.cantidad_estructuras',
                    'opr.ubicacion as ubicacion_orden',
                    'opd.id as id_etiqueta',
                    'opd.id_tipo_etiqueta',
                    'te.descripcion as tipo_etiqueta',
                    'opd.cantidad',
                    'opd.codigo_producto',
                    'opd.estado',
                    'opd.novedades',
                    'opd.created_at',
                    'opd.updated_at',
                    'uc.name as usuario_crea',
                    'um.name as usuario_modifica',
                    'opd.consecutivo_etiqueta',
                    'opd.pieza'
                )
                ->orderBy('opd.id', 'asc')
                ->chunkById($tamanoLote, function ($registros) use (&$radicadosAgrupados, $maximosConsecutivoPorOrdenTipoMap) {
                    set_time_limit(30);

                    $idsEtiquetas = [];
                    foreach ($registros as $registro) {
                        $idsEtiquetas[] = (int) $registro->id_etiqueta;
                    }
                    $idsEtiquetas = array_values(array_unique($idsEtiquetas));

                    $remisionPorEtiqueta = [];
                    if (!empty($idsEtiquetas)) {
                        $remisiones = DB::table('remisiones_lines as rl')
                            ->join('remisiones as rem', 'rl.id_remision', '=', 'rem.id')
                            ->leftJoin('users as urmc', 'rem.id_usuario_crea', '=', 'urmc.id')
                            ->whereIn('rl.id_orden_produccion_detalle', $idsEtiquetas)
                            ->select(
                                'rl.id_orden_produccion_detalle as id_etiqueta',
                                'rem.codigo as codigo_remision',
                                'urmc.name as usuario_crea_remision',
                                'rem.created_at as fecha_crea_remision'
                            )
                            ->orderBy('rem.created_at', 'desc')
                            ->get();

                        foreach ($remisiones as $remision) {
                            if (!isset($remisionPorEtiqueta[$remision->id_etiqueta])) {
                                $remisionPorEtiqueta[$remision->id_etiqueta] = $remision;
                            }
                        }
                    }

                    foreach ($registros as $registro) {
                        $idRadicado = $registro->id_radicado;
                        $idOrden = $registro->id_orden_produccion;
                        $llaveConsecutivo = $idOrden . '_' . $registro->id_tipo_etiqueta;
                        $remision = $remisionPorEtiqueta[$registro->id_etiqueta] ?? null;

                        if (!isset($radicadosAgrupados[$idRadicado])) {
                            $radicadosAgrupados[$idRadicado] = [
                                'id_radicado' => $registro->id_radicado,
                                'consecutivo_radicado' => $registro->consecutivo_radicado,
                                'nombre_obra' => $registro->nombre_obra,
                                'ordenes_produccion' => []
                            ];
                        }

                        if (!isset($radicadosAgrupados[$idRadicado]['ordenes_produccion'][$idOrden])) {
                            $radicadosAgrupados[$idRadicado]['ordenes_produccion'][$idOrden] = [
                                'id' => $registro->id_orden_produccion,
                                'orden_produccion' => $registro->orden_produccion,
                                'cantidad_estructuras' => $registro->cantidad_estructuras,
                                'ubicacion' => $registro->ubicacion_orden,
                                'etiquetas' => []
                            ];
                        }

                        $radicadosAgrupados[$idRadicado]['ordenes_produccion'][$idOrden]['etiquetas'][] = [
                            'id' => $registro->id_etiqueta,
                            'id_tipo_etiqueta' => $registro->id_tipo_etiqueta,
                            'tipo_etiqueta' => $registro->tipo_etiqueta,
                            'cantidad' => $registro->cantidad,
                            'codigo_producto' => $registro->codigo_producto,
                            'ubicacion' => $registro->ubicacion_orden,
                            'nombre_usuario_crea' => $registro->usuario_crea,
                            'created_at' => $registro->created_at,
                            'estado' => $registro->estado,
                            'novedades' => $registro->novedades,
                            'updated_at' => $registro->updated_at,
                            'nombre_usuario_modifica' => $registro->usuario_modifica,
                            'consecutivo_etiqueta' => $registro->consecutivo_etiqueta,
                            'consecutivo_etiqueta_total' => $maximosConsecutivoPorOrdenTipoMap[$llaveConsecutivo] ?? $registro->consecutivo_etiqueta,
                            'pieza' => $registro->pieza,
                            'codigo_remision' => $remision->codigo_remision ?? null,
                            'usuario_crea_remision' => $remision->usuario_crea_remision ?? null,
                            'fecha_crea_remision' => $remision->fecha_crea_remision ?? null,
                        ];
                    }
                }, 'opd.id', 'id_etiqueta');

            $etiquetas_generadas = [];
            foreach ($radicadosAgrupados as $radicado) {
                $radicado['ordenes_produccion'] = array_values($radicado['ordenes_produccion']);
                $etiquetas_generadas[] = $radicado;
            }

            usort($etiquetas_generadas, function ($a, $b) {
                return ($a['consecutivo_radicado'] ?? 0) <=> ($b['consecutivo_radicado'] ?? 0);
            });

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listaron las etiquetas generadas de manera correcta","Tipo"=>"success","etiquetas_generadas"=>$etiquetas_generadas];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Ocurrió un error al listar las etiquetas generadas","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }

    public function IncrementarCantidadImpresionesEtiqueta()
    {
        $datos = json_decode($_POST['data'] ?? '{}');
        $idEtiqueta = isset($datos->id_etiqueta) ? (int) $datos->id_etiqueta : 0;

        if ($idEtiqueta <= 0) {
            return json_encode([
                'Titulo' => 'Error',
                'Respuesta' => 'Identificador de etiqueta no válido',
                'Tipo' => 'error',
            ]);
        }

        try {
            $afectados = DB::table('ordenes_produccion_detalles')
                ->where('id', $idEtiqueta)
                ->update([
                    'cantidad_impresiones' => DB::raw('cantidad_impresiones + 1'),
                    'id_usuario_modifica' => Auth::id(),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            if ($afectados === 0) {
                return json_encode([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró la etiqueta indicada',
                    'Tipo' => 'error',
                ]);
            }

            return json_encode([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Impresión registrada',
                'Tipo' => 'success',
            ]);
        } catch (\Throwable $th) {
            return json_encode([
                'Titulo' => 'Error',
                'Respuesta' => 'No fue posible registrar la impresión',
                'Tipo' => 'error',
            ]);
        }
    }

    public function ObtenerFechaCreacionEtiqueta()
    {
        $datos = json_decode($_POST['data'] ?? '{}');
        $idEtiqueta = isset($datos->id_etiqueta) ? (int) $datos->id_etiqueta : 0;

        if ($idEtiqueta <= 0) {
            return json_encode([
                'Titulo' => 'Error',
                'Respuesta' => 'Identificador de etiqueta no válido',
                'Tipo' => 'error',
            ]);
        }

        try {
            $etiqueta = DB::table('ordenes_produccion_detalles')
                ->where('id', $idEtiqueta)
                ->select('created_at')
                ->first();

            if (!$etiqueta || empty($etiqueta->created_at)) {
                return json_encode([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró la fecha de creación de la etiqueta',
                    'Tipo' => 'error',
                ]);
            }

            return json_encode([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Fecha de creación consultada correctamente',
                'Tipo' => 'success',
                'fecha' => substr((string) $etiqueta->created_at, 0, 10),
            ]);
        } catch (\Throwable $th) {
            return json_encode([
                'Titulo' => 'Error',
                'Respuesta' => 'No fue posible consultar la fecha de creación',
                'Tipo' => 'error',
            ]);
        }
    }
}
