<?php

namespace App\Http\Controllers;

use App\Services\BrevoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MailerController extends Controller
{
    protected $brevoService;

    public function __construct(BrevoService $brevoService)
    {
        $this->brevoService = $brevoService;
    }

    // Enviar con Brevo
    public function sendMail() {
        $datos = json_decode($_POST['data']);
        $destinatarios= json_decode($datos->destinatariosArray);
        $asunto = $datos->asunto;
        $cuerpo = $datos->cuerpoHtml;
        try {
            Log::info('Sending email with Brevo', [
                'destinatarios' => $destinatarios,
                'asunto' => $asunto,
                'cuerpo' => $cuerpo
            ]);
            $to = [];
            foreach ($destinatarios as $destinatario) {
                $to[] = ['email' => $destinatario];
            }
            $subject = $asunto;
            $body = $cuerpo;
            $response = $this->brevoService->sendEmail($to, $subject, $body);
            return response()->json($response);
        } catch (\Throwable $th) {
            $response = $th;
            \Log::error('Error sending email: ' . $th->getMessage(), ['exception' => $th]);
        }

        return response()->json($response);
    }

    public function sendEmailTestAlferth() {
        try {
            $to = [['email' => 'desarrollo@sodeker.co']];
            $subject = 'Test Mail - Skala';
            $body = 'Body Test Mailer';
            $response = $this->brevoService->sendEmail($to, $subject, $body);
            \Log::info('Email sent: ' . json_encode($response));
        } catch (\Throwable $th) {
            $response = $th;
            \Log::error('Error sending email: ' . $th->getMessage(), ['exception' => $th]);
        }

        return response()->json($response);
    }

    // Enviar con Brevo
    public function sendMailTest(Request $request) {
        // $request->validate([
        //     'to' => 'required|email',
        //     'subject' => 'required|string',
        //     'body' => 'required|string',
        // ]);

        $to = [['email' => 'hasbel.africano@sodeker.co'],['email' => 'jalvim@ventanar.com']];
        $subject = 'Test Mail - Skala';
        $body = 'Body Test Mailer';

        $response = $this->brevoService->sendEmail($to, $subject, $body);

        return response()->json($response);
    }

}
