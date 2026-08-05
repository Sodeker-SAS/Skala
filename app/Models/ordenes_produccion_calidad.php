<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\RegistraCicloProduccion;

class ordenes_produccion_calidad extends Model
{
    use HasFactory;
    use RegistraCicloProduccion;
    protected $table = 'ordenes_produccion_calidad';

    protected $fillable = [
        'id_orden_produccion',
        'ciclo',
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
