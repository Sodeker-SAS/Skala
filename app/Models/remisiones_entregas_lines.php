<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class remisiones_entregas_lines extends Model
{
    use HasFactory;
    protected $table = 'remisiones_entregas_lines';

    protected $fillable = [
        'id_remision_entrega',
        'id_remision_line',
        'cantidad_recibida',
        'observaciones',
        'estado',
        'created_by',
        'created_at',
        'updated_at',
        'updated_by',
    ];
    public function entrega(){
    return $this->belongsTo(
        remisiones_entregas::class,
        'id_remision_entrega',
        'id'
    );
    }
}
