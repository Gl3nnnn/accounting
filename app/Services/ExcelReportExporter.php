<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Builds a formatted .xlsx download for accounting reports.
 *
 * Spec shape:
 * [
 *   'filename' => 'trial_balance_2026_08.xlsx',
 *   'title'    => 'Trial Balance',
 *   'period'   => 'August 2026',
 *   'company'  => 'COMPASS ACCOUNTING',          // optional
 *   'headers'  => ['Account Code', 'Account Title', 'Debit', 'Credit', 'Balance'],
 *   'rows'     => [
 *       ['type' => 'section', 'cells' => ['REVENUES']],
 *       ['type' => 'data',    'cells' => ['10-100', 'Cash', 1250.00]],
 *       ['type' => 'total',   'cells' => ['Total Revenue', '', 1250.00]],
 *       ['type' => 'blank'],
 *   ],
 * ]
 *
 * Numeric cells are right-aligned with the #,##0.00 number format.
 */
class ExcelReportExporter
{
    private const NAVY = '082F49';
    private const HEADER_FILL = '0C4A6E';
    private const SECTION_FILL = 'E0F2FE';
    private const TOTAL_FILL = 'F0F9FF';
    private const LINE = 'E2E8F0';

    public function download(array $spec): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(mb_substr((string) ($spec['title'] ?? 'Report'), 0, 31));

        $headers = $spec['headers'] ?? [];
        $columns = count($headers);
        $rowIdx = 1;

        $sheet->setCellValue([1, $rowIdx], (string) ($spec['company'] ?? config('app.name', 'COMPASS ACCOUNTING')));
        $sheet->getStyle([1, $rowIdx, max($columns, 1), $rowIdx])->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => self::NAVY]],
        ]);
        $rowIdx++;

        $sheet->setCellValue([1, $rowIdx], (string) ($spec['title'] ?? ''));
        $sheet->getStyle([1, $rowIdx, max($columns, 1), $rowIdx])->applyFromArray([
            'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => self::NAVY]],
        ]);
        $rowIdx++;

        if (! empty($spec['period'])) {
            $sheet->setCellValue([1, $rowIdx], 'Period: ' . $spec['period']);
            $sheet->getStyle([1, $rowIdx])->applyFromArray([
                'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '64748B']],
            ]);
            $rowIdx++;
        }

        $sheet->setCellValue([1, $rowIdx], 'Printed: ' . now()->format('Y-m-d H:i:s'));
        $sheet->getStyle([1, $rowIdx])->applyFromArray([
            'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '64748B']],
        ]);
        $rowIdx++;

        $rowIdx++;

        $headerRow = null;
        if ($columns > 0) {
            foreach ($headers as $i => $header) {
                $sheet->setCellValue([$i + 1, $rowIdx], $header);
            }
            $sheet->getStyle([1, $rowIdx, $columns, $rowIdx])->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::HEADER_FILL]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']]],
            ]);
            $sheet->getRowDimension($rowIdx)->setRowHeight(22);
            $headerRow = $rowIdx;
            $rowIdx++;
        }

        foreach ($spec['rows'] ?? [] as $row) {
            $type = $row['type'] ?? 'data';
            $cells = $row['cells'] ?? [];

            if ($type === 'blank') {
                $rowIdx++;
                continue;
            }

            if ($type === 'section') {
                $sheet->mergeCells([1, $rowIdx, max($columns, 1), $rowIdx]);
                $sheet->setCellValue([1, $rowIdx], (string) ($cells[0] ?? ''));
                $sheet->getStyle([1, $rowIdx, max($columns, 1), $rowIdx])->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => self::NAVY]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::SECTION_FILL]],
                ]);
                $rowIdx++;
                continue;
            }

            $rowSpan = max($columns, count($cells), 1);
            foreach ($cells as $i => $value) {
                $sheet->getCell([$i + 1, $rowIdx])->setValue(is_numeric($value) ? (float) $value : (string) $value);
            }
            for ($i = count($cells); $i < $rowSpan; $i++) {
                $sheet->setCellValue([$i + 1, $rowIdx], '');
            }

            if ($type === 'total') {
                $sheet->getStyle([1, $rowIdx, $rowSpan, $rowIdx])->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => self::NAVY]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::TOTAL_FILL]],
                    'borders' => ['top' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '0369A1']]],
                ]);
            } else {
                $sheet->getStyle([1, $rowIdx, $rowSpan, $rowIdx])->applyFromArray([
                    'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::LINE]]],
                ]);
            }

            foreach ($cells as $i => $value) {
                if (is_numeric($value)) {
                    $sheet->getStyle([$i + 1, $rowIdx])->applyFromArray([
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                        'numberFormat' => ['formatCode' => '#,##0.00'],
                    ]);
                }
            }

            $rowIdx++;
        }

        $lastRow = $rowIdx - 1;

        foreach ($headers as $i => $header) {
            $width = max(mb_strlen((string) $header) + 2, 10);
            foreach ($spec['rows'] ?? [] as $row) {
                $value = $row['cells'][$i] ?? '';
                if (is_numeric($value)) {
                    $value = number_format($value, 2);
                }
                $width = max($width, mb_strlen((string) $value));
            }
            $sheet->getColumnDimensionByColumn($i + 1)->setWidth(min($width + 2, 45));
        }

        if ($headerRow !== null) {
            $sheet->freezePane($sheet->getCell([1, $headerRow + 1])->getColumn() . ($headerRow + 1));
        }

        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);
        $sheet->getPageMargins()->setTop(0.6)->setBottom(0.6)->setLeft(0.4)->setRight(0.4);
        if ($columns > 0 && $lastRow >= 1) {
            $sheet->getPageSetup()->setPrintAreaByColumnAndRow(1, 1, $columns, $lastRow);
        }

        $filename = $spec['filename'] ?? 'report.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->setPreCalculateFormulas(false);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }
}
