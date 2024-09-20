<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
class PerfilesRadicadosExport implements FromCollection
{
    protected $radicadoData;
    protected $perfilesData;
    public function __construct($radicadoData, $perfilesData)
    {
        $this->radicadoData = $radicadoData;
        $this->perfilesData = $perfilesData;
    }
    public function collection()
    {
        // Devuelve la colección de perfilesData
        return $this->perfilesData;
    }
    public function buildSpreadsheet()
    {
        // Establece un color de fondo en la celda A2 utilizando el código hexadecimal proporcionado
        $colorHex = '02B2D8';
        // Crear una nueva hoja de cálculo y configurar valores específicos en celdas
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        date_default_timezone_set('America/Bogota');
        $fecha_actual = date('Y-m-d');

        $nombreImagen = 'imagen_ventanar.jpg';
        $rutaImagen = public_path($nombreImagen);
        $drawing = new Drawing();
        $drawing->setName('Imagen');
        $drawing->setDescription('Descripción de la imagen');
        $drawing->setPath($rutaImagen);
        $drawing->setCoordinates('A4'); // Celda específica donde deseas insertar la imagen
        $drawing->setWorksheet($sheet);


        $sheet->setCellValue('A2', 'CODIGO');
        $sheet->setCellValue('A1', $fecha_actual);
        $sheet->setCellValue('B2', 'VERSION');
        $sheet->setCellValue('B1', '');
        $sheet->setCellValue('C2', 'FECHA');
        $sheet->setCellValue('C1', $fecha_actual);
        $sheet->setCellValue('A3', 'REQUISICIÓN/REPOSICIÓN DE MATERIAL');
        $sheet->setCellValue('B3', 'PERFILES');

        //Rotacion del texto
        $sheet->getStyle('A1')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('A2')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('B1')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('B2')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('A3')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('C1')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('C2')->getAlignment()->setTextRotation(90);
        $sheet->getStyle('B3')->getAlignment()->setTextRotation(90);

        // Establecer valores en celdas específicas
        $sheet->setCellValue('E1', 'CONSECUTIVO PERFILES');
        $sheet->setCellValue('E2', '');
        $sheet->setCellValue('E3', 'Codigo Radicado');
        $sheet->setCellValue('E4',  $this->radicadoData->codigoRadicado);
        $sheet->setCellValue('E5', 'Cliente ');
        $sheet->setCellValue('E6',  $this->radicadoData->cliente);
        $sheet->setCellValue('E7', 'Obra');
        $sheet->setCellValue('E8',  $this->radicadoData->obra);
        $sheet->setCellValue('E9', 'Asesor');
        $sheet->setCellValue('E10', $this->radicadoData->asesor);
        $sheet->setCellValue('E11', 'Descripcion');
        $sheet->setCellValue('E12', $this->radicadoData->descripcion);
        // Establecer los encabezados en las celdas correspondientes
        $sheet->setCellValue('F1', 'REFERENCIA');
        $sheet->setCellValue('G1', 'DESCRIPCION');
        $sheet->setCellValue('H1', 'CANT');
        $sheet->setCellValue('I1', 'ACABADO');
        $sheet->setCellValue('J1', 'LONGITUD');
        $sheet->setCellValue('K1', 'PLANOS');      
        $sheet->setCellValue('L1', 'OBSERVACIONES/ LUGAR DE DESPACHO');

        // Cambiar el color de fondo de la celda A2 a azul
        $sheet->getStyle('E3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('E3')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        // Cambiar el color del texto de la celda A2 a blanco
        $sheet->getStyle('E5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('E5')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        // Cambiar el color del texto de la celda A2 a blanco      
        $sheet->getStyle('E7')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('E7')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        // Cambiar el color del texto de la celda A2 a blanco    
        $sheet->getStyle('E9')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('E9')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        // Cambiar el color del texto de la celda A2 a blanco   
        $sheet->getStyle('E11')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('E11')->getFill()->getStartColor()->setARGB($colorHex); // Color azul

        // Cambiar el color del texto de la celda A2 a blanco
        $sheet->getStyle('E3')->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);
        $sheet->getStyle('E5')->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);
        $sheet->getStyle('E7')->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);
        $sheet->getStyle('E9')->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);
        $sheet->getStyle('E11')->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);
     
        // Ajustar automáticamente el ancho de las columnas A a F para que se ajusten al contenido
        foreach (range('B', 'L') as $column) {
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
        foreach ($this->perfilesData as $accesorio) {
            $cantidadTotal=$cantidadTotal+floatval($accesorio->cantidad);
            $sheet->setCellValue('F' . $row, $accesorio->referencia);
            $sheet->setCellValue('G' . $row, $accesorio->descripcion);
            $sheet->setCellValue('H' . $row, $accesorio->cantidad);
            $sheet->setCellValue('I' . $row, $accesorio->acabado);
            $sheet->setCellValue('J' . $row, $accesorio->longitud);
            $sheet->setCellValue('K' . $row, $accesorio->planos);
            $sheet->setCellValue('L' . $row, $accesorio->observaciones);      
            $sheet->getStyle('E' . $row . ':L' . $row)->applyFromArray($styleWrapText);
            $row++;
        }
        if ($row < 11) {
            $contadorCelda=13;
        }else{
            $contadorCelda=$row++;
        } 
        // $contadorCelda=11+$row++;
        $sheet->setCellValue('G' . $contadorCelda, 'Total ');
        $sheet->setCellValue('H' . $contadorCelda, $cantidadTotal);
        //adaptar al texto
        $sheet->getStyle('E2:E12')->applyFromArray($styleWrapText);
    // Obtén la última fila y columna con contenido en tu hoja de cálculo
        $lastRow = $sheet->getHighestRow();
        $lastColumn = $sheet->getHighestColumn();
        // Define el rango de celdas con contenido
        $range = 'E1:' . $lastColumn . $lastRow;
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
}
