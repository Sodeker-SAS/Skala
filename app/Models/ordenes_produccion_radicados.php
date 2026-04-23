<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_radicados extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'id_item_radicado',
        'id_radicado',
        'id_contrato',
        'numero_estructura',
        'orden_produccion',
        'color_aluminio',
        'largo',
        'alto',
        'area',
        'ubicacion',
        'cantidad_perfiles_unit',
        'cantidad_perfiles_total',
        'cantidad_estructuras',
        'descripcion',
        'id_sistema_produccion',
        'id_produccion_linea',
        'fecha_liquidacion_ensamble',
        'valor_liquidacion_ensamble',
        'observaciones_liquidacion_ensamble',
        'revisado_por_calidad',
        'fecha_revision_calidad',
        'codigo_supervisor_calidad',
        'marca_bodega_calidad',
        'ubicacion_calidad',
        'observaciones_calidad',
        'fecha_despacho',
        'numero_remision',
        'observaciones_despacho',
        'estado_liquidacion_ensamble',
        'estado_pintura',
        'estado_corte',
        'estado_vidrio',
        'estado_troquelado',
        'estado_ensamble',
        'estado_silicona',
        'estado_calidad',
        'estado_despacho',
        'ids_cortadores',
        'ids_troqueladores',
        'fecha_inicio_troquelado',
        'fecha_inicio_ensamble',
        'ids_produccion_lineas',
        'is_contrato',
        'import',
        'origen',
        'estado',
        'actividad',
        'id_usuario_crea',
        'created_at',
        'updated_at',
        'id_usuario_modifica',
        'solicitud_material',
    ];

}
