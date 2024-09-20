<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class globales_participantes extends Model
{
    use HasFactory;

    protected $fillable = [      
        'id_registro',
        'modulo',
        'id_participante',
        'id_usuario_crea',
        'fecha_crea',
        'id_usuario_modifica',
        'fecha_modifica',        
    ];
    public $timestamps = false;
}
