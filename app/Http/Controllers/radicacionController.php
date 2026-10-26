<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\contratos;
use App\Models\radicaciones;
use App\Models\fabricacionRadicaciones;
use App\Models\radicaciones_adjuntos;
use App\Models\radicaciones_compras;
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
use App\Models\maestras_referencias_contratos_vidrios;
use App\Models\terceros;
use App\Models\contratos_lines;
use App\Models\obras;
use App\Models\accesorios;
use App\Models\perfiles;
use App\Models\contratos_totales;
use App\Models\ingenierias_responsables;
use App\Models\cristales;
use App\Models\accesorios_radicados_adjuntos;
use App\Models\perfiles_radicaciones_adjuntos;
use App\Models\vidrios_radicaciones_adjuntos;
use App\Models\paneles_radicaciones_adjuntos;
use App\Models\vidrios_cotizaciones_saps;
use App\Models\control_vidrio;
use App\Exports\AccesoriosRadicadosExport;
use App\Exports\VidriosRadicadosExport;
use App\Exports\PerfilesRadicadosExport;
use App\Exports\RadicadosExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\RadicacionComprasController;
use App\Http\Controllers\MaestrasReferenciasContratosVidriosController;
use Carbon\Carbon;
use App\Services\Radicaciones\AnulacionOrdenesProduccion;
date_default_timezone_set('America/Bogota');
class radicacionController extends Controller{
    public function index() {
        return view('radicacion.index');
    }
    public function obtenerIdCreacionRadicacion() {
        $timezone = 'America/Bogota';
        date_default_timezone_set($timezone);
        $nombreUsuario = Auth::user()->name;
        $IdUsuarioCrea = Auth::user()->id;
        $fecha = date("Y-m-d");
        $fechaTime = date("Y-m-d H:i:s");
        $idCreacion = "";
        try {
            //obtener id de creacion
            $tercero=radicaciones::create([ 
                'idUsuarioCrea'=>$IdUsuarioCrea,
                'fechaCrea'=>$fecha, 
                'created_at'=>$fechaTime
            ]);
            if ($tercero) {
                $idCreacion = $tercero->id;
            }
            // dd($idCreacion);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success","idCreacion"=> $idCreacion]; 
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function Crear() {
        $datos=json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $idContrato = $datos -> idContrato;
        $horaActual = date('H:i:s');
        $fecha = date('Y-m-d');
        $arrayCorreos="";
        $nombreTercero="";
        $nombreObra="";
        $IdUsuarioCrea = Auth::user()->id;
        if (isset($datos->tipo) && $datos->tipo == 'actualizar' && !$this->puedeEditarRadicado($datos->id)) {
            return json_encode(["Titulo"=>"Alerta","Respuesta"=>"No tiene permisos para editar este radicado.","Tipo"=>"warning"]);
        }
        try{
            $fechaCrea = date("Y-m-d");
            if ($datos -> tipo != 'actualizar') { 
                // Obtener el dato "consecutivo" del contrato correspondiente a $idContrato
                $consecutivo = DB::table('contratos')
                                ->where('id', $idContrato)
                                ->value('radicado');
                // Buscar todos los registros donde idContrato sea igual a 10
                $radicadosConsecutivos = radicaciones::where('idContrato', $idContrato)->get();
                if (count($radicadosConsecutivos) > 0) {
                    // Obtener el campo 'consecutivo' del último registro
                    $ultimoRegistro = $radicadosConsecutivos->last();
                    $consecutivoCompleto = $ultimoRegistro->consecutivo;
                    // Extraer los últimos 3 dígitos del consecutivo en una variable
                    $ultimosTresDigitos = substr($consecutivoCompleto, -3) + 1;
                    $formattedCont = sprintf("%03d", $ultimosTresDigitos);
                    $newConsecutivo = $consecutivo . $formattedCont;
                }else{
                    $consecutivo = DB::table('contratos')
                                ->where('id', $idContrato)
                                ->value('radicado');
                    $consecutivo_radicado_actual = DB::table('contratos')
                                ->where('id', $idContrato)
                                ->value('consecutivo_radicado_actual');
                    $ultimosTresDigitos = $consecutivo_radicado_actual + 1;
                    $formattedCont = sprintf("%03d", $ultimosTresDigitos);
                    $newConsecutivo = $consecutivo . $formattedCont;
                }
            }
            $valorRadicadoxM2 = radicaciones_items::where('idRadicacion', $datos -> id)->sum('valorxM2');
            $valorRadicadoxCantidad = radicaciones_items::where('idRadicacion', $datos -> id)->sum('valorxCantidad');
            $radicaciones  = radicaciones::find($datos -> id); 
            $radicaciones -> idCliente = $datos -> idCliente;
            $radicaciones -> idContrato = $datos -> idContrato;
            $radicaciones -> idAsesor = $datos -> idAsesor; 
            $radicaciones -> idMedido = $datos -> idMedido;
            $radicaciones -> idLinea = $datos -> idLinea;
            $radicaciones -> idTipo = $datos -> idTipo;
            $radicaciones -> idLineaIng = $datos -> idLineaIng;
            $radicaciones -> valorRadicado = $datos ->  valorRadicado;
            // if ($IdUsuarioCrea == 2) {
            //     dd($datos -> valorRadicadoTotal);
            // }
            $radicaciones -> valor_radicado_total = $datos -> valorRadicadoTotal;
            $radicaciones -> valorRadicadoxM2 = $valorRadicadoxM2;
            $radicaciones -> valorRadicadoxCantidad = $valorRadicadoxCantidad;
            $radicaciones -> totalPlanos = $datos -> totalPlanos;
            $radicaciones -> observaciones = $datos -> observaciones;
            if ($datos -> tipo != 'actualizar') { 
                $radicaciones -> consecutivo = $newConsecutivo;
                // Asignar estado al radicado si el ok comercial es automatico
                if ($datos -> okComercialAutomatico == false) {
                    $radicaciones -> estado = 0;
                    $radicaciones -> ok_comercial_automatico = 0;
                }else{
                    if ($datos -> idLinea == 2 || $datos -> idLinea == 6) {
                        $radicaciones -> estado = 5;
                    }else{
                        $radicaciones -> estado = 1;
                        $radicaciones -> fecha_ok_tecnico = $fecha;
                        $radicaciones -> horaOkTecnico = $horaActual;
                    }
                    $radicaciones -> fecha_ok_comercial = $fecha;
                    $radicaciones -> horaOkComercial = $horaActual;
                    $radicaciones -> enviado = 1;
                    $radicaciones->updated_at=$fechaTime;
                    $radicaciones -> ok_comercial_automatico = 1;
                }
                $radicaciones -> fechaCrea = $fechaCrea;
                $radicaciones -> horaCrea = $horaActual;
            }
            $itemsRadicado = radicaciones_items::where('idRadicacion', $datos -> id)->pluck('id')->toArray();
            radicaciones_items_detalles::whereIn('idItemRadicacion', $itemsRadicado)
                ->update(['radicado_finalizado' => 1]);
            $areaTotal = radicaciones_items_detalles::whereIn('idItemRadicacion', $itemsRadicado)->where('estado', 1)->sum('area');
            //Si el radicado es una reposicion
            if ($datos -> idTipo == 3) {
                $radicaciones -> radicado_material_reponer = $datos -> radicadoMaterial;
                $radicaciones -> orden_produccion = $datos -> op;
                $radicaciones -> pedido_vidrio = $datos -> pedidoVidrio;
                $radicaciones -> descripcion_ocurrido = $datos -> descripcionOcurrido;
                $radicaciones -> responsable = $datos -> responsable;
                $radicaciones -> cargo = $datos -> cargo;
                $radicaciones -> quien_reporta = $datos -> quienReporta;
            }
            $radicaciones -> area_radicado = $areaTotal;
            $radicaciones->updated_at=$fechaTime;
            $radicaciones -> estado_facturacion = $datos -> estadoFacturacion;
            $radicaciones -> id_usuario_modifica = $IdUsuarioCrea;
            $radicaciones -> save();
            // correo 
            $registroContrato=contratos::find($datos -> idContrato);
            $registroTercero=terceros::find($registroContrato -> idCliente);
            $registroObra=obras::find($registroContrato -> idObra);
            $nombreTercero=$registroTercero -> nombreCompletoBusqueda;
            $nombreObra=$registroObra -> nombre;
            $arrayCorreos = [];
            $correos=DB::table('users')
                    ->selectRaw('users.email')
                    ->join('role_user', 'role_user.user_id', '=', 'users.id')
                    ->join('roles', 'role_user.role_id', '=', 'roles.id')
                    ->where('roles.id','=',14)
                    ->get();
            $arrayCorreosVidriosPaneles = [];
            $correosComprasVidrioPaneles=DB::table('users')
                    ->selectRaw('users.email')
                    ->join('role_user', 'role_user.user_id', '=', 'users.id')
                    ->join('roles', 'role_user.role_id', '=', 'roles.id')
                    ->where('roles.id','=',30)
                    ->get();
            $arrayCorreosAccesoriosPerfiles = [];
            $correosComprasAccesoriosPerfiles=DB::table('users')
                    ->selectRaw('users.email')
                    ->join('role_user', 'role_user.user_id', '=', 'users.id')
                    ->join('roles', 'role_user.role_id', '=', 'roles.id')
                    ->where('roles.id','=',31)
                    ->get();
            if (count($correos) > 0) {
                for ($i=0; $i < count($correos) ; $i++) { 
                    array_push($arrayCorreos, $correos[$i]->email);
                }
            }
            if (count($correosComprasVidrioPaneles) > 0) {
                for ($i=0; $i < count($correosComprasVidrioPaneles) ; $i++) { 
                    array_push($arrayCorreosVidriosPaneles, $correosComprasVidrioPaneles[$i]->email);
                }
            }
            if (count($correosComprasAccesoriosPerfiles) > 0) {
                for ($i=0; $i < count($correosComprasAccesoriosPerfiles) ; $i++) { 
                    array_push($arrayCorreosAccesoriosPerfiles, $correosComprasAccesoriosPerfiles[$i]->email);
                }
            }
            $mensaje = ["Titulo"=>"Éxito",
                        "Respuesta"=>"Se actualizó el registro de manera correcta",
                        "Tipo"=>"success",
                        "arrayCorreos"=>$arrayCorreos,
                        "arrayCorreosVidriosPaneles"=>$arrayCorreosVidriosPaneles,
                        "arrayCorreosAccesoriosPerfiles"=>$arrayCorreosAccesoriosPerfiles,
                        "nombreTercero"=>$nombreTercero,
                        "nombreObra"=>$nombreObra,
                        "idContrato"=>$datos->idContrato,
                        "idRadicacion"=>$datos->id,
                        "consecutivoRadicado"=>$radicaciones->consecutivo,
                    ];
        } catch(\Throwable $th) {
            $mensaje = ["Titulo"=>"Error",
                        "Respuesta"=>"No se actualizó el registro de manera correcta",
                        "Tipo"=>"error",
                        "arrayCorreos"=>$arrayCorreos,
                        "arrayCorreosVidriosPaneles"=>$arrayCorreosVidriosPaneles,
                        "arrayCorreosAccesoriosPerfiles"=>$arrayCorreosAccesoriosPerfiles,
                        "nombreTercero"=>$nombreTercero,
                        "nombreObra"=>$nombreObra,
                        "idContrato"=>$datos->idContrato,
                        "idRadicacion"=>$datos->id];
        }
        return json_encode($mensaje);
    }
    public function Listar() {
        $datos = json_decode($_POST['data']);
        $radicaciones="";
        try {
            $Tipouser = Auth::user()->roles->first()->name;
            $idUsuario= Auth::user()->id;
            // if ($Tipouser=='admin' || $Tipouser == 'asistentecomercial') {
            //     if ($datos->idTipo == null) {
            //         if ($idUsuario == 2) {
            //             // dd('test');
            //             $radicaciones = DB::table('radicaciones')
            //                         ->selectRaw("radicaciones.fechaCrea,radicaciones.id, 
            //                                     contratos.radicado, 
            //                                     terceros.nombreCompletoBusqueda,
            //                                     obras.nombre as obra, 
            //                                     asesor.name as nombreAsesor, 
            //                                     medido.name as nombreMedido, 
            //                                     radicaciones.estado, 
            //                                     radicaciones.consecutivo, 
            //                                     radicaciones.idTipo, 
            //                                     contratos.idLinea, 
            //                                     radicaciones.valor_radicado_total as valorRadicado,
            //                                     CASE 
            //                                         WHEN radicaciones.estado_facturacion = 1 THEN 'SI' 
            //                                         ELSE 'NO' 
            //                                     END AS estadoFacturacion") 
            //                         ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
            //                         ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
            //                         ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
            //                         ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
            //                         ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
            //                         ->where('radicaciones.idCliente','<>',null)
            //                         ->whereDate('radicaciones.fechaCrea', '>', '2023-11-30')
            //                         // ->orderBy('radicaciones.id', 'desc')
            //                         // ->take(10)
            //                         ->get();
            //         } else {
            //             $radicaciones = DB::table('radicaciones')
            //                             ->selectRaw('radicaciones.fechaCrea,radicaciones.id, contratos.radicado, terceros.nombreCompletoBusqueda,obras.nombre as obra, asesor.name as nombreAsesor, medido.name as nombreMedido, radicaciones.estado, radicaciones.consecutivo, radicaciones.idTipo, contratos.idLinea, radicaciones.valor_radicado_total as valorRadicado') 
            //                             ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
            //                             ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
            //                             ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
            //                             ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
            //                             ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
            //                             ->where('radicaciones.idCliente','<>',null)
            //                             // ->where('radicaciones.idCliente','<>','241')
            //                             ->whereDate('radicaciones.fechaCrea', '>', '2023-11-30')
            //                             ->get();
            //         }
            //     } else {
            //         $query = DB::table('radicaciones')
            //                         ->selectRaw('radicaciones.fechaCrea,radicaciones.id, contratos.radicado, terceros.nombreCompletoBusqueda,obras.nombre as obra, asesor.name as nombreAsesor,medido.name as nombreMedido, radicaciones.estado, radicaciones.consecutivo, radicaciones.idTipo, contratos.idLinea') 
            //                         ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
            //                         ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
            //                         ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
            //                         ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
            //                         ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
            //                         ->where('radicaciones.idCliente','<>',null)
            //                         ->whereDate('radicaciones.fechaCrea', '>', '2023-11-30');
            //         if ($datos->idTipo != null) {
            //             $query->where('radicaciones.idTipo','=',$datos->idTipo);
            //         }
            //         $radicaciones = $query->get();
            //     }
            // }
            // elseif($Tipouser == 'controlalistamiento'){
            //     $radicaciones = DB::table('radicaciones')
            //                             ->selectRaw('radicaciones.fechaCrea,radicaciones.id, contratos.radicado, terceros.nombreCompletoBusqueda,obras.nombre as obra, asesor.name as nombreAsesor, medido.name as nombreMedido, radicaciones.estado, radicaciones.consecutivo, radicaciones.idTipo, contratos.idLinea, radicaciones.valor_radicado_total as valorRadicado') 
            //                             ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
            //                             ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
            //                             ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
            //                             ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
            //                             ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
            //                             ->where('radicaciones.idCliente','<>',null)
            //                             ->where('radicaciones.idTipo','<>','5')
            //                             ->whereDate('radicaciones.fechaCrea', '>', '2023-11-30')
            //                             ->get();
            // }
            // elseif ($Tipouser == 'directorTecnicoArketipo') {

            //     $radicaciones = DB::table('radicaciones')
            //                     ->selectRaw('radicaciones.fechaCrea, radicaciones.id, contratos.radicado, terceros.nombreCompletoBusqueda, obras.nombre as obra, asesor.name as nombreAsesor, medido.name as nombreMedido, radicaciones.estado, radicaciones.consecutivo, radicaciones.idTipo, contratos.idLinea, radicaciones.valor_radicado_total as valorRadicado')
            //                     ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
            //                     ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
            //                     ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
            //                     ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
            //                     ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
            //                     ->where(function($query) use ($idUsuario) {
            //                         $query->where(function($subQuery) {
            //                             $subQuery->where('radicaciones.idCliente', '<>', null)
            //                                     ->whereIn('radicaciones.estado', [1, 2, 3, 4, 7, 8, 9, 5])
            //                                     ->whereIn('radicaciones.idLinea', [2, 6])
            //                                     ->whereDate('radicaciones.fechaCrea', '>', '2023-11-30');
            //                         })->orWhere(function ($subQuery) use ($idUsuario) {
            //                             $subQuery->where('radicaciones.idUsuarioCrea', '=', $idUsuario)
            //                                     ->where('radicaciones.idCliente', '<>', null);
            //                         });
            //                     })
            //                     ->get();

            // } elseif ($Tipouser == 'compras') {
            //     $radicaciones = DB::table('radicaciones')
            //                     ->selectRaw('radicaciones.fechaCrea, radicaciones.id, contratos.radicado, terceros.nombreCompletoBusqueda, obras.nombre as obra, asesor.name as nombreAsesor, medido.name as nombreMedido, radicaciones.estado, radicaciones.consecutivo, radicaciones.idTipo, contratos.idLinea, radicaciones.valor_radicado_total as valorRadicado, radicaciones.gestion_compras as gestionCompras')
            //                     ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
            //                     ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
            //                     ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
            //                     ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
            //                     ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
            //                     ->where('radicaciones.idCliente', '<>', null)
            //                     ->whereIn('radicaciones.estado', [1, 2, 3, 4, 7, 8,])
            //                     ->where('radicaciones.enviado', 2)
            //                     ->whereDate('radicaciones.fechaCrea', '>', '2023-11-30')
            //                     ->orWhere(function ($query) {
            //                         $query->whereIn('radicaciones.estado', [4,9])
            //                             ->where('radicaciones.enviado', 1);
            //                     })
            //                     ->get();
            //                     //Se consulta si el radicado contiene informacion de accesorios/perfiles/vidrios
            //                     foreach ($radicaciones as $radicacion) {
            //                         $idRadicado = $radicacion->id;
            //                         $existeVidrios = DB::table('vidrios_paneles_radicaciones')
            //                             ->where('idRadicacion', $idRadicado)
            //                             ->exists();
            //                         $existeAccesorios = DB::table('accesorios_radicaciones')
            //                             ->where('idRadicacion', $idRadicado)
            //                             ->exists();
            //                         $existePerfiles = DB::table('perfiles_radicaciones')
            //                             ->where('idRadicacion', $idRadicado)
            //                             ->exists();
            //                         $radicacion->existePerfiles = $existePerfiles;
            //                         $radicacion->existeAccesorios = $existeAccesorios;
            //                         $radicacion->existeVidrios = $existeVidrios;
            //                     }
            // } 
            // else {
            //     if ($datos->idTipo == null) {
            //         $radicaciones = DB::table('radicaciones')
            //                         ->selectRaw('radicaciones.fechaCrea,radicaciones.id, contratos.radicado, terceros.nombreCompletoBusqueda,obras.nombre as obra, asesor.name as nombreAsesor,medido.name as nombreMedido, radicaciones.estado, radicaciones.consecutivo, radicaciones.idTipo, contratos.idLinea, radicaciones.valor_radicado_total as valorRadicado')
            //                         ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
            //                         ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
            //                         ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
            //                         ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
            //                         ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
            //                         ->where('radicaciones.idCliente','<>',null)
            //                         ->where('radicaciones.idUsuarioCrea','=',$idUsuario)
            //                         ->get();
            //     } else {
            //         $radicaciones = DB::table('radicaciones')
            //                         ->selectRaw('radicaciones.fechaCrea,radicaciones.id, contratos.radicado, terceros.nombreCompletoBusqueda,obras.nombre as obra, asesor.name as nombreAsesor,medido.name as nombreMedido, radicaciones.estado, radicaciones.consecutivo, radicaciones.idTipo, contratos.idLinea')
            //                         ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
            //                         ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
            //                         ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
            //                         ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
            //                         ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
            //                         ->where('radicaciones.idCliente','<>',null)
            //                         ->where('radicaciones.idTipo','=',$datos->idTipo)
            //                         ->where('radicaciones.idUsuarioCrea','=',$idUsuario)
            //                         ->get();
            //     }
            // }
            $selectRadicaciones = [
                'radicaciones.fechaCrea',
                'radicaciones.id',
                'contratos.radicado',
                'terceros.nombreCompletoBusqueda',
                'obras.nombre as obra',
                'asesor.name as nombreAsesor',
                'medido.name as nombreMedido',
                'radicaciones.estado',
                'radicaciones.consecutivo',
                'radicaciones.idTipo',
                'contratos.idLinea',
                'radicaciones.valor_radicado_total as valorRadicado',
                'radicaciones.radicado_material_reponer',
                'radicaciones.orden_produccion',
                'radicaciones.pedido_vidrio',
                'radicaciones.descripcion_ocurrido',
                'radicaciones.responsable',
                'radicaciones.cargo',
                'radicaciones.quien_reporta',
                DB::raw('CASE WHEN radicaciones.estado_facturacion = 0 THEN "NO" WHEN radicaciones.estado_facturacion = 1 THEN "SI" ELSE NULL END as estado_facturacion')
            ];

            $queryBase = DB::table('radicaciones')
                ->select($selectRadicaciones)
                ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
                ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
                ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
                ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
                ->whereNotNull('radicaciones.idCliente')
                ->whereDate('radicaciones.fechaCrea', '>', '2023-11-30');

            if (in_array($Tipouser, ['admin', 'asistentecomercial'])) {
                if (is_null($datos->idTipo)) {
                    if ($idUsuario == 2) {
                        $radicaciones = (clone $queryBase)->get();
                    } else {
                        $radicaciones = (clone $queryBase)->get();
                    }
                } else {
                    $radicaciones = (clone $queryBase)
                        ->where('radicaciones.idTipo', '=', $datos->idTipo)
                        ->get();
                }
            } elseif ($Tipouser == 'controlalistamiento') {
                $radicaciones = (clone $queryBase)
                    ->where('radicaciones.idTipo', '<>', 5)
                    ->get();
            } elseif ($Tipouser == 'directorTecnicoArketipo') {
                $radicaciones = DB::table('radicaciones')
                    ->select($selectRadicaciones)
                    ->leftJoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
                    ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                    ->leftJoin('terceros', 'terceros.id', '=', 'radicaciones.idCliente')
                    ->leftJoin('users as asesor', 'asesor.id', '=', 'radicaciones.idAsesor')
                    ->leftJoin('users as medido', 'medido.id', '=', 'radicaciones.idMedido')
                    ->where(function ($query) use ($idUsuario) {
                        $query->where(function ($sub) {
                            $sub->whereNotNull('radicaciones.idCliente')
                                ->whereIn('radicaciones.estado', [1, 2, 3, 4, 7, 8, 9, 5, 11])
                                ->whereIn('radicaciones.idLinea', [2, 6])
                                ->whereDate('radicaciones.fechaCrea', '>', '2023-11-30');
                        })->orWhere(function ($sub) use ($idUsuario) {
                            $sub->where('radicaciones.idUsuarioCrea', $idUsuario)
                                ->whereNotNull('radicaciones.idCliente');
                        });
                    })
                    ->get();
            } elseif ($Tipouser == 'compras') {
                $radicaciones = (clone $queryBase)
                    ->addSelect('radicaciones.gestion_compras as gestionCompras')
                    ->whereIn('radicaciones.estado', [1, 2, 3, 4, 7, 8])
                    ->where('radicaciones.enviado', 2)
                    ->orWhere(function ($query) {
                        $query->whereIn('radicaciones.estado', [4, 9, 11])
                            ->where('radicaciones.enviado', 1);
                    })
                    ->get();

                foreach ($radicaciones as $radicacion) {
                    $idRadicado = $radicacion->id;
                    $radicacion->existeVidrios = DB::table('vidrios_paneles_radicaciones')->where('idRadicacion', $idRadicado)->exists();
                    $radicacion->existeAccesorios = DB::table('accesorios_radicaciones')->where('idRadicacion', $idRadicado)->exists();
                    $radicacion->existePerfiles = DB::table('perfiles_radicaciones')->where('idRadicacion', $idRadicado)->exists();
                }
            } else {
                if (is_null($datos->idTipo)) {
                    $radicaciones = (clone $queryBase)
                        ->where('radicaciones.idUsuarioCrea', '=', $idUsuario)
                        ->get();
                } else {
                    $radicaciones = (clone $queryBase)
                        ->where('radicaciones.idTipo', '=', $datos->idTipo)
                        ->where('radicaciones.idUsuarioCrea', '=', $idUsuario)
                        ->get();
                }
            }

            $yesterday = Carbon::yesterday()->toDateString();
            DB::table('radicaciones')
                ->where('fechaCrea', '<=', $yesterday)
                ->whereNull('idContrato')
                ->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "radicaciones" => $radicaciones, "idUsuario" => $idUsuario, "TipoUser" => $Tipouser];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador","Tipo"=>"error", "radicaciones" => $radicaciones, "idUsuario" => $idUsuario];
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
        $solicitantes="";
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

            // tomar los usuarios que tengan almenos un solicitud_materiales asignada a su nombre por el campo id_usuario_crea
            $solicitantes=DB::table('solicitudes_materiales')
                ->leftJoin('users', 'users.id', '=', 'solicitudes_materiales.id_usuario_crea')
                ->select('users.id','users.name')
                ->groupBy('users.id', 'users.name')
                ->orderBy('users.name', 'asc')
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success",
                        "lineas" => $lineas,
                        "usuarios" => $usuarios,
                        "asesores" => $asesores,
                        "contratos" => $contratos,
                        "clientes" => $clientes,
                        "solicitantes" => $solicitantes
                        ]; 
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Algo salió mal contacte con el administrador",
                "Tipo"=>"error", 
                "lineas" => $lineas,
                "usuarios" => $usuarios,
                "asesores" => $asesores,
                "contratos" => $contratos,
                "clientes" => $clientes,
                "solicitantes" => $solicitantes
            ]; 
        }
        return json_encode($mensaje);
    }
    function obtenerContratosRadicadosPorClientes() {
        $datos=json_decode($_POST['data']);
        $contratos="";
        try {
            $contratos=DB::table('contratos')
                    ->selectRaw('contratos.id,contratos.radicado, obras.nombre')
                    ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                    ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                    ->where('idCliente','=',$datos->idCliente)
                    ->whereRaw('contratos.estado ="RADICADO" ')
                    ->get();
            $mensaje = ["Titulo" => "Éxito",
                        "Respuesta" => "se realizo consulta",
                        "Tipo" => "success",
                        "contratos" => $contratos]; 
        } catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal comuniquese con el administrador","Tipo"=>"error","contratos"=>$contratos]; 
        }
        return json_encode($mensaje);
    }
    function ObtenerClienteContrato() {
        $datos=json_decode($_POST['data']);
        $Tipouser = Auth::user()->roles->first()->name;
        try {
            $contrato = contratos::find($datos -> idContrato);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"se realizo consulta","Tipo"=>"success","contrato"=>$contrato]; 
        } catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal comuniquese con el administrador","Tipo"=>"error","contratos"=>$contratos]; 
        }
        return json_encode($mensaje);
    }
    public function EliminarItemsRadicados() {
        // Funcion para eliminar todos los registros de medidas que quedaron guardados en la base de datos, sin haber finalizado el radicado
        // Se resetea el saldo de cada item
        $datos = json_decode($_POST['data']);
        // dd($datos);
        $idContrato = $datos -> idContrato;
        try {
            $contratosLines = contratos_lines::where('idContrato', $idContrato)->where('estado', 1)->pluck('id');
            
            foreach ($contratosLines as $key) {
                $registrosRadicacionesItems = radicaciones_items::where('idItemContrato', $key)
                    ->where('estadoItem', 1)
                    ->pluck('id');
        
                $itemEliminado = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)
                    ->where('estado', 1)
                    ->where('radicado_finalizado', 0)
                    ->delete();
        
                $cantidadProducto = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)
                    ->where('estado', 1)
                    ->where('radicado_finalizado', 1)
                    ->sum('cantidad');
        
                $areaProducto = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)
                    ->where('estado', 1)
                    ->where('radicado_finalizado', 1)
                    ->sum('area');
        
                $productoContrato = contratos_lines::find($key);
                if ($productoContrato) {
                    $productoContrato->saldoCantidad = (float) $productoContrato->cantidadOriginal - (float) $cantidadProducto;
                    $productoContrato->saldoM2 = (float) $productoContrato->areaOriginal - (float) $areaProducto;
                    $productoContrato->save();
                }
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se elimino el registro de manera correcta","Tipo"=>"success", "ItemsEliminados" => $itemEliminado];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se elimino el registro de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    function obtenerinformacionContratoRadicado() {
        $datos=json_decode($_POST['data']);
        $contrato="";
        $MostrarAlistamiento=false;
        try {
            $contrato=contratos::find($datos->idContrato);
            $registro=DB::table('radicaciones')
                    ->selectRaw('count(id) as conteo')
                    ->where('idContrato','=',$datos->idContrato)
                    ->get();
            if (count($registro) > 0) {
                $conteo=$registro[0]->conteo;
                $conteo=intval($conteo);
                if ($conteo > 1) {
                    $MostrarAlistamiento=false;
                } else {
                    $MostrarAlistamiento=true;
                }
            } else {
                $MostrarAlistamiento=false;
            }
            // $MostrarAlistamiento=true;
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success","contrato"=>$contrato,"MostrarAlistamiento"=>$MostrarAlistamiento]; 
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error","contrato"=>$contrato,"MostrarAlistamiento"=>$MostrarAlistamiento]; 
        }
        return json_encode($mensaje);
    }
    /**
     * Un radicado solo lo edita quien lo creo, salvo los roles que gestionan los radicados
     * de toda la compania (los mismos que los ven todos en el listado).
     */
    private function puedeEditarRadicado($idRadicado): bool
    {
        $usuario = Auth::user();
        if (!$usuario) {
            return false;
        }

        $rol = optional($usuario->roles->first())->name;
        if (in_array($rol, ['admin', 'asistentecomercial', 'controlalistamiento', 'directorTecnicoArketipo', 'compras'])) {
            return true;
        }

        $radicado = radicaciones::find($idRadicado);

        return $radicado != null && $radicado->idUsuarioCrea == $usuario->id;
    }

    function Mostrar() { 
        $datos=json_decode($_POST['data']);
        $radicado="";
        $id_radicacion = $datos -> id;
        $ingenierias_responsables="";
        try {
            $radicado=radicaciones::find($datos->id);
            $radicadoData = DB::table('radicaciones')
                ->leftJoin('radicaciones_compras', 'radicaciones.id', '=', 'radicaciones_compras.idRadicacion')
                ->leftjoin('terceros', 'radicaciones.idCliente', '=', 'terceros.id')
                ->leftjoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->leftjoin('obras', 'contratos.idObra', '=', 'obras.id')
                ->leftjoin('users as asesor', 'radicaciones.idAsesor', '=', 'asesor.id')
                ->leftjoin('users as medido', 'radicaciones.idMedido', '=', 'medido.id')
                ->leftjoin('users as usuarioCrea', 'radicaciones.idUsuarioCrea', '=', 'usuarioCrea.id')
                ->leftjoin('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
                ->leftjoin('lineas', 'radicaciones.idLinea', '=', 'lineas.id')
                ->leftjoin('radicaciones_pintura', 'radicaciones.id', '=', 'radicaciones_pintura.id_radicado')
                ->where('radicaciones.id', '=', $id_radicacion)
                ->select( 
                    DB::raw('CASE WHEN terceros.tipoIdentificacion = 6 THEN terceros.razon_social ELSE CONCAT(terceros.nombres, " ", terceros.apellidos) END as cliente'),
                    'obras.nombre as obra',
                    'asesor.name as asesor',
                    'terceros.nombreCompletoBusqueda as nombreCliente',
                    'terceros.id as idCliente',
                    'medido.name as medidoPor',
                    'usuarioCrea.name as radicadoPor',
                    'municipios.municipio',
                    'lineas.descripcion as linea',
                    'radicaciones.consecutivo as codigoRadicado',
                    'radicaciones.observaciones as descripcion',
                    'radicaciones.fechaCrea as fechaRadicacion', 
                    'radicaciones.estado',
                    'radicaciones.gestion_compras as gestionCompras',
                    'radicaciones.id as idRadicado',
                    'radicaciones.horaCrea',
                    'radicaciones.horaOkComercial',
                    'radicaciones.horaOkTecnico',
                    'radicaciones.horaOkIngenieria',
                    'radicaciones.horaAnulado',
                    'radicaciones.idLinea',
                    'radicaciones.idTipo',
                    'radicaciones.idLineaIng',
                    'radicaciones.valorRadicadoxM2',
                    'radicaciones.valorRadicadoxCantidad',
                    'radicaciones.valorRadicado as valorRadicado',
                    'radicaciones.valor_radicado_total as valorRadicadoTotal',
                    'radicaciones.id_responsable_revisa_ingenieria',
                    'radicaciones.radicado_material_reponer as radicadoMaterial',
                    'radicaciones.orden_produccion as op',
                    'radicaciones.pedido_vidrio as pedidoVidrio',
                    'radicaciones.descripcion_ocurrido as descripcionOcurrido',
                    'radicaciones.responsable as responsable',
                    'radicaciones.cargo as cargo',
                    'radicaciones.quien_reporta as quienReporta',
                    'radicaciones.estado_facturacion as estadoFacturacion',
                    'radicaciones_compras.id as idCompras',
                    'radicaciones_compras.has_accesorios as existeAccesorios',
                    'radicaciones_compras.has_perfiles as existePerfiles',
                    'radicaciones_compras.has_vidrios as existeVidrios',
                    'radicaciones_compras.has_paneles as existePaneles',
                    'radicaciones_pintura.cantidad_barras as cantidadBarrasPintura',
                )
                ->first();
            $confirmaciones = DB::table('radicaciones')
                ->select([
                    DB::raw('DAY(fechaCrea) as diaCrea'),
                    DB::raw('MONTH(fechaCrea) as mesCrea'),
                    DB::raw('DAY(fecha_ok_tecnico) as diaOkTecnico'),
                    DB::raw('MONTH(fecha_ok_tecnico) as mesOkTecnico'),
                    DB::raw('DAY(fecha_ok_ingenieria) as diaOkIngenieria'),
                    DB::raw('MONTH(fecha_ok_ingenieria) as mesOkIngenieria'),
                    DB::raw('DAY(fecha_ok_comercial) as diaOkComercial'),
                    DB::raw('MONTH(fecha_ok_comercial) as mesOkComercial'),
                    DB::raw('DAY(fecha_anulado) as diaAnulado'),
                    DB::raw('MONTH(fecha_anulado) as mesAnulado'),
                    'horaCrea',
                    'horaOkComercial',
                    'horaOkTecnico',
                    'horaOkIngenieria',
                    'horaAnulado',
                    'ok_comercial_automatico'
                ])
                ->where('id', $datos -> id)
                ->first();
                $ingenierias_responsables=DB::table('ingenierias_responsables')
                                        ->selectRaw('ingenierias_responsables.*,users.name')
                                        ->leftjoin('users', 'users.id', '=', 'ingenierias_responsables.idResponsable') 
                                        ->where('idRadicado','=',$datos->id)
                                        ->get();
            // Ahora puedes acceder a los valores a través de:
            // $radicacion->diaCrea, $radicacion->mesCrea, etc.
            // dd($confirmaciones);
                // dd($radicadoData);
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success",
                "radicado"=>$radicado,
                "radicadoData" => $radicadoData,
                "confirmaciones" => $confirmaciones,
                "ingenierias_responsables"=>$ingenierias_responsables,
                "puedeEditarRadicado" => $this->puedeEditarRadicado($datos->id)
            ];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error","radicado"=>$radicado]; 
            dd($e);
        }
        return json_encode($mensaje);
    }
    public function Eliminar() {
        $datos=json_decode($_POST['data']);
        try {
            $flight = radicaciones::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function guardarArchivoRadicacion(Request $request) {
        try {
            $request = Request::capture(); // Captura la instancia de la solicitud actual
            $host = $request->getHost();
            $hostWithProtocol = $request->getSchemeAndHttpHost();
            // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
            $string = $request->data;
            $datos = json_decode($string);
            if ($request->hasFile('fileDato')) {
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName(); 
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->limpiarNombreArchivo($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/';
                $fecha=date('Y-m-d');
                if (!isset($datos->nombre)) {
                    $datos->nombre=$nombreDelArchivo;
                }
                radicaciones_adjuntos::create([
                    'nombre'=>$datos->nombre,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idRadicacion'=>$datos->id,
                    'fechaVigencia'=>$fecha,
                    // 'conFecha'=>$datos->confecha,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"]; 
            } else if ($request->hasFile('file')) {
                $nombreCompletoArchvio = $request->file('file')->getClientOriginalName(); 
                //cargar archivo a amazon s3
                $file = $request->file('file');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->limpiarNombreArchivo($nombreDelArchivo);
                $extension = $request->file('file')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('file')->storeAs('documentos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/';
                // dd($datos->id);
                radicaciones_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idRadicacion'=>$datos->id,
                    // 'fechaVigencia'=>$datos->fecha,
                    // 'conFecha'=>$datos->confecha,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            } else {
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"];
            }
            // $usuarios->logo = 'storage/documentos/' . $compPic1;
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosRadicaciones() {
        $datos = json_decode($_POST['data']);
        $listarAdjuntos="";
        $listarAdjuntosCliente="";
        $listarAdjuntosRadicado="";
        try { 
            $registroRadicacion=radicaciones::find($datos->idRadicado);
            //  dd($registroRadicacion);
            $registro=contratos::find($registroRadicacion->idContrato);
            // dd($registro);
            // $idCliente=$registro->idCliente;
            // if ($idCliente!=null) {
            //     $listarAdjuntosCliente=DB::table('terceros_adjuntos')
            //                         ->where('idTercero','=',$idCliente)
            //                         ->get(); 
            // }
            // dd($registro->idContrato);
            $listarAdjuntos=DB::table('contratos_adjuntos')
                            ->where('idContrato','=',$registroRadicacion->idContrato)
                            ->where('tipo_documento','=',1)
                            ->get();
            $listarAdjuntosRadicado=DB::table('radicaciones_adjuntos')
                                    ->where('idRadicacion','=',$datos->idRadicado)
                                    ->where('tipoDocumento','=',0)
                                    ->get(); 
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success",
            "listarAdjuntosContrato"=>$listarAdjuntos,
            "listarAdjuntosCliente"=>$listarAdjuntosCliente,
            "listarAdjuntosRadicado"=>$listarAdjuntosRadicado,
        ]; 
        } catch(\Exception $e) {
            // dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",
            "listarAdjuntosContrato"=>$listarAdjuntos,
            "listarAdjuntosCliente"=>$listarAdjuntosCliente,
            "listarAdjuntosRadicado"=>$listarAdjuntosRadicado,
        ]; 
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosContratosCrear() {
        $datos=json_decode($_POST['data']); 
        $listarAdjuntos="";
        $listarAdjuntosCliente="";
        $listarAdjuntosRadicado="";
        try { 
            $id=$datos->id;
            $listarAdjuntos=DB::table('contratos_adjuntos')
                            ->where('idContrato','=',$id)
                            ->where('tipo_documento','=',1)
                            ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success",
                        "listarAdjuntosContrato"=>$listarAdjuntos]; 
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",
                        "listarAdjuntosContrato"=>$listarAdjuntos];
        }
        return json_encode($mensaje);
    }
    public function EliminarAdjuntoRadicado() {
        $datos=json_decode($_POST['data']);
        try{
            $flight = radicaciones_adjuntos::find($datos->id);
            // dd($flight);
            if ($flight!=null) {
                $compPic1 =$flight->url;
                $tipo_documento = $flight -> tipo_documento;
                $idAdjunto = $flight -> id;
                $idContrato = $flight -> idContrato;
                $flight->delete();
                // Si el documento es una cotizacion
                // if ($tipo_documento == 0) {
                //     $registros = contratos_lines::where('idAdjuntoCotizacion', $idAdjunto)->get();
                //     $valorArestar = $registros->sum('campo20');
                //     $this->ActualizarValoresTotalesConIdContrato($idContrato,$valorArestar);
                //     foreach($registros as $registro) {
                //         $registro->delete();
                //     }
                // }
                // Buscar la posición de '/documentos/'
                $position = strpos($compPic1, '/documentos/');
                // Si no se encuentra '/documentos/', retornar null
                if ($position === false) {
                    return null;
                }
                // Sumar la longitud de '/documentos/' para obtener la posición de inicio del substring
                $startPosition = $position + strlen('/documentos/');
                // Retornar el substring a partir de la posición de inicio
                $resultado = substr($compPic1, $startPosition);
                // dd($resultado);
                $directorio = 'documentos/';
                $archivoAEliminar = $directorio . $resultado;
                // dd($archivoAEliminar);
                // Verifica si el archivo existe en el directorio antes de intentar eliminarlo
                if (Storage::exists($archivoAEliminar)) {
                    // Elimina el archivo
                    Storage::delete($archivoAEliminar);
                } else {
                    // dd("El archivo no existe ".$archivoAEliminar);
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el adjunto de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($e);
        }
        return json_encode($mensaje);
    }
    public function obtenerItemsContratoRadicado() {
        $datos=json_decode($_POST['data']); 
        $idRadicado = $datos -> idRadicado;
        $itemsContratos="";
        $Tipouser = Auth::user()->roles->first()->name;
        try {
            // if ($datos -> idLineaIng != 4) {
            //     $itemsContratos = contratos_lines::where('idContrato', $datos->idContrato)
            //             ->where('formato_cotizacion', '<>', 2)
            //             ->where('estado', 1)
            //             ->where(function ($query) use ($datos) {
            //                 $query->where('radicacion_metro_cuadrado', 0)
            //                         ->where('saldoCantidad', '>', 0)
            //                         ->where('formato_cotizacion', '<>', 2);
            //             })
            //             ->orWhere(function ($query) use ($datos) {
            //                 $query->where('idContrato', $datos->idContrato)
            //                         ->where('radicacion_metro_cuadrado', 1)
            //                         ->where('saldoM2', '>', 0);
            //             })
            //             ->get();
            // } else {
            //     $itemsContratos = contratos_lines::where('idContrato', $datos->idContrato)
            //             ->where('formato_cotizacion', 2)
            //             ->where('estado', 1)
            //             ->where(function ($query) use ($datos) {
            //                 $query->where('radicacion_metro_cuadrado', 0)
            //                         ->where('saldoCantidad', '>', 0);
            //             })
            //             ->orWhere(function ($query) use ($datos) {
            //                 $query->where('idContrato', $datos->idContrato)
            //                         ->where('radicacion_metro_cuadrado', 1)
            //                         ->where('saldoM2', '>', 0)
            //                         ->where('formato_cotizacion', 2);
            //             })
            //             ->get();
            //     // dd($itemsContratos);
            // }

            if ($datos->idLineaIng != 4) {
                // formato_cotizacion <> 2
                $itemsContratos = contratos_lines::where('idContrato', $datos->idContrato)
                    ->where('estado', 1)
                    ->where('formato_cotizacion', '<>', 2)
                    ->where(function ($q) {
                        $q->where(function ($q1) {
                            $q1->where('radicacion_metro_cuadrado', 0)
                                ->where('saldoCantidad', '>', 0);
                        })->orWhere(function ($q2) {
                            $q2->where('radicacion_metro_cuadrado', 1)
                                ->where('saldoM2', '>', 0);
                        });
                    })
                    ->get();
            
            } else {
                // formato_cotizacion = 2
                $itemsContratos = contratos_lines::where('idContrato', $datos->idContrato)
                    ->where('estado', 1)
                    ->where('formato_cotizacion', 2)
                    ->where(function ($q) {
                        $q->where(function ($q1) {
                            $q1->where('radicacion_metro_cuadrado', 0)
                                ->where('saldoCantidad', '>', 0);
                        })->orWhere(function ($q2) {
                            $q2->where('radicacion_metro_cuadrado', 1)
                                ->where('saldoM2', '>', 0);
                        });
                    })
                    ->get();
            }

            if ($datos -> radicacionObraCompensar == true) {
                $itemsContratos = contratos_lines::where('idContrato', $datos->idContrato)
                        ->get();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","itemsContratos"=>$itemsContratos]; 
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","itemsContratos"=>$itemsContratos]; 
            dd($e);
        }
        return json_encode($mensaje);
    }
    public function GuardarSeleccionarItemsContratos() {
            $datos = json_decode($_POST['data']);
            $itemsContratos="";
            try {
                $idRadicado=$datos->idRadicado;
                $arrayCheck=json_decode($datos->arrayCheck);
                foreach ($arrayCheck as $key) {
                    $existe=DB::table('radicaciones_items')
                            ->where('idItemContrato','=',$key)
                            ->where('idRadicacion','=',$idRadicado)
                            ->get();
                    if (count($existe) > 0) {
                        # code...
                    } else {
                        // Se buscar el producto asociado, se extrae los saldos y se asigna al nuevo.
                        $producto = contratos_lines::find($key);
                        $saldoM2 = $producto -> saldoM2;
                        $saldoCantidad = $producto -> saldoCantidad;
                        $itemRadicacion = radicaciones_items::create([
                            'idItemContrato'=>$key, 
                            'idRadicacion'=> $idRadicado,
                            'saldoM2' => $saldoM2,
                            'saldoCantidad' => $saldoCantidad,
                            'saldoValidado' => '0',
                            'estadoItem' => 1,
                        ]);
                        $itemRadicacion ->get();
                        radicaciones_items_detalles::create([
                            'idItemRadicacion' => $itemRadicacion -> id,
                        ]);
                    }
                }
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó de manera correcta","Tipo"=>"success"]; 
            } catch(\Exception $e) {
                $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
            }
            return json_encode($mensaje);
    }
    public function ListarItemsRadicado() {
        $datos = json_decode($_POST['data']);
        $itemsRadicado = "";
        try {
            $idRadicado=$datos->idRadicado;
            $ordenesProduccionResumen = DB::table('ordenes_produccion_radicados')
                ->select(
                    'id_item_radicado',
                    DB::raw('COUNT(*) as total_ordenes_item'),
                    DB::raw("
                        CASE
                            WHEN COUNT(*) = 0 THEN NULL
                            WHEN SUM(CASE WHEN estado_corte = 2 THEN 1 ELSE 0 END) = COUNT(*) THEN 2
                            WHEN SUM(CASE WHEN estado_corte IN (1, 3) THEN 1 ELSE 0 END) > 0 THEN 1
                            ELSE NULL
                        END as estado_corte
                    "),
                    DB::raw("
                        CASE
                            WHEN COUNT(*) = 0 THEN NULL
                            WHEN SUM(CASE WHEN estado_troquelado = 2 THEN 1 ELSE 0 END) = COUNT(*) THEN 2
                            WHEN SUM(CASE WHEN estado_troquelado IN (1, 3) THEN 1 ELSE 0 END) > 0 THEN 1
                            ELSE NULL
                        END as estado_troquelado
                    "),
                    DB::raw("
                        CASE
                            WHEN COUNT(*) = 0 THEN NULL
                            WHEN SUM(CASE WHEN estado_ensamble = 2 THEN 1 ELSE 0 END) = COUNT(*) THEN 2
                            WHEN SUM(CASE WHEN estado_ensamble IN (1, 3) THEN 1 ELSE 0 END) > 0 THEN 1
                            ELSE NULL
                        END as estado_ensamble
                    "),
                    DB::raw("
                        CASE
                            WHEN COUNT(*) = 0 THEN NULL
                            WHEN SUM(CASE WHEN estado_calidad = 2 THEN 1 ELSE 0 END) = COUNT(*) THEN 2
                            WHEN SUM(CASE WHEN estado_calidad IN (1, 3) THEN 1 ELSE 0 END) > 0 THEN 1
                            ELSE NULL
                        END as estado_calidad
                    "),
                    DB::raw("
                        CASE
                            WHEN COUNT(*) = 0 THEN NULL
                            WHEN SUM(CASE WHEN estado_despacho = 2 THEN 1 ELSE 0 END) = COUNT(*) THEN 2
                            WHEN SUM(CASE WHEN estado_despacho IN (1, 3) THEN 1 ELSE 0 END) > 0 THEN 1
                            ELSE NULL
                        END as estado_despacho
                    "),
                    DB::raw("
                        CASE
                            WHEN COUNT(*) = 0 THEN NULL
                            WHEN SUM(CASE WHEN estado_silicona = 2 THEN 1 ELSE 0 END) = COUNT(*) THEN 2
                            WHEN SUM(CASE WHEN estado_silicona IN (1, 3) THEN 1 ELSE 0 END) > 0 THEN 1
                            ELSE NULL
                        END as estado_silicona
                    "),
                    DB::raw('SUM(CASE WHEN estado_corte IN (1, 3) THEN 1 ELSE 0 END) as count_opes_corte'),
                    DB::raw('SUM(CASE WHEN estado_troquelado IN (1, 3) THEN 1 ELSE 0 END) as count_opes_troquelado'),
                    DB::raw('SUM(CASE WHEN estado_ensamble IN (1, 3) THEN 1 ELSE 0 END) as count_opes_ensamble'),
                    DB::raw('SUM(CASE WHEN estado_calidad IN (1, 3) THEN 1 ELSE 0 END) as count_opes_calidad'),
                    DB::raw('SUM(CASE WHEN estado_despacho IN (1, 3) THEN 1 ELSE 0 END) as count_opes_despacho'),
                    DB::raw('SUM(CASE WHEN estado_silicona IN (1, 3) THEN 1 ELSE 0 END) as count_opes_silicona')
                )
                ->whereNotNull('orden_produccion')
                ->groupBy('id_item_radicado');

            $controlPinturaResumen = DB::table('control_pintura_lines')
                ->join('control_pintura', 'control_pintura_lines.id_control_pintura', '=', 'control_pintura.id')
                ->select(
                    'id_radicado',
                    DB::raw("
                        CASE
                            WHEN COUNT(*) = 0 THEN NULL
                            WHEN SUM(
                                CASE
                                    WHEN estado_recibe_pintura = 2
                                        AND estado_pintura = 2
                                        AND estado_almacen = 2
                                    THEN 1
                                    ELSE 0
                                END
                            ) = COUNT(*) THEN 2
                            ELSE 1
                        END as estado_pintura
                    ")
                )
                ->where('control_pintura.estado', '<>', 0)
                ->groupBy('id_radicado');

            $itemsRadicado = DB::table('radicaciones_items')
                ->leftJoin('contratos_lines', 'radicaciones_items.idItemContrato', '=', 'contratos_lines.id')
                ->leftJoinSub($ordenesProduccionResumen, 'ordenes_resumen', function ($join) {
                    $join->on('radicaciones_items.id', '=', 'ordenes_resumen.id_item_radicado');
                })
                ->leftJoinSub($controlPinturaResumen, 'pintura_resumen', function ($join) {
                    $join->on('radicaciones_items.idRadicacion', '=', 'pintura_resumen.id_radicado');
                })
                ->where('radicaciones_items.idRadicacion', $idRadicado)
                ->select(
                    'radicaciones_items.id',
                    'radicaciones_items.idItemContrato',
                    'radicaciones_items.idRadicacion',
                    'radicaciones_items.saldoM2 as saldoM2Item',
                    'radicaciones_items.saldoCantidad as saldoCantidadItem',
                    'radicaciones_items.valorxM2',
                    'radicaciones_items.valorxCantidad',
                    'radicaciones_items.estadoItem as estadoItemRadicado',
                    'radicaciones_items.estadoFinalizarIngenieria as finalizoTarea',
                    'radicaciones_items.idResponsableOkIngenieria as responsableOkIngenieria',
                    'contratos_lines.campo1',
                    'contratos_lines.campo2',
                    'contratos_lines.campo3',
                    'contratos_lines.campo4',
                    'contratos_lines.campo5',
                    'contratos_lines.campo6',
                    'contratos_lines.campo7',
                    'contratos_lines.campo8',
                    'contratos_lines.campo9',
                    'contratos_lines.campo10',
                    'contratos_lines.campo11',
                    'contratos_lines.campo12',
                    'contratos_lines.campo13',
                    'contratos_lines.campo14',
                    'contratos_lines.campo15',
                    'contratos_lines.campo16',
                    'contratos_lines.campo17',
                    'contratos_lines.campo18',
                    'contratos_lines.campo19',
                    'contratos_lines.campo20',
                    'contratos_lines.campo21',
                    'contratos_lines.campo22',
                    'contratos_lines.campo23',
                    'contratos_lines.campo24',
                    'contratos_lines.campo25',
                    'contratos_lines.campo26',
                    'contratos_lines.campo27',
                    'contratos_lines.campo28',
                    'contratos_lines.idContrato',
                    'contratos_lines.revisado',
                    'contratos_lines.separado',
                    'contratos_lines.idLinea',
                    'contratos_lines.color',
                    'contratos_lines.saldoM2',
                    'contratos_lines.linea_7',
                    'contratos_lines.linea_8',
                    'contratos_lines.saldoCantidad',
                    'contratos_lines.tipoLiquidacion',
                    'contratos_lines.tipo_estructura',
                    'contratos_lines.radicacion_metro_cuadrado',
                    'contratos_lines.formato_cotizacion as formato_cotizacion',
                    'contratos_lines.estado as estadoContratosLines',
                    'contratos_lines.porcentaje_descuento',
                    DB::raw('COALESCE(ordenes_resumen.total_ordenes_item, 0) as total_ordenes_item'),
                    'ordenes_resumen.estado_corte',
                    'ordenes_resumen.estado_troquelado',
                    'ordenes_resumen.estado_ensamble',
                    'ordenes_resumen.estado_calidad',
                    'ordenes_resumen.estado_despacho',
                    'ordenes_resumen.estado_silicona',
                    'pintura_resumen.estado_pintura',
                    DB::raw('COALESCE(ordenes_resumen.count_opes_corte, 0) as count_opes_corte'),
                    DB::raw('COALESCE(ordenes_resumen.count_opes_troquelado, 0) as count_opes_troquelado'),
                    DB::raw('COALESCE(ordenes_resumen.count_opes_ensamble, 0) as count_opes_ensamble'),
                    DB::raw('COALESCE(ordenes_resumen.count_opes_calidad, 0) as count_opes_calidad'),
                    DB::raw('COALESCE(ordenes_resumen.count_opes_despacho, 0) as count_opes_despacho'),
                    DB::raw('COALESCE(ordenes_resumen.count_opes_silicona, 0) as count_opes_silicona'),
                    DB::raw('(SELECT COUNT(*) FROM radicaciones_items as ri WHERE ri.idItemContrato = radicaciones_items.idItemContrato) as vecesItemRadicado')
                )
                // ->orderBy('radicaciones_items.estadoItem', 'desc')
                ->orderByRaw('contratos_lines.campo2 + 0 asc')
                ->get();
                // dd($itemsRadicado);

            // <!-- dd($itemsRadicado); -->
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"se realizó  la consulta","Tipo"=>"success","itemsRadicado"=>$itemsRadicado]; 
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","itemsRadicado"=>$itemsRadicado]; 
            dd($e);
        }
        return json_encode($mensaje);
    }
    public function EliminarItemRadicado() {
        $datos = json_decode($_POST['data']);
        $idItem = $datos -> idItem;
        $idRadicado = $datos -> idRadicado;
        try {
            //PRIMERO SE ELIMINAN LOS DETALLES RELACIONADOS A ESTE ITEM (Lin 649 a Lin 671)
            radicaciones_items_detalles::where('idItemRadicacion', $idItem)->delete();
            // Se buscan todos los detalles asociados al item y se suma la cantidad de los productos y el area, para luego validar con lo contratado.
            // $cantidadProducto = radicaciones_items_detalles::where('idItemRadicacion', $idItem)->sum('cantidad');
            // $areaProducto = radicaciones_items_detalles::where('idItemRadicacion', $idItem)->sum('area');
            $registrosRadicacionesItems = radicaciones_items::where('idItemContrato', $datos -> idItemContrato)->where('estadoItem', 1)->pluck('id');
            // Usar los IDs obtenidos para buscar registros en radicaciones_items_detalles
            $cantidadProducto = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)->where('estado', 1)->sum('cantidad');
            $areaProducto = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)->where('estado', 1)->sum('area');
            $radicacionItem = radicaciones_items::find($idItem);
            if ($radicacionItem) {
                // 2. Buscar el registro en la tabla 'contratos_lines'
                $productoContrato = contratos_lines::find($radicacionItem->idItemContrato);
                if ($productoContrato) {
                    // Al item original se le resta las cantidades del item con las registradas, e ingresarlas en el saldo.
                    $productoContrato -> saldoCantidad =  $productoContrato -> cantidadOriginal - $cantidadProducto;
                    $productoContrato -> saldoM2 = $productoContrato -> areaOriginal - $areaProducto;
                    $productoContrato -> save();
                    $productoContrato -> get();
                    $saldoCantidad = $productoContrato -> saldoCantidad;
                    $saldoArea = $productoContrato -> saldoM2;
                }
            }
            // FIN DE ELIMINACION DETALLES
            //SE ELIMINA EL ITEM PRINCIPAL
            // Busca el registro que coincide con los valores proporcionados y lo elimina
            DB::table('radicaciones_items')
                ->where('id', $idItem)
                ->delete();
            $valorRadicadoxM2 = radicaciones_items::where('idRadicacion', $idRadicado)->where('estadoItem', 1)->sum('valorxM2');
            $valorRadicadoxCantidad = radicaciones_items::where('idRadicacion', $idRadicado)->where('estadoItem', 1)->sum('valorxCantidad');
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se elimino el registro de manera correcta","Tipo"=>"success", "valorRadicadoxM2" => $valorRadicadoxM2, "valorRadicadoxCantidad" => $valorRadicadoxCantidad]; 
        } catch (\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se elimino el registro de manera correcta","Tipo"=>"error"];
            dd($e);
        }
        return json_encode($mensaje);
    }
    public function ActualizarVidrios() {
        $datos = json_decode($_POST['data']);
        $idRadicado = $datos -> idRadicado;
        $idItem = $datos -> idItem;
        $reg_vidrio = $datos -> vidrios;
        $vidrios = implode(", ", $reg_vidrio);
        try {
            $vidrio = vidrios_radicados::where('id_radicado', $idRadicado)
                        ->where('id_item', $idItem)
                        ->first();
            if ($vidrio) {
                // Si se encuentra el registro, actualizar
                $vidrio->descripcion = $vidrios; // Suponiendo que $array_vidrios es un array y quieres guardar como JSON
                $vidrio->save();
            } else {
                // Si no se encuentra el registro, crear uno nuevo
                $nuevoVidrio = new vidrios_radicados();
                $nuevoVidrio->id_radicado = $idRadicado;
                $nuevoVidrio->id_item = $idItem;
                $nuevoVidrio->descripcion = $vidrios; // Suponiendo que $array_vidrios es un array y quieres guardar como JSON
                $nuevoVidrio->save();
            }
            // dd($vidrio);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"];
            dd($e);
        }
        return json_encode($mensaje);
    }
    public function ListarVidriosItems() {
        $datos=json_decode($_POST['data']);
        $idRadicado = $datos -> idRadicado;
        $idItem = $datos -> idItem;
        try {
            $record = DB::table('vidrios_radicados')
                        ->where('id_radicado', '=', $idRadicado)
                        ->where('id_item', '=', $idItem)
                        ->first();
            if ($record) {
                $vidrios = $record -> descripcion;
            } else {
                $vidrios = [];
            }
            // dd($vidrios);
            // $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"];
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success", "VidriosSeleccionados" => $vidrios];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"];
            // dd($e);
        }
        return json_encode($mensaje);
    }
    public function ListarAccesoriosRadicado() {
        $datos=json_decode($_POST['data']); 
        $accesoriosRadicados="";
        try { 
            $idRadicado=$datos->idRadicado;
            $accesoriosRadicados = DB::table('accesorios_radicaciones')->distinct()
                ->selectRaw('accesorios_radicaciones.*,accesorios.descripcion as descripcionSAP, accesorios.referencia')
                // ->select('accesorios_radicaciones.id as id', 'accesorios.descripcion as descripcionSAP', 'accesorios.referencia', 'accesorios_radicaciones.descripcion', 'accesorios_radicaciones.cantidad')
                ->where('accesorios_radicaciones.idRadicacion', '=', $idRadicado)
                ->leftjoin('accesorios', 'accesorios_radicaciones.referencia', '=', 'accesorios.id')
                ->get();
                // dd($accesoriosRadicados);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"se realizó  la consulta","Tipo"=>"success","accesoriosRadicados"=>$accesoriosRadicados];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","accesoriosRadicados"=>$accesoriosRadicados];
            // dd($e);
        }
        return json_encode($mensaje); 
    }
    public function ListarPerfilesRadicado() {
        $datos=json_decode($_POST['data']);
        $perfilesRadicados="";
        try {
            $idRadicado=$datos->idRadicado;
            // $perfilesRadicados = DB::table('perfiles_radicaciones')
            //     ->where('idRadicacion', '=', $idRadicado)
            //     ->join('perfiles', 'perfiles_radicaciones.referencia', '=', 'perfiles.id')
            //     ->get();
            $perfilesRadicados = DB::table('perfiles_radicaciones')
                ->selectRaw('perfiles_radicaciones.*,perfiles.descripcion,perfiles.referencia,perfiles_radicaciones.cantidad')
                ->where('perfiles_radicaciones.idRadicacion', '=', $idRadicado)
                ->join('perfiles', 'perfiles_radicaciones.referencia', '=', 'perfiles.id')
                ->get();
                // dd($perfilesRadicados);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"se realizó  la consulta","Tipo"=>"success","perfilesRadicados"=>$perfilesRadicados];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","perfilesRadicados"=>$perfilesRadicados];
        }
        return json_encode($mensaje);
    }
    public function ListarVidriosPanelesRadicado() {
        $datos=json_decode($_POST['data']); 
        $VidriosPanelesRadicados=[];
        try {
            $idRadicado=$datos->idRadicado;
            switch ($datos->tipo_opcion) {
                case '1':
                $VidriosPanelesRadicados=DB::table('vidrios_paneles_radicaciones')
                                        ->selectRaw('vidrios_paneles_radicaciones.*')
                                        ->where('idRadicacion','=',$idRadicado)
                                        // ->where('tipo_opcion','=',$datos->tipo_opcion)
                                        // ->where('tipo_opcion','=',1)
                                        ->whereRaw('(tipo_opcion ='.$datos->tipo_opcion.' or tipo_opcion = null )')
                                        // ->join('cristales', 'vidrios_paneles_radicaciones.id_referencia_vidrio_panel', '=', 'cristales.id')
                                        ->get();
                break;
                case '2':
                $VidriosPanelesRadicados=DB::table('vidrios_paneles_radicaciones')
                                        ->selectRaw('vidrios_paneles_radicaciones.*')
                                        ->where('idRadicacion','=',$idRadicado)
                                        // ->where('tipo_opcion','=',$datos->tipo_opcion)
                                        // ->where('tipo_opcion','=',2)
                                        ->whereRaw('(tipo_opcion ='.$datos->tipo_opcion.' or tipo_opcion = null )')
                                        // ->join('cristales', 'vidrios_paneles_radicaciones.id_referencia_vidrio_panel', '=', 'cristales.id')
                                        ->get();
                // dd($VidriosPanelesRadicados);
                break;
                default:
                $VidriosPanelesRadicados=DB::table('vidrios_paneles_radicaciones')
                                        ->selectRaw('vidrios_paneles_radicaciones.*')
                                        ->where('idRadicacion','=',$idRadicado)
                                        // ->join('cristales', 'vidrios_paneles_radicaciones.id_referencia_vidrio_panel', '=', 'cristales.id')
                                        ->get();
                break;
            }
            if (count($VidriosPanelesRadicados)== 0) {
                $VidriosPanelesRadicados=DB::table('vidrios_paneles_radicaciones')
                                        ->selectRaw('vidrios_paneles_radicaciones.*')
                                        ->where('idRadicacion','=',$idRadicado)
                                        ->whereRaw('(tipo_opcion ="'.$datos->tipo_opcion.'" or tipo_opcion = null )')
                                        // ->join('cristales', 'vidrios_paneles_radicaciones.id_referencia_vidrio_panel', '=', 'cristales.id')
                                        ->get();
            }
            // $accesoriosRadicados = DB::table('accesorios_radicaciones')
            //     ->select('accesorios_radicaciones.id as id', 'accesorios.descripcion as descripcionSAP', 'accesorios.referencia', 'accesorios_radicaciones.descripcion', 'accesorios_radicaciones.cantidad')
            //     ->where('accesorios_radicaciones.idRadicacion', '=', $idRadicado)
            //     ->join('accesorios', 'accesorios_radicaciones.referencia', '=', 'accesorios.id')
            //     ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"se realizó  la consulta","Tipo"=>"success","VidriosPanelesRadicados"=>$VidriosPanelesRadicados]; 
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","VidriosPanelesRadicados"=>$VidriosPanelesRadicados]; 
            //  dd($e);
        }
        return json_encode($mensaje); 
    }
    public function CrearAccesorioRadicado(Request $request) {
        // $datos=json_decode($_POST['data']);
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        $string = $request->data;
        $datos = json_decode($string);
        try {
            $fecha=date('Y-m-d');
            $accesorios = accesorios::find($datos->referencia);
            if ($accesorios) {
                $datos->descripcion= $accesorios->descripcion;
            }
            $registroAccesorio=accesorios_radicaciones::create([
                'referencia'=>$datos->referencia,
                'fechaCrea'=>$fecha,
                'descripcion'=>$datos->descripcion,
                'cantidad'=>$datos->cantidad,
                'observaciones'=>$datos->observaciones,
                'idRadicacion'=>$datos->idRadicacion, 
                'totalPlanos'=>$datos->totalPlanos
            ]);
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $nombreCompletoArchivo = $file->getClientOriginalName();
                    $nombreArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                    $nombreArchivo= $this->limpiarNombreArchivo($nombreArchivo);
                    $extension = $file->getClientOriginalExtension();
                    $tamañoEnBytes = $file->getSize();
                    $tamañoEnMegas = $tamañoEnBytes / 1048576;
                    $nombreAlmacenado = str_replace(' ', '_', $nombreArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                    // Almacenar en el sistema de archivos (puedes cambiar 'documentos' por tu directorio deseado)
                    $file->storeAs('documentos', $nombreAlmacenado);
                    $parteUrl = $hostWithProtocol . '/storage/documentos/';
                    $fecha = date('Y-m-d');
                    if (!isset($datos->nombre)) {
                        $datos->nombre = $nombreArchivo;
                    }
                    $registroAdjunto=radicaciones_adjuntos::create([
                        'nombre' => $nombreArchivo,
                        'url' => $parteUrl . $nombreAlmacenado,
                        'extension' => strtolower($extension),
                        'idRadicacion' => $datos->idRadicacion,
                        'fechaVigencia' => $fecha,
                        'tamanomb' => round($tamañoEnMegas, 2),
                        'tipoDocumento' => 5
                    ]);
                    accesorios_radicados_adjuntos::create([
                        'id_accesorio' =>   $registroAccesorio->id,
                        'id_radicado' => $datos->idRadicacion,
                        'id_adjunto' => $registroAdjunto->id,                      
                    ]);
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó de manera correcta","Tipo"=>"success"]; 
        } catch(\Exception $e) {
            //  dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function MostrarAccesorioRadicado() {
        $datos=json_decode($_POST['data']);
        $accesorio="";
        try {
            $id=$datos->id;
            $accesorio=accesorios_radicaciones::find($id);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"se realizó  la consulta","Tipo"=>"success","accesorio"=>$accesorio];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","accesorio"=>$accesorio];
        }
        return json_encode($mensaje); 
    }
    public function ActualizarAccesorioRadicado(Request $request) {
        // $datos=json_decode($_POST['data']);
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        $string = $request->data;
        $datos = json_decode($string);
        try {
            $accesorios = accesorios::find($datos->referencia);
            if ($accesorios) {
                $datos->descripcion= $accesorios->descripcion;
            }
            $id=$datos->id;
            $registro=accesorios_radicaciones::find($id);
            $registro->referencia=$datos->referencia;
            $registro->descripcion=$datos->descripcion;
            $registro->cantidad=$datos->cantidad;
            $registro->observaciones=$datos->observaciones;
            $registro->totalPlanos=$datos->totalPlanos ;
            $registro->save();
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $nombreCompletoArchivo = $file->getClientOriginalName();
                    $nombreArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                    $nombreArchivo= $this->limpiarNombreArchivo($nombreArchivo);
                    $extension = $file->getClientOriginalExtension();
                    $tamañoEnBytes = $file->getSize();
                    $tamañoEnMegas = $tamañoEnBytes / 1048576;
                    $nombreAlmacenado = str_replace(' ', '_', $nombreArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                    // Almacenar en el sistema de archivos (puedes cambiar 'documentos' por tu directorio deseado)
                    $file->storeAs('documentos', $nombreAlmacenado);
                    $parteUrl = $hostWithProtocol . '/storage/documentos/';
                    $fecha = date('Y-m-d');
                    if (!isset($datos->nombre)) {
                        $datos->nombre = $nombreArchivo;
                    }
                    $registroAdjunto=radicaciones_adjuntos::create([
                        'nombre' => $nombreArchivo,
                        'url' => $parteUrl . $nombreAlmacenado,
                        'extension' => strtolower($extension),
                        'idRadicacion' => $datos->idRadicacion,
                        'fechaVigencia' => $fecha,
                        'tamanomb' => round($tamañoEnMegas, 2),
                        'tipoDocumento' => 3
                    ]);
                    accesorios_radicados_adjuntos::create([
                        'id_accesorio' =>   $id,
                        'id_radicado' => $datos->idRadicacion,
                        'id_adjunto' => $registroAdjunto->id,                      
                    ]);
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje); 
    }
    public function EliminarAccesorioRadicado() {
        $datos=json_decode($_POST['data']);
        try {
            $id=$datos->id;
            $registro=accesorios_radicaciones::find($id);
            $registro->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function CrearPerfilRadicado(Request $request) {
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        // $datos=json_decode($_POST['data']);
        $string = $request->data;
        $datos = json_decode($string);
        try {
            $fecha=date('Y-m-d');
            $registroAcabado=DB::table('acabados')
                            ->where('id','=',$datos->idAcabado)
                            ->first();
            if ($registroAcabado) {
                $datos->acabado=$registroAcabado->tratamiento_fppro	;
            }
            $perfiles = perfiles::find($datos->referencia);
            if ($perfiles) {
                $datos->descripcion=$perfiles->descripcion;
            }
            $registroPerfil=perfiles_radicaciones::create([
                'referencia'=>$datos->referencia,
                'fechaCrea'=>$fecha,
                'descripcion'=>$datos->descripcion,
                'acabado'=>$datos->acabado,
                'longitud'=>$datos->longitud,
                'cantidad'=>$datos->cantidad,
                'planos'=>$datos->planos,
                'observaciones'=>$datos->observaciones,
                'idRadicacion'=> $datos->idRadicacion, 
                'idAcabado'=> $datos->idAcabado 
            ]);
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $nombreCompletoArchivo = $file->getClientOriginalName();
                    $nombreArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                    $nombreArchivo= $this->limpiarNombreArchivo($nombreArchivo);
                    $extension = $file->getClientOriginalExtension();
                    $tamañoEnBytes = $file->getSize();
                    $tamañoEnMegas = $tamañoEnBytes / 1048576;
                    $nombreAlmacenado = str_replace(' ', '_', $nombreArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                    // Almacenar en el sistema de archivos (puedes cambiar 'documentos' por tu directorio deseado)
                    $file->storeAs('documentos', $nombreAlmacenado);
                    $parteUrl = $hostWithProtocol . '/storage/documentos/';
                    $fecha = date('Y-m-d');
                    if (!isset($datos->nombre)) {
                        $datos->nombre = $nombreArchivo;
                    }
                    $registroAdjunto=radicaciones_adjuntos::create([
                        'nombre' => $nombreArchivo,
                        'url' => $parteUrl . $nombreAlmacenado,
                        'extension' => strtolower($extension),
                        'idRadicacion' => $datos->idRadicacion,
                        'fechaVigencia' => $fecha,
                        'tamanomb' => round($tamañoEnMegas, 2),
                        'tipoDocumento' => 6
                    ]);
                    perfiles_radicaciones_adjuntos::create([
                        'id_perfil' =>   $registroPerfil->id,
                        'id_radicacion' => $datos->idRadicacion,
                        'id_adjunto' => $registroAdjunto->id,                      
                    ]);
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarPerfilRadicado() {
        $datos=json_decode($_POST['data']);
        $perfil="";
        try {
            $id=$datos->id;
            $perfil=perfiles_radicaciones::find($id);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"se realizó  la consulta","Tipo"=>"success","perfil"=>$perfil];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","perfil"=>$perfil];
        }
        return json_encode($mensaje);
    }
    public function ActualizarPerfilRadicado(Request $request) {
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        // $datos=json_decode($_POST['data']);
        $string = $request->data;
        $datos = json_decode($string);
        try {
            $registroAcabado=DB::table('acabados')
            ->where('id','=',$datos->idAcabado)
            ->first();
            if ($registroAcabado) {
            $datos->acabado=$registroAcabado->tratamiento_fppro	;
            }
            $perfiles = perfiles::find($datos->referencia);
            if ($perfiles) {
                $datos->descripcion=$perfiles->descripcion;
            }
            $registro=perfiles_radicaciones::find($datos->id);
            $registro->referencia=$datos->referencia;
            $registro->descripcion=$datos->descripcion;
            $registro->acabado=$datos->acabado;
            $registro->longitud=$datos->longitud;
            $registro->cantidad=$datos->cantidad;
            $registro->planos=$datos->planos;
            $registro->observaciones=$datos->observaciones;
            $registro->idAcabado= $datos->idAcabado;
            $registro->save();
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $nombreCompletoArchivo = $file->getClientOriginalName();
                    $nombreArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                    $nombreArchivo= $this->limpiarNombreArchivo($nombreArchivo);
                    $extension = $file->getClientOriginalExtension();
                    $tamañoEnBytes = $file->getSize();
                    $tamañoEnMegas = $tamañoEnBytes / 1048576;
                    $nombreAlmacenado = str_replace(' ', '_', $nombreArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                    // Almacenar en el sistema de archivos (puedes cambiar 'documentos' por tu directorio deseado)
                    $file->storeAs('documentos', $nombreAlmacenado);
                    $parteUrl = $hostWithProtocol . '/storage/documentos/';
                    $fecha = date('Y-m-d');
                    if (!isset($datos->nombre)) {
                        $datos->nombre = $nombreArchivo;
                    }
                    $registroAdjunto=radicaciones_adjuntos::create([
                        'nombre' => $nombreArchivo,
                        'url' => $parteUrl . $nombreAlmacenado,
                        'extension' => strtolower($extension),
                        'idRadicacion' => $datos->idRadicacion,
                        'fechaVigencia' => $fecha,
                        'tamanomb' => round($tamañoEnMegas, 2),
                        'tipoDocumento' => 6
                    ]);
                    perfiles_radicaciones_adjuntos::create([
                        'id_perfil' =>  $datos->id,
                        'id_radicacion' => $datos->idRadicacion,
                        'id_adjunto' => $registroAdjunto->id,                      
                    ]);
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            //  dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function EliminarPerfilRadicado() {
        $datos=json_decode($_POST['data']);
        try {
            $id=$datos->id;
            $registro=perfiles_radicaciones::find($id);
            $registro->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            // dd($e);
        }
        return json_encode($mensaje);
    }
    public function CrearVidriosPaneleRadicado(Request $request) {
        // $datos=json_decode($_POST['data']);
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        $string = $request->data;
        $datos = json_decode($string);
        try {
            // dd($datos);
            $fecha=date('Y-m-d');
            $codigo=$datos->referencia;
            switch ($datos->tipo_opcion) {
                case '1':
                    $datos->tipo_opcion='1';
                    $row=maestras_referencias_contratos_vidrios::where('id','=',$datos->referencia)->first();
                    if ($row) {
                        $codigo=$row->descripcion;
                    }
                break;
                case '2':
                    $datos->tipo_opcion='2';
                break;
            }
            if($datos->tipo_opcion==1){
                $id_maestra_referencia_contrato_vidrio=$datos->referencia; 
            }else{
                $id_maestra_referencia_contrato_vidrio=null; 
            }
            $registro=vidrios_paneles_radicaciones::create([
                'codigo'=>$codigo,
                // 'id_referencia_vidrio_panel' => $datos -> idReferencia,
                'fechaCrea'=>$fecha,
                'tratamiento'=>$datos->tratamiento,
                'descripcion'=>$codigo,
                'cantidad'=>$datos->cantidad,
                'ancho'=>$datos->ancho,
                'alto'=>$datos->alto,
                'tipoBordes'=>$datos->tipoBordes,
                'planos'=>$datos->planos,
                'per'=>$datos->per,
                'boq'=>$datos->boq,
                'observaciones'=>$datos->observaciones,    
                'idRadicacion'=>$datos->idRadicacion, 
                'tipo_opcion'=>$datos->tipo_opcion, 
                'id_maestra_referencia_contrato_vidrio'=>$id_maestra_referencia_contrato_vidrio, 
            ]);
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $nombreCompletoArchivo = $file->getClientOriginalName();
                    $nombreArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                    $nombreArchivo= $this->limpiarNombreArchivo($nombreArchivo);
                    $extension = $file->getClientOriginalExtension();
                    $tamañoEnBytes = $file->getSize();
                    $tamañoEnMegas = $tamañoEnBytes / 1048576;
                    $nombreAlmacenado = str_replace(' ', '_', $nombreArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                    // Almacenar en el sistema de archivos (puedes cambiar 'documentos' por tu directorio deseado)
                    $file->storeAs('documentos', $nombreAlmacenado);
                    $parteUrl = $hostWithProtocol . '/storage/documentos/';
                    $fecha = date('Y-m-d');
                    if (!isset($datos->nombre)) {
                        $datos->nombre = $nombreArchivo;
                    }
                    $tipoDocumento=5;
                    if ($datos->tipo_opcion=='1') {
                        $tipoDocumento=7;
                    }else if ($datos->tipo_opcion=='2') {
                        $tipoDocumento=8;
                    }else{
                        $tipoDocumento=5;
                    }
                    $registroAdjunto=radicaciones_adjuntos::create([
                        'nombre' => $nombreArchivo,
                        'url' => $parteUrl . $nombreAlmacenado,
                        'extension' => strtolower($extension),
                        'idRadicacion' => $datos->idRadicacion,
                        'fechaVigencia' => $fecha,
                        'tamanomb' => round($tamañoEnMegas, 2),
                        'tipoDocumento' => $tipoDocumento
                    ]);
                    if ($datos->tipo_opcion=='1') {
                        vidrios_radicaciones_adjuntos::create([
                            'id_vidrio' =>   $registro->id,
                            'id_radicado' => $datos->idRadicacion,
                            'id_adjunto' => $registroAdjunto->id,                      
                        ]);
                    }else if($datos->tipo_opcion=='2'){
                        paneles_radicaciones_adjuntos::create([
                            'id_panel' =>   $registro->id,
                            'id_radicado' => $datos->idRadicacion,
                            'id_adjunto' => $registroAdjunto->id,                      
                        ]);
                    }
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"se realizó  la consulta","Tipo"=>"success"];
        } catch(\Exception $e) {
            // dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje); 
    }
    public function MostrarVidriosPaneleRadicado() {
        $datos=json_decode($_POST['data']);
        $vidrio="";
        try {
            $id=$datos->id;
            $vidrio=vidrios_paneles_radicaciones::find($id);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"se realizó  la consulta","Tipo"=>"success","vidrio"=>$vidrio];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","vidrio"=>$vidrio];
        }
        return json_encode($mensaje); 
    }
    public function ActualizarVidriosPaneleRadicado(Request $request) {
        // $datos=json_decode($_POST['data']);
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        $string = $request->data;
        $datos = json_decode($string);
        try {
            $codigo=$datos->referencia;
            if($datos->tipo_opcion==1){
                $row=maestras_referencias_contratos_vidrios::where('id','=',$datos->referencia)->first();
                if ($row) {
                    $codigo=$row->descripcion;
                }
            }
            $id=$datos->id;
            $registro=vidrios_paneles_radicaciones::find($id);
            $registro->codigo=$codigo;
            // $registro->codigo=$datos->referencia;
            $registro->tratamiento=$datos->tratamiento;
            $registro->descripcion=$codigo;
            $registro->cantidad=$datos->cantidad;
            $registro->ancho=$datos->ancho;
            $registro->alto=$datos->alto;
            $registro->tipoBordes=$datos->tipoBordes;
            $registro->planos=$datos->planos;
            $registro->per=$datos->per;
            $registro->boq=$datos->boq;
            $registro->observaciones=$datos->observaciones;  
            $registro->tipo_opcion=$datos->tipo_opcion; 
            if($datos->tipo_opcion==1){
                $registro->id_maestra_referencia_contrato_vidrio=$datos->referencia; 
            }
            $registro->save();
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $nombreCompletoArchivo = $file->getClientOriginalName();
                    $nombreArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                    $nombreArchivo= $this->limpiarNombreArchivo($nombreArchivo);
                    $extension = $file->getClientOriginalExtension();
                    $tamañoEnBytes = $file->getSize();
                    $tamañoEnMegas = $tamañoEnBytes / 1048576;
                    $nombreAlmacenado = str_replace(' ', '_', $nombreArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                    // Almacenar en el sistema de archivos (puedes cambiar 'documentos' por tu directorio deseado)
                    $file->storeAs('documentos', $nombreAlmacenado);
                    $parteUrl = $hostWithProtocol . '/storage/documentos/';
                    $fecha = date('Y-m-d');
                    if (!isset($datos->nombre)) {
                        $datos->nombre = $nombreArchivo;
                    }
                    $tipoDocumento=5;
                    if ($datos->tipo_opcion == '1') {
                        $tipoDocumento=7;
                    } else if ($datos->tipo_opcion == '2') {
                        $tipoDocumento=8;
                    } else {
                        $tipoDocumento=5;
                    }
                    $registroAdjunto=radicaciones_adjuntos::create([
                        'nombre' => $nombreArchivo,
                        'url' => $parteUrl . $nombreAlmacenado,
                        'extension' => strtolower($extension),
                        'idRadicacion' => $datos->idRadicacion,
                        'fechaVigencia' => $fecha,
                        'tamanomb' => round($tamañoEnMegas, 2),
                        'tipoDocumento' => $tipoDocumento
                    ]);
                    if ($datos->tipo_opcion=='1') {
                        vidrios_radicaciones_adjuntos::create([
                            'id_vidrio' =>   $id,
                            'id_radicado' => $datos->idRadicacion,
                            'id_adjunto' => $registroAdjunto->id,                      
                        ]);
                    }else if($datos->tipo_opcion=='2'){
                        paneles_radicaciones_adjuntos::create([
                            'id_panel' =>   $id,
                            'id_radicado' => $datos->idRadicacion,
                            'id_adjunto' => $registroAdjunto->id,                      
                        ]);
                    }
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se Actualizó de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje); 
    }
    public function EliminarVidriosPaneleRadicado() {
        $datos=json_decode($_POST['data']);
        try {
            $id=$datos->id;
            $registro=vidrios_paneles_radicaciones::find($id);
            $registro->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($e);
        }
        return json_encode($mensaje);
    }
    public function ListarSeguimientos() {
        $datos = json_decode($_POST['data']);
        $id = $datos -> id;
        $seguimientos = "";
        try {
            // $seguimientos = DB::table('seguimientos_radicados')
            //     ->join('users', 'seguimientos_radicados.usuarioCrea', '=', 'users.id')
            //     ->where('seguimientos_radicados.idRadicado', $id)
            //     ->select('seguimientos_radicados.*', 'users.name')
            //     ->get();
            $seguimientos=DB::table('seguimientos_radicados') 
                ->selectRaw("seguimientos_radicados.*, us1.name as name ,us2.name as responsable ")
                ->leftJoin('users as us1', 'us1.id', '=', 'seguimientos_radicados.usuarioCrea')
                ->leftJoin('users as us2', 'us2.id', '=', 'seguimientos_radicados.idResponsable')
                ->where('seguimientos_radicados.idRadicado','=',$id)
                ->get();
            // dd($seguimientos);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se listaron los seguimientos de forma correcta", "Tipo" => "success", "seguimientos" => $seguimientos];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte al administrador del sistema.", "Tipo" => "error", "seguimientos" => $seguimientos];
            // dd($th); 
        }
        return json_encode($mensaje);
    }
    public function GuardarSeguimientoRadicado(Request $request) {
        // $datos=json_decode($_POST['data']);
        $request = Request::capture(); // Captura la instancia de la solicitud actual
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
        $string = $request->data;
        $datos = json_decode($string);
        // dd($datos);
        try {
        $IdUsuarioCrea = Auth::user()->id;
        $nombreCrea = Auth::user()->name;
        $fecha = date("Y-m-d");
        if($datos->tipoSeguimiento==1){
            $datos->idResponsable=$IdUsuarioCrea;
        }
        // $registroSeguimiento=seguimientos_contratos::create([
        //     'descripcion'=>$datos->descripcion,
        //     'idResponsable'=>$datos->idResponsable,
        //     'idUsuarioCrea'=>$IdUsuarioCrea,
        //     'fechaCrea'=>$fecha,
        //     'tipoSeguimiento'=>$datos->tipoSeguimiento,
        //     'idContrato'=>$datos->idContrato,
        //     'idCliente'=>$datos->idCliente,
        //     'nombreCliente'=>$datos->nombreCliente,
        //     'paraCliente'=>$datos->paraCliente,
        //     'respondio' => 0
        // ]);
        $registroSeguimiento = seguimientos_radicados::create([
            'descripcion' => $datos -> descripcion,
            'usuarioCrea' => $IdUsuarioCrea,
            'fechaCrea' => $fecha,
            'idRadicado' => $datos -> idRadicado,
            'tipoSeguimiento' => $datos -> tipoSeguimiento,
            'idResponsable' => $datos -> idResponsable,
            'respondio' => 0
        ]);
        $idSeguimiento = $registroSeguimiento -> id;
        $seguimiento = DB::table('seguimientos_radicados')
        ->where('id', $idSeguimiento )
        // ->where('respondio', 0)
        ->get();
        // exists
        if ($seguimiento) {
            DB::table('seguimientos_radicados')
                ->where('id', $idSeguimiento)
                ->update([
                    'respondio' => 1
                ]);
        }
        // dd($seguimiento);
        $idRadicado=$seguimiento[0]->idRadicado;
        $radicado=DB::table('radicaciones')
                ->where('id','=', $idRadicado)
                ->first();
        $idContrato=$radicado->idContrato;
        $codigoContrato=$radicado->consecutivo;
        $arrayCorreosContratos=[];
        $comentario=$datos->descripcion; 
        $usuarioCrea=Auth::user()->email;
        array_push($arrayCorreosContratos,$usuarioCrea);
        $correosMiembros=DB::table('seguimientos_radicados')
                        ->selectRaw('users.email ,us2.email as emailResponsable')
                        ->Leftjoin('users', 'users.id', '=', 'seguimientos_radicados.usuarioCrea')
                        ->Leftjoin('users as us2', 'us2.id', '=', 'seguimientos_radicados.idResponsable')
                        ->where('seguimientos_radicados.id','=', $idSeguimiento)
                        ->get();
        if (count($correosMiembros) > 0) {
            for ($i=0; $i < count($correosMiembros) ; $i++) {
                array_push($arrayCorreosContratos,$correosMiembros[$i]->email);
                if ($correosMiembros[$i]->emailResponsable != null) {                  
                    array_push($arrayCorreosContratos,$correosMiembros[$i]->emailResponsable);
                }
            }
        }
        if ($request->hasFile('fileDato')) {
            $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
            //cargar archivo a amazon s3
            $file = $request->file('fileDato');
            // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
            $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
            $nombreDelArchivo= $this->limpiarNombreArchivo($nombreDelArchivo);
            $extension = $request->file('fileDato')->getClientOriginalExtension();
            $tamañoEnBytes = $file->getSize();
            $tamañoEnMegas = $tamañoEnBytes / 1048576;
            $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
            $path = $request->file('fileDato')->storeAs('documentos', $compPic1);
            $parteUrl= $hostWithProtocol.'/storage/documentos/';
            if (!isset($datos->fecha)) {
                $datos->fecha=null;
            }
            seguimientos_radicados_adjuntos::create([
                'nombre'=>$nombreDelArchivo,
                'url'=> $parteUrl.$compPic1,
                'extension'=>strtolower($extension),
                'tamanomb'=>round($tamañoEnMegas, 2),
                'idSeguimiento'=> $idSeguimiento
            ]);
        }
        $informacion=DB::table('contratos')
                ->selectRaw("terceros.nombreCompletoBusqueda,obras.nombre")	
                ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                ->where('contratos.id','=',$idContrato)
                ->get();
        if (count($informacion) > 0) {
            $nombreCliente= $informacion[0]->nombreCompletoBusqueda;
            $nombreObra =$informacion[0]->nombre;
        }else{
            $nombreCliente= "";
            $nombreObra ="";
        }
        $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó de manera correctamente ","Tipo"=>"success","arrayCorreosContratos"=>$arrayCorreosContratos,"nombreCrea"=>$nombreCrea,"codigoContrato"=>$codigoContrato,"comentario"=>$comentario];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",
                        "arrayCorreosContratos"=>$arrayCorreosContratos,"nombreCrea"=>$nombreCrea,"codigoContrato"=>$codigoContrato,"comentario"=>$comentario];
        }
        return json_encode($mensaje);
    }
    // public function GuardarRespuestaSeguimientoRadicado(){
    //     $datos = json_decode($_POST['data']);
    //     $IdUsuarioCrea = Auth::user() -> id;
    //     $fecha = date("Y-m-d");
    //     try{
    //         $seguimiento = DB::table('seguimientos_radicados')
    //                 ->where('id', $datos -> id_seguimiento)
    //                 ->where('idResponsable', $IdUsuarioCrea)
    //                 ->where('respondio', 0)
    //                 ->exists();
    //         if ($seguimiento) {
    //             DB::table('seguimientos_radicados')
    //                 ->where('id', $datos -> id_seguimiento)
    //                 ->update([
    //                     'respondio' => 1
    //                 ]);
    //         }
    //         $respuestaSeguimiento = respuestas_seguimientos_radicados::create([
    //             'idSeguimiento' => $datos -> id_seguimiento,
    //             'descripcion' => $datos -> comentario,
    //             'usuarioCrea' => $IdUsuarioCrea,
    //             'fechaCrea' => $fecha,
    //         ]);
    //         $respuestaSeguimiento -> save();
    //         $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success"]; 
    //     }catch(\Exception $e){
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
    //         dd($e);
    //     }
    //     return json_encode($mensaje); 
    // }
    public function GuardarRespuestaSeguimientoRadicado( Request $request) {
        // $datos=json_decode($_POST['data']);
        $request = Request::capture(); // Captura la instancia de la solicitud actual
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
        $string = $request->data;
        $datos = json_decode($string);
        $IdUsuarioCrea = Auth::user() -> id;
        $fecha = date("Y-m-d");
        $correosMiembros="";
        $comentario="";
        $nombreCliente="";
        $nombreObra="";
        $arrayCorreosContratos=[];
        $codigoContrato="";
        try {
            $seguimiento = DB::table('seguimientos_radicados')
                ->where('id', $datos -> id_seguimiento)
                // ->where('respondio', 0)
                ->get();
                // exists
            if ($seguimiento) {
                DB::table('seguimientos_radicados')
                    ->where('id', $datos -> id_seguimiento)
                    ->update([
                        'respondio' => 1
                    ]);
            }
            // dd($seguimiento);
            $idRadicado=$seguimiento[0]->idRadicado;
            $radicado=DB::table('radicaciones')
                    ->where('id','=', $idRadicado)
                    ->first();
            $idContrato=$radicado->idContrato;
            $codigoContrato=$radicado->consecutivo;
            // $respuestaSeguimiento = respuestas_seguimientos::create([
            //     'descripcion' => $datos -> comentario,
            //     'id_seguimiento' => $datos->id_seguimiento,
            //     'idUsuarioCrea'=> $IdUsuarioCrea,
            //     'fechaCrea' => $fecha,
            // ]);
            // // $respuestaSeguimiento -> save();
            $arrayCorreosContratos=[];
            $comentario=$datos->comentario; 
            $usuarioCrea=Auth::user()->email;
            // array_push($arrayCorreosContratos,$usuarioCrea);
            $correosMiembros=DB::table('seguimientos_radicados')
                            ->selectRaw('users.email')
                            ->join('users', 'users.id', '=', 'seguimientos_radicados.usuarioCrea')
                            ->where('seguimientos_radicados.id','=',$datos->id_seguimiento)
                            ->get();
            if (count($correosMiembros) > 0) {               
                for ($i=0; $i < count($correosMiembros) ; $i++) {
                    if ( $usuarioCrea!= $correosMiembros[$i]->email && $correosMiembros[$i]->email !=null && $correosMiembros[$i]->email !="" ) {
                        array_push($arrayCorreosContratos,$correosMiembros[$i]->email);
                    }
                }              
            }
            $respuestaSeguimiento = respuestas_seguimientos_radicados::create([
                'idSeguimiento' => $datos -> id_seguimiento,
                'descripcion' => $datos -> comentario,
                'usuarioCrea' => $IdUsuarioCrea,
                'fechaCrea' => $fecha,
            ]);
            $IdRespuesta = $respuestaSeguimiento->id;
            // $respuestaSeguimiento -> save();
            // $registroS=seguimientos_radicados::find($datos->id_seguimiento);
            // $idContrato=$registroS->idContrato;
            // $pusherController = new pusherController();
            // $accion='seguimiento';
            // $pusherController->pusherMensajeEvent($accion,$idContrato);
            if ($request->hasFile('fileDato')) {
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->limpiarNombreArchivo($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/';
                if (!isset($datos->fecha)) {
                    $datos->fecha=null;
                }
                respuestas_radicados_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'idRespuesta'=> $IdRespuesta
                ]);
            }
            $informacion=DB::table('contratos')
                        ->selectRaw("terceros.nombreCompletoBusqueda,obras.nombre")	
                        ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                        ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                        ->where('contratos.id','=',$idContrato)
                        ->get();
            if (count($informacion) > 0) { 
                $nombreCliente= $informacion[0]->nombreCompletoBusqueda;
                $nombreObra =$informacion[0]->nombre;
            }else{
                $nombreCliente= "";
                $nombreObra ="";
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success",
            "arrayCorreosContratos"=>$arrayCorreosContratos,"comentario"=>$comentario,"nombreTercero"=>$nombreCliente,"nombreObra"=>$nombreObra,"codigoContrato"=>$codigoContrato];
        } catch(\Exception $e) {
            // dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error",
            "arrayCorreosContratos"=>$arrayCorreosContratos,"comentario"=>$comentario,"nombreTercero"=>$nombreCliente,"nombreObra"=>$nombreObra,"codigoContrato"=>$codigoContrato];
        }
        return json_encode($mensaje);
    }
    public function limpiarNombreArchivo($nombre) {
        return (new globalController())->limpiarNombreArchivo($nombre);
    }
    public function quitarAcentos($texto) {
        $acentos = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'ñ' => 'n', 'Ñ' => 'N','#' => ''
        ];
        return strtr($texto, $acentos);
    }
    public function ListarRespuestasSeguimientosRadicado() {
        $datos = json_decode($_POST['data']);
        $respuestasSeguimientos="";
        try {
            $respuestasSeguimientos = DB::table('respuestas_seguimientos_radicados')
                ->select('respuestas_seguimientos_radicados.idSeguimiento', 'respuestas_seguimientos_radicados.descripcion', 'respuestas_seguimientos_radicados.usuarioCrea','respuestas_seguimientos_radicados.fechaCrea' ,'users.name as nombre' )
                ->leftJoin('users', 'respuestas_seguimientos_radicados.usuarioCrea', '=', 'users.id')
                ->where('respuestas_seguimientos_radicados.idSeguimiento', '=', $datos -> id_seguimiento)
                ->get();
            // dd($respuestasSeguimientos);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","respuestasSeguimientos"=>$respuestasSeguimientos] ;
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","respuestasSeguimientos"=>$respuestasSeguimientos];
            // dd($th);
        }
        return json_encode($mensaje);
    }
    public function MarcarFinalizadoCompromisoRadicado() {
        $datos = json_decode($_POST['data']);
        $idSeguimiento = $datos -> idSeguimiento;
        try {
            // Busca el registro en la tabla y actualiza el valor
            DB::table('seguimientos_radicados')
                ->where('id', $idSeguimiento)
                ->where('respondio', 0)
                ->update(['respondio' => 1]);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "La informacion se ha actualizado correctamente", "Tipo" => "success"];
        } catch (\Throwable $th) { 
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal, comuniquese con el administrador del sistema", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    // public function ActualizarRadicadoCompras($idRadicado) {
    //     $timezone='America/Bogota';
    //     date_default_timezone_set($timezone);
    //     // $datos = json_decode($_POST['data']);
    //     $fechaTime = date("Y-m-d H:i:s");
    //     // $idRadicado = $datos->id;
    //     try {
    //         $radicado = DB::table('radicaciones as R')
    //                     ->select([
    //                         'R.idTipo',
    //                         DB::raw('(SELECT COUNT(RA.id) FROM accesorios_radicaciones RA WHERE RA.idRadicacion = R.id) as existeAccesorios'),
    //                         DB::raw('(SELECT COUNT(RP.id) FROM perfiles_radicaciones RP WHERE RP.idRadicacion = R.id) as existePerfiles'),
    //                         DB::raw('(SELECT COUNT(RV1.id) FROM vidrios_paneles_radicaciones RV1 WHERE RV1.idRadicacion = R.id AND RV1.tipo_opcion = "1") as existeVidrios'),
    //                         DB::raw('(SELECT COUNT(RV2.id) FROM vidrios_paneles_radicaciones RV2 WHERE RV2.idRadicacion = R.id AND RV2.tipo_opcion = "2") as existePaneles')
    //                     ])
    //                     ->where('R.id', '=', $idRadicado)
    //                     ->get()
    //                     ->first();
    //         // dd($radicado['existeAccesorios']);
    //         if ($radicado) {
    //             $accesorios = $radicado->existeAccesorios > 0 ? 2 : 0;
    //             $perfiles = $radicado->existePerfiles > 0 ? 2 : 0;
    //             $vidrios = $radicado->existeVidrios > 0 ? 2 : 0;
    //             $paneles = $radicado->existePaneles > 0 ? 2 : 0;
    //             radicaciones_compras::updateOrCreate(
    //                 ['idRadicacion'=>$idRadicado],
    //                 [
    //                 'idRadicacion'=>$idRadicado,
    //                 'has_accesorios'=>$accesorios,
    //                 'has_perfiles'=>$perfiles,
    //                 'has_vidrios'=>$vidrios,
    //                 'has_paneles'=>$paneles,
    //                 'update_at'=>$fechaTime
    //             ]);
    //         }
    //         return true;
    //     } catch (\Throwable $th) {
    //         throw $th;
    //     }
    // }
    public function GenerarOkComercial() {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $datos = json_decode($_POST['data']);
        $fechaTime = date("Y-m-d H:i:s");
        $idRadicado = $datos -> id;
        $fecha = date('Y-m-d');
        $horaActual = date('H:i:s');
        $IdUsuarioCrea = Auth::user()->id;
        try {
            $radicado = radicaciones::find($idRadicado);
            if ($radicado) {
                if ($radicado -> idLinea == 2 || $radicado -> idLinea == 6) {
                }
                $radicado -> estado = 5;
                $radicado -> fecha_ok_comercial = $fecha;
                $radicado -> horaOkComercial = $horaActual;
                $radicado->updated_at=$fechaTime;
                $radicado -> save();
            }
            $confirmaciones = DB::table('radicaciones')
                ->select([
                    DB::raw('DAY(fechaCrea) as diaCrea'),
                    DB::raw('MONTH(fechaCrea) as mesCrea'),
                    DB::raw('DAY(fecha_ok_tecnico) as diaOkTecnico'),
                    DB::raw('MONTH(fecha_ok_tecnico) as mesOkTecnico'),
                    DB::raw('DAY(fecha_ok_ingenieria) as diaOkIngenieria'),
                    DB::raw('MONTH(fecha_ok_ingenieria) as mesOkIngenieria'),
                    DB::raw('DAY(fecha_ok_comercial) as diaOkComercial'),
                    DB::raw('MONTH(fecha_ok_comercial) as mesOkComercial'),
                    DB::raw('DAY(fecha_anulado) as diaAnulado'), 
                    DB::raw('MONTH(fecha_anulado) as mesAnulado'),
                    'horaCrea',
                    'horaOkComercial',
                    'horaOkTecnico',
                    'horaOkIngenieria',
                    'horaAnulado',
                ])
                ->where('id', $idRadicado)
                ->first();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se aprobo el radicado correctamente","Tipo"=>"success", "confirmaciones" => $confirmaciones];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function GenerarOkTecnico() {
        $datos = json_decode($_POST['data']);
        $idRadicado = $datos -> id;
        $fecha = date('Y-m-d');
        $horaActual = date('H:i:s');
        try {
            $radicado = DB::table('radicaciones')
                    ->where('id', $idRadicado)
                    ->where('estado', '5')
                    ->update([
                        'estado'=>'1',
                        'fecha_ok_tecnico'=>$fecha,
                        'horaOkTecnico'=>$horaActual,
                        'enviado'=>$datos->enviado
                    ]);
            if ($radicado) {
                //Si el radicado es enviado a compras se genera el radicado en compras.
                if ($datos -> enviado == 2) {
                    // $controllerCompras = new RadicacionComprasController();
                    // $controllerCompras->ActualizarRadicadoCompras($idRadicado);
                }
                $confirmaciones = DB::table('radicaciones')
                    ->select([
                        DB::raw('DAY(fechaCrea) as diaCrea'),
                        DB::raw('MONTH(fechaCrea) as mesCrea'),
                        DB::raw('DAY(fecha_ok_tecnico) as diaOkTecnico'),
                        DB::raw('MONTH(fecha_ok_tecnico) as mesOkTecnico'),
                        DB::raw('DAY(fecha_ok_ingenieria) as diaOkIngenieria'),
                        DB::raw('MONTH(fecha_ok_ingenieria) as mesOkIngenieria'),
                        DB::raw('DAY(fecha_ok_comercial) as diaOkComercial'),
                        DB::raw('MONTH(fecha_ok_comercial) as mesOkComercial'),
                        DB::raw('DAY(fecha_anulado) as diaAnulado'),
                        DB::raw('MONTH(fecha_anulado) as mesAnulado'),
                        'horaCrea',
                        'horaOkComercial',
                        'horaOkTecnico',
                        'horaOkIngenieria',
                        'horaAnulado',
                    ])
                    ->where('id', $idRadicado)
                    ->first();

                    //busca el radicado
                    $radicacion = DB::table('radicaciones')
                        ->where('id', $idRadicado)
                        ->select('id','idTipo', 'consecutivo')
                        ->first();

                    //verifica si el radicado es de tipo 2
                    if ($radicacion && ($radicacion->idTipo == 2 || $radicacion->idTipo == 3)) {
                        //busca los perfiles del radicado
                        $perfiles_radicaciones = DB::table('perfiles_radicaciones')
                            ->join('perfiles', 'perfiles_radicaciones.referencia', '=', 'perfiles.id')
                            ->leftJoin('series', 'perfiles.id_serie', '=', 'series.id')
                            ->select(
                                'perfiles.referencia',
                                'perfiles.codigo as alias',
                                'series.descripcion as serie',
                                'perfiles_radicaciones.acabado',
                                'perfiles_radicaciones.longitud',
                                'perfiles_radicaciones.cantidad'
                            )
                            ->where('idRadicacion', $idRadicado)
                            ->get();
                        if ($perfiles_radicaciones->isNotEmpty()) {
                            foreach ($perfiles_radicaciones as $perfiles_radicacion) {
                                // Verificar si la referencia existe en requerimiento_aluminio_perfiles
                                $perfil = DB::table('requerimiento_aluminio_perfiles')
                                    ->where('codigo', $perfiles_radicacion->referencia)
                                    ->first();
                                if (!$perfil) {
                                    // Insertar si no existe en requerimiento_aluminio_perfiles
                                    $idPerfil = DB::table('requerimiento_aluminio_perfiles')->insertGetId([
                                        'codigo'            => $perfiles_radicacion->referencia,
                                        'alias'             => $perfiles_radicacion->alias,
                                        'serie'             => $perfiles_radicacion->serie,
                                        'descripcion'       => null,
                                        'id_usuario_crea'   => Auth::user()->id,
                                        'created_at'        => date('Y-m-d H:i:s'),
                                        'updated_at'        => date('Y-m-d H:i:s')
                                    ]);
                                } else {
                                    $idPerfil = $perfil->id;
                                }
                                if ($idPerfil) {
                                    // Insertar si no existe
                                    DB::table('requerimiento_aluminio')->insert([
                                        'id_radicado'                      => $idRadicado,
                                        'id_requerimiento_aluminio_perfil' => $idPerfil,
                                        'acabado'                            => $perfiles_radicacion->acabado,
                                        'longitud'                           => $perfiles_radicacion->longitud,
                                        'cantidad'                           => $perfiles_radicacion->cantidad,
                                        'medida'                             => null,
                                        'cantidad_restante'                  => 0,
                                        'cantidad_almacen'                   => 0,
                                        'id_usuario_crea'                    => Auth::user()->id,
                                        'created_at'                         => date('Y-m-d H:i:s'),
                                        'updated_at'                         => date('Y-m-d H:i:s'),
                                        'origen'                            => 3,
                                    ]);
                                }
                            }
                        }
                    }


                    $vidrios_paneles_radicaciones = DB::table('vidrios_paneles_radicaciones')
                    ->where('idRadicacion',$idRadicado)
                    ->get();
                    foreach ($vidrios_paneles_radicaciones as $vidrio) {
                        $tipo_orden = null;

                        $composicion = strtolower($vidrio->descripcion ?? '');
                        $color       = strtolower($vidrio->color ?? '');

                        $palabrasValidas   = ['crudo', 'laminado', 'incoloro', 'miniboreal', 'monolitico'];
                        $palabrasExcluidas = ['templado', 'temp_incoloro'];

                        $esTipoOrden = function($texto) use ($palabrasValidas, $palabrasExcluidas) {
                            if ($texto == '') return false;

                            foreach ($palabrasExcluidas as $excluida) {
                                if (strpos($texto, $excluida) !== false) {
                                    return false;
                                }
                            }
                            foreach ($palabrasValidas as $valida) {
                                if (strpos($texto, $valida) !== false) {
                                    return true;
                                }
                            }
                            return false;
                        };

                        if ($esTipoOrden($composicion) || $esTipoOrden($color)) {
                            $tipo_orden = 1;
                        }

                        // if (!empty($vidrio->descripcion)) {
                        //     $composicion = strtolower($vidrio->descripcion);

                        //     if (strpos($composicion, 'crudo') !== false) {
                        //         if (strpos($composicion, 'laminado') !== false || strpos($composicion, 'incoloro') !== false) {
                        //             $tipo_orden = 1;
                        //         }
                        //     }
                        // }

                        // if (is_null($tipo_orden)) {
                        //     $color = strtolower("" ?? '');
                        //     if (
                        //         (strpos($color, 'monolitico') !== false || strpos($color, 'miniboreal') !== false) &&
                        //         strpos($color, 'templado') === false &&
                        //         strpos($color, 'temp_incoloro') === false &&
                        //         strpos($composicion ?? '', 'templado') === false &&
                        //         strpos($composicion ?? '', 'temp_incoloro') === false
                        //     ) {
                        //         $tipo_orden = 1;
                        //     }
                        // }
                        $ancho    = (float) ($vidrio->ancho ?? 0);
                        $alto     = (float) ($vidrio->alto ?? 0);
                        $cantidad = (int)   ($vidrio->cantidad ?? 0);

                        // m² por pieza (mm² → m²)
                        $m2_por_pieza = ($ancho * $alto) / 1_000_000;

                        // m² total
                        $metros_cuadrados = $m2_por_pieza * $cantidad;

                        // si necesitas redondeo para mostrar/facturar
                        $metros_cuadrados = round($metros_cuadrados, 3); // o 2

                        DB::table('consolidado_vidrios')->insert([
                            'id_radicado'         => $idRadicado,
                            'composicion'         => $composicion,
                            'color'               => null,
                            'esp'                 => null,
                            'cantidad'            => $cantidad,
                            'ancho'               => $ancho,
                            'alto'                => $alto,
                            'per'                 => $vidrio->per,
                            'boq'                 => $vidrio->boq,
                            'metros_cuadrados'    => $metros_cuadrados,
                            'estado'              => 1,
                            'tipo_orden'          => $tipo_orden,
                            'id_usuario_crea'     => Auth::user()->id,
                            'id_usuario_modifica' => Auth::user()->id,
                            'created_at'          =>  date('Y-m-d H:i:s'),
                            'updated_at'          =>  date('Y-m-d H:i:s')
                        ]);
                    }
                    $yaExisteVidrio = control_vidrio::where('id_radicado', $idRadicado)->exists();
                    if (!$yaExisteVidrio && count($vidrios_paneles_radicaciones) > 0) {
                        $ultimo = control_vidrio::where('estado', '!=', 0)->orderBy('id', 'desc')->first();
                        $consecutivo = $ultimo ? str_pad($ultimo->consecutivo + 1, 3, '0', STR_PAD_LEFT) : '001';

                        control_vidrio::create([
                            'id_radicado'         => $idRadicado,
                            'consecutivo'         => $consecutivo,
                            'fecha'               => date('Y-m-d'),
                            'estado'              => 1,
                            'id_usuario_crea'     => Auth::user()->id,
                            'id_usuario_modifica' => Auth::user()->id,
                            'created_at'          => date('Y-m-d H:i:s'),
                            'updated_at'          => date('Y-m-d H:i:s'),
                        ]);
                    }
                $mensaje = [
                    "Titulo" => "Éxito",
                    "Respuesta" => "Se actualizo el estado correctamente",
                    "Tipo" => "success",
                    "confirmaciones" => $confirmaciones,
                    "envio"=>$datos -> enviado,
                    "consecutivoRadicado"=>$radicacion->consecutivo,
                ];
            } else {
                $mensaje = ["Titulo" => "Error", "Respuesta" => "El radicado no ha sido aprobado por el area comercial", "Tipo" => "error"];
            }
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GenerarOkCompras() {
        $datos = json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $idRadicado = $datos -> id;
        $fecha = date('Y-m-d');
        $horaActual = date('H:i:s');
        try {
            $radicado = radicaciones::find($idRadicado);
            if ($radicado) {
                $radicado -> gestion_compras = 1;
                $radicado->updated_at=$fechaTime;
                $radicado -> save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se aprobo el radicado correctamente","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function AnularRadicado() {
        $datos = json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $idRadicado = $datos -> id;
        $fecha = date('Y-m-d');
        $horaActual = date('H:i:s');
        try {
            $radicado = radicaciones::find($idRadicado);
            if ($radicado) {
                // Con el radicado se anulan todas sus órdenes de producción, tengan o no item
                DB::transaction(function () use ($radicado, $idRadicado, $fecha, $horaActual, $fechaTime) {
                    $radicado -> estado = 6;
                    $radicado -> fecha_anulado = $fecha;
                    $radicado -> horaAnulado = $horaActual;
                    $radicado->updated_at=$fechaTime;
                    $radicado -> save();
                    AnulacionOrdenesProduccion::anularPorRadicado($idRadicado);
                });
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se Anulo el radicado correctamente","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function guardarArchivoRadicacionAlistamiento(Request $request) {
        try {
            $request = Request::capture(); // Captura la instancia de la solicitud actual
            $host = $request->getHost();
            $hostWithProtocol = $request->getSchemeAndHttpHost();
            // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
            $string = $request->data;
            $datos = json_decode($string);
            if ($request->hasFile('fileDato')) {
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName(); 
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->limpiarNombreArchivo($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/';
                $fecha=date('Y-m-d');
                if (!isset($datos->nombre)) {
                    $datos->nombre=$nombreDelArchivo;
                }
                radicaciones_adjuntos::create([
                    'nombre'=>$datos->nombre,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idRadicacion'=>$datos->id,
                    'fechaVigencia'=>$fecha,
                    // 'conFecha'=>$datos->confecha,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipoDocumento'=>1
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"]; 
            } else if ($request->hasFile('file')) {
                $nombreCompletoArchvio = $request->file('file')->getClientOriginalName(); 
                //cargar archivo a amazon s3
                $file = $request->file('file');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->limpiarNombreArchivo($nombreDelArchivo);
                $extension = $request->file('file')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('file')->storeAs('documentos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/';
                // dd($datos->id);
                radicaciones_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idRadicacion'=>$datos->id,
                    // 'fechaVigencia'=>$datos->fecha,
                    // 'conFecha'=>$datos->confecha,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipoDocumento'=>1
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"]; 
            } else {
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"]; 
            }
            // $usuarios->logo = 'storage/documentos/' . $compPic1;
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosRadicacionAlistamiento() {
        $datos=json_decode($_POST['data']);
        $listarAdjuntos="";
        $listarAdjuntosCliente="";
        $listarAdjuntosRadicado="";
        try {
            $listarAdjuntosRadicado=DB::table('radicaciones_adjuntos')
                                    ->where('idRadicacion','=',$datos->idRadicado)
                                    ->where('tipoDocumento','=',1)
                                    ->get(); 
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success",         
                        "listarAdjuntosRadicado"=>$listarAdjuntosRadicado,
                        ]; 
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",           
                        "listarAdjuntosRadicado"=>$listarAdjuntosRadicado
                        ]; 
        }
        return json_encode($mensaje);
    }
    public function guardarArchivoRadicacionSuministros(Request $request) {
        try {
            $request = Request::capture(); // Captura la instancia de la solicitud actual
            $host = $request->getHost();
            $hostWithProtocol = $request->getSchemeAndHttpHost();
            // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
            $string = $request->data;
            $datos = json_decode($string);
            if ($request->hasFile('fileDato')) {
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName(); 
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->limpiarNombreArchivo($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/';
                $fecha=date('Y-m-d');
                if (!isset($datos->nombre)) {
                    $datos->nombre=$nombreDelArchivo;
                }
                radicaciones_adjuntos::create([
                    'nombre'=>$datos->nombre,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idRadicacion'=>$datos->id,
                    'fechaVigencia'=>$fecha,
                    // 'conFecha'=>$datos->confecha,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipoDocumento'=>2
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"]; 
            } else if ($request->hasFile('file')) {
                $nombreCompletoArchvio = $request->file('file')->getClientOriginalName(); 
                //cargar archivo a amazon s3
                $file = $request->file('file');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->limpiarNombreArchivo($nombreDelArchivo);
                $extension = $request->file('file')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('file')->storeAs('documentos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/';
                // dd($datos->id);
                radicaciones_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idRadicacion'=>$datos->id,
                    // 'fechaVigencia'=>$datos->fecha,
                    // 'conFecha'=>$datos->confecha,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipoDocumento'=>2 
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            }else{
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"];
            }
            // $usuarios->logo = 'storage/documentos/' . $compPic1;
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosRadicacionSuministros() {
        $datos=json_decode($_POST['data']);
        $listarAdjuntos="";
        $listarAdjuntosCliente="";
        $listarAdjuntosRadicado="";
        try {
            $listarAdjuntosRadicado=DB::table('radicaciones_adjuntos')
                    ->where('idRadicacion','=',$datos->idRadicado)
                    ->where('tipoDocumento','=',2)
                    ->get(); 
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success", "listarAdjuntosRadicado"=>$listarAdjuntosRadicado,];
        } catch(\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error", "listarAdjuntosRadicado"=>$listarAdjuntosRadicado];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosRadicacion() {
        $datos=json_decode($_POST['data']);
        $adjuntosContrato = "";
        $adjuntosPlanos = "";
        $adjuntosRadicado = "";
        $adjuntosAlistamiento = "";
        $adjuntos = [];
        // dd($datos);
        try {
            $registroRadicacion=radicaciones::find($datos->idRadicado);
            $idContrato = $registroRadicacion -> idContrato;
            if ($datos -> tipo == 1) {
                $adjuntos = DB::table('contratos_adjuntos')
                    ->where('idContrato', '=', $idContrato)
                    ->where('tipo_documento', '<>', 5)
                    ->get()->toArray();
            }
            else if ($datos -> tipo == 2) {
                $adjuntos = DB::table('radicaciones_adjuntos')
                ->where('idRadicacion', '=', $datos->idRadicado)
                ->where('tipoDocumento', '=', 2)
                ->get()
                ->toArray();
                // dd($adjuntosRadicaciones);
            }
            else if ($datos -> tipo == 3) {
                $adjuntos =DB::table('radicaciones_adjuntos')
                        ->where('idRadicacion','=',$datos -> idRadicado)
                        ->where('tipoDocumento', '=', 0)
                        ->get()->toArray();
            }
            else if ($datos -> tipo == 4) {
                // $adjuntos =DB::table('radicaciones_adjuntos')
                //         ->where('idRadicacion','=',$datos -> idRadicado)
                //         ->where('tipoDocumento', '=', 1)
                //         ->get();
                $adjuntosRadicaciones = DB::table('radicaciones_adjuntos')
                    ->where('idRadicacion', '=', $datos->idRadicado)
                    ->where('tipoDocumento', '=', 1) 
                    ->get()
                    ->toArray();
                $adjuntosContratos = DB::table('contratos_adjuntos')
                    ->where('idContrato', '=', $idContrato)
                    ->where('tipo_documento', '=', 5)
                    ->get()
                    ->toArray();
                // Combinar las respuestas en una sola variable
                $adjuntos = array_merge($adjuntosRadicaciones, $adjuntosContratos);
            } else if ($datos -> tipo == 9) {
                $adjuntos =DB::table('radicaciones_adjuntos')
                        ->where('idRadicacion','=',$datos -> idRadicado)
                        ->where('tipoDocumento', '=', 9)
                        ->get()->toArray();
            }
            $listarAdjuntosIngenieria=DB::table('ingenierias_adjuntos')->distinct()
                    ->where('id_radicacion',$datos->idRadicado)
                    ->where('tipo_documento',$datos->tipo)
                    ->get()->toArray();  
            $adjuntos = array_merge($adjuntos, $listarAdjuntosIngenieria);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success", "adjuntos" => $adjuntos]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error", "adjuntos"=>$adjuntos];
            // dd($e); 
        }
        return json_encode($mensaje);
    }
    // Funcion para obtener la cantidad y medidas del item.
    public function mostrarAreaItem() {
        $datos = json_decode($_POST['data']);
        try {
            $registro = radicaciones_items::find($datos -> idItem);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se realizó la función de forma satisfactoria", "Tipo" => "success", "registroItem" => $registro];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    function GuardarAdjuntoRespuestaRadicado(Request $request) {
        $request = Request::capture(); // Captura la instancia de la solicitud actual
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
        $string = $request->data;
        $datos = json_decode($string);
        try {
            if ($request->hasFile('fileDato')) {
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->limpiarNombreArchivo($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/';
                if (!isset($datos->fecha)) {
                    $datos->fecha=null;
                }
                respuestas_radicados_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'idRespuesta'=> $datos->idRespuestaSeguimiento
                ]);
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarAdjuntosSeguimientosRadicado() {
        $datos = json_decode($_POST['data']);
        $adjuntosSeguimiento="";
        try {
            $adjuntosSeguimiento=seguimientos_radicados_adjuntos::where('idSeguimiento',$datos->idRespuesta)->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "adjuntosSeguimiento"=>$adjuntosSeguimiento];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "adjuntosSeguimiento"=>$adjuntosSeguimiento];
        }
        return json_encode($mensaje);
    }
    public function ListarRespuestasAdjuntosSeguimientosRadicado() {
        $datos = json_decode($_POST['data']);
        // dd($datos);
        $adjuntosRespuestas="";
        try {
            $adjuntosRespuestas=respuestas_radicados_adjuntos::where('idRespuesta',$datos->idRespuesta)->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "adjuntosRespuestas"=>$adjuntosRespuestas];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "adjuntosRespuestas"=>$adjuntosRespuestas];
        }
        return json_encode($mensaje);
    }
    public function CrearDetalleItem() {
        $datos = json_decode($_POST['data']);
        try {
            radicaciones_items_detalles::create([
                'idItemRadicacion' => $datos -> idItem,
            ]);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creo el registro de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function GuardarInfoItemDetalle(){ 
        $datos = json_decode($_POST['data']);
        $tipoRadicado = $datos -> tipoRadicado;
        $cantidad = $datos -> cantidad;
        // dd($datos);
        // $idItemDetalle = $datos -> idItemContrato;
        try {
            if ($tipoRadicado == 'ventaneria') {
                radicaciones_items_detalles::where('id', $datos -> idItemDetalle)
                    ->update([
                        'cantidad' => $datos -> cantidad,
                        'largo' => $datos -> largo,
                        'alto' => $datos -> alto,
                        'area' => $datos -> area,
                        'notas' => $datos -> notas,
                    ]); 
                // Buscar todos los registros en radicaciones_items con idItemContrato
                $registrosRadicacionesItems = radicaciones_items::where('idItemContrato', $datos -> idItemContrato)->where('estadoItem', 1)->pluck('id');
                // Usar los IDs obtenidos para buscar registros en radicaciones_items_detalles
                $cantidadProducto = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)->sum('cantidad');
                $areaProducto = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)->sum('area');
                // Se buscan todos los detalles asociados al item y se suma la cantidad de los productos, para luego validar con lo contratado.
                $cantidadProductoxItem = radicaciones_items_detalles::where('idItemRadicacion', $datos -> idItemRadicacion)->sum('cantidad');
                $areaProductoxItem = radicaciones_items_detalles::where('idItemRadicacion', $datos -> idItemRadicacion)->sum('area');
                // dd($cantidadProducto . " --- " . $areaProducto);
                // 1. Buscar el registro en la tabla 'radicaciones_items'
                $radicacionItem = radicaciones_items::find($datos -> idItemRadicacion);
                if ($radicacionItem) {
                    // 2. Buscar el registro en la tabla 'contratos_lines'
                    $productoContrato = contratos_lines::find($radicacionItem->idItemContrato);
                    if ($productoContrato) {
                        // 3. Restar 5 al campo 'saldoCantidad' y guardar
                        $productoContrato -> saldoCantidad =  $productoContrato -> cantidadOriginal - $cantidadProducto;
                        $productoContrato -> saldoM2 = $productoContrato -> areaOriginal - $areaProducto;
                        $productoContrato -> save();
                        // $productoContrato -> get();
                        // $productoContrato -> get();
                        // Se actualizan los valores en la informacion del item, para poder radicar despues.
                        $saldoCantidad = $productoContrato -> saldoCantidad;
                        $saldoArea = $productoContrato -> saldoM2;
                    }
                }
                $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro de manera correcta", "Tipo" => "success", "saldoCantidad" => $saldoCantidad, "saldoArea" => $saldoArea ,"cantidadProducto" => $cantidadProductoxItem, "areaProducto" => $areaProductoxItem];
            } elseif ($tipoRadicado == 'arketipo') {
                // dd('ark');
                $itemRadicado = radicaciones_items::where('id', $datos -> idItemRadicacion)->where('estadoItem', 1)->first();
                $idItemDetalle = $itemRadicado -> id;
                $itemContrato = $itemRadicado -> idItemContrato;
                // dd($idItemDetalle);
                // Cuando el radicado es de arketipo, solo se ingresa una cantidad.
                radicaciones_items_detalles::where('idItemRadicacion', $idItemDetalle)
                    ->update([
                        'cantidad' => $datos -> cantidad,
                ]);
                // Buscar todos los registros en radicaciones_items con idItemContrato
                $registrosRadicacionesItems = radicaciones_items::where('idItemContrato', $datos -> idItemContrato)->where('estadoItem', 1)->pluck('id');
                // Usar los IDs obtenidos para buscar registros en radicaciones_items_detalles
                $cantidadProducto = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)->where('estado', 1)->sum('cantidad');
                $productoContrato = contratos_lines::find($itemContrato);

                // dd($productoContrato);
                if ($productoContrato) {
                    $productoContrato -> saldoCantidad =  $productoContrato -> cantidadOriginal - $cantidadProducto;
                    $productoContrato -> save();
                    // $productoContrato -> get();
                    $saldoCantidad = $productoContrato -> saldoCantidad;
                    // dd($saldoCantidad);
                }
                //Se envia el saldo final de la cantidad y la cantidad ingresada inicialmente, ya que en arketipo solo ingresan 1 cantidad x producto.
                $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro de manera correcta", "Tipo" => "success", "saldoCantidad" => $saldoCantidad, "cantidadProducto" => $cantidad];
            }
        } catch (\Throwable $th) {

            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            
        }
        return json_encode($mensaje);
    }
    public function ListarDetallesItem(){
        $datos = json_decode($_POST['data']);
        $detallesItem = "";
        // dd($datos);
        try {
            $detallesItem = radicaciones_items_detalles::where('idItemRadicacion', $datos -> idItem)->get();
            // Se buscan todos los detalles asociados al item y se suma la cantidad de los productos, para luego validar con lo contratado.
            $cantidadProducto = radicaciones_items_detalles::where('idItemRadicacion', $datos -> idItem)->where('estado', 1)->sum('cantidad');
            // dd($cantidadProducto);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se realizó la consulta de manera correcta", "Tipo" => "success", "detallesItem" => $detallesItem, "cantidadProducto" => $cantidadProducto];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function EliminarInfoItemDetalle() {
        $datos = json_decode($_POST['data']);
        try {
            $detalleItem = radicaciones_items_detalles::where('id', $datos -> idItemDetalle)->first();
            $detalleItem -> delete();
            $registrosRadicacionesItems = radicaciones_items::where('idItemContrato', $datos -> idItemContrato)->pluck('id');
            // Usar los IDs obtenidos para buscar registros en radicaciones_items_detalles
            $cantidadProducto = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)->where('estado', 1)->sum('cantidad');
            $areaProducto = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)->where('estado', 1)->sum('area');
            // Se buscan todos los detalles asociados al item y se suma la cantidad de los productos y el area, para luego validar con lo contratado.
            $cantidadProductoxItem = radicaciones_items_detalles::where('idItemRadicacion', $datos -> idItemRadicacion)->where('estado', 1)->sum('cantidad');
            $areaProductoxItem = radicaciones_items_detalles::where('idItemRadicacion', $datos -> idItemRadicacion)->where('estado', 1)->sum('area');
            $radicacionItem = radicaciones_items::find($datos -> idItemRadicacion);
            if ($radicacionItem) {
                // 2. Buscar el registro en la tabla 'contratos_lines'
                $productoContrato = contratos_lines::find($radicacionItem->idItemContrato);
                if ($productoContrato) {
                    // Al item original se le resta las cantidades del item con las registradas, e ingresarlas en el saldo.
                    $productoContrato -> saldoCantidad =  $productoContrato -> cantidadOriginal - $cantidadProducto;
                    $productoContrato -> saldoM2 = $productoContrato -> areaOriginal - $areaProducto;
                    $productoContrato -> save();
                    // $productoContrato -> get();
                    // $productoContrato -> get();
                    // Se actualizan los valores en la informacion del item, para poder radicar despues.
                    $saldoCantidad = $productoContrato -> saldoCantidad;
                    $saldoArea = $productoContrato -> saldoM2;
                }
            }
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se realizó la consulta de manera correcta", "Tipo" => "success","saldoCantidad" => $saldoCantidad, "saldoArea" => $saldoArea , "cantidadProducto" => $cantidadProductoxItem, "areaProducto" => $areaProductoxItem];
        } catch (\Throwable $th) {
            //throw $th;
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function GuardarValoresItem() { 
        $datos = json_decode($_POST['data']);
            radicaciones_items::where('idItemContrato', $datos -> idItemContrato)
                    ->where('idRadicacion', $datos -> idRadicacion)
                    ->update([
                        'valorxM2' => $datos -> valorArea,
                        'valorxCantidad' => $datos -> valorCantidad
                    ]);
            $valorRadicadoxM2 = radicaciones_items::where('idRadicacion', $datos -> idRadicacion)->sum('valorxM2');
            $valorRadicadoxCantidad = radicaciones_items::where('idRadicacion', $datos -> idRadicacion)->sum('valorxCantidad');
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se realizó la consulta de manera correcta", "Tipo" => "success","valorRadicadoxM2" => $valorRadicadoxM2, "valorRadicadoxCantidad" => $valorRadicadoxCantidad];
        try {
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function ActualizarTipoLiquidacion () {
        // Actualiza el tipo de liquidación en el item del contrato
        $datos=json_decode($_POST['data']);
        try {
            $registro=contratos_lines::find($datos->itemContrato);
            $registro->tipoLiquidacion=$datos->tipoPago;
            $registro->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con al administrador del sistema.","Tipo"=>"error","datos"=>$datos];
        }
        return json_encode($mensaje);
    }
    public function TraerInformacionFactura(){
        $datos = json_decode($_POST['data']);
        try {
            $informacionFactura = contratos_totales::where('idContrato', $datos -> idContrato)->orderBy('id', 'desc')->first();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success", "informacionFactura" => $informacionFactura];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con al administrador del sistema.","Tipo"=>"error","datos"=>$datos];
            // dd($th);
        }
        return json_encode($mensaje);
    }
    public function ListarReferenciasRadicacion(){
        try {
            $MaestrasReferenciasContratosVidriosController =new MaestrasReferenciasContratosVidriosController();
            $MaestrasReferenciasContratosVidriosController->obtenerReferenciaVidriosContratosLines();
            $tipos_radicados = DB::table('tipos_radicados')->get();
            $lineas_ingenieria = DB::table('lineas_ingenieria')->get();
            $accesorios = accesorios::all();
            $perfiles = perfiles::all();
            // $vidrios = DB::table('contratos_lines')
            //             ->select(DB::raw("DISTINCT(campo24) AS vidrio"))
            //             ->where('campo24','!=','Sin definir')
            //             ->where('campo24','!=',null)
            //             ->get(); 
            $vidrios=DB::table('maestras_referencias_contratos_vidrios')
                    ->selectRaw('descripcion as vidrio, id')
                    ->get();
            // dd($vidrios);
            // $vidrios = DB::table('vidrios_paneles')
            //             ->select(DB::raw("descripcion AS vidrio"))
            //             ->get(); 
            foreach ($vidrios as $vidrio) {
                // Verifica si ya existe un registro con el mismo texto en el campo 'descripcion'
                $existingRecord = vidrios_cotizaciones_saps::where('descripcion', trim($vidrio->vidrio))->first();            
                // Si no existe, crea un nuevo registro
                if (!$existingRecord) {
                    $nuevoVidrio = new vidrios_cotizaciones_saps();
                    $nuevoVidrio->descripcion= trim($vidrio->vidrio);
                    // Puedes asignar otros valores a los campos según sea necesario
                    $nuevoVidrio->save();
                }
                // Si existe, no hagas nada o realiza alguna acción adicional si es necesario
            }
            $acabados = DB::table('acabados')->get();
            $referencia_paneles_DB  = DB::table('vidrios_paneles')
                                    ->where('tipo','=',2)
                                    ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success",
                        "tipos_radicados" => $tipos_radicados,
                        "lineas_ingenieria" => $lineas_ingenieria,
                        "accesorios" => $accesorios,
                        "perfiles" => $perfiles,
                        "vidrios" => $vidrios,
                        "acabados"=>$acabados,
                        "referencia_paneles_DB"=> $referencia_paneles_DB
                    ];
        } catch (\Throwable $th) {
            //throw $th;
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con al administrador del sistema.","Tipo"=>"error"];
               dd($th); 
        }
        return json_encode($mensaje);
    }
    public function GuardarOrdenRadicacion(){
        $datos = json_decode($_POST['data']);
        try {
            $item = radicaciones_items::find($datos -> id);
            $item -> visto_por = $datos -> visto_por;
            $item -> medido_por = $datos -> medido_por;
            $item -> abre_hacia = $datos -> abre_hacia;
            $item -> pisa_vidrio_por = $datos -> pisa_vidrio_por;
            $item -> vano = $datos -> vano;
            $item -> desague = $datos -> desague;
            $item -> alfajia = $datos -> alfajia;
            $item -> pisa_vidrio_descripcion = $datos -> pisa_vidrio_descripcion;
            $item -> alfajia_descripcion = $datos -> alfajia_descripcion;
            $item -> cerradura = $datos -> cerradura;
            $item -> longitud_manija = $datos -> longitud_manija;
            $item -> observaciones = $datos -> observaciones;
            $item -> save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function MostrarOrdenRadicacion(){
        $datos = json_decode($_POST['data']);
        try {
            $item = radicaciones_items::find($datos -> id);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success", "ordenRadicacion" => $item];
        } catch (\Throwable $th) {
            //throw $th;
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function AnularItemRadicado() {
        $datos = json_decode($_POST['data']);
        $idRadicado = $datos -> idRadicado;
        try {
            $item = radicaciones_items::find($datos -> id);
            // Con el item se anulan las órdenes de producción que tiene asociadas
            DB::transaction(function () use ($item) {
                $item -> estadoItem = 0;
                $item -> save();
                AnulacionOrdenesProduccion::anularPorItem($item -> id);
            });
            $registrosRadicacionesItems = radicaciones_items::where('idItemContrato', $datos -> idItemContrato)->where('estadoItem', 1)->pluck('id');
            // Usar los IDs obtenidos para buscar registros en radicaciones_items_detalles
            $cantidadProducto = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)->where('estado', 1)->sum('cantidad');
            $areaProducto = radicaciones_items_detalles::whereIn('idItemRadicacion', $registrosRadicacionesItems)->where('estado', 1)->sum('area');
            $radicacionItem = radicaciones_items::find($datos -> id);
            if ($radicacionItem) {
                // 2. Buscar el registro en la tabla 'contratos_lines'
                $productoContrato = contratos_lines::find($radicacionItem->idItemContrato);
                if ($productoContrato) {
                    // Al item original se le resta las cantidades del item con las registradas, e ingresarlas en el saldo.
                    $productoContrato -> saldoCantidad =  $productoContrato -> cantidadOriginal - $cantidadProducto;
                    $productoContrato -> saldoM2 = $productoContrato -> areaOriginal - $areaProducto;
                    $productoContrato -> save();
                    $productoContrato -> get();
                    $saldoCantidad = $productoContrato -> saldoCantidad;
                    $saldoArea = $productoContrato -> saldoM2;
                }
            }
            $valorRadicadoxM2 = radicaciones_items::where('idRadicacion', $idRadicado)->where('estadoItem', 1)->sum('valorxM2');
            $valorRadicadoxCantidad = radicaciones_items::where('idRadicacion', $idRadicado)->where('estadoItem', 1)->sum('valorxCantidad');
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success","valorRadicadoxM2" => $valorRadicadoxM2, "valorRadicadoxCantidad" => $valorRadicadoxCantidad];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte al administrador del sistema.","Tipo"=>"error"];
            // dd($th);
        }
        return json_encode($mensaje);
    }
    public function TraerEstadoItem() {
        $datos = json_decode($_POST['data']);
        try {
            $item = radicaciones_items::find($datos -> id);
            $estado = $item -> estadoItem;
            // dd($estado);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success", "estado" => $estado];
        } catch (\Throwable $th) {
            //throw $th;
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte al administrador del sistema.","Tipo"=>"error"];
            // dd($th);
        }
        return json_encode($mensaje);
    }
    public function ActualizarValoresRadicadoTotales() {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $datos = json_decode($_POST['data']);
        $totales="";
        $valorRadicadoTotal="";
        try {
            $registroRadicado=radicaciones::find($datos->idRadicado);
            $CampoActualizado=$registroRadicado->actualizo_valor_radicado;
            if ($CampoActualizado==0) {
                $subTotal=$registroRadicado->valorRadicado;
                $registroRadicacion->bitacora_valor_radicado=$subTotal;
                $registroRadicado->actualizo_valor_radicado=1;
                $precioTotalContrato = contratos_totales::where('idContrato', $datos->idContrato)->first();
                $porcentaje_descuento=$precioTotalContrato->porcentaje_descuento;
                $porcentaje_administracion=$precioTotalContrato->porcentaje_administracion;
                $porcentaje_imprevistos=$precioTotalContrato->porcentaje_imprevistos;
                $porcentaje_utilidad=$precioTotalContrato->porcentaje_utilidad;
                // $porcentaje_iva_sobre_utilidad=$datos->porcentaje_iva_sobre_utilidad;
                $idTipoIva=$precioTotalContrato->tipo_iva;
                $porcentaje_iva=$precioTotalContrato->porcentaje_iva;
                $porcentaje_iva=$precioTotalContrato->porcentaje_iva;
                //obtener descuento
                $descuento=floatval($subTotal)*(floatval($porcentaje_descuento)/100);
                //obtener sub_total 1
                $sub_total=floatval($subTotal) - floatval($descuento);
                //obtener adminstrativo
                $administracion=floatval($sub_total)*(floatval($porcentaje_administracion)/100);
                //obtener imprevistos
                $imprevistos=floatval($sub_total)*(floatval($porcentaje_imprevistos)/100);
                //obtener utilidad
                $utilidad=floatval($sub_total)*(floatval($porcentaje_utilidad)/100);
                //obtener sub total 2
                $sub_total_2=floatval($sub_total)+floatval($administracion)+floatval($imprevistos)+floatval($utilidad);
            //
                $precio_total=floatval($sub_total_2);
                $descuento=number_format($descuento, 0, '.', '');
                $sub_total=number_format($sub_total, 0, '.', '');
                $administracion=number_format($administracion, 0, '.', '');
                $imprevistos=number_format($imprevistos, 0, '.', '');
                $utilidad=number_format($utilidad, 0, '.', '');
                $sub_total_2=number_format($sub_total_2, 0, '.', '');
                // $iva=number_format($iva, 0, '.', '');
                $precio_total=number_format($precio_total, 0, '.', '');
                // dd($precio_total);
                $registroRadicado->valorRadicado =$precio_total;
                $registroRadicado->save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó actualización en los totales","Tipo"=>"success","valorRadicadoTotal"=>$precio_total];
        } catch (\Throwable $th) {
            // $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            $mensaje = ["Titulo"=>"Error","Respuesta"=>$th->getMessage(),"Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function AccesoriosRadicadosExport(Request $request, $idRadicado)
{

    $radicadoData = DB::table('radicaciones')
    ->leftjoin('terceros', 'radicaciones.idCliente', '=', 'terceros.id')
    ->leftjoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
    ->leftjoin('obras', 'contratos.idObra', '=', 'obras.id')
    ->leftjoin('users as asesor', 'radicaciones.idAsesor', '=', 'asesor.id')
    ->leftjoin('users as medido', 'radicaciones.idMedido', '=', 'medido.id')
    ->leftjoin('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
    ->leftjoin('lineas', 'radicaciones.idLinea', '=', 'lineas.id')
    ->where('radicaciones.id', '=', $idRadicado)
    ->select( 
        DB::raw('CASE WHEN terceros.tipoIdentificacion = 6 THEN terceros.razon_social ELSE CONCAT(terceros.nombres, " ", terceros.apellidos) END as cliente'),
        'obras.nombre as obra',
        'asesor.name as asesor',
        'terceros.nombreCompletoBusqueda as nombreCliente',
        'terceros.id as idCliente',
        'medido.name as medidoPor',
        'municipios.municipio',
        'lineas.descripcion as linea',
        'radicaciones.consecutivo as codigoRadicado',
        'radicaciones.observaciones as descripcion',
        'radicaciones.fechaCrea as fechaRadicacion', 
        'radicaciones.estado',
        'radicaciones.id as idRadicado',
        'radicaciones.horaCrea',
        'radicaciones.horaOkComercial',
        'radicaciones.horaOkTecnico',
        'radicaciones.horaOkIngenieria',
        'radicaciones.horaAnulado',
        'radicaciones.idLinea',
        'radicaciones.idTipo',
        'radicaciones.idLineaIng',
        'radicaciones.valorRadicadoxM2',
        'radicaciones.valorRadicadoxCantidad',
        'radicaciones.valorRadicado as valorRadicadoTotal',
        'radicaciones.id_responsable_revisa_ingenieria',
        'radicaciones.radicado_material_reponer as radicadoMaterial',
        'radicaciones.orden_produccion as op',
        'radicaciones.pedido_vidrio as pedidoVidrio',
        'radicaciones.descripcion_ocurrido as descripcionOcurrido',
        'radicaciones.responsable as responsable',
        'radicaciones.cargo as cargo',
        'radicaciones.quien_reporta as quienReporta',
    )
    ->first();
    $accesoriosData = DB::table('accesorios_radicaciones')
    ->selectRaw('accesorios_radicaciones.*,accesorios.descripcion as descripcionSAP, accesorios.referencia')
    // ->select('accesorios_radicaciones.id as id', 'accesorios.descripcion as descripcionSAP', 'accesorios.referencia', 'accesorios_radicaciones.descripcion', 'accesorios_radicaciones.cantidad')
    ->where('accesorios_radicaciones.idRadicacion', '=', $idRadicado)
    ->join('accesorios', 'accesorios_radicaciones.referencia', '=', 'accesorios.id')
    ->get();
     // Crea una instancia de la clase AccesoriosRadicadosExport
     $export = new AccesoriosRadicadosExport($radicadoData, $accesoriosData);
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
            'Content-Disposition' => 'attachment; filename=skala_requision_accesorios_'.$radicadoData->codigoRadicado.'.xlsx',
        ]
    );
}
public function vidriosRadicadosExport(Request $request,$idRadicado)
{
    // 1687
    $radicadoData = DB::table('radicaciones')
    ->leftjoin('terceros', 'radicaciones.idCliente', '=', 'terceros.id')
    ->leftjoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
    ->leftjoin('obras', 'contratos.idObra', '=', 'obras.id')
    ->leftjoin('users as asesor', 'radicaciones.idAsesor', '=', 'asesor.id')
    ->leftjoin('users as medido', 'radicaciones.idMedido', '=', 'medido.id')
    ->leftjoin('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
    ->leftjoin('lineas', 'radicaciones.idLinea', '=', 'lineas.id')
    ->where('radicaciones.id', '=', $idRadicado)
    ->select( 
        DB::raw('CASE WHEN terceros.tipoIdentificacion = 6 THEN terceros.razon_social ELSE CONCAT(terceros.nombres, " ", terceros.apellidos) END as cliente'),
        'obras.nombre as obra',
        'asesor.name as asesor',
        'terceros.nombreCompletoBusqueda as nombreCliente',
        'terceros.id as idCliente',
        'medido.name as medidoPor',
        'municipios.municipio',
        'lineas.descripcion as linea',
        'radicaciones.consecutivo as codigoRadicado',
        'radicaciones.observaciones as descripcion',
        'radicaciones.fechaCrea as fechaRadicacion', 
        'radicaciones.estado',
        'radicaciones.id as idRadicado',
        'radicaciones.horaCrea',
        'radicaciones.horaOkComercial',
        'radicaciones.horaOkTecnico',
        'radicaciones.horaOkIngenieria',
        'radicaciones.horaAnulado',
        'radicaciones.idLinea',
        'radicaciones.idTipo',
        'radicaciones.idLineaIng',
        'radicaciones.valorRadicadoxM2',
        'radicaciones.valorRadicadoxCantidad',
        'radicaciones.valorRadicado as valorRadicadoTotal',
        'radicaciones.id_responsable_revisa_ingenieria',
        'radicaciones.radicado_material_reponer as radicadoMaterial',
        'radicaciones.orden_produccion as op',
        'radicaciones.pedido_vidrio as pedidoVidrio',
        'radicaciones.descripcion_ocurrido as descripcionOcurrido',
        'radicaciones.responsable as responsable',
        'radicaciones.cargo as cargo',
        'radicaciones.quien_reporta as quienReporta',
    )
    ->first();
    // dd($radicadoData);
    // $accesoriosData = DB::table('accesorios_radicaciones')
    // ->selectRaw('accesorios_radicaciones.*,accesorios.descripcion as descripcionSAP, accesorios.referencia')
    // // // // // ->select('accesorioks_radicaciones.id as id', 'accesorios.descripcion as descripcionSAP', 'accesorios.referencia', 'accesorios_radicaciones.descripcion', 'accesorios_radicaciones.cantidad')
    // ->where('accesorios_radicaciones.idRadicacion', '=', $idRadicado)
    // ->join('accesorios', 'accesorios_radicaciones.referencia', '=', 'accesorios.id')
    // ->get();
    $vidriosData=DB::table('vidrios_paneles_radicaciones')
    ->selectRaw('vidrios_paneles_radicaciones.*')
    ->where('idRadicacion','=',$idRadicado)
    // ->join('cristales', 'vidrios_paneles_radicaciones.id_referencia_vidrio_panel', '=', 'cristales.id')
    ->get();
    // dd($vidriosData);
     // Crea una instancia de la clase AccesoriosRadicadosExport
     $export = new VidriosRadicadosExport($radicadoData, $vidriosData);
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
            'Content-Disposition' => 'attachment; filename=skala_requision_vidrios_'.$radicadoData->codigoRadicado.'.xlsx',
        ]
    );
}
public function perfilesRadicadosExport(Request $request,$idRadicado)
{
   // 1692
    $radicadoData = DB::table('radicaciones')
    ->leftjoin('terceros', 'radicaciones.idCliente', '=', 'terceros.id')
    ->leftjoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
    ->leftjoin('obras', 'contratos.idObra', '=', 'obras.id')
    ->leftjoin('users as asesor', 'radicaciones.idAsesor', '=', 'asesor.id')
    ->leftjoin('users as medido', 'radicaciones.idMedido', '=', 'medido.id')
    ->leftjoin('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
    ->leftjoin('lineas', 'radicaciones.idLinea', '=', 'lineas.id')
    ->where('radicaciones.id', '=', $idRadicado)
    ->select( 
        DB::raw('CASE WHEN terceros.tipoIdentificacion = 6 THEN terceros.razon_social ELSE CONCAT(terceros.nombres, " ", terceros.apellidos) END as cliente'),
        'obras.nombre as obra',
        'asesor.name as asesor',
        'terceros.nombreCompletoBusqueda as nombreCliente',
        'terceros.id as idCliente',
        'medido.name as medidoPor',
        'municipios.municipio',
        'lineas.descripcion as linea',
        'radicaciones.consecutivo as codigoRadicado',
        'radicaciones.observaciones as descripcion',
        'radicaciones.fechaCrea as fechaRadicacion', 
        'radicaciones.estado',
        'radicaciones.id as idRadicado',
        'radicaciones.horaCrea',
        'radicaciones.horaOkComercial',
        'radicaciones.horaOkTecnico',
        'radicaciones.horaOkIngenieria',
        'radicaciones.horaAnulado',
        'radicaciones.idLinea',
        'radicaciones.idTipo',
        'radicaciones.idLineaIng',
        'radicaciones.valorRadicadoxM2',
        'radicaciones.valorRadicadoxCantidad',
        'radicaciones.valorRadicado as valorRadicadoTotal',
        'radicaciones.id_responsable_revisa_ingenieria',
        'radicaciones.radicado_material_reponer as radicadoMaterial',
        'radicaciones.orden_produccion as op',
        'radicaciones.pedido_vidrio as pedidoVidrio',
        'radicaciones.descripcion_ocurrido as descripcionOcurrido',
        'radicaciones.responsable as responsable',
        'radicaciones.cargo as cargo',
        'radicaciones.quien_reporta as quienReporta',
    )
    ->first();
    // dd($radicadoData);
    $perfilesData = DB::table('perfiles_radicaciones')
                ->selectRaw('perfiles_radicaciones.*,perfiles.descripcion,perfiles.referencia,perfiles_radicaciones.cantidad')
                ->where('perfiles_radicaciones.idRadicacion', '=', $idRadicado)
                ->join('perfiles', 'perfiles_radicaciones.referencia', '=', 'perfiles.id')
                ->get();
     // Crea una instancia de la clase AccesoriosRadicadosExport
    $export = new PerfilesRadicadosExport($radicadoData, $perfilesData);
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
            'Content-Disposition' => 'attachment; filename=skala_requision_perfiles_'.$radicadoData->codigoRadicado.'.xlsx',
        ]
    );
}
function getInformacionRadicado() {
    $datos=json_decode($_POST['data']);
    $radicadoData="";
    $id_radicacion = $datos -> id;
    try {
        $radicadoData = DB::table('radicaciones')
            ->leftjoin('terceros', 'radicaciones.idCliente', '=', 'terceros.id')
            ->leftjoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
            ->leftjoin('obras', 'contratos.idObra', '=', 'obras.id')
            ->leftjoin('users as asesor', 'radicaciones.idAsesor', '=', 'asesor.id')
            ->leftjoin('users as medido', 'radicaciones.idMedido', '=', 'medido.id')
            ->leftjoin('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
            ->leftjoin('lineas', 'radicaciones.idLinea', '=', 'lineas.id')
            ->where('radicaciones.id', '=', $id_radicacion)
            ->select( 
                DB::raw('CASE WHEN terceros.tipoIdentificacion = 6 THEN terceros.razon_social ELSE CONCAT(terceros.nombres, " ", terceros.apellidos) END as cliente'),
                'obras.nombre as obra',
                'asesor.name as asesor',
                'terceros.nombreCompletoBusqueda as nombreCliente',
                'terceros.id as idCliente',
                'medido.name as medidoPor',
                'municipios.municipio',
                'lineas.descripcion as linea',
                'radicaciones.consecutivo as codigoRadicado',
                'radicaciones.observaciones as descripcion',
                'radicaciones.fechaCrea as fechaRadicacion', 
                'radicaciones.estado',
                'radicaciones.id as idRadicado',
                'radicaciones.horaCrea',
                'radicaciones.horaOkComercial',
                'radicaciones.horaOkTecnico',
                'radicaciones.horaOkIngenieria',
                'radicaciones.horaAnulado',
                'radicaciones.idLinea',
                'radicaciones.idTipo',
                'radicaciones.idLineaIng',
                'radicaciones.valorRadicadoxM2',
                'radicaciones.valorRadicadoxCantidad',
                'radicaciones.valorRadicado as valorRadicadoTotal',
                'radicaciones.id_responsable_revisa_ingenieria',
                'radicaciones.radicado_material_reponer as radicadoMaterial',
                'radicaciones.orden_produccion as op',
                'radicaciones.pedido_vidrio as pedidoVidrio',
                'radicaciones.descripcion_ocurrido as descripcionOcurrido',
                'radicaciones.responsable as responsable',
                'radicaciones.cargo as cargo',
                'radicaciones.quien_reporta as quienReporta',
            )
            ->first();
        $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success",
         "radicadoData" => $radicadoData
        ]; 
    } catch(\Exception $e) {
        $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error","radicadoData"=>$radicadoData]; 
    }
    return json_encode($mensaje);
}
    public function calcularValorRadicadoCondescuentos($id,$idContrato)  {
        // $datos=json_decode($_POST['data']);
        $porcentaje_descuento=0;
        $porcentaje_administracion=0;
        $porcentaje_imprevistos=0;
        $porcentaje_utilidad=0;
        $porcentaje_aui=0;
        try {
            $registroRadicado = radicaciones::where('id', $id)->first();
            if ($registroRadicado) {
                # code...
                $informacionFactura = contratos_totales::where('idContrato', $idContrato)->orderBy('id', 'desc')->first();
                // dd($informacionFactura);
                if ($informacionFactura) {              
                    $porcentaje_descuento=$informacionFactura->porcentaje_descuento;
                    $porcentaje_administracion=$informacionFactura->porcentaje_administracion;
                    $porcentaje_imprevistos=$informacionFactura->porcentaje_imprevistos;
                    $porcentaje_utilidad=$informacionFactura->porcentaje_utilidad;
                    $porcentaje_aui=floatval($porcentaje_administracion)+floatval($porcentaje_imprevistos)+floatval($porcentaje_utilidad);
                } 
                $valorRadicado=floatval($registroRadicado->valorRadicado);
                //obtener descuento
                $descuento=$valorRadicado*(floatval($porcentaje_descuento)/100);
                //obtener adminstrativo
                $administracion=$valorRadicado*(floatval($porcentaje_administracion)/100);
                //obtener imprevistos
                $imprevistos=$valorRadicado*(floatval($porcentaje_imprevistos)/100);
                //obtener utilidad
                $utilidad=$valorRadicado*(floatval($porcentaje_utilidad)/100); 
                $ValorRadicadoConDescuento=$valorRadicado-$descuento;
                //   dd();
                //obtener utilidad
                $aui= $ValorRadicadoConDescuento*(floatval($porcentaje_aui)/100); 
                $ValorRadicadoTotalConDescuentos=$ValorRadicadoConDescuento+$aui;
                $registroRadicado->valor_radicado_total=$ValorRadicadoTotalConDescuentos;
                $registroRadicado->save();
                //   dd($ValorRadicadoTotalConDescuentos);
            }
              $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se ejecuto consulta ","Tipo"=>"success","ValorRadicadoTotalConDescuentos"=>$ValorRadicadoTotalConDescuentos]; 
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosAccesoriosRadicado() {
        $datos = json_decode($_POST['data']);
        $accesorios_adjuntos="";
        try {
            $accesorios_adjuntos=DB::table('radicaciones_adjuntos')
                                ->selectRaw('radicaciones_adjuntos.*')
                                ->leftjoin('accesorios_radicados_adjuntos', 'accesorios_radicados_adjuntos.id_adjunto', '=', 'radicaciones_adjuntos.id')
                                ->leftjoin('accesorios_radicaciones', 'accesorios_radicaciones.id', '=', 'accesorios_radicados_adjuntos.id_accesorio')
                                ->where('accesorios_radicados_adjuntos.id_accesorio','=',$datos->idAccesorio)
                                ->get();          
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success", "accesorios_adjuntos" => $accesorios_adjuntos];
        } catch (\Throwable $th) {
            //throw $th;
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte al administrador del sistema.","Tipo"=>"error", "accesorios_adjuntos" => $accesorios_adjuntos];
            // dd($th);
        }
        return json_encode($mensaje);
    }
    public function ListarAdjuntosXtipoDocumentoRadicacion()
    {
        $datos=json_decode($_POST['data']);
        $listarAdjuntos=[];
        $listarAdjuntosRadicacion=[];
        $listarAdjuntosIngenieria=[];
        try {
        $listarAdjuntosRadicacion=DB::table('radicaciones_adjuntos')->distinct()
                                ->where('idRadicacion',$datos->id_radicacion)
                                ->where('tipoDocumento',$datos->tipo_documento)
                                ->get()->toArray();
        $listarAdjuntosIngenieria=DB::table('ingenierias_adjuntos')->distinct()
                    ->where('id_radicacion',$datos->id_radicacion)
                    ->where('tipo_documento',$datos->tipo_documento)
                    ->get()->toArray();  
    //    dd($listarAdjuntosIngenieria);                     
        $listarAdjuntos = array_merge($listarAdjuntosRadicacion, $listarAdjuntosIngenieria);           
        $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success","listarAdjuntosIngenierias"=>$listarAdjuntos];                         
        } catch (\Throwable $th) {
        //  dd($th);
        $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error","listarAdjuntosIngenierias"=>$listarAdjuntos]; 
        }
        return json_encode($mensaje);
    }
    public function eliminarArchivoModuloRadicado()
    {
        $datos=json_decode($_POST['data']);
        // dd()
        try {
                $id=$datos->id; 
                // Buscar el registro según el ID
                $registro = radicaciones_adjuntos::findOrFail($id);
                //  dd($registro);
                if (in_array((int) $registro->tipoDocumento, self::TIPOS_DOCUMENTO_ORDENES_COMPRA) && !$this->puedeGestionarOrdenesCompra()) {
                    return json_encode(["Titulo"=>"Alerta","Respuesta"=>"No tiene permisos para eliminar ordenes de compra.","Tipo"=>"warning"]);
                }
                if ($registro) {
                    # code...
                    // Obtener la ruta del archivo
                    $rutaArchivo = str_replace('https://skala.sodeker.com/storage/', '', $registro->url);
                    // Eliminar el archivo del sistema de archivos
                    Storage::delete($rutaArchivo);
                    // Eliminar el registro de la base de datos
                    $registro->delete();
                    $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó de manera correcta","Tipo"=>"success"];                         
                }else {
                    $mensaje = ["Titulo"=>"Información","Respuesta"=>"El archivo no se encuentra en el servidor de datos ","Tipo"=>"info"];  
                }
        } catch (\Throwable $th) {
            //throw $th;
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosPerfilesRadicado() {
        $datos = json_decode($_POST['data']);
        $perfiles_adjuntos="";
        try {
            $perfiles_adjuntos=DB::table('radicaciones_adjuntos')
                                ->selectRaw('radicaciones_adjuntos.*')
                                ->leftjoin('perfiles_radicaciones_adjuntos', 'perfiles_radicaciones_adjuntos.id_adjunto', '=', 'radicaciones_adjuntos.id')
                                ->leftjoin('perfiles_radicaciones', 'perfiles_radicaciones.id', '=', 'perfiles_radicaciones_adjuntos.id_perfil')
                                ->where('perfiles_radicaciones_adjuntos.id_perfil','=',$datos->idPerfil)
                                ->get();          
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success", "perfiles_adjuntos" => $perfiles_adjuntos];
        } catch (\Throwable $th) {
            //throw $th;
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte al administrador del sistema.","Tipo"=>"error", "perfiles_adjuntos" => $perfiles_adjuntos];
            //  dd($th);
        }
        return json_encode($mensaje);
    }
    public function listarVidriosxContrato(){
        $datos = json_decode($_POST['data']);
        try {
            $MaestrasReferenciasContratosVidriosController =new MaestrasReferenciasContratosVidriosController();
            $MaestrasReferenciasContratosVidriosController->obtenerReferenciaVidriosContratosLines();
            // $vidrios = DB::table('contratos_lines')
            //             ->select(DB::raw("DISTINCT(campo24) AS vidrio"))
            //             ->where('idContrato','=',$datos->idContrato)
            //             ->where('campo24','!=','Sin definir')
            //             ->get();
            // if (count($vidrios) == 0) {
            //     $vidrios = DB::table('vidrios_cotizaciones_saps')
            //             ->selectRaw("descripcion as vidrio")             
            //             ->get();
            // }
            $vidrios=DB::table('maestras_referencias_contratos_vidrios')
                    ->selectRaw('descripcion as vidrio, id')
                    ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success",               
                        "vidrios" => $vidrios];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con al administrador del sistema.","Tipo"=>"error","vidrios" => $vidrios];
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosVidriosPanlesRadicado() {
        $datos = json_decode($_POST['data']);
        $adjuntos="";
        try {
            if ($datos->tipo_opcion=='1') {
                $adjuntos=DB::table('radicaciones_adjuntos')
                            ->selectRaw('radicaciones_adjuntos.*')
                            ->leftjoin('vidrios_radicaciones_adjuntos', 'vidrios_radicaciones_adjuntos.id_adjunto', '=', 'radicaciones_adjuntos.id')
                            ->leftjoin('vidrios_paneles_radicaciones', 'vidrios_paneles_radicaciones.id', '=', 'vidrios_radicaciones_adjuntos.id_vidrio')
                            ->where('vidrios_radicaciones_adjuntos.id_vidrio','=',$datos->id)
                            ->get()->toArray();  
            }else if ($datos->tipo_opcion=='2') {
                $adjuntos=DB::table('radicaciones_adjuntos')
                                ->selectRaw('radicaciones_adjuntos.*')
                                ->leftjoin('paneles_radicaciones_adjuntos', 'paneles_radicaciones_adjuntos.id_adjunto', '=', 'radicaciones_adjuntos.id')
                                ->leftjoin('vidrios_paneles_radicaciones', 'vidrios_paneles_radicaciones.id', '=', 'paneles_radicaciones_adjuntos.id_panel')
                                ->where('paneles_radicaciones_adjuntos.id_panel','=',$datos->id)
                                ->get()->toArray();  
            }else{
                $adjuntosa=DB::table('radicaciones_adjuntos')
                                ->selectRaw('radicaciones_adjuntos.*')
                                ->leftjoin('vidrios_radicaciones_adjuntos', 'vidrios_radicaciones_adjuntos.id_adjunto', '=', 'radicaciones_adjuntos.id')
                                ->leftjoin('vidrios_paneles_radicaciones', 'vidrios_paneles_radicaciones.id', '=', 'vidrios_radicaciones_adjuntos.id_vidrio')
                                ->where('vidrios_radicaciones_adjuntos.id_vidrio','=',$datos->id)
                                ->get()->toArray();  
                $adjuntosb=DB::table('radicaciones_adjuntos')
                        ->selectRaw('radicaciones_adjuntos.*')
                        ->leftjoin('paneles_radicaciones_adjuntos', 'paneles_radicaciones_adjuntos.id_adjunto', '=', 'radicaciones_adjuntos.id')
                        ->leftjoin('vidrios_paneles_radicaciones', 'vidrios_paneles_radicaciones.id', '=', 'paneles_radicaciones_adjuntos.id_panel')
                        ->where('paneles_radicaciones_adjuntos.id_panel','=',$datos->id)
                        ->get()->toArray();                 
                $adjuntos=array_merge($adjuntosa,$adjuntosb);
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success", "adjuntos" => $adjuntos];
        } catch (\Throwable $th) {
            //throw $th;
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte al administrador del sistema.","Tipo"=>"error", "adjuntos" => $adjuntos];
            //  dd($th);
        }
        return json_encode($mensaje);
    }
    // Carpetas de ordenes de compra del radicado: accesorios, aluminio, cristal y paneles
    private const TIPOS_DOCUMENTO_ORDENES_COMPRA = [51, 61, 71, 81];

    /**
     * Roles que no cargan ni eliminan las ordenes de compra de un radicado,
     * aunque el radicado sea suyo.
     */
    private function puedeGestionarOrdenesCompra(): bool
    {
        $rol = optional(optional(Auth::user())->roles->first())->name;

        return !in_array($rol, [
            'directorobra',
            'coordinador_obra',
            'residente_obra',
            'supervisorObra',
            'asesor',
            'encargado_post_venta',
        ]);
    }

    public function CrearAdjuntoOrdenCarpetaRadicado(Request $request) {
        // $datos=json_decode($_POST['data']);
        if (!$this->puedeGestionarOrdenesCompra()) {
            return json_encode(["Titulo"=>"Alerta","Respuesta"=>"No tiene permisos para subir ordenes de compra.","Tipo"=>"warning"]);
        }
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        $string = $request->data;
        $datos = json_decode($string);
        try {
            $fecha=date('Y-m-d');
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $nombreCompletoArchivo = $file->getClientOriginalName();
                    $nombreArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                    $nombreArchivo= $this->limpiarNombreArchivo($nombreArchivo);
                    $extension = $file->getClientOriginalExtension();
                    $tamañoEnBytes = $file->getSize();
                    $tamañoEnMegas = $tamañoEnBytes / 1048576;
                    $nombreAlmacenado = str_replace(' ', '_', $nombreArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                    // Almacenar en el sistema de archivos (puedes cambiar 'documentos' por tu directorio deseado)
                    $file->storeAs('documentos', $nombreAlmacenado);
                    $parteUrl = $hostWithProtocol . '/storage/documentos/';
                    $fecha = date('Y-m-d');
                    if (!isset($datos->nombre)) {
                        $datos->nombre = $nombreArchivo;
                    }
                    $registroAdjunto=radicaciones_adjuntos::create([
                        'nombre' => $nombreArchivo,
                        'url' => $parteUrl . $nombreAlmacenado,
                        'extension' => strtolower($extension),
                        'idRadicacion' => $datos->idRadicacion,
                        'fechaVigencia' => $fecha,
                        'tamanomb' => round($tamañoEnMegas, 2),
                        'tipoDocumento' => $datos->idTipoDocumento
                    ]);                  
                }
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó de manera correcta","Tipo"=>"success"]; 
            }else{
                $mensaje = ["Titulo"=>"Información","Respuesta"=>"Por favor suba un archivo para continuar","Tipo"=>"info"]; 
            }
        } catch(\Exception $e) {
            //  dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function CrearAdjuntoRemisionCarpetaRadicado(Request $request) {
        // $datos=json_decode($_POST['data']);
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        $string = $request->data;
        $datos = json_decode($string);
        $idOrden = $datos->idOrden ?? null;
        try {
            $fecha=date('Y-m-d');
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $nombreCompletoArchivo = $file->getClientOriginalName();
                    $nombreArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                    $nombreArchivo= $this->limpiarNombreArchivo($nombreArchivo);
                    $extension = $file->getClientOriginalExtension();
                    $tamañoEnBytes = $file->getSize();
                    $tamañoEnMegas = $tamañoEnBytes / 1048576;
                    $nombreAlmacenado = str_replace(' ', '_', $nombreArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                    // Almacenar en el sistema de archivos (puedes cambiar 'documentos' por tu directorio deseado)
                    $file->storeAs('documentos', $nombreAlmacenado);
                    $parteUrl = $hostWithProtocol . '/storage/documentos/';
                    $fecha = date('Y-m-d');
                    if (!isset($datos->nombre)) {
                        $datos->nombre = $nombreArchivo;
                    }
                    $registroAdjunto=radicaciones_adjuntos::create([
                        'nombre' => $nombreArchivo,
                        'url' => $parteUrl . $nombreAlmacenado,
                        'extension' => strtolower($extension),
                        'idRadicacion' => $datos->idRadicacion,
                        'fechaVigencia' => $fecha,
                        'tamanomb' => round($tamañoEnMegas, 2),
                        'tipoDocumento' => $datos->idTipoDocumento,
                        'idOrdenProduccion' => $idOrden,
                    ]);
                }
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó de manera correcta","Tipo"=>"success"]; 
            }else{
                $mensaje = ["Titulo"=>"Información","Respuesta"=>"Por favor suba un archivo para continuar","Tipo"=>"info"]; 
            }
        } catch(\Exception $e) {
             dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function GenerarOkProduccion() {
        $datos = json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $idRadicado = $datos -> id;
        $fecha = date('Y-m-d H:i:s');
        // $horaActual = date('H:i:s');
        try {
            $radicado = radicaciones::find($idRadicado);
            if ($radicado) {
                $radicado -> estado = 10;
                $radicado -> fecha_time_ok_produccion = $fecha; 
                // $radicado -> horaOkproduccion = $horaActual;
                // $radicado->updated_at=$fechaTime;
                $radicado -> save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se aprobo el radicado correctamente","Tipo"=>"success", "confirmaciones" => $confirmaciones];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            // dd($th);
        }
        return json_encode($mensaje);
    }
    public function BuscarInformacionRadicada(){
        $datos = json_decode($_POST['data']); 
        try {
            // Suponiendo que $idItemContrato es tu variable con el valor deseado.
            $idItemContrato = $datos -> idItemContrato; // Asumimos que este es el valor que tienes
            // Paso 1: Obtener los IDs de radicaciones_items donde idItemContrato coincide con $idItemContrato
            $idsRadicacion = radicaciones_items::where('idItemContrato', $idItemContrato)
                                        ->pluck('id');
            // Paso 2: Utilizar esos IDs para buscar en radicaciones_items_detalles
            $detalles = radicaciones_items_detalles::whereIn('idItemRadicacion', $idsRadicacion)
                                            ->get();
            // Paso 3: Sumar los valores de 'cantidad' y 'area'
            $totalCantidad = $detalles->sum('cantidad');
            $totalArea = $detalles->sum('area');
            // dd("Total Cantidad: " . $totalCantidad . " --- Total area: " . $totalArea);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se obtuvo la información correctamente","Tipo"=>"success", "areaRadicada" => $totalArea];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function ListarInformacionRadicado() {
        try {
        } catch (\Throwable $th) {
        }
    }
    public function CambiarValorRadicado() {
        $datos = json_decode($_POST['data']);
        try {
            $radicado = radicaciones::find($datos -> idRadicado);
            $radicado -> valorRadicado = $datos -> valorRadicado -> subtotal;
            $radicado -> valor_radicado_total = $datos -> valorRadicado -> total;
            $radicado -> save();
        } catch (\Throwable $th) {
            dd($th);
        }
    }
    public function ObtenerDatosExportarRadicados(Request $request) {
        $datos = json_decode($_POST['data']);
        try {
            $request->session()->put('radicados',$datos->registros);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta con éxito","Tipo"=>"success"];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }


    public function RadicadosExport(Request $request){
        $registros = $request->session()->get('radicados');
        $radicados=json_decode($registros);

        $radicados_data = [];

        foreach ($radicados as $radicado) { // Iterar por referencia sobre cada radicado
            if ($radicado->idTipo == 3) {
                // Consultar la tabla radicaciones y obtener los campos necesarios
                $radicacion = DB::table('radicaciones')
                    ->where('id', $radicado->id) // Asegúrate de ajustar el campo id según corresponda
                    ->select(
                        'radicado_material_reponer',
                        'orden_produccion',
                        'pedido_vidrio',
                        'descripcion_ocurrido',
                        'responsable',
                        'cargo',
                        'quien_reporta',
                        DB::raw('CASE WHEN estado_facturacion = 0 THEN "NO" WHEN estado_facturacion = 1 THEN "SI" ELSE NULL END as estado_facturacion')
                    )
                    ->first(); // Obtenemos un solo registro, asumiendo que la relación es 1 a 1
                
                    // Si se encuentra una radicación, añadir los datos al radicado
                    if ($radicacion) {
                        $radicado->radicado_material_reponer = $radicacion->radicado_material_reponer;
                        $radicado->orden_produccion = $radicacion->orden_produccion;
                        $radicado->pedido_vidrio = $radicacion->pedido_vidrio;
                        $radicado->descripcion_ocurrido = $radicacion->descripcion_ocurrido;
                        $radicado->responsable = $radicacion->responsable;
                        $radicado->cargo = $radicacion->cargo;
                        $radicado->quien_reporta = $radicacion->quien_reporta;
                        $radicado->estado_facturacion = $radicacion->estado_facturacion;
                    }
                    
            }
        }


        // dd($radicados);
        $export = new RadicadosExport($radicados);
        // Invoca el método buildSpreadsheet para obtener la hoja de cálculo
        $spreadsheet = $export->buildSpreadsheet();
        // Descargar la hoja de cálculo en formato XLSX
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        // Descargar la hoja de cálculo en formato XLSX
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $request->session()->forget('radicados');
        return response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename=skala_radicados_.xlsx',
            ]
        );
    }

    public function EliminarArchivoModuloRadicadoRemision() {
        $datos = json_decode($_POST['data']);
        try {
            $registro = radicaciones_adjuntos::find($datos->id);
            $registro->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el archivo de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }

    public function BuscarDiferenciasTotalesRadicados() {
        try {
            $radicados = radicaciones::where('estado', '!=', 6)->get();

            $diferencias = [];

            foreach ($radicados as $radicado) {
                $id_radicado = $radicado->id;
                $id_contrato = $radicado->idContrato;
                
                $totales_contrato = contratos_totales::where('idContrato', $id_contrato)->first();

                $porcentaje_administracion = $totales_contrato->porcentaje_administracion ?? 0;
                $porcentaje_imprevistos = $totales_contrato->porcentaje_imprevistos ?? 0;
                $porcentaje_utilidad = $totales_contrato->porcentaje_utilidad ?? 0;

                $porcentaje_aui = floatval($porcentaje_administracion) + floatval($porcentaje_imprevistos) + floatval($porcentaje_utilidad);


                $items_radicado = radicaciones_items::where('idRadicacion', $id_radicado)->where('estadoItem', 1)->get();

                $valor_radicado = 0;

                foreach ($items_radicado as $item) {
                    $id_item_contrato = $item->idItemContrato;

                    $item_contrato = contratos_lines::where('id', $id_item_contrato)->first();

                    if ($item_contrato !== null) {

                        $tipo_liquidacion = $item_contrato->tipoLiquidacion;
                        $porcentaje_descuento = $item_contrato->porcentaje_descuento ?? 0;

                        if ($tipo_liquidacion == 1) {
                            $valor_item = $item->valorxM2;
                        }else if ($tipo_liquidacion == 2) {
                            $valor_item = $item->valorxCantidad;
                        }else {
                            $valor_item = $item->valorxCantidad;
                        }

                        $valor_aiu = $valor_item * ($porcentaje_aui / 100);
                        $valor_item = $valor_item + $valor_aiu;
                        $valor_descuento = $valor_item * ($porcentaje_descuento / 100);
                        $valor_item = $valor_item - $valor_descuento;
                        
                        $valor_radicado += $valor_item;
                    }

                }

                $total_radicado = $radicado->valor_radicado_total;

                $diferencia = (float) $valor_radicado - (float) $total_radicado;

                if ((abs($diferencia) > 20000 || abs($diferencia) < -20000) && $radicado->idTipo == 1) {
                    $diferencias[] = [
                        'idRadicado'     => $id_radicado,
                        'consecutivo'    => $radicado->consecutivo,
                        'valorRadicado'  => (float) $valor_radicado,
                        'totalRadicado_db'  => (float) $total_radicado,
                        'diferencia'     => number_format($diferencia, 2, ',', '.')
                    ];
                }


            }

            return response()->json([
                'status' => 'success',
                'total' => count($diferencias),
                'diferencias' => $diferencias,
            ]);

        } catch (\Throwable $th) {
            dd($th);
        }
    }
    public function BuscarPlanosRadicado(){
        $datos = json_decode($_POST['data']);
        $consecutivo_radicado = $datos->consecutivo_radiado;
        $modulo = $datos->modulo ?? null;
        $adjuntos = [];
        try {
            //buscar el consecutivo en radicaciones si existe el codigo buscar los adjuntos
            $idRadicado = DB::table('radicaciones')
                ->where('consecutivo', 'like', '%' . $consecutivo_radicado . '%')
                ->pluck('id');

            if ($idRadicado->count() > 1) {
                return response()->json([
                    'status'  => 'warning',
                    'title'   => 'Alerta',
                    'message' => 'Se encontraron múltiples radicados con el mismo consecutivo. Por favor, complete el código para continuar.',
                ]);
            }
            if ($idRadicado->count() == 1) {
                $id = $idRadicado->first();
                if ($modulo == 'control-vidrio') {
                    $adjuntos = DB::table('ingenierias_adjuntos')
                        ->whereIn('tipo_documento', [2, 7])
                        ->where('id_radicacion', $id)
                        ->get();
                } else {
                    $adjuntos = DB::table('ingenierias_adjuntos')
                        ->where('tipo_documento', 2)
                        ->where('id_radicacion', $id)
                        ->get();
                }
            }
            return response()->json([
                'status'  => 'success',
                'title'   => 'Éxito',
                'message' => 'Se encontraron los planos asociados al radicado.',
                'adjuntos' => $adjuntos,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'status'  => 'error',
                'title'   => 'Error',
                'message' => 'Algo salió mal, contáctese con el administrador del sistema.',
            ]);
        }
    }
}
