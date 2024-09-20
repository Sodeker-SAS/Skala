<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class obras extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'direccion',
        'idMunicipio',
        'id_pais',
        'idUsuarioCrea',
        'fechaCrea',
        'idTercero',
        'nombreContacto',
        'correoContacto',
        'telefonoContacto',
        'nombre_lugar_exterior'
    ];
    public $timestamps = false;
}
