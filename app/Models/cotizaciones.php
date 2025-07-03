<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_tercero',
        'id_obra',
        'id_clasificacion_cot',
        'id_clasificacion_obra',
        'fecha_estimada_contratacion',
        'fecha_estimada_instalacion',
        'id_tipo_iva',
        'id_configuracion_rango',
        'id_configuracion_cotizacion',
        'has_residente_tiempo_completo',
        'has_contenedor',
        'has_viaticos_personal',
        'notas',
        'id_version_actual',
        'estado',
        'id_usuario_crea',
        'created_at',
        'id_usuario_modifica',
        'updated_at'
    ];
}
