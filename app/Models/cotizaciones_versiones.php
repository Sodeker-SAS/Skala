<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones_versiones extends Model
{
    use HasFactory;

    protected $fillable = [
        'version',
        'id_cotizacion',
        'id_parametros',
        'ids_items',
        'id_totales_cotizacion',
        'ids_adicionales',
        'json_cotizacion',
        'id_version_origen', // id de la version de la cual se duplico (id_self)
        'estado', // 0: en ejecuciòn (creando), 1:finalizada
        'accion', // 1: Aprobado, 2: Rechazado
        'id_usuario_accion', // id del usuario que realizo la accion
        'fecha_hora_accion', // fecha y hora de la accion
        'id_usuario_crea',
        'created_at',
        'id_usuario_modifica',
        'updated_at'
    ];

    public $timestamps = false;
}
