<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_detalles extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'id_orden_produccion', 'consecutivo', 'codigo_producto', 'estado', 'id_usuario_crea', 'created_at', 'updated_at'
    ];
    public $timestamps = false;
}
