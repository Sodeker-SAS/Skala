<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class produccion_programacion_semanas extends Model
{
    use HasFactory;

    // 1 = abierta | 2 = cerrada
    public const ABIERTA = 1;
    public const CERRADA = 2;

    protected $table = 'produccion_programacion_semanas';
    protected $fillable = [
        'clave',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'fecha_apertura',
        'id_usuario_abre',
        'fecha_cierre',
        'id_usuario_cierra',
        'fecha_corte',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
    public $timestamps = false;
}
