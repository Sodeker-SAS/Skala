<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// use App\Models\obras;
// use App\Models\municipios;

class contratos extends Model
{
    use HasFactory;
    protected $fillable = [
        'consecutivo',
        'idCliente',
        'idObra',
        'idMunicipio',
        'id_pais',
        'radicado',
        'descripcion',
        'estado',
        'idUsuarioCrea',
        'fechaCrea',
        'idLinea',
        'nombreCliente',
        'fechaIincio',
        'fechaFin',
        'color', 
        'ok_contratacion',
        'ok_juridica',
        'valor_contrato_total',
        'valor_radicado_total',
        'asesor_identificacion',
        'postVenta',
        'beneficios_tributarios',
        'tipo_beneficio',
        'porc_beneficio',
        'created_at',
        'updated_at',
        'consecutivo_radicado_actual',
        'idAsesor',
        'temporal',
    ];

    public $timestamps = false;

    // relaciones

    public function obra()
    {
        return $this->belongsTo(obras::class, 'idObra');
    }

    public function municipio()
    {
        return $this->belongsTo(municipios::class, 'idMunicipio', 'id_municipio');
    }
}
