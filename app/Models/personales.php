<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class personales extends Model
{
    use HasFactory;
    protected $fillable = [
        'identificacion',
        'nombre',
        'tipo',
        'fecha_ingreso',
        'fecha_retiro',
        'id_municipio',
        'id_cargo',
        'id_empresa',
        'estado',
        "id_usuario_crea",
        "id_usuario_modifica",
        "created_at",
        "updated_at"
    ];
}
