<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class precios_instalaciones_recargos extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_precios_instalaciones',
        'item',
        'codigo_sap',
        'descripcion',
        'porcentaje',
        'estado',
        'id_usuario_crea',
        'created_at',
        'updated_at',
    ];
    public $timestamps = false;
}
