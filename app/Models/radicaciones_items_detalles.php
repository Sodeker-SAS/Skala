<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class radicaciones_items_detalles extends Model
{
    use HasFactory; 

    protected $fillable = [
        'idItemRadicacion', 
        'cantidad',
        'largo',
        'alto',
        'area',
        'apertura',
        'notas',
        'estado',
        'radicado_finalizado',
        'url',
        'extension',
        'tamanomb',
        'orden_produccion',
        'nombre_archivo_op',
        'fecha_archivo',
        'cantidad_estructuras',
        'idUsuarioCrea',
        'fechaCrea',
        'fechaModifica'
    ];

    public $timestamps = false;
}
