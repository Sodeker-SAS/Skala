<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class solicitudes_cotizaciones_adjuntos extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_solicitud',
        'nombre',
        'url',
        'extension',
        'tamanomb',
        'tipo',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
