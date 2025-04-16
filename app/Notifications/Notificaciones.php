<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class Notificaciones extends Notification
{
    use Queueable;

    use Queueable;

    protected $tipo;
    protected $titulo;
    protected $mensaje;
    protected $modulo;
    protected $id_registro;

    public function __construct($tipo, $titulo, $mensaje, $modulo, $id_registro )
    {
        $this->tipo = $tipo;
        $this->titulo = $titulo;
        $this->mensaje = $mensaje;
        $this->modulo = $modulo;
        $this->id_registro = $id_registro;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'tipo' => $this->tipo,
            'titulo' => $this->titulo,
            'mensaje' => $this->mensaje,
            'modulo' => $this->modulo,
            'id_registro' => $this->id_registro,
        ];
    }

}
