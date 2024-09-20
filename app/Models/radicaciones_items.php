<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class radicaciones_items extends Model
{
    use HasFactory;
    protected $fillable = [ 
        'idItemContrato', 
        'idRadicacion', 
        'saldoM2', 
        'saldoCantidad', 
        'valorxM2', 
        'valorxCantidad', 
        'visto_por',
        'medido_por',
        'abre_hacia', 
        'pisa_vidrio_por', 
        'vano', 
        'desague', 
        'alfajia', 
        'pisa_vidrio_descripcion', 
        'alfajia_descripcion', 
        'cerradura', 
        'longitud_manija', 
        'observaciones', 
        'estadoItem',
        'estadoFinalizarIngenieria',
        'idResponsableOkIngenieria',
        'saldoValidado'
    ];

    public $timestamps = false;

    // relaciones

    public function radicado()
    {
        return $this->belongsTo(radicaciones::class, 'idRadicacion');
    }
}
