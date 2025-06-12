<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class maquinas extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'id_usuario_crea',
        'created_at',
        'id_usuario_modifica',
        'updated_at',
        'nombre',
        'id_zona',
    ];

    // public $timestamps = false;
}
