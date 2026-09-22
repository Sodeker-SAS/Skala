<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CorreoController;
use App\Http\Controllers\pusherController;
use App\Models\contratos;
use App\Models\obras;
use App\Models\terceros;
use App\Models\lineas;
use App\Models\contratos_adjuntos;
use App\Models\seguimientos_contratos;
use App\Models\contratos_lines;
use App\Models\contratos_resumenes;
use App\Models\contratos_participantes;
use App\Models\respuestas_seguimientos;
use App\Models\contratos_totales;
use App\Models\terceros_adjuntos;
use App\Models\respuestas_contratos_adjuntos;
use App\Models\seguimientos_contratos_adjuntos;
use App\Models\kardex_contratos;
use App\Models\User;
use App\Models\paises;
use App\Models\precios_instalaciones_sap_items;
use App\Models\precios_instalaciones_lines;
use App\Models\contratos_lines_historial;


use App\Imports\ProductosImport;
use App\Imports\ProductosApuImport;
use App\Imports\ArketiposImport;
use App\Exports\ContratosExport;
use App\Exports\ContratosLinesExport;
use App\Exports\PreliquidacionExport;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\File;
use Spatie\PdfToText\Pdf;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

date_default_timezone_set('America/Bogota');

class ContratosController extends Controller
{ 
    public function index()
    {
        return view('contratos.index');
    }
    public function Listar() {
        $contratos="";
        $terceros=""; 
        $municipios="";
        $obras="";
        $lineas="";
        $usuarios="";
        $Tipouser ="";
        $idActual ="";
        $tiposIdentificacion = "";
        $asesores = "";
        try{
            $this->llenarCamposSaldosLines();
            // Obtén la fecha de ayer
            $fechaAyer = Carbon::yesterday();
            // Realiza la consulta DELETE
            //campo 14 es la cantidad , el campo 18 es el valor unitario
            DB::table('contratos_lines')
                ->whereNull('campo14')
                ->whereNull('campo18')
                ->whereNull('campo20')
                ->where('created_at', '<', $fechaAyer)
                ->delete();
            $Tipouser = Auth::user()->roles->first()->name;
            $idActual = Auth::user()->id;
            $fechaActual = Carbon::now()->toDateString();
            // Filtrar y eliminar los registros anteriores a la fecha actual
            contratos::whereDate('fechaCrea', '<', $fechaActual)->where('idCliente','=',null)->delete();
            // $contratos =  contratos::get();
            if ($Tipouser == 'admin' ||
                $Tipouser == 'contratacion' ||
                $Tipouser == 'juridica' ||
                $Tipouser == 'presupuestos' ||
                $Tipouser == 'jefe_desarrollo' ||
                $Tipouser == 'asistentecomercial' ||
                $Tipouser == 'compras' ||
                $Tipouser == 'contabilidad' ||
                $Tipouser == 'direccionCalidad' || 
                $Tipouser == 'comprasVidrioPaneles' ||
                $Tipouser == 'comprasAccesoriosPerfiles' ||
                $Tipouser == 'api' ||
                $Tipouser == 'auditoria' ||
                $Tipouser == 'asistenteproduccion'
            ) {
                $query = DB::table('contratos')
                    ->select(
                        'contratos.id',
                        'contratos.radicado',
                        'contratos.estado',
                        'contratos.consecutivo',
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
                    ->whereNotNull('contratos.idCliente');
                if ($idActual != 2) {
                    $query->where('contratos.idCliente', '!=', '241');
                }
                // if ($Tipouser == 'compras') {
                //     $query->where('contratos.estado', '=', 'RADICADO');
                // }
                $query->groupBy('contratos.id')
                    ->orderBy('contratos.fechaCrea', 'desc');
                $contratos = $query->get();
            } else {
                $contratos = DB::table('contratos')
                        ->select([
                            'contratos.id',
                            'contratos.radicado',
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
                            'terceros.telefono',
                            'obras.nombre as nombre_obra',
                            'terceros.tipoIdentificacion',
                            'contratos.ok_contratacion',
                            'contratos.ok_juridica',
                            'lineas.descripcion as descLinea',
                            'contratos_totales.subTotal as valorContrato'
                        ])
                        ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                        ->leftJoin('contratos_participantes', 'contratos_participantes.idContrato', '=', 'contratos.id')
                        ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                        ->leftJoin('lineas', 'lineas.id', '=', 'contratos.idLinea')
                        ->leftJoin('contratos_totales', 'contratos_totales.idContrato', '=', 'contratos.id')
                        ->whereNotNull('contratos.idCliente')
                        ->where(function ($query) use ($idActual, $Tipouser) {
                            $query->where(function ($propios) use ($idActual) {
                                $propios->where('contratos.idUsuarioCrea', $idActual)
                                    ->orWhere('contratos.idCliente', $idActual)
                                    ->orWhere('contratos_participantes.idUsuario', $idActual)
                                    ->where('contratos_participantes.estado', 1);
                            });
                            // El encargado de post-venta ve ademas todos los contratos marcados como post-venta
                            if ($Tipouser == 'encargado_post_venta') {
                                $query->orWhere('contratos.postVenta', 1);
                            }
                        })
                        ->groupBy('contratos.id')
                        ->orderBy('contratos.fechaCrea', 'desc')
                        ->get();

                // Los contratos de post-venta que no son propios solo se pueden consultar
                if ($Tipouser == 'encargado_post_venta') {
                    $idsContratosPropios = $this->idsContratosPropios($idActual);
                    foreach ($contratos as $contrato) {
                        $contrato->solo_lectura = in_array($contrato->id, $idsContratosPropios) ? 0 : 1;
                    }
                }
            }
            $terceros =  DB::table('terceros')
                        ->selectRaw('id,identificacion,nombres,apellidos,estado, razon_social,nombre_contacto')
                        ->where('nombres','<>',null)
                        ->whereNotNull('razon_social')
                        ->get();
            $municipios = DB::table('municipios') -> distinct()
                        -> leftJoin('departamentos', 'departamentos.id_departamento', '=', 'municipios.departamento_id')
                        -> selectRaw('municipios.*, departamentos.departamento')
                        -> get();
            $paises = paises::all();
            $usuarios=DB::table('users')
                    ->selectRaw('id,name')
                    ->get();
            $tiposIdentificacion = DB::table('tipo_identificaciones')
                    ->selectRaw('id,descripcion')
                    -> get();
            $obras=obras::get();
            $lineas=lineas::get();
            $asesores = DB::table('users')
                    ->select('id', 'name')
                    ->whereIn('id', function($query) {
                        $query->select('user_id')
                            ->from('role_user')
                            ->where('role_id', 3);
                    })->get();
            // //dd($contratos);
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success",
                "contratos"=>$contratos,
                "terceros"=>$terceros,
                "municipios"=>$municipios,
                "paises"=>$paises,
                "obras"=>$obras,
                "lineas"=>$lineas,
                "usuarios"=>$usuarios,
                "Tipouser"=>$Tipouser,
                "idActual"=>$idActual,
                "tiposIdentificacion"=>$tiposIdentificacion,
                "asesores"=>$asesores
            ];
        } catch(\Exception $e) {
            // //dd($e);
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",
                "contratos"=>$contratos,
                "terceros"=>$terceros,
                "municipios"=>$municipios,
                "obras"=>$obras,
                "lineas"=>$lineas,
                "usuarios"=>$usuarios,
                "Tipouser"=>$Tipouser,
                "idActual"=>$idActual
            ];
        }
        return json_encode($mensaje);
    }
    /**
     * Ids de los contratos creados por el usuario o en los que participa.
     */
    private function idsContratosPropios($idUsuario): array
    {
        return DB::table('contratos')
            ->leftJoin('contratos_participantes', 'contratos_participantes.idContrato', '=', 'contratos.id')
            ->where(function ($query) use ($idUsuario) {
                $query->where('contratos.idUsuarioCrea', $idUsuario)
                    ->orWhere('contratos.idCliente', $idUsuario)
                    ->orWhere(function ($participa) use ($idUsuario) {
                        $participa->where('contratos_participantes.idUsuario', $idUsuario)
                            ->where('contratos_participantes.estado', 1);
                    });
            })
            ->distinct()
            ->pluck('contratos.id')
            ->all();
    }

    /**
     * El encargado de post-venta solo puede consultar los contratos de post-venta que no son suyos.
     */
    private function esContratoSoloLecturaPostVenta($idContrato): bool
    {
        $usuario = Auth::user();
        if (!$usuario || optional($usuario->roles->first())->name != 'encargado_post_venta') {
            return false;
        }

        $esPropio = DB::table('contratos')
            ->leftJoin('contratos_participantes', 'contratos_participantes.idContrato', '=', 'contratos.id')
            ->where('contratos.id', $idContrato)
            ->where(function ($query) use ($usuario) {
                $query->where('contratos.idUsuarioCrea', $usuario->id)
                    ->orWhere('contratos.idCliente', $usuario->id)
                    ->orWhere(function ($participa) use ($usuario) {
                        $participa->where('contratos_participantes.idUsuario', $usuario->id)
                            ->where('contratos_participantes.estado', 1);
                    });
            })
            ->exists();

        return !$esPropio;
    }

    public function Eliminar(){
        $datos=json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        try{
            $flight = contratos::find($datos->id);
            if ($flight) {
                $flight -> estado = "ANULADO";
                $flight->updated_at=$fechaTime;
                $flight -> save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    /**
     * Guarda en terceros_adjuntos los archivos del cliente que llegan junto con el
     * contrato. Se llama dentro de la transacción de Crear/Actualizar para que los
     * adjuntos y el contrato queden guardados de una sola vez o ninguno.
     * Retorna las rutas de los archivos para transferirlos a Synology o borrarlos.
     */
    private function guardarAdjuntosClienteContrato(Request $request, $idCliente)
    {
        $archivosGuardados=[];
        if ($idCliente == null || $idCliente == "" || !$request->hasFile('adjuntosCliente')) {
            return $archivosGuardados;
        }
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        try {
            foreach ($request->file('adjuntosCliente') as $file) {
                $nombreCompletoArchvio = $file->getClientOriginalName();
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo = $this->quitarAcentos($nombreDelArchivo);
                $extension = $file->getClientOriginalExtension();
                $tamañoEnMegas = $file->getSize() / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $file->storeAs('documentos', $compPic1);
                $parteUrl = $hostWithProtocol.'/storage/documentos/';
                terceros_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>$extension,
                    'idTercero'=>$idCliente,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'temporal'=>1,
                ]);
                array_push($archivosGuardados,[
                    'path'=>$path,
                    'rutaLocal'=>Storage::path($path),
                    'rutaRemota'=>'/Skala/'.$compPic1,
                    'nombre'=>$nombreDelArchivo.'.'.$extension,
                ]);
            }
        } catch (\Throwable $th) {
            // Si falla a mitad de la carga se borran los que alcanzaron a subirse y
            // se propaga el error para que Crear/Actualizar reviertan la transacción.
            $this->eliminarAdjuntosClienteContrato($archivosGuardados);
            throw $th;
        }
        return $archivosGuardados;
    }
    /**
     * Programa el envío de los adjuntos a Synology para después de responderle al
     * usuario. Es una operación externa, lenta y que no hace parte de la transacción,
     * así que no tiene por qué demorar el guardado del contrato.
     */
    private function transferirAdjuntosClienteSynology(array $archivosGuardados)
    {
        if (count($archivosGuardados) == 0 || !config('services.synology.enabled')) {
            return false;
        }
        app()->terminating(function () use ($archivosGuardados) {
            try {
                $fileController = new FileTransferController();
                $fallidos = $fileController->transferMultipleToSynology($archivosGuardados);
                foreach ($fallidos as $archivo) {
                    Log::error('No se pudo transferir a Synology el adjunto: '.$archivo['rutaLocal']);
                }
            } catch (\Throwable $th) {
                // Nada de lo que pase aquí puede escaparse: ya se le respondió al
                // usuario y una excepción en este punto corrompe la respuesta.
                Log::error('Error transfiriendo adjuntos a Synology: '.$th->getMessage());
            }
        });
    }
    /**
     * Información para notificar por correo los adjuntos nuevos del cliente:
     * los correos de contratación y contabilidad, los datos del cliente, los nombres
     * de los archivos y quién los cargó. Va vacía si no se guardó ningún adjunto.
     */
    private function informacionCorreoAdjuntosCliente(int $idCliente, array $archivosGuardados)
    {
        $informacion=[
            "correos"=>[],
            "cliente"=>null,
            "archivos"=>[],
            "usuario"=>""
        ];
        if (count($archivosGuardados) == 0) {
            return $informacion;
        }
        try {
            $correos=DB::table('users')
                    ->join('role_user', 'role_user.user_id', '=', 'users.id')
                    ->join('roles', 'role_user.role_id', '=', 'roles.id')
                    ->whereIn('roles.name',['contratacion','contabilidad', 'direccionCalidad'])
                    ->whereNotNull('users.email')
                    ->where('users.email','!=','')
                    ->distinct()
                    ->pluck('users.email')
                    ->toArray();
            $cliente=terceros::find($idCliente);
            $nombreCliente="";
            $identificacion="";
            if ($cliente) {
                // Se arma con los campos del tercero y no con nombreCompletoBusqueda
                // porque ese trae la identificación pegada al nombre.
                $nombreCliente=trim($cliente->razon_social.' '.$cliente->nombres.' '.$cliente->apellidos);
                if ($nombreCliente == "") {
                    $nombreCliente=trim($cliente->nombreCompletoBusqueda);
                }
                $identificacion=$cliente->identificacion;
                if ($cliente->dv != null && $cliente->dv != "") {
                    $identificacion=$identificacion.'-'.$cliente->dv;
                }
            }
            $informacion["correos"]=$correos;
            $informacion["cliente"]=[
                "id"=>$idCliente,
                "nombre"=>$nombreCliente,
                "identificacion"=>$identificacion
            ];
            // $informacion["archivos"]=array_column($archivosGuardados,'nombre');
            $informacion["usuario"]=Auth::user()->name;
        } catch (\Throwable $th) {
            Log::error('No se pudo armar la información del correo de adjuntos: '.$th->getMessage());
        }
        return $informacion;
    }
    /**
     * Borra los archivos que alcanzaron a subirse cuando la transacción se revierte,
     * para no dejar archivos sin registro en la base de datos.
     */
    private function eliminarAdjuntosClienteContrato(array $archivosGuardados)
    {
        foreach ($archivosGuardados as $archivo) {
            try {
                Storage::delete($archivo['path']);
            } catch (\Throwable $th) {
                Log::error('No se pudo eliminar el adjunto temporal: '.$archivo['path']);
            }
        }
    }
    public function Crear(Request $request) {
        $datos=json_decode($request->input('data'));
        if ($datos == null) {
            // Si los adjuntos superan post_max_size PHP descarta todo el POST.
            return json_encode(["Titulo"=>"Alerta","Respuesta"=>"No se recibió la información del contrato, revise que los adjuntos no superen el tamaño permitido por el servidor.","Tipo"=>"warning"]);
        }
        $arrayCorreosContratos="";
        $adjuntosCliente=[];
        $nombreTercero="";
        $nombreObra="";
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        DB::beginTransaction();
        try{
            if ($datos->radicado=="") {
                $datos->radicado=null;
            }
            $contrato = contratos::find($datos->id);
            $contrato -> idCliente=$datos->idCliente;
            $contrato -> idObra=$datos->idObra;
            $contrato -> idMunicipio=$datos->idMunicipio;
            $contrato -> id_pais = $datos -> idPais;
            $contrato -> radicado=$datos->radicado;
            $contrato -> descripcion=$datos->descripcion;
            $contrato -> idLinea =$datos->idLinea;
            $contrato -> nombreCliente =$datos->nombreCliente;
            $contrato -> fechaCrea = $fechaTime;
            $contrato -> fechaFin =$datos->fechaFin;
            $contrato -> postVenta=$datos->postVenta;
            $contrato -> beneficios_tributarios=$datos->beneficios_tributarios;
            $contrato -> tipo_beneficio=$datos->tipo_beneficio;
            $contrato -> porc_beneficio=$datos->porc_beneficio;
            if ($datos-> radicado!=null) {
                $contrato->estado ='RADICADO';
            }
            $Tipouser = Auth::user()->roles->first()->name;
            if ($Tipouser != 'asesor') {
                $contrato -> idAsesor = $datos -> idAsesor;
                $contrato -> idUsuarioCrea = Auth::user()->id;
                $miembro = contratos_participantes::where('idContrato', $datos -> id)->first();
                if ($miembro) {
                    $miembro -> idUsuario = $datos -> idAsesor;
                    $miembro->save();
                }

                $nuevoMiembro = contratos_participantes::create([
                    'idContrato' => $datos -> id,
                    'idUsuario' => Auth::user()->id,
                    'idUsuarioCrea' => Auth::user()->id,
                    'fechaCrea' => $fechaTime,
                ]);
            }
            //obtener los correos para enviar
            $arrayCorreosContratos=[];
            $correosContratos=DB::table('users')
                ->selectRaw('users.email')
                ->join('role_user', 'role_user.user_id', '=', 'users.id')
                ->join('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('roles.id','=',4)
                ->orWhere('roles.id','=',5)
                ->get();
            if (count($correosContratos) > 0) {
                for ($i=0; $i < count($correosContratos) ; $i++) {
                    array_push($arrayCorreosContratos,$correosContratos[$i]->email);
                }
            }
            //obtener informacion
            $registroTercero=terceros::find($datos->idCliente);
            $registroObra=obras::find($datos->idObra);
            $nombreTercero=$registroTercero->nombreCompletoBusqueda;
            $nombreObra=$registroObra->nombre;
            $contrato->updated_at=$fechaTime;
            $contrato->save();
            $tieneBeneficio=$datos->beneficios_tributarios;
            $tipoBeneficio=$datos->tipo_beneficio;
            $porcentajeBeneficio=$datos->porc_beneficio;
            if ($tieneBeneficio==true && $porcentajeBeneficio!="" ) {
                ///este codigo es para actualizar el procentaje si envian un campo tributario
                // $porcentajetributario=0;
                if ($porcentajeBeneficio!="" && $porcentajeBeneficio!=null ) {
                    $registrosParaCambioTributario=DB::table('contratos_lines')
                                                ->select('id')
                                                ->where('idContrato','=',$datos->id)
                                                ->get();
                    if (count($registrosParaCambioTributario) > 0) {
                        foreach ($registrosParaCambioTributario as $key ) {
                            $idBuscar=$key->id;
                            $sqrow=contratos_lines::find($idBuscar);
                            $valor =$sqrow->precioUnitarioOriginal;
                            $campo14 =$sqrow->cantidadOriginal;
                            $campo16 =$sqrow->areaOriginal;  
                            if ($campo16 == 0 || $campo16 == null) {
                                $campo16 = 1;
                            };
                            $campo18=  round($this->calcularPorcentaje($valor,$porcentajeBeneficio));
                            $sqrow->campo18=round($campo18);
                            $campo20=$campo18*floatval($campo14);
                            $sqrow->campo20=$campo20;
                            $sqrow->campo22=round($campo20/floatval($campo16));
                            $sqrow->updated_at=$fechaTime;
                            $sqrow->save();
                        }
                    }
                }
                //aqui tenermina el codigo tributario
            }
            $adjuntosCliente=$this->guardarAdjuntosClienteContrato($request,$datos->idCliente);
            DB::commit();
            $this->transferirAdjuntosClienteSynology($adjuntosCliente);
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success",
                "arrayCorreosContratos"=>$arrayCorreosContratos,
                "nombreTercero"=>$nombreTercero,
                "nombreObra"=>$nombreObra,
                "adjuntosGuardados"=>count($adjuntosCliente),
                "correoAdjuntosCliente"=>$this->informacionCorreoAdjuntosCliente($datos->idCliente,$adjuntosCliente)
            ];
        } catch(\Throwable $e) {
            DB::rollBack();
            $this->eliminarAdjuntosClienteContrato($adjuntosCliente);
            Log::error('Error al crear el contrato: '.$e->getMessage());
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error",
                "arrayCorreosContratos"=>$arrayCorreosContratos,
                "nombreTercero"=>$nombreTercero,
                "nombreObra"=>$nombreObra,
                "adjuntosGuardados"=>0
            ];
        }
        return json_encode($mensaje);
    }
    public function Mostrar() {
        $datos=json_decode($_POST['data']);
        $contrato="";
        $contratoInformacion="";
        try {
            $contrato=contratos::find($datos -> id);
            $contratoInformacion=DB::table('contratos')
                    ->selectRaw('contratos.*,terceros.nombres as cliente, obras.nombre as nombreObra, municipios.municipio,departamentos.departamento,lineas.descripcion as nombreLinea,terceros.razon_social as razonSocial  ')
                    ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                    ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                    ->leftJoin('lineas', 'lineas.id', '=', 'contratos.idLinea')
                    ->leftJoin('municipios', 'municipios.id_municipio', '=', 'contratos.idMunicipio')
                    ->leftJoin('departamentos', 'departamentos.id_departamento', '=', 'municipios.departamento_id')
                    ->where('contratos.id','=',$datos->id)
                    ->get();
                    
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success",
                "contrato"=>$contrato,
                "contratoInformacion"=>$contratoInformacion,
                "soloLectura"=>$this->esContratoSoloLecturaPostVenta($datos->id)
            ];
        } catch(\Exception $e) {
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error",
                "contrato"=>$contrato,
                "contratoInformacion"=>$contratoInformacion,
                "soloLectura"=>false
            ];
            // //dd($e);
        }
        return json_encode($mensaje);
    }
    public function Actualizar(Request $request) {
        $datos=json_decode($request->input('data'));
        if ($datos == null) {
            // Si los adjuntos superan post_max_size PHP descarta todo el POST.
            return json_encode(["Titulo"=>"Alerta","Respuesta"=>"No se recibió la información del contrato, revise que los adjuntos no superen el tamaño permitido por el servidor.","Tipo"=>"warning"]);
        }
        if ($this->esContratoSoloLecturaPostVenta($datos->id)) {
            return json_encode(["Titulo"=>"Alerta","Respuesta"=>"No tiene permisos para modificar este contrato.","Tipo"=>"warning"]);
        }
        $adjuntosCliente=[];
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        DB::beginTransaction();
        try{
            if ($datos->radicado=="") {
                $datos->radicado=null;
            }
            $contrato=contratos::find($datos->id);
            $contrato->idCliente=$datos->idCliente;
            $contrato->idObra=$datos->idObra;
            $contrato->idMunicipio=$datos->idMunicipio;
            $contrato->id_pais = $datos -> idPais;
            $contrato->radicado=$datos->radicado;
            $contrato->descripcion=$datos->descripcion;
            $contrato->idLinea =$datos->idLinea;
            $contrato->nombreCliente =$datos->nombreCliente;
            $contrato->fechaFin =$datos->fechaFin;
            $contrato->postVenta=$datos->postVenta;
            $contrato->beneficios_tributarios=$datos->beneficios_tributarios;
            $contrato->tipo_beneficio=$datos->tipo_beneficio;
            $contrato->porc_beneficio=$datos->porc_beneficio;
            if ($datos->radicado!=null) {
                $contrato->estado ='RADICADO';
            }
            $contrato->updated_at=$fechaTime;
            $contrato->save();
            $tieneBeneficio=$datos->beneficios_tributarios;
            $tipoBeneficio=$datos->tipo_beneficio;
            $porcentajeBeneficio=$datos->porc_beneficio;

            // if ($tieneBeneficio == true && $porcentajeBeneficio != "" ) {
            //     ///este codigo es para actualizar el procentaje si envian un campo tributario
            //     if ($porcentajeBeneficio!="" && $porcentajeBeneficio!=null) {
            //         $registrosParaCambioTributario=DB::table('contratos_lines')
            //                                     ->select('id')
            //                                     ->where('idContrato','=',$datos->id)
            //                                     ->get();
            //         if (count($registrosParaCambioTributario) > 0) {
            //             foreach ($registrosParaCambioTributario as $key ) {
            //                 $idBuscar=$key->id;
            //                 $sqrow=contratos_lines::find($idBuscar);
            //                 if ($sqrow->precioUnitarioOriginal!=null) {
            //                     $valor =$sqrow->precioUnitarioOriginal;

            //                     $campo14 =$sqrow->cantidadOriginal;
                                
            //                     $campo16 =$sqrow->areaOriginal;
                                
            //                     if ($campo16 == 0 || $campo16 == null) {
            //                         $campo16 = 1;
            //                     };

            //                     $campo18 = round($this->calcularPorcentaje($valor,$porcentajeBeneficio));
                            
            //                     $sqrow->campo18=round($campo18);
            //                     $campo20=$campo18*floatval($campo14);
                            
            //                     $sqrow->campo20=$campo20;
            //                     $sqrow->campo22=round($campo20/floatval($campo16));
            //                     $sqrow->updated_at=$fechaTime;
            //                     $sqrow->save(); 
            //                 }
            //             }
            //         }
            //     }
            // }
            // if ($tieneBeneficio == false) {
            //     ///este codigo es para actualizar el procentaje si envian un campo tributario
            //     // $porcentajetributario=0;
            //     $registrosParaCambioTributario=DB::table('contratos_lines')
            //                                 ->select('id')
            //                                 ->where('idContrato','=',$datos->id)
            //                                 ->get();
            //     if (count($registrosParaCambioTributario) > 0) {
            //         foreach ($registrosParaCambioTributario as $key ) {
            //             $idBuscar=$key->id;
            //             $sqrow=contratos_lines::find($idBuscar);
            //             if ($sqrow->precioUnitarioOriginal !=null) {
            //                 # code...
            //                 $valor = $sqrow->precioUnitarioOriginal;
            //                 $campo14 = $sqrow->cantidadOriginal;
            //                 $campo16 = $sqrow->areaOriginal;
            //                 if ($campo16 == 0 || $campo16 == null) {
            //                     $campo16 = 1;
            //                 };
            //                 $campo18 = round($valor);
            //                 $sqrow->campo18=round($campo18);
            //                 $campo20 = $campo18*floatval($campo14);
            //                 $sqrow->campo20=$campo20;
            //                 $sqrow->campo22=round($campo20/floatval($campo16));  
            //                 $sqrow->updated_at=$fechaTime;
            //                 $sqrow->save();
            //             }
            //         }
            //     }
            //     //aqui tenermina el codigo tributario
            // }
            $adjuntosCliente=$this->guardarAdjuntosClienteContrato($request,$datos->idCliente);
            DB::commit();
            $this->transferirAdjuntosClienteSynology($adjuntosCliente);
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success",
                "adjuntosGuardados"=>count($adjuntosCliente),
                "correoAdjuntosCliente"=>$this->informacionCorreoAdjuntosCliente($datos->idCliente,$adjuntosCliente)
            ];
        } catch(\Throwable $e) {
            DB::rollBack();
            $this->eliminarAdjuntosClienteContrato($adjuntosCliente);
            Log::error('Error al actualizar el contrato: '.$e->getMessage());
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error",
                "adjuntosGuardados"=>0
            ];
        }
        return json_encode($mensaje);
        //para imprimir de en la consola en network
    }
    public function obtenerObrasTerceroContratos()
    {
        $datos=json_decode($_POST['data']);
        $obras="";
        try {
            $obras=DB::table('obras')
                ->where('idTercero','=',$datos->idTercero)
                ->get();
            // Obtén el registro del modelo Tercero por su ID
            $tercero = terceros::find($datos->idTercero);
            if ($tercero) {
                // Obtén el campo 'nombre' del registro
                $nombre = $tercero->nombreCompletoBusqueda;
                // Divide el campo 'nombre' en palabras
                $palabras = explode(' ', $nombre);
                // Elimina duplicados manteniendo solo la primera ocurrencia
                $palabrasUnicas = array_unique($palabras);
                // Reconstruye el campo 'nombre' con las palabras únicas
                $nombreUnico = implode(' ', $palabrasUnicas);
                // Actualiza el campo 'nombre' en el registro
                $tercero->nombreCompletoBusqueda = $nombreUnico;
                $tercero->save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se consulto  de manera correcta","Tipo"=>"success","obras"=>$obras];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se consulto de manera correcta","Tipo"=>"error","obras"=>$obras];
        }
        return json_encode($mensaje);
    }
    public function obtenerMunicipioObrasContratos()
    {
        $datos=json_decode($_POST['data']);
        $municipio="";
        $idMunicipio="0";
        $idContrato = $datos->idContrato;
        try{
            $municipio=DB::table('obras')
                ->select('idMunicipio', 'id_pais')
                ->where('id','=',$datos->idObra)
                ->get();
            if (count($municipio) > 0 ) {
                $idMunicipio=$municipio[0]->idMunicipio;
                $idPais = $municipio[0]->id_pais;
            }

            $contrato = contratos::find($idContrato);
            if ($contrato) {
                $contrato->idMunicipio = $idMunicipio;
                $contrato->id_pais = $idPais;
                $contrato->save();
            }
            // dd([$idMunicipio, $idPais]);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se consulto  de manera correcta","Tipo"=>"success","idMunicipio"=>$idMunicipio, 'idPais' => $idPais];
        } catch(\Exception $e) {
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se consulto de manera correcta","Tipo"=>"error","idMunicipio"=>$idMunicipio];
        }
        return json_encode($mensaje);
    }
    public function obtenerIdCreacionContrato()
    {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $nombreUsuario = Auth::user()->name;
        $Tipouser = Auth::user()->roles->first()->name;
        // if ($Tipouser == 'contratacion') {
        //     $IdUsuarioCrea = $datos -> idAsesor;
        // } else {
        //     # code...
        // }
        $IdUsuarioCrea = Auth::user()->id;
        $fecha = date("Y-m-d");
        $fechaTime = date("Y-m-d H:i:s");
        $idCreacion="";
        try {
            //obtener id de creacion
            $tercero=contratos::create([
                'idUsuarioCrea'=>$IdUsuarioCrea,
                'fechaCrea'=>$fecha,
                'estado'=>'CREADO',
                'created_at'=> $fechaTime,
            ]);
            if ($tercero) {
                $idCreacion = contratos::all()->last()->id;
                $IdUsuarioCrea = Auth::user()->id;
                $fecha = date("Y-m-d");
                // contratos_participantes::create([
                //     'idContrato'=>$idCreacion,
                //     'idUsuario'=>$IdUsuarioCrea,
                //     'idUsuarioCrea'=>$IdUsuarioCrea,
                //     'fechaCrea'=>$fecha
                // ]);
                contratos_participantes::updateOrCreate(
                    [
                    'idContrato' => $idCreacion,
                    'idUsuario' => $IdUsuarioCrea,
                    ],
                    [
                    'idUsuarioCrea' => $IdUsuarioCrea,
                    'fechaCrea' => $fecha,
                    ]
                );
                // $carpetaPrincipal = 'public/documentos'; // Ruta de la carpeta principal
                $nombreCarpeta = $idCreacion; // Nombre de la carpeta que deseas crear
                // Ahora verifica si la subcarpeta (contrato1) ya existe
                // $carpetaSub = $carpetaPrincipal . '/' . $nombreCarpeta;
                if (!Storage::disk('documentos')->exists($nombreCarpeta)) {
                    Storage::disk('documentos')->makeDirectory($nombreCarpeta, 0777, true); // Crea la subcarpeta (contrato1) si no existe
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success","idCreacion"=> $idCreacion];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function limpiar_identificacion($identificacion) {
        if ($identificacion == null || $identificacion == '') {
            return $identificacion;
        }
        // Eliminar caracteres no alfanuméricos y espacios
        $identificacion = preg_replace('/[^a-zA-Z0-9]+/', '', $identificacion);
        // Eliminar espacios adicionales y el guion con los caracteres que le siguen
        $identificacion = preg_replace('/\s*-.*$/', '', $identificacion);
        return $identificacion;
    }
    public function GuardarClienteContrato()
    {
        $datos=json_decode($_POST['data']);
        // //dd($datos);
        $terceros="";
        $idCreacion="";
        $idsRolDireccionCalidad = [];
        $destinatariosArray = [];
        $fecha = date("Y-m-d");
        $userId = auth()->id();
        try {
            $existe=DB::table('terceros')
                    ->where('identificacion','=',$datos->identificacion)
                    ->get();
            if (count($existe) > 0) {
                $terceros=terceros::get();
                $mensaje = ["Titulo"=>"Informacion","Respuesta"=>"el usuario ya existe en el sistema ","Tipo"=>"info","terceros"=>$terceros,"idCreacion"=>$idCreacion];
            } else {
                if ($datos->nombres == "") {
                    $datos->nombres = null;
                }
                if ($datos->apellidos == "") {
                    $datos->apellidos = null;
                }
                if ($datos->razonSocial == "") {
                    $datos->razonSocial = null;
                }
                if ( $datos->razonSocial != "") {
                    $datos->nombres = $datos -> razonSocial;
                }
                if ($datos->dv == "") {
                    $datos->dv = null;
                }
                $tercero=terceros::create([
                    'nombres'=>$datos->nombres,
                    'apellidos'=>$datos->apellidos,
                    'identificacion'=>$this->limpiar_identificacion($datos->identificacion),
                    'tipoIdentificacion' => $datos->tipoIdentificacion,
                    'razon_social' => $datos->razonSocial,
                    'estado'=>0,
                    'nombreCompletoBusqueda' =>$datos->nombres.' '.$datos->apellidos.' '.$datos -> razonSocial.' '.$datos->identificacion,
                    'dv' => $datos -> dv,
                    'fechaCrea' => $fecha,
                    'idUsuarioCrea' => $userId,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
                if ($tercero) {
                    // $idCreacion = terceros::all()->last();
                    $ultimoRegistro = terceros::latest('id')->select('id', 'nombreCompletoBusqueda')->first();
                    if ($ultimoRegistro) {
                        $idCreacion = [
                            'id' => $ultimoRegistro -> id,
                            'nombre' => $ultimoRegistro -> nombreCompletoBusqueda,
                        ];
                    }
                }
                $terceros=terceros::get();
                // //dd($idCreacion);


                $idsRolDireccionCalidad = DB::table('users')
                                            ->leftjoin('role_user','users.id', '=', 'role_user.user_id')
                                            ->leftjoin('roles','role_user.role_id', '=', 'roles.id')
                                            ->where('roles.id', 36)
                                            ->pluck('users.id');
                foreach ($idsRolDireccionCalidad as $key) {
                    $user = DB::table('users')
                            ->where('id', $key)
                            ->select('email')
                            ->first();

                    if ($user) {
                        $destinatariosArray[] = $user->email;
                    }
                }

                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el registro de manera correcta","Tipo"=>"success","terceros"=>$terceros,"idCreacion"=>$idCreacion,"destinatariosArray"=>$destinatariosArray];
            }
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error","terceros"=>$terceros,"idCreacion"=>$idCreacion];
        }
        return json_encode($mensaje);
    }
    public function GuardarObraClienteContrato()
    {
        $datos=json_decode($_POST['data']);
        $obras="";
        $idCreacion="";
        try {
            if ($datos->idMunicipio != 1101) {
                $datos -> nombre_lugar_exterior=null;
                $datos -> idPais = 42;
            }
            $tercero=obras::create([
                'nombre'=>$datos->nombre,
                'direccion'=>$datos->direccion,
                'idMunicipio'=>$datos->idMunicipio,
                'idTercero'=>$datos->idTercero,
                'nombreContacto'=>$datos->nombreContacto,
                'correoContacto'=>$datos->correoContacto,
                'telefonoContacto'=>$datos->telefonoContacto,
                'nombre_lugar_exterior'=>$datos->nombre_lugar_exterior,
                'id_pais' => $datos -> idPais,
            ]);
            if ($tercero) {
                $idCreacion = obras::all()->last()->id;
            }
            $obras=obras::get();
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se guardó el registro de manera correcta","Tipo"=>"success",
                "obras"=>$obras,
                "idCreacion"=>$idCreacion
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error",
                "obras"=>$obras,
                "idCreacion"=>$idCreacion
            ];
        }
        return json_encode($mensaje);
    }
    public function guardarArchivoContrato(Request $request)
    {
        try {
            $request = Request::capture(); // Captura la instancia de la solicitud actual
            $host = $request->getHost();
            $hostWithProtocol = $request->getSchemeAndHttpHost();
            // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
            $string = $request->data;
            $datos = json_decode($string);
            $idContratoAdjunto = $datos->idContrato ?? $datos->id ?? null;
            if ($idContratoAdjunto != null && $this->esContratoSoloLecturaPostVenta($idContratoAdjunto)) {
                return json_encode(["Titulo"=>"Alerta","Respuesta"=>"No tiene permisos para modificar este contrato.","Tipo"=>"warning"]);
            }
            if ($request->hasFile('fileDato')) {
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos/'.$datos->idContrato.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$datos->idContrato.'/';
                if (!isset($datos->fecha)) {
                    $datos->fecha=null;
                }
                $IdUsuarioCrea = Auth::user()->id;
                $fecha = date("Y-m-d");
                contratos_adjuntos::create([
                    'nombre'=>$datos->nombre,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idContrato'=>$datos->idContrato,
                    'fechaVigencia'=>$datos->fecha,
                    'conFecha'=>$datos->confecha,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipo_documento'=>3,
                    'idUsuarioCrea'=>$IdUsuarioCrea,
                    'fechaCrea'=>$fecha
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            } else if ($request->hasFile('file')) {
                $nombreCompletoArchvio = $request->file('file')->getClientOriginalName();
                //cargar archivo a amazon s3
                $file = $request->file('file');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('file')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('file')->storeAs('documentos/'.$datos->id.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$datos->id.'/';
                $IdUsuarioCrea = Auth::user()->id;
                $fecha = date("Y-m-d");
                contratos_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idContrato'=>$datos->id,
                    // 'fechaVigencia'=>$datos->fecha, 
                    // 'conFecha'=>$datos->confecha,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipo_documento'=>3,
                    'idUsuarioCrea'=>$IdUsuarioCrea,
                    'fechaCrea'=>$fecha
                    // 'temporal'=>$datos->temporal
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            }else{
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"];
            }
            // $usuarios->logo = 'storage/documentos/' . $compPic1;
        } catch (\Throwable $th) {
            //dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosContrato() {
        $datos=json_decode($_POST['data']);
        $listarAdjuntos="";
        $listarAdjuntosCliente="";
        $listarContratoLegal="";
        try{
            $registro=contratos::find($datos->idContrato);
            $idCliente=$registro->idCliente;
            if ($idCliente!=null) {
                $listarAdjuntosCliente=DB::table('terceros_adjuntos')
                                    ->where('idTercero','=',$idCliente)
                                    ->get();
            }
            $listarAdjuntos=DB::table('contratos_adjuntos')
                            ->where('idContrato','=',$datos->idContrato)
                            ->where('tipo_documento', '!=', 5)
                            ->get();
            $listarContratoLegal=DB::table('contratos_adjuntos')
                            ->where('idContrato','=',$datos->idContrato)
                            ->where('tipo_documento','=',4)
                            ->get();
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success",
                "listarAdjuntosContrato"=>$listarAdjuntos,
                "listarAdjuntosCliente"=>$listarAdjuntosCliente,
                "listarContratoLegal"=> $listarContratoLegal
            ];
        } catch(\Exception $e) {
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",
                "listarAdjuntosContrato"=>$listarAdjuntos,
                "listarAdjuntosCliente"=>$listarAdjuntosCliente,
                "listarContratoLegal"=> $listarContratoLegal
            ];
        }
        return json_encode($mensaje);
    }
    public function ListarArchivosAlistamientoContrato() {
        $datos=json_decode($_POST['data']);
        try{
            $archivosAlistamientos = DB::table('contratos_adjuntos')
                    ->where('idContrato', $datos -> idContrato)
                    ->where('tipo_documento', 5)
                    ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success", "archivosAlistamiento" => $archivosAlistamientos];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ActualizarArchivoContrato(Request $request)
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
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos/'.$datos->idContrato.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$datos->idContrato.'/';
                $registro=contratos_adjuntos::find($datos->idAdjunto);
                $registro->nombre=$datos->nombre;
                $registro->url= $parteUrl.$compPic1;
                $registro->extension=$extension;
                $registro->idContrato=$datos->idContrato;
                $registro->fechaVigencia=$datos->fecha;
                $registro->conFecha=$datos->confecha;
                $registro->tamanomb= round($tamañoEnMegas, 2);
                $registro->save();
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se Actualizó el archivo de manera correcta","Tipo"=>"success"];
            } else {
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"];
            }
            // $usuarios->logo = 'storage/documentos/' . $compPic1;
        } catch (\Throwable $th) {
            // //dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function EliminarAdjuntoContrato(){
        $datos=json_decode($_POST['data']);
        try {
            $flight = contratos_adjuntos::find($datos->id);
            if ($flight != null && $this->esContratoSoloLecturaPostVenta($flight->idContrato)) {
                return json_encode(["Titulo"=>"Alerta","Respuesta"=>"No tiene permisos para modificar este contrato.","Tipo"=>"warning"]);
            }
            // //dd($flight);
            if ($flight!=null) {
                $compPic1 =$flight->url;
                $tipo_documento = $flight -> tipo_documento;
                $idAdjunto = $flight -> id;
                // dd($idAdjunto);
                $registros = DB::table('contratos_lines')
                            ->where('idAdjuntoCotizacion', $idAdjunto)
                            ->Join('radicaciones_items', 'radicaciones_items.idItemContrato', '=', 'contratos_lines.id')
                            ->where('radicaciones_items.estadoItem', '=', 1)
                            ->get();
                if (count($registros) > 0) {
                    $mensaje = ["Titulo"=>"Info","Respuesta"=>"El archivo no puede ser eliminado porque algunos de sus elementos ya han sido radicados de esta cotización.","Tipo"=>"info"];
                    return json_encode($mensaje);
                }
                $idContrato = $flight -> idContrato;
                $flight->delete();
                // Si el documento es una cotizacion
                // &&  $datos->botonMostrar=='Nuevo'
                if ($tipo_documento == 0 ) {
                    $registros = contratos_lines::where('idAdjuntoCotizacion', $idAdjunto)->get();
                    $valorArestar = $registros->sum('campo20');
                    // $this->ActualizarValoresTotalesConIdContrato($idContrato,$valorArestar);
                    foreach($registros as $registro) {
                        $registro->delete();
                    }
                }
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
                
                $directorio = 'documentos/';
                $archivoAEliminar = $directorio . $resultado;
                
                // Verifica si el archivo existe en el directorio antes de intentar eliminarlo
                if (Storage::exists($archivoAEliminar)) {
                    // Elimina el archivo
                    Storage::delete($archivoAEliminar);
                }

                $this->ActualizarValoresTotalesTiempoReal($idContrato);
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            // //dd($e);
        }
        return json_encode($mensaje);
    }
    public function EliminarAdjuntoCliente(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = terceros_adjuntos::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"];
        }catch(\Throwable $th){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            //dd($th);
        }
        return json_encode($mensaje);
    }
    public function MostrarInformacionArchivoContrato()
    {
        $datos=json_decode($_POST['data']);
        $adjunto="";
        try{
            $adjunto = contratos_adjuntos::find($datos->id);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizo la consulta correctamente ","Tipo"=>"success","adjunto"=>$adjunto];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","adjunto"=>$adjunto];
        }
        return json_encode($mensaje);
    }
    public function GuardarAlistamientoContrato(Request $request) {
        // $datos=json_decode($_POST['data']);
        $request = Request::capture(); // Captura la instancia de la solicitud actual
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
        $string = $request->data;
        $datos = json_decode($string);
        // //dd($datos);
        try {
            $IdUsuarioCrea = Auth::user()->id;
            $nombreCrea= Auth::user()->name;
            $fecha = date("Y-m-d");
            if ($request->hasFile('fileDato')) {
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos/'.$datos->idContrato.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$datos->idContrato.'/';
                $IdUsuarioCrea = Auth::user()->id;
                $fecha = date("Y-m-d");
                contratos_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'idContrato' => $datos -> idContrato,
                    'tipo_documento' => 5,
                    'idUsuarioCrea'=>$IdUsuarioCrea,
                    'fechaCrea'=>$fecha
                ]);
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó de manera correctamente ","Tipo"=>"success"];
        } catch (\Throwable $th) {
            //dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarSeguimientoContrato(Request $request)
    {
        // $datos=json_decode($_POST['data']);
        $request = Request::capture(); // Captura la instancia de la solicitud actual
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
        $string = $request->data;
        $datos = json_decode($string);
        // //dd($datos);
        try {
        $IdUsuarioCrea = Auth::user()->id;
        $nombreCrea= Auth::user()->name;
        $fecha = date("Y-m-d");
        if($datos->tipoSeguimiento==1){
            $datos->idResponsable=$IdUsuarioCrea;
        }
        $registroSeguimiento=seguimientos_contratos::create([
            'descripcion'=>$datos->descripcion,
            'idResponsable'=>$datos->idResponsable,
            'idUsuarioCrea'=>$IdUsuarioCrea,
            'fechaCrea'=>$fecha,
            'tipoSeguimiento'=>$datos->tipoSeguimiento,
            'idContrato'=>$datos->idContrato,
            'idCliente'=>$datos->idCliente,
            'nombreCliente'=>$datos->nombreCliente,
            'paraCliente'=>$datos->paraCliente,
            'respondio' => 0
        ]);
        $idSeguimiento=$registroSeguimiento->id;
        contratos_participantes::updateOrCreate(
            ['idContrato'=>$datos->idContrato,'idUsuario'=>$datos->idResponsable],
            ['idUsuarioCrea'=>$IdUsuarioCrea,'fechaCrea'=>$fecha]);
            //obtener los correos para enviar
            $arrayCorreosContratos=[];
            $correosContratos=DB::table('users')
                ->selectRaw('users.email')
                ->join('role_user', 'role_user.user_id', '=', 'users.id')
                ->join('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('roles.id','=',4)
                ->orWhere('roles.id','=',5)
                ->get();
            if (count($correosContratos) > 0) {
                for ($i=0; $i < count($correosContratos); $i++) {
                    array_push($arrayCorreosContratos,$correosContratos[$i]->email);
                }
            }
            //obtener correos  de los miembros
            $correosMiembros=DB::table('contratos_participantes')
                            ->selectRaw('users.email')
                            ->join('users', 'users.id', '=', 'contratos_participantes.idUsuario')
                            ->where('contratos_participantes.idContrato','=',$datos->idContrato)
                            ->where('contratos_participantes.idUsuario','=',$datos->idResponsable)
                            ->get();
            if (count($correosMiembros) > 0) {
                for ($i=0; $i < count($correosMiembros) ; $i++) {
                    array_push($arrayCorreosContratos,$correosMiembros[$i]->email);
                }
            }
            // User::find()
            $codigoContrato="";
            $infoContratos=DB::table('contratos')
                        ->selectRaw('contratos.radicado,terceros.nombreCompletoBusqueda as nomTercero,obras.nombre as nomObra')
                        ->join('terceros', 'terceros.id', '=', 'contratos.idCliente')
                        ->join('obras', 'obras.id', '=', 'contratos.idObra')
                        ->where('contratos.id','=',$datos->idContrato)
                        ->get();
            $radicado=$infoContratos[0]->radicado;
            $nomTercero=$infoContratos[0]->nomTercero;
            $nomObra=$infoContratos[0]->nomObra;
            $codigoContrato=' '. $radicado.' Cliente: '.$nomTercero.' Obra: '.$nomObra;
            $pusherController = new pusherController();
            $accion='seguimiento';
            $pusherController->pusherMensajeEvent($accion,$datos->idContrato);
            if ($request->hasFile('fileDato')) {
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos/'.$datos->idContrato.'/seguimientos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$datos->idContrato.'/seguimientos/';
                if (!isset($datos->fecha)) {
                    $datos->fecha=null;
                }
                seguimientos_contratos_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'idSeguimiento'=> $idSeguimiento
                ]);
            }
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se guardó de manera correctamente ","Tipo"=>"success",
                "arrayCorreosContratos"=>$arrayCorreosContratos,
                "nombreCrea"=>$nombreCrea,
                "codigoContrato"=>$codigoContrato
            ];
        } catch (\Throwable $th) {
            //   //dd($th);
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",
                "arrayCorreosContratos"=>$arrayCorreosContratos,
                "nombreCrea"=>$nombreCrea,
                "codigoContrato"=>$codigoContrato
            ];
        }
        return json_encode($mensaje);
    }
    public function ListarSeguimientoContrato()
    {
        $datos=json_decode($_POST['data']);
        $seguimientos="";
        try {
            $seguimientos=DB::table('seguimientos_contratos')
                        ->selectRaw("seguimientos_contratos.*, us1.name as creador,us2.name as responsable ")
                        ->leftJoin('users as us1', 'us1.id', '=', 'seguimientos_contratos.idUsuarioCrea')
                        ->leftJoin('users as us2', 'us2.id', '=', 'seguimientos_contratos.idResponsable')
                        ->where('seguimientos_contratos.idContrato','=',$datos->idContrato)
                        ->get();
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se realizo la consulta correctamente ","Tipo"=>"success",
                "seguimientos"=>$seguimientos
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",
                "seguimientos"=>$seguimientos
            ];
        }
        return json_encode($mensaje);
    }
    public function ActualizarSeguimientoContrato()
    {
        $datos=json_decode($_POST['data']);
        try {
            $flight = seguimientos_contratos::find($datos->id);
            $flight->descripcion=$datos->descripcion;
            $flight->idResponsable=$datos->idResponsable;
            $flight->tipoSeguimiento=$datos->tipoSeguimiento;
            $flight->idCliente=$datos->idCliente;
            $flight->nombreCliente=$datos->nombreCliente;
            $flight->paraCliente=$datos->paraCliente;
            $flight->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizo la consulta correctamente ","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    function EliminarSeguimientoContrato()
    {
        $datos=json_decode($_POST['data']);
        try {
            $flight = seguimientos_contratos::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó de manera correctamente ","Tipo"=>"success"];
        } catch (\Throwable $th) {
        //    //dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarSeguimientoContrato()
    {
        $datos=json_decode($_POST['data']);
        $seguimiento="";
        try {
            $seguimiento = seguimientos_contratos::find($datos->id);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizo la consulta correctamente ","Tipo"=>"success","seguimiento"=>$seguimiento];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","seguimiento"=>$seguimiento];
        }
        return json_encode($mensaje);
    }
    public function GuardarArchivoCompromiso(Request $request)
    {
        try {
            $request = Request::capture(); // Captura la instancia de la solicitud actual
            $host = $request->getHost();
            $hostWithProtocol = $request->getSchemeAndHttpHost();
            // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
            $string = $request->data;
            $datos = json_decode($string);
            // //dd($datos);
            if ($request->hasFile('fileDato')) {
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $flight = seguimientos_contratos::find($datos->id);
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos/'.$flight->idContrato.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$flight->idContrato.'/';
                $flight->url=$parteUrl.$compPic1;
                $flight->extension=$extension;
                $flight->save();
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            }else{
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"];
            }
            // $usuarios->logo = 'storage/documentos/' . $compPic1;
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarArchivoImportacion(Request $request) {

        ini_set('memory_limit', '4G');
        ini_set('max_execution_time', 300);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $Tipouser = Auth::user()->roles->first()->name;


        try {
            if ($request->hasFile('fileDato')) {
                // dd('entro');
                $string = $request->data;
                $datos = json_decode($string);
                $idContrato= $datos->id;
                $formato_cotizacion= $datos->formato_cotizacion;

                if (isset($datos->opcion)) {
                    $opcion = $datos->opcion;
                    // //dd($opcion);
                    if ($opcion == 'reemplazar') {
                        DB::table('contratos_lines')->where('idContrato', $idContrato)->delete();
                        DB::table('contratos_adjuntos')->where('idContrato', $idContrato)->where('tipo_documento', '0')->delete();
                    }else {
                        $opcion ="no";
                    };
                }else {
                    $opcion ="no";
                }


                $linea= $datos->linea;
                //Guardar Excel a los adjuntos del contrato
                $host = $request->getHost();
                $hostWithProtocol = $request->getSchemeAndHttpHost();
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                // //dd($nombreCompletoArchvio);
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // //dd($file);
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos/'.$idContrato.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$idContrato.'/';
                $IdUsuarioCrea = Auth::user()->id;
                $fecha = date("Y-m-d");
                $registroAdjuntoContrato=contratos_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idContrato'=>$idContrato,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipo_documento'=>0,
                    'idUsuarioCrea'=>$IdUsuarioCrea,
                    'fechaCrea'=>$fecha
                ]);

                

                $id_contratos_adjuntos=$registroAdjuntoContrato->id;
                //fin Guardar Excel

                // cotizacion arketipo = formato = 2
                if ($formato_cotizacion == 2) {

                    $rutaCarpeta = public_path('ruta');
                    if (!is_dir($rutaCarpeta)) {
                            // Definir la ruta de la carpeta
                                $rutaCarpeta = public_path('ruta');
                        // Verificar si la carpeta no existe y crearla si es necesario
                        if (!File::isDirectory($rutaCarpeta)) {
                            File::makeDirectory($rutaCarpeta, 0777, true, true);
                        }
                    }
                    // Obtener el archivo enviado
                    $file = request()->file('fileDato');
                    // Definir la ruta y el nombre de archivo
                    $rutaArchivo = public_path('ruta/archivo.xlsx');
                    // Verificar si el archivo existe y eliminarlo
                    if (file_exists($rutaArchivo)) {
                        unlink($rutaArchivo);
                    }
                    // ,'Cotización'
                    Excel::import(new ArketiposImport($idContrato,$opcion,$id_contratos_adjuntos),request()->file('fileDato'));
                    //asignar valores originales
                    $registrosProductos=DB::table('contratos_lines')
                                        ->select('id')
                                        ->where('idContrato','=',$idContrato)
                                        ->whereNull('cantidadOriginal')
                                        ->where('estado',1)
                                        ->get();
                    if (count($registrosProductos) > 0) {
                        foreach ($registrosProductos as $key ) {
                            $reg=contratos_lines::find($key->id);
                            $cantidad=$reg->campo14; 
                            $area=$reg->campo16;
                            $precioUnitario=$reg->campo18;
                            $preciototal=$reg->campo20;
                            $preciom2=$reg->campo22;
                            $reg->cantidadOriginal=$cantidad;
                            $reg->areaOriginal=$area;
                            $reg->precioUnitarioOriginal=$precioUnitario;
                            $reg->precioTotalOriginal=$preciototal;
                            $reg->preciom2Original=$preciom2;
                            // Como la linea del contrato es ARKETIPO, todo se liquida por cantidad.
                            $reg -> tipoLiquidacion = 2;
                            $reg->updated_at=$fechaTime;
                            $reg->save();
                        }
                    }
                    if ( isset($datos->beneficios_tributarios)) {
                        if ($datos->beneficios_tributarios==true) {
                        $tieneBeneficio=$datos->beneficios_tributarios;
                        $tipoBeneficio=$datos->tipo_beneficio;
                        $porcentajeBeneficio=$datos->porcentaje;
                        if ($tieneBeneficio==true && $porcentajeBeneficio!="" ) {
                                ///este codigo es para actualizar el procentaje si envian un campo tributario
                                    // $porcentajetributario=0;
                                    // // 90
                                    // // 9.82335
                                    if ($porcentajeBeneficio!="" && $porcentajeBeneficio!=null ) {
                                        $registrosParaCambioTributario=DB::table('contratos_lines')
                                                                    ->select('id')
                                                                    ->where('idContrato','=',$idContrato)
                                                                    ->where('estado',1)
                                                                    ->get();
                                        if (count($registrosParaCambioTributario) > 0) {
                                            foreach ($registrosParaCambioTributario as $key ) {
                                                $idBuscar=$key->id;
                                                $sqrow=contratos_lines::find($idBuscar);
                                                $valor =$sqrow->precioUnitarioOriginal;
                                                $campo14 =$sqrow->cantidadOriginal;
                                                $campo16 =$sqrow->areaOriginal;
                                                if ($campo16 == 0 || $campo16 == null) {
                                                    $campo16 = 1;
                                                }; 
                                                $campo18=  round($this->calcularPorcentaje($valor,$porcentajeBeneficio));
                                                $sqrow->campo18=round($campo18);
                                                $campo20=$campo18*floatval($campo14);
                                                $sqrow->campo20=$campo20;
                                                $sqrow->campo22=round($campo20/floatval($campo16));
                                                $reg->updated_at=$fechaTime;
                                                $sqrow->save();
                                            }
                                        }
                                    }
                                //aqui tenermina el codigo tributario
                        }
                        }
                    }
                }else {
                    
                    Excel::import(new ProductosImport($idContrato,$linea,$opcion,$id_contratos_adjuntos),request()->file('fileDato'));
                
                  
                    if (session()->has('tiene_formula')) {
                        // La variable de sesión 'variable' existe
                        // Realiza las acciones que necesites
                        $tiene_formula = request()->session()->get('tiene_formula');
                        $ItemswithFormula= request()->session()->get('ItemswithFormula');
                        // Eliminar la variable de sesión 'variable'
                        $request->session()->forget('tiene_formula');
                        $request->session()->forget('ItemswithFormula');
                        $deleted=DB::table('contratos_lines')
                        ->where('idContrato', '=', $idContrato)
                        ->whereBetween('created_at', [
                            Carbon::now()->subMinutes(5),
                            Carbon::now()
                        ])
                        ->delete();
                        $registrosActualizar = DB::table('contratos_lines')->where('idContrato', $idContrato)->where('estado',1)->select('campo20')->get();
                        $valorsumado = $registrosActualizar->sum('campo20');
                     
                        $registroTotal = contratos_totales::where('idContrato', $idContrato)->first();
                    // Verifica si se encontró el registro antes de intentar guardarlo
                    if ($registroTotal) {
                        $registroTotal->subTotal = $valorsumado;
                        $registroTotal->precio_total = $valorsumado;
                        $registroTotal->sub_total = 0;
                        $registroTotal->sub_total_2 = 0;
                        $registroTotal->save();
                    }
                        $mensaje = ["Titulo"=>"Información","Respuesta"=>strval($ItemswithFormula),"Tipo"=>"info"];
                        return json_encode($mensaje);
                    }
                    //asignar valores originales
                    $registrosProductos=DB::table('contratos_lines')
                                        ->select('id')
                                        ->where('idContrato','=',$idContrato)
                                        ->whereNull('cantidadOriginal')
                                        ->where('estado',1)
                                        ->get();
                    

                    // Identificar los items que se radican por m2 (tienen comodines)
                        DB::table('contratos_lines')
                            ->where('idContrato', $idContrato)
                            ->where(function ($query) {
                                $query->where('campo4', 'like', '%SVELTE50%')
                                    ->orWhere('campo4', 'like', '%CW50%')
                                    ->orWhere('campo4', 'like', '%UNITIZ_3PLUS%')
                                    ->orWhere('campo4', 'like', '%UNITIZ_6%')
                                    ->orWhere('campo4', 'like', '%BARANDAS%')
                                    ->orWhere('campo4', 'like', '%PASAMANO%');
                            })
                            ->update([
                                'radicacion_metro_cuadrado' => 1,
                                'tipo_estructura' => DB::raw("CASE 
                                                                WHEN campo4 LIKE '%UNITIZ_6%' OR campo4 LIKE '%UNITIZ_3PLUS%' OR campo4 LIKE '%CW50%' OR campo4 LIKE '%SVELTE50%' THEN 1 
                                                                WHEN campo4 LIKE '%BARANDAS%' OR campo4 LIKE '%PASAMANO%' THEN 
                                                                    CASE 
                                                                        WHEN campo4 LIKE '%SVELTE50%' OR campo4 LIKE '%CW50%' OR campo4 LIKE '%UNITIZ_3PLUS%' OR campo4 LIKE '%UNITIZ_6%' THEN 1
                                                                        ELSE 2 
                                                                    END
                                                                ELSE tipo_estructura 
                                                            END")
                            ]);

                            // dd($formato_cotizacion);
                            // // if ($Tipouser == 'admin') {
                            // // }


                    if (count($registrosProductos) > 0) {
                        foreach ($registrosProductos as $key ) {
                            $reg=contratos_lines::find($key->id);
                            $cantidad=$reg->campo14;
                            $area=$reg->campo16;
                            $precioUnitario=$reg->campo18;
                            $preciototal=$reg->campo20;
                            $preciom2=$reg->campo22;
                            $reg->cantidadOriginal=$cantidad;
                            $reg->areaOriginal=$area;
                            $reg->precioUnitarioOriginal=$precioUnitario;
                            $reg->precioTotalOriginal=$preciototal;
                            $reg->preciom2Original=$preciom2;
                            $reg->updated_at=$fechaTime;
                            $reg->save();
                        }
                    }
                    if ( isset($datos->beneficios_tributarios)) {
                        if ($datos->beneficios_tributarios==true) {
                            $tieneBeneficio=$datos->beneficios_tributarios;
                            $tipoBeneficio=$datos->tipo_beneficio;
                            $porcentajeBeneficio=$datos->porcentaje;
                            if ($tieneBeneficio==true && $porcentajeBeneficio!="") {
                                ///este codigo es para actualizar el procentaje si envian un campo tributario
                                // $porcentajetributario=0;
                                // // 90
                                // // 9.82335
                                if ($porcentajeBeneficio!="" && $porcentajeBeneficio!=null ) {
                                    $registrosParaCambioTributario=DB::table('contratos_lines')
                                                                ->select('id')
                                                                ->where('idContrato','=',$idContrato)
                                                                ->get();
                                    if (count($registrosParaCambioTributario) > 0) {
                                        foreach ($registrosParaCambioTributario as $key ) {
                                            $idBuscar=$key->id;
                                            $sqrow=contratos_lines::find($idBuscar);
                                            $valor =$sqrow->precioUnitarioOriginal;
                                            $campo14 =$sqrow->cantidadOriginal;
                                            $campo16 =$sqrow->areaOriginal;
                                            if ($campo16 == 0 || $campo16 == null) {
                                                $campo16 = 1;
                                            }; 
                                            $campo18=  round($this->calcularPorcentaje($valor,$porcentajeBeneficio));
                                            $sqrow->campo18=round($campo18);
                                            $campo20=$campo18*floatval($campo14);
                                            $sqrow->campo20=$campo20;
                                            $sqrow->campo22=round($campo20/floatval($campo16));
                                            $reg->updated_at=$fechaTime;
                                            $sqrow->save();
                                        }
                                    }
                                }
                                //aqui tenermina el codigo tributario
                            }
                        }
                    }
                    //  $id_contratos_adjuntos
                        $contador=DB::table('contratos_lines')
                                ->where('idContrato','=',$idContrato)
                                ->count();
                        // //dd($contador);
                        if ($contador == 0) {
                            $directorio = 'documentos/';
                            $archivoAEliminar = $directorio . $compPic1;
                            // Verifica si el archivo existe en el directorio antes de intentar eliminarlo
                            if (Storage::exists($archivoAEliminar)) {
                                // Elimina el archivo
                                Storage::delete($archivoAEliminar);
                            } else {
                                // //dd("El archivo no existe ".$archivoAEliminar);
                            }
                            $reg=contratos_adjuntos::find($id_contratos_adjuntos);
                            $reg->delete();                            
                        }
                }
                $nombreCompletoArchvio = null;
                $nombreDelArchivo = null;
                $compPic1 = null;
                $file = null;

                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            }

            
            if ($request->hasFile('file')) {
                $string = $request->data;
                $datos = json_decode($string);
                $idContrato= $datos->id;
                $linea= $datos->linea;
                $formato_cotizacion= $datos->formato_cotizacion;
                // //dd($idContrato);
                if ($formato_cotizacion==2) {
                    Excel::import(new ArketiposImport($idContrato),request()->file('file'));
                }else {
                    Excel::import(new ProductosImport($idContrato,$linea),request()->file('file'));
                }
                $mensaje =response()->json(['success' => true]);
            }

            DB::table('contratos_lines')
                ->where('idContrato', $idContrato)
                ->where('idAdjuntoCotizacion', $id_contratos_adjuntos)
                ->update([
                    'formato_cotizacion' => $formato_cotizacion,
                    'is_cotizacion_inicial' => 1
                ]);
            
            $this->ActualizarValoresTotalesTiempoReal($idContrato);
        } catch (\Throwable $th) {
            dd($th);

            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarProductosContratos()
    {
        $datos=json_decode($_POST['data']);
        $productos="";
        try {
            // contratos_lines
            $idContrato=$datos->idContrato;
            $actulizaciones=DB::table('contratos_lines')
                    ->whereRaw('idContrato='.$idContrato.' and revisado is null ')
                    ->get();
            foreach ($actulizaciones as $key) {
                if ($key->idLinea == 2) {
                    # code...
                }else{
                }
            }
            // $productos = DB::table('contratos_lines')
            // ->where('idContrato', '=', $idContrato)
            // ->whereNotNull('campo14')
            // ->whereNotNull('campo18')
            // ->orderByRaw('estado = 0')
            // ->get();
            $productos = DB::table('contratos_lines')
                ->leftJoin('kardex_contratos', 'contratos_lines.id', '=', 'kardex_contratos.descripcion')
                ->where('contratos_lines.idContrato', '=', $idContrato)
                ->whereNotNull('contratos_lines.campo14')
                ->whereNotNull('contratos_lines.campo18')
                ->orderByRaw('contratos_lines.estado = 0')
                ->select(
                    'contratos_lines.*',
                    DB::raw('CASE WHEN kardex_contratos.tipo_movimiento = 4 THEN 1 ELSE 0 END as adicional')
                )
                ->get();
                // dd($productos);
            $this->ActualizarValoresTotalesTiempoReal($idContrato);

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Serealizó la consulta correctamente","Tipo"=>"success","productos"=>$productos];
        } catch (\Throwable $th) {
            //  //dd($th);
        $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error","productos"=>$productos];
        }
        return json_encode($mensaje);
    }
    function EliminarProductoContrato()
    {
        $datos=json_decode($_POST['data']);
        try {
            $flight = contratos_lines::find($datos->id);
            
            $idContrato=$flight->idContrato;
            $valorArestar=$flight->campo18;

            $this->ActualizarValoresTotalesTiempoReal($idContrato);
            
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó de manera correctamente ","Tipo"=>"success"];
        } catch (\Throwable $th) {
        //    //dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function CrearResumenContrato(){
        $datos=json_decode($_POST['data']);
        $Tipouser = Auth::user()->roles->first()->name;
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        try{
            // $resumen=contratos_resumenes::create([
            //     'id_contrato' => $datos -> id_contrato,
            //     'modalidadCt' => $datos -> modalidadCt,
            //     'clausulaModalidadCt' => $datos -> clausulaModalidadCt,
            //     'valor' => $datos -> valor,
            //     'clausulaValor' => $datos -> clausulaValor,
            //     'formaPago' => $datos -> formaPago,
            //     'clausulaFormaPago' => $datos -> clausulaFormaPago,
            //     'plazo' => $datos -> plazo,
            //     'clausulaPlazo' => $datos -> clausulaPlazo,
            //     'multas' => $datos -> multas,
            //     'clausulaMultas' => $datos -> clausulaMultas,
            //     'penal' => $datos -> penal,
            //     'clausulaPenal' => $datos -> clausulaPenal,
            //     'garantias' => $datos -> garantias,
            //     'clausulaGarantias' => $datos -> clausulaGarantias ,
            // ]);
            $resumen = contratos_resumenes::updateOrCreate(['id_contrato' => $datos->id_contrato],[
                'modalidadCt' => $datos->modalidadCt,
                'clausulaModalidadCt' => $datos->clausulaModalidadCt,
                'valor' => $datos->valor,
                'clausulaValor' => $datos->clausulaValor,
                'formaPago' => $datos->formaPago,
                'clausulaFormaPago' => $datos->clausulaFormaPago,
                'plazo' => $datos->plazo,
                'clausulaPlazo' => $datos->clausulaPlazo,
                'multas' => $datos->multas,
                'clausulaMultas' => $datos->clausulaMultas,
                'penal' => $datos->penal,
                'clausulaPenal' => $datos->clausulaPenal,
                'garantias' => $datos->garantias,
                'clausulaGarantias' => $datos->clausulaGarantias ,
            ]);
            $resumen -> save();
            if ($Tipouser=='admin' || $Tipouser=='juridica') {
                $contrato=contratos::find($datos->id_contrato);
                $contrato->estado='PENDIENTE';
                $contrato->updated_at=$fechaTime;
                $contrato->save();
            }
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success"];
        }catch(\Exception $e){
                $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    function MostrarResumenContrato(){
        $datos=json_decode($_POST['data']);
        $resumen="";
        // //dd($datos);
        try{
            $resumen = contratos_resumenes::where('id_contrato', $datos->id)->first();
            // //dd($resumen);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizo la consulta correctamente ","Tipo"=>"success","resumen"=>$resumen];
        }catch(\Throwable $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","resumen"=>$resumen];
        }
        // //dd($e);
        return json_encode($mensaje);
        // $datos = json_decode($datos); // Si $datos es una cadena JSON, conviértela a objeto PHP si es necesario
    }
    public function ListarRadicadosContratos()
    {
        $datos = json_decode($_POST['data']);
        $radicados="";
        try {
            // contratos_radicados
            $idContrato=$datos->idContrato;
            $radicados = DB::table('radicaciones AS R')
                        ->select([
                            'R.id',
                            'R.consecutivo',
                            DB::raw('DATE_FORMAT(R.fechaCrea, "%b %d, %Y") as fecha'),
                            'R.idTipo',
                            'T.descripcion AS tipo',
                            'R.valor_radicado_total',
                            'R.estado',
                            'R.estado_facturacion'
                        ])
                        ->leftJoin('tipos_radicados AS T', 'T.id', '=', 'R.idTipo')
                        ->where('R.idContrato', '=', $idContrato)
                        ->get();
            

            // Porcentajes contrato
            $parametrosContractuales = DB::table('contratos_totales')
                            ->where('idContrato', '=', $idContrato)
                            ->first();

            if ($parametrosContractuales != null) {
                $porcentajeDescuento = $parametrosContractuales->porcentaje_descuento;
                $porcentajeAdministracion = $parametrosContractuales->porcentaje_administracion;
                $porcentajeImprevistos = $parametrosContractuales->porcentaje_imprevistos;
                $porcentajeUtilidad = $parametrosContractuales->porcentaje_utilidad;

                $totalDescuento = $parametrosContractuales->descuento;
            }else {
                $porcentajeDescuento = 0;
                $porcentajeAdministracion = 0;
                $porcentajeImprevistos = 0;
                $porcentajeUtilidad = 0;
                $totalDescuento = 0;
            }
            $totalPorcentajeAIU = $porcentajeAdministracion + $porcentajeImprevistos + $porcentajeUtilidad;
            


            // // total cotizacion inicial
            // $totalCotizacionInicial = DB::table('contratos_lines')
            //                 ->select(DB::raw('SUM(campo20) as total'))
            //                 ->where('idContrato', '=', $idContrato)
            //                 ->where('estado', '=', 1)
            //                 ->where('is_cotizacion_inicial', '=', 1)
            //                 ->first();
                            
            $totalCotizacionInicial = DB::table('contratos_lines')
                            ->where('idContrato', $idContrato)
                            ->where('estado', 1)
                            ->where('is_cotizacion_inicial', 1)
                            ->sum(DB::raw('campo20 * (1 - porcentaje_descuento / 100)'));
                            
            $totalCotizacionInicial = $totalCotizacionInicial + ($totalCotizacionInicial * $totalPorcentajeAIU / 100);



            $totalAdicionales = DB::table('contratos_lines')
                                ->where('idContrato', '=', $idContrato)
                                ->where('estado', '=', 1)
                                ->where('is_cotizacion_inicial', '<>', 1)
                                ->sum(DB::raw('campo20 * (1 - porcentaje_descuento / 100)'));

            
            // Aplica AIU al total base
            $totalAdicionales = $totalAdicionales + ($totalAdicionales * $totalPorcentajeAIU / 100);
            // Resta el descuento total
            
            // Calcular porcentaje de adicionales respecto al total de la cotización inicial
            $porcentajeAdicionales = ($totalCotizacionInicial != 0) ? ($totalAdicionales / $totalCotizacionInicial) * 100 : 0;

            // total items descontratados
            $totalDescontratados = DB::table('contratos_lines')
                            ->select(DB::raw('SUM(campo20) as total'))
                            ->where('idContrato', '=', $idContrato)
                            ->where('estado', '=', 0)
                            ->first();
            
            $totalDescontratados = $totalDescontratados->total + ($totalDescontratados->total * $totalPorcentajeAIU / 100);
            $totalDescontratados = $totalDescontratados - ($totalDescontratados * $porcentajeDescuento / 100);

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Serealizó la consulta correctamente",
                "Tipo"=>"success",
                "radicados"=>$radicados, 
                "parametrosContractuales"=>$parametrosContractuales, 
                "totalCotizacionInicial"=>$totalCotizacionInicial, 
                "totalAdicionales"=>$totalAdicionales,
                "totalDescontratados"=>$totalDescontratados
            ];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error","radicados"=>$radicados];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function GuardarMiembroContrato()
    {
        $datos=json_decode($_POST['data']);
        try{
            $IdUsuarioCrea = Auth::user()->id;
            $fecha = date("Y-m-d");
            // contratos_participantes::create([
            //     'idContrato'=>$datos->idContrato,
            //     'idUsuario'=>$datos->idUsuario,
            //     'idUsuarioCrea'=>$IdUsuarioCrea,
            //     'fechaCrea'=>$fecha
            // ]);
            contratos_participantes::updateOrCreate(
                [
                    'idContrato' => $datos->idContrato,
                    'idUsuario' => $datos->idUsuario,
                ],
                [
                    'idUsuarioCrea' => $IdUsuarioCrea,
                    'fechaCrea' => $fecha,
                    'estado' => 1,
                ]
            );
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó de manera correctamente ","Tipo"=>"success"];
        }catch(\Throwable $e){
            // //dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        // //dd($e);
        return json_encode($mensaje);
    }
    public function ListarMiembroContrato()
    {
        $datos=json_decode($_POST['data']);
        $miembros="";
        try{
            // $miembros=DB::table('contratos_participantes')
            //         ->selectRaw('contratos_participantes.*, users.name as responsable')
            //         ->leftJoin('users', 'users.id', '=', 'contratos_participantes.idUsuario')
            //         ->where('idContrato','=',$datos->idContrato)
            //         ->get();
            $miembros = DB::table('contratos_participantes')
                ->join('role_user', 'contratos_participantes.idUsuario', '=', 'role_user.user_id')
                ->join('roles', 'role_user.role_id', '=', 'roles.id')
                ->join('users', 'role_user.user_id', '=', 'users.id')
                ->where('contratos_participantes.idContrato', $datos->idContrato)
                ->select(
                    'contratos_participantes.id as miembro_id',
                    'contratos_participantes.idContrato',
                    'contratos_participantes.idUsuario',
                    'contratos_participantes.estado',
                    'role_user.role_id',
                    'roles.description as role_description',
                    'users.name as responsable',
                )
                ->orderBy('contratos_participantes.estado', 'asc')
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta correctamente ","Tipo"=>"success","miembros"=>$miembros];
            // //dd($miembro);
        }catch(\Throwable $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","miembros"=>$miembros];
        }
        // //dd($e);
        return json_encode($mensaje);
    }
    public function MostrarMiembroContrato()
    {
        $datos=json_decode($_POST['data']);
        $miembro="";
        try{
            $miembro=contratos_participantes::find($datos->id);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizo la consulta correctamente ","Tipo"=>"success","miembro"=>$miembro];
        }catch(\Throwable $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","miembro"=>$miembro];
        }
        // //dd($e);
        return json_encode($mensaje);
    }
    public function ActualizarMiembroContrato()
    {
        $datos=json_decode($_POST['data']);
        try{
            $flight = contratos_participantes::find($datos->id);
            $flight->idUsuario=$datos->idUsuario;
            $flight->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó de manera correctamente ","Tipo"=>"success"];
        }catch(\Throwable $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        // //dd($e);
        return json_encode($mensaje);
    }
    public function EliminarMiembroContrato(){
        $datos=json_decode($_POST['data']);
        try{
            $fecha = date("Y-m-d");
            $contratos_participantes=contratos_participantes::find($datos->id);
            $contratos_participantes->estado = 2;
            $contratos_participantes->fechaAcualiza = $fecha;
            $contratos_participantes->save();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó de manera correctamente ","Tipo"=>"success"];
        }catch(\Throwable $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        //dd($e);
        return json_encode($mensaje);
    }
    public function ListarFiltrosClientesContratos(Request $request)
    {
        // $datos=json_decode($_POST['data']);
        $terceros="";
        try {
            $texto=$request->texto;
            // //dd($texto);
            $terceros=DB::table('terceros')
                    ->selectRaw("id,CONCAT(nombres, ' ', apellidos,' ', razon_social,' ',identificacion) as nombre")
                    ->whereRaw('nombres like "%'.$texto.'%" or apellidos like "%'.$texto .'%"  or razon_social like "%'.$texto .'%" or identificacion like "%'.$texto.'%" ')
                    // ->orWhere('apellidos','=',$texto)
                    // ->orWhere('razon_social','=',$texto)
                    // ->orWhere('identificacion','=',$texto)
                    ->groupBy('id')
                    ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo de manera correcta ","Tipo"=>"success","data"=>$terceros];
        } catch (\Throwable $th) {
            // //dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","data"=>$terceros];
        }
        return json_encode($mensaje);
    }
    public function ListarAdjuntosTerceros()
    {
        $datos=json_decode($_POST['data']);
        $listarAdjuntosCliente="";
        try {
                $idCliente=$datos->idTercero;
                $listarAdjuntosCliente=DB::table('terceros_adjuntos')
                                        ->where('idTercero','=',$idCliente)
                                        ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","listarAdjuntosCliente"=>$listarAdjuntosCliente];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","listarAdjuntosCliente"=>$listarAdjuntosCliente];
        }
        return json_encode($mensaje);
    }
    public function ListarClientesContratosApi(Request $request)
    {
        // $terceros=DB::table('terceros')
        //         ->selectRaw("id,CONCAT(nombres, ' ', apellidos,' ', razon_social,' ',identificacion) as nombre")
        //         ->whereRaw('nombres is not null or  razon_social is not null')
        //         ->groupBy('id')
        //         ->get();
                $terceros=DB::table('terceros')
                        ->selectRaw("id, nombreCompletoBusqueda as nombre")
                        ->whereRaw('nombres is not null or  razon_social is not null')
                        ->groupBy('id')
                        ->get();
        // $terceros = DB::table('terceros')
        //         ->selectRaw("id, CONCAT(nombres, ' ', apellidos, ' ', razon_social, ' ', identificacion) as nombre")
        //         ->where(function ($query) {
        //             $query->whereNotNull('nombres')
        //                 ->orWhereNotNull('razon_social')
        //                 ->orWhere('nombres', '<>', '')
        //                 ->orWhere('razon_social', '<>', '');
        //         })
        //         ->groupBy('id')
        //         ->get();
                // //dd($terceros);
        return json_encode($terceros);
    }
    public function ListarContratosApi(Request $request) {
        $IdUsuarioCrea = Auth::user()->id;

        // $contratosParticipantes = contratos_participantes::where('idUsuario', $IdUsuarioCrea)->pluck('idContrato')->toArray();
        // $contratos = Contratos::where('estado', 'RADICADO')->whereIn('id', $contratosParticipantes)->get();

        $contratos = Contratos::where('estado', 'RADICADO')->get();

        $idsObra = $contratos->pluck('idObra')->toArray();

        $obras = Obras::whereIn('id', $idsObra)->get();

        $infoObras = collect(); // Inicializa una colección vacía para almacenar los datos

        foreach ($obras as $obra) {
            // Filtra todos los contratos que pertenecen a la obra actual
            $contratosObra = $contratos->where('idObra', $obra->id);

            // Itera sobre cada contrato de la obra
            foreach ($contratosObra as $contrato) {
                // Añade cada contrato a la colección $infoObras
                $infoObras->push([
                    'id' => $contrato->id,
                    'descripcion' => $contrato->consecutivo . ' - ' . $obra->nombre
                ]);
            }
        }

        return json_encode($infoObras);
    }
    public function AprobarContrato()
    {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $datos=json_decode($_POST['data']);
        $fechaTime = date("Y-m-d H:i:s");
        try {
            $contrato=contratos::find($datos->idContrato);
            // dd($contrato->idCliente);
            $contrato->estado='APROBADO';
            $contrato->updated_at=$fechaTime;
            $contrato->save();
            $arrayCorreosContratos=[];
            $correosContratos=DB::table('users')
                            ->selectRaw('users.email')
                            ->join('role_user', 'role_user.user_id', '=', 'users.id')
                            ->join('roles', 'role_user.role_id', '=', 'roles.id')
                            ->where('roles.id','=',17)
                            ->get();
            if (count($correosContratos) > 0) {
                for ($i=0; $i < count($correosContratos) ; $i++) {
                    if ($correosContratos[$i]->email!="") {
                        # code...
                        array_push($arrayCorreosContratos,$correosContratos[$i]->email);
                    }
                }
            }
            $registroContrato=contratos::find($datos->idContrato);
            $idUsuarioCreaContrato=$registroContrato->idUsuarioCrea;
            $idAsesor=$registroContrato->idAsesor;
            $correoCreadorContrato=User::find($idUsuarioCreaContrato);
            array_push($arrayCorreosContratos,$correoCreadorContrato->email);
            if ($idAsesor!="" && $idAsesor!=null ) {
                $correoAsesor=User::find($idAsesor);
                array_push($arrayCorreosContratos,$correoAsesor->email);
            }
            $informacion=DB::table('contratos')
                    ->selectRaw("terceros.nombreCompletoBusqueda,obras.nombre")	
                    ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                    ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                    ->where('contratos.id','=',$datos->idContrato)
                    ->get();
            if (count($informacion) > 0) {
                $nombreCliente= $informacion[0]->nombreCompletoBusqueda;
                $nombreObra =$informacion[0]->nombre;
            }else{
                $nombreCliente= "";
                $nombreObra ="";
            }
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se realizó  el cambio de estado a aprobado","Tipo"=>"success",
                "arrayCorreosContratos"=>$arrayCorreosContratos,
                "comentario"=>$comentario,
                "nombreTercero"=>$nombreCliente,
                "nombreObra"=>$nombreObra
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error",
                "arrayCorreosContratos"=>$arrayCorreosContratos,
                "comentario"=>$comentario,
                "nombreTercero"=>$nombreCliente,
                "nombreObra"=>$nombreObra
            ];
        }
        return json_encode($mensaje);
    }
    public function PendienteContrato()
    {
        $datos=json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        try {
            $contrato=contratos::find($datos->idContrato);
            $contrato->estado='PENDIENTE';
            $contrato->updated_at=$fechaTime;
            $contrato->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó  el cambio de estado a aprobado","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","listarAdjuntosCliente"=>$listarAdjuntosCliente];
        }
        return json_encode($mensaje);
    }
    public function guardarAutomaticoModalidad()
    {
        $datos=json_decode($_POST['data']);
        try {
            DB::table('contratos_resumenes')
                ->updateOrInsert(
                    ['id_contrato' => $datos->idContrato],
                    [
                        'modalidadCt' => $datos->modalidad,
                        'clausulaModalidadCt' => $datos->clausula
                    ]
                );
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó  el cambio de estado a aprobado","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function guardarAutomaticoValor()
    {
        $datos=json_decode($_POST['data']);
        try {
            DB::table('contratos_resumenes')
                ->updateOrInsert(
                    ['id_contrato' => $datos->idContrato],
                    [
                        'valor' => $datos->valor,
                        'clausulaValor' => $datos->clausula
                    ]
                );
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó  el cambio de estado a aprobado","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function guardarAutomaticoForma()
    {
        $datos=json_decode($_POST['data']);
        try {
            DB::table('contratos_resumenes')
                ->updateOrInsert(
                    ['id_contrato' => $datos->idContrato],
                    [
                        'formaPago' => $datos->forma,
                        'clausulaFormaPago' => $datos->clausula
                    ]
                );
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó  el cambio de estado a aprobado","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function guardarAutomaticoPlazo()
    {
        $datos=json_decode($_POST['data']);
        try {
            DB::table('contratos_resumenes')
                ->updateOrInsert(
                    ['id_contrato' => $datos->idContrato],
                    [
                        'plazo' => $datos->plazo,
                        'clausulaPlazo' => $datos->clausula
                    ]
                );
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó  el cambio de estado a aprobado","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function guardarAutomaticoMultas()
    {
        $datos=json_decode($_POST['data']);
        try {
            DB::table('contratos_resumenes')
                ->updateOrInsert(
                    ['id_contrato' => $datos->idContrato],
                    [
                        'multas' => $datos->multas,
                        'clausulaMultas' => $datos->clausula
                    ]
                );
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó  el cambio de estado a aprobado","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function guardarAutomaticoClaPenal()
    {
        $datos=json_decode($_POST['data']);
        try {
            DB::table('contratos_resumenes')
                ->updateOrInsert(
                    ['id_contrato' => $datos->idContrato],
                    [
                        'penal' => $datos->penal,
                        'clausulaPenal' => $datos->clausula
                    ]
                );
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó  el cambio de estado a aprobado","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function guardarAutomaticoGarantia()
    {
        $datos=json_decode($_POST['data']);
        try {
            DB::table('contratos_resumenes')
                ->updateOrInsert(
                    ['id_contrato' => $datos->idContrato],
                    [
                        'garantias' => $datos->garantias,
                        'clausulaGarantias' => $datos->clausula
                    ]
                );
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó  el cambio de estado a aprobado","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ActualizarResumenContrato()
    {
        $datos=json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        try {
            DB::table('contratos_resumenes')
                ->updateOrInsert(
                ['id_contrato' => $datos->id_contrato],
                [
                    'clausulaFormaPago' => $datos->clausulaFormaPago,
                    'clausulaGarantias' => $datos->clausulaGarantias,
                    'clausulaModalidadCt'=> $datos->clausulaModalidadCt,
                    'clausulaMultas'=> $datos->clausulaMultas,
                    'clausulaPenal'=> $datos->clausulaPenal,
                    'clausulaPlazo'=> $datos->clausulaPlazo,
                    'clausulaValor'=> $datos->clausulaValor,
                ]);
                // Validación de las fechas
                if (!empty($datos->fechaInicio) && !empty($datos->fechaFin)) {
                    // Buscar el contrato en la base de datos
                    $contrato = contratos::find($datos->id_contrato); // Asume que tienes un modelo llamado Contrato
                    if ($contrato) {
                        // Actualizar los campos de la base de datos
                        $contrato->fechaCrea = date('Y-m-d', strtotime($datos->fechaInicio));
                        $contrato->fechaFin = date('Y-m-d', strtotime($datos->fechaFin));
                        $contrato->updated_at=$fechaTime;
                        $contrato->save();
                    }
                }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MarcarFinalizadoCompromisoContrato() {
        $datos = json_decode($_POST['data']);
        $idSeguimiento = $datos -> idSeguimiento;
        try {
            // Busca el registro en la tabla y actualiza el valor
            DB::table('seguimientos_contratos')
                ->where('id', $idSeguimiento)
                ->where('respondio', 0)
                ->update(['respondio' => 1]);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "La informacion se ha actualizado correctamente", "Tipo" => "success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal, comuniquese con el administrador del sistema", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarRespuestaSeguimiento( Request $request) {
        // $datos=json_decode($_POST['data']);
        $request = Request::capture(); // Captura la instancia de la solicitud actual
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
        $string = $request->data;
        $datos = json_decode($string);
        $IdUsuarioCrea = Auth::user()-> id;
        $fecha = date("Y-m-d");
        $correosMiembros="";
        $comentario="";
        $nombreCliente="";
        $nombreObra="";
        try{
            $radicado = DB::table('seguimientos_contratos')
                ->where('id', $datos -> id_seguimiento)
                ->where('respondio', 0)
                ->exists();
            if ($radicado) {
                DB::table('seguimientos_contratos')
                    ->where('id', $datos -> id_seguimiento)
                    ->update([
                        'respondio' => 1
                    ]);
            }
            $respuestaSeguimiento = respuestas_seguimientos::create([
                'descripcion' => $datos -> comentario,
                'id_seguimiento' => $datos->id_seguimiento,
                'idUsuarioCrea'=> $IdUsuarioCrea,
                'fechaCrea' => $fecha,
            ]);
            $IdRespuesta = $respuestaSeguimiento->id;
            // $respuestaSeguimiento -> save();
            $arrayCorreosContratos=[];
            $comentario=$datos->comentario; 
            $usuarioCrea=Auth::user()->email;
            array_push($arrayCorreosContratos,$usuarioCrea);
            $correosMiembros=DB::table('seguimientos_contratos')
                            ->selectRaw('users.email')
                            ->join('users', 'users.id', '=', 'seguimientos_contratos.idUsuarioCrea')
                            ->where('seguimientos_contratos.id','=',$datos->id_seguimiento)
                            ->get();
            if (count($correosMiembros) > 0) {
                for ($i=0; $i < count($correosMiembros) ; $i++) {
                    array_push($arrayCorreosContratos,$correosMiembros[$i]->email);
                }
            }
            $registroS=seguimientos_contratos::find($datos->id_seguimiento);
            $idContrato=$registroS->idContrato;
            $pusherController = new pusherController();
            $accion='seguimiento';
            $pusherController->pusherMensajeEvent($accion,$idContrato);
            if ($request->hasFile('fileDato')) {
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos/'.$idContrato.'/seguimientos', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$idContrato.'/seguimientos/';
                if (!isset($datos->fecha)) {
                    $datos->fecha=null;
                }
                respuestas_contratos_adjuntos::create([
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
            "arrayCorreosContratos"=>$arrayCorreosContratos,"comentario"=>$comentario,"nombreTercero"=>$nombreCliente,"nombreObra"=>$nombreObra];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error",
            "arrayCorreosContratos"=>$arrayCorreosContratos,"comentario"=>$comentario,"nombreTercero"=>$nombreCliente,"nombreObra"=>$nombreObra];
        }
        return json_encode($mensaje);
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
    public function ListarRespuestasSeguimientos() {
        $datos = json_decode($_POST['data']);
        // //dd("llega");
        $respuestasSeguimientos="";
        try {
            $respuestasSeguimientos = DB::table('respuestas_seguimientos')
                ->select('respuestas_seguimientos.id','respuestas_seguimientos.id_seguimiento', 'respuestas_seguimientos.descripcion', 'respuestas_seguimientos.idUsuarioCrea','respuestas_seguimientos.fechaCrea' ,'users.name as nombre' )
                ->leftJoin('users', 'respuestas_seguimientos.idUsuarioCrea', '=', 'users.id')
                ->where('respuestas_seguimientos.id_seguimiento', '=', $datos->id_seguimiento)
                ->get();
            // //dd($respuestasSeguimientos);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","respuestasSeguimientos"=>$respuestasSeguimientos] ;
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","respuestasSeguimientos"=>$respuestasSeguimientos];
            // //dd($th);
        }
        return json_encode($mensaje);
    }
    public function buscarIdUsuarioCrea () {
        try {
            $IdUsuarioCrea = Auth::user()->id;
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","idUsuarioCrea"=>$IdUsuarioCrea] ;
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","idUsuarioCrea"=>$IdUsuarioCrea];
            // //dd($th);
        }
        return json_encode($mensaje);
    }
    public function GuardarCodigoRadicacion() {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $datos=json_decode($_POST['data']);
        $arrayCorreosContratos=[];
        $fechaTime = date("Y-m-d H:i:s");
        try {
            $contrato = contratos::find($datos->id_contrato); // Buscar un registro con id
            if ($contrato) {
                $tercero = terceros::find($contrato->idCliente);
                if ($tercero) {
                    // Valida la información del tercero
                    if ($tercero->estado == 0 || is_null($tercero->telefono)) {
                        $mensaje = ["Titulo"=>"Error","Respuesta"=>"El tercero aún no ha sido validado, por favor verifique","Tipo"=>"error"];
                        return json_encode($mensaje);
                        // dd('error');
                    }
                }
                // Valida los totales
                $totales = contratos_totales::where('idContrato','=',$datos->id_contrato)
                    ->latest()
                    ->first();
                if(( !$totales || $totales->subTotal <= 0 || $totales->idTipoIva == 0 ) && $contrato->idCliente != 796) {
                    $mensaje = ["Titulo"=>"Error","Respuesta"=>"Debe confirmar los totales del contrato para aprobar, por favor verifique","Tipo"=>"error"];
                    return json_encode($mensaje);
                    dd('error');
                }
                $contrato->radicado = $datos->codigoObra;
                $contrato->consecutivo = $datos->codigoObra;
                $contrato->estado = 'RADICADO';
                $contrato->fechaInicio = $datos->fechaInicio;
                $contrato->fechaFin = $datos->fechaFin;
                $contrato->updated_at = $fechaTime;
                $contrato->save();
                $idClienteCon = $contrato->idCliente;
                //SI CLIENTE ES DIFERENTE DE SODEKER -> CAMBIAR
                if ($idClienteCon != 241) {
                    $linea = lineas::find($datos->idLinea);
                    $linea->numero_actual += 1;
                    $linea->save();
                }
            }
            $correosContratos=DB::table('users')
                            ->selectRaw('users.email')
                            ->join('role_user', 'role_user.user_id', '=', 'users.id')
                            ->join('roles', 'role_user.role_id', '=', 'roles.id')
                            ->where('roles.id','=',17)
                            ->get();
            if (count($correosContratos) > 0) {
                for ($i=0; $i < count($correosContratos) ; $i++) {
                    if ($correosContratos[$i]->email!="") {
                        array_push($arrayCorreosContratos,$correosContratos[$i]->email);
                    }
                }
            }
            //obtener correos  de los usuario crea
            $correosMiembros=DB::table('contratos')
            ->selectRaw('users.email')
            ->join('users', 'users.id', '=', 'contratos.idUsuarioCrea')
            ->where('contratos.id','=',$datos->id_contrato)
            ->get();
            if (count($correosMiembros) > 0) {
                for ($i=0; $i < count($correosMiembros) ; $i++) {
                    if ($correosMiembros[$i]->email!=null &&  $correosMiembros[$i]->email!="") {
                        array_push($arrayCorreosContratos,$correosMiembros[$i]->email);
                    }
                }
            }
            //obtener correos  del asesor
            $correosMiembros=DB::table('contratos')
            ->selectRaw('users.email')
            ->join('users', 'users.id', '=', 'contratos.idAsesor')
            ->where('contratos.id','=',$datos->id_contrato)
            ->get();
            if (count($correosMiembros) > 0) {
                for ($i=0; $i < count($correosMiembros) ; $i++) {
                    if ($correosMiembros[$i]->email!=null &&  $correosMiembros[$i]->email!="") {
                        array_push($arrayCorreosContratos,$correosMiembros[$i]->email);
                    }
                }
            }
            $informacion=DB::table('contratos')
                        ->selectRaw("terceros.nombreCompletoBusqueda,obras.nombre")	
                        ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                        ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                        ->where('contratos.id','=',$datos->id_contrato)
                        ->get();
            if (count($informacion) > 0) {
                $nombreCliente= $informacion[0]->nombreCompletoBusqueda;
                $nombreObra =$informacion[0]->nombre;
            } else {
                $nombreCliente= "";
                $nombreObra ="";
            }
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se guardó el registro de manera correcta","Tipo"=>"success",
                "arrayCorreosContratos"=>$arrayCorreosContratos,
                "nombreTercero"=>$nombreCliente,
                "nombreObra"=>$nombreObra
            ];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function ListarComentariosCliente() {
        $datos = json_decode($_POST['data']);
        $id = $datos -> id;
        try {
            // $comentariosCliente = DB::table('seguimientos_contratos')
            //     ->where('paraCliente', 1)
            //     ->where('idContrato', $id)
            //     ->get();
            // $comentariosCliente = DB::table('seguimientos_contratos')
            //                     ->join('users', 'seguimientos_contratos.idUsuarioCrea', '=', 'users.id')
            //                     ->where('seguimientos_contratos.paraCliente', 1)
            //                     ->where('seguimientos_contratos.idContrato', $id)
            //                     ->select('seguimientos_contratos.*', 'users.name as nombre_usuario')
            //                     ->get();
            $comentariosCliente = DB::table('chats_seguimientos')
                                ->join('users', 'chats_seguimientos.idUsuarioCrea', '=', 'users.id')
                                ->where('chats_seguimientos.paraCliente', 1)
                                ->where('chats_seguimientos.idRegistro', $id)
                                ->select('chats_seguimientos.*', 'users.name as nombre_usuario')
                                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se obtuvo la información con éxito","Tipo"=>"success", "comentariosCliente" => $comentariosCliente];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function mostrarTotalesContrato() {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $datos = json_decode($_POST['data']);
        $totales=""; 
        try {
            $precioTotalContrato = contratos_totales::where('idContrato', $datos->idContrato)->first();
            $productosSum=DB::table('contratos_lines')
                        ->selectRaw('SUM(campo20) as Total')
                        ->where('idContrato','=',$datos->idContrato)
                        ->get();
            $totalPrecio=$productosSum[0]->Total;
            
            // if ($precioTotalContrato) {
            //     // Si ya existe un registro, actualiza el precio total
            //     // $precioTotalContrato->precio_total = $totalPrecio;
            //     //  $precioTotalContrato->subTotal = $totalPrecio;
            //     //  $precioTotalContrato->save();
            // } else {
            //     // Si no existe un registro, crea uno nuevo
            //     // $nuevoPrecioTotalContrato = new contratos_totales();
            //     // $nuevoPrecioTotalContrato->idContrato = $datos->idContrato;
            //     // $nuevoPrecioTotalContrato->subTotal = $totalPrecio;
            //     // // $nuevoPrecioTotalContrato->precio_total = $totalPrecio;
            //     // $nuevoPrecioTotalContrato->created_at=$fechaTime;
            //     // $nuevoPrecioTotalContrato->save();
            //     $this->ActualizarValoresTotalesTiempoReal($datos->idContrato);
            // }
            $this->ActualizarValoresTotalesTiempoReal($datos->idContrato);
            // $this->InternoActualizarValoresTotales($datos->idContrato);
            $registro=DB::table('contratos_totales')
                    ->where('idContrato','=',$datos->idContrato)
                    ->get();
            if (count($registro) > 0) {
                $totales=$registro[0];
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se obtuvo la información con éxito","Tipo"=>"success","totales"=>$totales ];
        } catch (\Throwable $th) {
            //  //dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error","totales"=>$totales];
        }
        return json_encode($mensaje);
    }
    public function ActualizarValoresTotales() {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $datos = json_decode($_POST['data']);
        $totales="";
        try {
            $precioTotalContrato = contratos_totales::where('idContrato', $datos->idContrato)->first();
            // dd($precioTotalContrato->subTotal);
            if ($datos->base== '0,00' ||  $precioTotalContrato->subTotal=='0,00' ) {
                // dd('llega');
                $this->ActualizarValoresTotalesTiempoReal($datos->idContrato);
                // $registros = contratos_lines::where('idContrato', $idContrato)->get();
                // $datos->base = $registros->sum('campo20');
                // dd($datos->base);
            }
            // dd($precioTotalContrato);
            if ($datos->base== '0,00' ||  $datos->base== '' ) {
                # code...
                $precioTotalContrato->subTotal = $datos->base;
            }
            //datos
            $subTotal=$precioTotalContrato->subTotal;
            // $porcentaje_descuento=$datos->porcentaje_descuento;
            $porcentaje_administracion=$datos->porcentaje_administracion;
            $porcentaje_imprevistos=$datos->porcentaje_imprevistos;
            $porcentaje_utilidad=$datos->porcentaje_utilidad;
            // $porcentaje_iva_sobre_utilidad=$datos->porcentaje_iva_sobre_utilidad;
            $idTipoIva=$datos->tipo_iva;
            $porcentaje_iva=$datos->porcentaje_iva;
            $porcentaje_iva=$datos->porcentaje_iva;
            //obtener descuento
            // $descuento=floatval($subTotal)*(floatval($porcentaje_descuento)/100);
            //obtener sub_total 1
            $sub_total=floatval($subTotal);
            //obtener adminstrativo
            $administracion=floatval($sub_total)*(floatval($porcentaje_administracion)/100);
            //obtener imprevistos
            $imprevistos=floatval($sub_total)*(floatval($porcentaje_imprevistos)/100);
            //obtener utilidad
            $utilidad=floatval($sub_total)*(floatval($porcentaje_utilidad)/100);
            //obtener sub total 2
            $sub_total_2=floatval($sub_total)+floatval($administracion)+floatval($imprevistos)+floatval($utilidad);
            //obtener iva sobre utilidad
            // $iva_sobre_utilidad=floatval($utilidad)*(floatval($porcentaje_iva_sobre_utilidad)/100);
            // $iva_sobre_utilidad=number_format($iva_sobre_utilidad, 0, '.', '');
            //obtener iva
            if ($idTipoIva == "2") {
                $iva = floatval($utilidad)*(floatval($porcentaje_iva)/100);
            } else {
                $iva = floatval($sub_total_2)*(floatval($porcentaje_iva)/100);
            }
            //obtener precio Total
            // $precio_total=floatval($sub_total_2)+floatval($iva_sobre_utilidad)+floatval($iva);
            $precio_total=floatval($sub_total_2)+floatval($iva);
            // $descuento=number_format($descuento, 0, '.', '');
            $sub_total=number_format($sub_total, 0, '.', '');
            $administracion=number_format($administracion, 0, '.', '');
            $imprevistos=number_format($imprevistos, 0, '.', '');
            $utilidad=number_format($utilidad, 0, '.', '');
            $sub_total_2=number_format($sub_total_2, 0, '.', '');
            $iva=number_format($iva, 0, '.', '');
            $precio_total=number_format($precio_total, 0, '.', '');
            //guardar registro
            // $precioTotalContrato->porcentaje_descuento=$porcentaje_descuento;
            $precioTotalContrato->porcentaje_administracion=$porcentaje_administracion;
            $precioTotalContrato->porcentaje_imprevistos=$porcentaje_imprevistos;
            $precioTotalContrato->porcentaje_utilidad=$porcentaje_utilidad;
            // $precioTotalContrato->porcentaje_iva_sobre_utilidad=$porcentaje_iva_sobre_utilidad;
            // $precioTotalContrato->descuento=$descuento;
            $precioTotalContrato->sub_total=$sub_total;
            $precioTotalContrato->administracion=$administracion;
            $precioTotalContrato->imprevistos=$imprevistos;
            $precioTotalContrato->utilidad=$utilidad;
            $precioTotalContrato->sub_total_2=$sub_total_2;
            // $precioTotalContrato->iva_sobre_utilidad=$iva_sobre_utilidad;
            $precioTotalContrato->precio_total=$precio_total;
            $precioTotalContrato->porcentaje_iva=$porcentaje_iva;
            $precioTotalContrato->idTipoIva=$idTipoIva;
            // dd($iva);
            $precioTotalContrato->iva=$iva;
            $precioTotalContrato->updated_at=$fechaTime;
            $precioTotalContrato->save();

            $contrato = contratos::find($datos->idContrato); // Buscar un registro con id
            if ($contrato) {
                $contrato->updated_at = $fechaTime;
                $contrato->save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó actualización en los totales","Tipo"=>"success", "Det"=>$idTipoIva];
        } catch (\Throwable $th) {
            // $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            $mensaje = ["Titulo"=>"Error","Respuesta"=>$th->getMessage(),"Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function InternoActualizarValoresTotales($idContrato)
    {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $totales="";
        try {
            $precioTotalContrato = contratos_totales::where('idContrato', $idContrato)->first();
            //datos
            $subTotal=$precioTotalContrato->subTotal;
            $porcentaje_descuento=$precioTotalContrato->porcentaje_descuento;
            $porcentaje_administracion=$precioTotalContrato->porcentaje_administracion;
            $porcentaje_imprevistos=$precioTotalContrato->porcentaje_imprevistos;
            $porcentaje_utilidad=$precioTotalContrato->porcentaje_utilidad;
            $porcentaje_iva_sobre_utilidad=$precioTotalContrato->porcentaje_iva_sobre_utilidad;
            //obtener descuento
            $descuento=floatval($subTotal)*(floatval($porcentaje_descuento)/100);
            $descuento=number_format($descuento, 0, '.', '');
            //obtener sub_total 1
            $sub_total=floatval($subTotal)- floatval($descuento);
            $sub_total=number_format($sub_total, 0, '.', '');
            //obtener adminstrativo
            $administracion=floatval($sub_total)*(floatval($porcentaje_administracion)/100);
            $administracion=number_format($administracion, 0, '.', '');
            //obtener imprevistos
            $imprevistos=floatval($sub_total)*(floatval($porcentaje_imprevistos)/100);
            $imprevistos=number_format($imprevistos, 0, '.', '');
            //obtener utilidad
            $utilidad=floatval($sub_total)*(floatval($porcentaje_utilidad)/100);
            $utilidad=number_format($utilidad, 0, '.', '');
            //obtener sub total 2
            $sub_total_2=floatval($sub_total)+floatval($administracion)+floatval($imprevistos)+floatval($utilidad);
            $sub_total_2=number_format($sub_total_2, 0, '.', '');
            //obtener  iva sobre utilidad
            $iva_sobre_utilidad=floatval($utilidad)*(floatval($porcentaje_iva_sobre_utilidad)/100);
            $iva_sobre_utilidad=number_format($iva_sobre_utilidad, 0, '.', '');
             //obtener  iva
            $iva=floatval($sub_total_2)*(floatval($porcentaje_iva)/100);
            $iva=number_format($iva, 0, '.', '');
            //obtener precio Total
            $precio_total=floatval($sub_total_2)+floatval($iva_sobre_utilidad)+floatval($iva);;
            $precio_total=number_format($precio_total, 0, '.', '');
            //guardar registro
            $precioTotalContrato->porcentaje_descuento=$porcentaje_descuento;
            $precioTotalContrato->porcentaje_administracion=$porcentaje_administracion;
            $precioTotalContrato->porcentaje_imprevistos=$porcentaje_imprevistos;
            $precioTotalContrato->porcentaje_utilidad=$porcentaje_utilidad;
            $precioTotalContrato->porcentaje_iva_sobre_utilidad=$porcentaje_iva_sobre_utilidad;
            $precioTotalContrato->descuento=$descuento;
            $precioTotalContrato->sub_total=$sub_total;
            $precioTotalContrato->administracion=$administracion;
            $precioTotalContrato->imprevistos=$imprevistos;
            $precioTotalContrato->utilidad=$utilidad;
            $precioTotalContrato->sub_total_2=$sub_total_2;
            $precioTotalContrato->iva_sobre_utilidad=$iva_sobre_utilidad;
            $precioTotalContrato->precio_total=$precio_total;
            $precioTotalContrato->precio_total=$precio_total;
            $precioTotalContrato->porcentaje_iva=$porcentaje_iva;
            $precioTotalContrato->updated_at=$fechaTime;
            $precioTotalContrato->save();
        } catch (\Throwable $th) {
        }
        return true;
    }
    public function ColocarOkContratacion() {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $datos = json_decode($_POST['data']);
        $fechaTime = date("Y-m-d H:i:s");
        try {
            $id = $datos->id;
            $registro = contratos::find($id);
            $registro->ok_contratacion=1;
            $idCliente=$registro->idCliente;
            $idObra=$registro->idObra;
            $registro->updated_at=$fechaTime;
            $registro->save();
            $IdUsuarioCrea = Auth::user()->id;
            // $miembro = contratos_participantes::create([ 
            //         'idContrato' => $id,
            //         'idUsuario' => $IdUsuarioCrea,
            // ]);
            $IdUsuarioCrea = Auth::user()->id;
            $fecha = date("Y-m-d");
            $miembro =contratos_participantes::updateOrCreate(
                [
                    'idContrato' => $id,
                    'idUsuario' =>$IdUsuarioCrea,
                ],
                [
                    'idUsuarioCrea' => $IdUsuarioCrea,
                    'fechaCrea' => $fecha,
                ]
            );
            $arrayCorreosContratos=[];
            $correosContratos=DB::table('users')
                ->selectRaw('users.email')
                ->join('role_user', 'role_user.user_id', '=', 'users.id')
                ->join('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('roles.id','=',4)
                ->orWhere('roles.id','=',5)
                ->get();
            if (count($correosContratos) > 0) {
                for ($i=0; $i < count($correosContratos) ; $i++) {
                    array_push($arrayCorreosContratos,$correosContratos[$i]->email);
                }
            }
            $registroTercero=terceros::find($idCliente);
            $registroObra=obras::find($idObra);
            $nombreTercero=$registroTercero->nombreCompletoBusqueda;
            $nombreObra=$registroObra->nombre;
            // $destinatariosArray=['heyner.becerrasdk@gmail.com'];
            // $asunto='OK CONTRATACIÓN';
            // $cuerpoHmtl='<p>Se dio ok contratación</p><p>Por favor ingresa a revisar el contrato</p>';
            // $correoController = new CorreoController();
            // $correoController->enviarCorreoPersonalizado($destinatariosArray,$asunto,$cuerpoHmtl);
            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se dió el ok contratacion","Tipo"=>"success",
                "arrayCorreosContratos"=>$arrayCorreosContratos,
                "nombreTercero"=>$nombreTercero,
                "nombreObra"=>$nombreObra
            ];
        } catch (\Throwable $th) {
            //  //dd($th);
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error",
                "arrayCorreosContratos"=>$arrayCorreosContratos,
                "nombreTercero"=>$nombreTercero,
                "nombreObra"=>$nombreObra
            ];
        }
        return json_encode($mensaje);
    }
    public function GetCodigoObra() {
        $datos = json_decode($_POST['data']);
        try {
            // SI EL CONTRATO PERTENECE A SODEKER SE APRUEBA CON CODIGO '000001...'
            if ($datos -> idCliente == 241) {
                $contratos = contratos::where('idCliente', 241)->get();
                $cantidadContratos = $contratos->count();
                if (strlen($cantidadContratos) < 7 ) {
                    $cerosFaltantes = 7- strlen($cantidadContratos);
                    $codigoObra = str_repeat('0', $cerosFaltantes) . ($cantidadContratos + 1);
                }
            } else {
                $linea = lineas::find($datos->idLinea);
                $cod = $linea->codigo.$linea->numero_actual;
                if (strlen($cod) < 7) {
                    $cerosFaltantes = 7 - strlen($cod);
                    $codigoObra = $linea->codigo . str_repeat('0', $cerosFaltantes) . ($linea->numero_actual + 1);
                    // dd($codigoObra);
                }
            }
            // $codigoObra = $linea ->  $linea -> numero_actual + 1;
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Codigo Obra","Tipo"=>"success", "codigoObra" => $codigoObra];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function ColocarOkJuridica() {
        $datos = json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        try {
            $id=$datos->id;
            $registro=contratos::find($id);
            $idCliente=$registro->idCliente;
            $idObra=$registro->idObra;
            $registro->ok_juridica=1;
            $registro->updated_at=$fechaTime;
            $registro->save();
            $IdUsuarioCrea = Auth::user()->id;
            // $miembro = contratos_participantes::create([
            //         'idContrato' => $id,
            //         'idUsuario' => $IdUsuarioCrea,
            // ]);
            $IdUsuarioCrea = Auth::user()->id;
            $fecha = date("Y-m-d");
            $miembro =contratos_participantes::updateOrCreate(
                [
                'idContrato' => $id,
                'idUsuario' => $IdUsuarioCrea,
                ],
                [
                'idUsuarioCrea' => $IdUsuarioCrea,
                'fechaCrea' => $fecha,
                ]
            );
            $arrayCorreosContratos=[];
            $correosContratos=DB::table('users')
                ->selectRaw('users.email')
                ->join('role_user', 'role_user.user_id', '=', 'users.id')
                ->join('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('roles.id','=',4)
                ->orWhere('roles.id','=',5)
                ->get();
            if (count($correosContratos) > 0) {
                for ($i=0; $i < count($correosContratos) ; $i++) {
                    array_push($arrayCorreosContratos,$correosContratos[$i]->email);
                }
            }
            $registroTercero=terceros::find($idCliente);
            $registroObra=obras::find($idObra);
            $nombreTercero=$registroTercero->nombreCompletoBusqueda;
            $nombreObra=$registroObra->nombre;
            // $destinatariosArray=['heyner.becerrasdk@gmail.com'];
            // $asunto='OK JURIDICA';
            // $cuerpoHmtl='<p>Se dio ok jurídica</p><p>Por favor ingresa a revisar el contrato</p>';
            // $correoController = new CorreoController();
            // $correoController->enviarCorreoPersonalizado($destinatariosArray,$asunto,$cuerpoHmtl);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se dió el ok juridica","Tipo"=>"success","arrayCorreosContratos"=>$arrayCorreosContratos,"nombreTercero"=>$nombreTercero,"nombreObra"=>$nombreObra];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error","arrayCorreosContratos"=>$arrayCorreosContratos,"nombreTercero"=>$nombreTercero,"nombreObra"=>$nombreObra];
        }
        return json_encode($mensaje);
    }
    public function imagenBase64(Request $request)
    {
        try {
            // Asegurarte de que el request contiene un archivo.
            if (!$request->hasFile('image')) {
                return response()->json(['error' => 'No es imagen.'], 400);
            }
            $image = $request->file('image');
            // Verificar si el archivo es válido.
            if (!$image->isValid()) {
                return response()->json(['error' => 'Imagen invalida.'], 400);
            }
            // Leer el contenido del archivo.
            $imagePath = $image->getPathname();
            $imageData = file_get_contents($imagePath);
            // Convertir la data a base64.
            $base64Image = base64_encode($imageData);
            $response = response()->json(['base64Image' => $base64Image]);
            // //dd($response);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "La imagen se convirtio correctamente", "Tipo" => "success", "logoBase64" => $response];
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
    public function importacionJsonTerceros()
    {
        // Ruta al archivo JSON
        $jsonFilePath = public_path('terceros.json');
        // Leer el contenido del archivo JSON
        $jsonData = file_get_contents($jsonFilePath);
        // Convertir el contenido JSON en un array
        $arrayJson = json_decode($jsonData, true);
        $arrayJson = array_values($arrayJson);
        // //dd($arrayJson);
        $fechaCrea=date('Y-m-d');
        //recorrer el array
        foreach ($arrayJson as $key ) {
            if (isset($key['IDENTIFICACIÓN'])) {
                // { 
                //     "IDENTIFICACIÓN ": "830126461-5",
                //     "TIPO IDENTIFICACIÓN": 6,
                //     "RAZÓN SOCIAL": "HITOS URBANOS SAS",
                //     "EMAIL": "facturacionhitos@hitosurbanos.com,info@hitosurbanos.com",
                //     "TELÉFONO": "4320770 :: 316525309",
                //     "MUNICIPIO": "BOGOTÁ",
                //     "DEPARTAMENTO": "Bogotá, D.C.",
                //     "DIRECCIÓN": "CRA 19 B  83  49 P7"
                //    },
                // "NOMBRES": "GREGORIO",
                // "APELLIDOS": "ABRIL HERNANDEZ",
                if (isset($key['NOMBRES'])) {
                    $nombres=$key['NOMBRES'];
                }else{
                    $nombres=null;
                }
                if (isset($key['APELLIDOS'])) {
                    $apellidos=$key['APELLIDOS'];
                } else {
                    $apellidos=null;
                }
                if (isset($key['TELÉFONO'])) {
                    $Telefono=$key['TELÉFONO'];
                }else {
                    $Telefono=null;
                }
                $identificacion=$key['IDENTIFICACIÓN'];
                $tipoIdentificacion=$key['TIPO IDENTIFICACIÓN'];
                $razonSocial=$key['RAZÓN SOCIAL'];
                $emailTercero=$key['EMAIL'];
                $nomMunicipio=$key['MUNICIPIO'];
                $nomDepartamento=$key['DEPARTAMENTO'];
                $direccion=$key['DIRECCIÓN'];
                //obtener id del municipio
                $registroMunicipio=DB::table('municipios')
                                ->select('id_municipio')
                                ->whereRaw('municipio like "%'.$nomMunicipio.'%"')
                                ->get();
                if (count($registroMunicipio) > 0) {
                    $id_municipio=$registroMunicipio[0]->id_municipio;
                }else{
                    $id_municipio=0;
                }
                if($nomMunicipio!='EXTERIOR'){
                    $registroDepartamento=DB::table('departamentos')
                                        ->select('id_departamento')
                                        ->whereRaw('departamento like "%'.$nomDepartamento.'%"')
                                        ->get();
                if (count($registroDepartamento)> 0) {
                    $id_departamento=$registroDepartamento[0]->id_departamento;
                }else {
                    $id_departamento=0;
                }
                }else{
                    $id_departamento='100';
                }
                // //dd('legga');
                // 'estado',
                // 'nombres',
                // 'apellidos',
                // 'tipoIdentificacion',
                // 'identificacion',
                // 'telefono',
                // 'email',
                // 'municipio',
                // 'direccion',
                // 'idUsuarioCrea',
                // 'fechaCrea',
                // 'razon_social',
                // 'nombreCompletoBusqueda'
                $existe=DB::table('terceros')
                        ->where('identificacion','=',$identificacion) 
                        ->get();
                if (count($existe) > 0) {
                    # code...
                } else {
                    terceros::create(
                        ['identificacion' => $this->limpiar_identificacion($identificacion),
                        'estado'=> 1,
                        'nombres'=> $nombres,
                        'apellidos'=> $apellidos,
                        'tipoIdentificacion'=> $tipoIdentificacion,
                        'telefono'=> $Telefono,
                        'email'=> strval($emailTercero),
                        'municipio'=> $id_municipio,
                        'direccion'=> strval($direccion),
                        'idUsuarioCrea'=> 2,
                        'fechaCrea'=> $fechaCrea,
                        'razon_social'=> strval($razonSocial),
                        'nombreCompletoBusqueda'=> strval($razonSocial).' '. strval($this->limpiar_identificacion($identificacion)),
                        ]
                    );
                }
            }
        }
        return 'ok';
    }
    public function importacionJsonObras()
    {
        //     $affected = DB::table('contratos')
        //                 // ->select('id', 'idObra')
        //                 ->whereNotNull('idObra')
        //                 ->get();
        //    //dd($affected);          
        //     foreach ($affected as $key ) {
        //         $idObra=$key->idObra;
        //         $idContrato=$key->id;
        //         $registroObra=obras::find($idObra);
        //         $idTercero=$registroObra->idTercero;
        //         $affected = DB::table('contratos')
        //                 ->where('id','=', $idContrato )
        //                 ->update(['idCliente' => $idTercero]);
        //     }
        //     return 'ok';
        // Ruta al archivo JSON
        $jsonFilePath = public_path('contratos.json');
        // Leer el contenido del archivo JSON
        $jsonData = file_get_contents($jsonFilePath);
        // Convertir el contenido JSON en un array
        $arrayJson = json_decode($jsonData, true);
        $arrayJson = array_values($arrayJson);
        // //dd($arrayJson);
        foreach ($arrayJson as $key ) {
            $codigoObra=$key['CODIGO OBRA'];
            $identificacionCliente=$key['IDENTIFICACIÓN CLIENTE'];
            $affected = DB::table('contratos')
                    ->where('radicado',$codigoObra)
                    // ->select('id', 'idObra')
                    ->whereNotNull('idObra')
                    ->get();
            if (count($affected) > 0) {
                $idContrato=$affected[0]->id;
                //    //dd($idContrato);
                $registro=terceros::where('identificacion',$identificacionCliente)->get();
                $idTercero=$registro[0]->id;
                // //dd($idTercero);
                $actualizar = DB::table('contratos')
                        ->where('id','=', $idContrato )
                        ->update(['idCliente' => $idTercero]);
            }
        }
        return 'ok';
        // $fechaCrea=date('Y-m-d');
        // //recorrer el array
        // foreach ($arrayJson as $key ) {
        //     // "CODIGO OBRA" => 1019079
        //     // "IDENTIFICACIÓN CLIENTE" => "901192234-8"
        //     // "NOMBRE OBRA" => "EDIFICIO MORROS ZOE"
        //     // "MUNICIPIO" => "CARTAGENA"
        //     // "DEPARTAMENTO" => "BOLIVAR"
        //     // "NOMBRE CONTACTO" => "WALESKA AVENDAÑO"
        //     // "EMAIL CONTACTO" => "contabilidad@epicconstructora.com"
        //     // "TELÉFONO CONTACTO" => 3185479981
        //     // "LÍNEA" => 1
        //     // "IDENTIFICACIÓN ASESOR" => 8060142040
        //     // "DESCRIPCIÓN" => "MARIA TERESA SANIN"
        //     // "VALOR CONTRATO" => 3578594585
        //     // "VALOR RADICADO" => 3485013144
        //     // // 'nombre',
        //     // // 'direccion',
        //     // // 'idMunicipio',
        //     // // 'idUsuarioCrea',
        //     // // 'fechaCrea',
        //     // // 'idTercero',
        //     // // 'nombreContacto',
        //     // // 'correoContacto',
        //     // // 'telefonoContacto'
        // //obtener informacion del tercero
        //     $identificacionTercero=$key['IDENTIFICACIÓN CLIENTE'];
        //     $registroTercero=DB::table('terceros')
        //                 ->select('id')
        //                 ->where('identificacion','=',$identificacionTercero)
        //                 ->get();
        //     if (count($registroTercero) > 0) {
        //         $idTercero=$registroTercero[0]->id;
        //         $nombreObra=$key['NOMBRE OBRA'];
        //         $existeOBra=DB::table('obras')
        //                 ->where('idTercero','=',$idTercero)
        //                 ->where('nombre','=',$nombreObra)
        //                 ->get();
        //         //si existe no haga nada
        //         if (count($existeOBra)> 0) {
        //             # code...
        //         }else{
        //             if(isset($key['NOMBRE CONTACTO'])){
        //                 $nombreContacto=$key['NOMBRE CONTACTO'];
        //             }else {
        //                 $nombreContacto=null;
        //             }
        //             if(isset($key['EMAIL CONTACTO'])){
        //                 $correoContacto=$key['EMAIL CONTACTO'];
        //             }else {
        //                 $correoContacto=null;
        //             }
        //             if(isset($key['TELÉFONO CONTACTO'])){
        //                 $telefonoContacto=$key['TELÉFONO CONTACTO'];
        //             }else {
        //                 $telefonoContacto=null;
        //             }
        //             if(isset($key['MUNICIPIO'])){
        //                 $nombreMunicipio=$key['MUNICIPIO'];
        //             }else {
        //                 $nombreMunicipio=null;
        //             }
        //             if(isset($key['DEPARTAMENTO'])){
        //                 $nombreDepartamento=$key['DEPARTAMENTO'];
        //             }else {
        //                 $nombreDepartamento=null;
        //             }
        //              //obtener id del municipio
        //             $registroMunicipio=DB::table('municipios')
        //                         ->select('id_municipio')
        //                         ->whereRaw('municipio like "%'.$nombreMunicipio.'%"')
        //                         ->get();
        //             if (count($registroMunicipio) > 0) {
        //                 $id_municipio=$registroMunicipio[0]->id_municipio;
        //             }else{
        //                 $id_municipio=1101;
        //             }
        //             $affected = DB::table('obras')
        //                     ->where('nombre','=', $nombreObra )
        //                     ->update(['idTercero' => $idTercero]);
        //              $affected = DB::table('contratos')
        //              ->select('id','idObra')
        //              ->where('idobra')
        //              ->get()
        //             // obras::updateOrCreate(
        //             //     [ 'nombre'=>$nombreObra ,'idTercero' => $idTercero],
        //             //     [
        //             //         'direccion'=>$nombreDepartamento.','.$nombreMunicipio.','.$nombreObra,
        //             //         'idMunicipio'=>$id_municipio,
        //             //         'idUsuarioCrea'=>2,
        //             //         'fechaCrea'=>$fechaCrea,
        //             //         'nombreContacto'=>$nombreContacto,
        //             //         'correoContacto'=>$correoContacto,
        //             //         'telefonoContacto'=>$telefonoContacto
        //             //     ]
        //             // );
        //         }
        //     }
        // }
        return 'ok';
    }
    public function importacionJsonContratos()
    {
        try {
              // Ruta al archivo JSON
            $jsonFilePath = public_path('contratos.json');
            // Leer el contenido del archivo JSON
            $jsonData = file_get_contents($jsonFilePath);
            // Convertir el contenido JSON en un array
            $arrayJson = json_decode($jsonData, true);
            $arrayJson = array_values($arrayJson);
            // //dd($arrayJson);
            $fechaCrea=date('Y-m-d');
            //recorrer el array
            foreach ($arrayJson as $key ) {
                //obtener informacion del tercero
                $identificacionTercero=$key['IDENTIFICACIÓN CLIENTE'];
                $registroTercero=DB::table('terceros')
                            ->selectRaw('id,nombreCompletoBusqueda')
                            ->where('identificacion','=',$identificacionTercero)
                            ->get();
                if (count($registroTercero) > 0) {
                    $idTercero=$registroTercero[0]->id;
                    $nombreCompletoBusqueda=$registroTercero[0]->nombreCompletoBusqueda;
                    $nombreObra=$key['NOMBRE OBRA'];
                    $registroObra=DB::table('obras')
                                ->selectRaw('id,idMunicipio')
                                ->where('idTercero','=', $idTercero)
                                ->where('nombre','=', $nombreObra)
                                ->get();
                    if (count($registroObra) > 0) {
                        $idObra=$registroObra[0]->id;
                        $idMunicipio=$registroObra[0]->idMunicipio;
                        // "CODIGO OBRA" => 1019079
                        // "IDENTIFICACIÓN CLIENTE" => "901192234-8"
                        // "NOMBRE OBRA" => "EDIFICIO MORROS ZOE"
                        // "MUNICIPIO" => "CARTAGENA"
                        // "DEPARTAMENTO" => "BOLIVAR"
                        // "NOMBRE CONTACTO" => "WALESKA AVENDAÑO"
                        // "EMAIL CONTACTO" => "contabilidad@epicconstructora.com"
                        // "TELÉFONO CONTACTO" => 3185479981
                        // "LÍNEA" => 1
                        // "IDENTIFICACIÓN ASESOR" => 8060142040
                        // "DESCRIPCIÓN" => "MARIA TERESA SANIN"
                        // "VALOR CONTRATO" => 3578594585
                        // "VALOR RADICADO" => 3485013144
                        $asesor_identificacion = isset($key['IDENTIFICACIÓN ASESOR']) ? $key['IDENTIFICACIÓN ASESOR'] : null;
                        $valor_contrato_total = isset($key['VALOR CONTRATO']) ? $key['VALOR CONTRATO'] : null;
                        $valor_radicado_total = isset($key['VALOR RADICADO']) ? $key['VALOR RADICADO'] : null;
                        $idLinea = isset($key['LÍNEA']) ? $key['LÍNEA'] : null;
                        $radicado = isset($key['CODIGO OBRA']) ? $key['CODIGO OBRA'] : null;
                        $descripcion = isset($key['DESCRIPCIÓN']) ? 'Asesor : '.$key['DESCRIPCIÓN'] : null;
                        contratos::create([
                            'idCliente'=>$idTercero,
                            'idObra'=>$idObra,
                            'idMunicipio'=>$idMunicipio,
                            'radicado'=>$radicado,
                            'descripcion'=>$descripcion,
                            'estado'=>'CREADO',
                            'idUsuarioCrea'=>2,
                            'fechaCrea'=>$fechaCrea,
                            'idLinea'=>$idLinea,
                            'nombreCliente'=>$nombreCompletoBusqueda,
                            'valor_contrato_total'=>$valor_contrato_total,
                            'valor_radicado_total'=>$valor_radicado_total,
                            'asesor_identificacion'=>$asesor_identificacion
                        ]);
                    }
                }
            }
        } catch (\Throwable $th) {
            // //dd($th);
            //throw $th;
        }
        return 'ok';
    }
    function GuardarAdjuntoRespuestaContrato(Request $request) {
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
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $regist=respuestas_seguimientos::find($datos->idRespuestaSeguimiento);
                $datos->id_seguimiento=$regist->id_seguimiento;
                $registroS=seguimientos_contratos::find($datos->id_seguimiento);
                $idContrato=$registroS->idContrato;
                $path = $request->file('fileDato')->storeAs('documentos/'.$idContrato.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$idContrato.'/';
                if (!isset($datos->fecha)) {
                    $datos->fecha=null;
                }
                respuestas_contratos_adjuntos::create([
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
    public function ListarRespuestasAdjuntosSeguimientos() {
        $datos = json_decode($_POST['data']);
        $adjuntosRespuestas="";
        try {
            $adjuntosRespuestas=respuestas_contratos_adjuntos::where('idRespuesta',$datos->idRespuesta)->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "adjuntosRespuestas"=>$adjuntosRespuestas];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "adjuntosRespuestas"=>$adjuntosRespuestas];
        }
        return json_encode($mensaje);
    }
    public function ListarAdjuntosSeguimientosContratos() {
        $datos = json_decode($_POST['data']);
        $adjuntosSeguimiento="";
        try {
            $adjuntosSeguimiento=seguimientos_contratos_adjuntos::where('idSeguimiento',$datos->idRespuesta)->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "adjuntosSeguimiento"=>$adjuntosSeguimiento];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "adjuntosSeguimiento"=>$adjuntosSeguimiento];
        }
        return json_encode($mensaje);
    }
    public function listarAdjuntosCliente() {
        $datos=json_decode($_POST['data']);
        $listarAdjuntos="";
        $listarAdjuntosCliente="";
        try{
            // $registro=contratos::find($datos->idContrato);
            $idCliente=$datos->idCliente;
            if ($idCliente!=null) {
                $listarAdjuntosCliente=DB::table('terceros_adjuntos')
                                    ->where('idTercero','=',$idCliente)
                                    ->get();
            }
            // $listarAdjuntos=DB::table('contratos_adjuntos')
            //                 ->where('idContrato','=',$datos->idContrato)
            //                 ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","listarAdjuntosCliente"=>$listarAdjuntosCliente];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","listarAdjuntosCliente"=>$listarAdjuntosCliente];
        }
        return json_encode($mensaje);
    }
    public  function CancelarContrato()
    {
        $datos=json_decode($_POST['data']);
        try {
            DB::table('contratos')->where('id', $datos->id)->delete();
            $registrosSinRelacion = DB::select("
                SELECT pc.id
                FROM contratos_lines pc
                LEFT JOIN contratos c ON pc.idContrato = c.id
                WHERE c.id IS NULL AND c.fechaCrea <= DATE_SUB(NOW(), INTERVAL 2 DAY)
            ");
            //  //dd($registrosSinRelacion);
            if (count($registrosSinRelacion ) > 0) {
                // Obtén los IDs de los registros sin relación
                $idsSinRelacion = array_map(function ($registro) {
                    return $registro->id;
                }, $registrosSinRelacion);
                // //dd($idsSinRelacion);
                $registrosIDS=DB::table('contratos_lines')->select('idContrato')->whereIn('id', $idsSinRelacion)->get();
                // Elimina los registros de contratos_lines sin relación
                DB::table('contratos_lines')->whereIn('id', $idsSinRelacion)->delete();
                // $registrosSinRelacionContratos = DB::select("
                //     SELECT c.id
                //     FROM contratos_lines pc
                //     LEFT JOIN contratos c ON pc.idContrato = c.id
                //     WHERE c.id IS NULL AND c.fechaCrea <= DATE_SUB(NOW(), INTERVAL 2 DAY)
                // ");
                // // Obtén los IDs de los registros sin relación
                $idsSinRelacion = array_map(function ($registro) {
                    return $registro->idContrato;
                }, $registrosIDS);
                // Obtén registros de la tabla contratos_adjuntos
                $registrosAdjuntos = DB::table('contratos_adjuntos')->whereIn('idContrato', $idsSinRelacion)->get();
                // directorio donde se almacenan los archivos
                $directorio = 'public/documentos/';
                $dias = 2;
                // Calcula la fecha límite para la eliminación (hace más de $dias días)
                $fechaLimite = Carbon::now()->subDays($dias);
                foreach ($registrosAdjuntos as $registro) {
                    // Obtén la URL del registro
                    $url = $registro->url;
                    // Verifica si la URL contiene la parte de la ruta que deseas eliminar
                    if (Str::startsWith($url, 'https://skala.sodeker.com/storage/documentos/')) {
                        // Quita la parte de la URL no deseada
                        $nombreArchivo = Str::after($url, 'https://skala.sodeker.com/storage/documentos/');
                        // Elimina el archivo si cumple con la condición de antigüedad
                        if (Storage::exists($directorio . $nombreArchivo)) {
                            // $fechaModificacion = Storage::lastModified($directorio . $nombreArchivo);
                            // if (Carbon::createFromTimestamp($fechaModificacion)->lte($fechaLimite)) {
                                // Elimina el archivo
                                Storage::delete($directorio . $nombreArchivo);
                            // }
                        }
                    }
                }
            }else {
            }
            $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"success"];
        } catch (\Throwable $th) {
           //dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function LiquidarContrato() {
        // Pendiente validaciones
        $datos=json_decode($_POST['data']);
        try {
            $contrato = contratos::find($datos->id);
            if ($contrato) {
                $contrato->estado = 'FINALIZADO';
                $contrato->save();
            }
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"El contrato ha sido liquidado de forma correcta.","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
    }
    public function guardarArchivoContratoLegal(Request $request)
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
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos/'.$datos->idContrato.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$datos->idContrato.'/';
                if (!isset($datos->fecha)) {
                    $datos->fecha=null;
                }
                $IdUsuarioCrea = Auth::user()->id;
                $fecha = date("Y-m-d");
                contratos_adjuntos::create([
                    'nombre'=>$datos->nombre,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idContrato'=>$datos->idContrato,
                    'fechaVigencia'=>$datos->fecha,
                    'conFecha'=>$datos->confecha,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipo_documento'=>4,
                    'idUsuarioCrea'=>$IdUsuarioCrea,
                    'fechaCrea'=>$fecha
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            }else if ($request->hasFile('file')){
                $nombreCompletoArchvio = $request->file('file')->getClientOriginalName();
                //cargar archivo a amazon s3
                $file = $request->file('file');
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('file')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('file')->storeAs('documentos/' .$datos->id.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/' .$datos->id.'/';
                $IdUsuarioCrea = Auth::user()->id;
                $fecha = date("Y-m-d");
                contratos_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idContrato'=>$datos->id,
                    // 'fechaVigencia'=>$datos->fecha,
                    // 'conFecha'=>$datos->confecha,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipo_documento'=>4,
                    'idUsuarioCrea'=>$IdUsuarioCrea,
                    'fechaCrea'=>$fecha
                    // 'temporal'=>$datos->temporal
                ]);
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            }else{
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"];
            }
            // $usuarios->logo = 'storage/documentos/' . $compPic1;
        } catch (\Throwable $th) {
            // //dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function visualizarContratoLegal() {
        $datos=json_decode($_POST['data']);
        $listarContratoLegal="";
        try{
            $listarContratoLegal=DB::table('contratos_adjuntos')
                            ->selectRaw('url,extension')
                            ->where('idContrato','=',$datos->id_contrato)
                            ->where('tipo_documento','=',4)
                            ->get();                
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","listarContratoLegal"=> $listarContratoLegal];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","listarContratoLegal"=> $listarContratoLegal];
        }
        return json_encode($mensaje);
    }
    public function ActualizarValoresTotalesConIdContrato($idContrato,$valorArestar)
    {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
            $precioTotalContrato = contratos_totales::where('idContrato', $idContrato)->first();
            // //dd($precioTotalContrato);
            if ($precioTotalContrato != null) {
            //datos
            $subTotal=floatval($precioTotalContrato->subTotal)-floatval($valorArestar);
            // //dd($subTotal);
            $precioTotalContrato->subTotal=$subTotal;
            $porcentaje_descuento=$precioTotalContrato->porcentaje_descuento;
            $porcentaje_administracion=$precioTotalContrato->porcentaje_administracion;
            $porcentaje_imprevistos=$precioTotalContrato->porcentaje_imprevistos;
            $porcentaje_utilidad= $precioTotalContrato->porcentaje_utilidad;
            $porcentaje_iva_sobre_utilidad=$precioTotalContrato->porcentaje_iva_sobre_utilidad;
            $porcentaje_iva=$precioTotalContrato->porcentaje_iva;
            $porcentaje_iva=$precioTotalContrato->porcentaje_iva;
            //obtener descuento
            $descuento=floatval($subTotal)*(floatval($porcentaje_descuento)/100);
            $descuento=number_format($descuento, 0, '.', '');
            //obtener sub_total 1
            $sub_total=floatval($subTotal)- floatval($descuento);
            $sub_total=number_format($sub_total, 0, '.', '');
            //obtener adminstrativo
            $administracion=floatval($sub_total)*(floatval($porcentaje_administracion)/100);
            $administracion=number_format($administracion, 0, '.', '');
            //obtener imprevistos
            $imprevistos=floatval($sub_total)*(floatval($porcentaje_imprevistos)/100);
            $imprevistos=number_format($imprevistos, 0, '.', '');
            //obtener utilidad
            $utilidad=floatval($sub_total)*(floatval($porcentaje_utilidad)/100);
            $utilidad=number_format($utilidad, 0, '.', '');
            //obtener sub total 2
            $sub_total_2=floatval($sub_total)+floatval($administracion)+floatval($imprevistos)+floatval($utilidad);
            $sub_total_2=number_format($sub_total_2, 0, '.', '');
            //obtener  iva sobre utilidad
            $iva_sobre_utilidad=floatval($utilidad)*(floatval($porcentaje_iva_sobre_utilidad)/100);
            $iva_sobre_utilidad=number_format($iva_sobre_utilidad, 0, '.', '');
             //obtener  iva
            $iva=floatval($sub_total_2)*(floatval($porcentaje_iva)/100);
            $iva=number_format($iva, 0, '.', '');
            //obtener precio Total
            $precio_total=floatval($sub_total_2)+floatval($iva_sobre_utilidad)+floatval($iva);
            $precio_total=number_format($precio_total, 0, '.', '');
            //guardar registro
            $precioTotalContrato->porcentaje_descuento=$porcentaje_descuento;
            $precioTotalContrato->porcentaje_administracion=$porcentaje_administracion;
            $precioTotalContrato->porcentaje_imprevistos=$porcentaje_imprevistos;
            $precioTotalContrato->porcentaje_utilidad=$porcentaje_utilidad;
            $precioTotalContrato->porcentaje_iva_sobre_utilidad=$porcentaje_iva_sobre_utilidad;
            $precioTotalContrato->descuento=$descuento;
            $precioTotalContrato->sub_total=$sub_total;
            $precioTotalContrato->administracion=$administracion;
            $precioTotalContrato->imprevistos=$imprevistos;
            $precioTotalContrato->utilidad=$utilidad;
            $precioTotalContrato->sub_total_2=$sub_total_2;
            $precioTotalContrato->iva_sobre_utilidad=$iva_sobre_utilidad;
            $precioTotalContrato->precio_total=$precio_total;
            $precioTotalContrato->porcentaje_iva=$porcentaje_iva;
            $precioTotalContrato->iva=$iva;
            $precioTotalContrato->updated_at=$fechaTime;
            $precioTotalContrato->save();
            }
            return true;
    }
    public function ActualizarValoresTotalesTiempoReal($idContrato) {
        
        try {
            
            $timezone='America/Bogota'; 
            date_default_timezone_set($timezone);
            $fechaTime = date("Y-m-d H:i:s");
            $registros = contratos_lines::where('idContrato', $idContrato)->where('estado', 1)->get();
            $valorsumado = $registros->sum('campo20');
            $precioTotalContrato = contratos_totales::where('idContrato', $idContrato)->first();
    
            // Paso 1: Obtener los ids de las cotizaciones asociadas al contrato
            $idsAdjuntosCotizaciones = DB::table('contratos_lines')
            ->select('idAdjuntoCotizacion')
            ->where('idContrato', $idContrato)
            ->where('estado', 1)
            ->distinct()
            ->get();
    
            // Paso 2: Inicializar la variable para el total de descuento
            $totalDescuento = 0;
    
            foreach ($idsAdjuntosCotizaciones as $cotizacion) {
                // Obtener la suma del valor de campo20 por idAdjuntoCotizacion
                $sumaCampo20 = DB::table('contratos_lines')
                    ->where('idAdjuntoCotizacion', $cotizacion->idAdjuntoCotizacion)
                    ->where('idContrato', $idContrato)
                    ->where('estado', 1)
                    ->sum('campo20'); // Suma total de campo20
    
                // Obtener el porcentaje de descuento
                $porcentajeDescuento = DB::table('contratos_lines')
                    ->where('idAdjuntoCotizacion', $cotizacion->idAdjuntoCotizacion)
                    ->where('idContrato', $idContrato)
                    ->where('estado', 1)
                    ->value('porcentaje_descuento'); // El porcentaje de descuento
    
                // Calcular el descuento total aplicando el porcentaje
                $descuentoTotal = ($sumaCampo20 * $porcentajeDescuento) / 100;
    
                // Sumar el descuento total al acumulado
                $totalDescuento += $descuentoTotal;
            }
    
            // dd($totalDescuento);
    
            if ($precioTotalContrato != null) {
                // Modificar el valor del contrato para empezar a hacer los nuevos calculos con el total de la cotizacion
                $precioTotalContrato->subTotal = $valorsumado;
    
                $subTotal=$precioTotalContrato->subTotal;
                $porcentaje_descuento=$precioTotalContrato->porcentaje_descuento;
                $porcentaje_administracion=$precioTotalContrato->porcentaje_administracion;
                $porcentaje_imprevistos=$precioTotalContrato->porcentaje_imprevistos;
                $porcentaje_iva_sobre_utilidad=$precioTotalContrato->porcentaje_iva_sobre_utilidad;
                $porcentaje_utilidad=$precioTotalContrato->porcentaje_utilidad;
    
                $idTipoIva=$precioTotalContrato->idTipoIva;
                $porcentaje_iva=$precioTotalContrato->porcentaje_iva;
                $porcentaje_iva=$precioTotalContrato->porcentaje_iva;
                //obtener descuento
                // $descuento=floatval($subTotal)*(floatval($porcentaje_descuento)/100);
                $descuento=floatval($totalDescuento);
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
                //obtener iva sobre utilidad
                $iva_sobre_utilidad=floatval($utilidad)*(floatval($porcentaje_iva_sobre_utilidad)/100);
                $iva_sobre_utilidad=number_format($iva_sobre_utilidad, 0, '.', '');
                //obtener iva
                if ($idTipoIva == "2") {
                    $iva = floatval($utilidad)*(floatval($porcentaje_iva)/100);
                } else {
                    $iva = floatval($sub_total_2)*(floatval($porcentaje_iva)/100);
                }
                //obtener precio Total
                // $precio_total=floatval($sub_total_2)+floatval($iva_sobre_utilidad)+floatval($iva);
                $precio_total=floatval($sub_total_2)+floatval($iva);
                $descuento=number_format($descuento, 0, '.', '');
                $sub_total=number_format($sub_total, 0, '.', '');
                $administracion=number_format($administracion, 0, '.', '');
                $imprevistos=number_format($imprevistos, 0, '.', '');
                $utilidad=number_format($utilidad, 0, '.', '');
                $sub_total_2=number_format($sub_total_2, 0, '.', '');
                $iva=number_format($iva, 0, '.', '');
                $precio_total=number_format($precio_total, 0, '.', '');
    
    
    
                //guardar registro
                $precioTotalContrato->porcentaje_descuento=$porcentaje_descuento;
                $precioTotalContrato->porcentaje_administracion=$porcentaje_administracion;
                $precioTotalContrato->porcentaje_imprevistos=$porcentaje_imprevistos;
                $precioTotalContrato->porcentaje_utilidad=$porcentaje_utilidad;
                $precioTotalContrato->porcentaje_iva_sobre_utilidad=$porcentaje_iva_sobre_utilidad;
                $precioTotalContrato->descuento=$descuento;
                $precioTotalContrato->sub_total=$sub_total;
                $precioTotalContrato->administracion=$administracion;
                $precioTotalContrato->imprevistos=$imprevistos;
                $precioTotalContrato->utilidad=$utilidad;
                $precioTotalContrato->sub_total_2=$sub_total_2;
                $precioTotalContrato->iva_sobre_utilidad=$iva_sobre_utilidad;
                $precioTotalContrato->precio_total=$precio_total;
                $precioTotalContrato->porcentaje_iva=$porcentaje_iva;
                $precioTotalContrato->iva=$iva;
                $precioTotalContrato->updated_at=$fechaTime;
                $precioTotalContrato->save();
            } else {
                $reg= new contratos_lines;
                $reg->idContrato=$idContrato;
                $reg->save();
                $registros = contratos_lines::where('idContrato', $idContrato)->where('estado', 1)->get();
                $valorsumado = $registros->sum('campo20');
                $precioTotalContrato = contratos_totales::where('idContrato', $idContrato)->first();
                //   //dd($precioTotalContrato);
                if ($precioTotalContrato != null) {
                    //datos
                    $subTotal=floatval($valorsumado);
                    // //dd($subTotal);
                    $precioTotalContrato->subTotal=$subTotal;
                    $porcentaje_descuento=$precioTotalContrato->porcentaje_descuento;
                    $porcentaje_administracion=$precioTotalContrato->porcentaje_administracion;
                    $porcentaje_imprevistos=$precioTotalContrato->porcentaje_imprevistos;
                    $porcentaje_utilidad= $precioTotalContrato->porcentaje_utilidad;
                    $porcentaje_iva_sobre_utilidad=$precioTotalContrato->porcentaje_iva_sobre_utilidad;
                    $porcentaje_iva=$precioTotalContrato->porcentaje_iva;
                    $porcentaje_iva=$precioTotalContrato->porcentaje_iva;
                    //obtener descuento
                    $descuento=floatval($subTotal)*(floatval($porcentaje_descuento)/100);
                    $descuento=number_format($descuento, 0, '.', '');
                    //obtener sub_total 1
                    $sub_total=floatval($subTotal)- floatval($descuento);
                    $sub_total=number_format($sub_total, 0, '.', '');
                    //obtener adminstrativo
                    $administracion=floatval($sub_total)*(floatval($porcentaje_administracion)/100);
                    $administracion=number_format($administracion, 0, '.', '');
                    //obtener imprevistos
                    $imprevistos=floatval($sub_total)*(floatval($porcentaje_imprevistos)/100);
                    $imprevistos=number_format($imprevistos, 0, '.', '');
                    //obtener utilidad
                    $utilidad=floatval($sub_total)*(floatval($porcentaje_utilidad)/100);
                    $utilidad=number_format($utilidad, 0, '.', '');
                    //obtener sub total 2
                    $sub_total_2=floatval($sub_total)+floatval($administracion)+floatval($imprevistos)+floatval($utilidad);
                    $sub_total_2=number_format($sub_total_2, 0, '.', '');
                    //obtener  iva sobre utilidad
                    $iva_sobre_utilidad=floatval($utilidad)*(floatval($porcentaje_iva_sobre_utilidad)/100);
                    $iva_sobre_utilidad=number_format($iva_sobre_utilidad, 0, '.', '');
                    //obtener  iva
                    $iva=floatval($sub_total_2)*(floatval($porcentaje_iva)/100);
                    $iva=number_format($iva, 0, '.', '');
                    //obtener precio Total
                    $precio_total=floatval($sub_total_2)+floatval($iva_sobre_utilidad)+floatval($iva);
                    $precio_total=number_format($precio_total, 0, '.', '');
                    //guardar registro
                    $precioTotalContrato->porcentaje_descuento=$porcentaje_descuento;
                    $precioTotalContrato->porcentaje_administracion=$porcentaje_administracion;
                    $precioTotalContrato->porcentaje_imprevistos=$porcentaje_imprevistos;
                    $precioTotalContrato->porcentaje_utilidad=$porcentaje_utilidad;
                    $precioTotalContrato->porcentaje_iva_sobre_utilidad=$porcentaje_iva_sobre_utilidad;
                    $precioTotalContrato->descuento=$descuento;
                    $precioTotalContrato->sub_total=$sub_total;
                    $precioTotalContrato->administracion=$administracion;
                    $precioTotalContrato->imprevistos=$imprevistos;
                    $precioTotalContrato->utilidad=$utilidad;
                    $precioTotalContrato->sub_total_2=$sub_total_2;
                    $precioTotalContrato->iva_sobre_utilidad=$iva_sobre_utilidad;
                    $precioTotalContrato->precio_total=$precio_total;
                    $precioTotalContrato->porcentaje_iva=$porcentaje_iva;
                    $precioTotalContrato->iva=$iva;
                    $precioTotalContrato->updated_at=$fechaTime;
                    $precioTotalContrato->save();
                }
            }
    
            $contrato = contratos::find($idContrato);
            if ($contrato) {
                $contrato -> updated_at = $fechaTime;
                $contrato -> save();
            }
            
            return true;

        } catch (\Throwable $th) {
            dd($th);
        }
    }
    function calcularPorcentaje($valor, $porcentaje) {
        // Asegurarse de que el porcentaje sea un valor entre 0 y 100
        if ($porcentaje < 0 ) {
            $porcentaje=0;
        }
        if ($porcentaje > 100) {
            $porcentaje=0;
        }
        // Calcular el porcentaje
        $resultado = (floatval($valor) * floatval($porcentaje)) / 100;
        return $resultado;
    }
    function CrearPostVenta() {
        $datos=json_decode($_POST['data']);
        try {
            $descripcion=$datos->descripcion;
            $cantidad=$datos->cantidad;
            $valor=$datos->valor;
            $idContrato=$datos->idContrato;
            $valorTotal=$datos->valorTotal;
            contratos_lines::create([
                'campo4'=>$descripcion,
                'campo13'=>'Cantidad',
                'campo14'=>$cantidad,
                'saldoCantidad' =>$cantidad,
                'campo17'=>'Precio unit.',
                'campo18'=>$valor,
                'precioUnitarioOriginal' => $valor,
                'campo19'=>'Precio total',
                'campo20'=>$valorTotal,
                'precioTotalOriginal' => $valorTotal,
                'idContrato'=>$idContrato,
                'idLinea' => 6
            ]);
            $this->asignarValoresTotalesContratos($idContrato);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó de manera correcta el registro","Tipo"=>"success"];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarCambiosContratacion() {

        $datos = json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        // //dd($datos);
        try {
            foreach ($datos as $item) {
                $productoContrato = contratos_lines::find($item->idItem);
                if ($productoContrato) {
                    $nuevoMovimiento = new kardex_contratos();
                    $nuevoMovimiento -> tipo_movimiento = 2;
                    $nuevoMovimiento -> saldo_inicial_m2 = $productoContrato -> saldoM2; //bien
                    $nuevoMovimiento -> saldo_inicial_cantidad = $productoContrato -> saldoCantidad; // bien
                    $nuevoMovimiento -> id_item_contrato = $item -> idItem;
                    $nuevoMovimiento -> estado = 1;

                    if ($item -> seleccionParcial && is_numeric($item -> cantidadItem)) {
                        $nuevoMovimiento -> salida_m2 = ((($productoContrato -> campo10 * $productoContrato -> campo12) / 1000000) * $item -> cantidadItem);
                        $nuevoMovimiento -> total_m2 = $nuevoMovimiento -> saldo_inicial_m2 - $nuevoMovimiento -> salida_m2;
                        $nuevoMovimiento -> salida_cantidad = $item -> cantidadItem;
                        $nuevoMovimiento -> total_cantidad = $nuevoMovimiento -> saldo_inicial_cantidad - $nuevoMovimiento -> salida_cantidad;
                        // Restar la cantidadItem al campo saldoCantidad
                        $productoContrato -> saldoCantidad -= $item -> cantidadItem;
                        $productoContrato -> saldoM2 -= ((($productoContrato -> campo10 * $productoContrato -> campo12) / 1000000) * $item -> cantidadItem);

                        $productoContrato -> campo14 -= $item -> cantidadItem; // Actualizar campo CANTIDAD (campo14)
                        $productoContrato -> campo16 = ((($productoContrato -> campo10 * $productoContrato -> campo12) / 1000000) * $productoContrato -> campo14); // Actualizar campo AREA (campo16)

                        $precio_unitario = $productoContrato -> campo18;
                        $productoContrato -> campo20 = $precio_unitario * $productoContrato -> campo14; // Actualizar campo PRECIO TOTAL (campo20)

                        $formato_cotizacion = $productoContrato -> formato_cotizacion;

                        if ($formato_cotizacion != 2) { // Aplica solo para cotizaciones diferentes a arketipo (Arketipo formato = 2)
                            $precio_m2 = $productoContrato -> campo20 / $productoContrato -> campo16;
                            $productoContrato -> campo22 = $precio_m2; // Actualizar campo PRECIO M2 (campo22)
                        }else {
                            $productoContrato -> campo22 = 0; // Actualizar campo PRECIO M2 (campo22)
                        }

                        $productoContrato->updated_at=$fechaTime;
                        $productoContrato -> save();

                        // Verificar si saldoCantidad es igual a 0
                        if ($productoContrato -> campo14 == 0) {
                            $productoContrato -> saldoM2 = 0;
                            $productoContrato -> estado = 0;
                            $productoContrato->updated_at=$fechaTime;
                            $productoContrato -> save();
                        }

                        // $tipo = "descontratacion";
                        // $id_item = $item->idItem;
                        // $id_item_cambio = null;
                        // $id_contrato = $item->idContrato;
                        $cantidad_descontratada = $item->cantidadItem;

                        // $this->CrearHistorialItem($tipo, $id_item, $id_item_cambio, $id_contrato, $cantidad_descontratada);

                    } elseif ($item -> seleccionTotal && !$item -> seleccionParcial) {
                        $nuevoMovimiento -> salida_m2 = $nuevoMovimiento -> saldo_inicial_m2;
                        $nuevoMovimiento -> total_m2 = 0;
                        $nuevoMovimiento -> salida_cantidad = $nuevoMovimiento -> saldo_inicial_cantidad;
                        $nuevoMovimiento -> total_cantidad = 0;
                        // Actualizar el campo estado a 0
                        $productoContrato -> estado = 0;
                        $productoContrato -> saldoCantidad = 0;
                        $productoContrato -> saldoM2 = 0;
                        
                        $cantidad_descontratada = $productoContrato -> campo14; // Cantidad total descontratada

                        $productoContrato -> campo14 = 0;
                        $productoContrato -> campo16 = 0;
                        $productoContrato -> campo20 = 0;
                        $productoContrato->updated_at=$fechaTime;
                        $productoContrato -> save();


                    }

                    $tipo = "descontratacion";
                    $id_item = $item->idItem;
                    $id_item_cambio = null;
                    $id_contrato = $item->idContrato;

                    $this->CrearHistorialItem($tipo, $id_item, $id_item_cambio, $id_contrato, $cantidad_descontratada);


                    $nuevoMovimiento -> id_contrato = $item -> idContrato;
                    $nuevoMovimiento -> save();

                    $this->ActualizarValoresTotalesTiempoReal($item -> idContrato);
                }
            }


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó de manera correcta el registro","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function GuardarNuevaCotizacion(Request $request) {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone); 
        $fechaTime = date("Y-m-d H:i:s"); 
        try {
            if ($request->hasFile('fileDato')) {
                $string = $request->data;
                $datos = json_decode($string);
                $idContrato= $datos->id;
                $antiguosProductos = contratos_lines::where('idContrato', $idContrato)->where('estado', 1)->get();

                if (isset($datos->opcion)) {
                    $opcion = $datos->opcion;
                    if ($opcion == 'reemplazar') {
                        DB::table('contratos_lines')->where('idContrato', $idContrato)->delete();
                        DB::table('contratos_adjuntos')->where('idContrato', $idContrato)->where('tipo_documento', '0')->delete();
                    }else {
                        $opcion ="no";
                    };
                }else { 
                    $opcion ="no";
                }
                $linea= $datos->linea;
                //Guardar Excel a los adjuntos del contrato
                $host = $request->getHost();
                $hostWithProtocol = $request->getSchemeAndHttpHost();
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                // //dd($nombreCompletoArchvio);
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');
                // //dd($file);
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos/'.$idContrato.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$idContrato.'/';
                $IdUsuarioCrea = Auth::user()->id;
                $fecha = date("Y-m-d");
                $registroAdjuntoContrato=contratos_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idContrato'=>$idContrato,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipo_documento'=> 0,
                    'idUsuarioCrea'=>$IdUsuarioCrea,
                    'fechaCrea'=>$fecha,
                    'origen' => 1
                ]);
                $id_contratos_adjuntos=$registroAdjuntoContrato->id;
                //fin Guardar Excel
                // if (property_exists($datos, 'opcion')) {
                // }
                if ($linea==2 || $linea==6) {
                        // dd('llega x');
                    $rutaCarpeta = public_path('ruta');
                    // dd($rutaCarpeta);
                    if (!is_dir($rutaCarpeta)) {
                            // Definir la ruta de la carpeta
                                $rutaCarpeta = public_path('ruta');
                        // Verificar si la carpeta no existe y crearla si es necesario
                        if (!File::isDirectory($rutaCarpeta)) {
                                    File::makeDirectory($rutaCarpeta, 0777, true, true);
                        }
                    }
                    // Obtener el archivo enviado
                    $file = request()->file('fileDato');
                    // Definir la ruta y el nombre de archivo
                    $rutaArchivo = public_path('ruta/archivo.xlsx');
                    // Verificar si el archivo existe y eliminarlo
                    if (file_exists($rutaArchivo)) {
                        unlink($rutaArchivo);
                    }

                    $opcion = "nueva"; // para indicar que es una nueva cotizacion 

                    Excel::import(new ArketiposImport($idContrato,$opcion,$id_contratos_adjuntos),request()->file('fileDato'));
                     //asignar valores originales
                    $registrosProductos=DB::table('contratos_lines')
                                        ->select('id')
                                        ->where('idContrato','=',$idContrato)
                                        ->whereNull('cantidadOriginal')
                                        ->where('estado',1)
                                        ->get();
                    if (count($registrosProductos) > 0) {
                        foreach ($registrosProductos as $key ) {
                            $reg=contratos_lines::find($key->id);
                            $cantidad=$reg->campo14;
                            $area=$reg->campo16;
                            $precioUnitario=$reg->campo18;
                            $preciototal=$reg->campo20;
                            $preciom2=$reg->campo22;
                            $reg->cantidadOriginal=$cantidad;
                            $reg->areaOriginal=$area;
                            $reg->precioUnitarioOriginal=$precioUnitario;
                            $reg->precioTotalOriginal=$preciototal;
                            $reg->preciom2Original=$preciom2;
                            $reg->updated_at=$fechaTime;
                            $reg->save();
                        }
                    }
                    if ( isset($datos->beneficios_tributarios)) {
                        if ($datos->beneficios_tributarios==true) {
                        $tieneBeneficio=$datos->beneficios_tributarios;
                        $tipoBeneficio=$datos->tipo_beneficio;
                        $porcentajeBeneficio=$datos->porcentaje;
                        if ($tieneBeneficio==true && $porcentajeBeneficio!="" ) {
                            ///este codigo es para actualizar el procentaje si envian un campo tributario
                            // $porcentajetributario=0;
                            if ($porcentajeBeneficio!="" && $porcentajeBeneficio!=null ) {
                                $registrosParaCambioTributario=DB::table('contratos_lines')
                                                            ->select('id')
                                                            ->where('idContrato','=',$idContrato)
                                                            ->where('estado',1)
                                                            ->get();
                                if (count($registrosParaCambioTributario) > 0) {
                                    foreach ($registrosParaCambioTributario as $key ) {
                                        $idBuscar=$key->id;
                                        $sqrow=contratos_lines::find($idBuscar);
                                        $valor =$sqrow->precioUnitarioOriginal;
                                        $campo14 =$sqrow->cantidadOriginal;
                                        $campo16 =$sqrow->areaOriginal;
                                        if ($campo16 == 0 || $campo16 == null) {
                                            $campo16 = 1;
                                        }; 
                                        $campo18=  round($this->calcularPorcentaje($valor,$porcentajeBeneficio));
                                        $sqrow->campo18=round($campo18);
                                        $campo20=$campo18*floatval($campo14);
                                        $sqrow->campo20=$campo20;
                                        $sqrow->campo22=round($campo20/floatval($campo16));
                                        $sqrow->updated_at=$fechaTime;
                                        $sqrow->save();
                                    }
                                }
                            }
                            //aqui tenermina el codigo tributario
                        }
                        }
                    }

                    DB::table('contratos_lines')
                    ->where('idAdjuntoCotizacion', $id_contratos_adjuntos)
                    ->where('estado',1)
                    ->update(['formato_cotizacion' => 2]);
                } else {

                    $opcion = "nueva"; // para indicar que es una nueva cotizacion
                    
                    Excel::import(new ProductosImport($idContrato,$linea,$opcion,$id_contratos_adjuntos),request()->file('fileDato'));
                    //asignar valores originales
                    $registrosProductos=DB::table('contratos_lines')
                                    ->select('id')
                                    ->where('idContrato','=',$idContrato)
                                    ->whereNull('cantidadOriginal')
                                    ->where('estado',1)
                                    ->get();
                    // //dd($registrosProductos);
                    if (count($registrosProductos) > 0) {
                        foreach ($registrosProductos as $key ) {
                            $reg=contratos_lines::find($key->id);
                            $cantidad=$reg->campo14;
                            $area=$reg->campo16;
                            $precioUnitario=$reg->campo18;
                            $preciototal=$reg->campo20;
                            $preciom2=$reg->campo22;
                            $reg->cantidadOriginal=$cantidad;
                            $reg->areaOriginal=$area;
                            $reg->precioUnitarioOriginal=$precioUnitario;
                            $reg->precioTotalOriginal=$preciototal;
                            $reg->preciom2Original=$preciom2;
                            $reg->updated_at=$fechaTime;
                            $reg->save();
                        }
                    }
                    if ( isset($datos->beneficios_tributarios)) {
                        if ($datos->beneficios_tributarios==true) {
                            $tieneBeneficio=$datos->beneficios_tributarios;
                            $tipoBeneficio=$datos->tipo_beneficio;
                            $porcentajeBeneficio=$datos->porcentaje;
                            if ($tieneBeneficio==true && $porcentajeBeneficio!="" ) {
                                ///este codigo es para actualizar el procentaje si envian un campo tributario
                                // $porcentajetributario=0;
                                if ($porcentajeBeneficio!="" && $porcentajeBeneficio!=null ) {
                                    $registrosParaCambioTributario=DB::table('contratos_lines')
                                                                ->select('id')
                                                                ->where('idContrato','=',$idContrato)       
                                                                ->where('estado',1)                                               
                                                                ->get();
                                    if (count($registrosParaCambioTributario) > 0) {
                                        foreach ($registrosParaCambioTributario as $key ) {
                                            $idBuscar=$key->id;
                                            $sqrow=contratos_lines::find($idBuscar);
                                            $valor =$sqrow->precioUnitarioOriginal;
                                            $campo14 =$sqrow->cantidadOriginal;
                                            $campo16 =$sqrow->areaOriginal;
                                            if ($campo16 == 0 || $campo16 == null) {
                                                $campo16 = 1;
                                            }; 
                                            $campo18=  round($this->calcularPorcentaje($valor,$porcentajeBeneficio));                                                 
                                            $sqrow->campo18=round($campo18);
                                            $campo20=$campo18*floatval($campo14);                                                 
                                            $sqrow->campo20=$campo20;
                                            $sqrow->campo22=round($campo20/floatval($campo16));   
                                            $sqrow->updated_at=$fechaTime;                                             
                                            $sqrow->save();                              
                                        }
                                    }
                                }
                                //aqui tenermina el codigo tributario
                            }
                        }
                    }
                    //  $id_contratos_adjuntos
                        $contador=DB::table('contratos_lines')
                                ->where('idContrato','=',$idContrato)
                                ->where('estado',1)
                                ->count();
                        // //dd($contador);
                        if ($contador == 0) {
                            $directorio = 'documentos/';
                            $archivoAEliminar = $directorio . $compPic1;
                            // Verifica si el archivo existe en el directorio antes de intentar eliminarlo
                            if (Storage::exists($archivoAEliminar)) {
                                // Elimina el archivo
                                Storage::delete($archivoAEliminar);
                            } else {
                                // //dd("El archivo no existe ".$archivoAEliminar);
                            }
                            $reg=contratos_adjuntos::find($id_contratos_adjuntos);
                            $reg->delete();                            
                        }
                        DB::table('contratos_lines')
                        ->where('idAdjuntoCotizacion', $id_contratos_adjuntos)
                        ->update(['formato_cotizacion' => 1]);

                        DB::table('contratos_lines')
                            ->where('idAdjuntoCotizacion', $id_contratos_adjuntos)
                            ->where(function ($query) {
                                $query->where('campo4', 'like', '%SVELTE50%')
                                    ->orWhere('campo4', 'like', '%CW50%')
                                    ->orWhere('campo4', 'like', '%UNITIZ_3PLUS%')
                                    ->orWhere('campo4', 'like', '%UNITIZ_6%')
                                    ->orWhere('campo4', 'like', '%BARANDAS%')
                                    ->orWhere('campo4', 'like', '%PASAMANO%');
                            })
                            ->update([
                                'radicacion_metro_cuadrado' => 1,
                                'tipo_estructura' => DB::raw("CASE 
                                                                WHEN campo4 LIKE '%UNITIZ_6%' OR campo4 LIKE '%UNITIZ_3PLUS%' OR campo4 LIKE '%CW50%' OR campo4 LIKE '%SVELTE50%' THEN 1 
                                                                WHEN campo4 LIKE '%BARANDAS%' OR campo4 LIKE '%PASAMANO%' THEN 
                                                                    CASE 
                                                                        WHEN campo4 LIKE '%SVELTE50%' OR campo4 LIKE '%CW50%' OR campo4 LIKE '%UNITIZ_3PLUS%' OR campo4 LIKE '%UNITIZ_6%' THEN 1
                                                                        ELSE 2 
                                                                    END
                                                                ELSE tipo_estructura 
                                                            END")
                            ]);
                }
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargó el archivo de manera correcta","Tipo"=>"success"];
            }
            if ($request->hasFile('file')) {
                $string = $request->data;
                $datos = json_decode($string);
                $idContrato= $datos->id;
                $linea= $datos->linea;
                // //dd($idContrato);
                if ($linea==2 || $linea==6) {
                    Excel::import(new ArketiposImport($idContrato),request()->file('file'));
                }else {
                    Excel::import(new ProductosImport($idContrato,$linea),request()->file('file'));
                }
                $mensaje =response()->json(['success' => true]);
            }
            $nuevosProductos = contratos_lines::where('idAdjuntoCotizacion', $id_contratos_adjuntos)->get();
            $this->ActualizarValoresTotalesTiempoReal($idContrato);

            // $idAdjuntoCotizacionInicial = contratos_adjuntos::where('idContrato', $idContrato)->where('tipo_documento', 0)->first()->id;
            // $costoDirectoCotizacionInicial = contratos_lines::where('idAdjuntoCotizacion', $idAdjuntoCotizacionInicial)->where('estado', 1)->sum('campo20');

            // $idsAdjuntosCotizacionesNuevas = contratos_adjuntos::where('idContrato', $idContrato)->where('tipo_documento', 0)->where('origen', 1)->pluck('id');

            // $costoDirectoCotizacionesNuevas = contratos_lines::whereIn('idAdjuntoCotizacion', $idsAdjuntosCotizacionesNuevas)->where('estado', 1)->sum('campo20');

            // // Verificar que el costo directo de la nueva cotización no supere el 10% del costo directo de la cotización inicial
            // if ($costoDirectoCotizacionesNuevas > $costoDirectoCotizacionInicial * 0.1) {
            //     $superaCostoDirecto = true;
            // }else {
            //     $superaCostoDirecto = false;
            // }

            $costoDirectoCotizacionInicial = contratos_lines::where('idContrato', $idContrato)->where('is_cotizacion_inicial', 1)->where('estado', 1)->sum('campo20');
            $costoDirectoCotizacionesNuevas = contratos_lines::where('idContrato', $idContrato)->where('is_cotizacion_inicial', '!=', 1)->where('estado', 1)->sum('campo20');

            if ($costoDirectoCotizacionesNuevas > $costoDirectoCotizacionInicial * 0.1) {
                $superaCostoDirecto = true;
            }else {
                $superaCostoDirecto = false;
            }

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se cargó el archivo de manera correcta",
                "Tipo"=>"success", 
                "idAdjunto" => $id_contratos_adjuntos, 
                "nuevosProductos" => $nuevosProductos, 
                "antiguosProductos" => $antiguosProductos,
                "superaCostoDirecto" => $superaCostoDirecto
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Algo salio mal contactese con el administrador del sistema",
                "Tipo"=>"error"
            ];

            dd($th); 
        }
        return json_encode($mensaje);
    }

    public function GuardarNuevaCotizacionApu(Request $request) {
        try {
            if ($request->hasFile('fileDato')) {
                $string = $request->data;
                $datos = json_decode($string);
                $idContrato=$datos->id;
                $formato_cotizacion=$datos->formato_cotizacion;
                $host = $request->getHost();
                $hostWithProtocol = $request->getSchemeAndHttpHost();
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                // //dd($nombreCompletoArchvio);
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');                
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos/'.$idContrato.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$idContrato.'/';
                $IdUsuarioCrea = Auth::user()->id;
                $fecha = date("Y-m-d");

                $antiguosProductos = contratos_lines::where('idContrato', $idContrato)->where('estado', 1)->get();
                if (isset($datos->opcion)) {
                    $opcion = $datos->opcion;
                    // //dd($opcion);
                    if ($opcion == 'reemplazar') {
                        DB::table('contratos_lines')->where('idContrato', $idContrato)->delete();
                        DB::table('contratos_adjuntos')->where('idContrato', $idContrato)->where('tipo_documento', '0')->delete();
                    }else {
                        $opcion ="no";
                    };
                }else {
                    $opcion ="no";
                }
                $registroAdjuntoContrato=contratos_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idContrato'=>$idContrato,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipo_documento'=>0,
                    'idUsuarioCrea'=>$IdUsuarioCrea,
                    'fechaCrea'=>$fecha,
                    'origen' => 1
                ]);
                // dd($registroAdjuntoContrato);
                $linea=$datos->idLinea;
                $opcion = "nueva";
                $id_contratos_adjuntos= $registroAdjuntoContrato->id;
                Excel::import(new ProductosApuImport($idContrato,$linea,$opcion,$id_contratos_adjuntos),request()->file('fileDato'));
                if (session()->has('tiene_formula')) {
                    // La variable de sesión 'variable' existe
                    // Realiza las acciones que necesites
                    $tiene_formula = request()->session()->get('tiene_formula');
                    $ItemswithFormula= request()->session()->get('ItemswithFormula');
                    // Eliminar la variable de sesión 'variable'
                    $request->session()->forget('tiene_formula');
                    $request->session()->forget('ItemswithFormula');
                    $deleted=DB::table('contratos_lines')
                    ->where('idContrato', '=', $idContrato)
                    ->whereBetween('created_at', [
                        Carbon::now()->subMinutes(5),
                        Carbon::now()
                    ])
                    ->delete();
                    $registrosActualizar = DB::table('contratos_lines')->where('idContrato', $idContrato)->select('campo20')->get();
                    $valorsumado = $registrosActualizar->sum('campo20');
                    // $registroTotal=contratos_totales::where('idContrato', $idContrato);
                    // $registroTotal->subTotal= $valorsumado;
                    // $registroTotal->precio_total= $valorsumado;
                    // $registroTotal->save();
                    $registroTotal = contratos_totales::where('idContrato', $idContrato)->first();
                    // Verifica si se encontró el registro antes de intentar guardarlo
                    if ($registroTotal) {
                        $registroTotal->subTotal = $valorsumado;
                        $registroTotal->precio_total = $valorsumado;
                        $registroTotal->sub_total = 0;
                        $registroTotal->sub_total_2 = 0;
                        $registroTotal->save();
                    }
                    $mensaje = ["Titulo"=>"Información","Respuesta"=>strval($ItemswithFormula),"Tipo"=>"info"];
                    return json_encode($mensaje);
                }

                DB::table('contratos_lines')
                ->where('idAdjuntoCotizacion', $id_contratos_adjuntos)
                ->update(['formato_cotizacion' => 3]);

                $nuevosProductos = contratos_lines::where('idAdjuntoCotizacion', $id_contratos_adjuntos)->get();

                $this->ActualizarValoresTotalesTiempoReal($idContrato);

                // $idAdjuntoCotizacionInicial = contratos_adjuntos::where('idContrato', $idContrato)->where('tipo_documento', 0)->first()->id;
                // $costoDirectoCotizacionInicial = contratos_lines::where('idAdjuntoCotizacion', $idAdjuntoCotizacionInicial)->where('estado', 1)->sum('campo20');

                // $idsAdjuntosCotizacionesNuevas = contratos_adjuntos::where('idContrato', $idContrato)->where('tipo_documento', 0)->where('origen', 1)->pluck('id');

                // $costoDirectoCotizacionesNuevas = contratos_lines::whereIn('idAdjuntoCotizacion', $idsAdjuntosCotizacionesNuevas)->where('estado', 1)->sum('campo20');

                // // Verificar que el costo directo de la nueva cotización no supere el 10% del costo directo de la cotización inicial
                // if ($costoDirectoCotizacionesNuevas > $costoDirectoCotizacionInicial * 0.1) {
                //     $superaCostoDirecto = true;
                // }else {
                //     $superaCostoDirecto = false;
                // }

                $costoDirectoCotizacionInicial = contratos_lines::where('idContrato', $idContrato)->where('is_cotizacion_inicial', 1)->where('estado', 1)->sum('campo20');
                $costoDirectoCotizacionesNuevas = contratos_lines::where('idContrato', $idContrato)->where('is_cotizacion_inicial', '!=', 1)->where('estado', 1)->sum('campo20');

                if ($costoDirectoCotizacionesNuevas > $costoDirectoCotizacionInicial * 0.1) {
                    $superaCostoDirecto = true;
                }else {
                    $superaCostoDirecto = false;
                }

                // $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se genero la consulta con éxito","Tipo"=>"success"];
                $mensaje = [
                    "Titulo"=>"Éxito",
                    "Respuesta"=>"Se cargó el archivo de manera correcta",
                    "Tipo"=>"success", 
                    "idAdjunto" => $id_contratos_adjuntos, 
                    "nuevosProductos" => $nuevosProductos, 
                    "antiguosProductos" => $antiguosProductos,
                    "superaCostoDirecto" => $superaCostoDirecto
                ];
            }else{
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Seleccione archivo para continuar","Tipo"=>"info"];
            }
        } catch (\Throwable $th) {
               dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            //throw $th;
        }
        return json_encode($mensaje);
    }

    public function FinalizarCambiosItems(){
        $datos = json_decode($_POST['data']);
        $idContrato = $datos->idContrato;
        $adicionales = $datos->adicionales;
        $cambios = $datos->cambios;
        $fechaTime = date("Y-m-d H:i:s");
        try {
            foreach ($adicionales as $item) {
                $kardexContrato = new kardex_contratos();
                $kardexContrato -> descripcion = json_encode($item); // Convierte el objeto en una cadena JSON
                $kardexContrato -> tipo_movimiento = 4;
                $kardexContrato -> id_contrato = $idContrato;
                $kardexContrato -> estado = 1;
                $kardexContrato->save();

                $this->CrearHistorialItem('adicional', $item, null, $idContrato, null);

            }
            foreach ($cambios as $cambio){
                $nuevoMovimiento = new kardex_contratos();
                $nuevoMovimiento -> tipo_movimiento = 3;
                $nuevoMovimiento -> id_contrato = $idContrato;
                $nuevoMovimiento -> descripcion = $cambio -> itemEntrada . ' - ' . $cambio -> itemSalida;
                $nuevoMovimiento -> estado = 1;
                $nuevoMovimiento -> save();

                $this->CrearHistorialItem('adicional', $cambio->itemEntrada, null, $idContrato, null);

                $productoEliminado = contratos_lines::find($cambio -> itemSalida);
                $productoEliminado -> estado = 0;
                $productoEliminado -> saldoM2 = 0;
                $productoEliminado -> saldoCantidad = 0;
                $productoEliminado->updated_at=$fechaTime;

                $cantidad_descontratada = $productoEliminado->campo14;

                $productoEliminado->campo14 = 0;
                $productoEliminado->campo16 = 0;
                $productoEliminado->campo20 = 0;
                $productoEliminado -> save();

                $this->CrearHistorialItem('descontratacion', $cambio->itemSalida, $cambio->itemEntrada, $idContrato, $cantidad_descontratada);
                

                // si el producto cambiado (eliminado) es de la cotizacion inicial del contrato, reemplazar el nuevo como si fuera inicial tambien.
                if ($productoEliminado -> is_cotizacion_inicial == 1) {
                    $productoAgregado = contratos_lines::find($cambio -> itemEntrada);
                    $productoAgregado -> is_cotizacion_inicial = 1;
                    $productoAgregado->updated_at=$fechaTime;
                    $productoAgregado -> save();
                }
            }

            $registrosActualizar = DB::table('contratos_lines')->where('idContrato', $idContrato)->where('estado',1)->select('campo20')->get();
            $valorsumado = $registrosActualizar->sum('campo20');

            $registroTotal = contratos_totales::where('idContrato', $idContrato)->first();
            // Verifica si se encontró el registro antes de intentar guardarlo
            if ($registroTotal) {
                $registroTotal->subTotal = $valorsumado;
                $registroTotal->precio_total = $valorsumado;
                $registroTotal->sub_total = 0;
                $registroTotal->sub_total_2 = 0;
                $registroTotal->save();
            }

            $this->ActualizarValoresTotalesTiempoReal($idContrato);

            //array correo por modificacion del contracto
            $destinatariosArray = [];

            $destinatariosArray = DB::table('users')
                ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
                ->leftJoin('roles', 'role_user.role_id', '=', 'roles.id')
                ->whereIn('roles.id', [17, 4, 19])
                ->distinct()
                ->pluck('users.email')
                ->toArray();

            // Paso 2: Obtener el correo electrónico del usuario que creó el contrato específico
            $correoCreadorContrato = DB::table('contratos')
                ->join('users', 'contratos.idUsuarioCrea', '=', 'users.id')
                ->where('contratos.id', $idContrato)
                ->pluck('users.email')
                ->first();

            // Agregar el correo del creador del contrato al mismo array
            if ($correoCreadorContrato) {
                $destinatariosArray[] = $correoCreadorContrato;
            }

            $nombreObra = DB::table('obras')
                        ->where('id', $datos->idObra)
                        ->value('nombre');

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se genero la consulta con éxito","Tipo"=>"success", "destinatariosArray" => $destinatariosArray, "nombreObra" => $nombreObra];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "destinatariosArray" => $destinatariosArray, "nombreObra" => $nombreObra];
            // dd($th);
        }
        return json_encode($mensaje);
    }


    public function CrearHistorialItem($tipo, $id_item, $id_item_cambio, $id_contrato, $cantidad_descontratada = null) {
        /* 
        Esta función crea un historial de cambios para un item en un contrato.
            Parámetros:
            - $tipo: Tipo de cambio ('adicional', 'descontratacion', etc.)
            - $id_item: ID del item que se está modificando o agregando.
            - $id_item_cambio: ID del item que se está reemplazando (si aplica).
            - $id_contrato: ID del contrato al que pertenece el item.
            - $cantidad_descontratada: Cantidad descontratada (opcional, solo para descontrataciones).
        */

        try {

            $producto = contratos_lines::find($id_item);
            $formato_cotizacion = $producto->formato_cotizacion;

            // Verifica si el producto adicional es de tipo FP-PRO o APU
            if ($formato_cotizacion == 1 || $formato_cotizacion == 3) {
                $json_item = [
                    "Item" => $producto->campo2,
                    "Serie" => $producto->campo4,
                    "Tipo" => $producto->campo6 ,
                    "Ubicacion" => $producto->campo8 ,
                    "L" => $producto->campo10 ,
                    "H" => $producto->campo12 ,
                    "Cantidad" => $producto->campo14 ,
                    "Area m2" => $producto->campo16 ,
                    "Precio unit." => $producto->campo18 ,
                    "precio total" => $producto->campo20 ,
                    "Precio m2" => $producto->campo22 ,
                    "Vidrio" => $producto->campo24,
                    "Color" => $producto->color,
                ];
            }
            elseif ($formato_cotizacion == 2) {
                // Verifica si el producto adicional es de tipo ARKETIPO
                $json_item = [
                    'tipo' => 'arketipo',
                    'item' => $producto->campo2,
                    'descripcion' => $producto->campo4,
                    'codigo' => $producto->campo6,
                    'cantidad' => $producto->campo14,
                    'precio_total' => $producto->campo20,
                ];
            }

            // Determinar el signo según el tipo original
            $signo = ($tipo === 'adicional') ? '+' : (($tipo === 'descontratacion') ? '-' : '');

            if ($tipo == 'adicional') {
                $tipo = 3; // 3 = adicional
                $cantidad_descripcion = $producto->campo14;

                $descripcion = $signo . $cantidad_descripcion; // Descripción del cambio

            }elseif ($tipo == 'descontratacion') {
                $tipo = 2; // 2 = descontratacion
                $cantidad_descripcion = $cantidad_descontratada; // Cantidad descontratada
                
                $descripcion = $signo . $cantidad_descripcion; // Descripción del cambio

            }elseif ($tipo == 'cambio_color') {
                $tipo = 5; // 5 = cambio de color
                $descripcion = 'Color: ' . $producto->color; // Descripción del cambio
            }

            // Guardar el registro en la tabla contratos_lines_historial
            $registro_historial = new contratos_lines_historial();
            $registro_historial->id_contrato = $id_contrato;
            $registro_historial->id_contrato_line = $producto->id;
            $registro_historial->id_contrato_line_cambio = $id_item_cambio;
            $registro_historial->tipo =  $tipo;
            $registro_historial->json = json_encode($json_item);
            $registro_historial->descripcion = $descripcion;
            $registro_historial->estado = 1;
            $registro_historial->id_usuario_crea = Auth()->id();
            $registro_historial->created_at = date('Y-m-d H:i:s');
            $registro_historial->id_usuario_modifica = Auth()->id();
            $registro_historial->updated_at = date('Y-m-d H:i:s');
            $registro_historial->cantidad = $producto->campo14;
            $registro_historial->area = $producto->campo16;
            $registro_historial->precio_total = $producto->campo20;
            $registro_historial->color = $producto->color;
            $registro_historial->save();
            // ------

            Log::info('Historial de item creado exitosamente', [
                'tipo' => $tipo,
                'id_item' => $id_item,
                'id_contrato' => $id_contrato,
                'json_item' => $json_item
            ]);

            return true;

        } catch (\Throwable $th) {
            Log::error('Error al crear historial de item: ' . $th->getMessage());

            return false;
        }
    }


    public function CancelarCambiosItems() {
        $datos = json_decode($_POST['data']);
        try {
            $productosEliminar = contratos_lines::where('idAdjuntoCotizacion', $datos -> idAdjunto)->get();
            foreach ($productosEliminar as $producto) {
                $producto->delete();
            }

            $idContrato = $productosEliminar[0] -> idContrato;

            // $registrosActualizar = DB::table('contratos_lines')->where('idContrato', $idContrato)->where('estado',1)->select('campo20')->get();
            // $valorsumado = $registrosActualizar->sum('campo20');
        
            // $registroTotal = contratos_totales::where('idContrato', $idContrato)->first();
            // // Verifica si se encontró el registro antes de intentar guardarlo
            // if ($registroTotal) {
            //     $registroTotal->subTotal = $valorsumado;
            //     $registroTotal->precio_total = $valorsumado;
            //     $registroTotal->sub_total = 0;
            //     $registroTotal->sub_total_2 = 0;
            //     $registroTotal->save();
            // }

            $this->ActualizarValoresTotalesTiempoReal($idContrato);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cancelaron los cambios de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }
    public function miMetodo($parametro, $parametro2)
    {
        return 'El valor recibido es: ' . $parametro . " - " . $parametro2;
    }
    public function aprobarCambios(){
        return view('contratos.aprobacionCliente');
    }
    public function ImportarProductosApu(Request $request) {
        try {
            if ($request->hasFile('fileDato')) {
                $string = $request->data;
                $datos = json_decode($string);
                $idContrato=$datos->id;
                $formato_cotizacion=$datos->formato_cotizacion;
                $host = $request->getHost();
                $hostWithProtocol = $request->getSchemeAndHttpHost();
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                // //dd($nombreCompletoArchvio);
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');                
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos/'.$idContrato.'/', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/documentos/'.$idContrato.'/';
                $IdUsuarioCrea = Auth::user()->id;
                $fecha = date("Y-m-d");
                if (isset($datos->opcion)) {
                    $opcion = $datos->opcion;
                    // //dd($opcion);
                    if ($opcion == 'reemplazar') {
                        DB::table('contratos_lines')->where('idContrato', $idContrato)->delete();
                        DB::table('contratos_adjuntos')->where('idContrato', $idContrato)->where('tipo_documento', '0')->delete();
                    }else {
                        $opcion ="no";
                    };
                }else {
                    $opcion ="no";
                }
                $registroAdjuntoContrato=contratos_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>strtolower($extension),
                    'idContrato'=>$idContrato,
                    'tamanomb'=>round($tamañoEnMegas, 2),
                    'tipo_documento'=>0,
                    'idUsuarioCrea'=>$IdUsuarioCrea,
                    'fechaCrea'=>$fecha
                ]);
                // dd($registroAdjuntoContrato);
                $linea=$datos->idLinea;
                $opcion=0;
                $id_contratos_adjuntos= $registroAdjuntoContrato->id;
                Excel::import(new ProductosApuImport($idContrato,$linea,$opcion,$id_contratos_adjuntos),request()->file('fileDato'));
                if (session()->has('tiene_formula')) {
                    // La variable de sesión 'variable' existe
                    // Realiza las acciones que necesites
                    $tiene_formula = request()->session()->get('tiene_formula');
                    $ItemswithFormula= request()->session()->get('ItemswithFormula');
                    // Eliminar la variable de sesión 'variable'
                    $request->session()->forget('tiene_formula');
                    $request->session()->forget('ItemswithFormula');
                    $deleted=DB::table('contratos_lines')
                    ->where('idContrato', '=', $idContrato)
                    ->whereBetween('created_at', [
                        Carbon::now()->subMinutes(5),
                        Carbon::now()
                    ])
                    ->delete();
                    $registrosActualizar = DB::table('contratos_lines')->where('idContrato', $idContrato)->select('campo20')->get();
                    $valorsumado = $registrosActualizar->sum('campo20');
                    // $registroTotal=contratos_totales::where('idContrato', $idContrato);
                    // $registroTotal->subTotal= $valorsumado;
                    // $registroTotal->precio_total= $valorsumado;
                    // $registroTotal->save();
                    $registroTotal = contratos_totales::where('idContrato', $idContrato)->first();
                    // Verifica si se encontró el registro antes de intentar guardarlo
                    if ($registroTotal) {
                        $registroTotal->subTotal = $valorsumado;
                        $registroTotal->precio_total = $valorsumado;
                        $registroTotal->sub_total = 0;
                        $registroTotal->sub_total_2 = 0;
                        $registroTotal->save();
                    }
                    $mensaje = ["Titulo"=>"Información","Respuesta"=>strval($ItemswithFormula),"Tipo"=>"info"];
                    return json_encode($mensaje);
                }

                DB::table('contratos_lines')
                    ->where('idContrato', $idContrato)
                    ->update([
                        'formato_cotizacion' => $formato_cotizacion,
                        'is_cotizacion_inicial' => 1
                    ]);


                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se genero la consulta con éxito","Tipo"=>"success"];
            }else{
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Seleccione archivo para continuar","Tipo"=>"info"];
            }
        } catch (\Throwable $th) {
               dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            //throw $th;
        }
        return json_encode($mensaje); 
    }
    public function getCorreosCompras() {
        $arrayCorreos=[];
        try {
            $correos=DB::table('users')
                    ->selectRaw('users.email')
                    ->join('role_user', 'role_user.user_id', '=', 'users.id')
                    ->join('roles', 'role_user.role_id', '=', 'roles.id')
                    ->where('roles.id','=',19)
                    ->get();
            if (count($correos) > 0) {
                for ($i=0; $i < count($correos) ; $i++) { 
                    array_push($arrayCorreos,$correos[$i]->email);
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se genero la consulta con éxito","Tipo"=>"success","arrayCorreosRoleCompras"=>$arrayCorreos];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error","arrayCorreosRoleCompras"=>$arrayCorreos];
        }
        return json_encode($mensaje);
    }
    public function getInformacionContrato(){
        $datos=json_decode($_POST['data']);
        $contrato="";
        $contratoInformacion="";
        try {
            $contrato=contratos::find($datos -> id);
            $contratoInformacion=DB::table('contratos')
                    ->selectRaw('contratos.*,terceros.nombres as cliente,
                        obras.nombre as nombreObra,
                        municipios.municipio,
                        departamentos.departamento,
                        lineas.descripcion as nombreLinea,
                        terceros.razon_social as razonSocial')
                    ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                    ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                    ->leftJoin('lineas', 'lineas.id', '=', 'contratos.idLinea')
                    ->leftJoin('municipios', 'municipios.id_municipio', '=', 'contratos.idMunicipio')
                    ->leftJoin('departamentos', 'departamentos.id_departamento', '=', 'municipios.departamento_id')
                    ->where('contratos.id','=',$datos->id)
                    ->first();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","contrato"=>$contrato,"contratoInformacion"=>$contratoInformacion];
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error","contrato"=>$contrato,"contratoInformacion"=>$contratoInformacion];
            // //dd($e);
        }
        return json_encode($mensaje);
    }
    function getValorBase(Request $request,$idContrato) {
        $registros = DB::table('contratos_lines')->where('idContrato', $idContrato)->select('campo20')->get();
        $valorsumadoporregistro=0;
        $contador=0;
        foreach ($registros as $key ) {
            # code...
            $valorsumadoporregistro=$valorsumadoporregistro+floatval($key->campo20);
            $contador++;
        }
        $valorsumado = $registros->sum('campo20');
        $mensaje = ["items"=>$registros,"valorsumado"=>$valorsumado,"valorsumadoporregistro"=> $valorsumadoporregistro,"contadorRegistro"=>$contador];
        dd($mensaje);
    }
    function ColocarValorBaseContratos(Request $request) {
        $registrosContratosTotales = DB::table('contratos_totales')->select('idContrato')->where('subTotal','<', 0)->get();
        //  dd($registrosContratosTotales);
        foreach ($registrosContratosTotales as $key ) {
            $reg=contratos_totales::where('idContrato',$key->idContrato)->first();;
            $registrosLines = DB::table('contratos_lines')->where('idContrato', $key->idContrato)->select('campo20')->get();
            if ($registrosLines) {
                # code...
                $valorsumado = $registrosLines->sum('campo20');
                $reg->precio_total =$valorsumado;
                $reg->subTotal = $valorsumado;
                $reg->save();
            }
        }
        return 'ok';
    }
    public function asignarValoresTotalesContratos($idContrato) {
        // dd('llegax');
        $existe=DB::table('contratos_totales')
                ->where('idContrato','=',$idContrato)
                ->get();
        if (count($existe) > 0) {
            $precioTotalContrato = contratos_totales::where('idContrato',$idContrato)->first();
            if ($precioTotalContrato) {
                $registrosLines = DB::table('contratos_lines')->where('idContrato', $idContrato)->select('campo20')->get();
                $valorsumado = $registrosLines->sum('campo20');
                $precioTotalContrato->precio_total =$valorsumado;
                $precioTotalContrato->subTotal = $valorsumado;
                $precioTotalContrato->save();
            }
        } else {
            $nuevoPrecioTotalContrato = new contratos_totales();
            $nuevoPrecioTotalContrato->idContrato = $idContrato;
            $registrosLines = DB::table('contratos_lines')->where('idContrato', $idContrato)->select('campo20')->get();
            $valorsumado = $registrosLines->sum('campo20');
            $nuevoPrecioTotalContrato->precio_total = $valorsumado;
            $nuevoPrecioTotalContrato->subTotal = $valorsumado;
            $nuevoPrecioTotalContrato->save();
        }
        return 'ok';
    }
    public function ObtenerIdsExportarContratos(Request $request) {
        $datos = json_decode($_POST['data']);
        try {
            $ArrayIds = json_decode($datos->ids);

            // 1) Suma de área contratada
            $sumAreaContratadaSub = DB::table('contratos_lines as cl')
                ->select('cl.idContrato', DB::raw('SUM(COALESCE(cl.campo16,0)) as totalAreaContratada'))
                ->whereIn('cl.idContrato', $ArrayIds)
                ->where('cl.estado', '=', 1)
                ->groupBy('cl.idContrato');

            // 2) Suma de área radicada
            $areaRadicadaSub = DB::table('radicaciones as r')
                ->leftjoin('radicaciones_items as ri', 'ri.idRadicacion', '=', 'r.id')
                ->leftjoin('radicaciones_items_detalles as rid', 'rid.idItemRadicacion', '=', 'ri.id')
                ->whereIn('r.idContrato', $ArrayIds)
                ->where('r.estado', '!=', 6)
                ->where('ri.estadoItem', 1)
                ->where('rid.estado', 1)
                ->groupBy('r.idContrato')
                ->select('r.idContrato', DB::raw('SUM(COALESCE(rid.area,0)) as areaRadicada'));

            // 3) Primer radicado
            $radicadoPrimeroSub = DB::table('radicaciones as rp')
                ->whereIn('rp.idContrato', $ArrayIds)
                ->groupBy('rp.idContrato')
                ->select('rp.idContrato', DB::raw('MIN(rp.consecutivo) as consecutivo_min'));

            // 4) Valor total radicado
            $valorRadicadoSub = DB::table('radicaciones as vr')
                ->whereIn('vr.idContrato', $ArrayIds)
                ->where('vr.estado', '!=', 6)
                ->groupBy('vr.idContrato')
                ->select('vr.idContrato', DB::raw('SUM(COALESCE(vr.valor_radicado_total, 0)) as valorTotalRadicado'));

            // 5) Valor radicado facturable
            $valorRadicadoFacturableSub = DB::table('radicaciones as vrf')
                ->whereIn('vrf.idContrato', $ArrayIds)
                ->where('vrf.estado', '!=', 6)
                ->where('vrf.estado_facturacion', 1)
                ->groupBy('vrf.idContrato')
                ->select('vrf.idContrato', DB::raw('SUM(COALESCE(vrf.valor_radicado_total, 0)) as valorRadicadoFacturable'));

            // 6) Valor radicado no facturable
            $valorRadicadoNoFacturableSub = DB::table('radicaciones as vrnf')
                ->whereIn('vrnf.idContrato', $ArrayIds)
                ->where('vrnf.estado', '!=', 6)
                ->where('vrnf.estado_facturacion', 0)
                ->groupBy('vrnf.idContrato')
                ->select('vrnf.idContrato', DB::raw('SUM(COALESCE(vrnf.valor_radicado_total, 0)) as valorRadicadoNoFacturable'));

            // 7) Totales del contrato
            $contratoTotalesSub = DB::table('contratos_totales as ct')
                ->whereIn('ct.idContrato', $ArrayIds)
                ->groupBy('ct.idContrato')
                ->select(
                    'ct.idContrato',
                    DB::raw('MAX(ct.precio_total) as precio_total'),
                    DB::raw('MAX(ct.sub_total_2) as sub_total_2')
                );

            // 8) Consulta principal
            $contratos = DB::table('contratos as c')
                ->selectRaw('
                    c.consecutivo as codigo,
                    YEAR(c.fechaInicio) as anio,
                    t.identificacion as nit,
                    t.nombres as cliente,
                    o.nombre as nombreObra,
                    m.municipio as ciudad,
                    d.departamento,
                    l.descripcion as nombreLinea,
                    t.razon_social as razonSocial,
                    ct_agg.precio_total as valor,
                    c.fechaInicio,
                    c.fechaFin,
                    u.name as asesor,
                    COALESCE(cls.totalAreaContratada, 0) as totalAreaContratada,
                    DATE(c.fechaCrea) as fechaCreacion,
                    COALESCE(SUBSTRING(rp.consecutivo_min, -3), "000") as consecutivo_radicado,
                    ct_agg.sub_total_2 as valor_antes_iva,
                    COALESCE(ar.areaRadicada, 0) as areaRadicada,
                    COALESCE(vr_total.valorTotalRadicado, 0) as valorTotalRadicado,
                    COALESCE(vr_fact.valorRadicadoFacturable, 0) as valorRadicadoFacturable,
                    COALESCE(vr_nofact.valorRadicadoNoFacturable, 0) as valorRadicadoNoFacturable
                ')
                ->leftJoin('terceros as t', 't.id', '=', 'c.idCliente')
                ->leftJoin('obras as o', 'o.id', '=', 'c.idObra')
                ->leftJoin('lineas as l', 'l.id', '=', 'c.idLinea')
                ->leftJoin('municipios as m', 'm.id_municipio', '=', 'c.idMunicipio')
                ->leftJoin('departamentos as d', 'd.id_departamento', '=', 'm.departamento_id')
                ->leftJoin('users as u', 'u.id', '=', 'c.idUsuarioCrea')
                ->leftJoinSub($contratoTotalesSub, 'ct_agg', fn($j) => $j->on('ct_agg.idContrato', '=', 'c.id'))
                ->leftJoinSub($sumAreaContratadaSub, 'cls', fn($j) => $j->on('cls.idContrato', '=', 'c.id'))
                ->leftJoinSub($radicadoPrimeroSub, 'rp', fn($j) => $j->on('rp.idContrato', '=', 'c.id'))
                ->leftJoinSub($areaRadicadaSub, 'ar', fn($j) => $j->on('ar.idContrato', '=', 'c.id'))
                ->leftJoinSub($valorRadicadoSub, 'vr_total', fn($j) => $j->on('vr_total.idContrato', '=', 'c.id'))
                ->leftJoinSub($valorRadicadoFacturableSub, 'vr_fact', fn($j) => $j->on('vr_fact.idContrato', '=', 'c.id'))
                ->leftJoinSub($valorRadicadoNoFacturableSub, 'vr_nofact', fn($j) => $j->on('vr_nofact.idContrato', '=', 'c.id'))
                ->whereIn('c.id', $ArrayIds)
                ->orderBy('fechaCreacion', 'desc')
                ->get();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta con éxito","Tipo"=>"success","datosExportar"=>$contratos];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }


    public function ContratosExport(Request $request){
        $registros = $request->session()->get('contratos');
        $contratos=json_decode($registros);
        $ArrayIds=[];
        foreach ($contratos as $key ) {
            array_push( $ArrayIds,$key->id);
        }
        
        // 1) Suma de área contratada (contratos_lines) por contrato
        $sumAreaContratadaSub = DB::table('contratos_lines as cl')
            ->select('cl.idContrato', DB::raw('SUM(COALESCE(cl.campo16,0)) as totalAreaContratada'))
            ->whereIn('cl.idContrato', $ArrayIds)
            ->where('cl.estado', '=', 1)
            ->groupBy('cl.idContrato');

        // 2) Suma de área radicada con filtros de estado
        $areaRadicadaSub = DB::table('radicaciones as r')
            ->leftjoin('radicaciones_items as ri', 'ri.idRadicacion', '=', 'r.id')
            ->leftjoin('radicaciones_items_detalles as rid', 'rid.idItemRadicacion', '=', 'ri.id')
            ->whereIn('r.idContrato', $ArrayIds)
            ->where('r.estado', '!=', 6)
            ->where('ri.estadoItem', 1)
            ->where('rid.estado', 1)
            ->groupBy('r.idContrato')
            ->select('r.idContrato', DB::raw('SUM(COALESCE(rid.area,0)) as areaRadicada'));

        // 3) Primer radicado (mínimo consecutivo) por contrato
        $radicadoPrimeroSub = DB::table('radicaciones as rp')
            ->whereIn('rp.idContrato', $ArrayIds)
            ->groupBy('rp.idContrato')
            ->select('rp.idContrato', DB::raw('MIN(rp.consecutivo) as consecutivo_min'));

        // 4) Valor total radicado por contrato
        $valorRadicadoSub = DB::table('radicaciones as vr')
            ->whereIn('vr.idContrato', $ArrayIds)
            ->where('vr.estado', '!=', 6)
            ->groupBy('vr.idContrato')
            ->select('vr.idContrato', DB::raw('SUM(COALESCE(vr.valor_radicado_total, 0)) as valorTotalRadicado'));

        // 5) Valor radicado facturable por contrato
        $valorRadicadoFacturableSub = DB::table('radicaciones as vrf')
            ->whereIn('vrf.idContrato', $ArrayIds)
            ->where('vrf.estado', '!=', 6)
            ->where('vrf.estado_facturacion', 1)
            ->groupBy('vrf.idContrato')
            ->select('vrf.idContrato', DB::raw('SUM(COALESCE(vrf.valor_radicado_total, 0)) as valorRadicadoFacturable'));

        // 6) Valor radicado no facturable por contrato
        $valorRadicadoNoFacturableSub = DB::table('radicaciones as vrnf')
            ->whereIn('vrnf.idContrato', $ArrayIds)
            ->where('vrnf.estado', '!=', 6)
            ->where('vrnf.estado_facturacion', 0)
            ->groupBy('vrnf.idContrato')
            ->select('vrnf.idContrato', DB::raw('SUM(COALESCE(vrnf.valor_radicado_total, 0)) as valorRadicadoNoFacturable'));

        // 7) Totales del contrato (si pudiera haber >1 fila por contrato, pre-agrega)
        $contratoTotalesSub = DB::table('contratos_totales as ct')
            ->whereIn('ct.idContrato', $ArrayIds)
            ->groupBy('ct.idContrato')
            ->select(
                'ct.idContrato',
                DB::raw('MAX(ct.precio_total) as precio_total'),
                DB::raw('MAX(ct.sub_total_2) as sub_total_2')
            );

        // 8) Consulta principal SIN GROUP BY
        $contratos = DB::table('contratos as c')
            ->selectRaw('
                c.consecutivo as codigo,
                YEAR(c.fechaInicio) as anio,
                t.identificacion as nit,
                t.nombres as cliente,
                o.nombre as nombreObra,
                m.municipio as ciudad,
                d.departamento,
                l.descripcion as nombreLinea,
                t.razon_social as razonSocial,
                ct_agg.precio_total as valor,
                c.fechaInicio,
                c.fechaFin,
                u.name as asesor,
                COALESCE(cls.totalAreaContratada, 0) as totalAreaContratada,
                DATE(c.fechaCrea) as fechaCreacion,
                COALESCE(SUBSTRING(rp.consecutivo_min, -3), "000") as consecutivo_radicado,
                ct_agg.sub_total_2 as valor_antes_iva,
                COALESCE(ar.areaRadicada, 0) as areaRadicada,
                COALESCE(vr_total.valorTotalRadicado, 0) as valorTotalRadicado,
                COALESCE(vr_fact.valorRadicadoFacturable, 0) as valorRadicadoFacturable,
                COALESCE(vr_nofact.valorRadicadoNoFacturable, 0) as valorRadicadoNoFacturable
            ')
            ->leftJoin('terceros as t', 't.id', '=', 'c.idCliente')
            ->leftJoin('obras as o', 'o.id', '=', 'c.idObra')
            ->leftJoin('lineas as l', 'l.id', '=', 'c.idLinea')
            ->leftJoin('municipios as m', 'm.id_municipio', '=', 'c.idMunicipio')
            ->leftJoin('departamentos as d', 'd.id_departamento', '=', 'm.departamento_id')
            ->leftJoin('users as u', 'u.id', '=', 'c.idUsuarioCrea')
            ->leftJoinSub($contratoTotalesSub, 'ct_agg', fn($j) => $j->on('ct_agg.idContrato', '=', 'c.id'))
            ->leftJoinSub($sumAreaContratadaSub, 'cls', fn($j) => $j->on('cls.idContrato', '=', 'c.id'))
            ->leftJoinSub($radicadoPrimeroSub, 'rp', fn($j) => $j->on('rp.idContrato', '=', 'c.id'))
            ->leftJoinSub($areaRadicadaSub, 'ar', fn($j) => $j->on('ar.idContrato', '=', 'c.id'))
            ->leftJoinSub($valorRadicadoSub, 'vr_total', fn($j) => $j->on('vr_total.idContrato', '=', 'c.id'))
            ->leftJoinSub($valorRadicadoFacturableSub, 'vr_fact', fn($j) => $j->on('vr_fact.idContrato', '=', 'c.id'))
            ->leftJoinSub($valorRadicadoNoFacturableSub, 'vr_nofact', fn($j) => $j->on('vr_nofact.idContrato', '=', 'c.id'))
            ->whereIn('c.id', $ArrayIds)
            ->orderBy('fechaCreacion', 'desc')
            ->get();


            // dd($contratos);
        // Crea una instancia de la clase AccesoriosRadicadosExport
        $export = new ContratosExport($contratos);
        // Invoca el método buildSpreadsheet para obtener la hoja de cálculo
        $spreadsheet = $export->buildSpreadsheet();
        // Descargar la hoja de cálculo en formato XLSX
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        // Descargar la hoja de cálculo en formato XLSX
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $request->session()->forget('contratos');
        return response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename=skala_contratos_.xlsx',
            ]
        );
    }

    public function ObtenerIdsExportarPreliquidacion(Request $request){
        $datos = json_decode($_POST['data']);
        try {
            $request->session()->put('datosPreliquidacion',$datos);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta con éxito","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function PreliquidacionExport(Request $request) {
        $datos = $request->session()->get('datosPreliquidacion');
        $idContrato = $datos -> idContrato;
        $preliquidacion=json_decode($datos -> registros);

        $datosFactura = json_decode(contratos_totales::where('idContrato', $idContrato)->first());

        $export = new PreliquidacionExport($preliquidacion, $datosFactura); 
        // Invoca el método buildSpreadsheet para obtener la hoja de cálculo
        $spreadsheet = $export->buildSpreadsheet();
        // Descargar la hoja de cálculo en formato XLSX
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        // Descargar la hoja de cálculo en formato XLSX
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $request->session()->forget('preliquidacion'); 
        return response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename=preliquidacion.xlsx',
            ]
        );
    }

    // public function PreliquidacionExport(Request $request) {
    //     $datos = $request->session()->get('datosPreliquidacion');
    //     $idContrato = $datos->idContrato;
    //     $preliquidacion = json_decode($datos->registros);

    //     $datosFactura = json_decode(contratos_totales::where('idContrato', $idContrato)->first());

    //     $export = new PreliquidacionExport($preliquidacion, $datosFactura); 
    //     $spreadsheet = $export->buildSpreadsheet();

    //     // Definir el nombre del archivo
    //     $fileName = 'preliquidacion-' . time() . '.xlsx';
    //     $filePath = 'public/documentos/' . $idContrato . '/' . $fileName;

    //     // Guardar el archivo en el storage local
    //     $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    //     $writer->save(storage_path('app/' . $filePath));

    //     $request->session()->forget('datosPreliquidacion');

    //     return response()->stream(
    //         function () use ($writer) {
    //             $writer->save('php://output');
    //         },
    //         200,
    //         [
    //             'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    //             'Content-Disposition' => 'attachment; filename=preliquidacion.xlsx',
    //         ]
    //     );
    // }



    public function llenarCamposSaldosLines()  {
        try {
            $registros = DB::table('contratos_lines')
                        ->select('id')
                        ->whereNotNull('campo14')
                        ->whereNull('saldoM2')
                        ->whereNull('saldoCantidad')
                        ->get();
            foreach ($registros as $key ) {
                $id=$key->id;
                $item=contratos_lines::find($id);
                if ($item) {
                    $cantidad=$item->campo14;
                    $area=$item->campo16;
                    //settear informacion
                    $item->saldoCantidad=$cantidad;
                    $item->saldoM2=$area;
                    $item->save();
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
        return true;
    }

    public function ContratosLinesExport(Request $request) {
        $registros = $request->session()->get('contratos');
        $contratos=json_decode($registros);
        // dd($contratos);
        $ArrayIds=[];
        foreach ($contratos as $key ) {
            array_push( $ArrayIds,$key->id);
        }

        $contratos=DB::table('contratos_lines')
                ->selectRaw('contratos_lines.*,contratos.consecutivo as codigo, YEAR(contratos.fechaInicio) as anio,
                terceros.identificacion as nit,terceros.nombres as cliente,
                obras.nombre as nombreObra, municipios.municipio as ciudad,
                departamentos.departamento,
                lineas.descripcion as nombreLinea,
                terceros.razon_social as razonSocial,
                contratos_totales.precio_total as valor,
                contratos.fechaInicio,contratos.fechaFin,users.name as asesor,CASE
                WHEN contratos.postVenta = 0 THEN "NO"
                WHEN contratos.postVenta = 1 THEN "SI"
                ELSE "NO APLICA"
                END as postVenta,                
                CASE
                WHEN contratos.beneficios_tributarios = 0 THEN "NO"
                WHEN contratos.beneficios_tributarios = 1 THEN "si"
                ELSE "otro"
                END as beneficios_tributarios,
                CASE
                WHEN contratos.tipo_beneficio = 1 THEN "SUMINISTRO"
                WHEN contratos.tipo_beneficio = 2 THEN "INSTALACIÓN"
                ELSE "NO APLICA"
                END as tipo_beneficio,
                CASE
                WHEN contratos_totales.porcentaje_administracion > 0 THEN "AIU"
                WHEN contratos_totales.idTipoIva = 0 THEN "NO APLICA"
                WHEN contratos_totales.idTipoIva = 1 THEN "IVA Ventas del 19%"
                WHEN contratos_totales.idTipoIva = 2 THEN "IVA Sobre Utilidad 19%"
                WHEN contratos_totales.idTipoIva = 3 THEN "IVA Exportaciones"
                WHEN contratos_totales.idTipoIva = 4 THEN "IVA en Ventas Exento"
                ELSE "NO APLICA"
                END as aiu             
                ')
                ->Join('contratos', 'contratos.id', '=', 'contratos_lines.idContrato')
                ->leftJoin('terceros', 'terceros.id', '=', 'contratos.idCliente')
                ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                ->leftJoin('lineas', 'lineas.id', '=', 'contratos.idLinea')
                ->leftJoin('municipios', 'municipios.id_municipio', '=', 'contratos.idMunicipio')
                ->leftJoin('departamentos', 'departamentos.id_departamento', '=', 'municipios.departamento_id')
                ->leftJoin('contratos_totales', 'contratos_totales.idContrato', '=', 'contratos.id')
                ->leftJoin('users', 'users.id', '=', 'contratos.idAsesor')
                ->whereIn('contratos.id',$ArrayIds)
                ->get()->toArray();
        // dd($contratos);
        // Crea una instancia de la clase AccesoriosRadicadosExport
        $export = new ContratosLinesExport($contratos);
        // Invoca el método buildSpreadsheet para obtener la hoja de cálculo
        $spreadsheet = $export->buildSpreadsheet();
        // Descargar la hoja de cálculo en formato XLSX
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        // Descargar la hoja de cálculo en formato XLSX
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $request->session()->forget('contratos');
        return response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename=skala_contratos_lines_.xlsx',
            ]
        );
    }

    public function GuardarCambioColor() {
        $datos = json_decode($_POST['data']);
        try {
            $ids_contratos_lines = [];

            if ($datos->tipoCambio == 'total') {
                // Obtener los IDs afectados y luego actualizar
                $ids_contratos_lines = contratos_lines::where('idContrato', $datos->idContrato)
                    ->pluck('id')
                    ->all();

                if (!empty($ids_contratos_lines)) {
                    contratos_lines::whereIn('id', $ids_contratos_lines)->update([
                        'color'   => $datos->colorNuevo,
                        'linea_8' => $datos->colorNuevo,
                    ]);
                }

            } elseif ($datos->tipoCambio == 'parcial') {
                // Normalizar a array (por si viene null o un tipo distinto)
                $ids_contratos_lines = collect($datos->itemsSeleccionadosCambioColor ?? [])
                    ->filter()
                    ->values()
                    ->all();

                if (!empty($ids_contratos_lines)) {
                    contratos_lines::whereIn('id', $ids_contratos_lines)->update([
                        'color'   => $datos->colorNuevo,
                        'linea_8' => $datos->colorNuevo,
                    ]);
                }
            }

            foreach ($ids_contratos_lines as $id_item) {
                $producto = contratos_lines::find($id_item);
                if ($producto) {

                    $tipo = 'cambio_color';
                    $id_contrato = $producto->idContrato;

                    $this->CrearHistorialItem($tipo, $id_item, null, $id_contrato, null);
                }
            }


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Cambios guardados exitosamente.","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Lo siento, ha ocurrido un error inesperado.","Tipo"=>"error"];
        }

        return json_encode($mensaje);
    }



    public function ObtenerPreliquidacion(Request $request) {
        $datos = json_decode($request->data);
        $idContrato = $datos->idContrato;
        try {
            $contratosLines = DB::table('contratos_lines')
                ->where('idContrato', $idContrato)
                ->where('estado', 1)
                ->orderByRaw('CAST(campo2 AS UNSIGNED) DESC') // Ordenar por campo2 de mayor a menor
                ->get([
                    'id', 'campo2', 'campo6', 'campo14', 'campo16', 'campo20',
                    'campo18', 'campo22', 'tipoLiquidacion', 'radicacion_metro_cuadrado',
                    'saldoM2', 'saldoCantidad', 'estado', 'porcentaje_descuento'
                ]);
            $AIU = DB::table('contratos_totales')
                ->where('idContrato', $idContrato)
                ->selectRaw('porcentaje_administracion + porcentaje_imprevistos + porcentaje_utilidad AS porcentaje_total')
                ->value('porcentaje_total');
            $idsContratosLines = $contratosLines->pluck('id');


            $radicacionesItems = DB::table('radicaciones_items')
                ->whereIn('idItemContrato', $idsContratosLines)
                ->where('estadoItem', 1)
                ->get(['id', 'idItemContrato']);


            $idsRadicacionesItems = $radicacionesItems->pluck('id');

            //codigo actualizado de suma detalles para que sume por idItemContrato
            $sumasDetalles = DB::table('radicaciones_items_detalles')
                        ->join('radicaciones_items', 'radicaciones_items_detalles.idItemRadicacion', '=', 'radicaciones_items.id')
                        ->whereIn('radicaciones_items.id', $idsRadicacionesItems)
                        ->select(
                            'radicaciones_items.idItemContrato as idItemContrato', // Agrupado por idItemContrato
                            DB::raw('SUM(radicaciones_items_detalles.area) as totalArea'),
                            DB::raw('SUM(radicaciones_items_detalles.cantidad) as totalCantidad')
                        )
                        ->groupBy('radicaciones_items.idItemContrato') // Agrupar por idItemContrato
                        ->get();


            $resultados = [];


            // Crear un mapa de idItemContrato a sumasDetalles
            $sumasDetallesMap = [];
            foreach ($sumasDetalles as $suma) {
                $sumasDetallesMap[$suma->idItemContrato] = $suma; // Ahora la clave es idItemContrato
            }


            // Crear un mapa de idItemContrato a radicacionesItems
            $radicacionesItemsMap = [];
            foreach ($radicacionesItems as $item) {
                $radicacionesItemsMap[$item->idItemContrato] = $item;
            }


            // Código actualizado para iterar sobre contratosLines
            foreach ($contratosLines as $linea) {
                $base = is_numeric($linea->campo20) ? $linea->campo20 : 0;
                $porcentajeDescuento = is_numeric($linea->porcentaje_descuento) ? $linea->porcentaje_descuento : 0;
                $aiu = is_numeric($AIU) ? $AIU : 0;

                $valorDescuento = ($base * $porcentajeDescuento) / 100;
                $valorContratadoConDescuento = $base - $valorDescuento;
                $valorAIU = ($valorContratadoConDescuento * $aiu) / 100;
                $valorFinal = $valorContratadoConDescuento + $valorAIU;
                if (isset($radicacionesItemsMap[$linea->id])) {
                    $item = $radicacionesItemsMap[$linea->id];
                    if (isset($sumasDetallesMap[$item->idItemContrato])) {
                        $suma = $sumasDetallesMap[$item->idItemContrato];

                        switch ($linea->tipoLiquidacion) {
                            case '1':
                                $valorTotal = $suma->totalArea * $linea->campo22;
                                $resultados[] = [
                                    'idContratoLine' => $linea->id,
                                    'item' => $linea->campo2,
                                    'referenciaItem' => $linea->campo6,
                                    'cantidadContratada' => $linea->campo14,
                                    'areaContratada' => $linea->campo16,
                                    'valorTotal' => $valorTotal,
                                    'valorContratado' => $linea->campo20,
                                    'totalAreaRadicada' => $suma->totalArea,
                                    'totalCantidadRadicada' => $suma->totalCantidad,
                                    'tipoLiquidacion' => $linea->tipoLiquidacion,
                                    'radicacion_metro_cuadrado' => $linea->radicacion_metro_cuadrado,
                                    'areaRealRadicada' => $suma->totalArea,
                                    'saldoM2' => $linea->saldoM2,
                                    'saldoCantidad' => $linea->saldoCantidad,
                                    'estado' => $linea->estado,
                                    'valorDescuento' => $valorDescuento,
                                    'valorAIU' => $valorAIU,
                                    'valorFinal' => $valorFinal
                                ];
                                break;
                            case '2':
                                $valorTotal = $suma->totalCantidad * $linea->campo18;
                                $resultados[] = [
                                    'idContratoLine' => $linea->id,
                                    'item' => $linea->campo2,
                                    'referenciaItem' => $linea->campo6,
                                    'cantidadContratada' => $linea->campo14,
                                    'areaContratada' => $linea->campo16,
                                    'valorTotal' => $valorTotal,
                                    'valorContratado' => $linea->campo20,
                                    'totalAreaRadicada' => $linea->campo16,
                                    'totalCantidadRadicada' => $suma->totalCantidad,
                                    'tipoLiquidacion' => $linea->tipoLiquidacion,
                                    'radicacion_metro_cuadrado' => $linea->radicacion_metro_cuadrado,
                                    'areaRealRadicada' => $suma->totalArea,
                                    'saldoM2' => $linea->saldoM2,
                                    'saldoCantidad' => $linea->saldoCantidad,
                                    'estado' => $linea->estado,
                                    'valorDescuento' => $valorDescuento,
                                    'valorAIU' => $valorAIU,
                                    'valorFinal' => $valorFinal
                                ];
                                break;
                            default:
                                $resultados[] = [
                                    'idContratoLine' => $linea->id,
                                    'item' => $linea->campo2,
                                    'referenciaItem' => $linea->campo6,
                                    'cantidadContratada' => $linea->campo14,
                                    'areaContratada' => $linea->campo16,
                                    'valorTotal' => 0,
                                    'valorContratado' => $linea->campo20,
                                    'totalAreaRadicada' => 0,
                                    'totalCantidadRadicada' => 0,
                                    'tipoLiquidacion' => $linea->tipoLiquidacion,
                                    'radicacion_metro_cuadrado' => $linea->radicacion_metro_cuadrado,
                                    'saldoM2' => $linea->saldoM2,
                                    'saldoCantidad' => $linea->saldoCantidad,
                                    'estado' => $linea->estado,
                                    'valorDescuento' => $valorDescuento,
                                    'valorAIU' => $valorAIU,
                                    'valorFinal' => $valorFinal
                                ];
                                break;
                        }
                    }
                } else {
                    // Items no radicados
                    $resultados[] = [
                        'idContratoLine' => $linea->id,
                        'item' => $linea->campo2,
                        'referenciaItem' => $linea->campo6,
                        'cantidadContratada' => $linea->campo14,
                        'areaContratada' => $linea->campo16,
                        'valorTotal' => 0,
                        'valorContratado' => $linea->campo20,
                        'totalAreaRadicada' => 0,
                        'totalCantidadRadicada' => 0,
                        'tipoLiquidacion' => $linea->tipoLiquidacion,
                        'radicacion_metro_cuadrado' => $linea->radicacion_metro_cuadrado,
                        'saldoM2' => $linea->saldoM2,
                        'saldoCantidad' => $linea->saldoCantidad,
                        'estado' => $linea->estado,
                        'valorDescuento' => $valorDescuento,
                        'valorAIU' => $valorAIU,
                        'valorFinal' => $valorFinal
                    ];
                }
            }

            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se generó la preliquidación con éxito.", "Tipo" => "success", "preliquidacion" => $resultados];

        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Lo siento, ha ocurrido un error inesperado.", "Tipo" => "error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function ActualizarTotalesContratoMasivo() {
        try {
            $contratos = [];
            $historialCambios = [];

            foreach ($contratos as $idContrato) {
                $totalContrato = contratos_totales::where('idContrato', $idContrato)->first();
                $totalAnterior = $totalContrato->precio_total;

                $this->ActualizarValoresTotalesTiempoReal($idContrato);

                $totalContrato = contratos_totales::where('idContrato', $idContrato)->first();
                $totalNuevo = $totalContrato->precio_total;

                $historialCambios[] = [
                    'idContrato' => $idContrato,
                    'totalAnterior' => $totalAnterior,
                    'totalNuevo' => $totalNuevo,
                ];
            }

            dd(['Finalizo la actualización'], ['historialCambios' => $historialCambios]);
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function CalcularValorTotalContrato($idContrato) {
        try {
            $totalContrato = contratos_lines::where('idContrato', $idContrato)->where('estado', 1)->sum('campo20');
            dd(['idContrato'=> $idContrato, 'Contrato total' => $totalContrato]);
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function VerificarTotalesContratos() {
        try {
            // $contratosIds = contratos::all()->pluck('id');
            $contratosIds = [1094];

            $resumen = [];
            $cantidadIvaPleno = 0;
            $cantidadIvaSobreUtilidad = 0; 

            foreach ($contratosIds as $idContrato) {
                $totalContrato = contratos_lines::where('idContrato', $idContrato)->where('estado', 1)->sum('campo20');
                $cantidadItems = contratos_lines::where('idContrato', $idContrato)->where('estado', 1)->count();
                $estadoContrato = contratos::where('id', $idContrato)->first()->estado;
                $totalContratoDB = contratos_totales::where('idContrato', $idContrato)->first();

                if ($totalContratoDB) {
                    $totalContratoDB = $totalContratoDB->precio_total;
                } else {
                    $totalContratoDB = 0;
                }

                $diferencia = $totalContrato - $totalContratoDB;

                $precioTotalContrato = contratos_totales::where('idContrato', $idContrato)->first();
                
                if ($precioTotalContrato) {

                    $subTotal=$precioTotalContrato->subTotal;
                    $porcentaje_descuento=$precioTotalContrato->porcentaje_descuento;
                    $porcentaje_administracion=$precioTotalContrato->porcentaje_administracion;
                    $porcentaje_imprevistos=$precioTotalContrato->porcentaje_imprevistos;
                    $porcentaje_utilidad=$precioTotalContrato->porcentaje_utilidad;

                    $idTipoIva=$precioTotalContrato->idTipoIva;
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
                    //obtener iva sobre utilidad
                    // $iva_sobre_utilidad=floatval($utilidad)*(floatval($porcentaje_iva_sobre_utilidad)/100);
                    // $iva_sobre_utilidad=number_format($iva_sobre_utilidad, 0, '.', '');
                    //obtener iva
                    if ($idTipoIva == "2") {
                        $iva = floatval($utilidad)*(floatval($porcentaje_iva)/100);
                    } else {
                        $iva = floatval($sub_total_2)*(floatval($porcentaje_iva)/100);
                    }
                    //obtener precio Total
                    // $precio_total=floatval($sub_total_2)+floatval($iva_sobre_utilidad)+floatval($iva);
                    $precio_total=floatval($sub_total_2)+floatval($iva);
                    $descuento=number_format($descuento, 0, '.', '');
                    $sub_total=number_format($sub_total, 0, '.', '');
                    $administracion=number_format($administracion, 0, '.', '');
                    $imprevistos=number_format($imprevistos, 0, '.', '');
                    $utilidad=number_format($utilidad, 0, '.', '');
                    $sub_total_2=number_format($sub_total_2, 0, '.', '');
                    $iva=number_format($iva, 0, '.', '');
                    $precio_total=number_format($precio_total, 0, '.', '');
                }

                $diferenciaReal = $totalContratoDB - $precio_total;

                // if ($precio_total != $totalContratoDB) {
                //     // $this->ActualizarValoresTotalesTiempoReal($idContrato);
                //     $resumen[] = [
                //         'idContrato' => $idContrato,
                //         // 'totalContratoItems' => $totalContrato,
                //         'totalContratoDB' => $totalContratoDB,
                //         'totalReal' => $precio_total,
                //         // 'diferenciaItems' => $totalContrato - $totalContratoDB,
                //         'diferenciaReal' => $totalContratoDB - $precio_total,
                //         'estadoContrato' => $estadoContrato,
                //         'cantidadItems' => $cantidadItems,
                //         'tipoIva' => $idTipoIva,
                //     ];
                // }

                $resumen[] = [
                    'idContrato' => $idContrato,
                    // 'totalContratoItems' => $totalContrato,
                    'totalContratoDB' => $totalContratoDB,
                    'totalReal' => $precio_total,
                    // 'diferenciaItems' => $totalContrato - $totalContratoDB,
                    'diferenciaReal' => $totalContratoDB - $precio_total,
                    'estadoContrato' => $estadoContrato,
                    'cantidadItems' => $cantidadItems,
                    'tipoIva' => $idTipoIva,
                ];
            }


            dd([$resumen]);
        } catch (\Throwable $th) {
            dd([$th], ['resumen' => $resumen]);
        } 
    }

    public function verOrdenProduccion(){
        return view('qr_code.index');
    }

    public function MostrarRadicadosXItems(){
        $datos = json_decode($_POST['data']);
        $idContratoLine = $datos->idContratoLine;
        $radicados = "";
        try {
            // Obtener ids de radicaciones (idRadicacion) vinculados a los contratos_lines seleccionados
            $idsRadicacion = DB::table('radicaciones_items')
                            ->where('idItemContrato', $idContratoLine)
                            ->where('estadoItem', 1)
                            ->pluck('idRadicacion'); // Aquí obtenemos los idRadicacion

            // Obtener los radicados asociados a los idsRadicacion
            $radicados = DB::table('radicaciones AS R')
                ->select([
                    'R.id',
                    'R.consecutivo',
                    DB::raw('DATE_FORMAT(R.fechaCrea, "%b %d, %Y") as fecha'),
                    'R.idTipo',
                    'T.descripcion AS tipo',
                    'R.valor_radicado_total',
                    'R.estado',
                    'R.estado_facturacion'
                ])
                ->leftJoin('tipos_radicados AS T', 'T.id', '=', 'R.idTipo')
                ->whereIn('R.id', $idsRadicacion) // Aquí usamos whereIn para buscar por múltiples idRadicacion
                ->get();

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se realizó la consulta correctamente",
                "Tipo" => "success",
                "radicados" => $radicados
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema",
                "Tipo" => "error",
                "radicados" => $radicados
            ];
        }
        return json_encode($mensaje);
    }

    public function CambiarTipoRadicadoContrato(){
        $datos = json_decode($_POST['data']);
        try {

            //busque en contratos_lines el idContratoLine y le actualice el radicacion_metro_cuadrado por tipo con query guilder
            $contratoLine = contratos_lines::find($datos->idContratoLine);
            // dd($contratoLine);
            $contratoLine->radicacion_metro_cuadrado = $datos->tipo;
            $contratoLine->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cambio el tipo del radicado con éxito","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }

    public function ListarManoObraContrato() {
        $datos = json_decode($_POST['data']);

        try {
            $id_contrato = $datos->idContrato;

            $lines =  contratos_lines::where('idContrato', $id_contrato)
                ->get();
            
            $mano_obra = [];

            foreach ($lines as $line) {

                $precio_instalacion_sap_item = precios_instalaciones_sap_items::where('item', $line->id_item_sap_mano_obra)
                    ->where('estado', 1)
                    ->first();
                
                $precio_instalacion_line = precios_instalaciones_lines::where('id_item_sap', $precio_instalacion_sap_item->id)
                    ->first();

                $mano_obra[] = [
                    'referencia' => $line->campo6,
                    'item' => $precio_instalacion_sap_item->item,
                    'codigo' => $precio_instalacion_sap_item->codigo_sap,
                    'largo' => $line->campo10,
                    'alto' => $line->campo12,
                    'area_unitaria' => ( $line->campo10 * $line->campo12 ) / 1000000,
                    'cantidad' => $line->campo14,
                    'area_total' => $line->campo16,
                    'valor_lista_precio' => $precio_instalacion_line->valor,
                    'valor_total' => ( $line->campo16 * $precio_instalacion_line->valor ),
                ];
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se realizó la consulta correctamente",
                "Tipo" => "success",
                "mano_obra" => $mano_obra
            ];
            

        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema",
                "Tipo" => "error",
                "mano_obra" => []
            ];
        }

        return json_encode($mensaje);
    }

    public function ObtenerDescuentosContrato() {
        $datos = json_decode($_POST['data']);

        try {
            $contratoId = $datos->idContrato;

            // Paso 1: Obtener solo los adjuntos que están relacionados en contratos_lines
            $cotizaciones = DB::table('contratos_adjuntos as ac')
                ->join('contratos_lines as cl', 'ac.id', '=', 'cl.idAdjuntoCotizacion')
                ->where('ac.idContrato', $contratoId)
                ->select('ac.id', 'ac.nombre', 'ac.extension', 'ac.url')
                ->distinct()
                ->get();

            // Paso 2: Obtener los detalles para cada cotización
            foreach ($cotizaciones as $cotizacion) {

                $idAdjuntoCotizacion = $cotizacion->id;

                $detalles = DB::table('contratos_lines')
                    ->where('idContrato', $contratoId)
                    ->where('idAdjuntoCotizacion', $idAdjuntoCotizacion)
                    ->select('*')
                    ->get();

                $cotizacion->items_cotizacion = $detalles;

                $porcentaje_descuento = $detalles->first()->porcentaje_descuento ?? 0;

                $subtotal_cotizacion = contratos_lines::where('idContrato', $contratoId)
                    ->where('idAdjuntoCotizacion', $idAdjuntoCotizacion)
                    ->sum('campo20');

                $valor_descuento = ($subtotal_cotizacion * $porcentaje_descuento) / 100;
                $total_cotizacion = $subtotal_cotizacion - $valor_descuento;

                $cotizacion->subtotal_cotizacion = $subtotal_cotizacion;
                $cotizacion->valor_descuento = $valor_descuento;
                $cotizacion->total_cotizacion = $total_cotizacion;
                $cotizacion->porcentaje_descuento = $porcentaje_descuento;
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se realizó la consulta correctamente",
                "Tipo" => "success",
                "cotizaciones" => $cotizaciones
            ];

        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema",
                "Tipo" => "error",
                "cotizaciones" => []
            ];
        }

        return json_encode($mensaje);
    }

    public function GuardarPorcentajeDescuento() {
        $datos = json_decode($_POST['data']);

        try {
            $id_contrato = $datos->idContrato;
            $id_adjunto = $datos->idAdjunto;
            $porcentaje_descuento = $datos->porcentajeDescuento;

            $contratos_lines = contratos_lines::where('idContrato', $id_contrato)
                ->where('idAdjuntoCotizacion', $id_adjunto)
                ->update(['porcentaje_descuento' => $porcentaje_descuento]);

            $subtotal_cotizacion = contratos_lines::where('idContrato', $id_contrato)
                ->where('idAdjuntoCotizacion', $id_adjunto)
                ->sum('campo20');

            $valor_descuento = ($subtotal_cotizacion * $porcentaje_descuento) / 100;
            $total_cotizacion = $subtotal_cotizacion - $valor_descuento;

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se realizó la actualización correctamente",
                "Tipo" => "success",
                "valor_descuento" => $valor_descuento,
                "total_cotizacion" => $total_cotizacion,
            ];

        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema",
                "Tipo" => "error",
                "error" => $th
            ];
        }

        return json_encode($mensaje);

    }

    public function ListarHistorialCotizacion() {
        try {
            $datos = json_decode($_POST['data']);
            $id_contrato = $datos->idContrato;

            $historial = DB::table('contratos_lines_historial AS h')
                ->join('contratos_lines AS l', 'l.id', '=', 'h.id_contrato_line')
                ->leftJoin('users AS u', 'u.id', '=', 'h.id_usuario_crea')
                ->where('h.id_contrato', $id_contrato)
                ->select(
                    'h.*',                         // todos los campos del historial
                    'l.campo6 as referencia',      // referencia de contratos_lines
                    'l.campo2 as item',            // item de contratos_lines
                    'l.formato_cotizacion',        // formato de contratos_lines
                    'u.name as usuario_crea'       // nombre del usuario creador
                )
                ->get();
            
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se realizó la consulta correctamente",
                "Tipo" => "success",
                "historial" => $historial
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema",
                "Tipo" => "error",
                "historial" => []
            ];
            // dd($th);
        }

        return json_encode($mensaje);
    }
    public function ActualizarFormatoCotizacion(){
        $datos = json_decode($_POST['data']);
        try {
            $idContrato = $datos->idContrato;
            $idFormatoNuevo = $datos->idFormatoNuevo;
            $itemsSeleccionadosCambioFormato = $datos->itemsSeleccionadosCambioFormato;
            foreach ($itemsSeleccionadosCambioFormato as $itemId) {
                contratos_lines::where('id', $itemId)->update(['formato_cotizacion' => $idFormatoNuevo]);
            }
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se actualizó el formato de cotización correctamente",
                "Tipo" => "success",
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema",
                "Tipo" => "error",
                "error" => $th
            ];
        }
        return json_encode($mensaje);
    }
};
