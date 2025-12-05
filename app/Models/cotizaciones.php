<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_tercero',
        'id_obra',
        'id_clasificacion_cot',
        'id_clasificacion_obra',
        'id_solicitud_cotizacion',
        'fecha_estimada_contratacion',
        'fecha_estimada_instalacion',
        'is_beneficio_tributario',
        'id_tipo_iva',
        'id_configuracion_rango',
        'id_configuracion_cotizacion',
        'has_residente_tiempo_completo',
        'has_contenedor',
        'has_viaticos_personal',
        'notas',
        'id_version_actual',
        'estado', //	0: Borrador, 1: Creado, 2: En revisión, 3: Aprobado, 4: Rechazado, 5: Anulado	
        'id_usuario_crea',
        'created_at',
        'id_usuario_modifica',
        'updated_at'
    ];

    protected $hidden = [
        'id_usuario_modifica',
        'updated_at',
    ];

    public function items()
    {
        return $this->hasMany(cotizaciones_items::class, 'id_cotizacion');
    }

    public function totales()
    {
        return $this->hasOne(cotizaciones_totales::class, 'id_cotizacion');
    }
}
