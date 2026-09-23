<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tablas de seguimientos (chats_seguimientos y sus adjuntos) para las pruebas
 * de los endpoints de seguimientos de instalación.
 */
trait CreaTablasSeguimientos
{
    protected function crearTablasSeguimientos(): void
    {
        Schema::create('chats_seguimientos', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->text('descripcion')->nullable();
            $tabla->text('tareas_seguimiento')->nullable();
            $tabla->integer('idResponsable')->nullable();
            $tabla->integer('idUsuarioCrea')->nullable();
            $tabla->date('fechaCrea')->nullable();
            $tabla->integer('tipoSeguimiento')->nullable();
            $tabla->integer('idRegistro')->nullable();
            $tabla->text('url')->nullable();
            $tabla->text('extension')->nullable();
            $tabla->text('idCliente')->nullable();
            $tabla->text('nombreCliente')->nullable();
            $tabla->text('paraCliente')->nullable();
            $tabla->text('respondio')->nullable();
            $tabla->text('modulo')->nullable();
        });

        Schema::create('chats_seguimientos_adjuntos', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->text('nombre')->nullable();
            $tabla->text('url')->nullable();
            $tabla->text('extension')->nullable();
            $tabla->text('tamanomb')->nullable();
            $tabla->integer('idSeguimiento')->nullable();
            $tabla->text('url_nas')->nullable();
            $tabla->boolean('is_exist')->nullable();
            $tabla->boolean('is_enviado_nas')->nullable();
        });
    }
}
