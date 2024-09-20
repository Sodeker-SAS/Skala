<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class produccion_familias extends Model
{
    use HasFactory;
    protected $fillable = [
        'descripcion',
        'id_usuario_crea',
        'id_produccion_linea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
    public $timestamps = false;
}
