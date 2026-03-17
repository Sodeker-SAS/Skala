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
class VidriosRadicadosExport implements FromCollection
{
    protected $radicadoData;
    protected $vidriosData;
    public function __construct($radicadoData, $vidriosData)
    {
        $this->radicadoData = $radicadoData;
        $this->vidriosData = $vidriosData;
    }
    public function collection()
    {
        // Devuelve la colección de vidriosData
        return $this->vidriosData; 
    }
    public function buildSpreadsheet()
    {
        $grisClaro = 'FFD9D9D9';
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        date_default_timezone_set('America/Bogota');
        $fecha_actual = date('d-m-Y');

        // ========== COLUMNA LATERAL IZQUIERDA (FONDO GRIS) ==========
        $sheet->setCellValue('A1', 'F-CMP-021');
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

        $sheet->getRowDimension(1)->setRowHeight(20);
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
        $sheet->setCellValue('A7', 'REQUISICION/REPOSICION DE MATERIAL VIDRIOS/PANELES');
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

        $sheet->mergeCells('E1:F2');
        $sheet->mergeCells('E3:F3');
        $sheet->setCellValue('E1', 'CONSECUTIVO VIDRIOS/PANELES');
        $sheet->getStyle('E1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('E1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E1')->getFont()->setSize(12)->setBold(true);
        $sheet->getStyle('E1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');

        $sheet->mergeCells('E4:F4');
        $sheet->mergeCells('E5:F5');
        $sheet->setCellValue('E4', 'RADICADO');
        $sheet->getStyle('E4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('E4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E4')->getFont()->setSize(12)->setBold(true);
        $sheet->getStyle('E4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');

        $sheet->setCellValue('E5', $this->radicadoData->codigoRadicado ?? '');
        $sheet->getStyle('E5')->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);

        $sheet->mergeCells('E6:F6');
        $sheet->mergeCells('E7:F13');
        $sheet->setCellValue('E6', 'OBRA');
        $sheet->getStyle('E6')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('E6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E6')->getFont()->setSize(12)->setBold(true);
        $sheet->getStyle('E6')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD9D9D9');

        $sheet->setCellValue('E7', $this->radicadoData->obra ?? '');
        $sheet->getStyle('E7')->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);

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

        $sheet->setCellValue('G1', 'CODIGO');
        $sheet->mergeCells('G1:G2');
        $sheet->getStyle('G1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('G1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('H1', 'TRATAMIENTO');
        $sheet->mergeCells('H1:H2');
        $sheet->getStyle('H1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('H1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('I1', 'DESCRIPCION');
        $sheet->mergeCells('I1:I2');
        $sheet->getStyle('I1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('I1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('I1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('J1', 'CANTIDAD');
        $sheet->mergeCells('J1:J2');
        $sheet->getStyle('J1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('J1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('J1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('K1', 'MEDIDA');
        $sheet->mergeCells('K1:L1');
        $sheet->getStyle('K1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('K1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('K1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('K2', 'ANCHO');
        $sheet->getStyle('K2')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('K2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('K2')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('L2', 'ALTO');
        $sheet->getStyle('L2')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('L2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('L2')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('M1', 'TIPO BORDES');
        $sheet->mergeCells('M1:M2');
        $sheet->getStyle('M1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('M1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('M1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('N1', 'PLANO DETALLES');
        $sheet->mergeCells('N1:N2');
        $sheet->getStyle('N1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('N1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('N1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('O1', 'PER');
        $sheet->mergeCells('O1:O2');
        $sheet->getStyle('O1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('O1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('O1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('P1', 'BOQ');
        $sheet->mergeCells('P1:P2');
        $sheet->getStyle('P1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('P1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('P1')->getFont()->setSize(12)->setBold(true);

        $sheet->setCellValue('Q1', 'OBSERVACIONES / LUGAR DE DESPACHO');
        $sheet->mergeCells('Q1:Q2');
        $sheet->getStyle('Q1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('Q1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('Q1')->getFont()->setSize(12)->setBold(true);
        $sheet->getStyle('F1:Q1')->getFont()->setSize(12)->setBold(true);

        $dataStartRow = 3;
        $row = $dataStartRow;
        $cantidadTotal = 0;
        $styleWrapText = ['alignment' => ['wrapText' => true]];

        foreach ($this->vidriosData as $vidrio) {
            $cantidadTotal += floatval($vidrio->cantidad);
            $sheet->setCellValue('G' . $row, $vidrio->codigo);
            $sheet->setCellValue('H' . $row, $vidrio->tratamiento);
            $sheet->setCellValue('I' . $row, $vidrio->descripcion);
            $sheet->setCellValue('J' . $row, $vidrio->cantidad);
            $sheet->setCellValue('K' . $row, $vidrio->ancho);
            $sheet->setCellValue('L' . $row, $vidrio->alto);
            $sheet->setCellValue('M' . $row, $vidrio->tipoBordes);
            $sheet->setCellValue('N' . $row, $vidrio->planos);
            $sheet->setCellValue('O' . $row, $vidrio->per);
            $sheet->setCellValue('P' . $row, $vidrio->boq);
            $sheet->setCellValue('Q' . $row, $vidrio->observaciones);
            $sheet->getStyle('G' . $row . ':Q' . $row)->applyFromArray($styleWrapText);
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
        $sheet->getStyle('E1:Q' . $lastRow)->applyFromArray($styleBorders);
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
        $sheet->getColumnDimension('G')->setWidth(40);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(100);
        $sheet->getColumnDimension('J')->setWidth(20);
        $sheet->getColumnDimension('K')->setWidth(10);
        $sheet->getColumnDimension('L')->setWidth(10);
        $sheet->getColumnDimension('M')->setWidth(20);
        $sheet->getColumnDimension('N')->setWidth(20);
        $sheet->getColumnDimension('O')->setWidth(20);
        $sheet->getColumnDimension('P')->setWidth(20);
        $sheet->getColumnDimension('Q')->setWidth(50);
        return $spreadsheet;
    }
}
