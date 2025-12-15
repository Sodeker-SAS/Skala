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

class ContratosExport implements FromCollection {
    
    protected $contratos;

    public function __construct($contratos) {
        $this->contratos = $contratos;
    }

    /**
    * @return \Illuminate\Support\Collection
    */

    public function collection() {
        return  $this->contratos;
    }

    // public function buildSpreadsheet() {
    //     // dd($this->contratos);
    //     // Establece un color de fondo en la celda A2 utilizando el código hexadecimal proporcionado
    //     $colorHex = '405189';
    //     // Crear una nueva hoja de cálculo y configurar valores específicos en celdas
    //     $spreadsheet = new Spreadsheet();
    //     $sheet = $spreadsheet->getActiveSheet();
    //     // Establecer valores en celdas específicas
    //     $sheet->setCellValue('A1', 'Año');
    //     $sheet->setCellValue('B1', 'Ciudad');
    //     $sheet->setCellValue('C1', 'Nit');
    //     $sheet->setCellValue('D1', 'Cliente');
    //     $sheet->setCellValue('E1', 'Valor total');
    //     $sheet->setCellValue('F1', 'Código obra');
    //     $sheet->setCellValue('G1', 'Fecha Inicio');
    //     $sheet->setCellValue('H1', 'Fecha fin');
    //     $sheet->setCellValue('I1', 'Asesor');
    //     $sheet->setCellValue('J1', 'Area Contratada');
    //     $sheet->setCellValue('K1', 'Primer radicado');

    //     // Colocar colores
    //     $headers = range('A', 'K');
    //     foreach ($headers as $header) {
    //         $sheet->getStyle($header . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
    //         $sheet->getStyle($header . '1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
    //         $sheet->getStyle($header . '1')->getFont()->setColor(new Color(Color::COLOR_WHITE));
    //     }

    //     // Ajustar automáticamente el ancho de las columnas A a K para que se ajusten al contenido
    //     foreach (range('A', 'K') as $column) {
    //         $sheet->getColumnDimension($column)->setAutoSize(true); 
    //     }

    //     // Añadir los datos desde la colección
    //     $row = 2;
    //     foreach ($this->contratos as $item) {
    //         $sheet->setCellValue('A' . $row, $item->anio);
    //         $sheet->setCellValue('B' . $row, strtoupper($item->ciudad));
    //         $sheet->setCellValue('C' . $row, $item->nit);

    //         if ($item->cliente == null) {
    //             $item->cliente = $item->razonSocial;
    //         }
    //         $sheet->setCellValue('D' . $row, strtoupper($item->cliente));

    //         if ($item->valor == null) {
    //             $item->valor = 0;
    //         }
    //         $sheet->setCellValue('E' . $row, $item->valor);
    //         $sheet->setCellValue('F' . $row, $item->codigo);
    //         $sheet->getStyle('F' . $row)
    //             ->getNumberFormat()
    //             ->setFormatCode(NumberFormat::FORMAT_TEXT);
    //         $sheet->setCellValueExplicit('F' . $row, $item->codigo, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);

    //         $sheet->setCellValue('G' . $row, $item->fechaInicio);
    //         $sheet->setCellValue('H' . $row, $item->fechaFin);
    //         $sheet->setCellValue('I' . $row, strtoupper($item->asesor));
    //         $sheet->setCellValue('J' . $row, strtoupper($item->totalAreaContratada));
    //         $sheet->setCellValue('K' . $row, strtoupper($item->consecutivo_radicado));
    //         $sheet->getStyle('A' . $row . ':K' . $row)->getAlignment()->setWrapText(true);
    //         $row++;
    //     }

    //     // Aplicar formato de moneda a la columna E
    //     $sheet->getStyle('E2:E' . ($row - 1))
    //         ->getNumberFormat()
    //         ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);

    //     // Obtener la última fila y columna con contenido en la hoja de cálculo
    //     $lastRow = $sheet->getHighestRow();
    //     $lastColumn = $sheet->getHighestColumn();

    //     // Definir el rango de celdas con contenido
    //     $range = 'A1:' . $lastColumn . $lastRow;

    //     // Agregar bordes a todas las celdas del rango
    //     $styleArray = [
    //         'borders' => [
    //             'allBorders' => [
    //                 'borderStyle' => Border::BORDER_THIN, // Ajustar el grosor del borde aquí
    //                 'color' => ['argb' => '000000'], // Ajustar el color del borde aquí
    //             ],
    //         ],
    //     ];
    //     $sheet->getStyle($range)->applyFromArray($styleArray);

