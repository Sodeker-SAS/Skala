<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Maatwebsite\Excel\Concerns\WithHeadings;
class radicacionesOpsExport implements FromCollection
{
    protected $radicadoData;
    protected $vidriosData;
    public function __construct($registrosops)
    {
        $this->registrosops = $registrosops;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return  $this->registrosops;
    }
    public function buildSpreadsheet()
    {
        // Establece un color de fondo en la celda A2 utilizando el código hexadecimal proporcionado
        $colorHex = '02B2D8';
        // Crear una nueva hoja de cálculo y configurar valores específicos en celdas
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Establecer valores en celdas específicas
        $sheet->setCellValue('A1', 'Código');
        $sheet->setCellValue('B1', 'Fecha');
        $sheet->setCellValue('C1', 'Fecha OK Ingeniería');
        $sheet->setCellValue('D1', 'Nombre Obra');
        $sheet->setCellValue('E1', 'Ciudad');
        $sheet->setCellValue('F1', 'Serie');
        $sheet->setCellValue('G1', 'M2');
        $sheet->setCellValue('H1', 'Valor');
        //colocar colores
        foreach (range('A', 'H') as $column) {
            $sheet->getStyle($column . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle($column . '1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        }
        // Establecer el color del texto
        $fontColor = new Color(Color::COLOR_WHITE);
        foreach (range('A', 'H') as $column) {
            $sheet->getStyle($column . '1')->getFont()->setColor($fontColor);
        }
        // Centrar los títulos dentro de la columna
        $sheet->getStyle('A1:H1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:H1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        // Ajustar automáticamente el ancho de las columnas para que se ajusten al contenido
        foreach (range('A', 'H') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        // La serie puede traer muchos valores concatenados: ancho fijo y se recorta a lo que quepa
        $sheet->getColumnDimension('F')->setAutoSize(false);
        $sheet->getColumnDimension('F')->setWidth(25);
        // Aplicar formato de "wrap text" a las celdas de datos
            $styleWrapText = [
                'alignment' => [
                    'wrapText' => true,
                ],
            ];
        // Añadir los datos desde la colección
        $row = 2;
        $cantidadTotal=0;
        foreach ($this->registrosops as $accesorio) {
            // $cantidadTotal=$cantidadTotal+floatval($accesorio->cantidad);
            $sheet->setCellValue('A' . $row, $accesorio->consecutivo);
            $sheet->setCellValue('B' . $row, $accesorio->fechaCrea);
            $sheet->setCellValue('C' . $row, $accesorio->fecha_ok_ingenieria);
            $sheet->setCellValue('D' . $row, $accesorio->nombreObra);
            $sheet->setCellValue('E' . $row, $accesorio->municipio);
            $sheet->setCellValue('F' . $row, $accesorio->serie);
            $sheet->setCellValue('G' . $row, round(floatval($accesorio->sum_of_area), 2));
            $sheet->setCellValue('H' . $row, round(floatval($accesorio->valorRadicado), 2));
            $sheet->getStyle('A' . $row . ':H' . $row)->applyFromArray($styleWrapText);
            $row++;
        }
        // La serie no parte en varias líneas: se recorta al ancho de la columna y la fila no crece de alto
        if ($row > 2) {
            $sheet->getStyle('F2:F' . ($row - 1))->getAlignment()->setWrapText(false);
        }
        // Miles y decimales para M2 y Valor
        if ($row > 2) {
            $sheet->getStyle('G2:H' . ($row - 1))->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle('G2:H' . ($row - 1))->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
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
