<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class asistencia_obras extends Model
{
    use HasFactory;
    protected $fillable = [
        'tipo',
        'id_obra',
        'id_personal',
        'fecha_ingreso',
        'fecha_salida',
        'hora_ingreso',
        'hora_salida',
        'novedad',
        'observaciones',
        'created_at',
        'updated_at',
        'id_usuario_crea',
        'id_usuario_modifica',
    ];
}
