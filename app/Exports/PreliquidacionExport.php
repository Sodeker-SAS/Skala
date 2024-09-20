<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PreliquidacionExport implements FromCollection {
    protected $preliquidacion;
    protected $datosFactura;

    public function __construct($preliquidacion, $datosFactura) {
        $this->preliquidacion = $preliquidacion;
        $this->datosFactura = $datosFactura; 
    }

    /**
    * @return \Illuminate\Support\Collection
    */

    public function collection() {
        return $this->preliquidacion;
    }
    
    public function buildSpreadsheet() {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set column headers for the items
        $headers = ['A' => 'Referencia', 'B' => 'Cant. Contratada', 'C' => 'Área Contratada', 'D' => 'Cant. Radicada', 'E' => 'Área Radicada', 'F' => 'Valor Total'];
        foreach ($headers as $column => $header) {
            $sheet->setCellValue($column . '1', $header);
            $sheet->getColumnDimension($column)->setAutoSize(true);
            $sheet->getStyle($column . '1')->getFont()->setBold(true);
        }
        
        // Fill in the item data
        $row = 2;
        $totalValor = 0;
        foreach ($this->preliquidacion as $item) {
            $sheet->setCellValue('A' . $row, $item->referenciaItem);
            $sheet->setCellValue('B' . $row, $item->cantidadContratada);
            $sheet->setCellValue('C' . $row, $item->areaContratada);
            $sheet->setCellValue('D' . $row, $item->totalCantidadRadicada);
            $sheet->setCellValue('E' . $row, $item->totalAreaRadicada);
            $sheet->setCellValue('F' . $row, $item->valorTotal);
            $totalValor += $item->valorTotal;
            $row++;
        }
        
        // Add the summary table
        $costoDirecto = $totalValor;
        $descuento = $costoDirecto * ($this->datosFactura->porcentaje_descuento / 100);
        $subtotal1 = $costoDirecto - $descuento;
        $administracion = $subtotal1 * ($this->datosFactura->porcentaje_administracion / 100);
        $imprevistos = $subtotal1 * ($this->datosFactura->porcentaje_imprevistos / 100);
        $utilidad = $subtotal1 * ($this->datosFactura->porcentaje_utilidad / 100);
        $total = $costoDirecto + $administracion + $imprevistos + $utilidad;
    
        // Define labels and values for the summary table
        $labels = [
            'Costo directo' => $costoDirecto,
            'Descuento ( ' . $this->datosFactura->porcentaje_descuento . '% )' => $descuento,
            'Sub Total (1)' => $subtotal1,
            'Administracion ( ' . $this->datosFactura->porcentaje_administracion . '% )' => $administracion,
            'Imprevistos ( ' . $this->datosFactura->porcentaje_imprevistos . '% )' => $imprevistos,
            'Utilidad ( ' . $this->datosFactura->porcentaje_utilidad . '% )'  => $utilidad,
            'Total' => $total
        ];
    
        // Output labels and values
        $totalRow = 0; // This will hold the row number of "Total"
        foreach ($labels as $label => $value) {
            $sheet->setCellValue('E' . $row, ucfirst($label));
            $sheet->setCellValue('F' . $row, $value);
            $sheet->getStyle('E' . $row)->getFont()->setBold(true);
    
            // Check if this is the "Total" row
            if ($label == 'Total') {
                $totalRow = $row;
            }
            $row++;
        }
    
        // Format column F as accounting format with Colombian Peso symbol
        $sheet->getStyle('F2:F' . $row)
            ->getNumberFormat()
            ->setFormatCode('_("$"* #,##0.00_);_("$"* \(#,##0.00\);_("$"* "-"??_);_(@_)');
    
        // Set the background color for the "Total" row
        if ($totalRow > 0) {
            $sheet->getStyle('E' . $totalRow . ':F' . $totalRow)
                ->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()
                ->setARGB('FFFCD5B4');
        }
    
        return $spreadsheet;
    }
    
}
