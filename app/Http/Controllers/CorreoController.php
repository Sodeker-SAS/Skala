<?php
namespace App\Http\Controllers;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use App\Http\Controllers\SmsController;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class CorreoController extends Controller {
    public function enviarCorreo($destinatarios, $asunto, $cuerpo) { 
        $mail = new PHPMailer(true);
        try {
            $mail->SMTPDebug = 0;
            // $mail->SMTPDebug = 0;                      //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP   
            $mail->Host       = 'mail.sodeker.com';                     //Set the SMTP server to send through 
            // $mail->Host       = 'mail.sodeker.com';                     //Set the SMTP server to send through 
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
              $mail->Username   = 'contactenos@sodeker.com';                     //SMTP username
            //  $mail->Username   = 'contactenos@sodeker.com';                     //SMTP username
            // $mail->Username   ='contactenos@sodeker.com';
            //  $mail->Password   = 'Sodeker123';                               //SMTP password     
             $mail->Password   = 'CzOnTgySy1F(';                               //SMTP password     
            // $mail->Password   = 'CzOnTgySy1F(';                               //SMTP password     
            // $mail->SMTPSecure = 'ssl';
            $mail->SMTPSecure = 'ssl';
            $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`        
            $mail->SMTPOptions = array( 
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            $mail->clearAddresses();
            $mail->clearAttachments();
            $mail->setFrom('contactenos@sodeker.com', 'SKALA'); 
            $mail->addBCC('derinjos2436@hotmail.com');
            foreach ($destinatarios as $destinatario) {
                $mail->addAddress($destinatario);
                // $mail->addAddress('derinjos2436@hotmail.com');
            }
            $mail->isHTML(true);
            $mail->Subject = utf8_decode($asunto);
            $mail->Body = utf8_decode($cuerpo);
            $mail->send();
            // Limpiar después de enviar
            $mail->clearAddresses();
            $mail->clearAttachments();
            return true;
        } catch (Exception $e) {
            return $e;
        }
    }
    public function enviarCorreoAprobacion()
    { 
        $datos = json_decode($_POST['data']);
        // $destinatario = $datos -> destinatariosArray;
        $asunto = $datos -> asunto;
        $cuerpo = $datos -> cuerpoHtml;
        // dd($datos);
        $mail = new PHPMailer(true);
        try {
            $mail->SMTPDebug = 0;
            // $mail->SMTPDebug = 0;                      //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP   
            $mail->Host       = 'mail.sodeker.com';                     //Set the SMTP server to send through 
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            // $mail->Username   = 'heyner.becerra@sodeker.co';                     //SMTP username
            // // $mail->Username   ='contactenos@sodeker.com';
            // $mail->Password   = 'Sodeker123';                               //SMTP password     
            $mail->Username   = 'contactenos@sodeker.com';                     //SMTP username
            // $mail->Username   ='contactenos@sodeker.com';
            $mail->Password   = 'CzOnTgySy1F(';                               //SMTP password     
            // $mail->SMTPSecure = 'ssl';
            $mail->SMTPSecure = 'ssl';
            $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`        
            $mail->SMTPOptions = array( 
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            $mail->clearAddresses();
            $mail->clearAttachments();
            $mail->setFrom('contactenos@sodeker.com', 'SKALA'); 
            // $mail->setFrom('contactenos@sodeker.com', 'SKALA');
            $mail->addBCC('heyner.becerra@sodeker.co');
            $mail->addBCC('derinjos2436@hotmail.com');
            // $mail->addBCC('hasbelcaro@yahoo.com');
            // $destinatarios = json_decode($destinatarios);
            $mail->addAddress('hasbelcaro@gmail.com');
            $mail->isHTML(true);
            $mail->Subject = utf8_decode($asunto);
            $mail->Body = utf8_decode($cuerpo);
            $mail->send();
            // Limpiar después de enviar
            $mail->clearAddresses();
            $mail->clearAttachments();
            return true;
        } catch (Exception $e) {
            dd($e);
            return $e;
        }
    }
    public function enviarCorreoPersonalizadoPost()
    {
        $datos = json_decode($_POST['data']);
        try {
            $destinatarios =  $datos->destinatariosArray;
            $destinatarios= json_decode($destinatarios);
            $asunto = $datos->asunto;            
            $cuerpo = $datos->cuerpoHtml;
            $envio=$this->enviarCorreo($destinatarios, $asunto, $cuerpo);
            if ($envio) {
                $mensaje=["mensaje"=>"Correo enviado correctamente."];
            } else {
                $mensaje=["mensaje"=>"Error al enviar el correo.".$envio];
            }
        } catch (\Throwable $th) {
            $mensaje=["mensaje"=>"Error al enviar el correo.".$th];
            //    dd($th);
        }
        return json_encode($mensaje);
    }
    public function enviarCorreoPersonalizado($destinatariosArray,$asunto,$cuerpoHmtl)
    {
        $destinatarios = $destinatariosArray;
        // $destinatarios= explode(",", $destinatarios);
        $asunto = $asunto;
        $cuerpo = $cuerpoHmtl;
        $envio=$this->enviarCorreo($destinatarios, $asunto, $cuerpo);
        if ($envio) {
            return "Correo enviado correctamente.";
        } else {
            return "Error al enviar el correo.";
        }
    }
    public function enviarCorreoPersonalizadoGet(Request $request,$destinatariosArray,$asunto,$cuerpoHmtl)
    {
        $destinatariosArray = json_decode($request->input('destinatariosArray'));
        $asunto = $request->input('asunto');
        $cuerpoHmtl = $request->input('cuerpoHmtl');
        if ($this->enviarCorreo($destinatarios, $asunto, $cuerpo)) {
            $mensaje=["mensaje"=>"Correo enviado correctamente."];
        } else {
            $mensaje=["mensaje"=>"Error al enviar el correo."];
        }
        return json_encode($mensaje);
    }
    // public function enviarCorreoPrueba($destinatarios, $asunto, $cuerpo)
    public function testMail()
    {
        $mail = new PHPMailer(true);
        try {
            $mail->SMTPDebug = 2;  // Enable verbose debug output
            // $mail->isSMTP();    // Send using SMTP
            // $mail->Mailer = "smtp";
            $mail->Host        = 'tls://smtp.office365.com'; // Set the SMTP server to send through
            $mail->SMTPAuth    = true;                       // Enable SMTP authentication
            $mail->Username    = 'logistica@sodeker.co';     // SMTP username
            $mail->Password    = 'S0D@2016*_K3R';            // SMTP password
            $mail->SMTPSecure  = 'tls';
            $mail->Port        = 587;
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            $mail->Priority = 1;
            // $mail->clearAddresses();
            // $mail->clearAttachments();
            $mail->setFrom('logistica@sodeker.co', 'Skala');
            $mail->addAddress('hasbel.africano@sodeker.co');
            // $mail->addAddress('desarrollo@sodeker.co');
            // $mail->addAddress('coordinadortecnologia@prevesa.co');
            $mail->addAddress('hasbelcaro@yahoo.com');
            // $destinatarios = json_decode($destinatarios);
            // foreach ($destinatarios as $destinatario) {
            //     $mail->addAddress($destinatario);
            // }
            $mail->addBCC('heyner.becerra@sodeker.co');
            $mail->addBCC('hasbelcaro@gmail.co');
            // $mail->addBCC('derinjos2436@hotmail.com');
            $mail->isHTML(true);
            $mail->Subject = utf8_decode('Test Skala');
            $mail->Body = utf8_decode('Pueda send mail');
            if ($mail->send()) {
                return true;
            } else {
                return false;
            }
            // Limpiar después de enviar
            // $mail->clearAddresses();
            // $mail->clearAttachments();
            // return true;
        } catch (Exception $e) {
            return $e;
        }
    }
}
