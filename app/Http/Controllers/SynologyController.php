<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GUZ;
use Illuminate\Http\Request;
use League\Flysystem\Sftp\SftpAdapter;
use phpseclib\Net\SFTP;
use Illuminate\Support\Facades\DB;
use App\Models\terceros_adjuntos;
use App\Models\contratos_adjuntos;
use App\Models\chats_seguimientos_adjuntos;
use App\Models\chats_respuestas_adjuntos;
use Illuminate\Support\Str;
use SoapClient;
class SynologyController extends Controller
{
    public function Retrieve () {
        # showFileContent
        $filename = 'test.jpg';
        if (Storage::disk('nas')->exists($filename)) {
            # code...
            $content = Storage::disk('nas')->get($filename);
            return response($content)->header('Content-Type', 'text/plain');
        } else {
            # code...
            return reponse('Archivo no encontrado.', 404);
        }
    }
    public function RetrieveAnt () {
        // try {
        //     $curl = curl_init("https://sodeker.ddns.net:5001/");
        //     curl_setopt_array($curl, array(
        //         CURLOPT_URL => 'https://sodeker.ddns.net:5001/webapi/query.cgi?api=SYNO.API.Info&version=1&method=query&query=all',
        //         CURLOPT_RETURNTRANSFER => true,
        //         CURLOPT_ENCODING => '',
        //         CURLOPT_MAXREDIRS => 10,
        //         CURLOPT_TIMEOUT => 0,
        //         CURLOPT_FOLLOWLOCATION => true,
        //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //         CURLOPT_CUSTOMREQUEST => 'GET',
        //         CURLOPT_HTTPHEADER => array(
        //             'Accept: application/json',
        //             'Cookie: did=zfnLc8K6znucIAEo9ihqFpISPOENsd5sOGE55jvzAssOS2hvuxmg00aIJ137MZiM3HhxGrcUt7zs6-tIbt1u6Q; id=D5IL0qgU-hs9iWFuq17f6rWGuMMedFS1It51YYhPtv0qYKegO2T_hBkNOh8zsVQ6x4lVEGLTOda4zgPteJTQ4s'
        //         ),
        //     ));
        //     $response = curl_exec($curl);
        //     curl_close($curl);
        // } catch (\Throwable $th) {
        //     $response = ['Titulo'=>'error','token'=> $th];
        // }
        $url = "https://sodeker.ddns.net:5001/webapi/query.cgi?api=SYNO.API.Info&version=1&method=query&query=all";
        $json = file_get_contents($url);
        $response = json_decode($json, true);
        dd($response);
    }
    public function obtenerTokenApiBackSynology() {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://sodeker.online:5001/webapi/query.cgi?api=SYNO.API.Info&version=1&method=query&query=all',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Accept: application/json',
                'Cookie: did=Zobj7p_noToiKgJSTUXS9hNtmKMagsMW6Ng1rlvrDEvBSfJBt7z8YCCIz3Ur8_1_nRzBVb2vw4D4J77jQo1J_Q'
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        dd($response);
    }
    public function obtenerTokenApiBackSynology2() {
        // Obtener la última posición para un sPlate específico
        $sPlate = 'TTS220'; // Puedes especificar el valor de sPlate aquí
        $response = Http::get('http://localhost:3000/ultima-posicion/' . $sPlate);
        if ($response->successful()) {
            // La solicitud fue exitosa
            $data = $response->json(); // Obtener los datos de la respuesta como un array JSON
            // Hacer lo que necesites con los datos
            dd($data); // Por ejemplo, imprimir los datos
        } else {
            // La solicitud falló
            $statusCode = $response->status(); // Obtener el código de estado HTTP
            $errorMessage = $response->body(); // Obtener el mensaje de error
            // Manejar el error según sea necesario
            dd("Error: {$statusCode} - {$errorMessage}");
        }
    }
    public function envioRutaApipatch() {
        $datos=json_decode($_POST['data']);
        $token="";
        $responseBody="";
        try {
            $ruta=$datos->ruta;
                $apiURL = $ruta;
                $postInput = $datos->postInput;
            $myToken='Bearer '.$datos->Token;
                $headers = [
                'Authorization'=>$myToken
                ];
                $response = Http::withToken($datos->Token)->withBody($postInput, 'application/json')->patch($apiURL,$postInput);
                $statusCode = $response->status();
                $responseBody = json_decode($response->getBody(), true);
            $token=$datos->Token;
                $mensaje=['Titulo'=>'Éxito','token'=> $responseBody];
        } catch (\Throwable $th) {
            $token="";
            $mensaje=['Titulo'=>'error','token'=> $th];
        }
        return json_encode($mensaje);
    }
    function showDetail(Request $request,$id,$modulo) {
        $idDetalle=$id;
        $moduloDetalle=$modulo;
        switch ($modulo) {
            case 'INGENIERIA':
                return view('ingenierias.index');
            break;
            case 'RADICADO':
                return view('radicacion.index');
            break;
        }
    }
    public function listarArchivos() {
        $archivos = Storage::disk('synology_ftp')->files('skala/');
        dd($archivos);
        // return view('archivos.index', ['archivos' => $archivos]);
    }
    public function enviarArchivoFtp(Request $request)
    {
        // Datos de conexión al servidor Synology
        $host = 'sodeker.online';
        $port = 21;
        $username = 'skala';
        $password = 'N0fEkYdw';
        $ruta_servidor = '/Skala/';
        // Ruta local del archivo que deseas enviar
        $archivo_local = '/ruta/local/del/archivo/archivo.txt';
        // Conectarse al servidor SFTP
        $sftp = new SFTP($host, $port);
        if (!$sftp->login($username, $password)) {
            // Manejar error de conexión
            return "Error de autenticación";
        }
        // Subir archivo al servidor
        if (!$sftp->put($ruta_servidor . '/nombre_archivo_en_servidor.txt', $archivo_local, SFTP::SOURCE_LOCAL_FILE)) {
            // Manejar error al subir el archivo
            return "Error al subir archivo";
        }
        // Cerrar conexión
        $sftp->disconnect();
        return "Archivo enviado con éxito";
    }
    //funciones del syncnology
    public function obtenerTokenSyncnology() {
        try {
            // Realiza la solicitud HTTP
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Cookie' => 'did=9tNn90AdMfV2m_TeBKfJnbZ65crPwZRx0wrxDEi6n7Mz0lhwahpLP5TSMfkY-bvxE3kW35HH-H5GdWLEq_AdAQ; id=-6vgfGlchqtza1j9ZOPWaaT80JvXECc5LMjmqWgM_is3Jp0pU2kFqulWKMCC75zsQWUvarjqUML9p59RZ1v304'
            ])->get('https://sodeker.ddns.net:5001/webapi/auth.cgi?api=SYNO.API.Auth&version=3&method=login&account=skala&passwd=N0fEkYdw&session=FileStation&format=cookie');
            // Decodifica la respuesta JSON
            $responseData = json_decode($response->body(), true);
            // Verifica si la solicitud fue exitosa
            if ($responseData['success']) {
                // Captura los datos en variables
                $did = $responseData['data']['did'];
                $sid = $responseData['data']['sid'];
                // Devuelve un array con los valores capturados
                return ['did' => $did, 'sid' => $sid];
            } else {
                // Si la solicitud no fue exitosa, lanza una excepción
                throw new Exception("Error en la solicitud");
            }
        } catch (Exception $e) {
            // Maneja la excepción mostrando un mensaje de error
            echo "Error: " . $e->getMessage();
            return null;
        }
    }
    public function enviarAllArchivosTercerosNas()
    {
        try {
            // Obtener los registros de la tabla 'terceros_adjuntos' que cumplan con los siguientes criterios:
            // - 'idTercero' no es nulo.
            // - 'url_nas' es nulo.
            // - 'is_exist' es nulo.
            // Se limita la consulta a 5 registros.
            $adjuntos = DB::table('terceros_adjuntos')
                ->select('id', 'url', 'idTercero')
                ->where('idTercero', '!=', null)
                ->where('url_nas', '=', null)
                ->whereNull('is_exist')
                ->limit(5)
                ->get();
            // Recorrer cada uno de los registros obtenidos
            foreach ($adjuntos as $adjunto) {
                // Extraer los valores de 'id', 'url' y 'idTercero' de cada registro
                $id = $adjunto->id;
                $url = $adjunto->url;
                $idTercero = $adjunto->idTercero;
                // Convertir la URL completa en una ruta relativa eliminando el prefijo
                $relativePath = str_replace('https://skala.sodeker.com/storage/', '', $url);
                $relativePath = str_replace('storage/', '', $relativePath);
                // Construir la ruta completa del archivo local basado en la ruta relativa
                $localFilePath = storage_path("app/public/{$relativePath}");
                // Obtener el nombre y la extensión del archivo
                $fileName = basename($relativePath);
                $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                // Generar un nuevo nombre de archivo utilizando un UUID y manteniendo la extensión original
                $newFileName = Str::uuid()->toString() . '.' . $fileExtension;
                // Definir la ruta remota en el NAS donde se almacenará el archivo
                $nasFilePath = "Terceros/{$idTercero}/{$newFileName}";
                // Verificar si el archivo local existe antes de intentar enviarlo
                if (file_exists($localFilePath)) {
                    // Subir el archivo al NAS
                    Storage::disk('nasServer')->put($nasFilePath, file_get_contents($localFilePath));
                    // Buscar el registro correspondiente en la tabla 'terceros_adjuntos'
                    $row = terceros_adjuntos::find($id);
                    if ($row) {
                        // Actualizar los campos del registro para reflejar que el archivo fue enviado al NAS
                        $row->url_nas = $nasFilePath;
                        $row->is_enviado_nas = 1;
                        $row->is_exist = 1;
                        $row->save();
                    }
                } else {
                    // Si el archivo local no existe, marcar el registro como no existente
                    $row = terceros_adjuntos::find($id);
                    if ($row) {
                        $row->is_exist = 0;
                        $row->save();
                    }
                }
            }
        } catch (\Throwable $th) {
            // Manejar cualquier excepción que ocurra durante el proceso
            // (Podrías loguear el error aquí si es necesario)
        }
        // Retornar 'true' para indicar que la función se ejecutó con éxito
        return true;
    }
    public function mostrarDocumentoTercerosNas()
    {
        $datos=json_decode($_POST['data']);
        $url = "";
        try {
            $id=$datos->id;
            // Buscar el registro en la base de datos usando el ID proporcionado
            $adjunto = terceros_adjuntos::find($id);
            // dd($adjunto);
            if (!$adjunto || !$adjunto->url_nas) {
                return response()->json(['error' => 'Documento no encontrado'], 200);
            }
            // Obtener la ruta del archivo en el NAS
            $nasFilePath = $adjunto->url_nas;
            // $nombreTemporal = $adjunto->url_nas;
            // Eliminar archivos temporales anteriores al día actual
            $this->eliminarArchivosTemporalesAntiguos();
            // Obtener el contenido del archivo desde el NAS
            if (Storage::disk('nasServer')->exists($nasFilePath)) {
                $fileContent = Storage::disk('nasServer')->get($nasFilePath);
                $nombre=$adjunto->nombre;
                // Generar un nombre temporal único para almacenar el archivo en el servidor local
                // Str::random(10) .
                $tempFileName = $nombre.'_'.Str::random(10). '.' . pathinfo($nasFilePath, PATHINFO_EXTENSION);
                $tempFilePath = storage_path("app/public/temporal/{$tempFileName}");
                // Guardar el archivo temporalmente en el servidor local
                file_put_contents($tempFilePath, $fileContent);
                // Devolver la URL pública del archivo temporal para mostrarlo en un iframe
                $url = url("storage/temporal/{$tempFileName}");
                $mensaje = ['Titulo' => 'Éxito', 'Respuesta' => 'Se realizó la consulta', 'Tipo' => 'success', 'url' => $url];
            } else {
                $mensaje = ['Titulo' => 'Error', 'Respuesta' => 'Archivo no encontrado en el NAS', 'Tipo' => 'error', 'url' => $url];
            }
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ['Titulo' => 'Error', 'Respuesta' => 'Algo salió mal, contacte con el administrador', 'Tipo' => 'error', 'url' => $url];
        }
        return json_encode($mensaje);
    }
    private function eliminarArchivosTemporalesAntiguos()
    {
        // Obtener la ruta de la carpeta temporal
        $tempDir = storage_path('temporal');
        // Obtener todos los archivos en la carpeta temporal
        $files = glob("{$tempDir}/*");
        // Obtener la fecha actual
        $today = date('Y-m-d');
        foreach ($files as $file) {
            // Verificar si el archivo fue modificado antes del día actual
            if (date('Y-m-d', filemtime($file)) < $today) {
                // Eliminar el archivo
                unlink($file);
            }
        }
    }
    public function descargarDocumentoNas(Request $request, $id)
    {
        try {
            // Buscar el registro en la base de datos usando el ID proporcionado
            $adjunto = terceros_adjuntos::find($id);
            if (!$adjunto || !$adjunto->url_nas) {
                return response()->json(['error' => 'Documento no encontrado'], 200);
            }
            // Obtener la ruta del archivo en el NAS
            $nasFilePath = $adjunto->url_nas;
            // Verificar si el archivo existe en el NAS
            if (Storage::disk('nasServer')->exists($nasFilePath)) {
                // Obtener el contenido del archivo desde el NAS
                $fileContent = Storage::disk('nasServer')->get($nasFilePath);
                // Definir un nombre para el archivo descargado
                // $downloadFileName = basename($nasFilePath);
                $nombre=$adjunto->nombre;
                $downloadFileName = $nombre.'_'.Str::random(10). '.' . pathinfo($nasFilePath, PATHINFO_EXTENSION);
                // Construir la ruta correcta para el archivo temporal
                $tempFilePath = storage_path("app/public/temporal/{$downloadFileName}");
                // Guardar el archivo temporalmente
                file_put_contents($tempFilePath, $fileContent);
                // Obtener el tipo MIME del archivo
                $mimeType = mime_content_type($tempFilePath);
                // Generar la URL pública del archivo temporal
                $url = url("storage/temporal/{$downloadFileName}");
                // Devolver la URL del archivo temporal
                return response()->json([
                    'url' => $url,
                    'mimeType' => $mimeType
                ]);
            } else {
                return response()->json(['error' => 'Archivo no encontrado en el NAS'], 200);
            }
        } catch (\Throwable $th) {
            // Manejo de errores
            return response()->json(['error' => 'Error al procesar la solicitud'], 200);
        }
    }
    // public function descargarDocumentoNas(Request $request, $id)
    // {
    //     try {
    //         // Buscar el registro en la base de datos usando el ID proporcionado
    //         $adjunto = terceros_adjuntos::find($id);
    //         if (!$adjunto || !$adjunto->url_nas) {
    //             return response()->json(['error' => 'Documento no encontrado'], 404);
    //         }
    //         // Obtener la ruta del archivo en el NAS
    //         $nasFilePath = $adjunto->url_nas;
    //         // Verificar si el archivo existe en el NAS
    //         if (Storage::disk('nasServer')->exists($nasFilePath)) {
    //             // Obtener el contenido del archivo desde el NAS
    //             $fileContent = Storage::disk('nasServer')->get($nasFilePath);
    //             // Obtener el tipo MIME del archivo
    //             $mimeType = Storage::disk('nasServer')->mimeType($nasFilePath);
    //             // Definir un nombre para el archivo descargado
    //             $nombre = $adjunto->nombre;
    //             $downloadFileName = $nombre . '_' . Str::random(10) . '.' . pathinfo($nasFilePath, PATHINFO_EXTENSION);
    //             // Devolver el archivo directamente para descarga
    //             // return response($fileContent)
    //             //     ->header('Content-Type', $mimeType)
    //             //     ->header('Content-Disposition', 'attachment; filename="' . $downloadFileName . '"');
    //             return response($fileContent)
    //                 ->header('Content-Type', $mimeType)
    //                 ->header('Content-Disposition', 'inline; filename="' . $downloadFileName . '"');
    //         } else {
    //             return response()->json(['error' => 'Archivo no encontrado en el NAS'], 404);
    //         }
    //     } catch (\Throwable $th) {
    //         // Manejo de errores
    //         return response()->json(['error' => 'Error al procesar la solicitud'], 500);
    //     }
    // }
    public function enviarAllArchivosContratosNas()
    {
        try {
            // Obtener los primeros 5 registros de la tabla 'contratos_adjuntos' que no tienen 'url_nas' y que no se han marcado como existentes.
            $adjuntos = DB::table('contratos_adjuntos')
                ->select('id', 'idContrato', 'url')
                ->where('idContrato', '!=', null) // Filtrar registros donde 'idContrato' no sea nulo
                ->where('url_nas', '=', null) // Filtrar registros donde 'url_nas' es nulo
                ->whereNull('is_exist') // Filtrar registros donde 'is_exist' es nulo
                ->limit(4) // Limitar la cantidad de registros a 5
                ->get();
            // Iterar sobre cada registro obtenido
            foreach ($adjuntos as $adjunto) {
                // Extraer los datos necesarios del registro
                $id = $adjunto->id;
                $url = $adjunto->url;
                $idContrato = $adjunto->idContrato;
                // Convertir la URL a una ruta relativa en el almacenamiento, quitando el dominio
                $relativePath = str_replace('https://skala.sodeker.com/storage/', '', $url);
                $relativePath = str_replace('storage/', '', $relativePath);
                // Construir la ruta local completa del archivo
                $localFilePath = storage_path("app/public/{$relativePath}");
                // Obtener el nombre del archivo desde la ruta relativa
                $fileName = basename($relativePath);
                $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                // Generar un nuevo nombre de archivo utilizando un UUID, manteniendo la extensión original
                $newFileName = Str::uuid()->toString() . '.' . $fileExtension;
                // Definir la ruta remota en el NAS, manteniendo la estructura de la carpeta
                $nasFilePath = "Contratos/{$idContrato}/Documentos/{$newFileName}";
                // Verificar que el archivo exista localmente antes de enviarlo
                if (file_exists($localFilePath)) {
                    // Subir el archivo al NAS
                    Storage::disk('nasServer')->put($nasFilePath, file_get_contents($localFilePath));
                    // Actualizar el registro en la base de datos
                    $row = contratos_adjuntos::find($id);
                    if ($row) {
                        $row->url_nas = $nasFilePath; // Guardar la ruta del archivo en el NAS
                        $row->is_enviado_nas = 1; // Marcar como enviado al NAS
                        $row->is_exist = 1; // Marcar como existente
                        $row->save(); // Guardar los cambios en la base de datos
                    }
                } else {
                    // Si el archivo no existe localmente, actualizar el registro indicando que no existe
                    $row = contratos_adjuntos::find($id);
                    if ($row) {
                        $row->is_exist = 0; // Marcar como no existente
                        $row->save(); // Guardar los cambios en la base de datos
                    }
                }
            }
        } catch (\Throwable $th) {
            // Manejo de errores: se captura cualquier excepción lanzada durante el proceso
            // Se podría registrar el error o realizar alguna otra acción en lugar de simplemente ignorarlo
        }
        return true; // Retornar true indicando que la función se ejecutó correctamente
    }    
    public function enviarAllArchivosChatSeguimientoContratoNas(){
        // Obtener los primeros 5 registros de la tabla 'chats_seguimientos_adjuntos' que no tienen 'url_nas' y que no se han marcado como existentes.
        $adjuntos = DB::table('chats_seguimientos_adjuntos')
            ->join('chats_seguimientos', 'chats_seguimientos.id', '=', 'chats_seguimientos_adjuntos.idSeguimiento')            
            ->select('chats_seguimientos_adjuntos.id','chats_seguimientos.idRegistro', 'chats_seguimientos_adjuntos.idSeguimiento', 'chats_seguimientos_adjuntos.url','chats_seguimientos.modulo')
            ->where('chats_seguimientos_adjuntos.idSeguimiento', '!=', null) // Filtrar registros donde 'idContrato' no sea nulo
            ->where('chats_seguimientos_adjuntos.url_nas', '=', null) // Filtrar registros donde 'url_nas' es nulo
            ->where('chats_seguimientos.modulo', '=', 'contratos') // Filtrar registros donde 'url_nas' es nulo
            ->whereNull('chats_seguimientos_adjuntos.is_exist') // Filtrar registros donde 'is_exist' es nulo
            ->limit(4) // Limitar la cantidad de registros a 5
            ->get();
        // Iterar sobre cada registro obtenido
         // Iterar sobre cada registro obtenido
        foreach ($adjuntos as $adjunto) {
            // Extraer los datos necesarios del registro
            $id = $adjunto->id;
            $url = $adjunto->url;
            $idContrato = $adjunto->idRegistro;
            // Convertir la URL a una ruta relativa en el almacenamiento, quitando el dominio
            $relativePath = str_replace('https://skala.sodeker.com/storage/', '', $url);
            $relativePath = str_replace('storage/', '', $relativePath);
            // Construir la ruta local completa del archivo
            $localFilePath = storage_path("app/public/{$relativePath}");
            // Obtener el nombre del archivo desde la ruta relativa
            $fileName = basename($relativePath);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            // Generar un nuevo nombre de archivo utilizando un UUID, manteniendo la extensión original
            $newFileName = Str::uuid()->toString() . '.' . $fileExtension;
            // Definir la ruta remota en el NAS, manteniendo la estructura de la carpeta
            $carpeta='Seguimientos';
            $nasFilePath = "Contratos/{$idContrato}/{$carpeta}/{$newFileName}";
            // Verificar que el archivo exista localmente antes de enviarlo
            if (file_exists($localFilePath)) {
                // Subir el archivo al NAS
                Storage::disk('nasServer')->put($nasFilePath, file_get_contents($localFilePath));
                // Actualizar el registro en la base de datos
                $row = chats_seguimientos_adjuntos::find($id);
                if ($row) {
                    $row->url_nas = $nasFilePath; // Guardar la ruta del archivo en el NAS
                    $row->is_enviado_nas = 1; // Marcar como enviado al NAS
                    $row->is_exist = 1; // Marcar como existente
                    $row->save(); // Guardar los cambios en la base de datos
                }
            } else {
                // Si el archivo no existe localmente, actualizar el registro indicando que no existe
                $row = chats_seguimientos_adjuntos::find($id);
                if ($row) {
                    $row->is_exist = 0; // Marcar como no existente
                    $row->save(); // Guardar los cambios en la base de datos
                }
            }
        }
        return true; // Retornar true indicando que la función se ejecutó correctamente
    }

    public function enviarAllArchivosChatRespuestaSeguimientoContratoNas(){
        // Obtener los primeros 5 registros de la tabla 'chats_seguimientos_adjuntos' que no tienen 'url_nas' y que no se han marcado como existentes.
        $adjuntos = DB::table('chats_respuestas_adjuntos')
            ->join('chats_respuestas', 'chats_respuestas.id', '=', 'chats_respuestas_adjuntos.idRespuesta')
            ->join('chats_seguimientos', 'chats_seguimientos.id', '=', 'chats_respuestas.id_seguimiento')
            ->select('chats_respuestas_adjuntos.id','chats_seguimientos.idRegistro', 'chats_respuestas_adjuntos.idRespuesta', 'chats_respuestas_adjuntos.url','chats_seguimientos.modulo')
            ->where('chats_respuestas_adjuntos.idRespuesta', '!=', null) // Filtrar registros donde ' no sea nulo
            ->where('chats_respuestas_adjuntos.url_nas', '=', null) // Filtrar registros donde 'url_nas' es nulo
            ->where('chats_seguimientos.modulo', '=', 'contratos') // Filtrar registros donde 'url_nas' es nulo
            ->whereNull('chats_respuestas_adjuntos.is_exist') // Filtrar registros donde 'is_exist' es nulo
            ->limit(4) // Limitar la cantidad de registros a 5
            ->get();
            
        // Iterar sobre cada registro obtenido
         // Iterar sobre cada registro obtenido
        foreach ($adjuntos as $adjunto) {
            // Extraer los datos necesarios del registro
            $id = $adjunto->id;
            $url = $adjunto->url;
            $idContrato = $adjunto->idRegistro;
            // Convertir la URL a una ruta relativa en el almacenamiento, quitando el dominio
            $relativePath = str_replace('https://skala.sodeker.com/storage/', '', $url);
            $relativePath = str_replace('storage/', '', $relativePath);
            // Construir la ruta local completa del archivo
            $localFilePath = storage_path("app/public/{$relativePath}");
            // Obtener el nombre del archivo desde la ruta relativa
            $fileName = basename($relativePath);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            // Generar un nuevo nombre de archivo utilizando un UUID, manteniendo la extensión original
            $newFileName = Str::uuid()->toString() . '.' . $fileExtension;
            // Definir la ruta remota en el NAS, manteniendo la estructura de la carpeta
            $carpeta='Seguimientos/Respuestas';
            $nasFilePath = "Contratos/{$idContrato}/{$carpeta}/{$newFileName}";
            // Verificar que el archivo exista localmente antes de enviarlo
            if (file_exists($localFilePath)) {
                // Subir el archivo al NAS
                Storage::disk('nasServer')->put($nasFilePath, file_get_contents($localFilePath));
                // Actualizar el registro en la base de datos
                $row = chats_respuestas_adjuntos::find($id);
                if ($row) {
                    $row->url_nas = $nasFilePath; // Guardar la ruta del archivo en el NAS
                    $row->is_enviado_nas = 1; // Marcar como enviado al NAS
                    $row->is_exist = 1; // Marcar como existente
                    $row->save(); // Guardar los cambios en la base de datos
                }
            } else {
                // Si el archivo no existe localmente, actualizar el registro indicando que no existe
                $row = chats_respuestas_adjuntos::find($id);
                if ($row) {
                    $row->is_exist = 0; // Marcar como no existente
                    $row->save(); // Guardar los cambios en la base de datos
                }
            }
        }
        return true; // Retornar true indicando que la función se ejecutó correctamente
    }


    public function enviarAllArchivosChatSeguimientoRadicadosNas(){
        // Obtener los primeros 5 registros de la tabla 'chats_seguimientos_adjuntos' que no tienen 'url_nas' y que no se han marcado como existentes.
        $adjuntos = DB::table('chats_seguimientos_adjuntos')
            ->join('chats_seguimientos', 'chats_seguimientos.id', '=', 'chats_seguimientos_adjuntos.idSeguimiento')  
            ->join('radicaciones', 'radicaciones.id', '=', 'chats_seguimientos.idRegistro')          
            ->select('chats_seguimientos_adjuntos.id','chats_seguimientos.idRegistro', 'chats_seguimientos_adjuntos.idSeguimiento', 'chats_seguimientos_adjuntos.url','chats_seguimientos.modulo','radicaciones.idContrato')
            ->where('chats_seguimientos_adjuntos.idSeguimiento', '!=', null) // Filtrar registros donde 'idContrato' no sea nulo
            ->where('chats_seguimientos_adjuntos.url_nas', '=', null) // Filtrar registros donde 'url_nas' es nulo
            ->whereIn('chats_seguimientos.modulo', ['ingenieria','radicaciones']) // Filtrar registros donde 'url_nas' es nulo
            ->whereNull('chats_seguimientos_adjuntos.is_exist') // Filtrar registros donde 'is_exist' es nulo
            ->limit(4) // Limitar la cantidad de registros a 5
            ->get();
            // dd();
            
            
        // Iterar sobre cada registro obtenido
         // Iterar sobre cada registro obtenido
        foreach ($adjuntos as $adjunto) {
            // Extraer los datos necesarios del registro
            $id = $adjunto->id;
            $url = $adjunto->url;
            $idContrato = $adjunto->idContrato;
            $idRadicado = $adjunto->idRegistro;
            // Convertir la URL a una ruta relativa en el almacenamiento, quitando el dominio
            $relativePath = str_replace('https://skala.sodeker.com/storage/', '', $url);
            $relativePath = str_replace('storage/', '', $relativePath);
            // Construir la ruta local completa del archivo
            $localFilePath = storage_path("app/public/{$relativePath}");
            // Obtener el nombre del archivo desde la ruta relativa
            $fileName = basename($relativePath);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            // Generar un nuevo nombre de archivo utilizando un UUID, manteniendo la extensión original
            $newFileName = Str::uuid()->toString() . '.' . $fileExtension;
            // Definir la ruta remota en el NAS, manteniendo la estructura de la carpeta
            $carpeta="Radicados/{$idRadicado}/Seguimientos";
            $nasFilePath = "Contratos/{$idContrato}/{$carpeta}/{$newFileName}";
            // Verificar que el archivo exista localmente antes de enviarlo
            if (file_exists($localFilePath)) {
                // Subir el archivo al NAS
                Storage::disk('nasServer')->put($nasFilePath, file_get_contents($localFilePath));
                // Actualizar el registro en la base de datos
                $row = chats_seguimientos_adjuntos::find($id);
                if ($row) {
                    $row->url_nas = $nasFilePath; // Guardar la ruta del archivo en el NAS
                    $row->is_enviado_nas = 1; // Marcar como enviado al NAS
                    $row->is_exist = 1; // Marcar como existente
                    $row->save(); // Guardar los cambios en la base de datos
                }
            } else {
                // Si el archivo no existe localmente, actualizar el registro indicando que no existe
                $row = chats_seguimientos_adjuntos::find($id);
                if ($row) {
                    $row->is_exist = 0; // Marcar como no existente
                    $row->save(); // Guardar los cambios en la base de datos
                }
            }
        }
        return true; // Retornar true indicando que la función se ejecutó correctamente
    }

    public function enviarAllArchivosChatRespuestaSeguimientoRadicadosNas(){
        // Obtener los primeros 5 registros de la tabla 'chats_seguimientos_adjuntos' que no tienen 'url_nas' y que no se han marcado como existentes.
        $adjuntos = DB::table('chats_respuestas_adjuntos')
            ->join('chats_respuestas', 'chats_respuestas.id', '=', 'chats_respuestas_adjuntos.idRespuesta')
            ->join('chats_seguimientos', 'chats_seguimientos.id', '=', 'chats_respuestas.id_seguimiento')
            ->join('radicaciones', 'radicaciones.id', '=', 'chats_seguimientos.idRegistro')  
            ->select('chats_respuestas_adjuntos.id','chats_seguimientos.idRegistro', 'chats_respuestas_adjuntos.idRespuesta', 'chats_respuestas_adjuntos.url','chats_seguimientos.modulo','radicaciones.idContrato')
            ->where('chats_respuestas_adjuntos.idRespuesta', '!=', null) // Filtrar registros donde ' no sea nulo
            ->where('chats_respuestas_adjuntos.url_nas', '=', null) // Filtrar registros donde 'url_nas' es nulo
            ->whereIn('chats_seguimientos.modulo', ['ingenieria','radicaciones']) // Filtrar registros donde 'url_nas' es nulo
            ->whereNull('chats_respuestas_adjuntos.is_exist') // Filtrar registros donde 'is_exist' es nulo
            ->limit(4) // Limitar la cantidad de registros a 5
            ->get();
            
        // Iterar sobre cada registro obtenido
         // Iterar sobre cada registro obtenido
        foreach ($adjuntos as $adjunto) {
            // Extraer los datos necesarios del registro
            $id = $adjunto->id;
            $url = $adjunto->url;
            $idContrato = $adjunto->idContrato;
            $idRadicado = $adjunto->idRegistro;
            // Convertir la URL a una ruta relativa en el almacenamiento, quitando el dominio
            $relativePath = str_replace('https://skala.sodeker.com/storage/', '', $url);
            $relativePath = str_replace('storage/', '', $relativePath);
            // Construir la ruta local completa del archivo
            $localFilePath = storage_path("app/public/{$relativePath}");
            // Obtener el nombre del archivo desde la ruta relativa
            $fileName = basename($relativePath);
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            // Generar un nuevo nombre de archivo utilizando un UUID, manteniendo la extensión original
            $newFileName = Str::uuid()->toString() . '.' . $fileExtension;
            // Definir la ruta remota en el NAS, manteniendo la estructura de la carpeta
            $carpeta="Radicados/{$idRadicado}/Seguimientos/Respuestas";
            $nasFilePath = "Contratos/{$idContrato}/{$carpeta}/{$newFileName}";
            // Verificar que el archivo exista localmente antes de enviarlo
            if (file_exists($localFilePath)) {
                // Subir el archivo al NAS
                Storage::disk('nasServer')->put($nasFilePath, file_get_contents($localFilePath));
                // Actualizar el registro en la base de datos
                $row = chats_respuestas_adjuntos::find($id);
                if ($row) {
                    $row->url_nas = $nasFilePath; // Guardar la ruta del archivo en el NAS
                    $row->is_enviado_nas = 1; // Marcar como enviado al NAS
                    $row->is_exist = 1; // Marcar como existente
                    $row->save(); // Guardar los cambios en la base de datos
                }
            } else {
                // Si el archivo no existe localmente, actualizar el registro indicando que no existe
                $row = chats_respuestas_adjuntos::find($id);
                if ($row) {
                    $row->is_exist = 0; // Marcar como no existente
                    $row->save(); // Guardar los cambios en la base de datos
                }
            }
        }
        return true; // Retornar true indicando que la función se ejecutó correctamente
    }


}
