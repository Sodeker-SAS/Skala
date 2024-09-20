<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class produccion_sistemas extends Model
{
    use HasFactory;

    protected $fillable = [
        'descripcion',
        'id_produccion_linea',
        'id_usuario_crea',
        'id_usuario_modica',
        'created_at',
        'updated_at'
    ];
    public $timestamps = false;
}
