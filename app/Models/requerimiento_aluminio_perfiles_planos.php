<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class requerimiento_aluminio_perfiles_planos extends Model
{
    use HasFactory;
    protected $fillable = [
        'codigo_gest',
        'nombre',
        'url',
        'extension',
        'tamanomb',
        'id_usuario_crea',
        'created_at',
        'updated_at',
    ];
}
