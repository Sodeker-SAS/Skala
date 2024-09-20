<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class precios_instalaciones_sap_items extends Model
{
    use HasFactory;

    protected $fillable = [
        'item',
        'codigo_sap',
        'id_categoria',
        'id_unidad_medida',
        'titulo',
        'descripcion',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
