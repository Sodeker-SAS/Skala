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
        'firma_transportador',
        'fecha_firma_transportador',
        'firma_recibe_obra',
        'fecha_firma_recibe_obra',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
    ];

    // public $timestamps = false;
}
