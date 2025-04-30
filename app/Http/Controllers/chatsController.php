<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\chats_seguimientos;
use App\Models\chats_seguimientos_adjuntos;
use App\Models\chats_respuestas;
use App\Models\chats_respuestas_adjuntos;
use App\Models\respuestas_radicados_adjuntos;
use App\Models\radicaciones;
use App\Models\contratos;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Services\NasStorageService;
use Carbon\Carbon;
class chatsController extends Controller
{ 
    protected NasStorageService $nas;

    public function __construct(NasStorageService $nas)
    {
        $this->nas = $nas;
    }

    public function pruebasChats()
    {
        return view('pruebah.index');
    }
    public function GuardarSeguimientoChats(Request $request)
    {
        // $datos=json_decode($_POST['data']);
        $request = Request::capture(); // Captura la instancia de la solicitud actual
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
        $string = $request->data;
        $datos = json_decode($string);
        $cuerpoMensaje="";
        $cuerpoMensajeSms="";
        //dd($datos);
        $arrayCorreosContratos=[];
        try {
        $IdUsuarioCrea = Auth::user()->id;  
        $nombreUsuario = Auth::user() -> name;   
        $emailUsuario = Auth::user() -> email; 
        $fecha = date("Y-m-d");
        if (!isset($datos->descripcion)) {
            $datos->descripcion=null;
        }

        if (!isset($datos->idResponsable)) {
            $datos->idResponsable=null;
        }

        if (!isset($datos->tipoSeguimiento)) {
            $datos->tipoSeguimiento=1;
        }

        if (!isset($datos->idRegistro)) {
            $datos->idRegistro=null;
        }

        if (!isset($datos->idCliente)) {
            $datos->idCliente=null;
        }

        if (!isset($datos->nombreCliente)) {
            $datos->nombreCliente=null;
        }

        if (!isset($datos->paraCliente)) {
            $datos->paraCliente=null;
        }

        if($datos -> tipoSeguimiento == 3){
            $tareas = json_encode($datos -> actividades_seguimiento);
        }else{
            $tareas = null;
        }

        $registroSeguimiento=chats_seguimientos::create([
            'descripcion'=>$datos->descripcion,
            'tareas_seguimiento' => $tareas,
            'idResponsable'=>$datos->idResponsable,
            'idUsuarioCrea'=>$IdUsuarioCrea,
            'fechaCrea'=>$fecha,
            'tipoSeguimiento'=>$datos->tipoSeguimiento,
            'idRegistro'=>$datos->idRegistro,
            'idCliente'=>$datos->idCliente,
            'nombreCliente'=>$datos->nombreCliente,
            'paraCliente'=>$datos->paraCliente,
            'respondio' => 0,
            'modulo'=>$datos->modulo
        ]);
        $idSeguimiento=$registroSeguimiento->id;    
        // if ($request->hasFile('fileDato')) {

            if ($request->hasFile('files')) {
                $files = $request->file('files');
                foreach ($files as $file) {

                    $nombreCompletoArchivo = $file->getClientOriginalName();

                    $nombreDelArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                    $nombreDelArchivo = $this->quitarAcentos($nombreDelArchivo);
                    $extension = $file->getClientOriginalExtension();
                    $tamañoEnBytes = $file->getSize();
                    $tamañoEnMegas = $tamañoEnBytes / 1048576;


                    // ===================== 
                    // SUBIR ARCHIVO A NAS SERVER - SYNOLOGY
                    if ($datos->modulo == 'contratos') {
                        $tipo_archivo = 'seguimiento-contrato';
                    }else if($datos->modulo == 'radicaciones' || $datos->modulo == 'ingenieria'){
                        $tipo_archivo = 'seguimiento-radicado';
                    }

                    $id_registro = $datos->idRegistro;

                    // Llamada al servicio (lanza ValidationException o RuntimeException)
                    $urlNas = $this->nas->upload($file, $tipo_archivo, $id_registro);
                    // =======================

                    if (!isset($datos->fecha)) {
                        $datos->fecha=null;
                    }
                    chats_seguimientos_adjuntos::create([
                        'nombre'=>$nombreDelArchivo,
                        'url'=> null,
                        'extension'=>$extension,
                        'tamanomb'=>round($tamañoEnMegas, 2),
                        'idSeguimiento'=> $idSeguimiento,
                        'url_nas' => $urlNas
                    ]); 
            }
        }
        switch ($datos->modulo) {
            case 'contratos':
                $registroSeguimiento=chats_seguimientos::find($idSeguimiento);
                $idRadicacion=$registroSeguimiento->idRegistro;
                $registroRadicacion=contratos::find($idRadicacion);

                if ($registroRadicacion->consecutivo!="") {                   
                    $cuerpoMensaje.='<p> En el  código '.$registroRadicacion->consecutivo.'</p>';
                    $cuerpoMensajeSms.=' '.$registroRadicacion->consecutivo.'';
                }else{
                    $cuerpoMensaje.='<p> En el  código '.$registroRadicacion->id.'</p>';
                    $cuerpoMensajeSms.=' '.$registroRadicacion->id.'';
                }
            break; 
            case 'radicaciones':
                $registroSeguimiento=chats_seguimientos::find($idSeguimiento);
                $idRadicacion=$registroSeguimiento->idRegistro;
                $registroRadicacion=radicaciones::find($idRadicacion);
                $cuerpoMensaje.='<p> En el  código '.$registroRadicacion->consecutivo.'</p>';
                $cuerpoMensajeSms.=' '.$registroRadicacion->consecutivo.'';
            break;   
            case 'ingenieria':
                $registroSeguimiento=chats_seguimientos::find($idSeguimiento);
                $idRadicacion=$registroSeguimiento->idRegistro;
                $registroRadicacion=radicaciones::find($idRadicacion);
                $cuerpoMensaje.='<p> En el  código '.$registroRadicacion->consecutivo.'</p>';
                $cuerpoMensajeSms.=' '.$registroRadicacion->consecutivo.'';
            break;               
        }
        $cuerpoMensaje.='<p>Te informamos que se realizó  un seguimiento. Asegúrate de revisar y confirmar cualquier detalle relevante.</p>';
        $cuerpoMensaje.='<p> Usuario : '.ucwords(strtolower($nombreUsuario)).'</p>';
        $correosMiembros=DB::table('chats_seguimientos')
                    ->selectRaw('users.email ,us2.email as emailResponsable')
                    ->Leftjoin('users', 'users.id', '=', 'chats_seguimientos.idUsuarioCrea')
                    ->Leftjoin('users as us2', 'us2.id', '=', 'chats_seguimientos.idResponsable')
                    ->where('chats_seguimientos.id','=', $idSeguimiento)
                    ->get();
        if (count($correosMiembros) > 0) {
            for ($i=0; $i < count($correosMiembros) ; $i++) {
                    // array_push($arrayCorreosContratos,$correosMiembros[$i]->email);
                if ($correosMiembros[$i]->emailResponsable != null) {                  
                    array_push($arrayCorreosContratos,$correosMiembros[$i]->emailResponsable);
                }
            }
        }
        $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó de manera correctamente ","Tipo"=>"success","cuerpoMensaje"=>$cuerpoMensaje,"cuerpoMensajeSms"=>$cuerpoMensajeSms,"arrayCorreosContratos"=>$arrayCorreosContratos];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","cuerpoMensaje"=>$cuerpoMensaje,"cuerpoMensajeSms"=>$cuerpoMensajeSms,"arrayCorreosContratos"=>$arrayCorreosContratos];
        }
        return json_encode($mensaje);
    }
    public function GuardarRespuestaChats( Request $request) {
        // $datos=json_decode($_POST['data']);
        $request = Request::capture(); // Captura la instancia de la solicitud actual
        $host = $request->getHost();
        $hostWithProtocol = $request->getSchemeAndHttpHost();
        // $urlbucket='https://ventanarfiles.s3.us-east-2.amazonaws.com/';
        $string = $request->data;
        $datos = json_decode($string);
        $IdUsuarioCrea = Auth::user() -> id;
        $nombreUsuario = Auth::user() -> name;
        $emailUsuario = Auth::user() -> email;
        $fecha = date("Y-m-d");
        $arrayCorreosContratos=[];
        try{
            // dd($request->hasFile('files'));
            $respuestaSeguimiento = chats_respuestas::create([
                'descripcion' => $datos -> comentario,
                'id_seguimiento' => $datos->id_seguimiento,
                'idUsuarioCrea'=> $IdUsuarioCrea,
                'fechaCrea' => $fecha,
                'modulo'=>$datos->modulo,
            ]);
            $IdRespuesta = $respuestaSeguimiento->id;
            // $respuestaSeguimiento -> save();
            // if ($request->hasFile('fileDato')) {
                if ($request->hasFile('files')) {
                    $files = $request->file('files');
                    foreach ($files as $file) {
                            $nombreCompletoArchvio = $file->getClientOriginalName();

                            $nombreDelArchivo = pathinfo($nombreCompletoArchvio, \PATHINFO_FILENAME);
                            $nombreDelArchivo= $this->quitarAcentos($nombreDelArchivo);
                            $extension = $file->getClientOriginalExtension();
                            // $extension = $request->file('fileDato')->getClientOriginalExtension();
                            $tamañoEnBytes = $file->getSize();
                            $tamañoEnMegas = $tamañoEnBytes / 1048576;

                            // ===================== 
                            // SUBIR ARCHIVO A NAS SERVER - SYNOLOGY
                            if ($datos->modulo == 'contratos') {
                                $tipo_archivo = 'seguimiento-contrato';
                            }else if($datos->modulo == 'radicaciones' || $datos->modulo == 'ingenieria'){
                                $tipo_archivo = 'seguimiento-radicado';
                            }

                            $seguimiento = chats_seguimientos::find($datos->id_seguimiento);
                            $id_registro = $seguimiento->idRegistro;

                            // Llamada al servicio (lanza ValidationException o RuntimeException)
                            $urlNas = $this->nas->upload($file, $tipo_archivo, $id_registro);
                            // =======================

                            chats_respuestas_adjuntos::create([
                                'nombre'=>$nombreDelArchivo, 
                                'url'=> null,
                                'extension'=>$extension,
                                'tamanomb'=>round($tamañoEnMegas, 2),
                                'idRespuesta'=> $IdRespuesta,
                                'url_nas' => $urlNas
                            ]);
                }
            }
            $cuerpoMensaje="";
            $cuerpoMensajeSms="";
            switch ($datos->modulo) {
                case 'contratos':
                    $registroSeguimiento=chats_seguimientos::find($datos->id_seguimiento);
                    $idRadicacion=$registroSeguimiento->idRegistro;
                    $registroRadicacion=contratos::find($idRadicacion);
                    // $cuerpoMensaje.='<p> En el código '.$registroRadicacion->consecutivo.'</p>';
                    if ($registroRadicacion->consecutivo!="") {                   
                        $cuerpoMensaje.='<p> En el  código '.$registroRadicacion->consecutivo.'</p>';
                        $cuerpoMensajeSms.=''.$registroRadicacion->consecutivo.'';
                    }else{
                        $cuerpoMensaje.='<p> En el  código '.$registroRadicacion->id.'</p>';
                        $cuerpoMensajeSms.=''.$registroRadicacion->id.'';
                    }
                break; 
                case 'radicaciones':
                    $registroSeguimiento=chats_seguimientos::find($datos->id_seguimiento);
                    $idRadicacion=$registroSeguimiento->idRegistro;
                    $registroRadicacion=radicaciones::find($idRadicacion);
                    $cuerpoMensaje.='<p> En el código '.$registroRadicacion->consecutivo.'</p>';
                    $cuerpoMensajeSms.=''.$registroRadicacion->consecutivo.'';
                break;   
                case 'ingenieria':
                    $registroSeguimiento=chats_seguimientos::find($datos->id_seguimiento);
                    $idRadicacion=$registroSeguimiento->idRegistro;
                    $registroRadicacion=radicaciones::find($idRadicacion);
                    $cuerpoMensaje.='<p> En el código '.$registroRadicacion->consecutivo.'</p>';
                    $cuerpoMensajeSms.=''.$registroRadicacion->consecutivo.'';
                break;               
            }
            $cuerpoMensaje.='<p>Te informamos que se realizó  una respuesta a tu seguimiento. Asegúrate de revisar y confirmar cualquier detalle relevante.</p>';
            $cuerpoMensaje.='<p> Usuario : '.ucwords(strtolower($nombreUsuario)).'</p>';
            $correosMiembros=DB::table('chats_seguimientos')
                            ->selectRaw('users.email ,us2.email as emailResponsable')
                            ->Leftjoin('users', 'users.id', '=', 'chats_seguimientos.idUsuarioCrea')
                            ->Leftjoin('users as us2', 'us2.id', '=', 'chats_seguimientos.idResponsable')
                            ->where('chats_seguimientos.id','=', $datos->id_seguimiento)
                            ->get();
            if (count($correosMiembros) > 0) {
                for ($i=0; $i < count($correosMiembros) ; $i++) {
                        array_push($arrayCorreosContratos,$correosMiembros[$i]->email);
                    if ($correosMiembros[$i]->emailResponsable != null) {                  
                        // array_push($arrayCorreosContratos,$correosMiembros[$i]->emailResponsable);
                    }
                }
            }
            //todos los involucrados en la respuestas menos el que crea
            $correosMiembros=DB::table('chats_respuestas')
                        ->selectRaw('users.email')
                        ->Leftjoin('users', 'users.id', '=', 'chats_respuestas.idUsuarioCrea')
                        // ->Leftjoin('users as us2', 'us2.id', '=', 'chats_seguimientos.idResponsable')
                        ->where('chats_respuestas.id_seguimiento','=', $datos->id_seguimiento)
                        ->get();
            if (count($correosMiembros) > 0) {
                for ($i=0; $i < count($correosMiembros) ; $i++) {
                    if ($emailUsuario!=$correosMiembros[$i]->email && $correosMiembros[$i]->email !=null && $correosMiembros[$i]->email!="") { 
                        array_push($arrayCorreosContratos,$correosMiembros[$i]->email);
                    }                    
                }
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","cuerpoMensaje"=>$cuerpoMensaje,"cuerpoMensajeSms"=>$cuerpoMensajeSms, "arrayCorreosContratos"=>$arrayCorreosContratos];
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error","cuerpoMensaje"=>$cuerpoMensaje,"cuerpoMensajeSms"=>$cuerpoMensajeSms, "arrayCorreosContratos"=>$arrayCorreosContratos];
        }
        return json_encode($mensaje);
    }
    function GuardarAdjuntoRespuestaChats(Request $request)  {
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
                $path = $request->file('fileDato')->storeAs('imagenes', $compPic1);
                $parteUrl= $hostWithProtocol.'/storage/imagenes/';
                if (!isset($datos->fecha)) {
                    $datos->fecha=null;
                }
                chats_respuestas_adjuntos::create([
                    'nombre'=>$nombreDelArchivo,
                    'url'=> $parteUrl.$compPic1,
                    'extension'=>$extension,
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
    public function ListarRespuestasAdjuntosChats(){
        $datos = json_decode($_POST['data']);
        $adjuntosRespuestas="";
        try {
            $adjuntosRespuestas=chats_respuestas_adjuntos::where('idRespuesta',$datos->idRespuesta)->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "adjuntosRespuestas"=>$adjuntosRespuestas];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "adjuntosRespuestas"=>$adjuntosRespuestas];
        }
        return json_encode($mensaje);
    }
    // public function ListarSeguimientosAdjuntosChats(){
    //     $datos = json_decode($_POST['data']);
    //     $adjuntosSeguimiento="";
    //     try {
    //         $adjuntosSeguimiento=chats_seguimientos_adjuntos::where('idSeguimiento',$datos->idRespuesta)->get();
    //         $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "adjuntosSeguimiento"=>$adjuntosSeguimiento];
    //     } catch (\Throwable $th) {
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "adjuntosSeguimiento"=>$adjuntosSeguimiento];
    //     }
    //     return json_encode($mensaje);
    // }
    public function ListarSeguimientosChats()  {
        $datos = json_decode($_POST['data']);
        $seguimientos="";
        try {
            // $seguimientos=chats_seguimientos::where('idRegistro',$datos->idregistro)->where('modulo',$datos->modulo)->get(); 
            $query=DB::table('chats_seguimientos')
                        ->selectRaw('chats_seguimientos.*,us1.name as creador,us2.name as responsable')
                        ->leftJoin('users as us1', 'us1.id', '=', 'chats_seguimientos.idUsuarioCrea')
                        ->leftJoin('users as us2', 'us2.id', '=', 'chats_seguimientos.idResponsable') 
                        ->where('idRegistro',$datos->idregistro);
                        // ->where('modulo',$datos->modulo)
                        

                        switch ($datos->modulo) {
                            case 'radicaciones':
                                $query->whereRaw('(modulo="radicaciones" or modulo="ingenieria" )');
                                // $query->orWhere('modulo','ingenieria');
                                break;
                            case 'ingenieria':
                                $query->whereRaw('(modulo="radicaciones" or modulo="ingenieria" )');
                                // $query->where('modulo','ingenieria');
                                // $query->orWhere('modulo','radicaciones');
                                break;
                            default:
                            $query->where('modulo',$datos->modulo);
                            break;

                                                    
                        }
            $consulta= $query->get();
            $consultaConAdjuntos = [];
            foreach ($consulta as $key) {
                $adjuntosSeguimiento = DB::table('chats_seguimientos_adjuntos')
                    ->where('idSeguimiento', $key->id)
                    ->selectRaw('chats_seguimientos_adjuntos.*')
                    ->get();
            
                $respuestasSeguimiento = DB::table('chats_respuestas')
                    ->leftJoin('users as us', 'us.id', '=', 'chats_respuestas.idUsuarioCrea')
                    ->where('id_seguimiento', $key->id)
                    ->selectRaw('chats_respuestas.*,us.name as nombreResponsable')
                    ->get();

                    $respuestasConAdjuntos = [];
                    foreach ($respuestasSeguimiento as $adj_rta) {
                        $adjuntosRespuesta = DB::table('chats_respuestas_adjuntos')
                                                ->where('idRespuesta', $adj_rta->id)
                                                ->selectRaw('chats_respuestas_adjuntos.*')
                                                ->get(); 
                        // Agregar los adjuntos a cada respuesta
                        $adj_rta->adjuntos = $adjuntosRespuesta->toArray();
                        // Agregar la respuesta con sus adjuntos al array
                        $respuestasConAdjuntos[] = $adj_rta;
                    }
                    $key->respuestas = $respuestasConAdjuntos;
                    $key->adjuntos = $adjuntosSeguimiento->toArray();

                $pruebas_chats_seguimientos = DB::table('pruebas_chats_seguimientos')
                    ->where('descripcion','!=', null)
                    ->selectRaw('pruebas_chats_seguimientos.*')
                    ->get();

                foreach ($pruebas_chats_seguimientos as $prueba) {
                    $prueba->descripcion = json_decode($prueba->descripcion);
                }
            
                $key->pruebas_chats_seguimientos = $pruebas_chats_seguimientos;
            
                $consultaConAdjuntos[] = $key;
            }
            
            $seguimientos = $consultaConAdjuntos;
            
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "seguimientos"=>$seguimientos];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "seguimientos"=>$seguimientos];
        }
        return json_encode($mensaje);
    }
    public function ListarAdjuntosSeguimientosChats(){
        $datos = json_decode($_POST['data']);
        $adjuntosSeguimiento="";
        try {
            $adjuntosSeguimiento=chats_seguimientos_adjuntos::where('idSeguimiento',$datos->idRespuesta)->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "adjuntosSeguimiento"=>$adjuntosSeguimiento];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "adjuntosSeguimiento"=>$adjuntosSeguimiento];
        }
        return json_encode($mensaje);
    }
    public function ListarRespuestasSeguimientosChats(){
        $datos = json_decode($_POST['data']);
        // dd("llega");
        $respuestasSeguimientos="";
        try {
            $respuestasSeguimientos = DB::table('chats_respuestas')
                ->select('chats_respuestas.id','chats_respuestas.id_seguimiento', 'chats_respuestas.descripcion', 'chats_respuestas.idUsuarioCrea','chats_respuestas.fechaCrea' ,'users.name as nombre' )
                ->leftJoin('users', 'chats_respuestas.idUsuarioCrea', '=', 'users.id')
                ->where('chats_respuestas.id_seguimiento', '=', $datos->id_seguimiento)
                ->get();
            // dd($respuestasSeguimientos);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","respuestasSeguimientos"=>$respuestasSeguimientos] ;
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","respuestasSeguimientos"=>$respuestasSeguimientos];
            //  dd($th);
        }
        return json_encode($mensaje);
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
    function ListarUsuariosChats()  {
        $usuarios="";
        try {
            $usuarios=DB::table('users')
                    ->select('id','name')
                    ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "usuarios"=>$usuarios];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "usuarios"=>$usuarios];
        }
        return json_encode($mensaje);
    }
