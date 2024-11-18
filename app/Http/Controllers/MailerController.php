<?php

namespace App\Http\Controllers;

use App\Services\BrevoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            $to = [];
            foreach ($destinatarios as $destinatario) {
                $to[] = ['email' => $destinatario];
            }
            $subject = $asunto;
            $body = $cuerpo;
            $response = $this->brevoService->sendEmail($to, $subject, $body);
        } catch (\Throwable $th) {
            $response = $th;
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
