<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class OrdenesProduccionExport implements FromCollection, WithHeadings, ShouldAutoSize {
    protected $ordenesProduccion;

    public function __construct($ordenesProduccion) {
        $this->ordenesProduccion = collect($ordenesProduccion);
    }

    public function collection() {
        return $this->ordenesProduccion;
    }

    public function headings(): array {
        return [
            'Responsable de Ingeniería',
            'Consecutivo de Radicado',
            'Orden de Producción',
            'Cantidad de Estructuras',
            'Largo (mm)',
            'Alto (mm)',
            'Nombre de la Obra',
            'Nombre del Cliente'
        ];
    }

    public function buildSpreadsheet() {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $headers = $this->headings();
        $column = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($column . '1', $header);
            $sheet->getColumnDimension($column)->setAutoSize(true);
            $sheet->getStyle($column . '1')->getFont()->setBold(true);
            $column++;
        }
        
        // Fill in the item data
        $row = 2;
        foreach ($this->collection() as $item) {
            $sheet->setCellValue('A' . $row, $item['ResponsableIngenieria']);
            $sheet->setCellValue('B' . $row, $item['ConsecutivoRadicado']);
            $sheet->setCellValue('C' . $row, $item['OrdenProduccion']);
            $sheet->setCellValue('D' . $row, $item['CantEstructuras']);
            $sheet->setCellValue('E' . $row, $item['Largo']);
            $sheet->setCellValue('F' . $row, $item['Alto']);
            $sheet->setCellValue('G' . $row, $item['NombreObra']);
            $sheet->setCellValue('H' . $row, $item['NombreCliente']);
            $row++;
        }
    
        $writer = new Xlsx($spreadsheet);
        $fileName = 'Ordenes_Produccion_' . date('Y_m_d_His') . '.xlsx';
        $path = storage_path('app/public/documentos/ordenesProduccion/' . $fileName);
        $writer->save($path);
    
        return $path; // Retorna la ruta del archivo
    }
    
}
