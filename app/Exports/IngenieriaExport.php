<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Maatwebsite\Excel\Concerns\WithHeadings;
class IngenieriaExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $SumValorBase;
    public function __construct($registros,$sumaValorBase)
    {
        $this->registros = $registros;   
        $this->SumValorBase=$sumaValorBase;   
    }
    public function collection()
    {
        // return $this->registros;
        $sumaValorBase = 0;
        $registrosMapeados=collect($this->registros)->map(function ($registro) {
            // Cambiar el estado de "9" a "en planta"
            $registro->estado = ($registro->estado == '9') ? 'En planta' : $registro->estado;
            $registro->estado = ($registro->estado == '11') ? 'Despachado' : $registro->estado;
            $registro->estado = ($registro->estado == '8') ? 'Finalizado' : $registro->estado;
            $registro->estado = ($registro->estado == '7') ? 'En proceso' : $registro->estado;
            $registro->estado = ($registro->estado == '6') ? 'No aprobado' : $registro->estado;
            $registro->estado = ($registro->estado == '4') ? 'Aprobado' : $registro->estado;
            $registro->estado = ($registro->estado == '2') ? 'Programada' : $registro->estado;
            $registro->estado = ($registro->estado == '1') ? 'Creado' : $registro->estado;
            $sumaValorBase += floatval($registro->valorBase);
            return $registro;
        });
       
        return $registrosMapeados;
    }
    public function buildSpreadsheet()
    {
        // Establece un color de fondo en la celda A2 utilizando el código hexadecimal proporcionado
        $colorHex = '02B2D8';
        // Crear una nueva hoja de cálculo y configurar valores específicos en celdas
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Establecer valores en celdas específicas
        $sheet->setCellValue('A1', 'Fec Rad');
        $sheet->setCellValue('B1', 'Fec OK');
        $sheet->setCellValue('C1', 'Código');
        $sheet->setCellValue('D1', 'Obra');
        $sheet->setCellValue('E1', 'Vlr de Radicado');
        $sheet->setCellValue('F1', 'Acabado');
        $sheet->setCellValue('G1', 'Dias OK');      
        $sheet->setCellValue('H1', 'Días Ing');      
        $sheet->setCellValue('I1', 'Días Totales');
        $sheet->setCellValue('J1', 'Linea de trabajo');    
        $sheet->setCellValue('K1', 'Responsable');
        $sheet->setCellValue('L1', 'M2');
        $sheet->setCellValue('M1', 'Ciudad');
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
        $sheet->getStyle('J1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('J1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        $sheet->getStyle('K1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('K1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        $sheet->getStyle('L1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('L1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
        $sheet->getStyle('M1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('M1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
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
        $sheet->getStyle('J1')->getFont()->setColor($fontColor);
        $sheet->getStyle('K1')->getFont()->setColor($fontColor);
        $sheet->getStyle('L1')->getFont()->setColor($fontColor);
        $sheet->getStyle('M1')->getFont()->setColor($fontColor);
        // Ajustar automáticamente el ancho de las columnas A a F para que se ajusten al contenido
        foreach (range('A', 'L') as $column) {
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
        foreach ($this->registros as $accesorio) {
            // $cantidadTotal=$cantidadTotal+floatval($accesorio->cantidad);
            $sheet->setCellValue('A' . $row, $accesorio->fechaRadicado);
            $sheet->setCellValue('B' . $row, $accesorio->fechaOkTecnico);
            $sheet->setCellValue('C' . $row, $accesorio->codigo);
            $sheet->setCellValue('D' . $row, $accesorio->obra);
            $sheet->setCellValue('E' . $row, $accesorio->valorRadicado);
            $sheet->setCellValue('F' . $row, $accesorio->concatenado);
            $sheet->setCellValue('G' . $row, $accesorio->dias_tecnico);
            $sheet->setCellValue('H' . $row, $accesorio->dias_ingenieria);
            $sheet->setCellValue('I' . $row, $accesorio->dias_totales_ingenieria);
            $sheet->setCellValue('J' . $row, $accesorio->lineaItem);
            $sheet->setCellValue('K' . $row, $accesorio->nombresResponsables);
            $sheet->setCellValue('L' . $row, $accesorio->suma_valor);
            $sheet->setCellValue('M' . $row, $accesorio->nomMunicipio);
            $sheet->getStyle('A' . $row . ':M' . $row)->applyFromArray($styleWrapText);
            $row++;
        }
        $sheet->setCellValue('D' . $row, 'TOTAL INGENIERIA');
        $sheet->setCellValue('E' . $row, $this->SumValorBase);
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
    // public function headings(): array
    // {
    //     // Aquí debes definir los encabezados según tu lógica y la estructura de tus datos
    //     // Por ejemplo, si tus registros son un array de objetos Eloquent, podrías hacer algo como:
    //     // return array_keys($this->registros[0]->toArray());
    //     // Si tus registros son un array asociativo, podrías hacer algo como:
    //     return [
    //         'ID',
    //         'Código',
    //         'Fecha de Radicado',
    //         'Fecha de OK Técnico',
    //         'Fecha de OK Ingeniería',
    //         'Valor de Radicado',
    //         'Obra',
    //         'Nombres de Responsables',
    //         'Fecha de Inicio Ingeniería',
    //         'Días Técnico',
    //         'Días Ingeniería',
    //         'Días Totales Ingeniería',
    //         'ID Responsable Revisa Ingeniería',
    //         'Estado',
    //         'Valor Base',
    //         'Nombre del Municipio',
    //         'Suma de Valor',
    //         'Descripción de Línea Ingeniería',
    //     ];
    // }
}
