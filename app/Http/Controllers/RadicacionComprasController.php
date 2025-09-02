<?php
namespace App\Http\Controllers;

use App\Models\contratos;
use App\Models\radicaciones;
use App\Models\radicaciones_compras;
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
use App\Models\accesorios_radicados_adjuntos;
use App\Models\perfiles_radicaciones_adjuntos;
use App\Models\vidrios_radicaciones_adjuntos;
use App\Models\responsables_almacenes;
use App\Models\User;

use App\Http\Controllers\CorreoController;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

date_default_timezone_set('America/Bogota');

class RadicacionComprasController extends Controller
{
    public function index() {
        return view('radicacion_compras.index');
    }
    public function mapah() {
        return view('pruebah.index');
    }
    function obtenerDatosInicialesRadicado() {
        $radicaciones = "";
        $lineas = "";
        $usuarios = "";
        $asesores = "";
        $contratos = "";
        $clientes = "";
        try {
            $lineas=DB::table('lineas')->get();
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
            $mensaje=[
                "Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success",
                "lineas" => $lineas,
                "usuarios" => $usuarios,
                "asesores" => $asesores,
                "contratos" => $contratos,
                "clientes" => $clientes
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador","Tipo"=>"error",
                "lineas" => $lineas,
                "usuarios" => $usuarios,
                "asesores" => $asesores,
                "contratos" => $contratos,
                "clientes" => $clientes
            ];
        }
        return json_encode($mensaje);
    }
    public function Listar() {
        $datos = json_decode($_POST['data']);
        // dd($datos);
        $fechaInicio = $datos->fechaInicio ?? "";
        $fechaFin = $datos->fechaFin ?? "";
        $idTipo = $datos->idTipo ?? "";
        $formato = $datos->formato ?? "";
        $estado_formato = $datos->estado_formato ?? "";
        $radicaciones="";
        try {
            $Tipouser = Auth::user()->roles->first()->name;
            $idUsuario= Auth::user()->id;
            if (
                $Tipouser == 'admin' ||
                $Tipouser == 'compras' ||
                $Tipouser == 'almacen' ||
                $Tipouser == 'comprasVidrioPaneles' ||
                $Tipouser == 'comprasAccesoriosPerfiles' ||
                $Tipouser == 'almacenAccesorios' ||
                $Tipouser == 'almacenPerfiles' ||
                $Tipouser == 'almacen_aluminio' ||
                $Tipouser == 'almacenVidrios' ||
                $Tipouser == 'supervisor_vidrio' ||
                $Tipouser == 'almacenPaneles') {

                if($Tipouser == 'almacen') {
                    $almacenes = DB::table('responsables_almacenes')
                                ->select([
                                    DB::raw('
                                        CASE WHEN id_user_accesorios = '.$idUsuario.' THEN 1 ELSE 0
                                        END AS accesorios
                                    '),
                                    DB::raw('
                                        CASE
                                            WHEN id_user_perfiles = '.$idUsuario.' THEN 1 ELSE 0
                                        END AS perfiles
                                    '),
                                    DB::raw('
                                        CASE
                                            WHEN id_user_vidrios = '.$idUsuario.' THEN 1 ELSE 0
                                        END AS vidrios
                                    '),
                                    DB::raw('
                                        CASE
                                            WHEN id_user_paneles = '.$idUsuario.' THEN 1 ELSE 0
                                        END AS paneles
                                    '),
                                ])
                                ->get();
                }

                $query = DB::table('radicaciones as R')
                        ->select([
                            'R.id','R.fechaCrea','R.consecutivo','R.idTipo','R.estado',
                            'R.valor_radicado_total as valorRadicado',
                            'R.gestion_compras as gestionCompras',
                            'C.radicado','C.idLinea',
                            'T.nombreCompletoBusqueda', 'O.nombre as obra',
                            'A.name as nombreAsesor',
                            'M.name as nombreMedido',
                            'RC.id as idCompras',
                            'RC.has_accesorios as existeAccesorios',
                            'RC.has_perfiles as existePerfiles',
                            'RC.has_vidrios as existeVidrios',
                            'RC.has_paneles as existePaneles',
                            DB::raw('
                            CASE
                                WHEN EXISTS (
                                    SELECT 1
                                    FROM solicitudes_materiales SM
                                    WHERE SM.id_radicado = R.id
                                      AND SM.estado IN (1, 2)
                                ) THEN 1
                                ELSE 0
                            END as conSolicitudes
                        ')
                        ])
                        ->leftJoin('radicaciones_compras as RC', 'R.id', '=', 'RC.idRadicacion')
                        ->leftJoin('contratos as C', 'C.id', '=', 'R.idContrato')
                        ->leftJoin('terceros as T', 'T.id', '=', 'R.idCliente')
                        ->leftJoin('obras as O', 'O.id', '=', 'C.idObra')
                        ->leftJoin('users as A', 'A.id', '=', 'R.idAsesor')
                        ->leftJoin('users as M', 'M.id', '=', 'R.idMedido')
                        ->where('R.idCliente', '<>', null)
                        ->whereIn('R.estado', [1, 2, 3, 4, 7, 8, 9, 10]);

                if (!empty($fechaInicio) && !empty($fechaFin)) {
                    $query->whereBetween('R.fechaCrea', [$fechaInicio, $fechaFin]);
                }
                if (!empty($idTipo) && $idTipo != "todos") {
                    $query->where('R.idTipo', $idTipo);
                }
                $columnasFormato = [
                    1 => 'RC.has_accesorios',
                    2 => 'RC.has_perfiles',
                    3 => 'RC.has_vidrios',
                    4 => 'RC.has_paneles',
                ];
                if (!empty($formato) && $formato != "todos") {
                    $formato = (int) $formato;
                    if (isset($columnasFormato[$formato])) {
                        $columna = $columnasFormato[$formato];
                        // Solo aplicar filtro general si el formato es diferente de 0
                        if ($estado_formato!= 1 ) {
                            $query->whereIn($columna, [1, 2, 3, 4]);
                        }
                        // Filtro por estado_formato si está definido y es válido
                        if (
                            isset($estado_formato) &&
                            $estado_formato != 'todos' &&
                            $estado_formato != ''
                        ) {
                            switch ((int) $estado_formato) {
                                case 1:
                                    $query->where(function ($q) use ($columna) {
                                        $q->whereNull($columna)->orWhere($columna, 0);
                                    });
                                    break;
                                case 2:
                                    $query->whereIn($columna, [1, 2]);
                                    break;
                                case 3:
                                    $query->where($columna, 3);
                                    break;
                                default:
                                    // No aplica filtro
                                    break;
                            }
                        }
                    }
                }
                if ($Tipouser == "almacen") {
                    $i=0;
                    if ($almacenes[0]->accesorios == '1') {
                        if ($i == 0) {
                            $i++;
                            $query->where('RC.has_accesorios', '>', '0');
                        } else {
                            $query->orWhere('RC.has_accesorios', '>', '0');
                        }
                    }
                    if ($almacenes[0]->perfiles == '1') {
                        if ($i == 0) {
                            $i++;
                            $query->where('RC.has_perfiles', '>', '0');
                        } else {
                            $query->orWhere('RC.has_perfiles', '>', '0');
                        }
                    }
                    if ($almacenes[0]->vidrios == '1') {
                        if ($i == 0) {
                            $i++;
                            $query->where('RC.has_vidrios', '>', '0');
                        } else {
                            $query->orWhere('RC.has_vidrios', '>', '0');
                        }
                    }
                    if ($almacenes[0]->paneles == '1') {
                        if ($i == 0) {
                            $i++;
                            $query->where('RC.has_paneles', '>', '0');
                        } else {
                            $query->orWhere('RC.has_paneles', '>', '0');
                        }
                    }
                } else {
                    // $query->orWhere(function ($or) {
                    //     $or->whereIn('R.estado', [4,9])
                    //         ->where('R.enviado', 1);
                    // });
                }

                // if ($Tipouser == 'comprasAccesoriosPerfiles') {
                //     $query->where('RC.has_accesorios', '>', '0')
                //             ->orWhere('RC.has_perfiles', '>', '0');
                // }

                // if ($Tipouser == 'comprasVidrioPaneles') {
                //     $query->where('RC.has_vidrios', '>', '0')
                //             ->orWhere('RC.has_paneles', '>', '0');
                // }


                if ($Tipouser == 'almacenAccesorios') {
                    $query->where('RC.has_accesorios', '>', '0');
                }

                if ($Tipouser == 'almacenPerfiles' || $Tipouser == 'almacen_aluminio') {
                    $query->where('RC.has_perfiles', '>', '0');
                }

                if ($Tipouser == 'almacenVidrios' || $Tipouser == 'supervisor_vidrio') {
                    $query->where('RC.has_vidrios', '>', '0');
                }

                if ($Tipouser == 'almacenPaneles') {
                    $query->where('RC.has_paneles', '>', '0');
                }


                $radicaciones = $query->get();
            }

            $mensaje = [
                "Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success",
                "radicaciones" => $radicaciones,
                "idUsuario" => $idUsuario,
                "TipoUser" => $Tipouser
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador","Tipo"=>"error",
                "radicaciones" => $radicaciones,
                "idUsuario" => $idUsuario
            ];
        }
        return json_encode($mensaje);
    }
    public function GenerarOkCompras() {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $datos = json_decode($_POST['data']);
        $fechaTime = date("Y-m-d H:i:s");
        $idRadicado = $datos->id;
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
    public function ListarUsuariosAlmacen() {
        try {
            $usuarios_almacen = DB::table('users as U')
                ->selectRaw('U.id, U.name')
                ->leftJoin('role_user as RU', 'RU.user_id', '=', 'U.id')
                ->where('RU.role_id', '=', '27')
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success",
                "usuarios_almacen" => $usuarios_almacen
            ];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarUsuariosAlmacen() {
        try {
            $usuariosAlmacen = responsables_almacenes::latest()->first();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la consulta se realizó de manera correcta","Tipo"=>"success",
                        "usuarios_almacen" => $usuariosAlmacen
                    ];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ActualizarUsuariosAlmacen() {
        $timezone = 'America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $datos = json_decode($_POST['data']);
        // dd($datos->accesorios);
        try {
            $id_registro = responsables_almacenes::latest()->value('id');
            responsables_almacenes::updateOrCreate(
                ['id' => $id_registro],
                [
                    'id_user_accesorios'=>$datos->accesorios,
                    'id_user_perfiles'=>$datos->perfiles,
                    'id_user_vidrios'=>$datos->vidrios,
                    'id_user_paneles'=>$datos->paneles,
                    'updated_at'=>$fechaTime
                ]
            );
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function EnviarAlmacen() {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $datos = json_decode($_POST['data']);
        $fechaTime = date("Y-m-d H:i:s");
        $idRadicado = $datos->id;
        $idCompras = $datos->idCompras;
        $almacen = $datos->almacen;
        try {
            $radicado_compras = radicaciones_compras::find($idCompras);
            if ($radicado_compras) {
                switch ($almacen) {
                    case 'accesorios':
                        $campo = 'id_user_accesorios';
                        $radicado_compras->has_accesorios = 2;
                        $radicado_compras->fha_accesorios=$fechaTime;
                        break;
                    case 'perfiles':
                        $campo = 'id_user_perfiles';
                        $radicado_compras->has_perfiles = 2;
                        $radicado_compras->fha_perfiles=$fechaTime;
                        break;
                    case 'vidrios':
                        $campo = 'id_user_vidrios';
                        $radicado_compras->has_vidrios = 2;
                        $radicado_compras->fha_vidrios=$fechaTime;
                        break;
                    case 'paneles':
                        $campo = 'id_user_paneles';
                        $radicado_compras->has_paneles = 2;
                        $radicado_compras->fha_paneles=$fechaTime;
                        break;
                }
                $radicado_compras->updated_at=$fechaTime;
                $radicado_compras->save();
                $correos = DB::table('responsables_almacenes as RA')
                            ->selectRaw('U.email')
                            ->leftJoin('users as U','U.id','=',$campo)
                            ->get();
                dd($correos[0]->email);
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se envió el radicado a almacén correctamente","Tipo"=>"success","Correos"=>$correos[0]->email];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function OkAlmacen() {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $datos = json_decode($_POST['data']);
        $fechaTime = date("Y-m-d H:i:s");
        $idRadicado = $datos->id;
        $idCompras = $datos->idCompras;
        $almacen = $datos->almacen;
        try {
            $radicado_compras = radicaciones_compras::find($idCompras);
            if ($radicado_compras) {
                switch ($almacen) {
                    case 'accesorios':
                        $radicado_compras->has_accesorios = 3;
                        $radicado_compras->fhg_accesorios=$fechaTime;
                        break;
                    case 'perfiles':
                        $radicado_compras->has_perfiles = 3;
                        $radicado_compras->fhg_perfiles=$fechaTime;
                        break;
                    case 'vidrios':
                        $radicado_compras->has_vidrios = 3;
                        $radicado_compras->fhg_vidrios=$fechaTime;
                        break;
                    case 'paneles':
                        $radicado_compras->has_paneles = 3;
                        $radicado_compras->fhg_paneles=$fechaTime;
                        break;
                }
                $radicado_compras->updated_at=$fechaTime;
                $radicado_compras->save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Radicado finalizado en almacén correctamente","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function GenerarOkAlmacen(Request $request) {
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        $string = $request->data;
        $datos = json_decode($string);
        try {
            $fechaTime = date("Y-m-d H:i:s");
            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {
                    $nombreCompletoArchivo = $file->getClientOriginalName();
                    $nombreArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                    $nombreArchivo = $this->quitarAcentos($nombreArchivo);
                    $extension = $file->getClientOriginalExtension();
                    $tamañoEnBytes = $file->getSize();
                    $tamañoEnMegas = $tamañoEnBytes / 1048576;
                    $nombreAlmacenado = str_replace(' ', '_', $nombreArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                    $file->storeAs('documentos', $nombreAlmacenado);
                    $parteUrl = $hostWithProtocol.'/storage/documentos/';
                    $fecha = date('Y-m-d');
                    if (!isset($datos->nombre)) {
                        $datos->nombre = $nombreArchivo;
                    }

                    $tipoDocumento=9;
                    $registroAdjunto=radicaciones_adjuntos::create([
                        'nombre' => $nombreArchivo,
                        'url' => $parteUrl.$nombreAlmacenado,
                        'extension' => strtolower($extension),
                        'idRadicacion' => $datos->id,
                        'fechaVigencia' => $fecha,
                        'tamanomb' => round($tamañoEnMegas, 2),
                        'tipoDocumento' => $tipoDocumento
                    ]);
                    $radicado_compras = radicaciones_compras::find($datos->idCompras);
                    $has_greater_than_zero_count = 0;
                    $has_equals_three_count = 0;
                    if ($radicado_compras) {
                        switch ($datos->almacen) {
                            case 'accesorios':
                                $radicado_compras->has_accesorios = 3;
                                $radicado_compras->fhg_accesorios=$fechaTime;
                                break;
                            case 'perfiles':
                                $radicado_compras->has_perfiles = 3;
                                $radicado_compras->fhg_perfiles=$fechaTime;
                                break;
                            case 'vidrios':
                                $radicado_compras->has_vidrios = 3;
                                $radicado_compras->fhg_vidrios=$fechaTime;
                                break;
                            case 'paneles':
                                $radicado_compras->has_paneles = 3;
                                $radicado_compras->fhg_paneles=$fechaTime;
                                break;
                        }
                        $radicado_compras->updated_at=$fechaTime;
                        $radicado_compras->save();

                        // Verificar si todas las opciones estan finalizadas para dar ok gestionado
                        if ($radicado_compras->has_accesorios > 0) {
                            $has_greater_than_zero_count++;
                            if ($radicado_compras->has_accesorios == 3) {
                                $has_equals_three_count++;
                            }
                        }
                        if ($radicado_compras->has_perfiles > 0) {
                            $has_greater_than_zero_count++;
                            if ($radicado_compras->has_perfiles == 3) {
                                $has_equals_three_count++;
                            }
                        }
                        if ($radicado_compras->has_vidrios > 0) {
                            $has_greater_than_zero_count++;
                            if ($radicado_compras->has_vidrios == 3) {
                                $has_equals_three_count++;
                            }
                        }
                        if ($radicado_compras->has_paneles > 0) {
                            $has_greater_than_zero_count++;
                            if ($radicado_compras->has_paneles == 3) {
                                $has_equals_three_count++;
                            }
                        }

                        if ($has_greater_than_zero_count > 0 && $has_greater_than_zero_count == $has_equals_three_count) {
                            $radicado = radicaciones::find($datos -> id);
                            if ($radicado) {
                                $radicado -> gestion_compras = 1;
                                $radicado->updated_at=$fechaTime;
                                $radicado -> save();
                            }
                        }
                    }
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"La gestión en almacén se ha finalizado correctamente.","Tipo"=>"success"];
        } catch(\Exception $e) {
            // dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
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
    public function ActualizarRadicadoCompras() {
        // $idRadicado
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $datos = json_decode($_POST['data']);
        $fechaTime = date("Y-m-d H:i:s");
        $idRadicado = $datos->id;
        $asunto="";
        try {
            $consecutivo="";
            $registro=radicaciones::find($idRadicado);
            if ($registro) {
                $consecutivo=$registro->consecutivo;
            }

            $radicado = DB::table('radicaciones as R')
                        ->select([
                            'R.idTipo',
                            DB::raw('(SELECT COUNT(RA.id) FROM accesorios_radicaciones RA WHERE RA.idRadicacion = R.id) as existeAccesorios'),
                            DB::raw('(SELECT COUNT(AD1.id) FROM ingenierias_adjuntos AD1 WHERE AD1.id_radicacion = R.id AND AD1.tipo_documento = 5) as adjuntosAccesorios'),
                            DB::raw('(SELECT COUNT(RP.id) FROM perfiles_radicaciones RP WHERE RP.idRadicacion = R.id) as existePerfiles'),
                            DB::raw('(SELECT COUNT(AD2.id) FROM ingenierias_adjuntos AD2 WHERE AD2.id_radicacion = R.id AND AD2.tipo_documento = 6) as adjuntosPerfiles'),
                            DB::raw('(SELECT COUNT(RV1.id) FROM vidrios_paneles_radicaciones RV1 WHERE RV1.idRadicacion = R.id AND RV1.tipo_opcion = "1") as existeVidrios'),
                            DB::raw('(SELECT COUNT(AD3.id) FROM ingenierias_adjuntos AD3 WHERE AD3.id_radicacion = R.id AND AD3.tipo_documento = 7) as adjuntosVidrios'),
                            DB::raw('(SELECT COUNT(RV2.id) FROM vidrios_paneles_radicaciones RV2 WHERE RV2.idRadicacion = R.id AND RV2.tipo_opcion = "2") as existePaneles'),
                            DB::raw('(SELECT COUNT(AD4.id) FROM ingenierias_adjuntos AD4 WHERE AD4.id_radicacion = R.id AND AD4.tipo_documento = 8) as adjuntosPaneles')
                        ])
                        ->where('R.id', '=', $idRadicado)
                        ->get()
                        ->first();
            // dd($radicado['existeAccesorios']);
            if ($radicado) {
                $accesorios = ($radicado->existeAccesorios > 0 || $radicado->adjuntosAccesorios > 0) ? 2 : 0;
                $perfiles = ($radicado->existePerfiles > 0 || $radicado->adjuntosPerfiles > 0) ? 2 : 0;
                $vidrios = ($radicado->existeVidrios > 0 || $radicado->adjuntosVidrios > 0) ? 2 : 0;
                $paneles = ($radicado->existePaneles > 0 || $radicado->adjuntosPaneles > 0) ? 2 : 0;
                //obtener correos de responsables
                $correosResponsables=[];
                // array_push($correosResponsables,'hasbelcaro@yahoo.com');
                $registroResponsable = responsables_almacenes::first();

                $usersCompras = User::whereHas('roles', function ($query) {
                    $query->where('name', 'compras');
                })->pluck('email')->toArray();

                $usersAlmacenAccesorios = User::whereHas('roles', function ($query) {
                    $query->where('name', 'almacenAccesorios');
                })->pluck('email')->toArray();

                // $usersAlmacenPerfiles = User::whereHas('roles', function ($query) {
                //     $query->where('name', 'almacenPerfiles');
                // })->pluck('email')->toArray();
                $usersAlmacenPerfiles = User::whereHas('roles', function ($query) {
                    $query->whereIn('name', ['almacenPerfiles', 'almacen_aluminio']);
                })->pluck('email')->toArray();

                // $usersAlmacenVidrios = User::whereHas('roles', function ($query) {
                //     $query->where('name', 'almacenVidrios');
                // })->pluck('email')->toArray();
                $usersAlmacenVidrios = User::whereHas('roles', function ($query) {
                    $query->whereIn('name', ['almacenVidrios', 'supervisor_vidrio']);
                })->pluck('email')->toArray();

                $usersAlmacenPaneles = User::whereHas('roles', function ($query) {
                    $query->where('name', 'almacenPaneles');
                })->pluck('email')->toArray();

                $correosResponsables = array_merge($correosResponsables, $usersCompras, $usersAlmacenAccesorios, $usersAlmacenPerfiles, $usersAlmacenVidrios, $usersAlmacenPaneles);

                radicaciones_compras::updateOrCreate(
                    ['idRadicacion'=>$idRadicado],
                    [
                        'idRadicacion'=>$idRadicado,
                        'has_accesorios'=>$accesorios,
                        'has_perfiles'=>$perfiles,
                        'has_vidrios'=>$vidrios,
                        'has_paneles'=>$paneles,
                        'update_at'=>$fechaTime
                    ]
                );

                $cuerpoHmtl="";
                $asunto='Nuevo radicado - Compras '.$consecutivo;
                $cuerpoHmtl="<p>Se ha habilitado un nuevo radicado en el sistema. Se puede proceder con la gestión de materiales necesaria para este radicado.</p>";
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"La gestión en almacén se ha finalizado correctamente.","Tipo"=>"success","correosResponsables"=>$correosResponsables,"asunto"=>$asunto,"cuerpoHmtl"=>$cuerpoHmtl, "consecutivoRadicado"=>$consecutivo];
        } catch (\Throwable $th) {
            // throw $th;
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }

    public function ActualizarCompras() {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        // $datos = json_decode($_POST['data']);
        $fechaTime = date("Y-m-d H:i:s");

        try {
            $radicados = radicaciones::where('estado','!=','6')
                ->where('gestion_compras','=','0') // Pendiente
                // ->where('gestion_compras','=','1') // Gestionado
                ->where('enviado','=','1') // Enviado ing
                // ->where('enviado','=','2') // Enviado compras
                ->whereIn('estado',[4,9,10]) // Ok ing
                ->where('idCliente','!=','241')
                // ->where('id','=','2177')
                ->pluck('id')
                ->all();

            // dd($radicados);
            $cont = 0;
            foreach($radicados as $key) {
                $radicado = DB::table('radicaciones as R')
                    ->select([
                        'R.idTipo',
                        DB::raw('(SELECT COUNT(RA.id) FROM accesorios_radicaciones RA WHERE RA.idRadicacion = R.id) as existeAccesorios'),
                        DB::raw('(SELECT COUNT(AD1.id) FROM ingenierias_adjuntos AD1 WHERE AD1.id_radicacion = R.id AND AD1.tipo_documento = 5) as adjuntosAccesorios'),
                        DB::raw('(SELECT COUNT(RP.id) FROM perfiles_radicaciones RP WHERE RP.idRadicacion = R.id) as existePerfiles'),
                        DB::raw('(SELECT COUNT(AD2.id) FROM ingenierias_adjuntos AD2 WHERE AD2.id_radicacion = R.id AND AD2.tipo_documento = 6) as adjuntosPerfiles'),
                        DB::raw('(SELECT COUNT(RV1.id) FROM vidrios_paneles_radicaciones RV1 WHERE RV1.idRadicacion = R.id AND RV1.tipo_opcion = "1") as existeVidrios'),
                        DB::raw('(SELECT COUNT(AD3.id) FROM ingenierias_adjuntos AD3 WHERE AD3.id_radicacion = R.id AND AD3.tipo_documento = 7) as adjuntosVidrios'),
                        DB::raw('(SELECT COUNT(RV2.id) FROM vidrios_paneles_radicaciones RV2 WHERE RV2.idRadicacion = R.id AND RV2.tipo_opcion = "2") as existePaneles'),
                        DB::raw('(SELECT COUNT(AD4.id) FROM ingenierias_adjuntos AD4 WHERE AD4.id_radicacion = R.id AND AD4.tipo_documento = 8) as adjuntosPaneles')
                    ])
                    ->where('R.id', '=', $key)
                    ->get()
                    ->first();

                // dd($radicado);

                if($radicado) {
                    $accesorios = ($radicado->existeAccesorios > 0 || $radicado->adjuntosAccesorios > 0) ? 2 : 0;
                    $perfiles = ($radicado->existePerfiles > 0 || $radicado->adjuntosPerfiles > 0) ? 2 : 0;
                    $vidrios = ($radicado->existeVidrios > 0 || $radicado->adjuntosVidrios > 0) ? 2 : 0;
                    $paneles = ($radicado->existePaneles > 0 || $radicado->adjuntosPaneles > 0) ? 2 : 0;

                    // dd($accesorios,$perfiles);

                    // radicaciones_compras::updateOrCreate(
                    //     ['idRadicacion'=>$key],
                    //     [
                    //     'idRadicacion'=>$key,
                    //     'has_accesorios'=>$accesorios,
                    //     'has_perfiles'=>$perfiles,
                    //     'has_vidrios'=>$vidrios,
                    //     'has_paneles'=>$paneles,
                    //     'update_at'=>$fechaTime
                    // ]);

                    $cont++;
                }
            }

            // dd($radicados);

        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }

        return $cont;
    }

    public function EnviarRadicadoAlmacen() {
        $datos = json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");

        try {
            $radicado_compras = radicaciones_compras::where('idRadicacion', $datos->idRadicado)->first();

            if ($datos -> almacen == 'accesoriosPerfiles') {
                if ($radicado_compras->has_accesorios > 0) {
                    $radicado_compras->has_accesorios = 4;
                    $radicado_compras->fha_accesorios=$fechaTime;
                }

                if ($radicado_compras->has_perfiles > 0) {
                    $radicado_compras->has_perfiles = 4;
                    $radicado_compras->fha_perfiles=$fechaTime;
                }
            }

            if ($datos -> almacen == 'vidrioPaneles') {
                if ($radicado_compras->has_vidrios > 0) {
                    $radicado_compras->has_vidrios = 4;
                    $radicado_compras->fha_vidrios=$fechaTime;
                }

                if ($radicado_compras->has_paneles > 0) {
                    $radicado_compras->has_paneles = 4;
                    $radicado_compras->fha_paneles=$fechaTime;
                }
            }

            $radicado_compras->save();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se envió el radicado a almacén correctamente","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }
    public function ListarSolicitudesRadicado(){
        $datos = json_decode($_POST['data']);
        $id_radicado = $datos->id_radicado ?? null;
        $solicitudes_materiales = [];
        try{
            $solicitudes_materiales = DB::table('solicitudes_materiales')
                ->join('ordenes_produccion_radicados', 'ordenes_produccion_radicados.id', '=', 'solicitudes_materiales.id_orden_produccion')
                ->join('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->leftJoin('users', 'users.id', '=', 'solicitudes_materiales.id_usuario_crea')
                ->select(
                    'solicitudes_materiales.id',
                    'solicitudes_materiales.consecutivo',
                    'solicitudes_materiales.fecha',
                    'solicitudes_materiales.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'solicitudes_materiales.id_orden_produccion',
                    'ordenes_produccion_radicados.orden_produccion',
                    'users.name as nombre_solicitante',
                    'solicitudes_materiales.is_recibido',
                )
                ->where('solicitudes_materiales.id_radicado', $id_radicado)
                // ->distinct()
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo las solicitudes materiales correctamente","Tipo"=>"success","solicitudes_materiales"=>$solicitudes_materiales];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }

    public function EnviarMaterial()
    {
        $datos = json_decode($_POST['data']);
        $userId = Auth::id();
        $fechaActual = date("Y-m-d");
        $fechaHoraActual = date("Y-m-d H:i:s");
        try {
            // Insertar en detalles

            DB::table('solicitudes_materiales_lines_detalles')->insert([
                'id_solicitud_material_line' => $datos->id_solicitud_material_line,
                'tipo' => 1,
                'fecha' => $fechaActual,
                'cantidad' => $datos->cantidad,
                'id_usuario_crea' => $userId,
                'id_usuario_modifica' => $userId,
                'created_at' => $fechaHoraActual,
                'updated_at' => $fechaHoraActual,
            ]);

            // Obtener id_solicitud_material y actualizar la línea
            $line = DB::table('solicitudes_materiales_lines')
                ->select('id_solicitud_material')
                ->where('id', $datos->id_solicitud_material_line)
                ->first();

            DB::table('solicitudes_materiales_lines')
                ->where('id', $datos->id_solicitud_material_line)
                ->update([
                    'estado' => $datos->estado,
                    'id_usuario_modifica' => $userId,
                    'updated_at' => $fechaHoraActual,
                ]);

            // Verificar si todas las líneas están completadas
            $allLinesCompleted = !DB::table('solicitudes_materiales_lines')
                ->where('id_solicitud_material', $line->id_solicitud_material)
                ->whereNotIn('estado', [3, 4])
                ->exists();

            // Actualizar estado de la solicitud principal
            DB::table('solicitudes_materiales')
                ->where('id', $line->id_solicitud_material)
                ->update([
                    'is_recibido' => 0,
                    'estado' => $allLinesCompleted ? 3 : 2,
                    'updated_at' => $fechaHoraActual,
                    'id_usuario_modifica' => $userId,
                ]);

            // Obtener todos los registros de solicitudes_materiales_lines_detalles por id_solicitud_material_line
            $solicitudes_materiales_lines_detalles = DB::table('solicitudes_materiales_lines_detalles as sd')
                ->leftJoin('users', 'sd.id_usuario_crea', '=', 'users.id')
                ->where('sd.id_solicitud_material_line', $datos->id_solicitud_material_line)
                ->where('sd.tipo', 1)
                ->select(
                    'sd.id',
                    'sd.fecha',
                    'sd.cantidad',
                    'users.name as nombre_responsable'
                )
                ->get();
            return json_encode([
                "Titulo" => "Éxito",
                "Respuesta" => "El material se envió correctamente.",
                "Tipo" => "success",
                "solicitudes_materiales_lines_detalles" => $solicitudes_materiales_lines_detalles,
                "estado_solicitud" => $allLinesCompleted ? 3 : 2
            ]);
        } catch (\Throwable $th) {
            return json_encode([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.",
                "Tipo" => "error"
            ]);
        }
    }
    public function EnviarMaterialSeleccionado()
    {
        $datos = json_decode($_POST['data']);
        $userId = Auth::id();
        $fechaActual = date("Y-m-d");
        $fechaHoraActual = date("Y-m-d H:i:s");

        DB::beginTransaction();

        try {
            $idSolicitud = null;
            $detallesPorLinea = [];

            foreach ($datos->registros as $registro) {
                // Insertar en detalles
                DB::table('solicitudes_materiales_lines_detalles')->insert([
                    'id_solicitud_material_line' => $registro->id_solicitud_material_line,
                    'tipo'=> 1,
                    'fecha' => $fechaActual,
                    'cantidad' => $registro->cantidad,
                    'id_usuario_crea' => $userId,
                    'id_usuario_modifica' => $userId,
                    'created_at' => $fechaHoraActual,
                    'updated_at' => $fechaHoraActual,
                ]);

                // Obtener ID solicitud una sola vez
                if (is_null($idSolicitud)) {
                    $line = DB::table('solicitudes_materiales_lines')
                        ->select('id_solicitud_material')
                        ->where('id', $registro->id_solicitud_material_line)
                        ->first();
                    $idSolicitud = $line->id_solicitud_material;
                }

                // Actualizar línea
                DB::table('solicitudes_materiales_lines')
                    ->where('id', $registro->id_solicitud_material_line)
                    ->update([
                        'estado' => $registro->estado,
                        'id_usuario_modifica' => $userId,
                        'updated_at' => $fechaHoraActual,
                    ]);

                // Obtener detalles actualizados para esta línea
                $detalles = DB::table('solicitudes_materiales_lines_detalles as sd')
                    ->leftJoin('users', 'sd.id_usuario_crea', '=', 'users.id')
                    ->where('sd.id_solicitud_material_line', $registro->id_solicitud_material_line)
                    ->where('sd.tipo', 1)
                    ->select(
                        'sd.id',
                        'sd.fecha',
                        'sd.cantidad',
                        'users.name as nombre_responsable'
                    )
                    ->get();

                $detallesPorLinea[$registro->id_solicitud_material_line] = $detalles;
            }

            // Verificar si toda la solicitud está completada
            $completada = !DB::table('solicitudes_materiales_lines')
                ->where('id_solicitud_material', $idSolicitud)
                ->whereNotIn('estado', [3, 4])
                ->exists();

            DB::table('solicitudes_materiales')
                ->where('id', $idSolicitud)
                ->update([
                    'estado' => $completada ? 3 : 2,
                    'updated_at' => $fechaHoraActual,
                    'id_usuario_modifica' => $userId,
                    'is_recibido' => 0,
                ]);

            DB::commit();

            return response()->json([
                "Titulo" => "Éxito",
                "Respuesta" => "Los materiales fueron enviados correctamente.",
                "Tipo" => "success",
                "estado_solicitud" => $completada ? 3 : 2,
                "solicitudes_materiales_lines_detalles" => $detallesPorLinea,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.",
                "Tipo" => "error"
            ]);
        }

    }
}
