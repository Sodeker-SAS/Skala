<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Models\User;
class SmsController extends Controller
{
    public function sendSms(Request $request)
    {
        $datos=json_decode($_POST['data']);
        $telefono=$datos->telefono;
        $sms=$datos->sms;
        // Definir el cuerpo de la solicitud
        $requestBody = [
            'client' => '743',
            'key' => 'ec70db7460fc1ccac5b57dadaf62b5c86e8f77945dcedceb58854',
            'phone' => $telefono,
            'sms' => $sms,
            // 'groups' => 'AQUI_ID_DE_GRUPOS'
        ];
        // Configurar los encabezados
        $headers = [
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Accept' => 'application/json'
        ];
        try {
            // Crear una instancia de GuzzleHttp Client
            $client = new Client();
            // Realizar la solicitud POST
            $response = $client->post('https://www.onurix.com/api/v1/sms/send', [
                'headers' => $headers,
                'form_params' => $requestBody
            ]);
            // Obtener el cuerpo de la respuesta
            $responseBody = json_decode($response->getBody(), true);
            // Retornar la respuesta como JSON
            return response()->json($responseBody);
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            // Manejar las excepciones de Guzzle
            return response()->json([
                'error' => 'Error al enviar SMS',
                'message' => $e->getMessage()
            ], $e->getCode());
        }
    }
    function crearMensajeSms($telfeno,$descripcion)  {
            try {
                $telefono=$telfeno;
                $sms=$descripcion;
                // Definir el cuerpo de la solicitud
                $requestBody = [
                    'client' => '743',
                    'key' => 'ec70db7460fc1ccac5b57dadaf62b5c86e8f77945dcedceb58854',
                    'phone' => $telefono,
                    'sms' => $sms,
                    // 'groups' => 'AQUI_ID_DE_GRUPOS'
                ];
                // Configurar los encabezados
                $headers = [
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'Accept' => 'application/json'
                ];
                    // Crear una instancia de GuzzleHttp Client
                    $client = new Client();
                    // Realizar la solicitud POST
                    $response = $client->post('https://www.onurix.com/api/v1/sms/send', [
                        'headers' => $headers,
                        'form_params' => $requestBody
                    ]);
                    // Obtener el cuerpo de la respuesta
                    $responseBody = json_decode($response->getBody(), true);
                    // Retornar la respuesta como JSON
                    // return response()->json($responseBody);
                    return true;
            } catch (\GuzzleHttp\Exception\BadResponseException $e) {
                // Manejar las excepciones de Guzzle
                return response()->json([
                    'error' => 'Error al enviar SMS',
                    'message' => $e->getMessage()
                ], $e->getCode());
            }
    }
    function crearMensajeSmsGlobal()  {
        $datos=json_decode($_POST["data"]);
        try {
            // $telefono=$telfeno;
            // $sms=$descripcion;
            $sms=$datos->mensaje;
            $destinatarios=$datos->destinatarios;
            $sms = substr($sms, 0, 120);
        
            // $this->crearMensajeSms('3138402321','M-SKALA: '.$sms);
            // $this->crearMensajeSms('3192807632','M-SKALA: '.$sms);
            foreach ($destinatarios as $destinatario) {
                if ($destinatario!=null) {
                    $usuario=User::where('email','=',$destinatario)->first();
                    if ($usuario) {
                        $telefono=$usuario->telefono;
                        if ($telefono!="" && $telefono!=null) {
                            // # code...
                            // $SmsController =new  SmsController();
                            // $SmsController->crearMensajeSms($telefono,$asunto);
                            // Definir el cuerpo de la solicitud
                                $requestBody = [
                                    'client' => '743',
                                    'key' => 'ec70db7460fc1ccac5b57dadaf62b5c86e8f77945dcedceb58854',
                                    'phone' => $telefono,
                                    'sms' => $sms,
                                    // 'groups' => 'AQUI_ID_DE_GRUPOS'
                                ];
                                // Configurar los encabezados
                                $headers = [
                                    'Content-Type' => 'application/x-www-form-urlencoded',
                                    'Accept' => 'application/json'
                                ];
                                    // Crear una instancia de GuzzleHttp Client
                                    $client = new Client();
                                    // Realizar la solicitud POST
                                    $response = $client->post('https://www.onurix.com/api/v1/sms/send', [
                                        'headers' => $headers,
                                        'form_params' => $requestBody
                                    ]);
                                    // Obtener el cuerpo de la respuesta
                                    $responseBody = json_decode($response->getBody(), true);
                        }
                    }
                }
            }  
            // Retornar la respuesta como JSON
            return response()->json($responseBody);
            // return true;
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            // Manejar las excepciones de Guzzle
            return response()->json([
                'error' => 'Error al enviar SMS',
                'message' => $e->getMessage()
            ], $e->getCode());
        }
    }
}
