<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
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
        $grisClaro = 'FFD9D9D9';
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        date_default_timezone_set('America/Bogota');
        $fecha_actual = date('d-m-Y');

        // ========== COLUMNA LATERAL IZQUIERDA (FONDO GRIS) ==========
        $sheet->setCellValue('A1', 'F-CMP-003');
        $sheet->mergeCells('A1:A3');
        $sheet->setCellValue('A4', 'CODIGO');
        $sheet->mergeCells('A4:A6');
        $sheet->setCellValue('B1', '01');
        $sheet->mergeCells('B1:B3');
        $sheet->setCellValue('B4', 'VERSION');
        $sheet->mergeCells('B4:B6');
        $sheet->setCellValue('C1', $fecha_actual);
        $sheet->mergeCells('C1:C3');
        $sheet->setCellValue('C4', 'FECHA');
        $sheet->mergeCells('C4:C6');

        $sheet->getRowDimension(1)->setRowHeight(40);
        $sheet->getRowDimension(2)->setRowHeight(25);
        $sheet->getRowDimension(3)->setRowHeight(25);
        $sheet->getRowDimension(4)->setRowHeight(25);
        $sheet->getRowDimension(5)->setRowHeight(25);
        $sheet->getRowDimension(6)->setRowHeight(25);
        $sheet->getRowDimension(7)->setRowHeight(25);
        $sheet->getRowDimension(8)->setRowHeight(25);
        $sheet->getRowDimension(9)->setRowHeight(25);
        $sheet->getRowDimension(10)->setRowHeight(25);
        $sheet->getRowDimension(11)->setRowHeight(25);
        $sheet->getRowDimension(12)->setRowHeight(25);
        $sheet->getRowDimension(13)->setRowHeight(25);
        $sheet->getRowDimension(14)->setRowHeight(25);
        $sheet->getRowDimension(15)->setRowHeight(25);
        $sheet->getRowDimension(16)->setRowHeight(25);
        $sheet->getRowDimension(17)->setRowHeight(25);
        $sheet->getRowDimension(18)->setRowHeight(25);

        $sheet->mergeCells('A7:C18');
        $sheet->setCellValue('A7', 'REQUISICION/REPOSICION DE MATERIAL PERFILES');
        $sheet->getStyle('A7')->getAlignment()->setTextRotation(90)->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A7')->getFont()->setSize(14)->setBold(true);

        foreach (['A1', 'A4', 'B1', 'B4', 'C1', 'C4'] as $cell) {
            $sheet->getStyle($cell)->getAlignment()->setTextRotation(90)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($cell)->getFont()->setSize(11)->setBold(true);
        }

        $sheet->getStyle('A7:C18')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB($grisClaro);

        $logoCellStart = 19;
        $logoCellEnd = 26;
        $sheet->mergeCells('A' . $logoCellStart . ':C' . $logoCellEnd);
        for ($r = $logoCellStart; $r <= $logoCellEnd; $r++) {
            $sheet->getRowDimension($r)->setRowHeight(25);
        }

        $nombreImagen = 'ventanar_logo_2.png';
        $rutaImagen = public_path($nombreImagen);
        if (file_exists($rutaImagen)) {
            $logoSize = 230;
            $logoCellWidthPx = 290;
            $logoCellHeightPx = 260; 
            $drawing = new Drawing();
            $drawing->setName('Logo Ventanar');
            $drawing->setPath($rutaImagen);
            $drawing->setCoordinates('A' . $logoCellStart);
            $drawing->setWidth($logoSize);
            $drawing->setHeight($logoSize);
            $drawing->setOffsetX((int) (($logoCellWidthPx - $logoSize) / 2));
            $drawing->setOffsetY((int) (($logoCellHeightPx - $logoSize) / 2));
            $drawing->setWorksheet($sheet);
        }

        $sheet->mergeCells('E1:F1');
        $sheet->mergeCells('E2:F2');
        $sheet->setCellValue('E1', 'CONSECUTIVO ALUMINIO');
        $sheet->getStyle('E1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('E1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E1')->getFont()->setSize(12)->setBold(true);
        $sheet->getStyle('E1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');

        $sheet->mergeCells('E3:F3');
        $sheet->mergeCells('E4:F4');
        $sheet->setCellValue('E3', 'RADICADO');
        $sheet->getStyle('E3')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('E3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E3')->getFont()->setSize(12)->setBold(true);
        $sheet->getStyle('E3')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');

        $sheet->setCellValue('E4', $this->radicadoData->codigoRadicado ?? '');
        $sheet->getStyle('E4')->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);

        $sheet->mergeCells('E5:F5');
        $sheet->mergeCells('E6:F13');
        $sheet->setCellValue('E5', 'OBRA');
        $sheet->getStyle('E5')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('E5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E5')->getFont()->setSize(12)->setBold(true);
        $sheet->getStyle('E5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');

        $sheet->setCellValue('E6', $this->radicadoData->obra ?? '');
        $sheet->getStyle('E6')->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);

        $sheet->mergeCells('E14:F14');
        $sheet->setCellValue('E14', 'TIPO');
        $sheet->getStyle('E14')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('E14')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E14')->getFont()->setSize(12)->setBold(true);
        $sheet->getStyle('E14')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');
        $sheet->setCellValue('F15', 'incluido radicado');
        $sheet->setCellValue('F16', 'Adicional');

        // OBSERVACIONES (área grande)
        $sheet->mergeCells('E17:F17');
        $sheet->setCellValue('E17', 'OBSERVACIONES');
        $sheet->getStyle('E17')->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);
        $sheet->getStyle('E17')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E17')->getFont()->setSize(12)->setBold(true);
        $sheet->getStyle('E17')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');
        $sheet->mergeCells('E18:F26');
        $sheet->setCellValue('E18', $this->radicadoData->descripcion ?? '');
        $sheet->getStyle('E18')->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);

        $sheet->setCellValue('G1', 'REFERENCIA');
        $sheet->getStyle('G1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('G1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('H1', 'DESCRIPCION');
        $sheet->getStyle('H1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('H1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('I1', 'ACABADO');
        $sheet->getStyle('I1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('I1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('I1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('J1', 'LONGITUD (mm)');
        $sheet->getStyle('J1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('J1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('J1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('K1', 'CANTIDAD');
        $sheet->getStyle('K1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('K1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('K1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('L1', 'PLANOS DETALLES');
        $sheet->getStyle('L1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('L1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('L1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('M1', 'OBSERVACIONES');
        $sheet->getStyle('M1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('M1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('M1')->getFont()->setSize(12)->setBold(true);

        $sheet->getStyle('F1:M1')->getFont()->setSize(12)->setBold(true);

        // ========== TABLA DE DATOS DE ACCESORIOS (desde fila 19, debajo del logo) ==========
        $dataStartRow = 2;
        $row = $dataStartRow;
        $cantidadTotal = 0;
        $styleWrapText = ['alignment' => ['wrapText' => true]];

        foreach ($this->perfilesData as $accesorio) {
            $cantidadTotal=$cantidadTotal+floatval($accesorio->cantidad);
            $sheet->setCellValue('G' . $row, $accesorio->referencia);
            $sheet->setCellValue('H' . $row, $accesorio->descripcion);
            $sheet->setCellValue('I' . $row, $accesorio->acabado);
            $sheet->setCellValue('J' . $row, $accesorio->longitud);
            $sheet->setCellValue('K' . $row, $accesorio->cantidad);
            $sheet->setCellValue('L' . $row, $accesorio->planos);
            $sheet->setCellValue('M' . $row, $accesorio->observaciones);      
            $sheet->getStyle('G' . $row . ':M' . $row)->applyFromArray($styleWrapText);
            $row++;
        }

        // Fila Total
        $totalRow = $row + 1;

        // ========== BORDES (columna D sin borde: separación encabezado / tabla) ==========
        $lastRow = max($sheet->getHighestRow(), $totalRow);
        $styleBorders = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];
        $sheet->getStyle('A1:C' . $lastRow)->applyFromArray($styleBorders);
        $sheet->getStyle('E1:M' . $lastRow)->applyFromArray($styleBorders);
        // Borde más marcado para la celda del logo (sobrescribe el borde fino en ese rango)
        $sheet->getStyle('A' . $logoCellStart . ':C' . $logoCellEnd)->getBorders()
            ->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->setColor(new Color('FF000000'));

        // Ajustar anchos de columna (A, B, C más angostas para coherentes con el logo)
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(5);
        $sheet->getColumnDimension('C')->setWidth(5);
        $sheet->getColumnDimension('D')->setWidth(5);
        $sheet->getColumnDimension('E')->setWidth(5);
        $sheet->getColumnDimension('F')->setWidth(20);
        $sheet->getColumnDimension('G')->setWidth(20);
        $sheet->getColumnDimension('H')->setWidth(100);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->getColumnDimension('J')->setWidth(20);
        $sheet->getColumnDimension('K')->setWidth(20);
        $sheet->getColumnDimension('L')->setWidth(20);
        $sheet->getColumnDimension('M')->setWidth(50);
        return $spreadsheet;
    }
}
