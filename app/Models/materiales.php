<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class materiales extends Model
{
    use HasFactory;
    protected $table = 'materiales'; // misma tabla
    protected $connection = 'mysql'; // base de datos destino
    protected $fillable = [
        'KeyRiga',
        'id_radicado',
        'radicado',
        'codigo',
        'descripcion',
        'referencia',
        'acabado',
        'medida',
        'cantidad',
        'InfoOrigen',
        'FpTipo',
        'id_categoria_material',
        'id_usuario_crea',
        'id_usuario_modifica',
    ];
}