//visualizadores
    public function ListarSeguimientosChatsVisualizar()  {
        $datos = json_decode($_POST['data']);
        $seguimientos=[];
        try {       
            switch ($datos->modulo) {
                case 'radicado':
                    $seguimientos=DB::table('seguimientos_radicados')
                        ->selectRaw('seguimientos_radicados.*,us1.name as creador,us2.name as responsable')
                        ->leftJoin('users as us1', 'us1.id', '=', 'seguimientos_radicados.usuarioCrea')
                        ->leftJoin('users as us2', 'us2.id', '=', 'seguimientos_radicados.idResponsable') 
                        ->where('seguimientos_radicados.idRadicado',$datos->idregistro)
                        // ->where('modulo',$datos->modulo)
                        ->get()->toArray();
                break;
                case 'ingenieria':
                    $seguimientos=DB::table('chats_seguimientos')
                                ->selectRaw('chats_seguimientos.*,us1.name as creador,us2.name as responsable')
                                ->leftJoin('users as us1', 'us1.id', '=', 'chats_seguimientos.idUsuarioCrea')
                                ->leftJoin('users as us2', 'us2.id', '=', 'chats_seguimientos.idResponsable') 
                                ->where('idRegistro',$datos->idregistro)
                                ->where('modulo',$datos->modulo)
                                ->get()->toArray();
                break;
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "seguimientos"=>$seguimientos];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "seguimientos"=>$seguimientos];
        }
        return json_encode($mensaje);
    }
    public function ListarRespuestasSeguimientosChatsVisualizar(){
        $datos = json_decode($_POST['data']);
        // dd("llega");
        $respuestasSeguimientos=[];
        try {    
            switch ($datos->modulo) {
                case 'radicado':
                $respuestasSeguimientos = DB::table('respuestas_seguimientos_radicados')
                                        ->select('respuestas_seguimientos_radicados.id',
                                                'respuestas_seguimientos_radicados.idSeguimiento',
                                                'respuestas_seguimientos_radicados.descripcion',
                                                'respuestas_seguimientos_radicados.usuarioCrea',
                                                'respuestas_seguimientos_radicados.fechaCrea' ,
                                                'users.name as nombre' )
                                        ->leftJoin('users', 'respuestas_seguimientos_radicados.usuarioCrea', '=', 'users.id')
                                        ->where('respuestas_seguimientos_radicados.idSeguimiento', '=', $datos->id_seguimiento)
                                        ->get()->toArray();
                break;
                case 'ingenieria':  
                    $respuestasSeguimientos = DB::table('chats_respuestas')
                                            ->select('chats_respuestas.id','chats_respuestas.id_seguimiento', 'chats_respuestas.descripcion', 'chats_respuestas.idUsuarioCrea','chats_respuestas.fechaCrea' ,'users.name as nombre' )
                                            ->leftJoin('users', 'chats_respuestas.idUsuarioCrea', '=', 'users.id')
                                            ->where('chats_respuestas.id_seguimiento', '=', $datos->id_seguimiento)
                                            ->get();
                break;    
            }
            // dd($respuestasSeguimientos);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"la informaci&oacuten satisfatoria","Tipo"=>"success","respuestasSeguimientos"=>$respuestasSeguimientos] ;
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error","respuestasSeguimientos"=>$respuestasSeguimientos];
            //   dd($th);
        }
        return json_encode($mensaje);
    }
    public function ListarAdjuntosSeguimientosChatsVisualizar(){
        $datos = json_decode($_POST['data']);
        $adjuntosSeguimiento="";
        try {
            switch ($datos->modulo) {
                case 'radicado':                   
                    $adjuntosSeguimiento=seguimientos_radicados_adjuntos::where('idSeguimiento',$datos->idRespuesta)->get();
                break;
                case 'ingenieria':                   
                    $adjuntosSeguimiento=chats_seguimientos_adjuntos::where('idSeguimiento',$datos->idRespuesta)->get();
                break;               
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "adjuntosSeguimiento"=>$adjuntosSeguimiento];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "adjuntosSeguimiento"=>$adjuntosSeguimiento];
        }
        return json_encode($mensaje);
    }
    public function ListarRespuestasAdjuntosChatsVisualizar(){
        $datos = json_decode($_POST['data']);
        $adjuntosRespuestas="";
        try {
            switch ($datos->modulo) {
                case 'radicado':
                    $adjuntosRespuestas=respuestas_radicados_adjuntos::where('idRespuesta',$datos->idRespuesta)->get(); 
                break;
                case 'ingenieria':
                    $adjuntosRespuestas=chats_respuestas_adjuntos::where('idRespuesta',$datos->idRespuesta)->get();                
                break;          
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se realizó la consulta de manera correcta","Tipo"=>"success", "adjuntosRespuestas"=>$adjuntosRespuestas];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error", "adjuntosRespuestas"=>$adjuntosRespuestas];
        }
        return json_encode($mensaje);
    }
    function migracionChatsContratos()  {
        try {
           //consulta de seguimientos
            $seguimientos_contratos=DB::table('seguimientos_contratos')
                                    ->get();
            // dd($seguimientos_contratos);       
            //
            foreach ($seguimientos_contratos as $key ) {
                //creamos el seguimiento
                $reg= new chats_seguimientos();
                $reg->descripcion=$key->descripcion;
                $reg->idResponsable=$key->idResponsable;
                $reg->idUsuarioCrea=$key->idUsuarioCrea;
                $reg->fechaCrea=$key->fechaCrea;
                $reg->tipoSeguimiento=$key->tipoSeguimiento;
                $reg->idRegistro=$key->idContrato;
                $reg->url=$key->url;
                $reg->extension=$key->extension;
                $reg->idCliente=$key->idCliente;
                $reg->nombreCliente=$key->nombreCliente;
                $reg->paraCliente=$key->paraCliente;
                $reg->respondio=$key->respondio;
                $reg->modulo='contratos';
                $reg->save();
                $idReg=$reg->id;
                //ahora obtener los adjuntos del seguimiento
                $adjuntosPrincipales=DB::table('seguimientos_contratos_adjuntos')
                                    ->where('idSeguimiento','=',$key->id)
                                    ->get();
                // creamos los adjuntos principales
                foreach ($adjuntosPrincipales as $item ) {
                    $regAdjunto=new chats_seguimientos_adjuntos();
                    $regAdjunto->nombre=$item->nombre; 
                    $regAdjunto->url=$item->url; 
                    $regAdjunto->extension=$item->extension; 
                    $regAdjunto->tamanomb=$item->tamanomb; 
                    $regAdjunto->idSeguimiento=$idReg; 
                    $regAdjunto->save();
                } 
                //obtener las respuestas de ese segumientos
                $respuestas=DB::table('respuestas_seguimientos')
                        ->where('id_seguimiento','=',$key->id)
                        ->get();
                foreach ($respuestas as $respuesta) {
                    $nuevaRespuesta = new chats_respuestas();
                    $nuevaRespuesta->id_seguimiento=$idReg;
                    $nuevaRespuesta->descripcion=$respuesta->descripcion;
                    $nuevaRespuesta->idUsuarioCrea=$respuesta->idUsuarioCrea;
                    $nuevaRespuesta->fechaCrea=$respuesta->fechaCrea;
                    $nuevaRespuesta->modulo='contratos';
                    $nuevaRespuesta->save();
                    $idRespuestaOld=$respuesta->id;
                    $idNuevaRespuesta=$nuevaRespuesta->id;
                    $adjuntosRests=DB::table('respuestas_contratos_adjuntos')
                                    ->where('idRespuesta','=', $respuesta->id)
                                    ->get();
                    foreach ($adjuntosRests as $keyRest) {
                        $rAdjunto= new chats_respuestas_adjuntos();
                        $rAdjunto->nombre=$keyRest->nombre;
                        $rAdjunto->url=$keyRest->url;
                        $rAdjunto->extension=$keyRest->extension;
                        $rAdjunto->tamanomb= $keyRest->tamanomb;
                        $rAdjunto->idRespuesta=$idNuevaRespuesta;
                        $rAdjunto->save();
                    }
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }

        return 'ok';
}



    function migracionChatsRadicaciones()  {
        try {
           //consulta de seguimientos
            $seguimientos_contratos=DB::table('seguimientos_radicados')
                                    ->get();
            // dd($seguimientos_contratos);       
            //
            foreach ($seguimientos_contratos as $key ) {
                //creamos el seguimiento
                $reg= new chats_seguimientos();
                $reg->descripcion=$key->descripcion;
                $reg->idResponsable=$key->idResponsable;
                $reg->idUsuarioCrea=$key->usuarioCrea;
                $reg->fechaCrea=$key->fechaCrea;
                $reg->tipoSeguimiento=$key->tipoSeguimiento;
                $reg->idRegistro=$key->idRadicado;
                $reg->url=$key->url;
                $reg->extension=$key->extension;
                // $reg->idCliente=$key->idCliente;
                // $reg->nombreCliente=$key->nombreCliente;
                // $reg->paraCliente=$key->paraCliente;
                $reg->respondio=$key->respondio;
                $reg->modulo='radicaciones';
                $reg->save();
                $idReg=$reg->id;
                //ahora obtener los adjuntos del seguimiento
                $adjuntosPrincipales=DB::table('seguimientos_radicados_adjuntos')
                                    ->where('idSeguimiento','=',$key->id)
                                    ->get();
                // creamos los adjuntos principales
                foreach ($adjuntosPrincipales as $item ) {
                    $regAdjunto=new chats_seguimientos_adjuntos();
                    $regAdjunto->nombre=$item->nombre; 
                    $regAdjunto->url=$item->url; 
                    $regAdjunto->extension=$item->extension; 
                    $regAdjunto->tamanomb=$item->tamanomb; 
                    $regAdjunto->idSeguimiento=$idReg; 
                    $regAdjunto->save();
                } 
                //obtener las respuestas de ese segumientos
                $respuestas=DB::table('respuestas_seguimientos_radicados')
                        ->where('idSeguimiento','=',$key->id)
                        ->get();
                foreach ($respuestas as $respuesta) {

                    $nuevaRespuesta = new chats_respuestas();
                    $nuevaRespuesta->id_seguimiento=$idReg;
                    $nuevaRespuesta->descripcion=$respuesta->descripcion;
                    $nuevaRespuesta->idUsuarioCrea=$respuesta->usuarioCrea;
                    $nuevaRespuesta->fechaCrea=$respuesta->fechaCrea;
                    $nuevaRespuesta->modulo='radicaciones';
                    $nuevaRespuesta->save();

                    $idRespuestaOld=$respuesta->id;
                    $idNuevaRespuesta=$nuevaRespuesta->id;
                    $adjuntosRests=DB::table('respuestas_radicados_adjuntos')
                                    ->where('idRespuesta','=', $respuesta->id)
                                    ->get();
                    foreach ($adjuntosRests as $keyRest) {
                        $rAdjunto= new chats_respuestas_adjuntos();
                        $rAdjunto->nombre=$keyRest->nombre;
                        $rAdjunto->url=$keyRest->url;
                        $rAdjunto->extension=$keyRest->extension;
                        $rAdjunto->tamanomb= $keyRest->tamanomb;
                        $rAdjunto->idRespuesta=$idNuevaRespuesta;
                        $rAdjunto->save();
                    }
                }
            }
        } catch (\Throwable $th) {
            dd($th);
            //throw $th;
        }

        return 'ok';
    }
    function CambiarEstadoTarea() {
        $datos = json_decode($_POST['data']);
        $chats_seguimiento="";
        $destinatariosArray = [];
        try {
                $chats_seguimiento = chats_seguimientos::find($datos->id);
                $chats_seguimiento->tareas_seguimiento = $datos->tareas;
                $chats_seguimiento->save();

                $creadorSeguimiento = DB::table('users')
                    ->where('id', $datos->idUsuarioCrea)
                    ->first();

                $emailCreadorSeguimiento = $creadorSeguimiento->email;
                $destinatariosArray[] = $emailCreadorSeguimiento;

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el registro de manera correcta","Tipo"=>"success","destinatariosArray"=>$destinatariosArray];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema","Tipo"=>"error","destinatariosArray"=>$destinatariosArray];
        }
        return json_encode($mensaje);
    }

    public function MostrarArchivoSeguimiento() {
        $datos = json_decode($_POST['data']);

        try {

            $tipo = $datos->tipo_seguimiento;

            if ($tipo == 'seguimiento') {
                $adjunto_seguimiento = chats_seguimientos_adjuntos::find($datos->id);
            }else if ($tipo == 'respuesta') {
                $adjunto_seguimiento = chats_respuestas_adjuntos::find($datos->id);
            }

            $url_local = $adjunto_seguimiento->url;

            if ($url_local != null) {

                $url = $url_local;

            }else {
                $url_nas = $adjunto_seguimiento->url_nas;

                $download_nas = $this->nas->download($url_nas);
                $url = $download_nas->original['url'];
    
                $adjunto_seguimiento->url = $url;
                $adjunto_seguimiento->save();
            }

            return response()->json([
                'status' => 'success',
                'adjunto' => $url,
                'extension' => $adjunto_seguimiento->extension,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al mostrar el archivo',
                'error' => $th->getMessage(),
            ]);
        }
    }
}
