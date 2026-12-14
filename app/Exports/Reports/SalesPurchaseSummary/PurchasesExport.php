<?php

namespace App\Exports\Reports\SalesPurchaseSummary;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class PurchasesExport implements FromArray, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithTitle
{
    public function __construct(private array $rows) {}

    public function array(): array
    {
        return array_map(fn (array $row): array => [
            $row['taxable_month'],
            $row['sequence_no'],
            $row['tin'],
            $row['company_name'],
            $row['last_name'],
            $row['first_name'],
            $row['middle_name'],
            $row['address'],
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
            'Company Name',
            'Last Name',
            'First Name',
            'Middle Name',
            'Address',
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
            'I' => '#,##0.00;-#,##0.00;0',
            'J' => '#,##0.00;-#,##0.00;0',
            'K' => '#,##0.00;-#,##0.00;0',
            'L' => '#,##0.00;-#,##0.00;0',
            'M' => '#,##0.00;-#,##0.00;0',
            'N' => '#,##0.00;-#,##0.00;0',
            'O' => '#,##0.00;-#,##0.00;0',
            'P' => '#,##0.00;-#,##0.00;0',
        ];
    }

    public function title(): string
    {
        return 'SLP';
    }
}
