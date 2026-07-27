<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\control_vidrio;
use App\Models\ordenes_produccion_vidrio;
use App\Services\NotificacionDevolucionService;
use ZipArchive;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Layout;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

date_default_timezone_set('America/Bogota');
class ControlVidrioController extends Controller
{
    public function index()
    {
        return view('control_vidrio.index');
    }
    public function ListarControlVidrio(){
        $control_vidrio = [];
        try {
            // $control_vidrio = DB::table('control_vidrio')
            //     ->join('radicaciones', 'control_vidrio.id_radicado', '=', 'radicaciones.id')
            //     ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
            //     ->join('obras', 'contratos.idObra', '=', 'obras.id')
            //     ->whereExists(function ($query) {
            //         $query->select(DB::raw(1))
            //             ->from('ordenes_produccion_radicados as opr')
            //             ->whereColumn('opr.id_radicado', 'control_vidrio.id_radicado')
            //             ->whereExists(function ($q2) {
            //                 $q2->select(DB::raw(1))
            //                     ->from('consolidado_vidrios as cv')
            //                     ->where('cv.tipo_orden', 1) // Asegurarse de que sea tipo 1
            //                     ->whereColumn('cv.id_orden_produccion', 'opr.id');
            //             });
            //     })
            //     ->select(
            //         DB::raw('MIN(control_vidrio.id) as id'),
            //         'control_vidrio.id_radicado',
            //         'control_vidrio.estado',
            //         'obras.nombre as nombre_obra',
            //         'radicaciones.consecutivo as consecutivo_radicado',
            //         'control_vidrio.fecha',
            //         'control_vidrio.consecutivo'
            //     )
            //     ->groupBy(
            //         'control_vidrio.id_radicado',
            //         'control_vidrio.estado',
            //         'obras.nombre',
            //         'radicaciones.consecutivo',
            //         'control_vidrio.fecha',
            //         'control_vidrio.consecutivo'
            //     )
            //     ->get();
            $control_vidrio = DB::table('control_vidrio as cvg')
                ->join('radicaciones as r', 'cvg.id_radicado', '=', 'r.id')
                ->join('contratos as c', 'r.idContrato', '=', 'c.id')
                ->join('obras as o', 'c.idObra', '=', 'o.id')

                ->where(function ($w) {
                    // ---- CASO A: Tiene OPR y consolidado tipo_orden=1 ligado a esa OPR
                    $w->whereExists(function ($q) {
                        $q->select(DB::raw(1))
                        ->from('ordenes_produccion_radicados as opr')
                        ->whereColumn('opr.id_radicado', 'cvg.id_radicado')
                        ->whereExists(function ($q2) {
                            $q2->select(DB::raw(1))
                                ->from('consolidado_vidrios as cv1')
                                ->where('cv1.tipo_orden', 1)
                                ->whereColumn('cv1.id_orden_produccion', 'opr.id');
                        });
                    })

                    // ---- CASO B (nuevo): idTipo 2 ó 3, SIN OPR, pero con consolidado tipo_orden=1 por radicado
                    ->orWhere(function ($b) {
                        $b->whereIn('r.idTipo', [2, 3])
                        ->whereNotExists(function ($ne) {
                            $ne->select(DB::raw(1))
                                ->from('ordenes_produccion_radicados as opr')
                                ->whereColumn('opr.id_radicado', 'cvg.id_radicado');
                        })
                        ->whereExists(function ($ex) {
                            $ex->select(DB::raw(1))
                                ->from('consolidado_vidrios as cv2')
                                ->where('cv2.tipo_orden', 1)
                                ->whereColumn('cv2.id_radicado', 'cvg.id_radicado'); // <-- requiere cv2.id_radicado
                        });
                    });
                })

                ->select(
                    DB::raw('MIN(cvg.id) as id'),
                    'cvg.id_radicado',
                    'cvg.estado',
                    'o.id as id_obra',
                    'o.nombre as nombre_obra',
                    'r.consecutivo as consecutivo_radicado',
                    'cvg.fecha',
                    'cvg.consecutivo',
                    'r.idTipo as tipo_radicado'
                )
                ->groupBy(
                    'cvg.id_radicado',
                    'cvg.estado',
                    'o.id',
                    'o.nombre',
                    'r.consecutivo',
                    'cvg.fecha',
                    'cvg.consecutivo'
                )
                ->get();


            // Paso 2: Obtener todos los adjuntos de tipo 2 en una sola consulta
            $idsRadicados = $control_vidrio->pluck('id_radicado')->unique()->toArray();

            $adjuntos = DB::table('ingenierias_adjuntos')
                ->whereIn('tipo_documento', [2, 7])
                ->whereIn('id_radicacion', $idsRadicados)
                ->get()
                ->groupBy('id_radicacion');

            // Paso 3: Asociar los adjuntos a cada item
            foreach ($control_vidrio as $item) {
                $item->adjuntos = $adjuntos[$item->id_radicado] ?? collect(); // colección vacía si no hay
            }

            // Paso 4: Novedades pendientes de vidrio (proceso = 7) por radicado
            $novedadesPorRadicado = DB::table('ordenes_produccion_radicados_novedades as n')
                ->join('ordenes_produccion_radicados as op', 'n.id_orden_produccion', '=', 'op.id')
                ->whereIn('op.id_radicado', $idsRadicados)
                ->where('n.estado', '1')
                ->where('n.proceso', '7')
                ->select('op.id_radicado', DB::raw('COUNT(n.id) as total'))
                ->groupBy('op.id_radicado')
                ->pluck('total', 'id_radicado');

            foreach ($control_vidrio as $item) {
                $item->novedades_pendientes = (int) ($novedadesPorRadicado[$item->id_radicado] ?? 0);
            }

            $operariosVidrio = DB::table('users')
                ->select('id', 'name')
                ->where('estado', 1)
                ->whereIn('id', function ($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->where('role_id', 51);
                })
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control vidrio de manera correcta","Tipo"=>"success","control_vidrio"=>$control_vidrio,"operariosVidrio"=>$operariosVidrio];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlVidrio()
    {
        $datos = json_decode($_POST['data']);

        try {
            $id_radicado = DB::table('control_vidrio')
                ->where('id', $datos->id)
                ->value('id_radicado');

            $idTipo = DB::table('radicaciones')
                ->where('id', $id_radicado)
                ->value('idTipo');

            // 1) OPR reales
            $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                ->select('id', 'numero_estructura', 'orden_produccion', 'estado_vidrio','actividad')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->get()
                ->map(function ($item) {
                    $item->todos_seleccionados  = false;
                    $item->consolidado_vidrios  = collect(); // colección vacía

                    // Motivo de la devolución (formulario de calidad más reciente de la orden)
                    $historialCalidad = DB::table('ordenes_produccion_calidad_historial')
                        ->where('id_orden_produccion', $item->id)
                        ->orderByDesc('id')
                        ->first(['descripcion', 'piezas_devolucion']);
                    $item->formulario_calidad = $historialCalidad->descripcion ?? null;
                    // Piezas (consecutivos) que se devolvieron desde calidad.
                    $item->piezas_devolucion = $historialCalidad->piezas_devolucion ?? null;

                    // Novedades pendientes de vidrio (proceso = 7) para el badge
                    $item->novedades_pendientes = DB::table('ordenes_produccion_radicados_novedades')
                        ->where('id_orden_produccion', $item->id)
                        ->where('estado', '1')
                        ->where('proceso', '7')
                        ->count();
                    return $item;
                });

            $hayOPR = $ordenes_produccion_radicados->isNotEmpty();

            // 2) Consolidados: si hay OPR -> solo los que pertenecen a esas OPR.
            //    Si NO hay OPR y el radicado es tipo 2/3 -> por radicado (opcional: huérfanos).
            $consolidadosRaw = DB::table('consolidado_vidrios')
                ->when($hayOPR, function ($q) use ($ordenes_produccion_radicados) {
                    return $q->whereIn('id_orden_produccion', $ordenes_produccion_radicados->pluck('id'));
                }, function ($q) use ($id_radicado, $idTipo) {
                    if (in_array((int)$idTipo, [2, 3], true)) {
                        $q->where('id_radicado', $id_radicado);
                        // ⚠️ Si en tu modelo los “huérfanos” tienen id_orden_produccion NULL,
                        // descomenta la línea siguiente para traer SOLO esos:
                        $q->whereNull('id_orden_produccion');
                        return $q;
                    }
                    // No hay OPR y el radicado NO es tipo 2/3 -> no se debe traer nada
                    return $q->whereRaw('0=1');
                })
                ->where('tipo_orden', 1)
                ->get()
                ->map(function ($consolidado) {
                    // total de vidrio
                    $cantidad_total = DB::table('ordenes_produccion_vidrio')
                        ->where('id_consolidado_vidrio', $consolidado->id)
                        ->sum(DB::raw('IFNULL(cantidad, 0)'));

                    $consolidado->seleccionado = false;
                    $consolidado->total_vidrio = (int) $cantidad_total;

                    // ids_responsables -> array
                    $ids_responsables = [];
                    if (!empty($consolidado->ids_responsables)) {
                        $ids_responsables = array_filter(
                            array_map('trim', explode(',', $consolidado->ids_responsables)),
                            fn ($id) => is_numeric($id)
                        );
                    }
                    $consolidado->ids_responsables = $ids_responsables;

                    // nombres_responsables
                    if (!empty($ids_responsables)) {
                        $nombres_responsables = DB::table('users')
                            ->whereIn('id', $ids_responsables)
                            ->pluck('name')
                            ->toArray();
                        $consolidado->nombres_responsables = implode(' - ', $nombres_responsables);
                    } else {
                        $consolidado->nombres_responsables = '';
                    }

                    return $consolidado;
                });

                // 3) Armar la salida final
                if ($hayOPR) {
                    $consolidadosPorOpr = $consolidadosRaw->groupBy('id_orden_produccion');

                    $ordenes_produccion_radicados = $ordenes_produccion_radicados
                        ->map(function ($opr) use ($consolidadosPorOpr) {
                            $opr->consolidado_vidrios = $consolidadosPorOpr->get($opr->id, collect())->values();
                            return $opr;
                        })
                        // Las órdenes devueltas desde calidad (estado_vidrio = 3) se muestran
                        // aunque no tengan consolidados propios, para poder gestionarlas.
                        ->filter(fn ($opr) => $opr->consolidado_vidrios->count() > 0 || (int) $opr->estado_vidrio === 3)
                        ->values();

                } else {
                    // No hay OPR: si es tipo 2/3 y hay consolidados, crear OPR “falsa”
                    if (in_array((int)$idTipo, [2, 3], true) && $consolidadosRaw->count() > 0) {

                        // ---- Reglas para estado_vidrio de la OPR falsa ----
                        $all2    = $consolidadosRaw->every(fn($c) => (int)($c->estado ?? 0) === 2);
                        $all1    = $consolidadosRaw->every(fn($c) => (int)($c->estado ?? 0) === 1);
                        $anyResp = $consolidadosRaw->contains(fn($c) => !empty($c->ids_responsables) && count($c->ids_responsables) > 0);

                        // Si todos en estado 2 => 2
                        // Si todos en estado 1 y alguno con responsables => 1
                        // Si todos en estado 1 y ninguno con responsables => null
                        // (mezclas de estados => null)
                        $estadoFalso = null;
                        if ($all2) {
                            $estadoFalso = 2;
                        } elseif ($all1 && $anyResp) {
                            $estadoFalso = 1;
                        } else {
                            $estadoFalso = null;
                        }

                        $ordenes_produccion_radicados = collect([
                            (object) [
                                'id'                  => null,
                                'numero_estructura'   => null,
                                'orden_produccion'    => "Sin Orden",
                                'estado_vidrio'       => $estadoFalso,
                                'actividad'           => null,
                                'todos_seleccionados' => false,
                                'formulario_calidad'  => null,
                                'piezas_devolucion'   => null,
                                'novedades_pendientes'=> 0,
                                'consolidado_vidrios' => $consolidadosRaw->values(),
                            ],
                        ]);
                    } else {
                        $ordenes_produccion_radicados = collect();
                    }
                }



            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se listó control corte de manera correcta",
                "Tipo" => "success",
                "ordenes_produccion_radicados" => $ordenes_produccion_radicados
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

    public function GuardarDetalleControlVidrio(){
        $datos = json_decode($_POST['data']);
        try {
            $fechaInicio = $datos->fecha_inicio;
            $fechaFin = date('Y-m-d');
            $totalDias = round((strtotime($fechaFin) - strtotime($fechaInicio)) / (60 * 60 * 24));

            // Guardar registro en ordenes_produccion_vidrio
            $registroVidrio = ordenes_produccion_vidrio::create([
                'id_consolidado_vidrio' => $datos->id_consolidado_vidrio,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'total_dias' => $totalDias,
                'cantidad' => $datos->cantidad,
                'observaciones' => $datos->observaciones ?? null,
                'estado' => 1,
                'id_usuario_crea' => Auth::user()->id,
                'created_at' =>  date('Y-m-d H:i:s'),
                'id_usuario_modifica' => Auth::user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Obtener consolidado antes de actualizar
            $consolidado = DB::table('consolidado_vidrios')
                ->where('id', $datos->id_consolidado_vidrio)
                ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                ->first();

            // Actualizar estado del consolidado
            DB::table('consolidado_vidrios')
                ->where('id', $datos->id_consolidado_vidrio)
                ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                ->update(['estado' => $datos->estado]);

            $estadoConsolidados = DB::table('consolidado_vidrios')
                ->where('id_orden_produccion', $consolidado->id_orden_produccion)
                ->whereNotNull('id_orden_produccion')
                ->where('tipo_orden', 1)
                ->pluck('estado');
                // dd($estadoConsolidados);
            if ($estadoConsolidados->isNotEmpty()) {
                // dd('entro 1');
                $estadoConsolidados = $estadoConsolidados->map(fn($estado) => (int) $estado);
                $nuevoEstado = $estadoConsolidados->every(fn($estado) => $estado == 2) ? 2 : 1;

                DB::table('ordenes_produccion_radicados')
                    ->where('id', $consolidado->id_orden_produccion)
                    ->update(['estado_vidrio' => $nuevoEstado]);
            }else{
                // dd('entro');
                // Sin OPR: solo aplicar si radicado es tipo 2 o 3
                $idTipo = (int) DB::table('radicaciones')
                    ->where('id', $consolidado->id_radicado)
                    ->value('idTipo');

                if (in_array($idTipo, [2, 3], true)) {
                    $estadoConsolidados = DB::table('consolidado_vidrios')
                        ->where('id_radicado', $consolidado->id_radicado)
                        ->where('tipo_orden', 1)
                        ->pluck('estado');
                    if ($estadoConsolidados->isNotEmpty()) {
                        $estadoConsolidados = $estadoConsolidados->map(fn($estado) => (int) $estado);
                        $nuevoEstado = $estadoConsolidados->every(fn($estado) => $estado == 2) ? 2 : 1;
                    }
                }
            }
            $ordenesProduccion = DB::table('ordenes_produccion_radicados as opr')
                ->where('opr.id_radicado', $consolidado->id_radicado)
                ->whereNotNull('opr.orden_produccion')
                ->where('opr.actividad', '!=', 0)
                ->whereExists(function ($q) {
                    $q->select(DB::raw(1))
                    ->from('consolidado_vidrios as cv')
                    ->where('cv.tipo_orden', 1)
                    ->whereColumn('cv.id_orden_produccion', 'opr.id');
                })
                ->pluck('opr.estado_vidrio')
                ->map(fn($e) => (int)$e);

            if ($ordenesProduccion->isNotEmpty()) {
                // Con OPR: si TODAS están en 2 -> 3, si no -> 2
                $estadoControlVidrio = $ordenesProduccion->every(fn($e) => $e === 2) ? 3 : 2;

                DB::table('control_vidrio')
                    ->where('id_radicado', $consolidado->id_radicado)
                    ->update(['estado' => $estadoControlVidrio]);

            } else {
                // Sin OPR: solo aplicar si radicado es tipo 2 o 3
                $idTipo = (int) DB::table('radicaciones')
                    ->where('id', $consolidado->id_radicado)
                    ->value('idTipo');

                if (in_array($idTipo, [2, 3], true)) {
                    // Tomar TODOS los consolidados del radicado (tipo_orden=1)
                    $estadosCv = DB::table('consolidado_vidrios')
                        ->where('id_radicado', $consolidado->id_radicado)
                        ->where('tipo_orden', 1)
                        ->pluck('estado')
                        ->map(fn($e) => (int)$e);

                    if ($estadosCv->isNotEmpty()) {
                        // Si TODOS están en 2 -> control_vidrio = 3, de lo contrario = 2
                        $estadoControlVidrio = $estadosCv->every(fn($e) => $e === 2) ? 3 : 2;

                        DB::table('control_vidrio')
                            ->where('id_radicado', $consolidado->id_radicado)
                            ->update(['estado' => $estadoControlVidrio]);
                    }
                }
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el control de vidrio correctamente.","Tipo"=>"success", "nuevoEstado" => $nuevoEstado];
        } catch (\Throwable $th) {
            // Log::error($th); // mejor que dd en producción
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
    }

    public function ReenviarDevolucionesVidrio(){
        $datos = json_decode($_POST['data']);
        try {
            $ordenProduccion = DB::table('ordenes_produccion_radicados')
                ->where('id', $datos->id_orden)
                ->first();

            // Confirmar la devolución: la orden vuelve a quedar finalizada en vidrio
            DB::table('ordenes_produccion_radicados')
                ->where('id', $datos->id_orden)
                ->update([
                    'estado_vidrio'       => 2,
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);

            // Marcar la devolución pendiente como gestionada (soporte informativo).
            DB::table('ordenes_produccion_devoluciones')
                ->where('id_orden_produccion', $datos->id_orden)
                ->where('proceso', 'vidrio')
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
                'vidrio'
            );

            $estadosVidrio = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->pluck('estado_vidrio')
                ->map(fn($estado) => (int) $estado);

            // 👉 Si alguno sigue con estado_vidrio = 3 → la devolución sigue pendiente → estado 4
            if ($estadosVidrio->contains(3)) {
                $nuevoEstadoControl = 4;
            }
            // ✅ Todos son 2 → finalizado → estado 3
            elseif ($estadosVidrio->isNotEmpty() && $estadosVidrio->every(fn($estado) => $estado === 2)) {
                $nuevoEstadoControl = 3;
            }
            // 🔁 Hay mezcla de 1 y 2 → en proceso → estado 2
            elseif ($estadosVidrio->contains(1) || $estadosVidrio->contains(2)) {
                $nuevoEstadoControl = 2;
            }
            // Sin órdenes iniciadas en vidrio → vuelve a creado
            else {
                $nuevoEstadoControl = 1;
            }

            DB::table('control_vidrio')
                ->where('id_radicado', $id_radicado)
                ->update([
                    'estado'              => $nuevoEstadoControl,
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);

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

    public function ListarDetallesVidrio(){
        $datos = json_decode($_POST['data']);
        $ordenes_produccion_vidrio = [];
        try {
            $ordenes_produccion_vidrio = DB::table('ordenes_produccion_vidrio')
                ->where('id_consolidado_vidrio', $datos->id_consolidado_vidrio)
                ->get();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listaron los detalles de vidrio correctamente.","Tipo"=>"success","ordenes_produccion_vidrio"=>$ordenes_produccion_vidrio];
        } catch (\Throwable $th) {
            // Log::error($th); // mejor que dd en producción
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
    }
    public function MostrarDetalleVidrio(){
        $datos = json_decode($_POST['data']);
        $registroControl = "";
        try {
            $registroControl = DB::table('ordenes_produccion_vidrio')
                ->where('id', $datos->id)
                ->first();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listaron los detalles de vidrio correctamente.","Tipo"=>"success","registroControl"=>$registroControl];
        } catch (\Throwable $th) {
            // Log::error($th); // mejor que dd en producción
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
    }
    public function FinalizarVidrioMultiple()
    {
        $datos = json_decode($_POST['data']); // o request()->input('data');

        $ordenesModificadas = []; // Para guardar objetos con id_orden y estado_vidrio

        try {
            $ordenesModificadas = [];
            $radicadoId = null;
            $idTipo     = null;

            foreach ($datos->registros as $registro) {
                $fechaInicio = $registro->fecha_inicio;
                $fechaFin    = date('Y-m-d');
                $totalDias   = round((strtotime($fechaFin) - strtotime($fechaInicio)) / (60 * 60 * 24));

                // 1) Guardar detalle
                ordenes_produccion_vidrio::create([
                    'id_consolidado_vidrio' => $registro->id_consolidado_vidrio,
                    'fecha_inicio'          => $fechaInicio,
                    'fecha_fin'             => $fechaFin,
                    'total_dias'            => $totalDias,
                    'cantidad'              => $registro->cantidad,
                    'observaciones'         => $registro->observaciones ?? null,
                    'estado'                => $registro->estado,
                    'id_usuario_crea'       => Auth::id(),
                    'created_at'            => date('Y-m-d H:i:s'),
                    'id_usuario_modifica'   => Auth::id(),
                    'updated_at'            => date('Y-m-d H:i:s'),
                ]);

                // 2) Tomar consolidado y actualizar su estado
                $consolidado = DB::table('consolidado_vidrios')
                    ->where('id', $registro->id_consolidado_vidrio)
                    ->where('tipo_orden', 1)
                    ->first();

                DB::table('consolidado_vidrios')
                    ->where('id', $registro->id_consolidado_vidrio)
                    ->where('tipo_orden', 1)
                    ->update(['estado' => $registro->estado]);

                // Inicializar radicado e idTipo una sola vez
                if (is_null($radicadoId) && $consolidado) {
                    $radicadoId = $consolidado->id_radicado;
                    $idTipo = (int) DB::table('radicaciones')->where('id', $radicadoId)->value('idTipo');
                }

                // 3) Recalcular estado de la OPR si existe
                if (!is_null($consolidado->id_orden_produccion)) {
                    $estadoConsolidados = DB::table('consolidado_vidrios')
                        ->where('id_orden_produccion', $consolidado->id_orden_produccion)
                        ->where('tipo_orden', 1)
                        ->pluck('estado')
                        ->map(fn($e) => (int) $e);

                    if ($estadoConsolidados->isNotEmpty()) {
                        $nuevoEstado = $estadoConsolidados->every(fn($e) => $e === 2) ? 2 : 1;

                        DB::table('ordenes_produccion_radicados')
                            ->where('id', $consolidado->id_orden_produccion)
                            ->update(['estado_vidrio' => $nuevoEstado]);

                        // Añadir/actualizar en $ordenesModificadas
                        $codigo_orden = $consolidado->id_orden_produccion;
                        $yaExiste = false;
                        foreach ($ordenesModificadas as &$orden) {
                            if ($orden['id_orden'] == $codigo_orden) {
                                $orden['estado_vidrio'] = $nuevoEstado;
                                $yaExiste = true;
                                break;
                            }
                        }
                        if (!$yaExiste) {
                            $ordenesModificadas[] = [
                                'id_orden'      => $codigo_orden,
                                'estado_vidrio' => $nuevoEstado,
                            ];
                        }
                    }
                } else {
                    // 4) SIN OPR: sólo para idTipo 2/3, calcular estado de la "OPR Sin Orden"
                    if (in_array((int)$idTipo, [2, 3], true)) {
                        $estadosCvRadicado = DB::table('consolidado_vidrios')
                            ->where('id_radicado', $consolidado->id_radicado)
                            ->where('tipo_orden', 1)
                            ->pluck('estado')
                            ->map(fn($e) => (int)$e);

                        if ($estadosCvRadicado->isNotEmpty()) {
                            $nuevoEstadoSinOrden = $estadosCvRadicado->every(fn($e) => $e === 2) ? 2 : 1;

                            // Añadir/actualizar "Sin Orden" en $ordenesModificadas (una sola vez)
                            $yaExiste = false;
                            foreach ($ordenesModificadas as &$orden) {
                                if ($orden['id_orden'] === null) {
                                    $orden['estado_vidrio'] = $nuevoEstadoSinOrden;
                                    $yaExiste = true;
                                    break;
                                }
                            }
                            if (!$yaExiste) {
                                $ordenesModificadas[] = [
                                    'id_orden'      => null,
                                    'estado_vidrio' => $nuevoEstadoSinOrden,
                                ];
                            }
                        }
                    }
                }
            }

            // 5) Al FINAL: actualizar control_vidrio UNA sola vez
            $oprEstados = DB::table('ordenes_produccion_radicados as opr')
                ->where('opr.id_radicado', $radicadoId)
                ->whereNotNull('opr.orden_produccion')
                ->where('opr.actividad', '!=', 0)
                ->whereExists(function ($q) {
                    $q->select(DB::raw(1))
                        ->from('consolidado_vidrios as cv')
                        ->where('cv.tipo_orden', 1)
                        ->whereColumn('cv.id_orden_produccion', 'opr.id');
                })
                ->pluck('opr.estado_vidrio')
                ->map(fn($e) => (int)$e);

            if ($oprEstados->isNotEmpty()) {
                // Con OPR activas: si TODAS en 2 -> 3, si no -> 2
                $estadoControlVidrio = $oprEstados->every(fn($e) => $e === 2) ? 3 : 2;

                DB::table('control_vidrio')
                    ->where('id_radicado', $radicadoId)
                    ->update(['estado' => $estadoControlVidrio]);

            } else {
                // Sin OPR activas: sólo para idTipo 2/3
                if (in_array((int)$idTipo, [2, 3], true)) {
                    $estadosCv = DB::table('consolidado_vidrios')
                        ->where('id_radicado', $radicadoId)
                        ->where('tipo_orden', 1)
                        ->pluck('estado')
                        ->map(fn($e) => (int)$e);

                    if ($estadosCv->isNotEmpty()) {
                        $estadoControlVidrio = $estadosCv->every(fn($e) => $e === 2) ? 3 : 2;

                        DB::table('control_vidrio')
                            ->where('id_radicado', $radicadoId)
                            ->update(['estado' => $estadoControlVidrio]);
                    }
                }
            }


            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se finalizó correctamente.",
                "Tipo" => "success",
                "OrdenesModificadas" => $ordenesModificadas
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contacte al administrador.",
                "Tipo" => "error"
            ];
        }

        return response()->json($mensaje);
    }

    public function AsignarResponsableVidrio(){
        $datos = json_decode($_POST['data']);
        try {
            $idsResponsables = implode(',', $datos->ids_responsables);

            DB::table('consolidado_vidrios')
                ->where('id', $datos->id_consolidado_vidrio)
                ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                ->update([
                    'ids_responsables' => $idsResponsables,
                    'id_usuario_modifica' => auth()->id(),   // O el ID del usuario que corresponda
                    'updated_at' =>  date('Y-m-d H:i:s'),
                ]);

            // Verificar si el consolidado tiene un id_orden_produccion
            $consolidado = DB::table('consolidado_vidrios')
                ->where('id', $datos->id_consolidado_vidrio)
                ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                ->first();

            if ($consolidado && $consolidado->id_orden_produccion) {
                // Actualizar el estado_vidrio de la orden de producción
                DB::table('ordenes_produccion_radicados')
                    ->where('id', $consolidado->id_orden_produccion)
                    ->update(['estado_vidrio' => 1]); // Asignar estado 1 (en proceso)

                // Obtener el id_radicado relacionado a la orden de producción
                // $ordenProduccion = DB::table('ordenes_produccion_radicados')
                //     ->select('id_radicado')
                //     ->where('id', $consolidado->id_orden_produccion)
                //     ->first();

                if ($consolidado->id_radicado) {
                    // Actualizar el estado en control_vidrio a 2
                    DB::table('control_vidrio')
                        ->where('id_radicado', $consolidado->id_radicado)
                        ->update(['estado' => 2]);
                }
            }


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se asignó el responsable correctamente.","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
    }
    public function AsignarResponsablesMultiplesVidrio(){
        $datos = json_decode($_POST['data']);
        try {
            foreach ($datos->registros as $registro) {
                $idsResponsables = implode(',', $registro->ids_responsables);

                DB::table('consolidado_vidrios')
                    ->where('id', $registro->id_consolidado_vidrio)
                    ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                    ->update([
                        'ids_responsables' => $idsResponsables,
                        'id_usuario_modifica' => auth()->id(),   // O el ID del usuario que corresponda
                        'updated_at' =>  date('Y-m-d H:i:s'),
                    ]);

                // Verificar si el consolidado tiene un id_orden_produccion
                $consolidado = DB::table('consolidado_vidrios')
                    ->where('id', $registro->id_consolidado_vidrio)
                    ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                    ->first();
                if ($consolidado && $consolidado->id_orden_produccion) {
                    // Actualizar el estado_vidrio de la orden de producción
                    DB::table('ordenes_produccion_radicados')
                        ->where('id', $consolidado->id_orden_produccion)
                        ->update(['estado_vidrio' => 1]); // Asignar estado 1 (en proceso)

                    // Obtener el id_radicado relacionado a la orden de producción
                    $ordenProduccion = DB::table('ordenes_produccion_radicados')
                        ->select('id_radicado')
                        ->where('id', $consolidado->id_orden_produccion)
                        ->first();

                    if ($consolidado->id_radicado) {
                        // Actualizar el estado en control_vidrio a 2
                        DB::table('control_vidrio')
                            ->where('id_radicado', $consolidado->id_radicado)
                            ->update(['estado' => 2]);
                    }
                }
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se asignaron los responsables correctamente.","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
    }

    public function GenerarExcelControlVidrio()
    {
        $ids = explode(',', request()->query('ids'));

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($ids as $id) {

            // $control_vidrio = DB::table('control_vidrio')
            //     ->join('radicaciones', 'control_vidrio.id_radicado', '=', 'radicaciones.id')
            //     ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
            //     ->join('obras', 'contratos.idObra', '=', 'obras.id')
            //     ->select(
            //         DB::raw('MIN(control_vidrio.id) as id'),
            //         'control_vidrio.id_radicado',
            //         'control_vidrio.estado',
            //         'obras.nombre as nombre_obra',
            //         'radicaciones.consecutivo as consecutivo_radicado',
            //         'control_vidrio.fecha',
            //         'control_vidrio.consecutivo'
            //     )
            //     ->where('control_vidrio.id', $id)
            //     ->get();

            // $id_radicado = DB::table('control_vidrio')
            //     ->where('id', $id)
            //     ->value('id_radicado');

            // $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
            //     ->select('id', 'numero_estructura', 'orden_produccion', 'estado_vidrio')
            //     ->where('id_radicado', $id_radicado)
            //     ->whereNotNull('orden_produccion')
            //     ->get();

            // $consolidados = DB::table('consolidado_vidrios')
            //     ->select('consolidado_vidrios.*', 'ordenes_produccion_radicados.numero_estructura', 'ordenes_produccion_radicados.orden_produccion as cod_orden')
            //     ->join('ordenes_produccion_radicados', 'consolidado_vidrios.id_orden_produccion', '=', 'ordenes_produccion_radicados.id')
            //     ->whereIn('consolidado_vidrios.id_orden_produccion', $ordenes_produccion_radicados->pluck('id'))
            //     ->orderBy('consolidado_vidrios.id_orden_produccion') // Ordena por el campo deseado
            //     ->get();
            // 1) Datos base
            $id_radicado = DB::table('control_vidrio')
            ->where('id', $id)
            ->value('id_radicado');

            $idTipo = (int) DB::table('radicaciones')
            ->where('id', $id_radicado)
            ->value('idTipo');

            // (opcional) si solo necesitas un control_vidrio por id, usa first() en lugar de get()
            $control_vidrio = DB::table('control_vidrio')
            ->join('radicaciones', 'control_vidrio.id_radicado', '=', 'radicaciones.id')
            ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
            ->join('obras', 'contratos.idObra', '=', 'obras.id')
            ->select(
                'control_vidrio.id',
                'control_vidrio.id_radicado',
                'control_vidrio.estado',
                'obras.nombre as nombre_obra',
                'radicaciones.consecutivo as consecutivo_radicado',
                'control_vidrio.fecha',
                'control_vidrio.consecutivo'
            )
            ->where('control_vidrio.id', $id)
            ->first();

            // 2) OPR del radicado (solo las que sí tienen código)
            $ordenes = DB::table('ordenes_produccion_radicados')
            ->select('id', 'numero_estructura', 'orden_produccion', 'estado_vidrio')
            ->where('id_radicado', $id_radicado)
            ->whereNotNull('orden_produccion')
            ->get();

            // 3) Consolidados (con OPR -> por OPR; sin OPR -> por radicado + tipo_orden=1)
            $consolidados = DB::table('consolidado_vidrios as cv')
            ->when($ordenes->isNotEmpty(), function ($q) use ($ordenes) {
                // Caso: CON OPR -> solo los de esas OPR
                return $q->join('ordenes_produccion_radicados as opr', 'cv.id_orden_produccion', '=', 'opr.id')
                        ->whereIn('cv.id_orden_produccion', $ordenes->pluck('id'))
                        ->select(
                            'cv.*',
                            'opr.numero_estructura',
                            DB::raw('opr.orden_produccion as cod_orden')
                        );
            }, function ($q) use ($id_radicado, $idTipo) {
                // Caso: SIN OPR -> solo si idTipo es 2 o 3, por radicado y tipo_orden = 1
                if (in_array($idTipo, [2, 3], true)) {
                    return $q->where('cv.id_radicado', $id_radicado)
                            ->where('cv.tipo_orden', 1)
                            ->select(
                                'cv.*',
                                DB::raw('NULL as numero_estructura'),
                                DB::raw("'Sin Orden' as cod_orden")
                            );
                }
                // Si no es tipo 2/3, no traer nada en el fallback
                return $q->whereRaw('0=1');
            })
            ->orderBy('cod_orden')           // ordena por código de orden (o "Sin Orden")
            ->orderBy('cv.id_orden_produccion')
            ->orderBy('cv.id')
            ->get();


            // dd($control_vidrio, $ordenes_produccion_radicados, $consolidados);

            if ($consolidados->isEmpty()) {
                continue;
            }



            $consecutivo          = $control_vidrio->consecutivo;
            $nombre_obra          = $control_vidrio->nombre_obra;
            $fecha                = $control_vidrio->fecha;
            $consecutivo_radicado = $control_vidrio->consecutivo_radicado;
            // dd($control_pintura);

            // Crear una hoja nueva
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle($consecutivo);

            $totalCantidad = $consolidados->sum('cantidad');
            $totalCantidadFormateado = number_format($totalCantidad, 2, ',', '.');
            $totalAncho= $consolidados->sum('ancho');
            $totalAnchoFormateado = number_format($totalAncho, 2, ',', '.');
            $totalAlto = $consolidados->sum('alto');
            $totalAltoFormateado = number_format($totalAlto, 2, ',', '.');
            $totalM2Total = $consolidados->sum(function ($item) {
                return (float) $item->metros_cuadrados;
            });
            $totalM2TotalFormateado = number_format($totalM2Total, 2, ',', '.');

            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('Ventanar Logo');
            $drawing->setPath(public_path('build/images/ventanar_logo_2.png')); 
            $drawing->setHeight(65); 
            $drawing->setCoordinates('A1'); 
            $drawing->setWorksheet($sheet);
            $sheet->mergeCells("A1:B1");
            $sheet->mergeCells("C1:L1");
            $sheet->mergeCells("B2:C2");
            $sheet->mergeCells("D2:G2");
            $sheet->mergeCells("H2:K2");
            $sheet->mergeCells("L2:M2");
            $sheet->mergeCells("A3:M3");
            $sheet->setCellValue(
                "C1",
                "CONTROL VIDRIO  "
            );
            $sheet->getStyle("A1")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 16,
                ],
                "alignment" => [
                    "horizontal" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet
                ->getStyle("A1")
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet
                ->getStyle("A1")
                ->getFill()
                ->getStartColor()
                ->setRGB("F2F2F2");
            $sheet
                ->getStyle("A1:M1")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );
            $sheet->getStyle("C1")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 16,
                ],
                "alignment" => [
                    "horizontal" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet
                ->getStyle("C1:M1")
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet
                ->getStyle("C1:M1")
                ->getFill()
                ->getStartColor()
                ->setRGB("F2F2F2");
            $sheet
                ->getStyle("C1:M1")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );
            // Ajustar altura de la fila del título
            $sheet->getRowDimension("1")->setRowHeight(40);
            $sheet->setCellValue("M1", "CODIGO: F-DES-003\nVERSIÓN: 05\nFECHA: 15-11-2022");
            $sheet->getStyle("M1")->getAlignment()->setWrapText(true);
            $sheet->getStyle("M1")->getFont()->setBold(true)->setSize(9);
            $sheet->getStyle("M1")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            $sheet->setCellValue("A2", "CONSECUTIVO: $consecutivo");
            $sheet->setCellValue("B2", "OBRA: $nombre_obra");
            $sheet->setCellValue("E2", "FECHA CREACIÓN: $fecha");
            $sheet->setCellValue("H2", "RADICADO: $consecutivo_radicado");

            $sheet->getStyle("A2")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 12,
                ],
                "alignment" => [
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
            $sheet->getStyle("B2")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 12,
                ],
                "alignment" => [
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
            $sheet->getStyle("E2")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 12,
                ],
                "alignment" => [
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
            $sheet->getStyle("H2")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 12,
                ],
                "alignment" => [
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet
            ->getStyle("A2:M2")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(
                \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
            );
            $sheet->getRowDimension("2")->setRowHeight(20);

            $sheet->setCellValue(
                "A3",
                "ORDENES PRODUCCIÓN"
            );

            $sheet->getStyle("A3")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 12,
                ],
                "alignment" => [
                    "horizontal" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet
                ->getStyle("A3")
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet
                ->getStyle("A3")
                ->getFill()
                ->getStartColor()
                ->setRGB("F2F2F2");
            $sheet
                ->getStyle("A3:M3")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );
            // Ajustar altura de la fila del título
            $sheet->getRowDimension("3")->setRowHeight(25);

            // Establecer los encabezados
            $sheet->setCellValue("A4", "Codigo Orden");
            $sheet->setCellValue("B4", "Numero Estructura");
            $sheet->setCellValue("C4", "Composición");
            $sheet->setCellValue("D4", "Color");
            $sheet->setCellValue("E4", "Cantidad");
            $sheet->setCellValue("F4", "Ancho");
            $sheet->setCellValue("G4", "Alto");
            $sheet->setCellValue("H4", "Metros Cuadrados");
            $sheet->setCellValue("I4", "Espesor");
            $sheet->setCellValue("J4", "DT");
            $sheet->setCellValue("K4", "Despacho");
            $sheet->setCellValue("L4", "Fecha");
            $sheet->setCellValue("M4", "Codigo de Barras");

            $sheet->getColumnDimension("A")->setWidth(30);
            $sheet->getColumnDimension("B")->setWidth(20);
            $sheet->getColumnDimension("C")->setWidth(80);
            $sheet->getColumnDimension("D")->setWidth(30);
            $sheet->getColumnDimension("E")->setWidth(15);
            $sheet->getColumnDimension("F")->setWidth(15);
            $sheet->getColumnDimension("G")->setWidth(15);
            $sheet->getColumnDimension("H")->setWidth(20);
            $sheet->getColumnDimension("I")->setWidth(15);
            $sheet->getColumnDimension("J")->setWidth(20);
            $sheet->getColumnDimension("K")->setWidth(15);
            $sheet->getColumnDimension("L")->setWidth(15);
            $sheet->getColumnDimension("M")->setWidth(30);

            $sheet
                ->getStyle("A4:M4")
                ->getFont()
                ->setBold(true);
            $sheet
                ->getStyle("A4:M4")
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()
                ->setRGB("CCFFCC");
            $sheet
                ->getStyle("A4:M4")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );
            $sheet->getRowDimension(4)->setRowHeight(15);
            $row = 5;
            $index =0;
            $valorEscrito = false;
            foreach ($consolidados as $dato) {
                $numeroFormateado = str_pad($dato->numero_estructura, 3, '0', STR_PAD_LEFT);
                $sheet->setCellValueExplicit("A" . $row, $dato->cod_orden, DataType::TYPE_STRING);
                $sheet->setCellValueExplicit("B" . $row, $numeroFormateado, DataType::TYPE_STRING);
                $sheet->setCellValue("C" . $row, $dato->composicion);
                $sheet->setCellValue("D" . $row, $dato->color);
                $sheet->setCellValue("E" . $row, $dato->cantidad);
                $sheet->setCellValue("F" . $row, $dato->ancho);
                $sheet->setCellValue("G" . $row, $dato->alto);
                $sheet->setCellValue("H" . $row, $dato->metros_cuadrados);
                $sheet->setCellValue("I" . $row, $dato->esp);
                $sheet->setCellValue("J" . $row, $dato->dt);
                $sheet->setCellValue("K" . $row, $dato->despacho);
                $sheet->setCellValue("L" . $row, $dato->fecha_entrega);
                $sheet->setCellValueExplicit("M" . $row, $dato->codigo_barras, DataType::TYPE_STRING);
                // Aplicar bordes y alineación
                foreach (["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M"] as $col) {
                    $sheet->getStyle($col . $row)->getBorders()->getAllBorders()
                        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $sheet->getStyle($col . $row)->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                }
                // Colorear filas alternadas
                if ($index % 2 == 0) {
                    $sheet->getStyle("A" . $row . ":M" . $row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setRGB("F2F2F2");
                } else {
                    $sheet->getStyle("A" . $row . ":M" . $row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setRGB("FFFFFF");
                }

                $row++;
                $index++;
            }

            // Agregar la fila final con datos en H, I, K, L, M
            $sheet->setCellValue("D" . $row, "TOTAL");
            $sheet->setCellValue("E" . $row, $totalCantidadFormateado); // Cambia con el valor deseado
            $sheet->setCellValue("F" . $row, $totalAnchoFormateado);
            $sheet->setCellValue("G" . $row, $totalAltoFormateado);
            $sheet->setCellValue("H" . $row, $totalM2TotalFormateado);
            // $sheet->setCellValue("L" . $row, $totalKgFormateado);

            // Aplicar bordes y alineación solo en H, I, K, L, M
            foreach (["D","E", "F", "G", "H"] as $col) {
                $sheet->getStyle($col . $row)->getBorders()->getAllBorders()
                ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->getStyle($col . $row)->getAlignment()
                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            }

            // Aplicar color de fondo solo a H, I, K, L, M
            $sheet->getStyle("D" . $row . ":H" . $row)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB("D9EAD3");

        }
        $date = date('Y-m-d');
        // Guardar archivo y descargar
        $writer = new Xlsx($spreadsheet);
        $fileName = "control_vidrio{$date}.xlsx";
        $filePath = storage_path("app/public/{$fileName}");
        $writer->save($filePath);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    public function GenerarPdfVidrio()
    {
        $datos = json_decode($_POST['data']); // Ahora es un array de IDs
        try {
            // 1) Radicados desde los controles seleccionados
            $id_radicados = DB::table('control_vidrio')
            ->whereIn('id', $datos)
            ->pluck('id_radicado');

            // 2) Mapa de idTipo por radicado
            $idTipos = DB::table('radicaciones')
            ->whereIn('id', $id_radicados)
            ->pluck('idTipo', 'id'); // [id_radicado => idTipo]

            // 3) OPR reales por esos radicados
            $ordenes = DB::table('ordenes_produccion_radicados')
            ->select('id', 'id_radicado', 'numero_estructura', 'orden_produccion', 'estado_vidrio')
            ->whereIn('id_radicado', $id_radicados)
            ->whereNotNull('orden_produccion')
            ->get()
            ->map(function ($o) {
                $o->todos_seleccionados = false;
                $o->consolidado_vidrios = collect();
                return $o;
            });

            $oprIds = $ordenes->pluck('id');

            // 4) Consolidados de esas OPR (tipo_orden = 1)
            $consolidadosOPR = DB::table('consolidado_vidrios')
            ->whereIn('id_orden_produccion', $oprIds)
            ->where('tipo_orden', 1)
            ->get()
            ->map(function ($c) {
                // total vidrio
                $c->total_vidrio = (int) DB::table('ordenes_produccion_vidrio')
                    ->where('id_consolidado_vidrio', $c->id)
                    ->sum(DB::raw('IFNULL(cantidad, 0)'));

                // ids_responsables -> array numérico
                $ids = [];
                if (!empty($c->ids_responsables)) {
                    $ids = array_filter(array_map('trim', explode(',', $c->ids_responsables)), fn($x) => is_numeric($x));
                }
                $c->ids_responsables = $ids;

                // nombres
                if (!empty($ids)) {
                    $nombres = DB::table('users')->whereIn('id', $ids)->pluck('name')->toArray();
                    $c->nombres_responsables = implode(' - ', $nombres);
                } else {
                    $c->nombres_responsables = '';
                }

                $c->seleccionado = false;
                return $c;
            })
            ->groupBy('id_orden_produccion'); // [opr_id => Collection<consolidado>]

            // 5) Adjuntar consolidados a sus OPR y filtrar OPR sin consolidados
            $ordenes_con_consolidados = $ordenes
            ->filter(fn($o) => isset($consolidadosOPR[$o->id]) && $consolidadosOPR[$o->id]->count() > 0)
            ->map(function ($o) use ($consolidadosOPR) {
                $o->consolidado_vidrios = $consolidadosOPR[$o->id]
                    ->map(function ($cv) use ($o) {
                        // Asegurar que el campo orden_produccion provenga de la OPR
                        $cv->orden_produccion = $o->orden_produccion;
                        return $cv;
                    })
                    ->values();
                return $o;
            })
            ->values();


            // 6) Radicados SIN OPR
            $radicadosConOPR = $ordenes->pluck('id_radicado')->unique();
            $radicadosSinOPR = $id_radicados->diff($radicadosConOPR);

            // Solo aplicar fallback a radicados tipo 2/3
            $radicadosFallback = $radicadosSinOPR->filter(
            fn($rid) => in_array((int)($idTipos[$rid] ?? 0), [2, 3], true)
            );

            // 7) Consolidados por radicado (fallback) tipo_orden = 1
            $consolidadosSinOPR = DB::table('consolidado_vidrios')
            ->whereIn('id_radicado', $radicadosFallback)
            ->where('tipo_orden', 1)
            ->get()
            ->map(function ($c) {
                $c->total_vidrio = (int) DB::table('ordenes_produccion_vidrio')
                    ->where('id_consolidado_vidrio', $c->id)
                    ->sum(DB::raw('IFNULL(cantidad, 0)'));

                $ids = [];
                if (!empty($c->ids_responsables)) {
                    $ids = array_filter(array_map('trim', explode(',', $c->ids_responsables)), fn($x) => is_numeric($x));
                }
                $c->ids_responsables = $ids;

                if (!empty($ids)) {
                    $nombres = DB::table('users')->whereIn('id', $ids)->pluck('name')->toArray();
                    $c->nombres_responsables = implode(' - ', $nombres);
                } else {
                    $c->nombres_responsables = '';
                }

                $c->seleccionado = false;
                return $c;
            })
            ->groupBy('id_radicado'); // [id_radicado => Collection<consolidado>]

            // 8) Crear OPR “falsa” por cada radicado sin OPR que sí tenga consolidados

            $pseudoOrdenes = $radicadosFallback->map(function ($rid) use ($consolidadosSinOPR) {
                $cons = $consolidadosSinOPR->get($rid, collect());
                if ($cons->isEmpty()) return null;

                // Setear orden_produccion = "Sin Orden" tanto en la OPR como en cada consolidado
                $cons = $cons->map(function ($cv) {
                    $cv->orden_produccion = 'Sin Orden';
                    return $cv;
                })->values();

                return (object) [
                    'id'                  => null,
                    'id_radicado'         => $rid,
                    'numero_estructura'   => null,
                    'orden_produccion'    => 'Sin Orden',
                    'estado_vidrio'       => null,
                    'todos_seleccionados' => false,
                    'consolidado_vidrios' => $cons,
                ];
            })->filter()->values();

            // 9) Unir OPR reales + OPR falsas y agrupar por id_radicado
            $ordenes_all = $ordenes_con_consolidados->concat($pseudoOrdenes);

            $ordenes_grouped_by_radicado = $ordenes_all
            ->groupBy('id_radicado')  // [id_radicado => Collection<orden>]
            ->map->values();          // reindexa cada grupo

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se listó control corte de manera correcta",
                "Tipo" => "success",
                "ordenes_produccion_radicados" => $ordenes_grouped_by_radicado
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }

        return json_encode($mensaje);
    }

    public function relacionarConsolidadosConOrdenesProduccion()
    {
        try {
            // Obtener todas las órdenes con orden_produccion no null
            $ordenes = DB::table('ordenes_produccion_radicados')
                ->whereNotNull('orden_produccion')
                ->get();

            foreach ($ordenes as $orden) {
                // Buscar consolidado_vidrios que coincidan con el id_radicado y que aún no tengan id_orden_produccion
                $consolidados = DB::table('consolidado_vidrios')
                    ->where('id_radicado', $orden->id_radicado)
                    ->where('tipo_orden', 1)
                    ->whereNull('id_orden_produccion')
                    ->get();

                foreach ($consolidados as $consolidado) {
                    $codigo = $consolidado->orden_produccion ?? '';
                    $asignado = false;

                    // Intentar match completo y con recortes
                    for ($i = 0; $i <= 3; $i++) {
                        $codigoRecortado = substr($codigo, 0, strlen($codigo) - $i);

                        if (empty($codigoRecortado)) break;

                        if (stripos($orden->orden_produccion, $codigoRecortado) !== false) {
                            // Asignar la orden
                            DB::table('consolidado_vidrios')
                                ->where('id', $consolidado->id)
                                ->update([
                                    'id_orden_produccion' => $orden->id,
                                    'id_usuario_modifica' => auth()->id(),
                                    'updated_at' => date('y-m-d H:i:s')
                                ]);
                            $asignado = true;
                            break;
                        }
                    }
                }
            }
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se relacionaron los consolidados con las órdenes de producción correctamente.",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }

        return json_encode($mensaje);
    }
    public function crearOrdenesVidrioDesdePintura()
    {
        $id_usuario = auth()->id();
        $fechaActual = date('Y-m-d');
        $fechaHoraActual = date('Y-m-d H:i:s');
    
        // 1. Obtener todos los id_radicado únicos de líneas de pintura cuya orden de pintura tenga fecha > 2025-05-24
        $radicados = DB::table('control_pintura_lines as cpl')
            ->join('control_pintura as cp', 'cp.id', '=', 'cpl.id_control_pintura')
            ->where('cp.fecha', '>', '2025-05-24')
            ->whereNotNull('cpl.id_radicado')
            ->select('cpl.id_radicado')
            ->distinct()
            ->get();
    
        foreach ($radicados as $radicado) {
            $id_radicado = $radicado->id_radicado;
    
            $existeVidrio = DB::table('control_vidrio')
                ->where('id_radicado', $id_radicado)
                ->exists();
    
            if (!$existeVidrio) {
                // Obtener el último consecutivo usado
                $controlVidrioAnterior = DB::table('control_vidrio')
                    ->where('estado', '!=', 0)
                    ->orderBy('id', 'desc')
                    ->first();
    
                $consecutivoVidrio = $controlVidrioAnterior
                    ? ((int)$controlVidrioAnterior->consecutivo + 1)
                    : 1;
    
                $consecutivoVidrio = str_pad($consecutivoVidrio, 3, "0", STR_PAD_LEFT);
    
                // Crear una nueva orden de vidrio
                $control_vidrio = new \App\Models\control_vidrio();
                $control_vidrio->id_control_pintura  = null; // no hay un único control_pintura asociado directamente
                $control_vidrio->id_radicado         = $id_radicado;
                $control_vidrio->consecutivo         = $consecutivoVidrio;
                $control_vidrio->fecha               = $fechaActual;
                $control_vidrio->estado              = 1;
                $control_vidrio->id_usuario_crea     = $id_usuario;
                $control_vidrio->id_usuario_modifica = $id_usuario;
                $control_vidrio->created_at          = $fechaHoraActual;
                $control_vidrio->updated_at          = $fechaHoraActual;
                $control_vidrio->save();
            }
        }
    
        return response()->json(['mensaje' => 'Órdenes de vidrio generadas correctamente.']);
    }
    


}
