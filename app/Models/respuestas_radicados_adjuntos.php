<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class respuestas_radicados_adjuntos extends Model
{
    use HasFactory;

    protected $fillable = [       
        'nombre',
        'url',
        'extension',
        'tamanomb',
        'idRespuesta'
    ];

    public $timestamps = false;
}
