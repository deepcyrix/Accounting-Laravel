<?php

namespace App\Exports\Reports\SalesPurchaseSummary;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PurchasesExport implements FromArray, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithTitle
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
            $row['total_purchase'],
            $row['gross_taxable_purchase'],
            $row['exempt_purchase'],
            $row['zero_rated_purchase'],
            $row['purchase_of_service'],
            $row['purchase_of_capital_goods'],
            $row['purchase_of_other_capital_goods'],
            $row['input_tax'],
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
            'Total Purchase (net of VAT)',
            'Gross Taxable Purchase',
            'Exempt Purchase',
            'Zero Rated Purchase',
            'Purchase of Service',
            'Purchase of Capital Goods',
            'Purchase of Other than Capital Goods',
            'Input Tax',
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
            'L' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'M' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'N' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }

    public function title(): string
    {
        return 'SLP';
    }
}
