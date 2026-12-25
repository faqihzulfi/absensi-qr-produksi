<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DailyChecklistExport implements FromArray, WithEvents
{
    use Exportable;

    protected $users;
    protected $checklists;
    protected $days;
    protected $startDate;
    protected $title;

    public function __construct($users, $checklists, $days, $startDate = null, $title = 'Daily Checklist')
    {
        $this->users = $users;
        $this->checklists = $checklists;
        $this->days = $days;
        $this->startDate = $startDate;
        $this->title = $title;
    }

    public function array(): array
    {
        return [['']];
    }

    private function col(int $i): string
    {
        return Coordinate::stringFromColumnIndex($i);
    }

    private function applyTableStyles($sheet, int $row1, int $row2, int $row3, int $row4, int $dataStartRow, int $lastRow, int $startDay, int $endDay): void
    {
        $daysInBlock = $endDay - $startDay + 1;
        $lastColIndex = 4 + ($daysInBlock * 5);
        $lastCol = $this->col($lastColIndex);

        $sheet->getStyle("A{$row1}:{$lastCol}{$row4}")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);

        $sheet->getStyle("A{$dataStartRow}:{$lastCol}{$lastRow}")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER);

        $sheet->getStyle("C{$dataStartRow}:C{$lastRow}")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_LEFT);

        $sheet->getStyle("A{$row1}:{$lastCol}{$row4}")
            ->getFont()
            ->setBold(true);

        $sheet->getStyle("A{$row1}:{$lastCol}{$row4}")
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('F1F5F9');

        $sheet->getStyle("E{$row2}:{$lastCol}{$row2}")
            ->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setARGB('F0F9FF');

        $col = 5;
        for ($d = $startDay; $d <= $endDay; $d++) {
            $start = $this->col($col);
            $end = $this->col($col + 4);

            $sheet->getStyle("{$start}{$row1}:{$end}{$row1}")
                ->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()
                ->setARGB('DBEAFE');

            $sheet->getStyle($this->col($col) . $row3 . ':' . $this->col($col + 1) . $row3)
                ->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()
                ->setARGB('DCFCE7');

            $sheet->getStyle($this->col($col + 2) . $row3 . ':' . $this->col($col + 3) . $row3)
                ->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()
                ->setARGB('FEF9C3');

            $sheet->getStyle($this->col($col + 4) . $row3)
                ->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()
                ->setARGB('FEE2E2');

            $endCol = $this->col($col + 4);

            $sheet->getStyle("{$endCol}{$row1}:{$endCol}{$lastRow}")
                ->getBorders()
                ->getRight()
                ->setBorderStyle(Border::BORDER_MEDIUM);

            $col += 5;
        }

        $sheet->getStyle("A{$row1}:{$lastCol}{$lastRow}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        $sheet->getStyle("A{$row1}:{$lastCol}{$lastRow}")
            ->getBorders()
            ->getOutline()
            ->setBorderStyle(Border::BORDER_MEDIUM);

        $sheet->getStyle("D{$row1}:D{$lastRow}")
            ->getBorders()
            ->getRight()
            ->setBorderStyle(Border::BORDER_MEDIUM);

        $sheet->getRowDimension($row1)->setRowHeight(20);
        $sheet->getRowDimension($row2)->setRowHeight(18);
        $sheet->getRowDimension($row3)->setRowHeight(18);
        $sheet->getRowDimension($row4)->setRowHeight(18);

        for ($r = $dataStartRow; $r <= $lastRow; $r++) {
            $sheet->getRowDimension($r)->setRowHeight(18);
        }

        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(12);
        $sheet->getColumnDimension('C')->setWidth(24);
        $sheet->getColumnDimension('D')->setWidth(8);

        for ($i = 5; $i <= $lastColIndex; $i++) {
            $sheet->getColumnDimension($this->col($i))->setWidth(5);
        }
    }

    private function renderTable($sheet, int $startRow, int $startDay, int $endDay): int
    {
        $daysInBlock = $endDay - $startDay + 1;
        $lastColIndex = 4 + ($daysInBlock * 5);
        $lastCol = $this->col($lastColIndex);

        $row1 = $startRow;
        $row2 = $startRow + 1;
        $row3 = $startRow + 2;
        $row4 = $startRow + 3;
        $dataStartRow = $startRow + 4;

        $sheet->mergeCells("A{$row1}:A{$row4}");
        $sheet->setCellValue("A{$row1}", 'No.');

        $sheet->mergeCells("B{$row1}:B{$row4}");
        $sheet->setCellValue("B{$row1}", 'No ID');

        $sheet->mergeCells("C{$row1}:C{$row4}");
        $sheet->setCellValue("C{$row1}", 'User');

        $sheet->mergeCells("D{$row1}:D{$row4}");
        $sheet->setCellValue("D{$row1}", 'Date.');

        $col = 5;
        for ($d = $startDay; $d <= $endDay; $d++) {
            $sheet->mergeCells($this->col($col) . $row1 . ':' . $this->col($col + 4) . $row1);
            $sheet->setCellValue($this->col($col) . $row1, $d);
            $col += 5;
        }

        $sheet->mergeCells("E{$row2}:{$lastCol}{$row2}");
        $sheet->setCellValue("E{$row2}", 'Judgment');

        $col = 5;
        for ($d = $startDay; $d <= $endDay; $d++) {
            $sheet->mergeCells($this->col($col) . $row3 . ':' . $this->col($col + 1) . $row3);
            $sheet->setCellValue($this->col($col) . $row3, 'WS');

            $sheet->mergeCells($this->col($col + 2) . $row3 . ':' . $this->col($col + 3) . $row3);
            $sheet->setCellValue($this->col($col + 2) . $row3, 'ES');

            $sheet->setCellValue($this->col($col + 4) . $row3, 'C');

            $col += 5;
        }

        $col = 5;
        for ($d = $startDay; $d <= $endDay; $d++) {
            $sheet->setCellValue($this->col($col++) . $row4, 'A-B');
            $sheet->setCellValue($this->col($col++) . $row4, 'B-C');
            $sheet->setCellValue($this->col($col++) . $row4, 'Right');
            $sheet->setCellValue($this->col($col++) . $row4, 'Left');
            $sheet->setCellValue($this->col($col++) . $row4, 'OK');
        }

        $row = $dataStartRow;
        foreach ($this->users as $i => $user) {
            $sheet->setCellValue("A{$row}", $i + 1);
            $sheet->setCellValue("B{$row}", $user->employee_code);
            $sheet->setCellValue("C{$row}", $user->name);
            $sheet->setCellValue("D{$row}", '');

            $col = 5;
            for ($d = $startDay; $d <= $endDay; $d++) {
                $key = $user->id . '_' . $d;
                $check = $this->checklists->get($key)?->first();

                $sheet->setCellValue($this->col($col++) . $row, $check?->wrist_ab_checked ? '✓' : '');
                $sheet->setCellValue($this->col($col++) . $row, $check?->wrist_bc_checked ? '✓' : '');
                $sheet->setCellValue($this->col($col++) . $row, $check?->shoes_right_checked ? '✓' : '');
                $sheet->setCellValue($this->col($col++) . $row, $check?->shoes_left_checked ? '✓' : '');
                $sheet->setCellValue($this->col($col++) . $row, $check?->cap_checked ? '✓' : '');
            }

            $row++;
        }

        $lastRow = max($row - 1, $dataStartRow);

        $this->applyTableStyles(
            $sheet,
            $row1,
            $row2,
            $row3,
            $row4,
            $dataStartRow,
            $lastRow,
            $startDay,
            $endDay
        );

        return $lastRow;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                $days = $this->days;

                $firstEnd = min(16, $days);

                $monthText = $this->startDate
                    ? Carbon::parse($this->startDate)->format('F')
                    : now()->format('F');

                $yearText = $this->startDate
                    ? Carbon::parse($this->startDate)->format('Y')
                    : now()->format('Y');

                $topLastColIndex = 4 + (min(16, $days) * 5);
                $topLastCol = $this->col($topLastColIndex);

                $sheet->mergeCells("B1:{$topLastCol}1");
                $sheet->setCellValue('B1', 'PT Contoh Manufaktur Indonesia');

                $sheet->mergeCells("A2:{$topLastCol}2");
                $sheet->setCellValue('A2', $this->title);

                $sheet->mergeCells("A3:{$topLastCol}3");
                $sheet->setCellValue('A3', "Month : {$monthText}        Year : {$yearText}");

                $sheet->setCellValue('A4', 'Standart :');
                $sheet->setCellValue('A5', 'Point A - B  ( OK / ✓ )');
                $sheet->setCellValue('A6', '*. Warna hijau ( Good ) ON');
                $sheet->setCellValue('A7', '*. Warna merah ( Low & High ) OFF');

                $sheet->setCellValue('H4', 'Point B - C  ( OK / ✓ )');
                $sheet->setCellValue('H5', '*. Warna hijau ( Good ) ON');
                $sheet->setCellValue('H6', '*. Warna merah ( Low ) ON');
                $sheet->setCellValue('H7', '*. Warna merah ( High ), hijau ( Good ) ON bergantian/bersamaan');

                $sheet->getStyle("A1:{$topLastCol}1000")
                    ->getFont()
                    ->setName('Calibri')
                    ->setSize(10);

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle("B1:{$topLastCol}1")->getFont()->setBold(true)->setSize(11);
                $sheet->getStyle("A2:{$topLastCol}2")->getFont()->setBold(true)->setSize(14)->setUnderline(true);

                $sheet->getStyle("B1:{$topLastCol}1")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A2:{$topLastCol}3")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $currentRow = 9;

                $lastRowTop = $this->renderTable($sheet, $currentRow, 1, $firstEnd);

                if ($days > 16) {
                    $secondStart = 17;
                    $secondEnd = $days;
                    $currentRow = $lastRowTop + 3;
                    $this->renderTable($sheet, $currentRow, $secondStart, $secondEnd);
                }

                $sheet->getSheetView()->setZoomScale(90);
                $sheet->getStyle("A1:{$topLastCol}200")->getAlignment()->setWrapText(false);
            },
        ];
    }
}