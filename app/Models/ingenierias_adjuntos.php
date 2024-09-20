<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ingenierias_adjuntos extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'url',
        'extension',
        'id_radicacion',
        'fecha_vigencia',
        'con_fecha',
        'tamanomb',
        'tipo_documento',
        'id_usuario_crea',
        'fecha_crea'                  
    ];

    public $timestamps = false;
}
