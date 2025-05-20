<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mano_obra_liquidaciones extends Model
{
    use HasFactory;

    protected $table = 'mano_obra_liquidaciones';

    protected $fillable = [
        'id', 
        'id_contrato', 
        'id_item_contrato', 
        'id_precio_sap', 
        'valor', 
        'descripcion', 
        'estado', 
        'created_at', 
        'id_usuario_crea', 
        'updated_at', 
        'id_usuario_modifica'
    ];
}
