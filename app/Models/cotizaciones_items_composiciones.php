<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones_items_composiciones extends Model
{
    use HasFactory;

    protected $table = 'cotizaciones_items_composiciones';

    protected $fillable = [
        'id_cotizacion_item', 'area_total', 'valor_total', 'estado', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];

    protected $hidden = ['id_usuario_modifica','updated_at'];


}
