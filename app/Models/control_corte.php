<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_corte extends Model
{
    use HasFactory;
    protected $table = 'control_corte'; // Nombre de la tabla en la BD

    protected $fillable = [
        'id_control_pintura',
        'id_radicado',
        'acabado',
        'fecha_entrega',
        'id_cortador',
        'consecutivo',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];

}
