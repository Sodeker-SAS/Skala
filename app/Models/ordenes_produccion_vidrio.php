<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_vidrio extends Model
{
    use HasFactory;
    protected $table = 'ordenes_produccion_vidrio';

    protected $fillable = [
        'id_tipologia',
        'id_sistema',
        'minimo_largo',
        'maximo_largo',
        'minimo_alto',
        'maximo_alto',
        'nombre_adjunto',
        'url_adjunto',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
