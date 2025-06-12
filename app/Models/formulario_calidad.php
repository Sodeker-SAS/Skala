<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class formulario_calidad extends Model
{
    use HasFactory;
    protected $table = 'formulario_calidad';
    protected $fillable = [
        'descripcion',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
