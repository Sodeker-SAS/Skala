<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_radicados_adjuntos_importados extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'nombre',
        'url',
        'extension',
        'tamanomb',
        'id_usuario_crea',
        'created_at',
        'updated_at',
    ];
    public $timestamps = false;
}
