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
        'id_configuracion',
        'ids_items',
        'id_totales_cotizacion',
        'ids_adicionales',
        'json_cotizacion',
        'estado', // 0: en ejecuciòn (creando), 1:finalizada
        'id_usuario_crea',
        'created_at',
        'id_usuario_modifica',
        'updated_at'
    ];

    public $timestamps = false;
}
