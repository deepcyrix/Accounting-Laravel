<?php

namespace App\Exports\Reports\SalesPurchaseSummary;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class SalesExport implements FromArray, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithTitle
{
    public function __construct(private array $rows) {}

    public function array(): array
    {
        return array_map(fn (array $row): array => [
            $row['taxable_month'],
            $row['sequence_no'],
            $row['tin'],
            $row['entry'],
            $row['street_brgy'],
            $row['city_municipality'],
            $row['gross_sales'],
            $row['taxable_sales'],
            $row['exempt_sales'],
            $row['zero_rated_sales'],
            $row['output_tax'],
            $row['tax_rate'],
        ], $this->rows);
    }

    public function headings(): array
    {
        return [
            'Taxable Month',
            'Sequence No',
            'TIN',
            'Entry',
            'Street/Brgy',
            'City/Municipality',
            'Gross Sales (net of VAT)',
            'Taxable Sales',
            'Exempt Sales',
            'Zero Rated',
            'Output Tax',
            'Tax Rate',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'H' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }

    public function title(): string
    {
        return 'SLS';
    }
}