    //     // Devuelve la instancia de hoja de cálculo
    //     return $spreadsheet;
    // }
    public function buildSpreadsheet() {
        $colorHex = '405189';
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
    
        // Encabezados ajustados
        $sheet->setCellValue('A1', 'Año');
        $sheet->setCellValue('B1', 'Ciudad');
        $sheet->setCellValue('C1', 'Nit');
        $sheet->setCellValue('D1', 'Cliente');
        $sheet->setCellValue('E1', 'Valor Antes Iva');
        $sheet->setCellValue('F1', 'Valor total');
        $sheet->setCellValue('G1', 'Código obra');
        $sheet->setCellValue('H1', 'Nombre Obra');
        $sheet->setCellValue('I1', 'Fecha Inicio');
        $sheet->setCellValue('J1', 'Fecha fin');
        $sheet->setCellValue('K1', 'Asesor');
        $sheet->setCellValue('L1', 'Área Contratada');
        $sheet->setCellValue('M1', 'Área Radicada');
        $sheet->setCellValue('N1', 'Valor Total Radicado');
        $sheet->setCellValue('O1', 'Valor Radicado Facturable');
        $sheet->setCellValue('P1', 'Valor Radicado No Facturable');
        $sheet->setCellValue('Q1', 'Primer radicado');
    
        // Estilo encabezado
        $headers = range('A', 'Q');
        foreach ($headers as $header) {
            $sheet->getStyle($header . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle($header . '1')->getFill()->getStartColor()->setARGB($colorHex);
            $sheet->getStyle($header . '1')->getFont()->setColor(new Color(Color::COLOR_WHITE));
        }
    
        foreach (range('A', 'Q') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true); 
        }
    
        // Cuerpo de datos
        $row = 2;
        foreach ($this->contratos as $item) {
            $sheet->setCellValue('A' . $row, $item->anio);
            $sheet->setCellValue('B' . $row, strtoupper($item->ciudad));
            $sheet->setCellValue('C' . $row, $item->nit);
    
            if ($item->cliente == null) {
                $item->cliente = $item->razonSocial;
            }
            $sheet->setCellValue('D' . $row, strtoupper($item->cliente));
    
            $valorAntesIva = $item->valor_antes_iva ?? 0;
            $sheet->setCellValue('E' . $row, $valorAntesIva);
    
            $valorTotal = $item->valor ?? 0;
            $sheet->setCellValue('F' . $row, $valorTotal);
    
            $sheet->getStyle('G' . $row)
                  ->getNumberFormat()
                  ->setFormatCode(NumberFormat::FORMAT_TEXT);
            $sheet->setCellValueExplicit('G' . $row, $item->codigo, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
    
            $sheet->setCellValue('H' . $row, $item->nombreObra);
            $sheet->setCellValue('I' . $row, $item->fechaInicio);
            $sheet->setCellValue('J' . $row, $item->fechaFin);
            $sheet->setCellValue('K' . $row, strtoupper($item->asesor));
            $sheet->setCellValue('L' . $row, strtoupper($item->totalAreaContratada));
            $sheet->setCellValue('M' . $row, strtoupper($item->areaRadicada));
            
            $valorTotalRadicado = $item->valorTotalRadicado ?? 0;
            $sheet->setCellValue('N' . $row, $valorTotalRadicado);
            
            $valorRadicadoFacturable = $item->valorRadicadoFacturable ?? 0;
            $sheet->setCellValue('O' . $row, $valorRadicadoFacturable);
            
            $valorRadicadoNoFacturable = $item->valorRadicadoNoFacturable ?? 0;
            $sheet->setCellValue('P' . $row, $valorRadicadoNoFacturable);
            
            $sheet->setCellValue('Q' . $row, strtoupper($item->consecutivo_radicado));
            $sheet->getStyle('A' . $row . ':Q' . $row)->getAlignment()->setWrapText(true);
            $row++;
        }
    
        // Formato de moneda
        $sheet->getStyle('E2:E' . ($row - 1))
              ->getNumberFormat()
              ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);
        $sheet->getStyle('F2:F' . ($row - 1))
              ->getNumberFormat()
              ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);
        $sheet->getStyle('N2:N' . ($row - 1))
              ->getNumberFormat()
              ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);
        $sheet->getStyle('O2:O' . ($row - 1))
              ->getNumberFormat()
              ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);
        $sheet->getStyle('P2:P' . ($row - 1))
              ->getNumberFormat()
              ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);
    
        $lastRow = $sheet->getHighestRow();
        $lastColumn = $sheet->getHighestColumn();
        $range = 'A1:' . $lastColumn . $lastRow;
    
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
        ];
        $sheet->getStyle($range)->applyFromArray($styleArray);
    
        return $spreadsheet;
    }
    

    // public function headings(): array
    // {
    //     return [
    //         'Código',
    //         'Orden Producción',
    //         'Fecha ok ingenieria',
    //         'Nombre Obra',
    //         'Municipio',
    //         'Serie'           
    //     ];
    // }
}
