<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class solicitudes_cotizaciones extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_obra',
        'id_tipo_negocio',
        'id_tipo_negociacion',
        'id_tipo_cotizacion',
        'id_cotizacion',
        'id_tercero',
        'id_negocio_api',
        'id_presupuestador',
        'fecha_inicio',
        'fecha_fin',
        'fecha_creacion',
        'fecha_asignacion_presupuestador',
        'fecha_entrega_presupuesto',
        'estado_presupuesto',
        'probabilidad',
        'numero_items',
        'valor',
        'etapa',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
