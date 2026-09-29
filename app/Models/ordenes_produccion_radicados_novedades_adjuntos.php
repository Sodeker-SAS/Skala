<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_radicados_novedades_adjuntos extends Model
{
    protected $table = 'ordenes_produccion_radicados_novedades_adjuntos';

    protected $fillable = [
        'id_novedad',
        'nombre',
        'url',
        'extension',
        'tamanomb',
        'id_usuario_crea',
    ];
}
