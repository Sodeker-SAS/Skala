<?php
namespace App\Imports;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Storage;
class ArketiposImport implements ToCollection,WithMultipleSheets
{
    protected $idContrato;
    protected $currentSheet;
    protected $opcion;
    protected $idAdjuntoCotizacion;
    public function __construct($idContrato,$opcion,$idAdjuntoCotizacion)
    {
        $this->idContrato = $idContrato;
        $this->opcion = $opcion;
        $this->idAdjuntoCotizacion = $idAdjuntoCotizacion;
    }
    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {

     
        // $arrayRecord = [];
        // foreach ($rows as $row) {
        //     if ($row->filter()->isEmpty()) {
        //         continue;
        //     }
        //     $rowData = [];
        //     foreach ($row as $cell) {
        //         $rowData[] = $this->getCellData($cell);
        //     }
        //     $arrayRecord[] = $rowData;
        // }
        // $jsonData = json_encode($arrayRecord);
        // $data = json_decode($jsonData);
        //  dd($data);

    }
    // public function startRow(): int
    // {
    //     return 1; // Especifica el número de fila desde donde comienza la importación
    // }
    public function sheets(): array
    {
        return [
            // 'Hoja1' => new Hoja1Import($this->idContrato),
            'Consolidado' => new Hoja1Import($this->idContrato,$this->opcion,$this->idAdjuntoCotizacion),
        ];
    }

    // public  function onSheetStart($sheet, $sheetIndex)
    // {
    //     // Actualiza la hoja actual
    //     $this->currentSheet = $sheet;
    // }
    private function getCellData($cell)
    {
        if ($cell instanceof \PhpOffice\PhpSpreadsheet\Cell\Cell) {
            if ($cell->isFormula()) {
                return $cell->getCalculatedValue();
            } else {
                return $cell->getValue();
            }
        } elseif (is_string($cell)) {
            return $cell;
        } elseif (is_numeric($cell)) {
            return (string) $cell;
        } else {
            return null;
        }
    }
}
