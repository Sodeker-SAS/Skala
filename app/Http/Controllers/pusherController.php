<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Pusher\Pusher;
class pusherController extends Controller
{
        // $accion='Se ha creado un despacho nuevo con código '.$codigo;
        //     DespachosController::pusherMensajeDespachoEvent($accion);

        public function pusherMensajeEvent($accion,$idContrato)
        {
            // $userIDRegional = Auth::user()->idRegional;
            // $role=Auth::user()->roles()->first()->name;
            // require __DIR__ . '/vendor/autoload.php';
            require base_path("vendor/autoload.php");
            $pusher = new Pusher(
              "dc8f658e4c02f648da59",
              "9ebd6d4b93df7fcb567b",
              "1661694",
              array('cluster' => 'us2')
            );
            // $app_id = 'YOUR_APP_ID';
            // $app_key = 'YOUR_APP_KEY';
            // $app_secret = 'YOUR_APP_SECRET';
            // $app_cluster = 'YOUR_APP_CLUSTER';
            // $pusher = new Pusher\Pusher($app_key, $app_secret, $app_id, ['cluster' => $app_cluster]);
            $pusher->trigger('skala-create', 'StatusSkalaEvent', array('message' => $accion,'idContrato' => $idContrato));
            return 'ok';
        }    
}
