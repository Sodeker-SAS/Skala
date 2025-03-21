<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_calidad extends Model
{
    use HasFactory;
    protected $table = 'ordenes_produccion_calidad';

    protected $fillable = [
        'id_orden_produccion',
        'fecha',
        'ids_revisadores',
        'codigo_supervisor',
        'marca_bodega',
        'ubicacion',
        'observaciones',
        'estado',
        'multiple',
        'id_usuario_crea',
        'id_usuario_modifica',
    ];
}
