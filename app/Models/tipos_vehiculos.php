<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tipos_vehiculos extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'descripcion',
        'estado',
        'id_usuario_crea',
        'created_at',
        'updated_at',
    ];

    // public $timestamps = false;
}
