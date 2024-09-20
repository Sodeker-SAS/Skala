<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class chats_respuestas extends Model
{
    use HasFactory;

    
    protected $fillable = [          
        'idUsuarioCrea',
        'id_seguimiento',
        'descripcion',
        'fechaCrea',
        'modulo'
    ];
    public $timestamps = false;
}
