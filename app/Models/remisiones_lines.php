<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class remisiones_lines extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'id_remision',
        'id_usuario_crea',
        'created_at',
        'updated_at',
        'id_usuario_modifica',
        'id_orden_produccion',
        'descripcion',
        'cantidad',
        'observacion',
        


    ];

    // public $timestamps = false;
}
