<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class contratos_participantes extends Model
{
    use HasFactory;
    protected $fillable = [       
        'idContrato',
        'idUsuario',
        'idUsuarioCrea',
        'fechaCrea',
    ];

    public $timestamps = false;
}
