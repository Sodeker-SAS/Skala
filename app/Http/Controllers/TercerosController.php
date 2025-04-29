<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\terceros;
use App\Models\obras;
use App\Models\User;
use App\Models\contratos;
use App\Models\contratos_participantes;
use App\Models\terceros_adjuntos;
use App\Http\Controllers\FileTransferController;
use App\Services\NasStorageService;
use Carbon\Carbon;
class TercerosController extends Controller
{
    protected NasStorageService $nas;

    public function __construct(NasStorageService $nas)
    {
        $this->nas = $nas;
    }
    
    public function index()
    {
        return view('terceros.index');
    }

    public function Listar() {
        $terceros="";
        $municipios="";
        $tiposIdentificacion=""; 
        $Tipouser ="";
        $idActual = "";
        try{ 
            $Tipouser = Auth::user()->roles->first()->name;
            $idActual = Auth::user()->id;
            $terceros =  DB::table('terceros')
                        ->select([
                            'id',
                            'identificacion',
                            'dv',
                            'nombres',
                            'apellidos',
                            'estado',
                            'check_sagrilaft',
                            'razon_social',
                            'nombre_contacto',
                            'tipoIdentificacion',
                            'telefono'])
                        ->where('identificacion','<>',null)
                        ->get();
            // foreach ($terceros as $key ) {
            //     $reg=terceros::find($key->id);
            //     $ident=$this->limpiar_identificacion($reg->identificacion);
            //     $reg->save();
            // }
            $municipios = DB::table('municipios')
                        ->distinct()
                        ->leftJoin('departamentos', 'departamentos.id_departamento', '=', 'municipios.departamento_id')
                        ->selectRaw('municipios.*, departamentos.departamento')
                        ->get();
            $tiposIdentificacion = DB::table('tipo_identificaciones')
                        ->selectRaw('id,descripcion')
                        ->get();
            // Obtener la fecha actual
            $fechaActual = Carbon::now()->toDateString();
            // Filtrar y eliminar los registros anteriores a la fecha actual

            // Obtén la fecha de ayer
            $fechaAyer = Carbon::yesterday();
            // Realiza la eliminación
            DB::table('terceros')
                ->whereDate('fechaCrea', '<=', $fechaAyer->toDateString())
                ->where('nombreCompletoBusqueda','=','')
                ->delete();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","terceros"=>$terceros,"municipios"=>$municipios,
            "tiposIdentificacion"=>$tiposIdentificacion,
            "Tipouser"=> $Tipouser,
            "idActual"=>$idActual];
        } catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","terceros"=>$terceros,"municipios"=>$municipios,"tiposIdentificacion"=>$tiposIdentificacion,
            "Tipouser"=> $Tipouser,
            "idActual"=>$idActual]; 
        }
        return json_encode($mensaje);
    }

    public function Eliminar(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = terceros::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    public function Crear() {
        $datos=json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $idsRolDireccionCalidad = [];
        $destinatariosArray = [];

        try{
            $Existe = terceros::where('identificacion', $datos->identificacion)->first();

            if ($Existe) {
                $mensaje = ["Titulo"=>"Información","Respuesta"=>"No se puede guardar por que la identificación ya se encuentra en el sistema","Tipo"=>"info"]; 
            } else {
                $tercero=terceros::find($datos->id); 
                $tercero->estado=$datos->estado; 
                $tercero->nombres=$datos->nombres; 
                $tercero->apellidos=$datos->apellidos; 
                $tercero->tipoIdentificacion=$datos->tipoIdentificacion; 
                $tercero->identificacion=$this->limpiar_identificacion($datos->identificacion); 
                $tercero->telefono=$datos->telefono; 
                $tercero->email=$datos->email; 
                $tercero->municipio=$datos->municipio; 
                $tercero->direccion=$datos->direccion; 
                $tercero ->razon_social = $datos -> razonSocial;
                $tercero ->nombre_contacto = $datos -> nombreContacto;
                $tercero ->nombreCompletoBusqueda = $datos -> nombres . ' ' . $datos -> apellidos . ' ' . $datos -> razonSocial . ' ' . $this->limpiar_identificacion($datos -> identificacion);
                $tercero->dv=$datos->dv; 
                $tercero->save();  
                // Obtén el registro del modelo Tercero por su ID
                $tercero = terceros::find($datos->id);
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
                    $tercero->updated_at=$fechaTime;
                    $tercero->save();
                }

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
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success", "destinatariosArray" => $destinatariosArray];
            }

        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"];
            dd($e);
        }
        return json_encode($mensaje);
    }

    public function Mostrar() {
        $datos = json_decode($_POST['data']);
        $tercero="";
        try {
            $tercero=terceros::find($datos->id);
            // dd($tercero);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","tercero"=>$tercero]; 
        } catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error","tercero"=>$tercero]; 
        }
        return json_encode($mensaje);
    }

    public function Actualizar() {
        $datos=json_decode($_POST['data']);
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        try {
            $tercero=terceros::find($datos->id); 
            $tercero->estado=$datos->estado; 
            $tercero->nombres=$datos->nombres; 
            $tercero->apellidos=$datos->apellidos; 
            $tercero->tipoIdentificacion=$datos->tipoIdentificacion; 
            $tercero->identificacion=$this->limpiar_identificacion($datos->identificacion); 
            $tercero->telefono=$datos->telefono; 
            $tercero->email=$datos->email; 
            $tercero->municipio=$datos->municipio; 
            $tercero->direccion=$datos->direccion; 
            $tercero -> razon_social = $datos -> razonSocial;
            $tercero -> nombre_contacto = $datos -> nombreContacto;
            $tercero -> nombreCompletoBusqueda = $datos -> nombres . ' ' . $datos -> apellidos . ' ' . $datos -> razonSocial . ' ' . $this->limpiar_identificacion($datos -> identificacion);
            $tercero->dv=$datos->dv; 
            $tercero->save();     
            // Obtén el registro del modelo Tercero por su ID
            $tercero = terceros::find($datos->id);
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
                $tercero->updated_at=$fechaTime;
                $tercero->save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success"]; 
        } catch(\Exception $e) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se actualizó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function obtenerIdCreacionTercero()
    {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $nombreUsuario = Auth::user()->name;
        $IdUsuarioCrea = Auth::user()->id;
        $fecha = date("Y-m-d");
        $fechaTime = date("Y-m-d H:i:s");
        $idCreacion="";
        try {
            //obtener id de creacion
            $tercero=terceros::create([ 
                'idUsuarioCrea'=>$IdUsuarioCrea,
                'fechaCrea'=>$fecha,
                'estado'=>1,
                'created_at'=>$fechaTime
            ]);
            if ($tercero) {
                $idCreacion = terceros::all()->last()->id;
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se actualizó el registro de manera correcta","Tipo"=>"success","idCreacion"=> $idCreacion]; 
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    // public function guardarArchivoTercero(Request $request)
    // {
    //     $request = Request::capture(); // Captura la instancia de la solicitud actual
    //     $host = $request->getHost();
    //     $hostWithProtocol = $request->getSchemeAndHttpHost();
    //     // dd($hostWithProtocol);
    //     try {
    //         // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
    //         $string = $request->data;
    //         $datos = json_decode($string);
    //         if ($request->hasFile('fileDato')) {
    //             $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
    //             //cargar archivo a amazon s3
    //             $file = $request->file('fileDato');                
    //             // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');                
    //             $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
    //             $nombreDelArchivo=$this->quitarAcentos($nombreDelArchivo);
    //             $extension = $request->file('fileDato')->getClientOriginalExtension();
    //             $tamañoEnBytes = $file->getSize();
    //             $tamañoEnMegas = $tamañoEnBytes / 1048576;
    //             $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
    //             $path = $request->file('fileDato')->storeAs('documentos', $compPic1);
    //             $parteUrl=$hostWithProtocol.'/storage/documentos/';
    //             terceros_adjuntos::create([
    //                 'nombre'=>$datos->nombre,
    //                 'url'=> $parteUrl.$compPic1,
    //                 'extension'=>$extension,
    //                 'idTercero'=>$datos->idTercero,
    //                 'fechaVigencia'=>$datos->fecha,
    //                 'conFecha'=>$datos->confecha,
    //                 'tamanomb'=>round($tamañoEnMegas, 2),
    //                 'temporal'=>1,
    //             ]);
    //             // Genera las rutas del archivo local y remoto
    //             $localFilePath = storage_path('app') . '/documentos/' . $compPic1; // Ajusta esta ruta según la estructura de tu proyecto
    //             $remoteFilePath = '/Skala/' . $compPic1; // Ajusta esta ruta según tus necesidades en Synology
    //             $fileController= new FileTransferController();
    //             $fileConect=$fileController->transferToSynology($request,$localFilePath,$remoteFilePath);

    //             // dd($fileConect);
    //             $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargo el archivo de manera correcta","Tipo"=>"success","fileConect"=>$fileConect]; 
    //         } else if ($request->hasFile('file')) {
    //                 $nombreCompletoArchvio = $request->file('file')->getClientOriginalName();
    //                 //cargar archivo a amazon s3
    //                 $file = $request->file('file');
    //                 // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');
    //                 $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
    //                 $nombreDelArchivo=$this->quitarAcentos($nombreDelArchivo);
    //                 $extension = $request->file('file')->getClientOriginalExtension();
    //                 $tamañoEnBytes = $file->getSize();
    //                 $tamañoEnMegas = $tamañoEnBytes / 1048576;
    //                 $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
    //                 $path = $request->file('file')->storeAs('documentos', $compPic1);
    //                 $parteUrl=$hostWithProtocol.'/storage/documentos/';
    //                 terceros_adjuntos::create([
    //                     'nombre'=>$nombreDelArchivo,
    //                     'url'=> $parteUrl.$compPic1,
    //                     'extension'=>$extension,
    //                     'idTercero'=>$datos->idTercero,
    //                     // 'fechaVigencia'=>$datos->fecha,
    //                     // 'conFecha'=>$datos->confecha,
    //                     'tamanomb'=>round($tamañoEnMegas, 2),
    //                     'temporal'=>$datos->temporal,
    //                 ]);
    //                   // Genera las rutas del archivo local y remoto
    //                 //   storage_path('app') .
    //             // $localFilePath =  'storage/documentos/' . $compPic1; // Ajusta esta ruta según la estructura de tu proyecto
    //             // $remoteFilePath = '/Skala/' . $compPic1; // Ajusta esta ruta según tus necesidades en Synology

    //             //  // Validar y almacenar el archivo localmente
    //             // $localFilePath = $request->file('file')->store('documentos');
    //             // // Definir la ruta remota en Synology donde deseas guardar el archivo
    //             // $remoteFilePath = '/Skala/' . $request->file('file')->getClientOriginalName();


    //             $localFilePath = $file->getPathname(); // Obtener la ruta local del archivo
    //             $remoteFilePath = '/Skala/' . $file->getClientOriginalName(); // Ruta remota en Synology

                


    //             $fileController= new FileTransferController();
    //             // $fileConect=$fileController->transferToSynology($request,$file,$remoteFilePath);
    //             $fileConect=$fileController->transferToSynology($request,$localFilePath, $remoteFilePath);
    //             // dd($fileConect);
    //                 $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se cargo el archivo de manera correcta","Tipo"=>"success","fileConect2"=>$fileConect]; 
    //         } else {
    //             $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"Por favor seleccione un archivo","Tipo"=>"warning"]; 
    //         }
    //         // $usuarios->logo = 'storage/documentos/' . $compPic1;
    //     } catch (\Throwable $th) {
            
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error"]; 
    //     }
    //     return json_encode($mensaje);
    // }

    public function guardarArchivoTercero(Request $request) {

        $hostWithProtocol = $request->getSchemeAndHttpHost();

        try {

            $request->validate([
                'file' => 'required|file',
                'data' => 'required|string',
            ]);

            $string = $request->data;
            $datos = json_decode($string);
            $id_tercero = $datos->idTercero;

            if ($request->hasFile('file')) {
                $nombreCompletoArchivo = $request->file('file')->getClientOriginalName();
                $file = $request->file('file');

                $nombreDelArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                $nombreDelArchivo = $this->quitarAcentos($nombreDelArchivo);
                $extension = $file->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;

                $path = 'Terceros/' . $id_tercero . '/' ;

                // Llamada al servicio (lanza ValidationException o RuntimeException)
                $urlNas = $this->nas->upload($path, $file);

                terceros_adjuntos::create([
                    'nombre'         => $nombreDelArchivo,
                    'url'            => null,
                    'extension'      => $extension,
                    'idTercero'      => $id_tercero,
                    'fechaVigencia'  => date('Y-m-d'),
                    'conFecha'       => 1,
                    'tamanomb'       => round($tamañoEnMegas, 2),
                    'temporal'       => 1,
                    'url_nas'       => $urlNas,
                ]);

                $mensaje = [
                    "Titulo"    => "Éxito",
                    "Respuesta" => "Se cargó el archivo de manera correcta",
                    "Tipo"      => "success"
                ];
            } else {
                $mensaje = [
                    "Titulo"    => "Alerta",
                    "Respuesta" => "Por favor seleccione un archivo",
                    "Tipo"      => "warning"
                ];
            }
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"    => "Error",
                "Respuesta" => "Algo salió mal, contacte al administrador del sistema",
                "Tipo"      => "error",
                "Error"     => $th->getMessage()
            ];
        }

        return response()->json($mensaje);
    }


    public function ListarArchivosTerceros() {
        $datos=json_decode($_POST['data']);
        $listarAdjuntos="";
        try{ 
            $listarAdjuntos=DB::table('terceros_adjuntos')
                            ->where('idTercero','=',$datos->idTercero)
                            ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","listarAdjuntos"=>$listarAdjuntos]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","listarAdjuntos"=>$listarAdjuntos]; 
        }
        return json_encode($mensaje);       
    }
    public function ActualizarArchivoTercero(Request $request)
    {
        $request = Request::capture(); // Captura la instancia de la solicitud actual
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost(); 
        try {
            // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
            $string = $request->data;
            $datos = json_decode($string);
            if ($request->hasFile('fileDato')) {
                $nombreCompletoArchvio = $request->file('fileDato')->getClientOriginalName();
                //cargar archivo a amazon s3
                $file = $request->file('fileDato');                
                // $paths3 = Storage::disk('s3')->put('uploads', $file, 'public');                
                $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                $nombreDelArchivo=$this->quitarAcentos($nombreDelArchivo);
                $extension = $request->file('fileDato')->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
                $path = $request->file('fileDato')->storeAs('documentos', $compPic1);
                $parteUrl=$hostWithProtocol.'/storage/documentos/';
                $registro=terceros_adjuntos::find($datos->idAdjunto);
                $registro->nombre=$datos->nombre;
                $registro->url= $parteUrl.$compPic1;
                $registro->extension=$extension;
                $registro->idTercero=$datos->idTercero;
                $registro->fechaVigencia=$datos->fecha;
                $registro->conFecha=$datos->confecha;
                $registro->tamanomb= round($tamañoEnMegas, 2);
                $registro->save();

                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se Actualizó el archivo de manera correcta","Tipo"=>"success"]; 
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
    public function EliminarAdjunto(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = terceros_adjuntos::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }
    public function MostrarInformacionArchivo()
    {
        $datos=json_decode($_POST['data']);
        $adjunto="";
        try{
            $adjunto = terceros_adjuntos::find($datos->id);            
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizo la consulta correctamente ","Tipo"=>"success","adjunto"=>$adjunto]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","adjunto"=>$adjunto]; 
        }
        return json_encode($mensaje);
    }
    public function importarJsonTerceros()
    {
        // Ruta al archivo JSON
        $jsonFilePath = public_path('terceros.json');
        // Leer el contenido del archivo JSON
        $jsonData = file_get_contents($jsonFilePath);
        // Convertir el contenido JSON en un array
        // $data = json_decode($jsonData, true);
        $arrayJson = json_decode($jsonData, true);
        $arrayJson = array_values($arrayJson);
        //  dd($arrayJson[0]);
        // echo '<pre>';
        foreach ($arrayJson[0] as $key ) {
            // dd($key['identificacion']);
            $identificacion=$key['identificacion'];
            $tipo_identificacion=$key['tipo_identificacion'];
            $razon_social=$key['razon_social'];
            $email=$key['email'];
            // $telefono=$key['telefono'];
            $municipio=$key['municipio'];
            $departamento=$key['departamento'];
            $direccion=$key['direccion'];
            if (isset($key['nombres'])) {
                $nombres=$key['nombres'];
            }else {
                $nombres='';
            }
            if (isset($key['apellidos'])) {
                $apellidos=$key['apellidos'];
            } else {
                $apellidos='';
            }
            if (isset($key['telefono'])) {
                $telefono=$key['telefono'];
            }else {
                $telefono='';
            }
            // dd($municipio);
            $municipiosEncontrados = DB::table('municipios')
                                ->where('municipio', 'LIKE', '%' . $municipio . '%')
                                ->get();
            // dd($municipiosEncontrados);
            if (count($municipiosEncontrados) > 0) {
                # code...
                $idMunicipio=$municipiosEncontrados[0]->id_municipio;
            }else {
                $idMunicipio=0;
            }
            //  dd($idMunicipio);
            terceros::updateOrCreate([
                'identificacion'=>$identificacion
            ],[
                'telefono'=>$telefono,
                'nombres'=>$nombres,
                'apellidos'=>$apellidos,
                'email'=>$email,
                'municipio'=>$idMunicipio,
                'direccion'=>$direccion,
                'razon_social'=>$razon_social,
                'tipoIdentificacion'=>$tipo_identificacion,
                'nombreCompletoBusqueda'=>$nombres.' '.$apellidos.' '.$razon_social.' '.$this->limpiar_identificacion($identificacion)
            ]);
        }
        return 'ok';
    }
    public function importarJsonObrasClientesContratos()
    {
        // Ruta al archivo JSON
        $jsonFilePath = public_path('contratos.json');
        // Leer el contenido del archivo JSON
        $jsonData = file_get_contents($jsonFilePath);
        // Convertir el contenido JSON en un array
        // $data = json_decode($jsonData, true);
        $arrayJson = json_decode($jsonData, true);
        $arrayJson = array_values($arrayJson);
        // dd($arrayJson);
        // echo '<pre>';
        foreach ($arrayJson as $key ) {
            //obtener el id de la obra 
            $nombreObra=$key['NOMBRE OBRA'];
            $identificacionCliente=$key['IDENTIFICACIÓN CLIENTE'];
            $obras = DB::table('obras')
                            ->where('nombre', 'LIKE', '%' . $nombreObra . '%')
                            ->get();
            //    dd($obras);
            if (count($obras) > 0) {
                $idObra=$obras[0]->id;
                $registroCliente=terceros::where('identificacion',$identificacionCliente)->get();
                // dd($registroCliente);
                $idTercero=$registroCliente[0]->id;
                $nombreCompletoBusqueda=$registroCliente[0]->nombreCompletoBusqueda;
                //  dd($nombreCompletoBusqueda);
                $registroObra=obras::find($idObra);
                // dd($registroObra);
                $registroObra->idTercero=$idTercero;
                $registroObra->save();
                $affected = DB::table('contratos')
                            ->where('idObra', $idObra)
                            ->update([
                                'idCliente' => $idTercero,
                                'nombreCliente'=>trim($nombreCompletoBusqueda)
                            ]);
            }
        }
        return 'ok';
    }
    public function quitarAcentos($texto) {
        $acentos = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'ñ' => 'n', 'Ñ' => 'N',
        ];
        return strtr($texto, $acentos);
    }


    public function importarJsonTercerosObras()
    {


        try {


            
            // $registrosObras=DB::table('obras')
        // ->selectRaw('id,nombre')
        // ->get();

        // foreach ($registrosObras as $key ) {
        //     $record=obras::find($key->id);
        //     $record->nombre=strtoupper($key->nombre);
        //     $record->save();
        // }

        // $registrosContratos=DB::table('contratos')
        // ->selectRaw('id,radicado,idLinea')
        // ->where('radicado','<>',null)
        // // ->where('consecutivo','=',null)
        // ->get();

        
        // foreach ($registrosContratos as $key ) {
        //     $record=contratos::find($key->id);
        //     $cantidadCaracteresRadicado=strlen(trim($record->radicado));
        //     if ($cantidadCaracteresRadicado >= 7) {
        //         $record->consecutivo=$record->radicado;
        //     }else{

        //         $parte1=$key->idLinea;
        //         $parte2=str_pad(trim($record->radicado), 6, '0', STR_PAD_LEFT);
        //         $record->consecutivo=$parte1.$parte2;
        //     }
            
        //     // $record->nombre=strtoupper($key->nombre);
        //     $record->save();
        // }
        // dd('llega');
        // Ruta al archivo JSON
        $jsonFilePath = public_path('importacionskala.json');
        // Leer el contenido del archivo JSON
        $jsonData = file_get_contents($jsonFilePath);
        // Convertir el contenido JSON en un array
        // $data = json_decode($jsonData, true);
        $arrayJson = json_decode($jsonData, true);
        $arrayJson = array_values($arrayJson);



        // $arrayTerceros=[];
        // foreach ($arrayJson as $key ) {
        //     $identificacion = isset($key['IDENTIFICACIONCLIENTE']) ? $key['IDENTIFICACIONCLIENTE'] : null;
        //     $arrayIdentificacion=explode('-',$identificacion);
        //     $identificacion= $arrayIdentificacion[0];
        //     // dd($identificacion);

        //     if (count($arrayIdentificacion)>1) {
        //         # code...
        //         $dv=$arrayIdentificacion[1];
        //     }else{
        //         $dv=null;
        //     }
        //     // dd($identificacion);
        //     $registroT=DB::table('terceros')
        //             ->selectRaw('identificacion,count(id)  as contador')
        //             ->where('identificacion','like', $identificacion.'%')  
        //             ->where('identificacion', '!=', $identificacion)
        //              ->havingRaw('contador > 0' )
        //             ->get();
        //     if ( count($registroT) > 0 ) {
        //     //    dd($registroT[0]);

        //        array_push($arrayTerceros,$registroT[0]);
        //     }

          
        // }

        // // dd($arrayJson);
        // //  dd($arrayJson[0]);
        // // echo '<pre>';
        // dd($arrayTerceros);

        $contadorObraInsertada=0;
        $contadorterceros=0;
        foreach ($arrayJson as $key ) {
           
            $codigoObra = isset($key['CODIGOOBRA']) ? $key['CODIGOOBRA'] : null;
            $fechaInicio = isset($key['FECHAINICIO']) ? $key['FECHAINICIO'] : null;
            $identificacion = isset($key['IDENTIFICACIONCLIENTE']) ? $key['IDENTIFICACIONCLIENTE'] : null;
            $nombreObra = isset($key['NOMBREOBRA']) ? $key['NOMBREOBRA'] : null;
            $municipio = isset($key['MUNICIPIO']) ? $key['MUNICIPIO'] : null;
            $departamento = isset($key['DEPARTAMENTO']) ? $key['DEPARTAMENTO'] : null;
            $nombreContacto = isset($key['NOMBRECONTACTO']) ? $key['NOMBRECONTACTO'] : null;
            $emailContacto = isset($key['EMAILCONTACTO']) ? $key['EMAILCONTACTO'] : null;
            $telefonoContacto = isset($key['TELÉFONOCONTACTO']) ? $key['TELÉFONOCONTACTO'] : null;
            $identificacionAsesor = isset($key['IDENTIFICACIÓNASESOR']) ? $key['IDENTIFICACIÓNASESOR'] : null;
            $descripcionAsesor = isset($key['DESCRIPCIÓN']) ? $key['DESCRIPCIÓN'] : null;
            $porcentajeDescuento = isset($key['PORCENTAJEDESCUENTO']) ? $key['PORCENTAJEDESCUENTO'] : null;
            $valorContrato = isset($key['VALORCONTRATO']) ? $key['VALORCONTRATO'] : null;
            $consecutivoRadicadoActual = isset($key['CONSECUTIVORADICADOACTUAL']) ? $key['CONSECUTIVORADICADOACTUAL'] : null;
            $valorRadicado = isset($key['VALORRADICADO']) ? $key['VALORRADICADO'] : null;


            // dd($municipio);
            $municipiosEncontrados = DB::table('municipios')
                                ->where('municipio', 'LIKE', '%' . $municipio . '%')
                                ->get();
            // dd($municipiosEncontrados);
            if (count($municipiosEncontrados) > 0) {
                # code...
                $idMunicipio=$municipiosEncontrados[0]->id_municipio;
            }else {
                $idMunicipio=0;
            }

            // dd($identificacion);
            $arrayIdentificacion=explode('-',$identificacion);
            $identificacion= $arrayIdentificacion[0];
            // dd($identificacion);

            if (count($arrayIdentificacion)>1) {
                # code...
                $dv=$arrayIdentificacion[1];
            }else{
                $dv=null;
            }
            // dd($dv);

            $tercero = terceros::where('identificacion', $identificacion)->first();

            if ($tercero) {
                // Si el tercero existe, actualizar los campos
                // $tercero->update([
                //     'telefono' => $telefono,
                //     'nombres' => $nombres,
                //     'apellidos' => $apellidos,
                //     'email' => $email,
                //     'municipio' => $idMunicipio,
                //     'direccion' => $direccion,
                //     'razon_social' => $razon_social,
                //     'tipoIdentificacion' => $tipo_identificacion,
                //     'nombreCompletoBusqueda' => $nombres . ' ' . $apellidos . ' ' . $razon_social . ' ' . $identificacion,
                // ]);
                $obras = DB::table('obras')
                        ->where('nombre', '=',trim($nombreObra))
                        ->where('idTercero', '=',$tercero->id)
                        ->get();
                 if (count($obras)> 0) {
                    # code...
                 }else{
                   
                    $nombreUsuario = Auth::user()->name;
                    $IdUsuarioCrea = Auth::user()->id;
                    $fecha = date("Y-m-d"); 
                    obras::create([               
                        'nombre'=> trim($nombreObra),
                        // 'direccion'=> $datos->direccion,
                        'idMunicipio'=> $idMunicipio,
                        'idUsuarioCrea'=> $IdUsuarioCrea,
                        'idTercero'=> $tercero->id,
                        'fechaCrea'=> $fecha,
                        'nombreContacto' => $nombreContacto,
                        'correoContacto' => $emailContacto,
                        'telefonoContacto' => $telefonoContacto,
                    ]);

                    $contadorObraInsertada++;
                 }

            } else {
                // Si no existe, crear un nuevo registro
                    $registro=terceros::create([
                        'identificacion'=> $identificacion,
                        'dv'=>$dv    
                    ]);

                    $contadorterceros++;
                     $idTercero=$registro->id;

                    $obras = DB::table('obras')
                    ->where('nombre', '=',$nombreObra)
                    ->where('idTercero', '=',$idTercero)
                    ->get();
                    if (count($obras)> 0) {
                        # code...
                    }else{
                    
                        $nombreUsuario = Auth::user()->name;
                        $IdUsuarioCrea = Auth::user()->id;
                        $fecha = date("Y-m-d"); 
                        obras::create([               
                            'nombre'=> $nombreObra,
                            // 'direccion'=> $datos->direccion,
                            'idMunicipio'=> $idMunicipio,
                            'idUsuarioCrea'=> $IdUsuarioCrea,
                            'idTercero'=> $idTercero,
                            'fechaCrea'=> $fecha,
                            'nombreContacto' => $nombreContacto,
                            'correoContacto' => $emailContacto,
                            'telefonoContacto' => $telefonoContacto,
                        ]);

                        $contadorObraInsertada++;
                    }

            }

            //  dd($idMunicipio);
            // terceros::updateOrCreate([
            //     'identificacion'=>$identificacion
            // ],[
            //     'telefono'=>$telefono,
            //     'nombres'=>$nombres,
            //     'apellidos'=>$apellidos,
            //     'email'=>$email,
            //     'municipio'=>$idMunicipio,
            //     'direccion'=>$direccion,
            //     'razon_social'=>$razon_social,
            //     'tipoIdentificacion'=>$tipo_identificacion,
            //     'nombreCompletoBusqueda'=>$nombres.' '.$apellidos.' '.$razon_social.' '.$identificacion
            // ]);
        }
        return 'ok obras insertadas '.$contadorObraInsertada.' terceros creados '. $contadorterceros;
        } catch (\Throwable $th) {
            // dd($th);
        }
       
    }


    public function importarJsonContratosTercerosObras()
    {
        // Ruta al archivo JSON
        $jsonFilePath = public_path('importacionskala.json');
        // Leer el contenido del archivo JSON
        $jsonData = file_get_contents($jsonFilePath);
        // Convertir el contenido JSON en un array
        // $data = json_decode($jsonData, true);
        $arrayJson = json_decode($jsonData, true);
        $arrayJson = array_values($arrayJson);

        // dd($arrayJson);
        //  dd($arrayJson[0]);
        // echo '<pre>';

        $contadorObraInsertada=0;

        foreach ($arrayJson as $key ) {


            // if ($contadorObraInsertada==1) {
            //     # code...
            //     dd('parar');
            // }
           
            $codigoObra = isset($key['CODIGOOBRA']) ? $key['CODIGOOBRA'] : null;
            $fechaInicio = isset($key['FECHAINICIO']) ? $key['FECHAINICIO'] : null;
            // Convertir a formato Carbon
            $fechaCarbon = Carbon::createFromFormat('d/m/Y H:i', $fechaInicio);
            // Obtener el formato deseado (por ejemplo, 'Y-m-d')
            $fechaFormateada = $fechaCarbon->format('Y-m-d');

            $identificacion = isset($key['IDENTIFICACIONCLIENTE']) ? $key['IDENTIFICACIONCLIENTE'] : null;
            $nombreObra = isset($key['NOMBREOBRA']) ? $key['NOMBREOBRA'] : null;
            $municipio = isset($key['MUNICIPIO']) ? $key['MUNICIPIO'] : null;
            $departamento = isset($key['DEPARTAMENTO']) ? $key['DEPARTAMENTO'] : null;
            $nombreContacto = isset($key['NOMBRECONTACTO']) ? $key['NOMBRECONTACTO'] : null;
            $emailContacto = isset($key['EMAILCONTACTO']) ? $key['EMAILCONTACTO'] : null;
            $telefonoContacto = isset($key['TELÉFONOCONTACTO']) ? $key['TELÉFONOCONTACTO'] : null;
            $identificacionAsesor = isset($key['IDENTIFICACIÓNASESOR']) ? $key['IDENTIFICACIÓNASESOR'] : null;
            $descripcionAsesor = isset($key['DESCRIPCIÓN']) ? $key['DESCRIPCIÓN'] : null;
            $porcentajeDescuento = isset($key['PORCENTAJEDESCUENTO']) ? $key['PORCENTAJEDESCUENTO'] : null;
            $valorContrato = isset($key['VALORCONTRATO']) ? $key['VALORCONTRATO'] : null;
            $consecutivoRadicadoActual = isset($key['CONSECUTIVORADICADOACTUAL']) ? $key['CONSECUTIVORADICADOACTUAL'] : null;
            $valorRadicado = isset($key['VALORRADICADO']) ? $key['VALORRADICADO'] : null;



             // dd($identificacion);
             $arrayIdentificacion=explode('-',$identificacion);
             $identificacion= $arrayIdentificacion[0];
             // dd($identificacion);
 
             if (count($arrayIdentificacion)>1) {
                 # code...
                 $dv=$arrayIdentificacion[1];
             }else{
                 $dv=null;
             }
            
            
            $registroTercero=terceros::where('identificacion',$identificacion)->first();
            // dd($registroTercero);
            if ($registroTercero) {
                
                $idCliente=$registroTercero->id;
                $nombreCliente=$registroTercero->nombres;
                if ($registroTercero->nombres==null) {
                    $nombreCliente=$registroTercero->razon_social;
                }
               
                $registroObra=obras::where('nombre','=',trim($nombreObra))->where('idTercero','=',$idCliente)->first();
                if ($registroObra) {
                    $idObra=$registroObra->id;
                }else{
                    $idObra=0;
                }

                $registroAsesor=User::where('identificacion',$identificacionAsesor)->first();
                
                if ($registroAsesor) {
                   
                   
                    $idAsesor=$registroAsesor->id;
                }else{
                    $idAsesor=0;


                }
                // dd($idAsesor);
                $estado='RADICADO';

                $municipiosEncontrados = DB::table('municipios')
                ->where('municipio', 'LIKE', '%' . $municipio . '%')
                ->get();
                // dd($municipiosEncontrados);
                if (count($municipiosEncontrados) > 0) {
                # code...
                $idMunicipio=$municipiosEncontrados[0]->id_municipio;
                }else {
                $idMunicipio=0;
                }

                $consecutivo=$codigoObra;
                // $idCliente
                // $idObra
                $radicado=$codigoObra;
                $idLinea = substr((string)$codigoObra, 0, 1);


          

                $contratoData = [
                    'consecutivo' => $radicado,
                    'idCliente' => $idCliente,
                    'idObra' => $idObra,
                    'idMunicipio' => $idMunicipio,
                    'radicado' => $radicado,                  
                    'idLinea' => $idLinea,
                    'nombreCliente' => $nombreCliente,
                    'fechaCrea' => $fechaFormateada,                    
                    'estado' => 'RADICADO',
                    'valor_contrato_total' => $valorContrato,   
                    'valor_radicado_total' => $valorRadicado,   
                    'consecutivo_radicado_actual' => $consecutivoRadicadoActual,  
                    'idAsesor' => $idAsesor, 
                    'asesor_identificacion' => $identificacionAsesor, 
                    'temporal'=>1
                ];
                
                // Insertar o actualizar el registro en función del campo 'consecutivo'
                contratos::updateOrInsert(['consecutivo' => $radicado], $contratoData);

                // $contrato = contratos::create([
                //     'consecutivo'=>$radicado,
                //     'idCliente'=>$idCliente,
                //     'idObra'=> $idObra,
                //     'idMunicipio'=>$idMunicipio,
                //     'radicado'=>$radicado,                  
                //     'idLinea' =>$idLinea,
                //     'nombreCliente' =>$nombreCliente,
                //     'fechaCrea' => $fechaFormateada,                    
                //     'estado' =>'RADICADO',
                //     'valor_contrato_total'=> $valorContrato,   
                //     'valor_radicado_total'=> $valorRadicado,   
                //     'consecutivo_radicado_actual'=> $consecutivoRadicadoActual,  
                //     'idAsesor'=> $idAsesor, 
                //     'asesor_identificacion'=> $identificacionAsesor, 
                // ]);
              
                
               
                
                //obtener informacion
                // $registroTercero=terceros::find($datos->idCliente);
                // $registroObra=obras::find($datos->idObra);
              
    
                // $contrato->updated_at=$fechaTime;
                // $contrato->save();


                // $Tipouser = Auth::user()->roles->first()->name;
                // if ($Tipouser == 'contratacion' || $Tipouser == 'admin') {
                //     $contrato -> idAsesor = 1;
                //     $contrato -> idUsuarioCrea = $datos -> idAsesor;
                //     $miembro = contratos_participantes::where('idContrato', $datos -> id)->first();
                //     if ($miembro) {
                //         $miembro -> idUsuario = $datos -> idAsesor;
                //         $miembro->save();
                //     }
                // }



            $contadorObraInsertada++;


            }

        }
        return 'ok obras insertadas '.$contadorObraInsertada;
    }


    public function importarNewJsonTerceros()
    {

        
        // Ruta al archivo JSON
        $jsonFilePath = public_path('tercerosnew.json');
        // Leer el contenido del archivo JSON
        $jsonData = file_get_contents($jsonFilePath);
        // Convertir el contenido JSON en un array
        // $data = json_decode($jsonData, true);
        $arrayJson = json_decode($jsonData, true);
        $arrayJson = array_values($arrayJson);

 
        // $arrayTerceros=[];
        // foreach ($arrayJson as $key ) {
        //     // dd($key);
        //     $identificacionk=$key['IDENTIFICACIÓN '];
            

        //     $arrayIdentificacionk=explode('-',$identificacionk);
        //     $identificacionk= $arrayIdentificacionk[0];
        //     // dd($identificacion);

        //     if (count($arrayIdentificacionk)>1) {
        //         # code...
        //         $dv=$arrayIdentificacionk[1];
        //     }else{
        //         $dv=null;
        //     }
        //     // dd($identificacionk);
            
        // $registrosTerceros=DB::table('terceros')
        //     ->selectRaw('identificacion,count(id) as contador')
        //     ->where('identificacion','like',$identificacionk.'%')
        //     ->where('identificacion', '!=', $identificacionk)
        //     ->havingRaw('contador > 1' )
        //     ->get();

        //     if (count($registrosTerceros) > 0) {
        //         array_push($arrayTerceros,$registrosTerceros[0]);
        //     }

        // }

        //  dd($arrayTerceros);
        // echo '<pre>';
        foreach ($arrayJson as $key ) {
            // // dd($key['identificacion']);
            // $identificacion=$key['identificacion'];
            // $tipo_identificacion=$key['tipo_identificacion'];
            // $razon_social=$key['razon_social'];
            // $email=$key['email'];
            // // $telefono=$key['telefono'];
            // $municipio=$key['municipio'];
            // $departamento=$key['departamento'];
            // $direccion=$key['direccion'];
            // if (isset($key['nombres'])) {
            //     $nombres=$key['nombres'];
            // }else {
            //     $nombres='';
            // }
            // if (isset($key['apellidos'])) {
            //     $apellidos=$key['apellidos'];
            // } else {
            //     $apellidos='';
            // }
            // if (isset($key['telefono'])) {
            //     $telefono=$key['telefono'];
            // }else {
            //     $telefono='';
            // }

            $identificacion = isset($key['IDENTIFICACIÓN ']) ? $key['IDENTIFICACIÓN '] : null;
            $tipo_identificacion= isset($key['TIPOIDENTIFICACIÓN']) ? $key['TIPOIDENTIFICACIÓN'] : null;
            $nombres= isset($key['NOMBRES']) ? $key['NOMBRES'] : null;
            $apellidos= isset($key['APELLIDOS']) ? $key['APELLIDOS'] : null;
            $razon_social= isset($key['RAZÓNSOCIAL']) ? $key['RAZÓNSOCIAL'] : null;
            $email= isset($key['EMAIL']) ? $key['EMAIL'] : null;
            $telefono= isset($key['TELÉFONO']) ? $key['TELÉFONO'] : null;
            $municipio= isset($key['MUNICIPIO']) ? $key['MUNICIPIO'] : null;
            $departamento= isset($key['DEPARTAMENTO']) ? $key['DEPARTAMENTO'] : null;
            $direccion= isset($key['DIRECCIÓN']) ? $key['DIRECCIÓN'] : null;
         
          
           




            // dd($municipio);
            $municipiosEncontrados = DB::table('municipios')
                                ->where('municipio', 'LIKE', '%' . $municipio . '%')
                                ->get();
            // dd($municipiosEncontrados);
            if (count($municipiosEncontrados) > 0) {
                # code...
                $idMunicipio=$municipiosEncontrados[0]->id_municipio;
            }else {
                $idMunicipio=0;
            }
            //  dd($idMunicipio);

            
             // dd($identificacion);
             $arrayIdentificacion=explode('-',$identificacion);
             $identificacion= $arrayIdentificacion[0];
             // dd($identificacion);
 
             if (count($arrayIdentificacion)>1) {
                 # code...
                 $dv=$arrayIdentificacion[1];
             }else{
                 $dv=null;
             }


            terceros::updateOrCreate([
                'identificacion'=>$identificacion
            ],[
                'telefono'=>$telefono,
                'nombres'=>$nombres,
                'apellidos'=>$apellidos,
                'email'=>$email,
                'municipio'=>$idMunicipio,
                'direccion'=>$direccion,
                'razon_social'=>$razon_social,
                'tipoIdentificacion'=>$tipo_identificacion,
                'nombreCompletoBusqueda'=>$nombres.' '.$apellidos.' '.$razon_social.' '.$this->limpiar_identificacion($identificacion)
            ]);
        }
        return 'ok';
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
    public function CambiarCheckSagrilaft(){
        $datos=json_decode($_POST['data']);

        try {

            $registro=terceros::find($datos->id);
            $registro->check_sagrilaft = $datos->check_sagrilaft;
            $registro->save();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el CheckSagrilaft correctamente ","Tipo"=>"success"];
        }catch(\Exception $e){
            // dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }




}
