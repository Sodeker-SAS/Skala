<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class contratos_lines_historial extends Model
{
    use HasFactory;

    protected $table = 'contratos_lines_historial';

    protected $fillable = [
        'id_contrato',
        'id_contrato_line',
        'id_contrato_line_cambio', // en caso de que se haya hecho un cambio, este sera el id del item nuevo por el que se realizo el cambio
        'tipo', // 	1=cot inicial, 2=descontratación, 3=adicional, 4=anulado	
        'json',
        'descripcion',
        'cantidad',
        'area',
        'precio_total',
        'color',
        'estado',
        'id_usuario_crea',
        'created_at',
        'id_usuario_modifica',
        'updated_at'
    ];
}
