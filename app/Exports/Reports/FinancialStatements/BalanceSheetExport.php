<?php

namespace App\Exports\Reports\FinancialStatements;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class BalanceSheetExport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public function __construct(private array $reportData) {}

    public function title(): string
    {
        return 'Balance Sheet';
    }

    public function view(): View
    {
        return view('exports.reports.financial-statements.balance-sheet-excel', [
            ...$this->reportData,
            'excelExport' => true,
        ]);
    }

    public function columnFormats(): array
    {
        $formats = [];

        for ($column = 3; $column <= count($this->reportData['comparisonPeriods']) + 2; $column++) {
            $formats[Coordinate::stringFromColumnIndex($column)] = '#,##0.00;(#,##0.00)';
        }

        return $formats;
    }
}
