<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones_items extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_cotizacion', 
        'referencia', 
        'cantidad', 
        'largo', 
        'alto', 
        'area_unit', 
        'area_total', 
        'area_composiciones_unit',
        'area_composiciones_total',
        'valor_unit', 
        'valor_m2', 
        'valor_total', 
        'estado', 
        'id_usuario_crea', 
        'created_at', 
        'id_usuario_modifica', 
        'updated_at',
        'ubicacion',
        'notas',
        'serie'
    ];
}
