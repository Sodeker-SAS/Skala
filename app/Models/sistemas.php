<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sistemas extends Model
{
    use HasFactory;

    // protected $fillable = [
        // 'id_sistema_categoria',
        // 'descripcion',
        // 'nombre_adjunto',
        // 'url_adjunto',
        // 'notas',
        // 'url_configuracion',
        // 'id_item_precio_ensamble','id_item_precio_instalacion', 'estado', 'id_usuario_crea', 'id_usuario_modifica', 'created_at', 'updated_at'
    // ];
    protected $fillable = [
        'descripcion',
        'nombre_adjunto',
        'url_adjunto',
        'id_item_precio_ensamble',
        'id_item_precio_instalacion',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
    ];
    
    public $timestamps = false;
}
