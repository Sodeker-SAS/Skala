<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_corte_lines extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_control_corte',
        'id_control_pintura_line',
        'cantidad',
        'metros_lineales',
        'estado_recibe_corte',
        'estado_cortado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
