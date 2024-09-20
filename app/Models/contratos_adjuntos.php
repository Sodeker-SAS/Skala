<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class contratos_adjuntos extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'url',
        'extension',
        'idContrato',
        'fechaVigencia',
        'conFecha',
        'tamanomb',
        'tipo_documento',
        'temporal',
        'idUsuarioCrea',
        'fechaCrea',
        'origen',
        'url_nas',
        'is_exist',
        'is_enviado_nas',
    ];

    public $timestamps = false;

}
