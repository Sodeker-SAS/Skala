<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_radicados_novedades extends Model
{
    protected $table = 'ordenes_produccion_radicados_novedades';

    protected $fillable = [
        'fecha',
        'id_orden_produccion',
        'proceso',
        'descripcion',
        'piezas',
        'estado',
        'fecha_cierre',
        'proceso_cierre',
        'observacion_cierre',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
    ];

    /** Estados de la novedad */
    const ESTADO_PENDIENTE = '1';
    const ESTADO_FINALIZADO = '2';

    /** Procesos de producción que pueden registrar novedades */
    const PROCESO_CORTE = '1';
    const PROCESO_TROQUELADO = '2';
    const PROCESO_ENSAMBLE = '3';
    const PROCESO_SILICONA = '4';
    const PROCESO_CALIDAD = '5';
    const PROCESO_REMISIONES = '6';
    const PROCESO_VIDRIO = '7';
    const PROCESO_INSTALACION = '8';
}
