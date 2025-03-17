<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_pintura_import_lines extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'id_control_pintura_import',
        'orden_produccion',
        'radicado',
        'obra',
        'referencia',
        'acabado_inicial',
        'acabado_requerido',
        'medida',
        'cantidad',
        'm2_total',
        'kg_total',
    ];

    public $timestamps = false;
}
