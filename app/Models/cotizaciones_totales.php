<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones_totales extends Model
{
    use HasFactory;

    protected $table = 'cotizaciones_totales';

    protected $fillable = [
        'id_cotizacion', 
        'cant_items', 
        'base', 
        'porcentaje_descuento', 
        'descuento', 
        'porcentaje_administracion', 
        'valor_administracion', 
        'porcentaje_imprevistos', 
        'valor_imprevistos', 
        'porcentaje_utilidad', 
        'valor_utilidad', 
        'total_aiu', 
        'tipo_iva', 
        'porcentaje_iva', 
        'valor_iva', 
        'total', 
        'estado', 
        'id_usuario_crea', 
        'created_at', 
        'id_usuario_modifica', 
        'updated_at'
    ];

    protected $hidden = ['id_usuario_modifica','updated_at'];

}
