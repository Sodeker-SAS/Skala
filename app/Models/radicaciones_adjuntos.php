<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class radicaciones_adjuntos extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'url',
        'extension',
        'idRadicacion',
        'fechaVigencia',
        'conFecha',
        'tamanomb',
        'tipoDocumento',
        'url_nas',                 
    ];

    public $timestamps = false;
}
