<?php

namespace App\Models; 

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class radicaciones extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'idCliente',
        'idContrato',
        'idAsesor',
        'idMedido',
        'idLinea',
        'idTipo',
        'idLineaIng',
        'idUsuarioCrea',
        'fechaCrea',
        'valorRadicado',
        'valorRadicadoxM2',
        'valorRadicadoxCantidad',
        'totalPlanos',
        'observaciones',
        'estado',
        'ok_comercial_automatico',
        'enviado',
        'gestion_compras',
        'fecha_ok_tecnico',
        'fecha_hora_programacion',
        'fecha_hora_fin_ingenieria',
        'consecutivo',
        'idsResponsables',
        'nombresResponsables',
        'fecha_ok_ingenieria',
        'fecha_bajar_planta',
        'fecha_inicio_ingenieria',
        'dias_tecnico',
        'dias_ingenieria',
        'dias_totales_ingenieria',
        'fecha_anulado',
        'hora_inicio_ingenieria',
        'fecha_ok_comercial',
        'horaCrea',
        'horaOkComercial',
        'horaOkTecnico',
        'horaOkIngenieria',
        'horaAnulado',
        'area_radicado',
        'id_responsable_revisa_ingenieria',
        'tipo_aprobacion_ok_comercial',
        'radicado_material_reponer', 
        'orden_produccion', 
        'pedido_vidrio', 
        'descripcion_ocurrido', 
        'responsable', 
        'cargo', 
        'quien_reporta',
        'revision_material',
        'revision_cristal',
        'revision_paneles',
        'revision_accesorios',
        'revision_estructura',
        'revision_detalles',
        'revision_observaciones',
        'created_at',
        'updated_at',
        'id_usuario_modifica',
        'actualizo_valor_radicado',
        'bitacora_valor_radicado',
        'valor_radicado_total',
        'estado_facturacion',
        'fecha_time_ok_produccion',       
    ];

    public $timestamps = false;

    // relaciones

    public function contrato()
    {
        return $this->belongsTo(contratos::class, 'idContrato');
    }
}
