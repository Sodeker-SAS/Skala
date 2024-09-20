<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vehiculos extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'descripcion',
        'id_usuario_crea',
        'fecha_crea',
        'marca',
        'modelo',
        'id_tipo_vehiculo',
        'es_propio',

    ];

    // public $timestamps = false;
}
