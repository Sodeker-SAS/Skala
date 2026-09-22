<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class radicaciones_suspensiones_adjuntos extends Model
{
    protected $table = 'radicaciones_suspensiones_adjuntos';

    protected $fillable = [
        'id_suspension',
        'nombre',
        'url',
        'extension',
        'tamanomb',
        'id_usuario_crea',
        'fecha_crea',
    ];

    public $timestamps = false;
}
