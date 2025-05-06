<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class precios_tipologias extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_tipologia',
        'id_sistema',
        'minimo_largo',
        'maximo_largo',
        'minimo_alto',
        'maximo_alto',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
