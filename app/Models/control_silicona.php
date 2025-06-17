<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_silicona extends Model
{
    use HasFactory;
    protected $table = 'control_silicona';
    protected $fillable = [
        'id_control_ensamble',
        'id_radicado',
        'fecha',
        'consecutivo',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
