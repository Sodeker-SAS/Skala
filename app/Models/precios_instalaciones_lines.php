<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class precios_instalaciones_lines extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_precios_instalaciones',
        'id_item_sap',
        'valor',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
    public $timestamps = false;
}
