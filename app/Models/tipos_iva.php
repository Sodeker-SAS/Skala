<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tipos_iva extends Model
{
    use HasFactory;

    protected $table = 'tipos_iva';

    protected $fillable = [
        'codigo', 'descripcion', 'porcentaje', 'aplica_sobre', 'estado', 'id_usuario_crea', 'id_usuario_modifica', 'updated_at', 'created_at'
    ];
}
