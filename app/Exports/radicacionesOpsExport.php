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
        $sheet->setCellValue('B1', 'Número Estructura');
        $sheet->setCellValue('C1', 'Orden Producción');
        $sheet->setCellValue('D1', 'Fecha Elaboración');
        $sheet->setCellValue('E1', 'Nombre Obra');
        $sheet->setCellValue('F1', 'Ciudad');
        $sheet->setCellValue('G1', 'Serie');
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
        // Establecer el color del texto
        $fontColor = new Color(Color::COLOR_WHITE);
        $sheet->getStyle('A1')->getFont()->setColor($fontColor);
        $sheet->getStyle('B1')->getFont()->setColor($fontColor);
        $sheet->getStyle('C1')->getFont()->setColor($fontColor);
        $sheet->getStyle('D1')->getFont()->setColor($fontColor);
        $sheet->getStyle('E1')->getFont()->setColor($fontColor);
        $sheet->getStyle('F1')->getFont()->setColor($fontColor);
        $sheet->getStyle('G1')->getFont()->setColor($fontColor);
        // Ajustar automáticamente el ancho de las columnas A a F para que se ajusten al contenido
        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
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
            $sheet->setCellValue('B' . $row, '');
            $sheet->setCellValue('C' . $row, $accesorio->orden_produccion);
            $sheet->setCellValue('D' . $row, $accesorio->fecha_ok_ingenieria);
            $sheet->setCellValue('E' . $row, $accesorio->nombreObra);
            $sheet->setCellValue('F' . $row, $accesorio->municipio);
            $sheet->setCellValue('G' . $row, $accesorio->serie);
            $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray($styleWrapText);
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
