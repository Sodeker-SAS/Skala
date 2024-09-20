<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class contratos_controles extends Model
{
    use HasFactory;

    protected $fillable = [
        'idContrato',
        'valor_obra',
        'valor_radicado',
        'porc_avance_obra',
        'valor_facturado',
        'porc_facturado',
        'saldo_cuenta',
        'saldo_anticipo_pagar',
        'saldo_anticipo_cruzar',
        'created_at',
        'updated_at',
    ];

    public $timestamps = false;
}
