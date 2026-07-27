<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
// use phpseclib\Net\SFTP;
use phpseclib3\Net\SFTP;
use phpseclib3\Common\Logger;
use phpseclib3\Common\Output\Screen;



class FileTransferController extends Controller
{
    // Abrir la conexion al Synology. Se reutiliza para no volver a autenticar por
    // cada archivo, que es lo que hace lenta la carga de varios adjuntos.
    private function conectarSynology()
    {
        if (!config('services.synology.enabled')) {
            return null;
        }
        $ftpHost = "sodeker.online";
        $ftpUsername = "skala";
        $ftpPassword = "N0fEkYdw";
        $ftpPort = "22";
        $sftp = new SFTP($ftpHost, $ftpPort, config('services.synology.timeout'));
        // $sftp->setLogger(new Logger('SFTP', new Screen()));
        if (!$sftp->login($ftpUsername, $ftpPassword)) {
            return null;
        }
        return $sftp;
    }
    // Saber si la copia al Synology está habilitada en este entorno.
    public function synologyHabilitado()
    {
        return config('services.synology.enabled') ? true : false;
    }
    /**
     * Transferir varios archivos al Synology con una sola conexión.
     * Cada archivo es un array con las llaves rutaLocal y rutaRemota.
     * Retorna los archivos que no se pudieron transferir.
     */
    public function transferMultipleToSynology($archivos)
    {
        $fallidos=[];
        if (count($archivos) == 0 || !$this->synologyHabilitado()) {
            return $fallidos;
        }
        try {
            $sftp = $this->conectarSynology();
            if ($sftp == null) {
                return $archivos;
            }
            foreach ($archivos as $archivo) {
                if (!$sftp->put($archivo['rutaRemota'], $archivo['rutaLocal'], SFTP::SOURCE_LOCAL_FILE)) {
                    array_push($fallidos,$archivo);
                }
            }
        } catch (\Throwable $th) {
            return $archivos;
        }
        return $fallidos;
    }
    // Transferir archivos al Sinology
    public function transferToSynology(Request $request,$localFilePath, $remoteFilePath)
    {

        // dd('llega');
        try {
            $sftp = $this->conectarSynology();
            if ($sftp == null) {
                // Manejo de errores si la conexión falla
                return "No se pudo conectar al servidor Synology";
            }
            // Subir archivo al servidor Synology
            // if ($sftp->put($remoteFilePath, $localFilePath->get(), SFTP::SOURCE_LOCAL_FILE)) {
            if ($sftp->put($remoteFilePath, $localFilePath, SFTP::SOURCE_LOCAL_FILE)) {
                // Éxito al transferir el archivo
                return "Archivo transferido con éxito a Synology";
            } else {
                // Manejo de errores si la transferencia falla
                return "Error al transferir archivo a Synology";
            }
        } catch (\Throwable $th) {
            //throw $th;
            // dd($th);
            return "Error: ".$th->getMessage();
        }
        
    }
}
