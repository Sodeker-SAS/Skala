<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class consolidadosMateriales extends Model
{
    use HasFactory;
    protected $table = 'consolidados'; // misma tabla
    protected $connection = 'mysql_materiales'; // base de datos destino
    protected $fillable = [
        'KeyRiga',
        'radicado',
        'codigo',
        'descripcion',
        'referencia',
        'acabado',
        'medida',
        'cantidad',
        'InfoOrigen',
        'FpTipo',
        'estado',
        'cantidad_entregada',
        'fecha_hora_ultima_entrega',
    ];
}
