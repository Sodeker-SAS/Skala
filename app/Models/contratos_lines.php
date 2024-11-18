<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class contratos_lines extends Model
{
    use HasFactory;

    protected $fillable = [
        'json', 
        'campo1', 
        'campo2',
        'campo3',
        'campo4', 
        'campo5', 
        'campo6', 
        'campo7', 
        'campo8', 
        'campo9', 
        'campo10', 
        'campo11',
        'campo12', 
        'campo13',
        'campo14',
        'campo15',
        'campo16', 
        'campo17',
        'campo18',
        'campo19',
        'campo20',
        'campo21',
        'campo22', 
        'campo23',
        'campo24',
        'campo25',
        'campo26',
        'campo27',
        'campo28',       
        'campo30', 
        'campo32',  
        'campo34',    
        'campo36',    
        'campo38',      
        'campo40',      
        'campo42',
        'campo44',      
        'campo46',       
        'campo48',    
        'campo50',
        'idContrato',
        'revisado',
        'separado',
        'idLinea',
        'color',
        'saldoM2',
        'saldoCantidad',
        'saldoAnterior',
        'linea_7',
        'linea_8',
        'idAdjuntoCotizacion',
        'cantidadOriginal',
        'areaOriginal',
        'precioUnitarioOriginal',
        'precioTotalOriginal',
        'preciom2Original',
        'tipo_liquidacion',
        'formato_cotizacion',
        'tipo_estructura',
        'radicacion_metro_cuadrado',
        'created_at',
        'updated_at',
        'is_referencia_vidrio',
        'is_cotizacion_inicial'
    ];
    // public $timestamps = false;
}
