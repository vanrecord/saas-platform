<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class PayrollReportExport implements FromArray, WithColumnWidths, WithEvents, WithStrictNullComparison, WithTitle
{
    public function __construct(private array $report)
    {
    }

    public function title(): string
    {
        return 'Payroll';
    }

    public function array(): array
    {
        $data = [
            ['Report staff ' . $this->report['period']],
            ['Name', 'Salary', 'Bonus', 'Overtime', 'Deduction', 'Commission', 'Patient', 'Total'],
        ];

        foreach ($this->report['rows'] as $row) {
            $data[] = [
                $row['name'],
                $row['salary'],
                $row['bonus'] ?: null,
                $row['overtime'] ?: null,
                $row['deduction'] ?: null,
                $row['commission'],
                $row['patient'] ?: null,
                $row['total'],
            ];
        }

        $data[] = ['Total Commission $', null, null, null, null, null, $this->report['totalCommission']];
        $data[] = ['Total $', null, null, null, null, null, $this->report['total']];

        return $data;
    }

    public function columnWidths(): array
    {
        return ['A' => 24, 'B' => 12, 'C' => 11, 'D' => 12, 'E' => 13, 'F' => 14, 'G' => 14, 'H' => 12];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $last = $sheet->getHighestRow();

                $sheet->mergeCells('A1:H1');
                $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
                $sheet->getStyle('A1:H2')->getFont()->setBold(true)->setSize(12);

                // Keep names as text, so a name starting with "=" is never run as a formula
                foreach ($this->report['rows'] as $i => $row) {
                    $sheet->setCellValueExplicit('A' . ($i + 3), $row['name'], DataType::TYPE_STRING);
                }

                foreach ([$last - 1, $last] as $line) {
                    $sheet->mergeCells("A{$line}:F{$line}");
                    $sheet->getStyle("A{$line}")->getFont()->setBold(true);
                    $sheet->getStyle("A{$line}")->getAlignment()->setHorizontal('right');
                }

                $sheet->getStyle("A1:H{$last}")->getBorders()->getAllBorders()->setBorderStyle('thin');
            },
        ];
    }
}
