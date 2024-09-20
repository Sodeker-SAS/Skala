<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\SynologyController; 

class EnvioArchivosNas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'envioArchivosNas';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $SynologyController= new SynologyController();
        //Enviando archivos de terceros
        $SynologyController->enviarAllArchivosTercerosNas();
        //Enviando archivos de contratos
        $SynologyController->enviarAllArchivosContratosNas();
        //Enviando archivos de chat seguimiento contrato
        $SynologyController->enviarAllArchivosChatSeguimientoContratoNas();
        //Enviando archivos de chat respuesta seguimiento contrato
        $SynologyController->enviarAllArchivosChatRespuestaSeguimientoContratoNas();
        //enviando archvios de chat segumientos de radicaciones y ingenieria
        $SynologyController->enviarAllArchivosChatSeguimientoRadicadosNas();
        //enviando archviso de las respuesta a los sueguimientos de los radicados
        $SynologyController->enviarAllArchivosChatRespuestaSeguimientoRadicadosNas();



    }
}
