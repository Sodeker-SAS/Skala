<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class remisiones extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'id_usuario_crea',
        'created_at',
        'id_usuario_modifica',
        'updated_at',
        'codigo',
        'id_contrato',
        'id_transportadora',
        'fecha',
        'ciudad',
        'direccion',
        'id_conductor',
        'id_placa',
        'sello_seguridad',
        'observaciones',
        'valor',
        'estado',

    ];

    // public $timestamps = false;
}
