<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\contratos;
use App\Models\radicaciones;
use App\Models\radicaciones_adjuntos;
use App\Models\terceros;
use App\Models\contratos_lines;
use App\Models\radicaciones_items;
use App\Models\obras;
use App\Models\contratos_totales;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Response;

class DashboardController extends Controller{

    public function TraerValoresIndicadores() {

        $datos = json_decode($_POST['data']);
        $Tipouser = Auth::user()->roles->first()->name;
        $idActual = Auth::user()->id;

        try {
            if ($Tipouser == "admin") {

                $contratosVivienda = contratos::whereBetween('fechaCrea', [$datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                            ->where('idLinea', 1)
                            ->where('postVenta','<>', 1)
                            ->where('estado','=', 'RADICADO')
                            ->pluck('id')->toArray();
                

                $contratosArketipo = contratos::whereBetween('fechaCrea', [$datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                            ->where('idLinea', 2)
                            ->where('postVenta','<>', 1)
                            ->where('estado','=', 'RADICADO')
                            ->pluck('id')->toArray();

                $contratosInstitucional = contratos::whereBetween('fechaCrea', [$datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                            ->where('idLinea', 3)
                            ->where('postVenta', '<>',  1)
                            ->where('estado','=', 'RADICADO')
                            ->pluck('id')->toArray();
                        
                $contratosPostVenta = contratos::whereBetween('fechaCrea', [$datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                            ->where('postVenta', 1)
                            ->where('estado','=', 'RADICADO')
                            ->pluck('id')->toArray();

                $totalContratosVivienda = DB::table('contratos_totales')
                            ->whereIn('idContrato', $contratosVivienda)
                            ->sum('precio_total');

                $totalContratosArketipo = DB::table('contratos_totales')
                            ->whereIn('idContrato', $contratosArketipo)
                            ->sum('precio_total');

                $totalContratosInstitucional = DB::table('contratos_totales')
                            ->whereIn('idContrato', $contratosInstitucional)
                            ->sum('precio_total');

                $totalContratosPostVenta = DB::table('contratos_totales')
                            ->whereIn('idContrato', $contratosPostVenta)
                            ->sum('precio_total');
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success", "TotalContratosVivienda"=>$totalContratosVivienda, "TotalContratosArketipo"=>$totalContratosArketipo, "TotalContratosInstitucional"=>$totalContratosInstitucional, "TotalContratosPostVenta"=>$totalContratosPostVenta];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function TraerValoresGraficaProductividadIngenieria() {
        $datos = json_decode($_POST['data']);

        try {
            $registrosPorMes = radicaciones::select(DB::raw('MONTH(fecha_ok_ingenieria) as mes'), DB::raw('SUM(valor_radicado_total) as total'))
                    ->whereYear('fecha_ok_ingenieria', date('Y'))
                    ->groupBy('mes')
                    ->get()->pluck('total', 'mes');
            

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success", "RegistrosPorMes"=>$registrosPorMes];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function TraerValoresVentaAsesores() {
        $datos = json_decode($_POST['data']);

        try {
            $contratos = DB::table('contratos')
                        ->select('id', 'idUsuarioCrea', 'fechaCrea')
                        ->whereBetween('fechaCrea', [
                            $datos->fechaInicio . ' 00:00:00', 
                            $datos->fechaFin . ' 23:59:59'
                        ])
                        ->where('estado', 'RADICADO')
                        ->get();

            $contratosPorUsuario = [];
            $ultimaFechaPorUsuario = [];
            
            foreach ($contratos as $contrato) {
                $usuarioId = $contrato->idUsuarioCrea;
                if (!isset($contratosPorUsuario[$usuarioId])) {
                    $contratosPorUsuario[$usuarioId] = ['contratos' => [], 'idMunicipio' => null];
                    $ultimaFechaPorUsuario[$usuarioId] = $contrato->fechaCrea;
                }
            
                $contratosPorUsuario[$usuarioId]['contratos'][] = $contrato->id;
                if ($ultimaFechaPorUsuario[$usuarioId] < $contrato->fechaCrea) {
                    $ultimaFechaPorUsuario[$usuarioId] = $contrato->fechaCrea;
                }
            }

            $usuarios = DB::table('users')
                ->whereIn('id', array_keys($contratosPorUsuario))
                ->get(['id', 'name', 'idMunicipio']);

            $infoUsuarios = [];
            foreach ($usuarios as $usuario) {
                $infoUsuarios[$usuario->id] = [
                    'nombre' => $usuario->name,
                    'idMunicipio' => $usuario->idMunicipio
                ];
            }

            $municipiosIds = collect($infoUsuarios)->pluck('idMunicipio')->unique()->filter()->all();

            $nombresMunicipios = DB::table('municipios')
                                ->whereIn('id_municipio', $municipiosIds)
                                ->pluck('municipio', 'id_municipio');

            $resultados = [];

            foreach ($contratosPorUsuario as $usuarioId => $info) {
                $total = DB::table('contratos_totales')
                            ->whereIn('idContrato', $info['contratos'])
                            ->sum('subTotal');
            
                $nombreUsuario = $infoUsuarios[$usuarioId]['nombre'] ?? 'Usuario no encontrado';
                $idMunicipio = $infoUsuarios[$usuarioId]['idMunicipio'] ?? null;
                $nombreMunicipio = $nombresMunicipios[$idMunicipio] ?? 'Municipio no encontrado';
                $ultimaFechaContrato = $ultimaFechaPorUsuario[$usuarioId] ?? 'Fecha no disponible';
            
                $resultados[] = [
                    'idUsuario' => $usuarioId, // 'idUsuario' => $usuarioId,
                    'nombreUsuario' => $nombreUsuario,
                    'totalValor' => $total,
                    'nombreMunicipio' => $nombreMunicipio,
                    'ultimaFechaContrato' => $ultimaFechaContrato,
                ];
            }
            

            // dd($resultados);



            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success", "ValoresVentasAsesores"=>$resultados];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function TraerValoresVentaSistemas() {
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try {

            $idsContratos = DB::table('contratos')
                ->whereBetween('fechaCrea', [ $datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                ->where('estado', '=' , 'RADICADO')
                ->pluck('id');


            $query = DB::table('contratos')
                ->select(
                    'contratos.id',
                    'contratos.radicado',
                    'contratos.estado',
                    DB::raw('DATE_FORMAT(contratos.fechaCrea, "%b %d, %Y") as fecha'),
                    DB::raw('DATE_FORMAT(contratos.fechaInicio, "%b %d, %Y") as fechaInicio'),
                    DB::raw('DATE_FORMAT(contratos.fechaFin, "%b %d, %Y") as fechaFin'),
                    DB::raw('DATE(contratos.fechaCrea) as fechaCreaSinFormato'),
                    'terceros.estado as estadoTercero',
                    'terceros.nombres',
                    'terceros.apellidos',
                    'terceros.identificacion',
                    'terceros.razon_social',
                    'terceros.nombre_contacto',
                    'terceros.tipoIdentificacion',
                    'terceros.telefono',
                    'obras.nombre as nombre_obra',
                    'contratos.ok_contratacion',
                    'contratos.ok_juridica',
                    'terceros.id as idTer',
                    'lineas.descripcion as descLinea',
                    'contratos_totales.subTotal as valorContrato',
                    'users.name as nombreAsesor'
                )
                ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                ->leftJoin('users', 'users.id', '=', 'contratos.idUsuarioCrea')
                ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                ->leftJoin('lineas', 'lineas.id', '=', 'contratos.idLinea')
                ->leftJoin('contratos_totales', 'contratos_totales.idContrato', '=', 'contratos.id')
                ->whereNotNull('contratos.idCliente')
                ->where('contratos.idCliente', '!=', '241')
                ->whereIn('contratos.id', $idsContratos)
                ->groupBy('contratos.id')
                ->orderBy('contratos.fechaCrea', 'desc');
            $contratos = $query->get();
            
            $series = ['VERONA53', 'TOSCANA', 'SERIE35', 'TORINO', 'MILANO_PLUS', 'PRACTIKA', 'ALN_3890', 'MILANO_LIGHT', 'SVELTE50', 'FLOTADA SISTEMA CW50', 'UNITIZ_3PLUS', 'UNITIZ_6'];

            $resultados = [];
            $resultadosPendienteRadicacion = [];
            $resultadosRadicados = [];

            $contratosMayorArea = [];

            foreach ($series as $serie) {

                if ($datos->tipoTabla == 'ventasSistemas') {
                    # code...
                    $contratosConSerie = DB::table('contratos_lines')
                                        ->join('contratos', 'contratos_lines.idContrato', '=', 'contratos.id')
                                        ->join('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
                                        ->select('contratos.id as idContrato','municipios.municipio', 'contratos_lines.campo4', DB::raw('SUM(contratos_lines.campo16) as totalArea'), DB::raw('SUM(contratos_lines.campo16 * contratos_lines.campo22) as totalPrecio'))
                                        ->whereIn('contratos_lines.idContrato', $idsContratos)
                                        // ->whereBetween('contratos_lines.created_at', [ $datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                                        ->where('contratos_lines.campo4', 'LIKE', "%{$serie}%")
                                        ->groupBy('contratos_lines.campo4')
                                        ->orderByDesc('totalPrecio')
                                        ->first();
                                        
                } elseif ($datos->tipoTabla == 'pendientesRadicacionSistemas') {
                    # code...
                    $contratosConSerie = DB::table('contratos_lines')
                                        ->join('contratos', 'contratos_lines.idContrato', '=', 'contratos.id')
                                        ->join('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
                                        ->select('contratos.id as idContrato','municipios.municipio', 'contratos_lines.campo4', DB::raw('SUM(contratos_lines.saldoM2) as totalArea'), DB::raw('SUM(contratos_lines.saldoM2 * contratos_lines.campo22) as totalPrecio'))
                                        ->whereIn('contratos_lines.idContrato', $idsContratos)
                                        // ->whereBetween('contratos_lines.created_at', [ $datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                                        ->where('contratos_lines.campo4', 'LIKE', "%{$serie}%")
                                        ->groupBy('contratos_lines.campo4')
                                        ->orderByDesc('totalPrecio')
                                        ->first();
                } elseif ($datos->tipoTabla == 'radicadosSistemas') {
                    # code...
                    $contratosConSerie = DB::table('radicaciones_items')
                                        ->join('contratos_lines', 'radicaciones_items.idItemContrato', '=', 'contratos_lines.id')
                                        ->join('radicaciones_items_detalles', 'radicaciones_items.id', '=', 'radicaciones_items_detalles.idItemRadicacion')
                                        ->join('contratos', 'contratos_lines.idContrato', '=', 'contratos.id')
                                        ->join('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
                                        ->select('contratos.id as idContrato',
                                            'municipios.municipio',
                                            'contratos_lines.campo4',
                                            DB::raw('SUM(radicaciones_items_detalles.area) as totalArea'),
                                            DB::raw('SUM(radicaciones_items_detalles.area * contratos_lines.campo22) as totalPrecio')
                                        )
                                        ->whereBetween('radicaciones_items_detalles.fechaCrea', [$datos->fechaInicio . ' 00:00:00', $datos->fechaFin . ' 23:59:59'])
                                        ->where('radicaciones_items.estadoItem', '=', 1)
                                        ->whereIn('contratos_lines.idContrato', $idsContratos)
                                        ->where('contratos_lines.campo4', 'LIKE', "%{$serie}%")
                                        ->groupBy('contratos_lines.campo4')
                                        ->orderByDesc('totalPrecio')
                                        ->first();
                    
                }

                if ($contratosConSerie) {
                    $resultados[] = [
                        // 'idContrato' => $contratosMayorArea[] = $contratosConSerie->idContrato,
                        'serie' => $serie,
                        'municipio' => $contratosConSerie->municipio,
                        'area' => $contratosConSerie->totalArea,
                        'precio' => $contratosConSerie->totalPrecio,
                    ];

                    $contratosMayorArea[] = $contratosConSerie;
                }
            }

            // $Tipouser = Auth::user()->roles->first()->name;
            // if ($Tipouser == "admin") {
            //     dd(['resultado' => $contratosMayorArea], ['ids' => $idsContratos]);
            // }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success", "ValoresVentasSistemas"=>$resultados, "contratos" => $contratos];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"];
            dd($th);

        }

        return json_encode($mensaje);
    }

    public function TraerInformacionMapa() {
        $datos = json_decode($_POST['data']);

        try {
            $contratos = DB::table('contratos')
                    ->whereBetween('fechaCrea', [$datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                    ->get(['id', 'idMunicipio']);

            $municipiosIds = $contratos->pluck('idMunicipio')->unique()->toArray();

            $departamentos = DB::table('municipios')
                    ->join('departamentos', 'municipios.departamento_id', '=', 'departamentos.id_departamento')
                    ->whereIn('municipios.id_municipio', $municipiosIds)
                    ->pluck('departamentos.departamento', 'departamentos.id_departamento');
            
                // Obtener el mapeo de idMunicipio a departamento_id
            $municipioADepartamento = DB::table('municipios')
                    ->whereIn('id_municipio', $municipiosIds)
                    ->pluck('departamento_id', 'id_municipio');

            // Preparar un array para almacenar los totales por departamento
            $totalesPorDepartamento = [];

            // Iterar sobre los contratos para agruparlos por departamento y sumar
            foreach ($contratos as $contrato) {
                $departamentoId = $municipioADepartamento[$contrato->idMunicipio] ?? null;
                if ($departamentoId) {
                    if (!isset($totalesPorDepartamento[$departamentoId])) {
                        $totalesPorDepartamento[$departamentoId] = 0; // Inicializar si no existe
                    }
                    // Sumar los precio_total de contratos_totales para este contrato
                    $precioTotal = DB::table('contratos_totales')
                        ->where('idContrato', $contrato->id)
                        ->sum('precio_total');
                    
                    $totalesPorDepartamento[$departamentoId] += $precioTotal;
                }
            }

            // Asignar nombres a los totales por departamento
            $resultados = [];

            foreach ($totalesPorDepartamento as $departamentoId => $total) {
                $nombreDepartamento = $departamentos[$departamentoId] ?? 'Desconocido';
                $resultados[] = [
                    'departamento' => $nombreDepartamento,
                    'total' => $total,
                ];
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success", "InformacionMapa"=>$resultados];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function TraerTipoUsuario() {
        $Tipouser = Auth::user()->roles->first()->name;
        
        try {
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success", "TipoUser"=>$Tipouser];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"];
            dd($th);
        }

        return  json_encode($mensaje);
    }

    public function ListarContratosIndicadores() {
        $datos = json_decode($_POST['data']);
        $idActual = Auth::user()->id;
        try {

            if ($datos -> linea != 'postventa') {
                $query = DB::table('contratos')
                        ->select(
                            'contratos.id',
                            'contratos.radicado as consecutivo',
                            'contratos.estado',
                            DB::raw('DATE_FORMAT(contratos.fechaCrea, "%b %d, %Y") as fecha'),
                            DB::raw('DATE_FORMAT(contratos.fechaInicio, "%b %d, %Y") as fechaInicio'),
                            DB::raw('DATE_FORMAT(contratos.fechaFin, "%b %d, %Y") as fechaFin'),
                            'terceros.estado as estadoTercero',
                            'terceros.nombres',
                            'terceros.apellidos',
                            'terceros.identificacion',
                            'terceros.razon_social',
                            'terceros.nombre_contacto',
                            'terceros.tipoIdentificacion',
                            'terceros.telefono',
                            'obras.nombre as nombre_obra',
                            'contratos.ok_contratacion',
                            'contratos.ok_juridica',
                            'terceros.id as idTer',
                            'lineas.descripcion as descLinea',
                            'contratos_totales.precio_total as valorContrato'
                        )
                        ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                        ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                        ->leftJoin('lineas', 'lineas.id', '=', 'contratos.idLinea')
                        ->leftJoin('contratos_totales', 'contratos_totales.idContrato', '=', 'contratos.id')
                        ->whereNotNull('contratos.idCliente')
                        ->where('contratos.postVenta', "!=", 1)
                        ->where('contratos.idLinea', $datos -> linea)
                        ->where('contratos.estado','=', 'RADICADO')
                        ->whereBetween('contratos.fechaCrea', [$datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59']);
                    if ($idActual != 2) {
                        $query->where('contratos.idCliente', '!=', '241');
                    }
                    $query->groupBy('contratos.id')
                        ->orderBy('contratos.fechaCrea', 'desc');
                    $contratos = $query->get();
            }else{
                $query = DB::table('contratos')
                        ->select(
                            'contratos.id',
                            'contratos.radicado as consecutivo',
                            'contratos.estado',
                            DB::raw('DATE_FORMAT(contratos.fechaCrea, "%b %d, %Y") as fecha'),
                            DB::raw('DATE_FORMAT(contratos.fechaInicio, "%b %d, %Y") as fechaInicio'),
                            DB::raw('DATE_FORMAT(contratos.fechaFin, "%b %d, %Y") as fechaFin'),
                            'terceros.estado as estadoTercero',
                            'terceros.nombres',
                            'terceros.apellidos',
                            'terceros.identificacion',
                            'terceros.razon_social',
                            'terceros.nombre_contacto',
                            'terceros.tipoIdentificacion',
                            'terceros.telefono',
                            'obras.nombre as nombre_obra',
                            'contratos.ok_contratacion',
                            'contratos.ok_juridica',
                            'terceros.id as idTer',
                            'lineas.descripcion as descLinea',
                            'contratos_totales.precio_total as valorContrato'
                        )
                        ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                        ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                        ->leftJoin('lineas', 'lineas.id', '=', 'contratos.idLinea')
                        ->leftJoin('contratos_totales', 'contratos_totales.idContrato', '=', 'contratos.id')
                        ->whereNotNull('contratos.idCliente')
                        ->where('contratos.postVenta', 1)
                        ->where('contratos.estado','=', 'RADICADO')
                        ->whereBetween('contratos.fechaCrea', [$datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59']);
                    if ($idActual != 2) {
                        $query->where('contratos.idCliente', '!=', '241');
                    }
                    $query->groupBy('contratos.id')
                        ->orderBy('contratos.fechaCrea', 'desc');
                    $contratos = $query->get();
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success", "contratos"=>$contratos];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function TraerValoresGraficaBarrasContratos() {
        $datos = json_decode($_POST['data']);
        try {
            $contratosIds = contratos::whereBetween('fechaCrea', [$datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                        ->where('postVenta','<>', 1)
                        ->where('estado','=', 'RADICADO')
                        ->pluck('id')->toArray();
                        
            $totalContratos = DB::table('contratos_totales')
                        ->whereIn('idContrato', $contratosIds)
                        ->sum('subTotal');

            $totalAreaContratos = DB::table('contratos_lines')
                        ->whereIn('idContrato', $contratosIds)
                        ->sum('campo16');


            $series = ['VERONA53', 'TOSCANA', 'SERIE35', 'TORINO', 'MILANO_PLUS', 'PRACTIKA', 'ALN_3890', 'MILANO_LIGHT', 'SVELTE50', 'FLOTADA SISTEMA CW50', 'UNITIZ_3PLUS', 'UNITIZ_6'];

            $resultadosContratos = [];
            
            $mayorAreaContratos = 0;
            $serieMayorAreaContratos = null;
            
            foreach ($series as $serie) {
                $contratosConSerie = DB::table('contratos_lines')
                                    ->join('contratos', 'contratos_lines.idContrato', '=', 'contratos.id')
                                    ->join('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
                                    ->select('municipios.municipio', 'contratos_lines.campo4', DB::raw('SUM(contratos_lines.campo16) as totalArea'), DB::raw('SUM(contratos_lines.campo20) as totalPrecio'))
                                    ->whereIn('contratos_lines.idContrato', $contratosIds)
                                    ->where('contratos_lines.campo4', 'LIKE', "%{$serie}%")
                                    ->groupBy('municipios.municipio')
                                    ->orderByDesc('totalPrecio')
                                    ->first();
            
                if ($contratosConSerie && $contratosConSerie->totalArea > $mayorAreaContratos) {
                    $mayorAreaContratos = $contratosConSerie->totalArea;
                    $serieMayorAreaContratos = $serie;
                }
            }
            

            $radicadosIds = radicaciones::whereBetween('fecha_ok_ingenieria', [$datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                        ->where('idTipo', 1)
                        ->pluck('id')->toArray();

            $radicadosItemsIds = radicaciones_items::whereIn('idRadicacion', $radicadosIds)
                        ->pluck('idItemContrato')->toArray();

            $serieMasRepetidaRadicados = DB::table('contratos_lines')
                        ->whereIn('id', $radicadosItemsIds)
                        ->select('campo4')
                        ->get();
    
            $seriesContadas = array_count_values(array_reduce($serieMasRepetidaRadicados->toArray(), function ($carry, $item) {
                $carry = array_merge($carry, array_map('trim', explode(',', $item->campo4)));
                return $carry;
            }, []));
            
            $serieMasRepetidaRadicados = '';
            $maxRepeticiones = 0;
            
            foreach ($seriesContadas as $serie => $repeticiones) {
                foreach ($series as $serieBusqueda) {
                    if (stripos($serie, $serieBusqueda) !== false && $repeticiones > $maxRepeticiones) {
                        $serieMasRepetidaRadicados = $serie;
                        $maxRepeticiones = $repeticiones;
                    }
                }
            }

            $totalAreaRadicados = radicaciones::whereBetween('fecha_ok_ingenieria', [$datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                        ->where('idTipo', 1)
                        ->sum('area_radicado');
            
            $totalRadicados = radicaciones::whereBetween('fecha_ok_ingenieria', [$datos -> fechaInicio . ' 00:00:00', $datos -> fechaFin . ' 23:59:59'])
                        ->where('idTipo', 1)
                        ->sum('valor_radicado_total');

            $totalAreaPendientes = $totalAreaContratos - $totalAreaRadicados;
            $totalValorPendientes = $totalContratos - $totalRadicados;
            $sistemaPredominantePendientes = $serieMayorAreaContratos;

            $totalPendiente = contratos_lines::whereIn('idContrato', $contratosIds)
                        ->where('formato_cotizacion', '!=', 2)
                        ->sum(\DB::raw('saldoM2 * campo22'));
            
            
                        
            $mensaje = ["Titulo"=>"Éxito",
                        "Respuesta"=>"Se actualizó el registro de manera correcta",
                        "Tipo"=>"success", 
                        "valorTotalContratos"=>$totalContratos, 
                        "areaTotalContratos" => $totalAreaContratos, 
                        "sistemaPredominanteContratos" => $serieMayorAreaContratos, 
                        "sistemaPredominanteRadicados" => $serieMasRepetidaRadicados, 
                        "areaTotalRadicados" => $totalAreaRadicados, 
                        "valorTotalRadicados" => $totalRadicados,
                        "areaTotalPendientes" => $totalAreaPendientes,
                        "valorTotalPendientes" => $totalValorPendientes,
                        "sistemaPredominantePendientes" => $sistemaPredominantePendientes,
                        "totalPendiente" => $totalPendiente
                    ];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"];
            dd($th); 
        }

        return json_encode($mensaje); 
    }
    
    public function TraerValoresGraficaCapacidadInstalada() {
        $datos = json_decode($_POST['data']);

        try {
            // $radicadosEnPlanta = radicaciones::where('idTipo', 1)
            //             ->where('estado', 9)
            //             ->sum('area_radicado');
            
            // $
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
