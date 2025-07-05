<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones_items_totales extends Model
{
    use HasFactory;

    protected $table = 'cotizaciones_items_totales';

    protected $fillable = [
        'id_cotizacion_item',
        'id_configuracion_cotizacion',
        'vlr_unitario_materiales',
        'vlr_total_materiales',
        'vlr_unit_mano_obra_ensamble',
        'vlr_total_mano_obra_ensamble',
        'vlr_unit_mano_obra_instalacion',
        'vlr_total_mano_obra_instalacion',
        'vlr_unit_costo_neto',
        'vlr_total_costo_neto',
        'vlr_unit_gastos_generales',
        'vlr_total_gastos_generales',
        'vlr_unit_costo_industrial',
        'vlr_total_costo_industrial',
        'vlr_unit_comision',
        'vlr_total_comision',
        'sub_total_1_unit',
        'sub_total_1_total',
        'vlr_unit_administracion',
        'vlr_total_administracion',
        'vlr_unit_imprevistos',
        'vlr_total_imprevistos',
        'vlr_unit_utilidad',
        'vlr_total_utilidad',
        'vlr_unit_viatico',
        'vlr_total_viatico',
        'vlr_unit_incremento',
        'vlr_total_incremento',
        'sub_total_2_unit',
        'sub_total_2_total',
        'vlr_unit_iva',
        'vlr_total_iva',
        'vlr_unit',
        'vlr_total',
        'porcentaje_equivalente_total',
        'estado',
        'id_usuario_crea',
        'created_at',
        'id_usuario_modifica',
        'updated_at'
    ];
}
