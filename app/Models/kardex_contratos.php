<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kardex_contratos extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo_movimiento',
        'saldo_inicial_m2',
        'salida_m2',
        'total_m2',
        'saldo_inicial_cantidad',
        'salida_cantidad',
        'total_cantidad',
        'id_contrato',
        'id_item_contrato',
        'descripcion',
        'estado',
        'created_at',
        'updated_at',
    ];

    public $timestamps = false;
}
