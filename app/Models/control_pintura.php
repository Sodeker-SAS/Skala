<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_pintura extends Model
{
    use HasFactory;
    // Especifica el nombre de la tabla
    protected $table = 'control_pintura';
    protected $fillable = [
        'id',
        'fecha',
        'hora',
        'estado',
        'is_autocad',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
    public $timestamps = false;
}
