<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones_items_lines extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_item', 'tipo', 'id_sistema', 'tipologia', 'cantidad', 'largo', 'alto', 'area_unit', 'area_total', 'id_precio', 'valor_unit', 'valor_total', 'id_precio_mo', 'valor_unit_mo', 'valor_total_mo', 'notas', 'estado', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
}
