<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\RegistraCicloProduccion;

class ordenes_produccion_troquelado extends Model
{
    use HasFactory;
    use RegistraCicloProduccion;

    protected $table = 'ordenes_produccion_troquelado';

    protected $fillable = [
        'id_orden_produccion', 'fecha_inicio', 'fecha_fin', 'total_dias', 'total_piezas', 'ids_troqueladores', 'observaciones', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
}
