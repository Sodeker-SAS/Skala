<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones_adicionales extends Model
{
    use HasFactory;

    protected $table = 'cotizaciones_adicionales';

    protected $fillable = [
        'id_cotizacion', 'id_adicional', 'valor_total', 'estado', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
}
