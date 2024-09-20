<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class terceros_adjuntos extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'url',
        'extension',
        'idTercero',
        'fechaVigencia',
        'conFecha',
        'tamanomb',
        'temporal',
        'fechaCrea',
        'url_nas',
        'is_enviado_nas',
        'is_exist',             
    ];
    public $timestamps = false;
}
