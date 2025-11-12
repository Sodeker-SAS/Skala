<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialesHistorial extends Model
{
    use HasFactory;

    protected $table = 'materiales_historial';
    protected $connection = 'mysql';

    protected $fillable = [
        'id_material',
        'descripcion',
        'id_usuario_crea',
    ];

    public $timestamps = true; // activa created_at / updated_at automáticos
}
