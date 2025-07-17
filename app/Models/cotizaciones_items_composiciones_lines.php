<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones_items_composiciones_lines extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_composicion', 'tipo', 'id_articulo', 'tipologia', 'cantidad', 'largo', 'alto', 'id_unidad_medida', 'total', 'suma_m2', 'id_precio', 'valor_unit', 'valor_total', 'id_precio_mo', 'valor_unit_mo', 'valor_total_mo', 'notas', 'estado', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];

    protected $hidden = ['id_usuario_modifica','updated_at'];

}
