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
        'vidrio_concat',
        'estado', 
        'id_usuario_crea', 
        'created_at', 
        'id_usuario_modifica', 
        'updated_at',
        'ubicacion',
        'notas',
        'serie'
    ];

    protected $hidden = ['id_usuario_modifica','updated_at'];

    public function composiciones()
    {
        return $this->hasMany(cotizaciones_items_composiciones::class, 'id_cotizacion_item');
    }

    public function totales()
    {
        return $this->hasOne(cotizaciones_items_totales::class, 'id_cotizacion_item');
    }
}
