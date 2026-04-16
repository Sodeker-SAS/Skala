<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class remisiones_lines extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'id_remision',
        'id_orden_produccion_detalle',
        'estado',
        'observaciones',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
    ];

    // public $timestamps = false;
}
