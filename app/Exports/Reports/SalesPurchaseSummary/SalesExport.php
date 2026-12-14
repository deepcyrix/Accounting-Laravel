<?php

namespace App\Exports\Reports\SalesPurchaseSummary;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class SalesExport implements FromArray, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithTitle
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
            'Company Name',
            'Last Name',
            'First Name',
            'Middle Name',
            'Address',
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
            'I' => '#,##0.00;-#,##0.00;0',
            'J' => '#,##0.00;-#,##0.00;0',
            'K' => '#,##0.00;-#,##0.00;0',
            'L' => '#,##0.00;-#,##0.00;0',
            'M' => '#,##0.00;-#,##0.00;0',
        ];
    }

    public function title(): string
    {
        return 'SLS';
    }
}
