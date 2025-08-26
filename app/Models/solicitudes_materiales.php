<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class solicitudes_materiales extends Model
{
    use HasFactory;
    protected $table = 'solicitudes_materiales';
    protected $fillable = [
        'id',
        'consecutivo',
        'fecha',
        'id_radicado',
        'id_orden_produccion',
        'estado',
        'is_recibido',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
