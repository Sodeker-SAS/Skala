<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class respuestas_seguimientos_radicados extends Model
{
    use HasFactory;

    protected $fillable = [       
        'id',
        'idSeguimiento',
        'descripcion',
        'usuarioCrea',
        'fechaCrea',
        'url',
        'extension',
        'tamanomb',
        'origenModulo'


    ];

    public $timestamps = false;
}
