<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tipos_etiquetas extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'descripcion',
        'estado',
        'is_agrupable',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
    ];

    public $timestamps = false;
}
