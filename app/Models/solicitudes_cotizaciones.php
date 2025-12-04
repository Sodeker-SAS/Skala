<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class solicitudes_cotizaciones extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'id_obra',
        'tipo_negocio',
        'tipo_cotizacion',
        'etapa',
        'codigo_cotizacion',
        'id_tercero',
        'id_negocio_api',
        'id_presupuestador',
        'fecha_inicio',
        'fecha_fin',
        'fecha_asignacion_presupuestador',
        'fecha_entrega_presupuesto',
        'estado_presupuesto',
        'numero_items',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
        'nombre_creador'
    ];
}
