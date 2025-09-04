<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones_parametros extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_cotizacion',
        'id_tipo_iva',
        'id_configuracion_rango',
        'id_configuracion_cotizacion',
        'id_acabado_aluminio',
        'has_residente_tiempo_completo',
        'has_contenedor',
        'has_viaticos_personal',
        'estado',
        'id_usuario_crea',
        'created_at',
        'id_usuario_modifica',
        'updated_at'
    ];
}
