<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\ingenierias_responsables;
use App\Models\radicaciones;
use App\Models\seguimientos_radicados;
use App\Models\respuestas_seguimientos_radicados;
use App\Models\contratos;
use App\Models\contratos_lines;
use App\Models\radicaciones_items_detalles;
use App\Models\radicaciones_items;
use App\Models\ingenierias_adjuntos;
use App\Models\User;
use App\Models\ordenes_produccion_adjuntos;
use App\Models\radicaciones_compras;
use App\Models\ordenes_produccion_detalles;
use App\Models\ordenes_produccion_radicados;
use App\Models\produccion_sistemas;
use App\Models\radicaciones_pintura;
use App\Models\radicaciones_suspensiones;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

use App\Exports\IngenieriaExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\globalController;
use App\Http\Controllers\RadicacionComprasController;
use Illuminate\Support\Facades\Log;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Reader\Exception as ReaderException;
//modelo de contol de pintura
use App\Models\control_pintura_lines;
use App\Models\control_pintura;

use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use App\Models\IngenieriasAdjuntos;
use Illuminate\Support\Facades\Storage;


date_default_timezone_set('America/Bogota');
class IngenieriasController extends Controller 
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('ingenierias.index');
    }
    public function ListarRadicadosIngenieria(){
        $programadas="";
        $usuarios="";
        $idUser="";
        $Tipouser = Auth::user()->roles->first()->name;
        // Estado del tab que se esta viendo. Solo se traen los radicados de ese
        // tab; los contadores de la cabecera siguen siendo de todo el universo.
        $estadoLista = $this->EstadoListaPedido($Tipouser);
        $idUsuario = Auth::user()->id;
        $contadorProgamados=0;
        $contadorEnproceso=0;
        $contadorFinalizado=0;
        $contadorAprobado=0;
        $contadorNoAprobado=0;
        $contadorTotal=0;
        $contadorPendiente=0;
        $usuariosIngenieria="";
        $areaPendientes=0;
        $valorPendientes=0;
        $areaProgramados=0;
        $valorProgramados=0;
        try {
            $usuarios=DB::table('users')
                    ->selectRaw('id,name')
                    ->get();
            $usuariosIngenieria=DB::table('users')
                                ->select('users.id','users.name')
                                ->LeftJoin('role_user', 'role_user.user_id', '=', 'users.id')
                                ->LeftJoin('roles', 'roles.id', '=', 'role_user.role_id')
                                ->where('roles.id','=',7)
                                ->orWhere('roles.id','=',16)
                                ->get();
            $idUser=Auth::user()->id;
            $contadorPendiente=DB::table('radicaciones')
                            ->where('radicaciones.estado', '=', 1)
                            ->where('consecutivo', '!=', null)
                            ->where('radicaciones.enviado', '=', 1)
                            ->whereNotIn('radicaciones.idLinea', [2, 6])
                            ->count();
            
            if ($this->SoloVeSuspensionesPropias($Tipouser)) {
                // Estos roles entran al módulo solo a resolver las suspensiones
                // de las que quedaron como responsables: ven ese radicado y nada
                // más, sin indicadores de cabecera.
                $subTotales = DB::table('radicaciones_items_detalles as rid')
                    ->join('radicaciones_items as ri', 'ri.id', '=', 'rid.idItemRadicacion')
                    ->where('ri.estadoItem', 1)
                    ->where('rid.estado', 1)
                    ->selectRaw('ri.idRadicacion, SUM(rid.area) as suma_valor')
                    ->groupBy('ri.idRadicacion');

                $radicados = DB::table('radicaciones as r')
                    ->join('radicaciones_suspensiones as s', function ($join) use ($idUsuario) {
                        $join->on('s.id_radicacion', '=', 'r.id')
                            ->where('s.id_responsable', '=', $idUsuario)
                            ->where('s.estado', '=', radicaciones_suspensiones::ESTADO_ACTIVA);
                    })
                    ->leftJoinSub($subTotales, 'tot', function ($join) {
                        $join->on('tot.idRadicacion', '=', 'r.id');
                    })
                    ->leftJoin('contratos as c', 'r.idContrato', '=', 'c.id')
                    ->leftJoin('municipios as m', 'm.id_municipio', '=', 'c.idMunicipio')
                    ->leftJoin('obras as o', 'c.idObra', '=', 'o.id')
                    ->leftJoin('lineas_ingenieria as li', 'li.id', '=', 'r.idLineaIng')
                    ->where('r.estado', radicaciones_suspensiones::ESTADO_RADICADO_SUSPENDIDO)
                    ->selectRaw('
                        r.id,
                        r.consecutivo as codigo,
                        r.fechaCrea as fechaRadicado,
                        r.fecha_ok_tecnico as fechaOkTecnico,
                        r.fecha_ok_ingenieria as fechaOkIngenieria,
                        o.nombre as obra,
                        r.nombresResponsables,
                        r.fecha_inicio_ingenieria,
                        r.dias_tecnico,
                        r.dias_ingenieria,
                        r.dias_totales_ingenieria,
                        r.id_responsable_revisa_ingenieria,
                        r.estado,
                        m.municipio as nomMunicipio,
                        r.valorRadicado as valorBase,
                        r.valor_radicado_total as valorRadicado,
                        ROUND(IFNULL(tot.suma_valor,0),2) as suma_valor,
                        li.descripcion as descripcionLineaIng
                    ')
                    ->get();

                $totalSumaArea = 0;
                $totalSumaValor = 0;
                $totalPendientes = 0;
                $totalProgramados = 0;
                $totalmensual = 0;
                $contadorPendiente = 0;
            } elseif ($Tipouser == 'admin' || $Tipouser == 'lideringenieria' || $Tipouser == 'auxiliaringenieria' || $Tipouser == 'asistenteproduccion' || $Tipouser == 'liderproduccion') {
                    // $query = DB::table('radicaciones')
                    //     ->select('radicaciones.id', 
                    //             'radicaciones.consecutivo as codigo',
                    //             'radicaciones.fechaCrea as fechaRadicado',
                    //             'radicaciones.fecha_ok_tecnico as fechaOkTecnico',
                    //             'radicaciones.fecha_ok_ingenieria as fechaOkIngenieria',
                    //             'radicaciones.valorRadicado', 
                    //             'obras.nombre as obra',
                    //             'radicaciones.nombresResponsables',
                    //             'radicaciones.fecha_inicio_ingenieria',
                    //             'radicaciones.dias_tecnico',
                    //             'radicaciones.dias_ingenieria',
                    //             'radicaciones.dias_totales_ingenieria',
                    //             'radicaciones.id_responsable_revisa_ingenieria',
                    //             'radicaciones.estado',
                    //             'radicaciones.valorRadicado as valorBase',
                    //             'radicaciones.valor_radicado_total as valorRadicado',
                    //             'municipios.municipio as nomMunicipio',
                    //             DB::raw('ROUND(IFNULL(suma_valor, 0), 2) AS suma_valor'),
                    //             'lineas_ingenieria.descripcion AS descripcionLineaIng')
                    //     ->leftJoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                    //     ->leftJoin('municipios', 'municipios.id_municipio', '=', 'contratos.idMunicipio')
                    //     ->leftJoin('obras', 'contratos.idObra', '=', 'obras.id')
                    //     ->leftJoin('lineas_ingenieria', 'lineas_ingenieria.id', '=', 'radicaciones.idLineaIng')
                    //     ->leftJoin(DB::raw('(SELECT idRadicacion, ROUND(SUM(area), 2) AS suma_valor
                    //                         FROM radicaciones_items_detalles
                    //                         LEFT JOIN radicaciones_items ON radicaciones_items.id = radicaciones_items_detalles.idItemRadicacion
                    //                         GROUP BY idRadicacion) AS radicaciones_items_suma'),
                    //                 'radicaciones.id', '=', 'radicaciones_items_suma.idRadicacion')
                    //     ->where('radicaciones.enviado', '=', 1)
                    //     ->whereNotIn('radicaciones.idLinea', [2, 6])
                    //     ->get();
                    // $radicados = $query;
                    // $totales = DB::table('radicaciones')
                    //         ->select('radicaciones.id',
                    //                 'radicaciones.consecutivo as codigo',
                    //                 'radicaciones.fechaCrea as fechaRadicado',
                    //                 'radicaciones.fecha_ok_tecnico as fechaOkTecnico',
                    //                 'radicaciones.fecha_ok_ingenieria as fechaOkIngenieria',
                    //                 'radicaciones.valorRadicado', 
                    //                 'obras.nombre as obra',
                    //                 'radicaciones.nombresResponsables',
                    //                 'radicaciones.fecha_inicio_ingenieria',
                    //                 'radicaciones.dias_tecnico',
                    //                 'radicaciones.dias_ingenieria',
                    //                 'radicaciones.dias_totales_ingenieria',
                    //                 'radicaciones.id_responsable_revisa_ingenieria',
                    //                 'radicaciones.estado',
                    //                 'radicaciones.valorRadicado as valorBase',
                    //                 'radicaciones.valor_radicado_total as valorRadicado',
                    //                 'municipios.municipio as nomMunicipio',
                    //                 DB::raw('IFNULL(suma_valor, 0) AS suma_valor'),
                    //                 'lineas_ingenieria.descripcion AS descripcionLineaIng')
                    //         ->leftJoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                    //         ->leftJoin('municipios', 'municipios.id_municipio', '=', 'contratos.idMunicipio')
                    //         ->leftJoin('obras', 'contratos.idObra', '=', 'obras.id')
                    //         ->leftJoin('lineas_ingenieria', 'lineas_ingenieria.id', '=', 'radicaciones.idLineaIng')
                    //         ->leftJoin(DB::raw('(SELECT idRadicacion, ROUND(SUM(area), 2) AS suma_valor
                    //                             FROM radicaciones_items_detalles
                    //                             LEFT JOIN radicaciones_items ON radicaciones_items.id = radicaciones_items_detalles.idItemRadicacion
                    //                             GROUP BY idRadicacion) AS radicaciones_items_suma'),
                    //                     'radicaciones.id', '=', 'radicaciones_items_suma.idRadicacion')
                    //         ->where('radicaciones.enviado', '=', 1)
                    //         ->whereNotIn('radicaciones.estado', [4, 6, 9])
                    //         ->whereNotIn('radicaciones.idLinea', [2, 6])
                    //         ->get();
                    // // $totalSumaArea = round($totales -> sum('suma_valor'), 2);
                    // // $totalSumaValor = round($totales -> sum('valorRadicado'), 2);
                    // $totalPendientes = radicaciones::where('estado', 1)->where('enviado', '=', 1)->count();
                    // $totalProgramados = radicaciones::where('estado', 2)->where('enviado', 1)->count();

                    // $totalSumaArea = $totales->sum(function($item) {
                    //     return (float) $item->suma_valor;
                    // });

                    // $totalSumaValor = $totales->sum(function($item) {
                    //     return (float) $item->valorRadicado;
                    // });

                    // $now = Carbon::now();
                    // $month = $now->month;
                    // $year = $now->year;
                    // $totalmensual = radicaciones::whereYear('fecha_ok_tecnico', $year)
                    //     ->whereMonth('fecha_ok_tecnico', $month)
                    //     ->where('enviado', 1)
                    //     ->count();

                $subTotales = DB::table('radicaciones_items_detalles as rid')
                    ->join('radicaciones_items as ri', 'ri.id', '=', 'rid.idItemRadicacion')
                    ->where('ri.estadoItem', 1)
                    ->where('rid.estado', 1)
                    ->selectRaw('ri.idRadicacion, SUM(rid.area) as suma_valor')
                    ->groupBy('ri.idRadicacion');
                //subtotales de area por radicacion // ================= BASE QUERY =================
                $baseQuery = DB::table('radicaciones as r')
                    ->leftJoinSub($subTotales, 'tot', function ($join) {
                        $join->on('tot.idRadicacion', '=', 'r.id');
                    })
                    ->leftJoin('contratos as c', 'r.idContrato', '=', 'c.id')
                    ->leftJoin('municipios as m', 'm.id_municipio', '=', 'c.idMunicipio')
                    ->leftJoin('obras as o', 'c.idObra', '=', 'o.id')
                    ->leftJoin('lineas_ingenieria as li', 'li.id', '=', 'r.idLineaIng')
                    ->where('r.enviado', 1)
                    ->whereNotIn('r.idLinea', [2,6]);

                // ================= RADICADOS =================
                $radicados = $this->FiltrarPorEstadoLista(clone $baseQuery, $estadoLista)
                    ->selectRaw('
                        r.id,
                        r.consecutivo as codigo,
                        r.fechaCrea as fechaRadicado,
                        r.fecha_ok_tecnico as fechaOkTecnico,
                        r.fecha_ok_ingenieria as fechaOkIngenieria,
                        o.nombre as obra,
                        r.nombresResponsables,
                        r.fecha_inicio_ingenieria,
                        r.dias_tecnico,
                        r.dias_ingenieria,
                        r.dias_totales_ingenieria,
                        r.id_responsable_revisa_ingenieria,
                        r.estado,
                        m.municipio as nomMunicipio,
                        r.valorRadicado as valorBase,
                        r.valor_radicado_total as valorRadicado,
                        ROUND(IFNULL(tot.suma_valor,0),2) as suma_valor,
                        li.descripcion as descripcionLineaIng
                    ')
                    ->get();

                // ================= TOTALES (MYSQL, no PHP) =================
                // Criterios de los indicadores de la cabecera.
                //   Pendientes  : creados, todavía sin programar.
                //   Programados : en estado programado o con responsables ya
                //                 asignados (tener responsable implica que el
                //                 radicado ya se programó), siempre que
                //                 ingeniería no lo haya cerrado todavía. Los
                //                 responsables no se borran al cerrar, así que
                //                 sin mirar fecha_hora_fin_ingenieria un
                //                 radicado finalizado seguiría contando.
                // Se usa EXISTS y no un JOIN a ingenierias_responsables para
                // que un radicado con dos responsables no se cuente dos veces.
                $tieneResponsables = 'EXISTS (SELECT 1 FROM ingenierias_responsables ir WHERE ir.idRadicado = r.id)';
                $pendientes        = 'r.estado = 1';
                $programados       = "(r.estado = 2 OR {$tieneResponsables})"
                                   . ' AND r.fecha_hora_fin_ingenieria IS NULL';

                // Un solo agregado resuelve los totales generales y el desglose
                // que alimenta los indicadores de la vista.
                $totales = (clone $baseQuery)
                    ->whereNotIn('r.estado', [4,6,9,11])
                    ->selectRaw("
                        SUM(IFNULL(tot.suma_valor,0)) as totalSumaArea,
                        SUM(r.valor_radicado_total) as totalSumaValor,
                        SUM(CASE WHEN ({$pendientes}) THEN IFNULL(tot.suma_valor,0) ELSE 0 END) as areaPendientes,
                        SUM(CASE WHEN ({$pendientes}) THEN IFNULL(r.valor_radicado_total,0) ELSE 0 END) as valorPendientes,
                        SUM(CASE WHEN ({$pendientes}) THEN 1 ELSE 0 END) as cantidadPendientes,
                        SUM(CASE WHEN ({$programados}) THEN IFNULL(tot.suma_valor,0) ELSE 0 END) as areaProgramados,
                        SUM(CASE WHEN ({$programados}) THEN IFNULL(r.valor_radicado_total,0) ELSE 0 END) as valorProgramados,
                        SUM(CASE WHEN ({$programados}) THEN 1 ELSE 0 END) as cantidadProgramados
                    ")
                    ->first();

                $totalSumaArea  = (float) $totales->totalSumaArea;
                $totalSumaValor = (float) $totales->totalSumaValor;

                $areaPendientes   = round((float) $totales->areaPendientes, 2);
                $valorPendientes  = (float) $totales->valorPendientes;
                $totalPendientes  = (int) $totales->cantidadPendientes;

                $areaProgramados  = round((float) $totales->areaProgramados, 2);
                $valorProgramados = (float) $totales->valorProgramados;
                $totalProgramados = (int) $totales->cantidadProgramados;

                $now = Carbon::now();

                $totalmensual = (clone $baseQuery)
                    ->whereYear('r.fecha_ok_tecnico', $now->year)
                    ->whereMonth('r.fecha_ok_tecnico', $now->month)
                    ->count();
            }else{

                $subTotales = DB::table('radicaciones_items_detalles as rid')
                    ->join('radicaciones_items as ri', 'ri.id', '=', 'rid.idItemRadicacion')
                    ->where('ri.estadoItem', 1)
                    ->where('rid.estado', 1)
                    ->selectRaw('ri.idRadicacion, SUM(rid.area) as suma_valor')
                    ->groupBy('ri.idRadicacion');
            
                $baseQuery = DB::table('radicaciones as r')
                    ->join('ingenierias_responsables as ir', function ($join) use ($idUsuario) {
                        $join->on('ir.idRadicado', '=', 'r.id')
                                ->where('ir.idResponsable', '=', $idUsuario);
                    })
                    ->leftJoinSub($subTotales, 'tot', function ($join) {
                        $join->on('tot.idRadicacion', '=', 'r.id');
                    })
                    ->leftJoin('contratos as c', 'r.idContrato', '=', 'c.id')
                    ->leftJoin('municipios as m', 'm.id_municipio', '=', 'c.idMunicipio')
                    ->leftJoin('obras as o', 'c.idObra', '=', 'o.id')
                    ->leftJoin('lineas_ingenieria as li', 'li.id', '=', 'r.idLineaIng')
                    ->where('r.enviado', 1);
            
                // ================= RADICADOS =================
                $radicados = $this->FiltrarPorEstadoLista(clone $baseQuery, $estadoLista)
                    ->selectRaw('
                        DISTINCT r.id,
                        r.consecutivo as codigo,
                        r.fechaCrea as fechaRadicado,
                        r.fecha_ok_tecnico as fechaOkTecnico,
                        r.fecha_ok_ingenieria as fechaOkIngenieria,
                        o.nombre as obra,
                        r.nombresResponsables,
                        r.fecha_inicio_ingenieria,
                        r.dias_tecnico,
                        r.dias_ingenieria,
                        r.dias_totales_ingenieria,
                        r.id_responsable_revisa_ingenieria,
                        r.estado,
                        m.municipio as nomMunicipio,
                        r.valorRadicado as valorBase,
                        r.valor_radicado_total as valorRadicado,
                        ROUND(IFNULL(tot.suma_valor,0),2) as suma_valor,
                        EXISTS (SELECT 1 FROM ingenierias_responsables ir2 WHERE ir2.idRadicado = r.id) as tiene_responsables,
                        r.fecha_hora_fin_ingenieria,
                        li.descripcion as descripcionLineaIng
                    ')
                    ->get();
            
                // ================= TOTALES =================
                $filtrados = $radicados->whereNotIn('estado', [4,6,9,11]);
            
                $totalSumaArea  = $filtrados->sum('suma_valor');
                $totalSumaValor = $filtrados->sum('valorRadicado');
            
                // ================= DESGLOSE POR ESTADO =================
                // Mismos criterios que la rama admin. $radicados ya viene con
                // SELECT DISTINCT, así que un radicado con dos responsables
                // aparece una sola vez.
                $pendientes  = $filtrados->where('estado', 1);
                $programados = $filtrados->filter(function ($radicado) {
                    return ($radicado->estado == 2 || $radicado->tiene_responsables)
                        && $radicado->fecha_hora_fin_ingenieria === null;
                });
            
                $areaPendientes   = round($pendientes->sum('suma_valor'), 2);
                $valorPendientes  = (float) $pendientes->sum('valorRadicado');
                $totalPendientes  = $pendientes->count();
            
                $areaProgramados  = round($programados->sum('suma_valor'), 2);
                $valorProgramados = (float) $programados->sum('valorRadicado');
                $totalProgramados = $programados->count();
            
                // ================= CONTEO MENSUAL =================
                $now = Carbon::now();
            
                $totalmensual = (clone $baseQuery)
                    ->whereYear('r.fecha_ok_tecnico', $now->year)
                    ->whereMonth('r.fecha_ok_tecnico', $now->month)
                    ->distinct('r.id')
                    ->count('r.id');
            }
                    
            
            // }else{
            //     $programados = ingenierias_responsables::where('idResponsable', $idUsuario)->get()
            //         ->pluck('idRadicado')
            //         ->toArray();
            //     $radicados = DB::table('radicaciones')
            //         ->selectRaw('radicaciones.id, radicaciones.consecutivo as codigo,
            //             radicaciones.fechaCrea as fechaRadicado,
            //             radicaciones.fecha_ok_tecnico as fechaOkTecnico,
            //             radicaciones.fecha_ok_ingenieria as fechaOkIngenieria,
            //             radicaciones.valorRadicado, obras.nombre as obra,
            //             radicaciones.nombresResponsables,
            //             radicaciones.fecha_inicio_ingenieria,
            //             radicaciones.dias_tecnico,
            //             radicaciones.dias_ingenieria,
            //             radicaciones.dias_totales_ingenieria,
            //             radicaciones.id_responsable_revisa_ingenieria,
            //             radicaciones.estado,
            //             municipios.municipio as nomMunicipio,
            //             radicaciones.valorRadicado as valorBase,
            //             radicaciones.valor_radicado_total as valorRadicado,
            //             ROUND((SELECT SUM(radicaciones_items_detalles.area) FROM radicaciones_items_detalles
            //             LEFT JOIN radicaciones_items ON radicaciones_items.id = radicaciones_items_detalles.idItemRadicacion
            //             WHERE radicaciones_items.idRadicacion = radicaciones.id), 2) AS suma_valor,
            //             lineas_ingenieria.descripcion AS descripcionLineaIng')
            //         ->leftJoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
            //         ->leftJoin('municipios', 'municipios.id_municipio', '=', 'contratos.idMunicipio')
            //         ->leftJoin('obras', 'contratos.idObra', '=', 'obras.id')
            //         ->leftJoin('lineas_ingenieria', 'lineas_ingenieria.id', '=', 'radicaciones.idLineaIng')
            //         ->whereIn('radicaciones.id', $programados)
            //         ->where('radicaciones.enviado', '=', 1)
            //         ->get();
            //         $totales = DB::table('radicaciones')
            //             ->selectRaw('radicaciones.id, radicaciones.consecutivo as codigo,
            //                 radicaciones.fechaCrea as fechaRadicado,
            //                 radicaciones.fecha_ok_tecnico as fechaOkTecnico,
            //                 radicaciones.fecha_ok_ingenieria as fechaOkIngenieria,
            //                 radicaciones.valorRadicado, obras.nombre as obra,
            //                 radicaciones.nombresResponsables,
            //                 radicaciones.fecha_inicio_ingenieria,
            //                 radicaciones.dias_tecnico,
            //                 radicaciones.dias_ingenieria,
            //                 radicaciones.dias_totales_ingenieria,
            //                 radicaciones.id_responsable_revisa_ingenieria,
            //                 radicaciones.estado,
            //                 radicaciones.valorRadicado as valorBase,
            //                 radicaciones.valor_radicado_total as valorRadicado,
            //                 municipios.municipio as nomMunicipio,
            //                 ROUND((SELECT SUM(radicaciones_items_detalles.area) FROM radicaciones_items_detalles
            //                 LEFT JOIN radicaciones_items ON radicaciones_items.id = radicaciones_items_detalles.idItemRadicacion
            //                 WHERE radicaciones_items.idRadicacion = radicaciones.id), 2) AS suma_valor,
            //                 lineas_ingenieria.descripcion AS descripcionLineaIng')
            //             ->leftJoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
            //             ->leftJoin('municipios', 'municipios.id_municipio', '=', 'contratos.idMunicipio')
            //             ->leftJoin('obras', 'contratos.idObra', '=', 'obras.id')
            //             ->leftJoin('lineas_ingenieria', 'lineas_ingenieria.id', '=', 'radicaciones.idLineaIng')
            //             ->whereIn('radicaciones.id', $programados)
            //             ->where('radicaciones.enviado', '=', 1)
            //             ->where('radicaciones.estado', '<>', 4)
            //             ->where('radicaciones.estado', '<>', 6)
            //             ->where('radicaciones.estado', '<>', 9)
            //             ->get();
            //         // $totalSumaArea = round($totales->sum('suma_valor'), 2);
            //         // $totalSumaValor = round($totales -> sum('valorRadicado'), 2);
            //         $totalProgramados = radicaciones::where('estado', 2)->where('enviado', 1)->whereIn('radicaciones.id',$programados)->count();
            //         $totalPendientes = 0;

            //         $totalSumaArea = $totales->sum(function($item) {
            //             return (float) $item->suma_valor;
            //         });

            //         $totalSumaValor = $totales->sum(function($item) {
            //             return (float) $item->valorRadicado;
            //         });

            //         $now = Carbon::now();
            //         $month = $now->month;
            //         $year = $now->year;
            //         $totalmensual = radicaciones::whereYear('fecha_ok_tecnico', $year)
            //             ->whereMonth('fecha_ok_tecnico', $month)
            //             ->whereIn('id', $programados)
            //             ->where('enviado', 1)
            //             ->count();
            // }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success",
            "radicadosIngenieria" => $radicados,"usuarios"=>$usuarios,"idUser"=>$idUser,
            "Tipouser"=>$Tipouser,
            "estadoLista"=>$estadoLista,
            "contadorPendiente"=>$contadorPendiente,
            "usuariosIngenieria"=>$usuariosIngenieria,"idUsuario"=>$idUsuario,
            "suma_area" => $totalSumaArea,"suma_valor" => $totalSumaValor,
            "totalPendientes" => $totalPendientes,"totalProgramados" => $totalProgramados,
            "areaPendientes" => $areaPendientes,"valorPendientes" => $valorPendientes,
            "areaProgramados" => $areaProgramados,"valorProgramados" => $valorProgramados,
            "totalMensual" => $totalmensual];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",
            "radicadosIngenieria" => $radicados,"usuarios"=>$usuarios,"idUser"=>$idUser,
            "Tipouser"=>$Tipouser,
            "estadoLista"=>$estadoLista,
            "contadorPendiente"=>$contadorPendiente,
            "usuariosIngenieria"=>$usuariosIngenieria,"idUsuario"=>$idUsuario,
            "suma_area" => $totalSumaArea,"suma_valor" => $totalSumaValor,
            "totalPendientes" => $totalPendientes,"totalProgramados" => $totalProgramados,
            "areaPendientes" => $areaPendientes,"valorPendientes" => $valorPendientes,
            "areaProgramados" => $areaProgramados,"valorProgramados" => $valorProgramados,
            "totalMensual" => $totalmensual];
        }
        return json_encode($mensaje);
    }
    /**
     * Tab del listado que pidio el frontend. La primera carga llega sin dato:
     * ahi manda el tab que ve cada rol por defecto —auxiliar de ingenieria
     * entra en Aprobado y el resto en Programado—.
     */
    private function EstadoListaPedido($Tipouser)
    {
        // Los responsables de suspensiones no eligen tab: siempre Suspendidos.
        if ($this->SoloVeSuspensionesPropias($Tipouser)) {
            return radicaciones_suspensiones::ESTADO_RADICADO_SUSPENDIDO;
        }

        $datos = isset($_POST['data']) ? json_decode($_POST['data']) : null;
        $estadoLista = $datos->estado ?? null;

        if ($estadoLista === null || $estadoLista === '') {
            return $Tipouser == 'auxiliaringenieria' ? 4 : 2;
        }

        return $estadoLista === 'todos' ? 'todos' : (int) $estadoLista;
    }

    /**
     * Roles que solo entran a ingeniería a resolver las suspensiones de las que
     * son responsables. No ven el resto de radicados ni pueden editar nada.
     */
    private function SoloVeSuspensionesPropias($Tipouser): bool
    {
        return in_array($Tipouser, ['jefe_desarrollo', 'asistentecomercial'], true);
    }

    /**
     * Deja el listado en el estado del tab. 'todos' no filtra nada.
     */
    private function FiltrarPorEstadoLista($query, $estadoLista)
    {
        if ($estadoLista === 'todos') {
            return $query;
        }

        return $query->where('r.estado', $estadoLista);
    }

    public function calcularDias($fechaOkTecnico,$fecha)
    {
        //calcular los dias en ingenieria donde es la diferecnia en tre fecha_ok_tecnico y fecha_ok_ingenieria
        // Verificar si la fecha es nula o una cadena vacía
        if ($fechaOkTecnico == null || $fechaOkTecnico == "") {
            return 0;
        }
        if ($fecha == null || $fecha == "") {
            return 0;
        }
        // Obtener la fecha actual
        // $fechaActual = Carbon::now();
        $fechaActual = Carbon::createFromFormat('Y-m-d', $fechaOkTecnico);
        // Convertir la fecha proporcionada en un objeto Carbon
        $fechaDeseada = Carbon::createFromFormat('Y-m-d', $fecha);
        // Calcular la diferencia en días entre las fechas
        $diasDiferencia = $fechaActual->diffInDays($fechaDeseada);
        // Si la diferencia es cero, establecerla en 1
        if ($diasDiferencia == 0) {
            $diasDiferencia = 1;
        }
        // Devolver la diferencia en días
        return $diasDiferencia;
    }
    public function calcularDiasTecnico($fechaTecnico,$fechaComercial)
    {
        if ($fechaTecnico==null || $fechaTecnico=="" ) {
            return 0;
        }
        if ($fechaComercial==null || $fechaComercial=="" ) {
            return 0;
        }
        $fechaActual = Carbon::createFromFormat('Y-m-d', $fechaComercial);
        $fechaDeseada = Carbon::createFromFormat('Y-m-d', $fechaTecnico);
        $diasDiferencia = $fechaActual->diffInDays($fechaDeseada);
        if ($diasDiferencia == 0) {
            $diasDiferencia = 1;
        }
        return $diasDiferencia;
    }
    public function ListarRadicadosPendientes() {
        $datos=json_decode($_POST['data']);
        $radicadosPendientes="";
        try{
                if ($datos->id !=null) {
                    $radicadosPendientes = DB::table('radicaciones')
                    ->select('radicaciones.id','radicaciones.consecutivo as codigo','radicaciones.fechaCrea as fechaRadicado', 'radicaciones.fecha_ok_tecnico as fechaOkTecnico', 'radicaciones.valorRadicado', 'obras.nombre as obra')
                    ->leftjoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                    ->leftjoin('obras', 'contratos.idObra', '=', 'obras.id')
                    //  ->where('radicaciones.estado', '=', 1)
                    ->where('radicaciones.id', '=',$datos->id)
                    ->get(); 
                    //  dd($radicadosPendientes);
                }else{
                    $radicadosPendientes = DB::table('radicaciones')
                                        ->select('radicaciones.id','radicaciones.consecutivo as codigo','radicaciones.fechaCrea as fechaRadicado', 'radicaciones.fecha_ok_tecnico as fechaOkTecnico', 'radicaciones.valorRadicado', 'obras.nombre as obra')
                                        ->leftjoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                                        ->leftjoin('obras', 'contratos.idObra', '=', 'obras.id')
                                        ->where('radicaciones.estado', '=', 1)
                                        ->get();
                }
            // dd($radicadosPendientes);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","radicadosPendientes" => $radicadosPendientes]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","radicadosPendientes" => $radicadosPendientes]; 
        }
        return json_encode($mensaje);       
    }
    public function Eliminar(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = lineas::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function Crear(){
        $datos=json_decode($_POST['data']);
        try{
            $linea = lineas::create([
                'descripcion'=>$datos->descripcion
            ]);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
        } 
        return json_encode($mensaje);
    }
    public function Mostrar(){
        $datos=json_decode($_POST['data']);
        $linea="";
        try{
            $linea=lineas::find($datos->id);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","linea" => $linea]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error","linea" => $linea]; 
        }
        return json_encode($mensaje);
    }
    public function Actualizar(){
        $datos=json_decode($_POST['data']);
        try{
            $linea=lineas::find($datos->id);
            $linea->descripcion=$datos->descripcion;
            $linea->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function ProgramarRadicadosIngenieria(){
        $datos=json_decode($_POST['data']);
        // dd($datos);
        try{
            $Tipouser = Auth::user()->roles->first()->name;
            $idActual = Auth::user()->id;
            $fechaCrea=date('Y-m-d');
            $arrayString=$datos->arrayString;
            $ids=json_decode($arrayString);
            // dd($ids);
            if (is_array($ids)) {
                for ($i=0; $i <  count($ids); $i++) {
                    $affected = DB::table('radicaciones')
                                ->where('id', $ids[$i])
                                ->update(['estado' => 2]);
                }
            }
            $arrayStringResponsable=$datos->arrayStringResponsable; 
            $info=json_decode($arrayStringResponsable);
            if (is_array($info)) {
                foreach ($info as $key ) {
                    $id=$key->id;
                    $idsResponsables=$key->idsResponsables;
                    $arryaNombresResponsable=[];
                    $registroRadicado=radicaciones::find($id);
                    $registroRadicado->idsResponsables= $idsResponsables;
                    $registro=DB::table('ingenierias_responsables')
                            ->where('idRadicado','=',$id)
                            ->delete();



                     //       

                    // if (strpos($idsResponsables, ',') !== false) {        
                    //     $idsArray = explode(',', $idsResponsables);
                    //     foreach ($idsArray as $idresponsable) {
                    //     // Hacer algo con cada ID de responsable
                    //     // echo "ID Responsable: " . $id . "<br>";
                    //         if ($idresponsable!=0) {
                    //             // dd($idresponsable);
                    //             $persona=User::where('id',$idresponsable)->first();
                    //             $nombreResponsable=$persona->name;
                    //             // dd($nombreResponsable);
                    //             array_push($arryaNombresResponsable, $nombreResponsable);
                    //             ingenierias_responsables::create([
                    //                 'idRadicado'=>$id,
                    //                 'idResponsable'=>$idresponsable,
                    //                 'idUsuarioCrea'=> $idActual, 
                    //                 'fechaCrea'=>$fechaCrea     
                    //             ]); 
                    //         }
                    //     }
                    // }else{
                    //     $persona=User::where('id',$idsResponsables)->first();
                    //     $nombreResponsable=$persona->name;
                    //     // dd($nombreResponsable);
                    //     array_push($arryaNombresResponsable, $nombreResponsable);
                    //     ingenierias_responsables::create([
                    //         'idRadicado'=>$id,
                    //         'idResponsable'=>$idsResponsables,
                    //         'idUsuarioCrea'=> $idActual, 
                    //         'fechaCrea'=>$fechaCrea     
                    //         ]); 
                    // }

                     // Procesar los IDs responsables
                    $idsArray = explode(',', $idsResponsables);
                    foreach ($idsArray as $idResponsable) {
                        // Verificar si el ID responsable no es cero y existe en la base de datos
                        if ($idResponsable != 0) {
                            $persona = User::where('id', $idResponsable)->first();
                            if ($persona) {
                                $nombreResponsable = $persona->name;
                                array_push($arryaNombresResponsable, $nombreResponsable);
                                ingenierias_responsables::create([
                                    'idRadicado' => $id,
                                    'idResponsable' => $idResponsable,
                                    'idUsuarioCrea' => $idActual, 
                                    'fechaCrea' => $fechaCrea
                                ]); 
                            }
                        }
                    }





                    $timestampActual = Carbon::now();
                    $nombresString=implode(",", $arryaNombresResponsable);
                    $registroRadicado->nombresResponsables= $nombresString;
                    $registroRadicado->fecha_hora_programacion = $timestampActual;
                    $registroRadicado->save();
                }
            }

            //Codigo Nuevo Para Guardar Responsables
            // $idRadicado = $datos->idRadicado;
            // $idsResponsables = $datos->idsResponsables;

            // $eliminarResponsable = ingenierias_responsables::where('idRadicado', $idRadicado)
            //                     ->delete();

            // foreach ($idsResponsables as $idResponsable) {
            //     ingenierias_responsables::create([
            //         'idRadicado' => $idRadicado,
            //         'idResponsable' => $idResponsable,
            //         'idUsuarioCrea' => $idActual,
            //         'fechaCrea' => $fechaCrea
            //     ]);
            // }




            // $affected = DB::table('users')
            //   ->where('id', 1)
            //   ->update(['options->enabled' => true]);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se agregaron los items a la programacion de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal por favor comuniquese con el administrador","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function ProgramarRadicadoIngenieria(){
        $datos=json_decode($_POST['data']);
        $destinatariosArray = [];
        $nombresResponsable = [];
        try {
            $idUsuarioCrea = Auth::user()->id;
            $fechaCrea=date('Y-m-d');
            $idRadicado = $datos->idRadicado;
            $idsResponsables = $datos->idsResponsables;

            $eliminarResponsable = ingenierias_responsables::where('idRadicado', $idRadicado)
                                ->delete();
            foreach ($idsResponsables as $idResponsable) {
                $Responsable = User::where('id', $idResponsable)->first();
                if ($Responsable) {
                    $nombreResponsable = $Responsable->name;
                    $correoResponsable = $Responsable->email;
                    array_push($destinatariosArray, $correoResponsable);
                    array_push($nombresResponsable, $nombreResponsable);
                    ingenierias_responsables::create([
                        'idRadicado' => $idRadicado,
                        'idResponsable' => $idResponsable,
                        'idUsuarioCrea' => $idUsuarioCrea,
                        'fechaCrea' => $fechaCrea
                    ]);
                }
            }
            $nombresResponsable = implode(',', $nombresResponsable);
            $radicado = radicaciones::find($idRadicado);
            $radicado->estado = 2;
            $radicado->nombresResponsables = $nombresResponsable;
            $radicado->idsResponsables = implode(',',$idsResponsables);
            $radicado->fecha_hora_programacion = Carbon::now();
            $radicado->save();

            $consecutivo = $radicado->consecutivo;
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se programó el radicado de manera correcta","Tipo"=>"success", "consecutivo" => $consecutivo, "destinatariosArray" => $destinatariosArray];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se programó el radicado de manera correcta","Tipo"=>"error", "consecutivo" => $consecutivo, "destinatariosArray" => $destinatariosArray];
        }
        return json_encode($mensaje);
    }
    public function MostrarRadicadoIngeniria(){
        $datos=json_decode($_POST['data']);
        $programada="";
        try{
            // $linea=radicaciones::find($datos->id);
            // $linea->descripcion=$datos->descripcion;
            // $linea->save();
            $programadas = DB::table('radicaciones')
                        ->selectRaw('radicaciones.id, radicaciones.consecutivo as codigo, radicaciones.fechaCrea as fechaRadicado, radicaciones.fecha_ok_tecnico as fechaOkTecnico, radicaciones.valorRadicado, obras.nombre as obra,radicaciones.nombresResponsables,radicaciones.idsResponsables')
                        ->LeftJoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                        ->LeftJoin('obras', 'contratos.idObra', '=', 'obras.id')
                        ->where('radicaciones.id','=',$datos->id)
                        ->get();
            $programada=$programadas[0];         
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success","programada"=>$programada]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error","programada"=>$programada]; 
        }
        return json_encode($mensaje);
    }
    public function ActualizarRadicadoIngeniria(){
        $datos=json_decode($_POST['data']);
        $programada="";
        $arryaNombresResponsable=[];
        $idActual = Auth::user()->id;
        $fechaCrea=date('Y-m-d');
        // dd($datos);
        try{
            //eliminar la tabla relacionada de responsables
            $registro=DB::table('ingenierias_responsables')
                    ->where('idRadicado','=',$datos->id)
                    ->delete();
            $idsResponsables=$datos->idsResponsables;
            //buscar registro a actualizar
            $linea=radicaciones::find($datos->id);
            //obtener un array
            $idsArray = json_decode($idsResponsables);
            $idsAguardar=implode(',', $idsArray);
            $linea->idsResponsables= $idsAguardar;
            //recorrer array
            foreach ($idsArray as $idresponsable) {
                if ($idresponsable!=0) {
                    // dd($idresponsable);
                    $persona=User::where('id',$idresponsable)->first();
                    $nombreResponsable=$persona->name;
                    //llenar array    
                    array_push($arryaNombresResponsable, $nombreResponsable);
                }
            }
            $nombresString=implode(",", $arryaNombresResponsable);
            $linea->nombresResponsables= $nombresString;
            $linea->save();
            // dd($idsResponsables);
            // if (strpos($idsResponsables, ',') !== false) {        
            //     $idsArray = explode(',', $idsResponsables);
            //     foreach ($idsArray as $idresponsable) {
            //         if ($idresponsable!=0) {
            //             // dd($idresponsable);
            //             $persona=User::where('id',$idresponsable)->first();
            //             // $nombreResponsable=$persona->name;
            //             array_push($arryaNombresResponsable, $nombreResponsable);
            //             ingenierias_responsables::create([
            //                 'idRadicado'=>$datos -> id,
            //                 'idResponsable'=>$idresponsable,
            //                 'idUsuarioCrea'=> $idActual, 
            //                 'fechaCrea'=>$fechaCrea     
            //                 ]); 
            //         }
            //     }
            // }else{
            //     $persona=User::where('id',$idsResponsables)->first();
            //     array_push($arryaNombresResponsable, $nombreResponsable);
            //     ingenierias_responsables::create([
            //         'idRadicado'=>$datos -> id,
            //         'idResponsable'=>$idsResponsables,
            //         'idUsuarioCrea'=> $idActual, 
            //         'fechaCrea'=>$fechaCrea     
            //         ]); 
            // }
            $idsArray = json_decode($idsResponsables, true);
            // Obtener el primer elemento del array
            $idresponsable = $idsArray[0];
            // Verificar si $idresponsable es diferente de 0
            if ($idresponsable != 0) {
                // Buscar el usuario correspondiente en la base de datos
                $persona = User::where('id', $idresponsable)->first();
                // Crear un registro en la tabla ingenierias_responsables
                ingenierias_responsables::create([
                    'idRadicado' => $datos->id,
                    'idResponsable' => $idresponsable,
                    'idUsuarioCrea' => $idActual,
                    'fechaCrea' => $fechaCrea
                ]);
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function ColocarOkingenieria(){
        $datos=json_decode($_POST['data']);
        $arrayCorreos=[];
        try{
            $fecha=date('Y-m-d');
            // $ContadorDetallesSinOP=0;
            // $radicaciones_items=DB::table('radicaciones_items')
            //                     ->select('id')
            //                     ->where('idRadicacion','=',$datos->id)
            //                     ->get();
            // // dd($radicaciones_items);
            // foreach ($radicaciones_items as $key) {
            //     $radicaciones_items_detalles=DB::table('radicaciones_items_detalles')
            //                     ->where('idItemRadicacion','=',$key->id)
            //                     ->where('nombre_archivo_op','=',null)
            //                     ->count();
            //     $ContadorDetallesSinOP+= $radicaciones_items_detalles;
            // }
            // // dd($ContadorDetallesSinOP);
            // if ($ContadorDetallesSinOP > 0) {
            //     //la entrega es parcial de ingenieria se va con 0
            //     $tipoAprobacion=0;
            // }else{
            //     //la entrega completa de ingenieria
            // }
            $tipoAprobacion=1;
            $hora=date('H:i:s');
            $linea=radicaciones::find($datos->id);
            $consecutivo= $linea->consecutivo;
            $idResponsableRevisaIngenieria = $linea->id_responsable_revisa_ingenieria;
            if ($tipoAprobacion==1) {
                $linea->estado=4;     
                $linea->fecha_ok_ingenieria=$fecha;
                // $linea->horaOkTecnico=$hora;
            }
            $linea->tipo_aprobacion_ok_comercial=$tipoAprobacion;
            $linea->save();
            // $controllerCompras = new RadicacionComprasController();
            // $controllerCompras->ActualizarRadicadoCompras($datos->id);
            // $this->ActualizarRadicadoCompras($datos->id);
            $arrayEmail = DB::table('users')
                        ->select('users.email')
                        ->join('role_user', 'role_user.user_id', '=', 'users.id')
                        ->join('roles', 'role_user.role_id', '=', 'roles.id')
                        ->whereIn('roles.id', [19, 7, 23])
                        ->get();
            if (count($arrayEmail) > 0) {
                for ($i=0; $i < count($arrayEmail) ; $i++) {
                    if($arrayEmail[$i]->email!=null) {
                    array_push($arrayCorreos,$arrayEmail[$i]->email);
                    }
                }
            }
            if ($idResponsableRevisaIngenieria!=null) {
                $arrayEmail = DB::table('users')
                            ->select('users.email')
                            ->where('id','=',$idResponsableRevisaIngenieria)
                            ->get();
                if (count($arrayEmail) > 0) {
                    for ($i=0; $i < count($arrayEmail) ; $i++) {
                        if ($arrayEmail[$i]->email!=null) {
                            array_push($arrayCorreos,$arrayEmail[$i]->email);
                        }
                    }
                }
            }
            // $arrayEmail=DB::table('users')
            //             ->selectRaw('users.email')
            //             ->join('role_user', 'role_user.user_id', '=', 'users.id')
            //             ->join('roles', 'role_user.role_id', '=', 'roles.id')
            //             ->where('roles.id','=',19)
            //             // ->orWhere('roles.id','=',16)
            //             ->get();
            // if (count($arrayEmail) > 0) {
            //     for ($i=0; $i < count($arrayEmail) ; $i++) {
            //         array_push($arrayCorreos,$arrayEmail[$i]->email);
            //     }
            // }
            // array_push($arrayCorreos,"jersoncamiloflorez@gmail.com");
            array_push($arrayCorreos,"derinjos2436@hotmail.com");
            if ($tipoAprobacion==1) { 
                $mensaje = [
                    "Titulo"=>"Éxito","Respuesta"=>"El registro ha sido actualizado con éxito al estado de ok ingeniería.","Tipo"=>"success",
                    "arrayCorreos"=>$arrayCorreos,
                    "consecutivo"=>$consecutivo,
                    "tipoAprobacion"=>$tipoAprobacion
                ];
            } else {
                $mensaje = [
                    "Titulo"=>"Información","Respuesta"=>"Ten en cuenta que, para avanzar a la aprobación ok ingenería, es necesario que todos los elementos cuenten con la correspondiente autorización operativa (OP).","Tipo"=>"warning",
                    "arrayCorreos"=>$arrayCorreos,
                    "consecutivo"=>$consecutivo,
                    "tipoAprobacion"=>$tipoAprobacion
                ];
            }
        } catch(\Exception $e) {
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error","arrayCorreos"=>$arrayCorreos,"consecutivo"=>$consecutivo]; 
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
    //                         DB::raw('(SELECT COUNT(AD1.id) FROM radicaciones_adjuntos AD1 WHERE AD1.idRadicacion = R.id AND AD1.tipoDocumento = 5) as adjuntosAccesorios'),
    //                         DB::raw('(SELECT COUNT(RP.id) FROM perfiles_radicaciones RP WHERE RP.idRadicacion = R.id) as existePerfiles'),
    //                         DB::raw('(SELECT COUNT(AD2.id) FROM radicaciones_adjuntos AD2 WHERE AD2.idRadicacion = R.id AND AD2.tipoDocumento = 6) as adjuntosPerfiles'),
    //                         DB::raw('(SELECT COUNT(RV1.id) FROM vidrios_paneles_radicaciones RV1 WHERE RV1.idRadicacion = R.id AND RV1.tipo_opcion = "1") as existeVidrios'),
    //                         DB::raw('(SELECT COUNT(AD3.id) FROM radicaciones_adjuntos AD3 WHERE AD3.idRadicacion = R.id AND AD3.tipoDocumento = 7) as adjuntosVidrios'),
    //                         DB::raw('(SELECT COUNT(RV2.id) FROM vidrios_paneles_radicaciones RV2 WHERE RV2.idRadicacion = R.id AND RV2.tipo_opcion = "2") as existePaneles'),
    //                         DB::raw('(SELECT COUNT(AD4.id) FROM radicaciones_adjuntos AD4 WHERE AD4.idRadicacion = R.id AND AD4.tipoDocumento = 8) as adjuntosPaneles')
    //                     ])
    //                     ->where('R.id', '=', $idRadicado)
    //                     ->get()
    //                     ->first();
    //         // dd($radicado['existeAccesorios']);
    //         if ($radicado) {
    //             $accesorios = ($radicado->existeAccesorios > 0 || $radicado->adjuntosAccesorios > 0) ? 2 : 0;
    //             $perfiles = ($radicado->existePerfiles > 0 || $radicado->adjuntosPerfiles > 0) ? 2 : 0;
    //             $vidrios = ($radicado->existeVidrios > 0 || $radicado->adjuntosVidrios > 0) ? 2 : 0;
    //             $paneles = ($radicado->existePaneles > 0 || $radicado->adjuntosPaneles > 0) ? 2 : 0;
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
    public function ColocarFinalizaringenieria(){
        $datos=json_decode($_POST['data']);
        $arrayCorreos=[];
        $ingenierias_responsables="";
        try{
            $timestamp = now()->timestamp;
            $fecha_hora_finalizar = \Carbon\Carbon::createFromTimestamp($timestamp);
            $fecha_hora_finalizar = $fecha_hora_finalizar->toDateTimeString(); // Esto mostrará la fecha y hora en un formato legible.
            $fecha=date('Y-m-d');
            $idActual = Auth::user()->id;
            $linea=radicaciones::find($datos->id);  
            $linea->estado=8;    
            $linea->id_responsable_revisa_ingenieria=$datos->idResponsableRevisa;
            $linea -> fecha_hora_fin_ingenieria = $fecha_hora_finalizar;
            ingenierias_responsables::create([
                'idRadicado'=>$datos->id,
                'idResponsable'=>$datos->idResponsableRevisa,
                'idUsuarioCrea'=> $idActual, 
                'fechaCrea'=>$fecha
            ]);
            $arrayEmail=DB::table('users')
                ->selectRaw('users.email')
                ->join('role_user', 'role_user.user_id', '=', 'users.id')
                ->join('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('users.id','=',$datos->idResponsableRevisa)
                ->get();
            if (count($arrayEmail) > 0) {
                for ($i=0; $i < count($arrayEmail) ; $i++) {
                    array_push($arrayCorreos,$arrayEmail[$i]->email);
                }
            }
            $consecutivo=$linea->consecutivo;
            $linea->save();
            $ingenierias_responsables=DB::table('ingenierias_responsables')
                                    ->selectRaw('ingenierias_responsables.*,users.name')   
                                    ->leftjoin('users', 'users.id', '=', 'ingenierias_responsables.idResponsable') 
                                    ->where('idRadicado','=',$datos->id)                
                                    ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se finalizó de manera correcta","Tipo"=>"success","arrayCorreos"=>$arrayCorreos,"consecutivo"=>$consecutivo,
        "ingenierias_responsables"=>$ingenierias_responsables]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error","arrayCorreos"=>$arrayCorreos,"consecutivo"=>$consecutivo,
            "ingenierias_responsables"=>$ingenierias_responsables]; 
        }
        return json_encode($mensaje);
    }
    public function ColocarEnProcesoIngenieria(){
        $datos=json_decode($_POST['data']);
        try{
            date_default_timezone_set('America/Bogota');
            $fecha=date('Y-m-d');
            $timestampActual = Carbon::now();
            $hora=date('H:i:s');
            // dd($hora);
            $linea=radicaciones::find($datos->id);
            $linea->estado=7;
            $linea -> fecha_inicio_ingenieria = $timestampActual; 
            $linea -> hora_inicio_ingenieria = $hora;
            $linea->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Cambio de estado","Tipo"=>"success"];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function enviarMailOkIngenieria()
    {
        $arrayCorreos=[];
        $consecutivo="";
        try {
            date_default_timezone_set('America/Bogota');
            $datos = json_decode($_POST['data']);
            $linea=radicaciones::find($datos->id);
            $consecutivo=$linea->consecutivo;
            $arrayEmail=DB::table('users')
                        ->selectRaw('users.email')
                        ->join('role_user', 'role_user.user_id', '=', 'users.id')
                        ->join('roles', 'role_user.role_id', '=', 'roles.id')
                        ->where('roles.id','=',7)
                        ->orWhere('roles.id','=',16)
                        ->get();
            if (count($arrayEmail) > 0) {
                for ($i=0; $i < count($arrayEmail) ; $i++) {
                    array_push($arrayCorreos,$arrayEmail[$i]->email);
                }
            }
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "enviarMailCreacion", "Tipo" => "success","arrayCorreos"=>$arrayCorreos,"consecutivo"=>$consecutivo];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "enviarMailCreacion", "Tipo" => "error","arrayCorreos"=>$arrayCorreos,"consecutivo"=>$consecutivo];
        }
        return json_encode($mensaje);
    }
    public function enviarMailResponsable()
    {
        try {
            date_default_timezone_set('America/Bogota');
            $datos = json_decode($_POST['data']);
            $arrayStringResponsable = json_decode($datos->arrayResponsable);
            // dd($arrayStringResponsable);
            $linea=radicaciones::find($arrayStringResponsable[0]->id); 
            $consecutivo=$linea->consecutivo;
            // $email = $datos->email;
            // $usuario = $datos->user;
            // $pass = $datos->pass;
            //Load Composer's autoloader
            // require 'vendor/autoload.php';
            //Create an instance; passing `true` enables exceptions
            $mail = new PHPMailer(true);
            $mail->SMTPDebug = 0;
            // $mail->SMTPDebug = 0;                      //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP   
            $mail->Host       = 'mail.sodeker.com';                     //Set the SMTP server to send through 
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = 'heyner.becerra@sodeker.com';                     //SMTP username
            $mail->Password   = 'Sodeker123';                               //SMTP password     
            // S0D@2016*_K3R
            $mail->SMTPSecure = 'ssl';
            $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`   
            // $mail->Host       = 'smtp.office365.com';                     //Set the SMTP server to send through 
            // $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            // $mail->Username   = 'almacen@curvilco.com';                     //SMTP username
            // $mail->Password   = 'kB10.Cl9ve_4Lma#1';                               //SMTP password     
            // // S0D@2016*_K3R
            // $mail->SMTPSecure = 'ssl';
            // $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`        
            //    //Server settings
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ) 
            );
            //Recipients
            $mail->setFrom('heyner.becerra@sodeker.com', 'SKL');
            // $mail->addAddress('heyner.becerrasdk@gmail.com');               //Name is optional
            $mail->addBCC('heynerlbr@gmail.com');
            $mail->addBCC('hasbel.africano@sodeker.co');
            foreach ($arrayStringResponsable as $key ) {
                $idUsuario=$key->idsResponsables;
                $usuario=User::find($idUsuario);
                $correo=$usuario->email;
                $mail->addAddress($correo);
            }
            // $mail->addAddress($email);               //Name is optional
            $mensaje = "";
            $mensaje .= '<div class="card" style="margin-bottom: 16px;
            background-color: #fff;
            border: 1px solid #e3ebf6;text-align:center;">';
            $mensaje .= '<div class="card-body p-0 auth-header-box" style=" background-color: #0c213a;">';
            $mensaje .= '<div class="text-center p-3">';
            $mensaje .= '<img src="https://skala.sodeker.com/storage/imagenes/logo_blanco_skala.png" height="50" alt="logo" class="auth-logo">';
            $mensaje .= '</div>';
            $mensaje .= '</div>';
            $mensaje .= '<div class="card-body">';  
            $mensaje .= '<p style="text-align: center; font-size: 18px;">Es un placer informarte que el radicado con consecutivo ['.$consecutivo.'] ha sido asignado a tu nombre.</p>';
            $mensaje .= '<p style="text-align: center; font-size: 18px;">Para más detalles, puedes acceder a nuestra plataforma <a href="https://skala.sodeker.com/"></a>.</p>';
            $mensaje .= '<p style="text-align: center; font-size: 18px;">¡Gracias y que tengas un excelente día!</p>';
            $mensaje .= '</div>';
            $mensaje .= '<div class="card-body bg-light-alt text-center">';
            $mensaje .= '</div>';
            $mensaje .= '</div>';
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = utf8_decode('SKALA >> Asignación de  radicado   | '.$consecutivo.' en el  módulo de ingeniería');
            $mail->Body    = $mensaje;
            // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
            $mail->send();
            // }
            // } catch (Exception $e) {
            //     dd($e);
            //     // echo {$mail->ErrorInfo};
            // }
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "enviarMailCreacion", "Tipo" => "success"];
        } catch (\Throwable $th) {
            //  dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "enviarMailCreacion", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function ActualizarAdjuntoSeguimiento(Request $request)
    {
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
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('imagenes', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/imagenes/';
                $fecha=date('Y-m-d');
                if (!isset($datos->nombre)) {
                    $datos->nombre=$nombreDelArchivo;
                }
                switch ($datos->respuesta) {
                    case 'seguimiento':
                    $registro=seguimientos_radicados::find($datos->idComponente);
                    break;
                    case 'respuesta':
                    $registro=respuestas_seguimientos_radicados::find($datos->idRespuesta);
                    break;
                }
                $registro->url=$parteUrl.$compPic1;
                $registro->extension=$extension;
                $registro->tamanomb=round($tamañoEnMegas, 2);
                $registro->origenModulo=$datos->origenModulo;
                $registro->save();
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            } else {
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"];
            }
            // $usuarios->logo = 'storage/imagenes/' . $compPic1;
        } catch (\Throwable $th) {
            //  dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje); 
    }
    public function ListarArchivosRadicacionXTipoDocumento() {
        $datos=json_decode($_POST['data']);
        $listarAdjuntos="";
        $listarAdjuntosCliente="";
        $listarAdjuntosRadicado="";
        $tipoDocumento = $datos->tipo;
        try{ 
            $registroRadicacion=radicaciones::find($datos->idRadicado);
            $idContrato = $registroRadicacion -> idContrato;

            if ($tipoDocumento == 1) {
                $listarAdjuntos=DB::table('contratos_adjuntos')
                ->where('idContrato','=', $idContrato)
                ->where('tipo_documento', '!=', 5)
                ->get();   
            }
            else if ($tipoDocumento == 5) {
                $listarAdjuntos=DB::table('contratos_adjuntos')
                ->where('idContrato','=', $idContrato)
                ->where('tipo_documento', '=', 5)
                ->get(); 
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success",
            "listarAdjuntosContrato"=>$listarAdjuntos
        ]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",
            "listarAdjuntosContrato"=>$listarAdjuntos
        ]; 
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosRadicacionesXtipodocumento() {
        $datos=json_decode($_POST['data']);
        $listarAdjuntos="";
        $listarAdjuntosCliente="";
        $listarAdjuntosRadicado="";
        try{ 
            $registroRadicacion=radicaciones::find($datos->idRadicado);
            $registro=contratos::find($registroRadicacion->idContrato);
            $listarAdjuntosRadicado=DB::table('radicaciones_adjuntos')
                                    ->where('idRadicacion','=',$datos->idRadicado)
                                    ->where('TipoDocumento','=',$datos->tipo)
                                    ->get();  
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "listarAdjuntosCliente"=>$listarAdjuntosCliente,
                "listarAdjuntosRadicado"=>$listarAdjuntosRadicado,
            ]; 
        }catch(\Exception $e){ 
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",
            "listarAdjuntosCliente"=>$listarAdjuntosCliente,
            "listarAdjuntosRadicado"=>$listarAdjuntosRadicado,
        ]; 
        }
        return json_encode($mensaje);
    }
    public function GuardarOpItemIngenieria() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaHoraActual = date("Y-m-d H:i:s");
        try {
            $itemDetalle = radicaciones_items_detalles::find($datos->idOrdenProduccion);
            if ($itemDetalle) {
                // Actualiza los campos necesarios
                $itemDetalle->orden_produccion = $datos->codigo;
                $itemDetalle->cantidad_estructuras = $datos->cantidadEstructuras;
                $itemDetalle->save();
                
                $cantidadEstructuras = $itemDetalle->cantidad;
                
                // Crea o actualiza los registros en ordenes_produccion_detalles
                for ($i = 1; $i <= $cantidadEstructuras; $i++) {
                    $codigoProducto = 'RD' . $datos->codigoRadicado . 'OP' .  $itemDetalle->id . 'NR' . str_pad($i, 3, '0', STR_PAD_LEFT);
                    
                    // Busca si ya existe el registro
                    $ordenProduccionDetalle = ordenes_produccion_detalles::where('id_orden_produccion', $itemDetalle->id)
                                                    ->where('consecutivo', $i)
                                                    ->first();
                    
                    if ($ordenProduccionDetalle) {
                        // Si existe, actualiza los campos necesarios
                        $ordenProduccionDetalle->codigo_producto = $codigoProducto;
                        $ordenProduccionDetalle->estado = 1;
                        $ordenProduccionDetalle->id_usuario_crea = $idUsuarioCrea;
                        $ordenProduccionDetalle->updated_at = $fechaHoraActual;
                        $ordenProduccionDetalle->save();
                    } else {
                        // Si no existe, crea un nuevo registro
                        ordenes_produccion_detalles::create([
                            'id_orden_produccion' => $itemDetalle->id,
                            'consecutivo' => $i,
                            'codigo_producto' => $codigoProducto,
                            'estado' => 1,
                            'id_usuario_crea' => $idUsuarioCrea,
                            'created_at' => $fechaHoraActual,
                            'updated_at' => $fechaHoraActual,
                        ]);
                    }
                }
            }


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"La información se ha guardado con éxito","Tipo"=>"success"]; 
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"]; 
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function ListarOpItemIngenieria()
    {
        $datos=json_decode($_POST['data']);
        try {
            $adjuntosItemDetalle=radicaciones_items_detalles::find($datos->id);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success","adjuntosItemDetalle"=>$adjuntosItemDetalle]; 
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"]; 
        }
        return json_encode($mensaje); 
    }
    public function guardarArchivoIngenieria(Request $request)
    {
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
                $globalController = new globalController();
                $nombreDelArchivo = $globalController->limpiarNombreArchivo($nombreDelArchivo);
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
                $idActual = Auth::user()->id;
                $fechaCrea=date('Y-m-d');
                ingenierias_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=>$parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipo_documento'=>$datos->tipo_documento,
                    'id_radicacion'=>$datos->id_radicacion,
                    'id_usuario_crea'=>$idActual,
                    'fecha_crea'=>$fechaCrea
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"]; 
            }else{
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"]; 
            }
            // $usuarios->logo = 'storage/imagenes/' . $compPic1;
        } catch (\Throwable $th) {
            //  dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    public function GuardarArchivosIngenieria(Request $request){
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        $datos = json_decode($request->data);
        $idActual = Auth::user()->id;
        $fechaCrea=date('Y-m-d');
        $listadoVidrio = [];
        $listadoVidrioNuevo = [];
        try {
            $adjunto = "";
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $extension = $file->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $nombreCompletoArchivo = $file->getClientOriginalName();
                $nombreDelArchivo = pathinfo($nombreCompletoArchivo, \PATHINFO_FILENAME);

                // Funciones de leer lso excel si cumple con los parametros
                $this->procesarExcelConsolidadoPerfiles($file, $datos, $idActual);
                $listadoVidrioNuevo = $this->procesarExcelConsolidadoCristal($file, $datos, $idActual);
                $listadoVidrio = DB::table('consolidado_vidrios')
                    ->where('id_radicado', $datos->id_radicacion)
                    ->get();
                // $this->procesarExcelConsolidadoCristal($file, $datos, $idActual);

                $nombreDelArchivo = $this->limpiarNombreArchivo($nombreDelArchivo);
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $file->storeAs('documentos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/';
                $adjunto = ingenierias_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=>$parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipo_documento'=>$datos->tipo_documento,
                    'id_radicacion'=>$datos->id_radicacion,
                    'id_usuario_crea'=>$idActual,
                    'fecha_crea'=>$fechaCrea
                ]);
            }
                $mensaje = [
                    "Titulo"=>"Éxito",
                    "Respuesta"=>"Se cargó el archivo de manera correcta",
                    "Tipo"=>"success",
                    "adjunto"=>$adjunto,
                    "listadoVidrioNuevo"=>$listadoVidrioNuevo,
                    "listadoVidrio"=>$listadoVidrio,
                ];
            } catch (\Throwable $th) {
                dd($th);
                $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error","adjunto"=>$adjunto];
            }
            return json_encode($mensaje);
    }
    private function procesarExcelConsolidadoPerfiles($file, $datos, $idActual)
    {
        $consecutivo_radicado = DB::table('radicaciones')->where('id', $datos->id_radicacion)->value('consecutivo');
        $nombreDelArchivo = pathinfo($file->getClientOriginalName(), \PATHINFO_FILENAME);
        $nombreTrim = trim($nombreDelArchivo);
        $consecutivoTrim = trim($consecutivo_radicado);

        preg_match('/^\d+/', $nombreTrim, $matches);
        $numeroExtraido = !empty($matches) ? $matches[0] : '';

        $extension = $file->getClientOriginalExtension();
        $extensionesExcel = ['xls', 'xlsx', 'xlsm', 'xlsb', 'xltx', 'xltm', 'xlam'];

        if (
            in_array($extension, $extensionesExcel) &&
            ($datos->tipo_documento == 6) &&
            (str_contains($consecutivoTrim, $numeroExtraido) || str_ends_with($consecutivoTrim, $numeroExtraido))
        ) {
            $spreadsheet = IOFactory::load($file->getPathname());
            $nombreHojaEspecifica = "CONSOLIDADO DE PERFILES";
            $hoja = $spreadsheet->getSheetByName($nombreHojaEspecifica);

            $procesar = false;
            $informacion_excel = [];
            $columnas = [];
            $filaEncabezado = null;

            if ($hoja) {
                $informacion_excel = $hoja->toArray(null, true, true, true);
                $encabezadosBuscados = ["REFERENCIA FPPRO", "LONGITUD", "CANTIDAD", "ACABADO"];

                foreach ($informacion_excel as $filaNumero => $fila) {
                    foreach ($fila as $columna => $valor) {
                        if (in_array(trim($valor), $encabezadosBuscados)) {
                            $columnas[trim($valor)] = $columna;
                        }
                    }
                    if (count($columnas) == count($encabezadosBuscados)) {
                        $filaEncabezado = $filaNumero;
                        $procesar = true;
                        break;
                    }
                }
            }

            if ($procesar) {
                foreach ($informacion_excel as $filaNumero => $fila) {
                    if ($filaNumero > $filaEncabezado) {
                        $referencia = $fila[$columnas["REFERENCIA FPPRO"]] ?? null;
                        $longitud = $fila[$columnas["LONGITUD"]] ?? null;
                        $cantidad = $fila[$columnas["CANTIDAD"]] ?? null;
                        $acabado = $fila[$columnas["ACABADO"]] ?? null;

                        if (!is_null($referencia) && trim($referencia) != '') {
                            if (trim($referencia) == "#N/D") {
                                $referencia = "Sin Definir";
                            }

                            $perfiles = DB::table('perfiles')->where('referencia', trim($referencia))->first();
                            $serie = $perfiles ? DB::table('series')->where('id', $perfiles->id_serie)->value('descripcion') : null;

                            DB::table('requerimiento_aluminio_perfiles')->updateOrInsert(
                                ['codigo' => trim($referencia)],
                                [
                                    'alias' => $perfiles->codigo ?? null,
                                    'serie' => $serie,
                                    'id_usuario_crea' => $idActual,
                                    'updated_at' => now(),
                                ]
                            );

                            $requerimiento_aluminio_perfil = DB::table('requerimiento_aluminio_perfiles')
                                ->where('codigo', trim($referencia))
                                ->first();

                            DB::table('requerimiento_aluminio')->updateOrInsert(
                                [
                                    'id_radicado' => $datos->id_radicacion,
                                    'id_requerimiento_aluminio_perfil' => $requerimiento_aluminio_perfil->id
                                ],
                                [
                                    'cantidad' => $cantidad,
                                    'acabado' => $acabado,
                                    'longitud' => $longitud,
                                    'id_usuario_crea' => $idActual,
                                    'created_at' => DB::raw('IFNULL(created_at, NOW())'),
                                    'updated_at' => now(),
                                    'origen' => 2,
                                ]
                            );
                        }
                    }
                }
            }
        }
    }
    // private function procesarExcelConsolidadoCristal($file, $datos, $idActual) {
    //     $extension = strtolower($file->getClientOriginalExtension());
    //     $extensionesExcel = ['xls', 'xlsx', 'xlsm', 'xlsb', 'xltx', 'xltm', 'xlam'];
    //     // Solo continuar si es un archivo Excel válido
    //     if (!in_array($extension, $extensionesExcel)) {
    //         return; // simplemente no lo procesa
    //     }
    //     $nombreDelArchivo = pathinfo($file->getClientOriginalName(), \PATHINFO_FILENAME);
    //     $nombreTrim = trim($nombreDelArchivo);
    //     preg_match('/^\d+/', $nombreTrim, $matches);
    //     $numeroExtraido = !empty($matches) ? $matches[0] : '';

    //     // $extension = $file->getClientOriginalExtension();
    //     // $extensionesExcel = ['xls', 'xlsx', 'xlsm', 'xlsb', 'xltx', 'xltm', 'xlam'];

    //     $spreadsheet = IOFactory::load($file->getPathname());
    //     $nombreHojaEspecifica = "LISTADO VIDRIO";
    //     $hoja = $spreadsheet->getSheetByName($nombreHojaEspecifica);

    //     if (in_array($extension, $extensionesExcel) && $datos->tipo_documento == 7 && $hoja) {
    //         $informacion_excel = $hoja->toArray(null, true, true, true);

    //         $aliasEncabezados = [
    //             "composicion"        => ["COMPOSICION"],
    //             "color"              => ["COLOR"],
    //             "esp"                => ["ESP"],
    //             "cantidad"           => ["CANT.", "CANT"],
    //             "ancho"              => ["ANCHO"],
    //             "alto"               => ["ALTO"],
    //             "dt"                 => ["DT", "DT."],
    //             "bp_a"               => ["BP(A)", "BP(A)."],
    //             "bp_h"               => ["BP(H)", "BP(H)."],
    //             "bp"                 => ["BP", "BPB"],
    //             "ch"                 => ["CH.", "CH"],
    //             "per"                => ["PER.", "PER"],
    //             "boq"                => ["BOQ.", "BOQ"],
    //             "orden_produccion"   => ["# OP"],
    //             "metros_cuadrados"   => ["MTS²"],
    //             "despacho"           => ["DESPACHO"],
    //             "fecha_entrega"      => ["FECHA ENTREGA", "FECHA E"],
    //             "codigo_barras"      => ["CODIGO DE BARRAS"]
    //         ];

    //         $columnas = [];
    //         $filaEncabezado = null;

    //         $minimosRequeridos = ceil(count($aliasEncabezados) * 0.3);

    //         foreach ($informacion_excel as $filaNumero => $fila) {
    //             $coincidencias = [];

    //             foreach ($fila as $columna => $valor) {
    //                 $valorLimpio = strtoupper(trim(rtrim($valor, '.')));

    //                 foreach ($aliasEncabezados as $claveLogica => $variantes) {
    //                     foreach ($variantes as $alias) {
    //                         if ($valorLimpio == strtoupper($alias)) {
    //                             $coincidencias[$claveLogica] = $columna;
    //                             break 2;
    //                         }
    //                     }
    //                 }
    //             }

    //             if (count($coincidencias) >= $minimosRequeridos) {
    //                 $columnas = $coincidencias;
    //                 $filaEncabezado = $filaNumero;
    //                 break;
    //             }
    //         }

    //         if (!is_null($filaEncabezado)) {
    //             foreach ($informacion_excel as $filaNumero => $fila) {
    //                 if ($filaNumero > $filaEncabezado) {
    //                     $registro = [];

    //                     foreach ($aliasEncabezados as $key => $_) {
    //                         $col = $columnas[$key] ?? null;
    //                         $registro[$key] = $col ? ($fila[$col] ?? null) : null;
    //                     }

    //                     if (is_null($registro["cantidad"]) || is_null($registro["metros_cuadrados"])) {
    //                         continue;
    //                     }

    //                     $opProcesada = null;
    //                     $idOrdenProduccion = null;

    //                     if (!is_null($registro["orden_produccion"])) {
    //                         $opProcesada = trim($registro["orden_produccion"]);
    //                     } elseif (!is_null($registro["codigo_barras"])) {
    //                         $partes = explode('.', $registro["codigo_barras"]);
    //                         $parteNumerica = ltrim($partes[0] ?? '', '0');
    //                         $opProcesada = $parteNumerica;
    //                     }

    //                     if (!is_null($opProcesada)) {
    //                         // Buscar por LIKE con el valor completo
    //                         $idOrdenProduccion = DB::table('ordenes_produccion_radicados')
    //                             ->where('orden_produccion', 'like', '%' . $opProcesada . '%')
    //                             ->where('id_radicado', $datos->id_radicacion)
    //                             ->value('id');

    //                         // Si no encuentra nada, recortar últimos 3 caracteres y volver a intentar
    //                         if (is_null($idOrdenProduccion) && strlen($opProcesada) > 3 && preg_match('/\.[A-Za-z]/', $registro["codigo_barras"])) {
    //                             for ($i = 1; $i <= 3; $i++) {
    //                                 if (strlen($opProcesada) > $i) {
    //                                     $opRecortada = substr($opProcesada, 0, -$i);

    //                                     $idOrdenProduccion = DB::table('ordenes_produccion_radicados')
    //                                         ->where('orden_produccion', 'like', '%' . $opRecortada . '%')
    //                                         ->where('id_radicado', $datos->id_radicacion)
    //                                         ->value('id');

    //                                     if (!is_null($idOrdenProduccion)) {
    //                                         break; // Si encontró una coincidencia, se detiene
    //                                     }
    //                                 }
    //                             }
    //                         }
    //                     }

    //                     $fechaEntrega = null;

    //                     if (!is_null($registro["fecha_entrega"])) {
    //                         try {
    //                             $raw = trim($registro["fecha_entrega"]);
    //                             // Si es numérico, puede ser fecha Excel
    //                             if (is_numeric($raw)) {
    //                                 $fechaEntrega = Date::excelToDateTimeObject($raw)->format('Y-m-d');
    //                             } else {
    //                                 // Reemplazar posibles separadores no estándar
    //                                 $raw = str_replace(['.', '-'], '/', $raw);

    //                                 // Parsear con formato específico d/m/Y
    //                                 $fechaEntrega = Carbon::createFromFormat('d/m/Y', $raw)->format('Y-m-d');
    //                             }
    //                         } catch (\Exception $e) {
    //                             $fechaEntrega = null; // Si falla, dejamos en null
    //                         }
    //                     }

    //                     // Determinar tipo_orden en base a la composición
    //                     $tipo_orden = null;

    //                     if (!empty($registro["composicion"])) {
    //                         $composicion = strtolower($registro["composicion"]);

    //                         if (strpos($composicion, 'crudo') !== false) {
    //                             if (strpos($composicion, 'laminado') !== false || strpos($composicion, 'incoloro') !== false) {
    //                                 $tipo_orden = 1;
    //                             }
    //                         }
    //                     }

    //                     // Si no se asignó tipo_orden por composición, validar por color
    //                     // if (is_null($tipo_orden)) {
    //                     //     $color = strtolower($registro["color"] ?? '');

    //                     //     if ((strpos($color, 'monolitico') !== false || strpos($color, 'miniboreal') !== false)
    //                     //         && strpos($composicion ?? '', 'temp_incoloro') === false) {
    //                     //         $tipo_orden = 1;
    //                     //     }
    //                     // }
    //                     // Si no se asignó tipo_orden por composición, validar por color
    //                     if (is_null($tipo_orden)) {
    //                         $color = strtolower($registro["color"] ?? '');
    //                         if (
    //                             (strpos($color, 'monolitico') !== false || strpos($color, 'miniboreal') !== false) &&
    //                             strpos($color, 'templado') === false &&
    //                             strpos($color, 'temp_incoloro') === false &&
    //                             strpos($composicion ?? '', 'templado') === false &&
    //                             strpos($composicion ?? '', 'temp_incoloro') === false
    //                         ) {
    //                             $tipo_orden = 1;
    //                         }
    //                     }

    //                     DB::table('consolidado_vidrios')->insert([
    //                         'id_radicado'         => $datos->id_radicacion,
    //                         'id_orden_produccion' => $idOrdenProduccion,
    //                         'composicion'         => $registro["composicion"],
    //                         'color'               => $registro["color"],
    //                         'esp'                 => $registro["esp"],
    //                         'cantidad'            => (int) $registro["cantidad"],
    //                         'ancho'               => (int) $registro["ancho"],
    //                         'alto'                => (int) $registro["alto"],
    //                         'dt'                  => $registro["dt"],
    //                         'bp_a'                => $registro["bp_a"],
    //                         'bp_h'                => $registro["bp_h"],
    //                         'bp'                  => $registro["bp"],
    //                         'ch'                  => $registro["ch"],
    //                         'per'                 => $registro["per"],
    //                         'boq'                 => $registro["boq"],
    //                         'orden_produccion'    => $opProcesada,
    //                         'metros_cuadrados'    => $registro["metros_cuadrados"],
    //                         'despacho'            => $registro["despacho"],
    //                         'fecha_entrega'       => $fechaEntrega,
    //                         'codigo_barras'       => $registro["codigo_barras"],
    //                         'estado'              => 1,
    //                         'tipo_orden' => $tipo_orden,
    //                         'id_usuario_crea'     => $idActual,
    //                         'id_usuario_modifica' => $idActual,
    //                         'created_at'          => date('Y-m-d H:i:s'),
    //                         'updated_at'          => date('Y-m-d H:i:s')
    //                     ]);
    //                 }
    //             }
    //         }
    //     }
    // }
    private function procesarExcelConsolidadoCristal($file, $datos, $idActual) {
        $extension = strtolower($file->getClientOriginalExtension());
        $extensionesExcel = ['xls', 'xlsx', 'xlsm', 'xlsb', 'xltx', 'xltm', 'xlam'];
        if (!in_array($extension, $extensionesExcel)) {
            return []; // Devuelve array vacío si no es Excel válido
        }

        $spreadsheet = IOFactory::load($file->getPathname());
        $nombreHojaEspecifica = "LISTADO VIDRIO";
        $hoja = $spreadsheet->getSheetByName($nombreHojaEspecifica);

        $registrosProcesados = [];

        if (in_array($extension, $extensionesExcel) && $datos->tipo_documento == 7 && $hoja) {
            $informacion_excel = $hoja->toArray(null, true, true, true);

            $aliasEncabezados = [
                "composicion"        => ["COMPOSICION"],
                "color"              => ["COLOR"],
                "esp"                => ["ESP"],
                "cantidad"           => ["CANT.", "CANT"],
                "ancho"              => ["ANCHO"],
                "alto"               => ["ALTO"],
                "dt"                 => ["DT", "DT."],
                "bp_a"               => ["BP(A)", "BP(A)."],
                "bp_h"               => ["BP(H)", "BP(H)."],
                "bp"                 => ["BP", "BPB"],
                "ch"                 => ["CH.", "CH"],
                "per"                => ["PER.", "PER"],
                "boq"                => ["BOQ.", "BOQ"],
                "orden_produccion"   => ["# OP"],
                "metros_cuadrados"   => ["MTS²"],
                "despacho"           => ["DESPACHO"],
                "fecha_entrega"      => ["FECHA ENTREGA", "FECHA E"],
                "codigo_barras"      => ["CODIGO DE BARRAS"]
            ];

            $columnas = [];
            $filaEncabezado = null;
            $minimosRequeridos = ceil(count($aliasEncabezados) * 0.3);

            foreach ($informacion_excel as $filaNumero => $fila) {
                $coincidencias = [];

                foreach ($fila as $columna => $valor) {
                    $valorLimpio = strtoupper(trim(rtrim($valor, '.')));

                    foreach ($aliasEncabezados as $claveLogica => $variantes) {
                        foreach ($variantes as $alias) {
                            if ($valorLimpio == strtoupper($alias)) {
                                $coincidencias[$claveLogica] = $columna;
                                break 2;
                            }
                        }
                    }
                }

                if (count($coincidencias) >= $minimosRequeridos) {
                    $columnas = $coincidencias;
                    $filaEncabezado = $filaNumero;
                    break;
                }
            }
            if (!is_null($filaEncabezado)) {
                foreach ($informacion_excel as $filaNumero => $fila) {
                    if ($filaNumero > $filaEncabezado) {
                        $registro = [];

                        foreach ($aliasEncabezados as $key => $_) {
                            $col = $columnas[$key] ?? null;
                            $registro[$key] = $col ? ($fila[$col] ?? null) : null;
                        }

                        if (is_null($registro["cantidad"]) || is_null($registro["metros_cuadrados"])) {
                            continue;
                        }

                        $opProcesada = null;
                        $idOrdenProduccion = null;

                        if (!is_null($registro["orden_produccion"])) {
                            $opProcesada = trim($registro["orden_produccion"]);
                        } elseif (!is_null($registro["codigo_barras"])) {
                            $partes = explode('.', $registro["codigo_barras"]);
                            $parteNumerica = ltrim($partes[0] ?? '', '0');
                            $opProcesada = $parteNumerica;
                        }

                        if (!is_null($opProcesada)) {
                            $idOrdenProduccion = DB::table('ordenes_produccion_radicados')
                                ->where('orden_produccion', 'like', '%' . $opProcesada . '%')
                                ->where('id_radicado', $datos->id_radicacion)
                                ->value('id');

                            if (is_null($idOrdenProduccion) && strlen($opProcesada) > 3 && preg_match('/\.[A-Za-z]/', $registro["codigo_barras"])) {
                                for ($i = 1; $i <= 3; $i++) {
                                    if (strlen($opProcesada) > $i) {
                                        $opRecortada = substr($opProcesada, 0, -$i);

                                        $idOrdenProduccion = DB::table('ordenes_produccion_radicados')
                                            ->where('orden_produccion', 'like', '%' . $opRecortada . '%')
                                            ->where('id_radicado', $datos->id_radicacion)
                                            ->value('id');

                                        if (!is_null($idOrdenProduccion)) {
                                            break;
                                        }
                                    }
                                }
                            }
                        }

                        $fechaEntrega = null;

                        if (!is_null($registro["fecha_entrega"])) {
                            try {
                                $raw = trim($registro["fecha_entrega"]);
                                if (is_numeric($raw)) {
                                    $fechaEntrega = Date::excelToDateTimeObject($raw)->format('Y-m-d');
                                } else {
                                    $raw = str_replace(['.', '-'], '/', $raw);
                                    $fechaEntrega = Carbon::createFromFormat('d/m/Y', $raw)->format('Y-m-d');
                                }
                            } catch (\Exception $e) {
                                $fechaEntrega = null;
                            }
                        }

                        $tipo_orden = null;

                        $composicion = strtolower($registro["composicion"]);
                        $color = strtolower($registro["color"] ?? '');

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

                        // if (!empty($registro["composicion"])) {
                        //     $composicion = strtolower($registro["composicion"]);

                        //     if (strpos($composicion, 'crudo') !== false) {
                        //         if (strpos($composicion, 'laminado') !== false || strpos($composicion, 'incoloro') !== false) {
                        //             $tipo_orden = 1;
                        //         }
                        //     }
                        // }

                        // if (is_null($tipo_orden)) {
                        //     $color = strtolower($registro["color"] ?? '');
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

                        $registrosProcesados[] = [
                            'id_radicado'         => $datos->id_radicacion,
                            'id_orden_produccion' => $idOrdenProduccion,
                            'composicion'         => $registro["composicion"],
                            'color'               => $registro["color"],
                            'esp'                 => $registro["esp"],
                            'cantidad'            => (int) $registro["cantidad"],
                            'ancho'               => (int) $registro["ancho"],
                            'alto'                => (int) $registro["alto"],
                            'dt'                  => $registro["dt"],
                            'bp_a'                => $registro["bp_a"],
                            'bp_h'                => $registro["bp_h"],
                            'bp'                  => $registro["bp"],
                            'ch'                  => $registro["ch"],
                            'per'                 => $registro["per"],
                            'boq'                 => $registro["boq"],
                            'orden_produccion'    => $opProcesada,
                            'metros_cuadrados'    => $registro["metros_cuadrados"],
                            'despacho'            => $registro["despacho"],
                            'fecha_entrega'       => $fechaEntrega,
                            'codigo_barras'       => $registro["codigo_barras"],
                            'estado'              => 1,
                            'tipo_orden'          => $tipo_orden,
                            'id_usuario_crea'     => $idActual,
                            'id_usuario_modifica' => $idActual,
                            'created_at'          => now(),
                            'updated_at'          => now()
                        ];
                    }
                }
            }
        }
        return $registrosProcesados; // Devuelve el array con los registros en lugar de insertar
    }
    public function AgregarListadoVidrio(){
        $datos = json_decode($_POST["data"]);
        try {
            foreach ($datos->listado_vidrio as $vidrio) {
                DB::table('consolidado_vidrios')->insert([
                    'id_radicado' => $datos->id_radicado,
                    'id_orden_produccion' => $vidrio->id_orden_produccion ?? null,
                    'composicion' => $vidrio->composicion,
                    'color' => $vidrio->color,
                    'esp' => $vidrio->esp,
                    'cantidad' => $vidrio->cantidad,
                    'ancho' => $vidrio->ancho,
                    'alto' => $vidrio->alto,
                    'dt' => $vidrio->dt ?? null,
                    'bp_a' => $vidrio->bp_a ?? null,
                    'bp_h' => $vidrio->bp_h ?? null,
                    'bp' => $vidrio->bp ?? null,
                    'ch' => $vidrio->ch ?? null,
                    'per' => $vidrio->per ?? null,
                    'boq' => $vidrio->boq ?? null,
                    'orden_produccion' => $vidrio->orden_produccion ?? null,
                    'metros_cuadrados' => $vidrio->metros_cuadrados,
                    'despacho' => $vidrio->despacho ?? null,
                    'fecha_entrega' => $vidrio->fecha_entrega ?? null,
                    'codigo_barras' => $vidrio->codigo_barras ?? null,
                    'estado' => 1,
                    'tipo_orden' => $vidrio->tipo_orden ?? null,
                    'id_usuario_crea' => Auth::user()->id,
                    'id_usuario_modifica' => Auth::user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se guardó el listado de vidrio con éxito", "Tipo" => "success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function ReemplazarListadoVidrio(){
        $datos = json_decode($_POST["data"]);
        try {
            // Eliminar los registros existentes del radicado en consolidado_vidrios
            DB::table('consolidado_vidrios')->where('id_radicado', $datos->id_radicado)->delete();

            // Recorrer listado_vidrio y crear los nuevos registros en consolidado_vidrios
            foreach ($datos->listado_vidrio as $vidrio) {
                DB::table('consolidado_vidrios')->insert([
                    'id_radicado' => $datos->id_radicado,
                    'id_orden_produccion' => $vidrio->id_orden_produccion ?? null,
                    'composicion' => $vidrio->composicion,
                    'color' => $vidrio->color,
                    'esp' => $vidrio->esp,
                    'cantidad' => $vidrio->cantidad,
                    'ancho' => $vidrio->ancho,
                    'alto' => $vidrio->alto,
                    'dt' => $vidrio->dt ?? null,
                    'bp_a' => $vidrio->bp_a ?? null,
                    'bp_h' => $vidrio->bp_h ?? null,
                    'bp' => $vidrio->bp ?? null,
                    'ch' => $vidrio->ch ?? null,
                    'per' => $vidrio->per ?? null,
                    'boq' => $vidrio->boq ?? null,
                    'orden_produccion' => $vidrio->orden_produccion ?? null,
                    'metros_cuadrados' => $vidrio->metros_cuadrados,
                    'despacho' => $vidrio->despacho ?? null,
                    'fecha_entrega' => $vidrio->fecha_entrega ?? null,
                    'codigo_barras' => $vidrio->codigo_barras ?? null,
                    'estado' => 1,
                    'tipo_orden' => $vidrio->tipo_orden ?? null,
                    'id_usuario_crea' => Auth::user()->id,
                    'id_usuario_modifica' => Auth::user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se reemplazó el listado de vidrio con éxito", "Tipo" => "success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    private function formatNumber($number) {
        return fmod($number, 1) == 0 ? (int)$number : number_format($number, 2, '.', '');
    }
    public function EliminarAdjuntosNuevos(){
        $datos=json_decode($_POST['data']);
        try {
            foreach ($datos->adjuntos as $adjunto) {
                // Busca el adjunto por ID
                $registroAdjunto = ingenierias_adjuntos::find($adjunto->id);
                if ($registroAdjunto) {
                    $registroAdjunto->delete();
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el archivo de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function EliminarAdjuntoNuevo(){
        $datos=json_decode($_POST['data']);
        try {
            $adjunto = ingenierias_adjuntos::find($datos -> id_adjunto);
            $adjunto -> delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizo la consulta de manera correcta.","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            // dd($th);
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
    public function ListarAdjuntosIngenieria()
    {
        $datos=json_decode($_POST['data']);
        $listarAdjuntosIngenierias=[];
        try {
            $listarAdjuntosIngenierias=DB::table('ingenierias_adjuntos')
                                ->where('id_radicacion',$datos->id_radicacion)
                                ->where('tipo_documento',$datos->tipo_documento)
                                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success","listarAdjuntosIngenierias"=>$listarAdjuntosIngenierias];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error","listarAdjuntosIngenierias"=>$listarAdjuntosIngenierias];
        }
        return json_encode($mensaje);
    }
    public function ListarAdjuntosOrdenProduccionGeneral() {
        $datos = json_decode($_POST['data']);
        try {
            $adjuntos = DB::table('ingenierias_adjuntos')
                ->where('id_radicacion', $datos -> idRadicado)
                ->where('tipo_documento', 2)
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizo la consulta de manera correcta.","Tipo"=>"success","adjuntosOrdenProduccionGeneral"=>$adjuntos];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function EliminarAdjuntoIngenieria() {
        $datos = json_decode($_POST['data']);
        try {
            $adjunto = ingenierias_adjuntos::find($datos -> idAdjunto);
            $adjunto -> delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizo la consulta de manera correcta.","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            // dd($th);
        }
        return json_encode($mensaje);
    }
    public function enviarMailUsuariosCompras()
    {
        $arrayCorreos=[];
        $consecutivo="";
        try {
            date_default_timezone_set('America/Bogota');
            $datos = json_decode($_POST['data']);
            $linea=radicaciones::find($datos->id); 
            $consecutivo=$linea->consecutivo;
            $arrayEmail=DB::table('users')
                        ->selectRaw('users.email')
                        ->join('role_user', 'role_user.user_id', '=', 'users.id')
                        ->join('roles', 'role_user.role_id', '=', 'roles.id')
                        ->where('roles.id','=',19)
                        // ->orWhere('roles.id','=',16)
                        ->get();
            if (count($arrayEmail) > 0) {
                for ($i=0; $i < count($arrayEmail) ; $i++) {
                    array_push($arrayCorreos,$arrayEmail[$i]->email); 
                }
            }
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "enviarMailCreacion", "Tipo" => "success","arrayCorreos"=>$arrayCorreos,"consecutivo"=>$consecutivo];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "enviarMailCreacion", "Tipo" => "error","arrayCorreos"=>$arrayCorreos,"consecutivo"=>$consecutivo];
        }
        return json_encode($mensaje);
    }
    public function GuardarArchivoOrdenProduccion(Request $request) {
        try {
            $request = Request::capture(); // Captura la instancia de la solicitud actual
            $host = $request->getHost();
            $hostWithProtocol = $request->getSchemeAndHttpHost();
            $string = $request->data;
            $datos = json_decode($string);
            if ($request->hasFile('file')) {
                $nombreCompletoArchvio = $request->file('file')->getClientOriginalName(); 
                $file = $request->file('file');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $extension = $request->file('file')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('file')->storeAs('documentos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/';
                $fecha=date('Y-m-d');
                if (!isset($datos->nombre)) {
                    $datos->nombre=$nombreDelArchivo;
                }
                ordenes_produccion_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>$extension,
                    'id_orden_produccion'=>$datos->idOrdenProduccion,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            }else{
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"];
            }
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function GuardarAdjuntosOrdenProduccionGeneral(Request $request) {
        try {
            $request = Request::capture(); // Captura la instancia de la solicitud actual
            $host = $request->getHost();
            $hostWithProtocol = $request->getSchemeAndHttpHost();
            $string = $request->data;
            $datos = json_decode($string);
            if ($request->hasFile('file')) {
                $nombreCompletoArchvio = $request->file('file')->getClientOriginalName(); 
                $file = $request->file('file');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $extension = $request->file('file')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('file')->storeAs('documentos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/';
                $fecha=date('Y-m-d');
                if (!isset($datos->nombre)) {
                    $datos->nombre=$nombreDelArchivo;
                }
                $idUsuarioCrea = Auth::user()->id;
                $fechaCrea = date('Y-m-d');
                ingenierias_adjuntos::create([
                    'nombre' => $nombreDelArchivo,
                    'url' => $parteUrl.$compPic1,
                    'extension' => $extension,
                    'id_radicacion' => $datos -> idRadicado,
                    'tipo_documento' => 2,
                    'id_usuario_crea' => $idUsuarioCrea,
                    'fecha_crea' => $fechaCrea
                ]);
                $radicacion = radicaciones::find($datos -> idRadicado);
                if ($radicacion) {
                    // Obtener los registros de radicaciones_items asociados al radicado
                    $radicacionItems = radicaciones_items::where('idRadicacion', $datos -> idRadicado)->get();
                    // Extraer los IDs de los registros encontrados en radicaciones_items
                    $idsRadicacionItems = $radicacionItems->pluck('id');
                    $idDetalles = radicaciones_items_detalles::whereIn('idItemRadicacion', $idsRadicacionItems)->pluck('id');
                    foreach ($idDetalles as $id) {
                        $adjunto = ordenes_produccion_adjuntos::create([
                            'id_orden_produccion' => $id,
                            'nombre' => $nombreDelArchivo,
                            'url' => $parteUrl.$compPic1,
                            'extension' => $extension,
                            'tamanomb' => $tamañoEnMegas,
                            'fecha_crea' => $fechaCrea,
                        ]);
                    }
                }
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            }else{
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"];
            }
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosOrdenProduccion() {
        $datos = json_decode($_POST['data']);
        try {
            $ordenes_produccion_adjuntos = ordenes_produccion_adjuntos::where("id_orden_produccion", $datos -> id_orden_produccion)->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se encontraron los registros con éxito","Tipo"=>"success", "ordenes_produccion_adjuntos" => $ordenes_produccion_adjuntos];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function EliminarAdjuntoOrdenProduccion() {
        $datos = json_decode($_POST['data']);
        try {
            $orden_produccion = ordenes_produccion_adjuntos::find($datos -> idAdjunto);
            $orden_produccion -> delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"El registro se ha eliminado con éxito","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function MostrarOrdenProduccion() {
        $datos = json_decode($_POST['data']);
        try {
            $orden_produccion = radicaciones_items_detalles::find($datos -> idOrdenProduccion);
            // dd($orden_produccion);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"La consulta se ha realizado con éxito","Tipo"=>"success", "orden_produccion" => $orden_produccion];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th); 
        }
        return json_encode($mensaje);
    }
    public function FinalizarActividadIngenieria() {
        $datos = json_decode($_POST['data']);
        try {
            $radicado_item = radicaciones_items::find($datos -> idItemRadicado);
            $radicado_item -> estadoFinalizarIngenieria = 1;
            $radicado_item -> idResponsableOkIngenieria = $datos -> idResponsableRevisa;
            $radicado_item -> save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"La consulta se ha realizado con éxito","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            // dd($th); 
        }
        return json_encode($mensaje);
    }
    public function AnularDetalleItem() {
        $datos = json_decode($_POST['data']);
        try {
            $detalleItem = radicaciones_items_detalles::find($datos -> id);
            $detalleItem -> estado = 0;
            $detalleItem -> save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"La consulta se ha realizado con éxito","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th); 
        }
        return json_encode($mensaje);
    }
    public function BajarRadicadoPlanta() {
        $datos = json_decode($_POST['data']);
        $fechaCrea = date('Y-m-d');
        $fechaHoraCrea = date('Y-m-d H:i:s');
        try {
            $radicado = radicaciones::find($datos -> idRadicado);
            $radicado -> estado = 9;
            $radicado -> fecha_bajar_planta = $fechaCrea;
            $radicado -> save();

            // $radicadoPintura = radicaciones_pintura::create([
            //     'id_radicado' => $datos -> idRadicado,
            //     'estado' => 1,
            //     'id_usuario_crea' => Auth::user()->id,
            //     'fecha_crea' => $fechaHoraCrea,
            //     'updated_at' => $fechaHoraCrea,
            //     'id_usuario_modifica' => Auth::user()->id,
            // ]);


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"La consulta se ha realizado con éxito","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th); 
        }
        return json_encode($mensaje);
    }
    public function GuardarRevisionIngenieria() {
        $datos = json_decode($_POST['data']);
        try {
            $radicado = radicaciones::find($datos -> idRadicado);
            $radicado -> revision_material = $datos -> material;
            $radicado -> revision_cristal = $datos -> cristal;
            $radicado -> revision_paneles = $datos -> paneles;
            $radicado -> revision_accesorios = $datos -> accesorios;
            $radicado -> revision_estructura = $datos -> estructura;
            $radicado -> revision_detalles = $datos -> detalles;
            $radicado -> revision_observaciones = $datos -> observaciones;
            $radicado -> save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el registro con éxito","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            // dd($th); 
        }
        return json_encode($mensaje);
    }
    public function MostrarRevision() {
        $datos = json_decode($_POST['data']); 
        try {
            $revision = radicaciones::find($datos -> idRadicado);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta con éxito","Tipo"=>"success", "revision" => $revision];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            // dd($th); 
        }
        return json_encode($mensaje);
    }
    public function ObtenerIdsExportarIngenieria(Request $request) {
        $datos = json_decode($_POST['data']);
        try {
            // $request->session()->put('Radicaciones',$datos->registros);
            $registros = json_decode($datos->registros);
            $resultadoExportacion = [];

            if (count($registros) > 0) {
                foreach ($registros as $registro) {
                    $idRadicado = $registro->id;

                    // Consultar solo los campos necesarios de la tabla radicaciones
                    $item = DB::table('radicaciones')
                        ->select(
                            'fecha_ok_tecnico',
                            'fecha_inicio_ingenieria',
                            'fecha_ok_comercial',
                            'idLineaIng',
                            'idContrato',
                            'observaciones',
                        )
                        ->where('id', $idRadicado)
                        ->first();

                    // Validar que exista el item
                    if (!$item) {
                        continue;
                    }

                    // Calcular días
                    $diasIngenieria = $this->calcularDias($item->fecha_ok_tecnico, $item->fecha_inicio_ingenieria);
                    $diasTecnico = $this->calcularDiasTecnico($item->fecha_ok_tecnico, $item->fecha_ok_comercial);
                    $totalDias = $diasIngenieria + $diasTecnico;

                    // Línea de ingeniería
                    $lineaItem = '';
                    if (!empty($item->idLineaIng)) {
                        $lineaItem = DB::table('lineas_ingenieria')
                            ->where('id', $item->idLineaIng)
                            ->value('descripcion') ?? '';
                    }

                    // Colores por contrato
                    $coloresConcatenados = '';
                    if (!empty($item->idContrato)) {
                        $colores = DB::table('contratos_lines')
                            ->join('radicaciones_items', 'radicaciones_items.idItemContrato', '=', 'contratos_lines.id')
                            ->where('contratos_lines.idContrato', $item->idContrato)
                            ->pluck('contratos_lines.color')
                            ->unique()
                            ->filter(); // elimina vacíos

                        $coloresConcatenados = implode(', ', $colores->toArray());
                    }

                    // Construir objeto para exportar
                    $resultadoExportacion[] = [
                        'fecha_radicado'        => $registro->fechaRadicado,
                        'fecha_ok_ingenieria'   => $registro->fechaOkIngenieria,
                        'codigo'                => $registro->codigo,
                        'obra'                  => $registro->obra,
                        'valor'                 => $registro->valorRadicado,
                        'acabado'               => $coloresConcatenados,
                        'dias_ok'               => $diasTecnico,
                        'dias_ingenieria'       => $diasIngenieria,
                        'dias_totales'          => $totalDias,
                        'linea_trabajo'         => $lineaItem,
                        'responsable'           => $registro->nombresResponsables,
                        'metros'                => $registro->suma_valor,
                        'ciudad'                => $registro->nomMunicipio,
                        'descripcion'           => $item->observaciones ?? '',
                    ];
                }
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta con éxito","Tipo"=>"success", "datosExportar" => $resultadoExportacion];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function exportarRegistrosIngenieria(Request $request) {
        try {
                // $ids=json_decode($ids);
                $registros = $request->session()->get('Radicaciones');
                $registros=json_decode($registros);
                // dd($registros);
                $sumaValorBase = 0;
                if (count($registros) > 0) {
                    foreach ($registros as $registro) {
                        $sumaValorBase += floatval($registro->suma_valor);
                        $idRadicado=$registro->id;
                        $item=radicaciones::find($idRadicado);
                        $diasIngenieria = $this->calcularDias($item->fecha_ok_tecnico,$item->fecha_inicio_ingenieria);
                        //calculara dias de tecnico
                        // $diasTecnico = $this->calcularDiasTecnico($key->fechaOkTecnico, $key->fecha_inicio_ingenieria);
                        $diasTecnico = $this->calcularDiasTecnico($item->fecha_ok_tecnico, $item->fecha_ok_comercial);
                        $total = $diasIngenieria + $diasTecnico;
                        $item->dias_tecnico = $diasTecnico;
                        $item->dias_ingenieria = $diasIngenieria;
                        $item->dias_totales_ingenieria = $total;
                        $item->save();
                        $idContrato=$item->idContrato;
                        $idLineaIng=$item->idLineaIng;
                        $itemLineas="";
                        if ($idLineaIng!=null && $idLineaIng!="" ) {
                            $lineas=DB::table('lineas_ingenieria')
                                    ->where('id','=',$idLineaIng)
                                    ->get();
                            if (count($lineas) > 0) {
                                $itemLineas=$lineas[0]->descripcion;
                            }    
                        }
                        $registro->lineaItem=$itemLineas;
                        // dd($idContrato);
                        // contratos_lines::where('idContrato',$idContrato)
                        $coloresConcatenados = '';
                        if ($idContrato!=null) {
                            // $Reg=DB::table('contratos_lines')
                            //     ->selectRaw('color')
                            //     ->where('idContrato','=',$idContrato)
                            //     ->get();                              
                                $reg = DB::table('contratos_lines')
                                    ->join('contratos', 'contratos.id', '=', 'contratos_lines.idContrato')  
                                    ->join('radicaciones_items', 'radicaciones_items.idItemContrato', '=', 'contratos_lines.id')
                                    ->selectRaw('contratos_lines.color')
                                    ->where('contratos_lines.idContrato', '=', $idContrato)
                                    ->groupBy('color') // Agrupar por el campo color
                                    ->get();
                                if (count($reg) > 0) {
                                    // Utilizando la función collect para manejar la colección de colores
                                    $colores = collect($reg)->pluck('color');
                                      // Eliminar elementos repetidos en la colección de colores
                                    // Eliminar elementos duplicados en la colección de colores
                                    $coloresUnicos = $colores->unique();
                                    // Filtrar para eliminar elementos vacíos
                                    $coloresFiltrados = $coloresUnicos->filter(function ($valor) {
                                        return !empty($valor);
                                    });
                                    // dd($colores);
                                    // dd($colores);
                                    // Concatenar los colores separados por comas
                                    $coloresConcatenados = implode(', ', $coloresFiltrados->toArray());
                                }
                        }    
                        $registro->concatenado=$coloresConcatenados;                  
                    }                   
                }
                //  dd($registros);
                // dd($registros);
                // $registros=DB::table('radicaciones')
                // ->whereIn('id',$ids)
                // ->get();
                // $export = new IngenieriaExport($registros);
                if (is_array($registros)) {
                    // Crea una colección de Eloquent a partir del array
                    $registros = collect($registros);
                    // Descarga el archivo Excel
                    $request->session()->forget('Radicaciones');
                    $export= new IngenieriaExport($registros,$sumaValorBase);
                    // Excel::download(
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
                            'Content-Disposition' => 'attachment; filename=Reporte_ingenieria.xlsx',
                        ]
                    );
                }else {
                    return json_encode($mensaje);
                }
        } catch (\Throwable $th) {
            dd($th);
            //throw $th;
        }
    }

    public function ListarOrdenesProduccion() {
        $datos = json_decode($_POST['data']);
        try {
            $ordenes_produccion = ordenes_produccion_radicados::where("id_item_radicado", $datos -> idItemRadicado)
                ->select(
                    'id', 
                    'id_item_radicado',
                    'id_radicado',
                    'id_contrato',
                    'numero_estructura',
                    'orden_produccion', 
                    'largo', 
                    'alto', 
                    'area', 
                    'ubicacion', 
                    'cantidad_perfiles_unit',
                    'cantidad_perfiles_total as cantidad_perfiles', 
                    'cantidad_estructuras', 
                    'descripcion',
                    'id_sistema_produccion',
                    'id_produccion_linea',
                    'estado',
                    'id_usuario_crea', 
                    'created_at', 
                    'id_usuario_modifica', 
                    'updated_at'
                )
                ->get();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se encontraron los registros con éxito","Tipo"=>"success", "ordenes_produccion" => $ordenes_produccion];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function AgregarOrdenProduccion() {
        $datos = json_decode($_POST['data']);
        try {

            $orden_produccion = ordenes_produccion_radicados::create([
                'id_item_radicado' => $datos -> idItemRadicado,
                'id_radicado' => $datos -> idRadicado,
                'id_contrato' => $datos -> idContrato,
                'id_usuario_crea' => Auth::user()->id,
                'id_usuario_modifica' => Auth::user()->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'estado' => 1
            ]);

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el registro con éxito","Tipo"=>"success", "orden_produccion" => $orden_produccion];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal, contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function AgregarOrdenProduccionInicial() {
        $datos = json_decode($_POST['data']);
        try {
            $radicaciones_items_detalles = radicaciones_items_detalles::where("idItemRadicacion", $datos -> idItemRadicado)
                ->select('largo', 'alto', 'area', 'cantidad')
                ->get();

            $itemRadicado = radicaciones_items::where('id', $datos->idItemRadicado)->first();
            $idItemContrato = $itemRadicado->idItemContrato;
            
            // $ubicacion contiene el valor de la ubicacion (campo8) de la tabla contratos_lines
            $ubicacion = contratos_lines::where('id', $idItemContrato)
                            ->select('campo8')
                            ->first();

            $sistemas_produccion = produccion_sistemas::all();

            $itemContrato = contratos_lines::where('id', $idItemContrato)->select('campo4')->first();

            $sistemaIdEncontrado = null;
            // Asegúrate de que el campo4 no esté vacío
            if ($itemContrato && !empty($itemContrato->campo4)) {
                $campo4 = $itemContrato->campo4;
                $posicionPrimeraCoincidencia = PHP_INT_MAX;

                foreach ($sistemas_produccion as $sistema) {
                    $pos = strpos($campo4, $sistema->descripcion);
                    if ($pos !== false && $pos < $posicionPrimeraCoincidencia) {
                        $posicionPrimeraCoincidencia = $pos;
                        $sistemaIdEncontrado = $sistema->id;
                    }
                }
            }

            foreach ($radicaciones_items_detalles as $detalle) {
                $orden_produccion = ordenes_produccion_radicados::create([
                    'id_item_radicado' => $datos -> idItemRadicado,
                    'id_radicado' => $datos -> idRadicado,
                    'id_contrato' => $datos -> idContrato,
                    'largo' => $detalle -> largo,
                    'alto' => $detalle -> alto,
                    'area' => $detalle -> area,
                    'ubicacion' => $ubicacion -> campo8,
                    'cantidad_estructuras' => $detalle -> cantidad,
                    'id_sistema_produccion' => $sistemaIdEncontrado ?? 0,
                    'id_usuario_crea' => Auth::user()->id,
                    'id_usuario_modifica' => Auth::user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'estado' => 1
                ]);
            }

            $ordenes = ordenes_produccion_radicados::where("id_item_radicado", $datos -> idItemRadicado)->get();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el registro con éxito","Tipo"=>"success", "ordenes_produccion" => $ordenes];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal, contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function FinalizarOrdenesProduccion() {
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try { 

            foreach ($datos -> ordenes_produccion as $detalle) {
                $orden_produccion = ordenes_produccion_radicados::find($detalle -> id);
                $orden_produccion -> numero_estructura = $detalle -> numero_estructura;
                $orden_produccion -> orden_produccion = $detalle -> orden_produccion;
                $orden_produccion -> largo = $detalle -> largo;
                $orden_produccion -> alto = $detalle -> alto;
                $orden_produccion -> area = ($detalle -> largo * $detalle -> alto) / 1000000;
                $orden_produccion -> ubicacion = $detalle -> ubicacion;
                $orden_produccion -> cantidad_perfiles_unit = $detalle -> cantidad_perfiles;
                $orden_produccion -> cantidad_estructuras = $detalle -> cantidad_estructuras;
                $orden_produccion -> descripcion = $detalle -> descripcion;
                $orden_produccion -> id_sistema_produccion = $detalle -> id_sistema_produccion;
                $orden_produccion -> id_usuario_modifica = Auth::user()->id;
                $orden_produccion -> updated_at = date('Y-m-d H:i:s');
                $orden_produccion -> estado = 2;
                $orden_produccion -> save();
            } 

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el registro con éxito","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal, contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    } 

    public function GuardarOrdenProduccion() {
        $datos = json_decode($_POST['data']);
        try {
            $orden_produccion = ordenes_produccion_radicados::find($datos -> id);
            $orden_produccion -> numero_estructura = $datos -> numero_estructura;
            $orden_produccion -> orden_produccion = $datos -> orden_produccion;
            $orden_produccion -> largo = $datos -> largo;
            $orden_produccion -> alto = $datos -> alto;
            $orden_produccion -> area = ($datos -> largo * $datos -> alto) / 1000000;
            $orden_produccion -> ubicacion = $datos -> ubicacion;
            $orden_produccion -> cantidad_perfiles_unit = $datos -> cantidad_perfiles;
            $orden_produccion->orden_produccion = str_replace(' ', '', $datos->orden_produccion);
            if (strlen($orden_produccion->orden_produccion) == 6) {
                $orden_produccion->cantidad_perfiles_total = $datos->cantidad_perfiles * $datos->cantidad_estructuras;
            }else {
                $orden_produccion->cantidad_perfiles_total = $datos->cantidad_perfiles;
            }
            $orden_produccion -> cantidad_estructuras = $datos -> cantidad_estructuras;
            $orden_produccion -> descripcion = $datos -> descripcion;
            $orden_produccion -> id_sistema_produccion = $datos -> id_sistema_produccion;
            $orden_produccion -> id_produccion_linea = $datos -> id_produccion_linea;
            $orden_produccion -> id_usuario_modifica = Auth::user()->id;
            $orden_produccion -> updated_at = date('Y-m-d H:i:s');
            $orden_produccion -> estado = 2;
            $orden_produccion -> save();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el registro con éxito","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal, contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function EliminarOrdenProduccion() {
        $datos = json_decode($_POST['data']);
        try {
            $orden_produccion = ordenes_produccion_radicados::find($datos -> idOrdenProduccion);
            $orden_produccion -> delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"El registro se ha eliminado con éxito","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal, contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    } 

    public function TraerSistemasProduccion() {
        try {
            $sistemas = produccion_sistemas::all();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se encontraron los registros con éxito","Tipo"=>"success", "sistemas" => $sistemas];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal, contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }
    public function TraerEmailsRolCompras(){
        $destinatariosArray = [];
        try {
            $idsRolCompras = DB::table('users')
                            ->leftjoin('role_user','users.id', '=', 'role_user.user_id')
                            ->leftjoin('roles','role_user.role_id', '=', 'roles.id')
                            ->where('roles.id', 19)
                            ->pluck('users.id');
            foreach ($idsRolCompras as $key) {
                    $user = DB::table('users')
                            ->where('id', $key)
                            ->select('email')
                            ->first();

                if ($user) {
                $destinatariosArray[] = $user->email;
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se encontraron los registros con éxito","Tipo"=>"success", "destinatariosArray" => $destinatariosArray];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal, contactese con el administrador del sistema","Tipo"=>"error", "destinatariosArray" => $destinatariosArray];
        }
        return json_encode($mensaje);
    }

    public function GuardarRegistroPintura() {
        $datos = json_decode($_POST['data']);
        try {
            $registro = radicaciones_pintura::updateOrCreate(
                ['id_radicado' => $datos->idRadicado],
                [
                    'cantidad_barras' => $datos->cantidadBarras,
                    'saldo' => $datos->cantidadBarras,
                    'id_usuario_crea' => Auth::user()->id,
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );

            if ($registro->wasRecentlyCreated) {
                $registro->created_at = date('Y-m-d H:i:s');
                $registro->save();
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el registro con éxito","Tipo"=>"success", "registro" => $registro];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal, contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th); 
        }

        return json_encode($mensaje);
    }

    public function EliminarParticipanteIngenieria() {
        $datos = json_decode($_POST['data']);
        try {
            $responsableIngenieria = ingenierias_responsables::find($datos -> id);

            $idResponsable = $responsableIngenieria -> idResponsable;
            $idRadicado = $responsableIngenieria -> idRadicado;

            $responsableIngenieria -> delete();

            $nombreResponsable = DB::table('users')
                                ->where('id', $idResponsable)
                                ->select('name')
                                ->first();
            
            $radicado = radicaciones::find($idRadicado);
            if (strpos($radicado->nombresResponsables, $nombreResponsable->name) !== false) {
                $radicado->nombresResponsables = str_replace($nombreResponsable->name, '', $radicado->nombresResponsables);
                $radicado->nombresResponsables = trim($radicado->nombresResponsables, ', ');
            }
            $radicado->save();

            $ingenierias_responsables=DB::table('ingenierias_responsables')
                                ->selectRaw('ingenierias_responsables.*,users.name')
                                ->leftjoin('users', 'users.id', '=', 'ingenierias_responsables.idResponsable') 
                                ->where('idRadicado','=',$idRadicado)
                                ->get();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"El registro se ha eliminado con éxito",
                "Tipo"=>"success",
                "ingenierias_responsables" => $ingenierias_responsables
            ];

        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal, contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function AgregarParticipanteIngenieria() {
        $datos = json_decode($_POST['data']);
        try {
            $responsableIngenieria = ingenierias_responsables::create([
                'idResponsable' => $datos -> idUsuario,
                'idRadicado' => $datos -> idRadicado,
                'idUsuarioCrea' => Auth::user()->id,
                'fechaCrea' => date('Y-m-d')
            ]);

            $nombreResponsable = DB::table('users')
                                ->where('id', $datos -> idUsuario)
                                ->select('name')
                                ->first();

            $radicado = radicaciones::find($datos -> idRadicado);
            $radicado->nombresResponsables = $radicado->nombresResponsables . ', ' . $nombreResponsable->name;
            $radicado->save();

            $ingenierias_responsables=DB::table('ingenierias_responsables')
                                ->selectRaw('ingenierias_responsables.*,users.name')
                                ->leftjoin('users', 'users.id', '=', 'ingenierias_responsables.idResponsable') 
                                ->where('idRadicado','=',$datos->idRadicado)
                                ->get();

            $mensaje = ["Titulo"=>"Éxito",
                "Respuesta"=>"Se guardó el registro con éxito",
                "Tipo"=>"success", 
                "responsableIngenieria" => $responsableIngenieria, 
                "ingenierias_responsables" => $ingenierias_responsables
            ];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal, contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }
}
