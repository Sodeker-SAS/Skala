<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mano_obra_liquidaciones_lines extends Model
{
    use HasFactory;

    protected $table = 'mano_obra_liquidaciones_lines';

    protected $fillable = [
        'id', 'id_liquidacion', 'id_item_contrato', 'id_precio', 'cantidad', 'largo', 'alto', 'area', 'estado', 'created_at', 'id_usuario_crea', 'updated_at', 'id_usuario_modifica'
    ];
}
