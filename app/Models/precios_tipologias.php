<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class precios_tipologias extends Model
{
    use HasFactory;

    protected $table = 'precios_tipologias';

    protected $fillable = [
        'id_tipologia',
        'id_sistema',
        'minimo_largo',
        'maximo_largo',
        'minimo_alto',
        'maximo_alto',
        'observaciones',
        'estado',
        'nombre_adjunto',
        'url_adjunto',
        'nombre_adjunto_referencia_pintura',
        'url_adjunto_referencia_pintura',
        'precio_referencia_pintura',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
