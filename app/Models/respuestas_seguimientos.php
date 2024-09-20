<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class respuestas_seguimientos extends Model
{
    use HasFactory;

    protected $fillable = [          
        'idUsuarioCrea',
        'id_seguimiento',
        'descripcion',
        'fechaCrea',
    ];
    public $timestamps = false;
}
