<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_ensamble extends Model
{
    use HasFactory;
    protected $table = 'control_ensamble'; // Nombre de la tabla en la BD

    protected $fillable = [
        'id_control_troquelado',
        'id_radicado',
        'fecha',
        'consecutivo',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
