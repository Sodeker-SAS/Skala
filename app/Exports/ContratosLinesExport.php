<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ContratosLinesExport implements FromCollection
{
    protected $contratos;

    public function __construct($contratos)
    {
        $this->contratos = $contratos;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return  $this->contratos;
    }
    public function buildSpreadsheet()
    {
        // Establece un color de fondo en la celda A2 utilizando el código hexadecimal proporcionado
        $colorHex = '02B2D8';
        // Crear una nueva hoja de cálculo y configurar valores específicos en celdas
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Establecer valores en celdas específicas
        $sheet->setCellValue('A1', 'Codigo de Obra');
        $sheet->setCellValue('B1', 'Nombre de proyecto');
        $sheet->setCellValue('C1', 'Nit Cliente');
        $sheet->setCellValue('D1', 'Nombre Cliente');
        $sheet->setCellValue('E1', 'No contrato');
        $sheet->setCellValue('F1', 'Municipio');
        $sheet->setCellValue('G1', 'Departamento');
        $sheet->setCellValue('H1', 'Linea');
        $sheet->setCellValue('I1', 'Post Venta');
        $sheet->setCellValue('J1', 'Beneficios Tributarios');
        $sheet->setCellValue('K1', 'Tipo de Beneficio');
        $sheet->setCellValue('L1', 'Asesor Comercial');
        $sheet->setCellValue('M1', 'AIU o IVA PLENO');
        $sheet->setCellValue('N1', 'Fecha Inicio Proyecto');
        $sheet->setCellValue('O1', 'Fecha Fin Proyecto');
        $sheet->setCellValue('P1', '$ Contrato SIN IVA');
        $sheet->setCellValue('Q1', 'Otros si?');
        $sheet->setCellValue('R1', 'Item');
        $sheet->setCellValue('S1', 'Tipo');
        $sheet->setCellValue('T1', 'Serie');
        $sheet->setCellValue('U1', 'Descripcion');
        $sheet->setCellValue('V1', 'Ancho');
        $sheet->setCellValue('W1', 'Alto');
        $sheet->setCellValue('X1', 'Cantidad');
        $sheet->setCellValue('Y1', 'Area');
        $sheet->setCellValue('Z1', 'Precio Unitario');
        //colocar colores
        $sheet->getStyle('A1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('A1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        $sheet->getStyle('B1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('B1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        $sheet->getStyle('C1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('C1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        $sheet->getStyle('D1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('D1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        $sheet->getStyle('E1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('E1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        $sheet->getStyle('F1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('F1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        $sheet->getStyle('G1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('G1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        $sheet->getStyle('H1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('H1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        $sheet->getStyle('I1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('I1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul

        // todas las letras del abecedario
        for ($i = 74; $i <= 90; $i++) { // Ciclo desde ASCII 73 (I) hasta ASCII 90 (Z)
            $columna = chr($i); // Convertir el valor ASCII a la letra correspondiente
            
            $sheet->getStyle($columna.'1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle($columna.'1')->getFill()->getStartColor()->setARGB($colorHex);
        }



        // Establecer el color del texto
        $fontColor = new Color(Color::COLOR_WHITE);
        $sheet->getStyle('A1')->getFont()->setColor($fontColor);
        $sheet->getStyle('B1')->getFont()->setColor($fontColor);
        $sheet->getStyle('C1')->getFont()->setColor($fontColor);
        $sheet->getStyle('D1')->getFont()->setColor($fontColor);
        $sheet->getStyle('E1')->getFont()->setColor($fontColor);
        $sheet->getStyle('F1')->getFont()->setColor($fontColor);
        $sheet->getStyle('G1')->getFont()->setColor($fontColor);
        $sheet->getStyle('H1')->getFont()->setColor($fontColor);
        $sheet->getStyle('I1')->getFont()->setColor($fontColor);

        for ($i = 74; $i <= 90; $i++) { 
            // Ciclo desde ASCII 73 (I) hasta ASCII 90 (Z)
            $columna = chr($i); // Convertir el valor ASCII a la letra correspondiente
            $sheet->getStyle($columna.'1')->getFont()->setColor($fontColor);
        }
        // Ajustar automáticamente el ancho de las columnas A a F para que se ajusten al contenido
        // foreach (range('A', 'Z') as $column) {
        //     $sheet->getColumnDimension($column)->setAutoSize(true);
        // }
        // Aplicar formato de "wrap text" a las celdas de datos
            $styleWrapText = [
                'alignment' => [
                    'wrapText' => true,
                ],
            ];
        // Añadir los datos desde la colección
        $row = 2;
        $cantidadTotal=0;
        foreach ($this->contratos as $item) {
            // $cantidadTotal=$cantidadTotal+floatval($item->cantidad);
            $sheet->setCellValue('A'.$row, trim($item->codigo));
            $sheet->setCellValue('B'.$row, trim($item->nombreObra));
            $sheet->setCellValue('C'.$row, trim($item->nit));
            $sheet->setCellValue('D'.$row, trim($item->razonSocial));
            $sheet->setCellValue('E'.$row, '');
            // No contrato
            $sheet->setCellValue('F'.$row, trim($item->ciudad));
            $sheet->setCellValue('G'.$row, trim($item->departamento));
            $sheet->setCellValue('H'.$row, trim($item->nombreLinea));
            $sheet->setCellValue('I'.$row, trim($item->postVenta));
            $sheet->setCellValue('J'.$row, trim($item->beneficios_tributarios));
            $sheet->setCellValue('K'.$row, trim($item->tipo_beneficio));
            $sheet->setCellValue('L'.$row, trim($item->asesor));
            $sheet->setCellValue('M'.$row, trim($item->aiu));
            // AIU o IVA PLENO
            $sheet->setCellValue('N'.$row, trim($item->fechaInicio));
            $sheet->setCellValue('O'.$row, trim($item->fechaFin));
            $sheet->setCellValue('P'.$row, trim($item->valor));
            $sheet->setCellValue('Q'.$row, '');
            // Otros si?
            $sheet->setCellValue('R'.$row, trim($item->campo2));
            $sheet->setCellValue('S'.$row, trim($item->campo6));
            $sheet->setCellValue('T'.$row, trim($item->campo4));
            $sheet->setCellValue('U'.$row, trim($item->campo26));
            $sheet->setCellValue('V'.$row, trim($item->campo10));
            $sheet->setCellValue('W'.$row, trim($item->campo12));
            $sheet->setCellValue('X'.$row, trim($item->campo14));
            $sheet->setCellValue('Y'.$row, trim($item->campo16));
            $sheet->setCellValue('Z'.$row, trim($item->campo18));
            $sheet->getStyle('A' . $row . ':Z' . $row)->applyFromArray($styleWrapText);
            $row++;
        }
    // Obtén la última fila y columna con contenido en tu hoja de cálculo
        $lastRow = $sheet->getHighestRow();
        $lastColumn = $sheet->getHighestColumn();
        // Define el rango de celdas con contenido
        $range = 'A1:' . $lastColumn . $lastRow;
        // Agrega bordes a todas las celdas del rango
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN, // Puedes ajustar el grosor del borde aquí
                    'color' => ['argb' => '000000'], // Puedes ajustar el color del borde aquí
                ],
            ],
        ];
        $sheet->getStyle($range)->applyFromArray($styleArray);
        // $sheet->getStyle('B1:F1')->applyFromArray($styleWrapText);
        // Devuelve la instancia de hoja de cálculo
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
