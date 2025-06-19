<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\control_vidrio;
use App\Models\ordenes_produccion_vidrio;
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
            $control_vidrio = DB::table('control_vidrio')
                ->join('radicaciones', 'control_vidrio.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('ordenes_produccion_radicados as opr')
                        ->whereColumn('opr.id_radicado', 'control_vidrio.id_radicado')
                        ->whereExists(function ($q2) {
                            $q2->select(DB::raw(1))
                                ->from('consolidado_vidrios as cv')
                                ->where('cv.tipo_orden', 1) // Asegurarse de que sea tipo 1
                                ->whereColumn('cv.id_orden_produccion', 'opr.id');
                        });
                })
                ->select(
                    DB::raw('MIN(control_vidrio.id) as id'),
                    'control_vidrio.id_radicado',
                    'control_vidrio.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_vidrio.fecha',
                    'control_vidrio.consecutivo'
                )
                ->groupBy(
                    'control_vidrio.id_radicado',
                    'control_vidrio.estado',
                    'obras.nombre',
                    'radicaciones.consecutivo',
                    'control_vidrio.fecha',
                    'control_vidrio.consecutivo'
                )
                ->get();

            // Paso 2: Obtener todos los adjuntos de tipo 2 en una sola consulta
            $idsRadicados = $control_vidrio->pluck('id_radicado')->unique()->toArray();

            $adjuntos = DB::table('ingenierias_adjuntos')
                ->where('tipo_documento', 2)
                ->whereIn('id_radicacion', $idsRadicados)
                ->get()
                ->groupBy('id_radicacion');

            // Paso 3: Asociar los adjuntos a cada item
            foreach ($control_vidrio as $item) {
                $item->adjuntos = $adjuntos[$item->id_radicado] ?? collect(); // colección vacía si no hay
            }
            $operariosVidrio = DB::table('users')
                ->select('id', 'name')
                ->whereIn('id', function($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->where('role_id', 51);
                })
                // ->orWhereIn('id', function($query) {
                //     $query->select('user_id')
                //         ->from('role_user')
                //         ->where('role_id', 44);
                // })
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control vidrio de manera correcta","Tipo"=>"success","control_vidrio"=>$control_vidrio,"operariosVidrio"=>$operariosVidrio];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    // public function MostrarControlVidrio(){
    //     $datos = json_decode($_POST['data']);
    //     try {
    //             $id_radicado = DB::table('control_vidrio')
    //                 ->select('control_vidrio.id_radicado')
    //                 ->where('control_vidrio.id', $datos->id)
    //                 ->value('id_radicado');

    //             // 1. Obtener todas las OPEs relacionadas al radicado
    //             $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
    //                 ->select('id', 'numero_estructura', 'orden_produccion','estado_vidrio')
    //                 ->where('id_radicado', $id_radicado)
    //                 ->whereNotNull('orden_produccion')
    //                 ->get()
    //                 ->map(function ($item) {
    //                     $item->todos_seleccionados = false;
    //                     $item->consolidado_vidrios = [];
    //                     return $item;
    //                 });

    //                 // 2. Obtener todos los consolidados para esas OPEs
    //                 $consolidados = DB::table('consolidado_vidrios')
    //                 ->whereIn('id_orden_produccion', $ordenes_produccion_radicados->pluck('id'))
    //                 ->get()
    //                 ->map(function ($consolidado) {
    //                     // 3. Sumar la cantidad de sus registros en ordenes_produccion_vidrio
    //                     $cantidad_total = DB::table('ordenes_produccion_vidrio')
    //                         ->where('id_consolidado_vidrio', $consolidado->id)
    //                         ->sum(DB::raw('IFNULL(cantidad, 0)')); // Sumar cantidades, reemplazar nulls por 0

    //                     $consolidado->seleccionado = false;
    //                     $consolidado->total_vidrio = (int) $cantidad_total;

    //                     return $consolidado;
    //                 })
    //                 ->groupBy('id_orden_produccion'); // Agrupar por OPE

    //             // 4. Asignar a cada OPE su grupo de consolidados
    //             $ordenes_produccion_radicados->transform(function ($item) use ($consolidados) {
    //                 $item->consolidado_vidrios = $consolidados[$item->id] ?? collect();
    //                 return $item;
    //             });
    //         $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
    //     }
    //     return json_encode($mensaje);
    // }
    public function MostrarControlVidrio()
    {
        $datos = json_decode($_POST['data']);

        try {
            $id_radicado = DB::table('control_vidrio')
                ->where('id', $datos->id)
                ->value('id_radicado');

            // 1. Obtener todas las OPEs relacionadas al radicado
            $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                ->select('id', 'numero_estructura', 'orden_produccion', 'estado_vidrio')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->get()
                ->map(function ($item) {
                    $item->todos_seleccionados = false;
                    $item->consolidado_vidrios = [];
                    return $item;
                });

            // // 2. Obtener todos los consolidados para esas OPEs
            // $consolidados = DB::table('consolidado_vidrios')
            // ->whereIn('id_orden_produccion', $ordenes_produccion_radicados->pluck('id'))
            // ->get()
            // ->map(function ($consolidado) {
            //     // 3. Sumar la cantidad de sus registros en ordenes_produccion_vidrio
            //     $cantidad_total = DB::table('ordenes_produccion_vidrio')
            //         ->where('id_consolidado_vidrio', $consolidado->id)
            //         ->sum(DB::raw('IFNULL(cantidad, 0)'));

            //     $consolidado->seleccionado = false;
            //     $consolidado->total_vidrio = (int) $cantidad_total;

            //     // NUEVO: Obtener los nombres de los responsables
            //     if (!empty($consolidado->ids_responsables)) {
            //         $ids_responsables = array_filter(
            //             array_map('trim', explode(',', $consolidado->ids_responsables)),
            //             fn($id) => is_numeric($id)
            //         );

            //         if (!empty($ids_responsables)) {
            //             $nombres_responsables = DB::table('users')
            //                 ->whereIn('id', $ids_responsables)
            //                 ->pluck('name')
            //                 ->toArray();
            //                 $consolidado->nombres_responsables = implode(' - ', $nombres_responsables);
            //         } else {
            //             $consolidado->nombres_responsables = '';
            //         }
            //     } else {
            //         $consolidado->nombres_responsables = '';
            //     }


            //     return $consolidado;
            // })
            // ->groupBy('id_orden_produccion');
            $consolidados = DB::table('consolidado_vidrios')
            ->whereIn('id_orden_produccion', $ordenes_produccion_radicados->pluck('id'))
            ->where('tipo_orden',1)
            ->get()
            ->map(function ($consolidado) {
                // Sumar cantidad total de vidrio
                $cantidad_total = DB::table('ordenes_produccion_vidrio')
                    ->where('id_consolidado_vidrio', $consolidado->id)
                    ->sum(DB::raw('IFNULL(cantidad, 0)'));

                $consolidado->seleccionado = false;
                $consolidado->total_vidrio = (int) $cantidad_total;

                // Convertir ids_responsables a array numérico
                $ids_responsables = [];
                if (!empty($consolidado->ids_responsables)) {
                    $ids_responsables = array_filter(
                        array_map('trim', explode(',', $consolidado->ids_responsables)),
                        fn($id) => is_numeric($id)
                    );
                }

                // Asignar como array
                $consolidado->ids_responsables = $ids_responsables;

                // Obtener nombres si hay IDs válidos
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
            })
            ->groupBy('id_orden_produccion');



            // 5. Asignar a cada OPE su grupo de consolidados
            $ordenes_produccion_radicados = $ordenes_produccion_radicados->filter(function ($item) use ($consolidados) {
                return isset($consolidados[$item->id]) && $consolidados[$item->id]->count() > 0;
            })->map(function ($item) use ($consolidados) {
                $item->consolidado_vidrios = $consolidados[$item->id];
                return $item;
            })->values(); // Reindexar colección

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
            $registroTroquelado = ordenes_produccion_vidrio::create([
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

            // Verificar estado de todos los consolidados de la OPE
            $estadoConsolidados = DB::table('consolidado_vidrios')
                ->where('id_orden_produccion', $consolidado->id_orden_produccion)
                ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                ->pluck('estado');

            if ($estadoConsolidados->isNotEmpty()) {
                $estadoConsolidados = $estadoConsolidados->map(fn($estado) => (int) $estado);
                $nuevoEstado = $estadoConsolidados->every(fn($estado) => $estado == 2) ? 2 : 1;

                DB::table('ordenes_produccion_radicados')
                    ->where('id', $consolidado->id_orden_produccion)
                    ->update(['estado_vidrio' => $nuevoEstado]);
            }

            //necesito que busque en ordenes_produccion_radicados donde la actividad sea diferente a 0 y verifique si el estado_vidrio es 2
            $ordenesProduccion = DB::table('ordenes_produccion_radicados as opr')
                ->where('opr.id_radicado', $consolidado->id_radicado)
                ->whereNotNull('opr.orden_produccion')
                ->where('opr.actividad', '!=', 0)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('consolidado_vidrios as cv')
                        ->where('cv.tipo_orden', 1) // Asegurarse de que sea tipo 1
                        ->whereColumn('cv.id_orden_produccion', 'opr.id');
                })
                ->pluck('opr.estado_vidrio');

            if ($ordenesProduccion->isNotEmpty()) {
                $estadoControlVidrio = $ordenesProduccion->every(fn($estado) => $estado == 2) ? 3 : 2;
                DB::table('control_vidrio')
                    ->where('id_radicado', $consolidado->id_radicado)
                    // ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                    ->update(['estado' => $estadoControlVidrio]);
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el control de vidrio correctamente.","Tipo"=>"success", "nuevoEstado" => $nuevoEstado];
        } catch (\Throwable $th) {
            // Log::error($th); // mejor que dd en producción
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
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
            foreach ($datos->registros as $registro) {
                $fechaInicio = $registro->fecha_inicio;
                $fechaFin = date('Y-m-d');
                $totalDias = round((strtotime($fechaFin) - strtotime($fechaInicio)) / (60 * 60 * 24));

                // Guardar registro en ordenes_produccion_vidrio
                $registroVidrio = ordenes_produccion_vidrio::create([
                    'id_consolidado_vidrio' => $registro->id_consolidado_vidrio,
                    'fecha_inicio' => $fechaInicio,
                    'fecha_fin' => $fechaFin,
                    'total_dias' => $totalDias,
                    'cantidad' => $registro->cantidad,
                    'observaciones' => $registro->observaciones ?? null,
                    'estado' => $registro->estado,
                    'id_usuario_crea' => Auth::user()->id,
                    'created_at' =>  date('Y-m-d H:i:s'),
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' =>  date('Y-m-d H:i:s'),
                ]);

                // Obtener consolidado antes de actualizar
                $consolidado = DB::table('consolidado_vidrios')
                    ->where('id', $registro->id_consolidado_vidrio)
                    ->first();

                // Actualizar estado del consolidado
                DB::table('consolidado_vidrios')
                    ->where('id', $registro->id_consolidado_vidrio)
                    ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                    ->update(['estado' => $registro->estado]);

                // Verificar estado de todos los consolidados de la OPE
                $estadoConsolidados = DB::table('consolidado_vidrios')
                    ->where('id_orden_produccion', $consolidado->id_orden_produccion)
                    ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                    ->pluck('estado');

                if ($estadoConsolidados->isNotEmpty()) {
                    $estadoConsolidados = $estadoConsolidados->map(fn($estado) => (int) $estado);
                    $nuevoEstado = $estadoConsolidados->every(fn($estado) => $estado == 2) ? 2 : 1;

                    DB::table('ordenes_produccion_radicados')
                        ->where('id', $consolidado->id_orden_produccion)
                        ->update(['estado_vidrio' => $nuevoEstado]);

                    // Buscar si ya existe la orden en el array
                    $yaExiste = false;
                    foreach ($ordenesModificadas as &$orden) {
                        if ($orden['id_orden'] == $consolidado->id_orden_produccion) {
                            $orden['estado_vidrio'] = $nuevoEstado; // actualizar si ya existe
                            $yaExiste = true;
                            break;
                        }
                    }
                    if (!$yaExiste) {
                        $ordenesModificadas[] = [
                            'id_orden' => $consolidado->id_orden_produccion,
                            'estado_vidrio' => $nuevoEstado,
                        ];
                    }
                }

                // Verificar y actualizar estado del control_vidrio
                $ordenesProduccion = DB::table('ordenes_produccion_radicados as opr')
                    ->where('opr.id_radicado', $consolidado->id_radicado)
                    ->whereNotNull('opr.orden_produccion')
                    ->where('opr.actividad', '!=', 0)
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('consolidado_vidrios as cv')
                            ->where('cv.tipo_orden', 1) // Asegurarse de que sea tipo 1
                            ->whereColumn('cv.id_orden_produccion', 'opr.id');
                    })
                    ->pluck('opr.estado_vidrio');

                if ($ordenesProduccion->isNotEmpty()) {
                    $estadoControlVidrio = $ordenesProduccion->every(fn($estado) => $estado == 2) ? 3 : 2;
                    DB::table('control_vidrio')
                        ->where('id_radicado', $consolidado->id_radicado)
                        ->update(['estado' => $estadoControlVidrio]);
                } else {
                    // Si no hay registros activos, se considera que todos están anulados → estado 3
                    DB::table('control_vidrio')
                        ->where('id_radicado', $consolidado->id_radicado)
                        ->update(['estado' => 3]);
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
                $ordenProduccion = DB::table('ordenes_produccion_radicados')
                    ->select('id_radicado')
                    ->where('id', $consolidado->id_orden_produccion)
                    ->first();

                if ($ordenProduccion && $ordenProduccion->id_radicado) {
                    // Actualizar el estado en control_vidrio a 2
                    DB::table('control_vidrio')
                        ->where('id_radicado', $ordenProduccion->id_radicado)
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

                    if ($ordenProduccion && $ordenProduccion->id_radicado) {
                        // Actualizar el estado en control_vidrio a 2
                        DB::table('control_vidrio')
                            ->where('id_radicado', $ordenProduccion->id_radicado)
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

            $control_vidrio = DB::table('control_vidrio')
                ->join('radicaciones', 'control_vidrio.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->select(
                    DB::raw('MIN(control_vidrio.id) as id'),
                    'control_vidrio.id_radicado',
                    'control_vidrio.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_vidrio.fecha',
                    'control_vidrio.consecutivo'
                )
                ->where('control_vidrio.id', $id)
                ->get();

            $id_radicado = DB::table('control_vidrio')
                ->where('id', $id)
                ->value('id_radicado');

            $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                ->select('id', 'numero_estructura', 'orden_produccion', 'estado_vidrio')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->get();

            $consolidados = DB::table('consolidado_vidrios')
                ->select('consolidado_vidrios.*', 'ordenes_produccion_radicados.numero_estructura', 'ordenes_produccion_radicados.orden_produccion as cod_orden')
                ->join('ordenes_produccion_radicados', 'consolidado_vidrios.id_orden_produccion', '=', 'ordenes_produccion_radicados.id')
                ->whereIn('consolidado_vidrios.id_orden_produccion', $ordenes_produccion_radicados->pluck('id'))
                ->orderBy('consolidado_vidrios.id_orden_produccion') // Ordena por el campo deseado
                ->get();

            // dd($control_vidrio, $ordenes_produccion_radicados, $consolidados);

            if ($consolidados->isEmpty()) {
                continue; 
            }



            $consecutivo = $control_vidrio[0]->consecutivo;
            $nombre_obra = $control_vidrio[0]->nombre_obra;
            $fecha = $control_vidrio[0]->fecha;
            $consecutivo_radicado = $control_vidrio[0]->consecutivo_radicado;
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
            // Obtener todos los id_radicado correspondientes a los IDs recibidos
            $id_radicados = DB::table('control_vidrio')
                ->whereIn('id', $datos)
                ->pluck('id_radicado');

            // Obtener las órdenes de producción relacionadas a esos id_radicado
            $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                ->select('id', 'numero_estructura', 'orden_produccion', 'estado_vidrio', 'id_radicado')
                ->whereIn('id_radicado', $id_radicados)
                ->whereNotNull('orden_produccion')
                ->get()
                ->map(function ($item) {
                    $item->todos_seleccionados = false;
                    $item->consolidado_vidrios = [];
                    return $item;
                });

            // Obtener los consolidados relacionados con las órdenes
            $consolidados = DB::table('consolidado_vidrios')
                ->whereIn('id_orden_produccion', $ordenes_produccion_radicados->pluck('id'))
                ->where('tipo_orden', 1)
                ->get()
                ->map(function ($consolidado) {
                    // Sumar cantidad total de vidrio
                    $cantidad_total = DB::table('ordenes_produccion_vidrio')
                        ->where('id_consolidado_vidrio', $consolidado->id)
                        ->sum(DB::raw('IFNULL(cantidad, 0)'));

                    $consolidado->seleccionado = false;
                    $consolidado->total_vidrio = (int) $cantidad_total;

                    // Convertir ids_responsables a array numérico
                    $ids_responsables = [];
                    if (!empty($consolidado->ids_responsables)) {
                        $ids_responsables = array_filter(
                            array_map('trim', explode(',', $consolidado->ids_responsables)),
                            fn($id) => is_numeric($id)
                        );
                    }
                    $consolidado->ids_responsables = $ids_responsables;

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
                })
                ->groupBy('id_orden_produccion');

            // Asignar consolidados a cada orden
            $ordenes_con_consolidados = $ordenes_produccion_radicados->filter(function ($item) use ($consolidados) {
                return isset($consolidados[$item->id]) && $consolidados[$item->id]->count() > 0;
            })->map(function ($item) use ($consolidados) {
                $item->consolidado_vidrios = $consolidados[$item->id];
                return $item;
            });

            // Agrupar por id_radicado
            $ordenes_grouped_by_radicado = $ordenes_con_consolidados->groupBy('id_radicado');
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
