<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_pintura_lines extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'id_control_pintura',
        'id_radicado',
        'id_requerimiento_aluminio_perfil',
        'id_requerimiento_aluminio',
        'id_acabado_inicial',
        'medida',
        'acabado_requerido',
        'cantidad_alistada',
        'metros_lineales',
        'm2_total',
        'kg_total',
        'observaciones',
        'codigo_sap',
        'kg',
        'perimetro',
        'longitud',
        'alias_sap',
        'codigo_acabado',
        'estado_recibe_pintura',
        'estado_pintura',
        'estado_almacen',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
    public $timestamps = false;
}
