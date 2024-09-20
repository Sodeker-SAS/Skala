<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class contratos_totales extends Model
{
    use HasFactory;
    protected $fillable = [
        'subTotal',
        'idTipoIva',
        'iva',
        'precio_total',
        'idContrato', 
        'porcentaje_descuento',
        'porcentaje_administracion',
        'porcentaje_imprevistos',
        'porcentaje_utilidad',
        'porcentaje_iva_sobre_utilidad',
        'descuento',
        'administracion',
        'imprevistos',
        'utilidad',
        'iva_sobre_utilidad',
        'sub_total',
        'sub_total_2',
        'porcentaje_iva',
        'created_at',
        'updated_at'
    ];
    public $timestamps = false;
}
