<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ContratosPreliquidacion implements FromCollection {

    protected $preliquidacion;

    public function __construct($preliquidacion) {
        $this->preliquidacion = $preliquidacion;
    }

    /**
    * @return \Illuminate\Support\Collection
    */

    public function collection() {
        return  $this->preliquidacion;
    }


    public function buildSpreadsheet() {
        $colorHex = '405189';
        // Crear una nueva hoja de cálculo y configurar valores específicos en celdas
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Establecer valores en celdas específicas
        $sheet->setCellValue('A1', 'Referencia');
        $sheet->setCellValue('B1', 'Cant. Contratada');
        $sheet->setCellValue('C1', 'Área Contratada');
        $sheet->setCellValue('D1', 'Cant. Radicada');
        $sheet->setCellValue('E1', 'Área Radicada');
        $sheet->setCellValue('F1', 'Valor Total');

        // Colocar colores
        $headers = range('A', 'F');
        foreach ($headers as $header) {
            $sheet->getStyle($header . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle($header . '1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
            $sheet->getStyle($header . '1')->getFont()->setColor(new Color(Color::COLOR_WHITE));
        }

        // Ajustar automáticamente el ancho de las columnas A a K para que se ajusten al contenido
        foreach (range('A', 'F') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true); 
        }

        // Añadir los datos desde la colección
        $row = 2;
        foreach ($this->preliquidacion as $item) {
            $sheet->setCellValue('A' . $row, $item->referenciaItem);
            $sheet->setCellValue('B' . $row, $item->cantidadContratada);
            $sheet->setCellValue('C' . $row, $item->areaContratada);
            $sheet->setCellValue('D' . $row, $item->totalCantidadRadicada);
            $sheet->setCellValue('E' . $row, $item->totalAreaRadicada);
            $sheet->setCellValue('F' . $row, $item->valorTotal);
            $sheet->getStyle('A' . $row . ':F' . $row)->getAlignment()->setWrapText(true);
            $row++;
        }

        // Aplicar formato de moneda a la columna E
        $sheet->getStyle('F2:F' . ($row - 1))
            ->getNumberFormat()
            ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);

        // Obtener la última fila y columna con contenido en la hoja de cálculo
        $lastRow = $sheet->getHighestRow();
        $lastColumn = $sheet->getHighestColumn();

        // Definir el rango de celdas con contenido
        $range = 'A1:' . $lastColumn . $lastRow;

        // Agregar bordes a todas las celdas del rango
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN, // Ajustar el grosor del borde aquí
                    'color' => ['argb' => '000000'], // Ajustar el color del borde aquí
                ],
            ],
        ];
        $sheet->getStyle($range)->applyFromArray($styleArray);

        // dd($spreadsheet);
        // Devuelve la instancia de hoja de cálculo
        return $spreadsheet;
    }
}
