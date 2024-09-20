<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\CorreoController; 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\radicaciones;

use App\Exports\OrdenesProduccionExport;
use Illuminate\Support\Facades\Storage;

class EnvioDiarioCorreoOrdenesProduccion extends Command {

    protected $signature = 'email:daily';
    protected $description = 'Envía correos diarios a las 6 AM';

    public function handle() {
        try {
            Log::info('Entrar a ordenes de produccion');
            $this->OrdenesProduccionExport();
        } catch (\Throwable $th) {
            Log::error('No se pudo ver ordenes ' . $th->getMessage());
        }
    }

    public function OrdenesProduccionExport() {

        try {
            Log::info('Buscando ordenes de produccion');
            $fecha = date('Y-m-d');
            
            $ordenProduccion = radicaciones::query()
                ->select([
                    'radicaciones.nombresResponsables AS ResponsableIngenieria',
                    'radicaciones.consecutivo AS ConsecutivoRadicado',
                    'radicaciones_items_detalles.orden_produccion AS OrdenProduccion',
                    'radicaciones_items_detalles.cantidad_estructuras AS CantEstructuras',
                    'radicaciones_items_detalles.largo AS Largo',
                    'radicaciones_items_detalles.alto AS Alto',
                    'obras.nombre AS NombreObra',
                    'terceros.nombreCompletoBusqueda AS NombreCliente'
                ])
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('terceros', 'contratos.idCliente', '=', 'terceros.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->join('radicaciones_items', 'radicaciones.id', '=', 'radicaciones_items.idRadicacion')
                ->join('radicaciones_items_detalles', 'radicaciones_items.id', '=', 'radicaciones_items_detalles.idItemRadicacion')
                ->whereDate('radicaciones.fecha_bajar_planta', '=', $fecha)
                ->orderBy('radicaciones.consecutivo')
                ->get();
    
            Log::info($ordenProduccion);
    
            $export = new OrdenesProduccionExport($ordenProduccion);
            $filePath = $export->buildSpreadsheet();

            Log::info('El archivo se guardo en ' . $filePath);

            $this->EnviarCorreo($filePath);
            
            return response()->download($filePath);
        } catch (\Throwable $th) {
            Log::error('No se pudo exportar ' . $th->getMessage());
        }
    }

    public function EnviarCorreo($filePath) {
        try { 
            $fecha = date('d M, Y');

            $destinatarios = ['samuelalvarez@ventanar.com', 'angelagiraldo@ventanar.com'];
            $asunto = 'OPS - ' . $fecha;
            $cuerpo = '<h3>Hola,</h3><p>Se adjunta documento con las órdenes de producción del día ' . $fecha . '. Revise por favor todos los detalles y coordine cualquier ajuste necesario.</p>';
            $adjuntos[] = $filePath; // Ruta del archivo adjunto

            $mail = new PHPMailer(true);
            try {
                $mail->SMTPDebug = 0; // Enable verbose debug output
                $mail->isSMTP(); // Send using SMTP
                $mail->Host = 'mail.sodeker.com'; // Set the SMTP server to send through
                $mail->SMTPAuth = true; // Enable SMTP authentication
                $mail->Username = 'heyner.becerra@sodeker.com'; // SMTP username
                $mail->Password = 'Sodeker123'; // SMTP password
                $mail->SMTPSecure = 'ssl'; // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` also accepted
                $mail->Port = 465; // TCP port to connect to
        
                // SSL Options
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );
        
                $mail->setFrom('contactenos@sodeker.com', 'SKALA');
                $mail->addBCC('heynerlbr@gmail.com');
                $mail->addBCC('hasbel.africano@sodeker.co');
                $mail->addBCC('derinjos2436@hotmail.com');
        
                // Add each recipient
                foreach ($destinatarios as $destinatario) {
                    $mail->addAddress($destinatario);
                }
        
                // Attach each file
                foreach ($adjuntos as $adjunto) {
                    $mail->addAttachment($adjunto); // Add attachments
                }
        
                $mail->isHTML(true); // Set email format to HTML
                $mail->Subject = utf8_decode($asunto);
                $mail->Body = utf8_decode($cuerpo);

                Log::info('Intentando enviar correo a ' . implode(", ", $destinatarios));

                $mail->send();
                Log::info('Correo enviado exitosamente.');
                // Clear all addresses and attachments for next loop
                $mail->clearAddresses();
                $mail->clearAttachments();
        
                return true;
            } catch (Exception $e) {
                Log::error("Error al enviar correo: " . $e->getMessage());
                return false; // Cambiar a false para indicar fallo
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    
}