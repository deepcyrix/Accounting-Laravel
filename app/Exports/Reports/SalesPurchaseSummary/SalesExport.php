<?php

namespace App\Exports\Reports\SalesPurchaseSummary;

use App\Exports\Reports\Concerns\MirrorsTemplateStyles;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SalesExport implements FromView, WithEvents, WithTitle
{
    use MirrorsTemplateStyles;

    public function __construct(
        private array $rows,
        public array $organization = [],
        public string $asOfDate = '',
        public string $postingStatus = 'Posted',
    ) {}

    public function view(): View
    {
        $asOfDate = $this->asOfDate !== '' ? Carbon::parse($this->asOfDate)->startOfDay() : now()->startOfDay();

        return view('exports.reports.sales-purchase-summary.summary-of-sales', [
            'rows' => $this->rows,
            'organization' => $this->organization,
            'dateRange' => $asOfDate->copy()->startOfYear()->format('M j, Y').' - '.$asOfDate->format('M j, Y'),
            'postingStatus' => $this->postingStatus,
            'asOfDate' => $asOfDate,
        ]);
    }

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

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();

                $this->setTemplateColumnWidths($sheet, [
                    'A' => 13.5625,
                    'B' => 13.5625,
                    'C' => 13.5625,
                    'D' => 13.5625,
                    'E' => 13.5625,
                    'F' => 13.5625,
                    'G' => 13.5625,
                    'H' => 13.5625,
                    'I' => 19.5625,
                    'J' => 13.5625,
                    'K' => 13.5625,
                    'L' => 13.5625,
                    'M' => 13.5625,
                    'N' => 13.5625,
                ]);

                foreach (['D', 'E', 'F', 'G', 'H'] as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }

                $this->fillTemplateRange($sheet, 'A5:N5', self::FILL_DARK);
                $this->alignTemplateRange($sheet, 'A5:N5', Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "A6:G{$highestRow}", Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "H6:H{$highestRow}", Alignment::HORIZONTAL_LEFT);
                $this->alignTemplateRange($sheet, "I6:N{$highestRow}", Alignment::HORIZONTAL_RIGHT);
                $this->formatTemplateNumbers($sheet, "I5:M{$highestRow}", self::NUMBER_SIGNED);
            },
        ];
    }
}
