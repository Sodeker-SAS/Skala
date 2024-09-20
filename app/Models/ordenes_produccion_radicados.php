<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_radicados extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'id_item_radicado',
        'id_radicado',
        'id_contrato',
        'numero_estructura',
        'orden_produccion', 
        'largo', 
        'alto', 
        'area', 
        'ubicacion', 
        'cantidad_perfiles_unit',
        'cantidad_perfiles_total', 
        'cantidad_estructuras', 
        'descripcion',
        'id_sistema_produccion',
        'id_produccion_linea',
        'estado', 
        'estado_pintura', 
        'estado_corte', 
        'estado_troquelado', 
        'estado_ensamble',
        'estado_silicona',
        'id_usuario_crea', 
        'created_at', 
        'id_usuario_modifica', 
        'updated_at'
    ];

}
