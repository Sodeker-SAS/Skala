<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Imports\HojaApuSheet;

class ProductosApuImport implements WithMultipleSheets
{

    protected $idContrato;
    protected $linea;
    protected $opcion;
    protected $idAdjuntoCotizacion;
    public function __construct($idContrato,$linea,$opcion,$idAdjuntoCotizacion)
    {
        $this->idContrato = $idContrato;
        $this->linea = $linea;
        $this->opcion = $opcion;
        $this->idAdjuntoCotizacion = $idAdjuntoCotizacion;
    }
    /**
    * @param Collection $collection
    */
    // public function collection(Collection $rows)
    // {
    //     //
    // }

    public function sheets(): array
    {
        return [
            'Consolidado' => new HojaApuSheet($this->idContrato, $this->linea, $this->opcion, $this->idAdjuntoCotizacion),
            // Puedes agregar más hojas si es necesario
        ];
    }
}
