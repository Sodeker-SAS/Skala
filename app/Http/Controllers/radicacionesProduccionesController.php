<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\contratos;
use App\Models\radicaciones;
use App\Models\fabricacionRadicaciones;
use App\Models\radicaciones_adjuntos;
use App\Models\radicaciones_items;
use App\Models\radicaciones_items_detalles;
use App\Models\accesorios_radicaciones;
use App\Models\perfiles_radicaciones;
use App\Models\vidrios_paneles_radicaciones;
use App\Models\seguimientos_radicados;
use App\Models\respuestas_seguimientos_radicados; 
use App\Models\vidrios_radicados;
use App\Models\respuestas_radicados_adjuntos;
use App\Models\seguimientos_radicados_adjuntos;
use App\Models\terceros;
use App\Models\contratos_lines;
use App\Models\obras;
use App\Models\accesorios;
use App\Models\perfiles;
use App\Models\contratos_totales;
use App\Models\ingenierias_responsables;
use App\Models\cristales;
use App\Exports\AccesoriosRadicadosExport;
use App\Exports\VidriosRadicadosExport;
use App\Exports\PerfilesRadicadosExport;
use App\Exports\radicacionesOpsExport; 
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Session;
use stdClass;
use Illuminate\Support\Collection;
// use Illuminate\Http\Response;
use Illuminate\Support\Facades\Response; 
date_default_timezone_set('America/Bogota');
class radicacionesProduccionesController extends Controller
{
    public function index() {
        return view('radicaciones_producciones.index');
    }
    public function mapah() {
        return view('pruebah.index'); 
    }
    public function guardarIdsParaExportarOps( Request $request)  {
        $datos = json_decode($_POST['data']);
        try {
            // Session::put(, 'idsRadicaciones');
            $request->session()->put('idsRadicaciones',$datos->ids);
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador","Tipo"=>"error"     
            ];
        }
        return json_encode($mensaje);
    }
    public function radicacionesOpsExport(Request $request  )
    {
        if ($request->session()->has('idsRadicaciones')) {
            $ids = $request->session()->get('idsRadicaciones');
            $ids=json_decode($ids);
            // dd($ids);
            $registrosops=DB::table('radicaciones_items_detalles')   
                        ->selectRaw('radicaciones.consecutivo,radicaciones_items_detalles.orden_produccion,radicaciones.fecha_ok_ingenieria,obras.nombre as nombreObra,municipios.municipio,contratos_lines.campo4 as serie')    
                        ->leftJoin('radicaciones_items', 'radicaciones_items.id', '=', 'radicaciones_items_detalles.idItemRadicacion')
                        ->leftJoin('radicaciones', 'radicaciones.id', '=', 'radicaciones_items.idRadicacion')
                        ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
                        ->leftJoin('contratos_lines', 'contratos_lines.id', '=', 'radicaciones_items.idItemContrato')                
                        ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                        ->leftjoin('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
                        ->leftjoin('departamentos', 'departamentos.id_departamento', '=', 'municipios.departamento_id')
                        ->where('radicaciones.idCliente','<>',null)
                        ->where('radicaciones.idCliente','<>',241)
                        ->whereIn('radicaciones.id',$ids)
                        ->groupBy('radicaciones_items_detalles.id')
                        ->get()->toArray();
                        $registrosopsnuevos=[];
            $contadorU=0;
            $longitudRegistros = count($registrosops);
            foreach ($registrosops as $key ) {
                // dd($key);
                if ($key->orden_produccion!="" && $key->orden_produccion!=null ) {
                    $orden=trim($key->orden_produccion);
                    $arrayOrden=explode(',',$orden);
                    $tamano=count($arrayOrden);
                    if ($tamano> 1) {
                        for ($i=0; $i < $tamano ; $i++) { 
                            // $key->orden_produccion=$arrayOrden[$i];
                            $objeto = new stdClass();
                            $objeto->consecutivo = $key->consecutivo;
                            $objeto->orden_produccion = $arrayOrden[$i];
                            $objeto->fecha_ok_ingenieria = $key->fecha_ok_ingenieria;
                            $objeto->nombreObra = $key->nombreObra;
                            $objeto->municipio = $key->municipio;
                            $objeto->serie = $key->serie;
                            array_push($registrosopsnuevos,$objeto);
                        }
                        array_splice($registrosops, $contadorU, 1);
                        $contadorU--;
                        $longitudRegistros--; 
                    }
                }
                $contadorU++;
            }
            // Convertir a colecciones
            $registrosops = Collection::make($registrosops);
            $registrosopsnuevos = Collection::make($registrosopsnuevos);
            // Unir las colecciones
            $registrosops = $registrosops->merge($registrosopsnuevos);
            // Ordenar las colecciones combinadas por el consecutivo en orden ascendente
            $registrosops = $registrosops->sortBy('consecutivo');
            $request->session()->forget('idsRadicaciones');
            $export = new radicacionesOpsExport($registrosops);
            // Invoca el método buildSpreadsheet para obtener la hoja de cálculo
            $spreadsheet = $export->buildSpreadsheet();
            // Descargar la hoja de cálculo en formato XLSX
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
             // Descargar la hoja de cálculo en formato XLSX
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            return response()->stream(
                function () use ($writer) {
                    $writer->save('php://output');
                },
                200,
                [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'Content-Disposition' => 'attachment; filename=Reporte_.xlsx',
                ]
            );
        }else{
            return 'fallo';
        }
    }
    public function obtenerRegistrosPorModuloFiltro() {
        $datos = json_decode($_POST['data']);
        $radicaciones=[];
        $sumaMetros=0;
        $sumaArea=0;
        $contadorRegistros=0;
        try {
            $Tipouser = Auth::user()->roles->first()->name;
            $idUsuario= Auth::user()->id;
            $consultaDinamica = DB::table('radicaciones')
                ->selectRaw('radicaciones.fechaCrea,radicaciones.id, contratos.radicado,
                            terceros.nombreCompletoBusqueda,obras.nombre as obra, asesor.name as nombreAsesor,
                            medido.name as nombreMedido, radicaciones.estado, radicaciones.consecutivo, radicaciones.idTipo,
                            contratos.idLinea, radicaciones.valor_radicado_total as valorRadicadox,
                            (SELECT GROUP_CONCAT(contratos_lines.campo4 SEPARATOR \',\')
                                FROM radicaciones_items
                                LEFT JOIN contratos_lines ON contratos_lines.id = radicaciones_items.idItemContrato
                                WHERE radicaciones_items.idRadicacion = radicaciones.id
                            ) as campo4_concatenado,
                            (SELECT SUM(radicaciones_items_detalles.area) from radicaciones_items_detalles
                                left JOIN radicaciones_items on radicaciones_items.id=radicaciones_items_detalles.idItemRadicacion
                                left JOIN radicaciones as r1 on r1.id=radicaciones_items.idRadicacion
                                WHERE r1.id = radicaciones.id
                                  AND radicaciones_items.estadoItem = 1
                                  AND radicaciones_items_detalles.estado = 1
                            ) as sum_of_area,tipos_radicados.descripcion as tiporadicado')
                ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
                ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
                ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
                ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
                ->leftJoin('tipos_radicados', 'tipos_radicados.id', '=', 'radicaciones.idTipo');
            // <option value="0">Pendiente radicación</option>
            // <option value="1">Ok técnico</option>
            // <option value="2">Programados</option>
            // <option value="4">Aprobado</option>
            // <option value="5">Ok comercial</option>
            // <option value="7">En proceso</option>
            // <option value="8">Finalizado</option>
            // <option value="6">No Aprobado</option>
            // <option value="9">En planta</option>
            switch ($datos->modulo) {
                case 'contratacion':
                    $consultaDinamica->whereIn('radicaciones.estado',[0,1,2]);
                    break;
                case 'radicacion':
                    $consultaDinamica->whereIn('radicaciones.estado',[0,1,2]);
                break;
                case 'ingenieria':
                    $consultaDinamica->whereIn('radicaciones.estado',[3,4,5,7,8]);
                break;
                case 'enplanta':
                    $consultaDinamica->whereIn('radicaciones.estado',[9]);
                break;
                case 'noaprobado':
                    $consultaDinamica->whereIn('radicaciones.estado',[6]);
                break;
                case 'todos':
                    $consultaDinamica->orderBy('radicaciones.id', 'desc')->limit(1000);
                break;
                default:
                    # code...
                break;
            }
            $consultaDinamica->where('radicaciones.idCliente','<>',null);
            $consultaDinamica->where('radicaciones.idCliente','<>',241);
            if ($Tipouser == 'asistenteproduccion' || $Tipouser == 'supervisor_ensamble') {
                $consultaDinamica->where('radicaciones.estado', '=', '9');
            }
            $radicaciones=$consultaDinamica->get(); 
            // $sumaMetros=$radicaciones->sum('valorRadicadox');
            // $sumaArea=$radicaciones->sum('sum_of_area');
            $sumaMetros = $radicaciones->sum(fn($item) => (float) $item->valorRadicadox);
            $sumaArea = $radicaciones->sum(fn($item) => (float) $item->sum_of_area);

            $contadorRegistros=$radicaciones->count('id');
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success",
                "radicaciones" => $radicaciones, "idUsuario" => $idUsuario, "TipoUser" => $Tipouser,
                "sumaMetros"=>$sumaMetros,
                "sumaArea"=>$sumaArea,
                "contadorRegistros"=>$contadorRegistros
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador","Tipo"=>"error",
                "radicaciones" => $radicaciones, "idUsuario" => $idUsuario,
                "sumaMetros"=>$sumaMetros,
                "sumaArea"=>$sumaArea,
                "contadorRegistros"=>$contadorRegistros
            ];
        }
        return json_encode($mensaje);
    }
    // public function obtenerFiltrosMultiples_produccion() {
    //     // dd('obtenerFiltrosMultiples_produccion');
    //     $datos = json_decode($_POST['data']);
    //     $radicaciones="";
    //     $sumaMetros=0;
    //     $sumaArea=0;
    //     $contadorRegistros=0;
    //     try {
    //         $Tipouser = Auth::user()->roles->first()->name;
    //         $idUsuario= Auth::user()->id;
    //         if ($datos->estado==null || $datos->estado=='100') {
    //         $datos->estado="";
    //         }
    //         if ($datos->tipo==null || $datos->tipo=='100' ) {
    //         $datos->tipo="";
    //         }
    //         if ($datos->fechaInicio=="" || $datos->fechaInicio==null ) {
    //             $datos->fechaInicio="";
    //             $datos->fechaFin="";
    //         }
    //         $ruta="";
    //         if ($Tipouser=='admin' || $Tipouser == 'liderproduccion') {
    //             $consultaDinamica = DB::table('radicaciones')
    //                 ->selectRaw('radicaciones.fechaCrea,radicaciones.id, contratos.radicado,
    //                             terceros.nombreCompletoBusqueda,obras.nombre as obra, asesor.name as nombreAsesor,
    //                             medido.name as nombreMedido, radicaciones.estado, radicaciones.consecutivo, radicaciones.idTipo,
    //                             contratos.idLinea, radicaciones.valor_radicado_total as valorRadicadox,(SELECT GROUP_CONCAT(contratos_lines.campo4 SEPARATOR \',\')
    //                             FROM radicaciones_items
    //                             LEFT JOIN contratos_lines ON contratos_lines.id = radicaciones_items.idItemContrato
    //                             WHERE radicaciones_items.idRadicacion = radicaciones.id) as campo4_concatenado,
    //                             (SELECT SUM(radicaciones_items_detalles.area) from radicaciones_items_detalles
    //                                 left JOIN radicaciones_items on radicaciones_items.id=radicaciones_items_detalles.idItemRadicacion
    //                                 left JOIN radicaciones as r1 on r1.id=radicaciones_items.idRadicacion
    //                                 WHERE r1.id = radicaciones.id
    //                             ) as sum_of_area,tipos_radicados.descripcion as tiporadicado')
    //                 ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
    //                 ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
    //                 ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
    //                 ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
    //                 ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
    //                 ->leftJoin('tipos_radicados', 'tipos_radicados.id', '=', 'radicaciones.idTipo');   
    //         if ($datos->estado!="" && $datos->tipo !="" &&  $datos->fechaInicio !="" && $datos->fechaFin !="" ) {
    //             $ruta=1;
    //             if ($datos->estado=='todos' && $datos->tipo=='todos' ) {
    //                     $consultaDinamica->whereDate('radicaciones.fechaCrea', '>=', $datos->fechaInicio);
    //                     $consultaDinamica->whereDate('radicaciones.fechaCrea', '<=', $datos->fechaFin);
    //             }else if ($datos->estado=='todos' && $datos->tipo!='todos' ) {
    //                     $consultaDinamica->where('radicaciones.idTipo','=',$datos->tipo);
    //                     $consultaDinamica->whereDate('radicaciones.fechaCrea', '>=', $datos->fechaInicio);
    //                     $consultaDinamica->whereDate('radicaciones.fechaCrea', '<=', $datos->fechaFin);
    //             }else if ($datos->estado!='todos' && $datos->tipo=='todos' ) {
    //                     $consultaDinamica->where('radicaciones.estado','=',$datos->estado);
    //                     $consultaDinamica->whereDate('radicaciones.fechaCrea', '>=', $datos->fechaInicio);
    //                     $consultaDinamica->whereDate('radicaciones.fechaCrea', '<=', $datos->fechaFin);
    //             }else{
    //                     $consultaDinamica->where('radicaciones.estado','=',$datos->estado);
    //                     $consultaDinamica->where('radicaciones.idTipo','=',$datos->tipo);
    //                     $consultaDinamica->whereDate('radicaciones.fechaCrea', '>=', $datos->fechaInicio);
    //                     $consultaDinamica->whereDate('radicaciones.fechaCrea', '<=', $datos->fechaFin);
    //             }                   
    //         }elseif ($datos->estado!="" && $datos->tipo =="" &&  $datos->fechaInicio !="" && $datos->fechaFin !="") {
    //             $ruta=2;
    //             if ($datos->estado=='todos') {
    //                 $consultaDinamica->whereDate('radicaciones.fechaCrea', '>=', $datos->fechaInicio);
    //                 $consultaDinamica->whereDate('radicaciones.fechaCrea', '<=', $datos->fechaFin);
    //             }else{
    //                 $consultaDinamica->where('radicaciones.estado','=',$datos->estado);
    //                 $consultaDinamica->whereDate('radicaciones.fechaCrea', '>=', $datos->fechaInicio);
    //                 $consultaDinamica->whereDate('radicaciones.fechaCrea', '<=', $datos->fechaFin);
    //             }
    //         }elseif ($datos->estado=="" && $datos->tipo !="" &&  $datos->fechaInicio !="" && $datos->fechaFin !="") {
    //             $ruta=3;
    //             if ($datos->tipo=='todos') {
    //                 $consultaDinamica->whereDate('radicaciones.fechaCrea', '>=', $datos->fechaInicio);
    //                 $consultaDinamica->whereDate('radicaciones.fechaCrea', '<=', $datos->fechaFin);
    //             }else{
    //                 $consultaDinamica->where('radicaciones.idTipo','=',$datos->tipo);
    //                 $consultaDinamica->whereDate('radicaciones.fechaCrea', '>=', $datos->fechaInicio);
    //                 $consultaDinamica->whereDate('radicaciones.fechaCrea', '<=', $datos->fechaFin);
    //             }                  
    //         }elseif ($datos->estado=="" && $datos->tipo =="" &&  $datos->fechaInicio !="" && $datos->fechaFin !="") {
    //             $ruta=4;
    //             $consultaDinamica->whereDate('radicaciones.fechaCrea', '>=', $datos->fechaInicio);
    //             $consultaDinamica->whereDate('radicaciones.fechaCrea', '<=', $datos->fechaFin);
    //         }else if ($datos->estado!="" && $datos->tipo !="" &&  $datos->fechaInicio =="" && $datos->fechaFin =="" ) {
    //             $ruta=6;
    //             if ($datos->estado=='todos' && $datos->tipo=='todos') {
    //             }elseif ($datos->estado!='todos' && $datos->tipo=='todos') {
    //                 $consultaDinamica->where('radicaciones.estado','=',$datos->estado);
    //             }elseif ($datos->estado=='todos' && $datos->tipo!='todos') {
    //                 $consultaDinamica->where('radicaciones.idTipo','=',$datos->tipo);
    //             }
    //             else{
    //                 $consultaDinamica->where('radicaciones.estado','=',$datos->estado);
    //                 $consultaDinamica->where('radicaciones.idTipo','=',$datos->tipo);
    //             }
    //         }else if ($datos->estado=="" && $datos->tipo !="" &&  $datos->fechaInicio =="" && $datos->fechaFin =="" ) {
    //                         $ruta=7;
    //                         if ($datos->tipo=='todos') {
    //                         }else{
    //                             $consultaDinamica->where('radicaciones.idTipo','=',$datos->tipo);
    //                         }
    //         }  else if ($datos->estado!="" && $datos->tipo =="" &&  $datos->fechaInicio =="" && $datos->fechaFin =="" ) {
    //                         $ruta=8;
    //                         if ($datos->estado=='todos') {
    //                         }else{
    //                             $consultaDinamica->where('radicaciones.estado','=',$datos->estado);
    //                         }
    //         } else {
    //                 $ruta=5;
    //         }
    //         $consultaDinamica->where('radicaciones.idCliente','<>',null);
    //         $consultaDinamica->where('radicaciones.idCliente','<>',241);                                   
    //         $radicaciones=$consultaDinamica->get(); 
    //         $sumaMetros=$radicaciones->sum('valorRadicadox');
    //         $sumaArea=$radicaciones->sum('sum_of_area');
    //         $contadorRegistros=$radicaciones->count('id');            
    //         }
    //         // dd($ruta);
    //         $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success",
    //         "radicaciones" => $radicaciones, "idUsuario" => $idUsuario, "TipoUser" => $Tipouser,"ruta"=>$ruta,
    //         "sumaMetros"=>$sumaMetros,
    //         "sumaArea"=>$sumaArea,
    //         "contadorRegistros"=>$contadorRegistros
    //         ];
    //     } catch (\Throwable $th) {
    //         // dd($th);
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador","Tipo"=>"error",
    //         "radicaciones" => $radicaciones, "idUsuario" => $idUsuario,"ruta"=>$ruta,
    //         "sumaMetros"=>$sumaMetros,
    //         "sumaArea"=>$sumaArea,
    //         "contadorRegistros"=>$contadorRegistros];
    //     }
    //     return json_encode($mensaje);
    // }
    public function obtenerFiltrosMultiples_produccion() {
        // dd('obtenerFiltrosMultiples_produccion');
        $datos = json_decode($_POST['data']);
        $radicaciones = "";
        $sumaMetros = 0;
        $sumaArea = 0;
        $contadorRegistros = 0;
        try {
            $Tipouser = Auth::user()->roles->first()->name;
            $idUsuario = Auth::user()->id;
            $datos->estado = $datos->estado ?? '';
            $datos->tipo = $datos->tipo ?? '';
            $datos->consecutivo = $datos->consecutivo ?? '';
            $inicioMes = date('Y-m-01');
            $finMes = date('Y-m-t');
            if ($datos->fechaInicio=='') {
                $datos->fechaInicio=$inicioMes;
            }
            if ($datos->fechaFin =='') {
                $datos->fechaFin=$finMes;
            }
            $datos->fechaInicio = $datos->fechaInicio ?? $inicioMes;
            $datos->fechaFin = $datos->fechaFin ?? $finMes;
            if (empty($datos->estado) || $datos->estado == 'todos') {
                $datos->estado = '';
            }
            if (empty($datos->tipo) || $datos->tipo == 'todos') {
                $datos->tipo = '';
            }
            if (empty($datos->fechaInicio) || empty($datos->fechaFin)) {
                $datos->fechaInicio = '';
                $datos->fechaFin = '';
            }
            if (empty($datos->consecutivo)) {
                $datos->consecutivo = '';
            }
            $ruta = '';
            if ($Tipouser == 'admin' || $Tipouser == 'liderproduccion' || $Tipouser == 'asistenteproduccion' || $Tipouser == 'supervisor_ensamble' || $Tipouser == 'auxiliarlogistico' || $Tipouser == 'direccionCalidad' || $Tipouser == 'supervisor_metalmecanica') {
                $consultaDinamica = DB::table('radicaciones')
                    ->selectRaw('
                        radicaciones.fechaCrea,
                        radicaciones.id,
                        contratos.radicado,
                        terceros.nombreCompletoBusqueda,
                        obras.nombre as obra,
                        asesor.name as nombreAsesor,
                        medido.name as nombreMedido,
                        radicaciones.estado,
                        radicaciones.consecutivo,
                        radicaciones.idTipo,
                        contratos.idLinea,
                        radicaciones.valor_radicado_total as valorRadicadox,
                        (SELECT GROUP_CONCAT(contratos_lines.campo4 SEPARATOR \',\')
                         FROM radicaciones_items
                         LEFT JOIN contratos_lines ON contratos_lines.id = radicaciones_items.idItemContrato
                         WHERE radicaciones_items.idRadicacion = radicaciones.id) as campo4_concatenado,
                        (SELECT SUM(radicaciones_items_detalles.area) 
                         FROM radicaciones_items_detalles
                         LEFT JOIN radicaciones_items ON radicaciones_items.id = radicaciones_items_detalles.idItemRadicacion
                         LEFT JOIN radicaciones as r1 ON r1.id = radicaciones_items.idRadicacion
                         WHERE r1.id = radicaciones.id
                           AND radicaciones_items.estadoItem = 1
                           AND radicaciones_items_detalles.estado = 1) as sum_of_area,
                        tipos_radicados.descripcion as tiporadicado')
                    ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
                    ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                    ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
                    ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
                    ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
                    ->leftJoin('tipos_radicados', 'tipos_radicados.id', '=', 'radicaciones.idTipo');
                     // Si consecutivo viene lleno, SOLO filtra por consecutivo
                if (!empty($datos->consecutivo)) {
                    $consultaDinamica->where('radicaciones.consecutivo', 'like', '%' . $datos->consecutivo . '%');
                } else {
                    switch (true) {
                        case ($datos->estado && $datos->tipo && $datos->fechaInicio && $datos->fechaFin):
                            $ruta = 1;
                            if ($datos->estado == 'todos' && $datos->tipo == 'todos') {
                                $consultaDinamica->whereBetween('radicaciones.fechaCrea', [$datos->fechaInicio, $datos->fechaFin]);
                            } elseif ($datos->estado == 'todos') {
                                $consultaDinamica->where('radicaciones.idTipo', '=', $datos->tipo)
                                    ->whereBetween('radicaciones.fechaCrea', [$datos->fechaInicio, $datos->fechaFin]);
                            } elseif ($datos->tipo == 'todos') {
                                $consultaDinamica->where('radicaciones.estado', '=', $datos->estado)
                                    ->whereBetween('radicaciones.fechaCrea', [$datos->fechaInicio, $datos->fechaFin]);
                            } else {
                                $consultaDinamica->where('radicaciones.estado', '=', $datos->estado)
                                    ->where('radicaciones.idTipo', '=', $datos->tipo)
                                    ->whereBetween('radicaciones.fechaCrea', [$datos->fechaInicio, $datos->fechaFin]);
                            }
                            break;
                        case ($datos->estado && !$datos->tipo && $datos->fechaInicio && $datos->fechaFin):
                            $ruta = 2;
                            if ($datos->estado == 'todos') {
                                $consultaDinamica->whereBetween('radicaciones.fechaCrea', [$datos->fechaInicio, $datos->fechaFin]);
                            } else {
                                $consultaDinamica->where('radicaciones.estado', '=', $datos->estado)
                                    ->whereBetween('radicaciones.fechaCrea', [$datos->fechaInicio, $datos->fechaFin]);
                            }
                            break;
                        case (!$datos->estado && $datos->tipo && $datos->fechaInicio && $datos->fechaFin):
                            $ruta = 3;
                            if ($datos->tipo == 'todos') {
                                $consultaDinamica->whereBetween('radicaciones.fechaCrea', [$datos->fechaInicio, $datos->fechaFin]);
                            } else {
                                $consultaDinamica->where('radicaciones.idTipo', '=', $datos->tipo)
                                    ->whereBetween('radicaciones.fechaCrea', [$datos->fechaInicio, $datos->fechaFin]);
                            }
                            break;
                        case (!$datos->estado && !$datos->tipo && $datos->fechaInicio && $datos->fechaFin):
                            $ruta = 4;
                            $consultaDinamica->whereBetween('radicaciones.fechaCrea', [$datos->fechaInicio, $datos->fechaFin]);
                            break;
                        case ($datos->estado && $datos->tipo && !$datos->fechaInicio && !$datos->fechaFin):
                            $ruta = 6;
                            if ($datos->estado == 'todos' && $datos->tipo == 'todos') {
                                // No conditions needed
                            } elseif ($datos->estado != 'todos' && $datos->tipo == 'todos') {
                                $consultaDinamica->where('radicaciones.estado', '=', $datos->estado);
                            } elseif ($datos->estado == 'todos' && $datos->tipo != 'todos') {
                                $consultaDinamica->where('radicaciones.idTipo', '=', $datos->tipo);
                            } else {
                                $consultaDinamica->where('radicaciones.estado', '=', $datos->estado)
                                    ->where('radicaciones.idTipo', '=', $datos->tipo);
                            }
                            break;
                        case (!$datos->estado && $datos->tipo && !$datos->fechaInicio && !$datos->fechaFin):
                            $ruta = 7;
                            if ($datos->tipo != 'todos') {
                                $consultaDinamica->where('radicaciones.idTipo', '=', $datos->tipo);
                            }
                            break;
                        case ($datos->estado && !$datos->tipo && !$datos->fechaInicio && !$datos->fechaFin):
                            $ruta = 8;
                            if ($datos->estado != 'todos') {
                                $consultaDinamica->where('radicaciones.estado', '=', $datos->estado);
                            }
                            break;
                        default:
                            $ruta = 5;
                            break;
                    }
                }
                $consultaDinamica->whereNotNull('radicaciones.idCliente')
                    ->where('radicaciones.idCliente', '<>', 241);
                $radicaciones = $consultaDinamica->get();
                // $sumaMetros = $radicaciones->sum('valorRadicadox');
                // $sumaArea = $radicaciones->sum('sum_of_area');
                 // Convert values to float to avoid type errors
                    $sumaMetros = $radicaciones->sum(function($item) {
                        return (float) $item->valorRadicadox;
                    });
                    $sumaArea = $radicaciones->sum(function($item) {
                        return (float) $item->sum_of_area;
                    });
                $contadorRegistros = $radicaciones->count('id');
            }
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se realizó la consulta de manera correcta",
                "Tipo" => "success",
                "radicaciones" => $radicaciones,
                "idUsuario" => $idUsuario,
                "TipoUser" => $Tipouser,
                "ruta" => $ruta,
                "sumaMetros" => $sumaMetros,
                "sumaArea" => $sumaArea,
                "contadorRegistros" => $contadorRegistros
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador",
                "Tipo" => "error",
                "radicaciones" => $radicaciones,
                "idUsuario" => $idUsuario,
                "ruta" => $ruta,
                "sumaMetros" => $sumaMetros,
                "sumaArea" => $sumaArea,
                "contadorRegistros" => $contadorRegistros
            ];
        }
        return json_encode($mensaje);
    }
    public function Listar() {
        $datos = json_decode($_POST['data']);
        $radicaciones=[];
        $sumaMetros=0;
        $sumaArea=0;
        $contadorRegistros=0;
        try {
            $Tipouser = Auth::user()->roles->first()->name;
            // dd($Tipouser);
            $idUsuario= Auth::user()->id;
            if ($Tipouser == 'admin' || $Tipouser == 'liderproduccion' || $Tipouser == 'asistenteproduccion' || $Tipouser == 'supervisor_ensamble' || $Tipouser == 'auxiliarlogistico' || $Tipouser == 'direccionCalidad' || $Tipouser == 'supervisor_metalmecanica') {
                $query = DB::table('radicaciones')
                            ->selectRaw('
                                radicaciones.fechaCrea,
                                radicaciones.id,
                                contratos.radicado,
                                terceros.nombreCompletoBusqueda,
                                obras.nombre as obra,
                                asesor.name as nombreAsesor,
                                medido.name as nombreMedido,
                                radicaciones.estado,
                                radicaciones.consecutivo,
                                radicaciones.idTipo,
                                contratos.idLinea,
                                radicaciones.valor_radicado_total as valorRadicadox,
                                (SELECT GROUP_CONCAT(contratos_lines.campo4 SEPARATOR \',\')
                                    FROM radicaciones_items
                                    LEFT JOIN contratos_lines ON contratos_lines.id = radicaciones_items.idItemContrato
                                    WHERE radicaciones_items.idRadicacion = radicaciones.id
                                ) as campo4_concatenado,
                                (SELECT SUM(radicaciones_items_detalles.area) from radicaciones_items_detalles
                                    LEFT JOIN radicaciones_items on radicaciones_items.id=radicaciones_items_detalles.idItemRadicacion
                                    LEFT JOIN radicaciones as r1 on r1.id=radicaciones_items.idRadicacion
                                    WHERE r1.id = radicaciones.id
                                      AND radicaciones_items.estadoItem = 1
                                      AND radicaciones_items_detalles.estado = 1
                                ) as sum_of_area,tipos_radicados.descripcion as tiporadicado'
                            )
                            ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
                            ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                            ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
                            ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
                            ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
                            ->leftJoin('tipos_radicados', 'tipos_radicados.id', '=', 'radicaciones.idTipo')
                            ->where('radicaciones.idCliente', '<>', null)
                            ->where('radicaciones.idCliente','<>',241);
                if ($Tipouser == 'asistenteproduccion' || $Tipouser == 'supervisor_ensamble' || $Tipouser == 'auxiliarlogistico' || $Tipouser == 'direccionCalidad') {
                    $query->where('radicaciones.estado', '=', '9');
                }
                if ($datos->idTipo != null) {
                    $query->where('radicaciones.idTipo','=',$datos->idTipo);
                }
                //traer los ultimos 500 registros
                $query->orderBy('radicaciones.id', 'desc')->limit(1000);
                $radicaciones = $query->get();
                // $sumaMetros=$radicaciones->sum('valorRadicadox');
                // $sumaArea=$radicaciones->sum('sum_of_area');
                // $sumaMetros = 0;
                // $sumaArea = 0;
                 // Convert values to float to avoid type errors
                $sumaMetros = $radicaciones->sum(function($item) {
                    return (float) $item->valorRadicadox;
                });
                $sumaArea = $radicaciones->sum(function($item) {
                    return (float) $item->sum_of_area;
                });
                $contadorRegistros=$radicaciones->count('id');
            }
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success",
                "radicaciones" => $radicaciones, "idUsuario" => $idUsuario,
                "TipoUser" => $Tipouser,
                "sumaMetros"=>$sumaMetros,
                "sumaArea"=>$sumaArea,
                "contadorRegistros"=>$contadorRegistros
            ];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador","Tipo"=>"error",
                "radicaciones" => $radicaciones, "idUsuario" => $idUsuario,
                "sumaMetros"=>$sumaMetros,
                "sumaArea"=>$sumaArea,
                "contadorRegistros"=>$contadorRegistros
            ];
            // dd($e);
        }
        return json_encode($mensaje);
    }
    function obtenerDatosInicialesRadicado() {
        $radicaciones="";
        $lineas="";
        $usuarios="";
        $asesores="";
        $contratos="";
        $clientes="";
        try {
            // $radicaciones = contratos::whereNotNull('radicado')->get();
            $lineas=  DB::table('lineas')->get();
            $usuarios=DB::table('users')
                    ->select('id','name')
                    ->get();
            $asesores=DB::table('users')
                    ->selectRaw('users.id, users.name')
                    ->leftJoin('role_user', 'role_user.user_id', '=', 'users.id')
                    ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
                    ->whereRaw('roles.id = 3')
                    ->get();
            $contratos=DB::table('contratos')
                        ->selectRaw('contratos.id,contratos.radicado')
                        ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                        ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                        ->whereRaw('contratos.estado ="RADICADO" ')
                        ->get();
            $clientes=DB::table('terceros')
                        ->selectRaw('id,nombreCompletoBusqueda')
                        ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success",
                        "lineas" => $lineas,
                        "usuarios" => $usuarios,
                        "asesores" => $asesores,
                        "contratos" => $contratos,
                        "clientes" => $clientes
                        ]; 
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador","Tipo"=>"error", 
            "lineas" => $lineas,
            "usuarios" => $usuarios,
            "asesores" => $asesores,
            "contratos" => $contratos,
            "clientes" => $clientes]; 
        }
        return json_encode($mensaje);
    }
}
