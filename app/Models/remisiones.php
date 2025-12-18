<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class remisiones extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'codigo',
        'id_radicado',
        'id_transportadora',
        'fecha',
        'id_conductor',
        'id_vehiculo',
        'sello_seguridad',
        'observaciones',
        'valor',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
    ];

    // public $timestamps = false;
}
