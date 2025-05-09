<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class plantillas extends Model
{
    use HasFactory;

    protected $fillable = [
        'responsable',
        'preffijo',
        'condiciones',
        'porcentaje_desperdicio',
        'porcentaje_ruptura',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
    
    public $timestamps = false;
}
