<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_corte_lines_oks extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_control_corte_line',
        'proceso',
        'cantidad',
        'fecha',
        'observaciones',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
