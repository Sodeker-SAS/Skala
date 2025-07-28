<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sistemas extends Model
{
    use HasFactory;

    protected $fillable = [
        'descripcion',
        'nombre_adjunto',
        'url_adjunto',
        'id_sistema_categoria',
        'id_item_precio_ensamble',
        'id_item_precio_instalacion',
        'grosor_maximo',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
    ];
    
    public $timestamps = false;
}
