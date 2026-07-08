<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class remisiones_entregas extends Model
{
    use HasFactory;
    protected $table = 'remisiones_entregas';

    protected $fillable = [
        'id_remision',
        'fecha_entrega',
        'firma_planta',
        'firma_obra',
        'tipo',
        'estado',
        'created_by',
        'created_at',
        'updated_at',
        'updated_by',
    ];

    public function lineas() {
    return $this->hasMany(
        remisiones_entregas_lines::class,
        'id_remision_entrega',
        'id'
    );
    }
}
