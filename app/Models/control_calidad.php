<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_calidad extends Model
{
    use HasFactory;
    protected $table = 'control_calidad';
    protected $fillable = [
        'id_control_origen',
        'id_radicado',
        'fecha',
        'consecutivo',
        'estado',
        'origen',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
