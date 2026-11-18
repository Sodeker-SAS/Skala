<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class produccion_programacion_semana_ops extends Model
{
    use HasFactory;

    protected $table = 'produccion_programacion_semana_ops';
    protected $fillable = [
        'id_semana',
        'id_orden_produccion',
        'id_produccion_area',
        'id_produccion_linea',
        'm2',
        'actividad',
        'actividad_cierre',
        'estado_cierre',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
    public $timestamps = false;
}
