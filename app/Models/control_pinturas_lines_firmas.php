<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_pinturas_lines_firmas extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_control_pintura_line',
        'fecha',
        'cantidad_recibida',
        'observacion',
        'id_proceso',
        'created_at',
        'updated_at',
        'id_usuario_crea',
        'id_usuario_modifica',
    ];
}
