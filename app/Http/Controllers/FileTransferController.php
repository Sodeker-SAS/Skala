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
    // Transferir archivos al Sinology
    public function transferToSynology(Request $request,$localFilePath, $remoteFilePath)
    {

        // dd('llega');
        try {
            $ftpHost = "sodeker.online";
            $ftpUsername = "skala";
            $ftpPassword = "N0fEkYdw";
            $ftpPort = "22";         
            $sftp = new SFTP($ftpHost, $ftpPort);
            // $sftp->setLogger(new Logger('SFTP', new Screen()));
            if (!$sftp->login($ftpUsername, $ftpPassword)) {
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
