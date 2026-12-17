<?php

namespace App\Exports\Reports\TaxReports;

use App\Exports\Reports\Concerns\MirrorsTemplateStyles;
use App\Services\Reports\TaxReports\Form1702qPrefillService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class Form1702qExport implements FromView, WithEvents
{
    use MirrorsTemplateStyles;

    public function __construct(
        public ?int $organizationId,
        public string $asOfDate,
        public string $postingStatus = 'Posted',
        public array $organization = [],
    ) {}

    public function view(): View
    {
        $asOfDate = Carbon::parse($this->asOfDate)->startOfDay();
        $year = $asOfDate->year;
        $prefill = app(Form1702qPrefillService::class);

        $quarters = [];
        $periodPrefills = [];

        for ($q = 1; $q <= 3; $q++) {
            $quarterStart = Carbon::create($year, 1, 1)->startOfDay()->addQuarters($q - 1)->startOfQuarter();
            $quarterEnd = $quarterStart->copy()->endOfQuarter();
            $ytdStart = $quarterStart->copy()->startOfYear();

            $quarters[] = [
                'label' => 'Q'.$q,
                'quarter' => $q,
                'from' => $quarterStart,
                'to' => $quarterEnd,
            ];

            $periodPrefills[] = $this->organizationId
                ? $prefill->build($this->organizationId, $ytdStart, $quarterEnd, $quarterStart, $quarterEnd, $this->postingStatus)
                : $this->emptyPrefill($quarterStart, $quarterEnd, $this->postingStatus);
        }

        return view('exports.reports.tax-reports.form-1702q', [
            'quarters' => $quarters,
            'periodPrefills' => $periodPrefills,
            'asOfDate' => $asOfDate,
            'postingStatus' => $this->postingStatus,
            'organization' => $this->organization,
        ]);
    }

    protected function emptyPrefill(?Carbon $from = null, ?Carbon $to = null, string $status = 'Posted'): array
    {
        return [
            'schedule2' => $this->emptyIncomeStatement(),
            'schedule2_q' => $this->emptyIncomeStatement(),
            'schedule3' => [
                'q1' => 0, 'q2' => 0, 'q3' => 0,
                'total_gross_income' => 0, 'mcit_rate' => 0.02, 'mcit' => 0,
            ],
            'schedule4' => [
                'prior_year_excess' => 0, 'prior_quarter_tax_paid' => 0,
                'prior_quarter_mcit_paid' => 0, 'prior_quarters_withheld' => 0,
                'this_quarter_withheld' => 0, 'tax_paid_amended' => 0,
                'other_a' => 0, 'other_b' => 0, 'total_credits' => 0,
            ],
            'derived' => [
                'tax_due_special' => 0, 'tax_due_regular' => 0,
                'aggregate_tax_due' => 0, 'total_credits' => 0,
            ],
            'meta' => [
                'from' => $from?->toDateString(),
                'to' => $to?->toDateString(),
                'entry_count' => 0,
                'ytd_entry_count' => 0,
                'status' => $status,
            ],
        ];
    }

    protected function emptyIncomeStatement(): array
    {
        return [
            'sales' => 0, 'cost' => 0, 'gross_income' => 0,
            'other_income' => 0, 'total_gross_income' => 0,
            'deductions' => 0, 'taxable_income' => 0,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();

                $this->setTemplateColumnWidths($sheet, [
                    'A' => 4.5625,
                    'B' => 4.5625,
                    'C' => 28.3828125,
                    'D' => 34.5625,
                    'E' => 13.5625,
                    'F' => 13.5625,
                    'G' => 13.5625,
                ]);

                foreach (['A5:G5', 'A14:G14', 'A29:G29'] as $range) {
                    $this->fillTemplateRange($sheet, $range, self::FILL_DARK);
                }

                foreach (['A22:G22', 'A30:G30', 'A44:G44', 'A51:G51', 'A58:G58'] as $range) {
                    $this->fillTemplateRange($sheet, $range, self::FILL_LIGHT);
                }

                $this->formatTemplateNumbers($sheet, "E1:G{$highestRow}", self::NUMBER_ACCOUNTING);

                $this->alignTemplateRange($sheet, "A6:A{$highestRow}", Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, 'B23:B26', Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, "B6:D{$highestRow}", Alignment::HORIZONTAL_LEFT);
                $this->alignTemplateRange($sheet, 'E14:G14', Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "E15:G{$highestRow}", Alignment::HORIZONTAL_RIGHT);

                foreach ([14, 22, 29, 30, 44, 51, 58] as $row) {
                    $this->alignTemplateRange($sheet, "A{$row}:G{$row}", Alignment::HORIZONTAL_LEFT);
                }

                $this->alignTemplateRange($sheet, 'E14:G14', Alignment::HORIZONTAL_CENTER);

                foreach ([6, 7, 8, 9, 10, 11, 12] as $row) {
                    $this->alignTemplateRange($sheet, "B{$row}:C{$row}", Alignment::HORIZONTAL_LEFT);
                    $this->alignTemplateRange($sheet, "D{$row}:G{$row}", Alignment::HORIZONTAL_LEFT);
                }
            },
        ];
    }
}
