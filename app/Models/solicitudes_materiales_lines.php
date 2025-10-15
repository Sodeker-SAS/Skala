<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class solicitudes_materiales_lines extends Model
{
    use HasFactory;
    protected $table = 'solicitudes_materiales_lines';
    protected $fillable = [
        'id',
        'id_radicado',
        'id_orden_produccion',
        'id_solicitud_material',
        'id_material',
        'cantidad_solicitada',
        'cantidad_mercada',
        'cantidad_recibida',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
