<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class chats_seguimientos_adjuntos extends Model
{
    use HasFactory;
    protected $fillable = [       
        'nombre',
        'url',
        'extension',
        'tamanomb',
        'idSeguimiento',
        'url_nas',
        'is_exist',
        'is_enviado_nas',
    ];

    public $timestamps = false;
}
