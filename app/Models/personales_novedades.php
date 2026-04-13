<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class personales_novedades extends Model
{
    protected $table = 'personales_novedades';

    protected $fillable = [
        'id_personal',
        'fecha_inicio',
        'fecha_fin',
        'tipo',
        'observaciones',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
    ];
}
