<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_detalles extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'id_orden_produccion',
        'pieza',
        'id_tipo_etiqueta',
        'consecutivo_etiqueta',
        'codigo_producto',
        'observaciones',
        'novedades',
        'cantidad',
        'estado',
        'id_usuario_crea',
        'created_at',
        'updated_at',
        'id_usuario_modifica',
    ];
    public $timestamps = false;
}
