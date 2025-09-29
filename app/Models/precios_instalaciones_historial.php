<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class precios_instalaciones_historial extends Model
{
    use HasFactory;

    protected $table = 'precios_instalaciones_historial';

    protected $fillable = [
        'id_precio_instalacion',
        'fecha',
        'descripcion',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
    ];
}
