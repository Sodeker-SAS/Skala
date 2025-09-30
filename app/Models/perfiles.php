<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class perfiles extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'codigo', 
        'descripcion', 
        'referencia', 
        'id_serie', 
        'id_unidad', 
        'kg', 
        'perimetro', 
        'medida', 
        'precio_crudo', 
        'precio_final', 
        'precio_pintura', 
        'ultima_compra', 
        'created_at', 
        'id_usuario_crea', 
        'updated_at', 
        'id_usuario_modifica', 
        'estado',
        'porcentaje_desperdicio', 
        'valor_total', 
    ];

    public $timestamps = false;
}
