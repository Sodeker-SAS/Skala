<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vidrios_paneles extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo', 'tratamiento', 'descripcion', 'color', 'tipo', 'valorM2', 'porcentaje_ruptura', 'porcentaje_variacion', 'total_m2', 'is_cotizador', 'grosor', 'created_at', 'id_usuario_crea', 'updated_at', 'id_usuario_modifica', 'estado'
    ];

    public $timestamps = false;
}
