<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class remisiones_lines_recibidos extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_remision_line', 'saldo_inicial', 'cantidad_recibida', 'saldo_final', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
    public $timestamps = false;
}
