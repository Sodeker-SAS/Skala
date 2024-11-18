<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class radicaciones_pintura extends Model
{
    use HasFactory;

    protected $table = 'radicaciones_pintura';

    protected $fillable = [
        'id', 'id_radicado', 'cantidad_barras', 'cantidad_terminada', 'saldo', 'estado', 'import', 'created_at', 'id_usuario_crea', 'updated_at', 'id_usuario_modifica'
    ];

    public $timestamps = false;
}
