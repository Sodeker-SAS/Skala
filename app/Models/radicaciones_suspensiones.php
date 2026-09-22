<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class radicaciones_suspensiones extends Model
{
    protected $table = 'radicaciones_suspensiones';

    protected $fillable = [
        'id_radicacion',
        'fecha_inicio',
        'fecha_fin',
        'motivo_suspension',
        'id_responsable',
        'estado',
        'estado_anterior',
        'decision_tomada',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
    ];

    /** Estados de la suspensión */
    const ESTADO_ACTIVA = '1';
    const ESTADO_HABILITADA = '2';
    const ESTADO_ANULADA = '3';

    /** Estado al que pasa el radicado mientras está suspendido */
    const ESTADO_RADICADO_SUSPENDIDO = 10;

    /** Decisiones con las que se puede finalizar una suspensión */
    const DECISION_HABILITAR = 'habilitar';
    const DECISION_ANULAR = 'anular';
}
