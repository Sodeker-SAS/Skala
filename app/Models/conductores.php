<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class conductores extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'id_usuario_crea',
        'created_at',
        'id_usuario_modifica',
        'updated_at',
        'identificacion',
        'nombre',
        'apellido',
    ];

    public $timestamps = false;
}
