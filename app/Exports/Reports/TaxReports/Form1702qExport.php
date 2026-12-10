<?php

namespace App\Exports\Reports\TaxReports;

use App\Services\Reports\TaxReports\Form1702qPrefillService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Form1702qExport implements FromView, ShouldAutoSize, WithEvents
{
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

        $annualStart = Carbon::create($year, 1, 1)->startOfYear();
        $annualEnd = $asOfDate->copy();
        $quarters[] = [
            'label' => 'As of '.$annualEnd->format('M j, Y'),
            'quarter' => null,
            'from' => $annualStart,
            'to' => $annualEnd,
        ];
        $periodPrefills[] = $this->organizationId
            ? $prefill->build($this->organizationId, $annualStart, $annualEnd, $annualStart, $annualEnd, $this->postingStatus)
            : $this->emptyPrefill($annualStart, $annualEnd, $this->postingStatus);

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
                $highestColumn = $sheet->getHighestColumn();

                $sheet->getStyle("E1:H{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00;(#,##0.00);0.00');

                $darkRows = [];
                $subHeaderRows = [];
                $greyRows = [];

                $partIVRow = null;
                $inSchedule1 = false;
                $inSchedule2 = false;
                $inSchedule3 = false;
                for ($row = 1; $row <= $highestRow; $row++) {
                    $colA = trim((string) $sheet->getCell("A{$row}")->getValue());
                    $colB = trim((string) $sheet->getCell("B{$row}")->getValue());
                    $label = $colA.' '.$colB;

                    if (str_contains($label, 'Part IV - Schedules')) {
                        $partIVRow = $row;
                    }

                    if (str_contains($label, 'Schedule 2 Declaration This Quarter')) {
                        $inSchedule1 = false;
                        $inSchedule2 = true;
                        $inSchedule3 = false;
                    } elseif (str_contains($label, 'Schedule 3 - Computation of Minimum Corporate Income')) {
                        $inSchedule1 = false;
                        $inSchedule2 = false;
                        $inSchedule3 = true;
                    } elseif (str_contains($label, 'Schedule 4 - Tax Credits/Payments')) {
                        $inSchedule1 = false;
                        $inSchedule2 = false;
                        $inSchedule3 = false;
                    }

                    // Level 1 (darkest): part headers
                    if (str_contains($label, 'Part I - Background Information')
                        || str_contains($label, 'PART II-Total Tax Payable')
                        || str_contains($label, 'Part IV - Schedules')) {
                        $darkRows[] = $row;
                    }

                    // Level 2 (medium): schedule subheaders
                    if (str_contains($label, 'Schedule 2 Declaration This Quarter')
                        || str_contains($label, 'Schedule 3 - Computation of Minimum Corporate Income')
                        || str_contains($label, 'Schedule 4 - Tax Credits/Payments')) {
                        $subHeaderRows[] = $row;
                    }

                    // Level 3 (light): total rows
                    $greyItems = ['14', '16', '17', '18', '19', '20'];
                    if (in_array($colA, $greyItems, true) && ($partIVRow === null || $row < $partIVRow)) {
                        $greyRows[] = $row;
                    }

                    if (in_array($colA, ['25', '26'], true) && str_contains($label, 'TOTAL AMOUNT PAYABLE')) {
                        $greyRows[] = $row;
                    }

                    if (in_array($colA, ['11', '12', '13'], true)
                        && (str_contains($label, 'Income Tax Due') || str_contains($label, 'Net Income Tax Due') || str_contains($label, 'Minimum Corporate Income Tax'))) {
                        $greyRows[] = $row;
                    }

                    if ($colA === '4' && str_contains($label, 'Total Gross Income (Sum of Items 1 to 3)')) {
                        $greyRows[] = $row;
                    }

                    if ($colA === '6' && str_contains($label, 'Minimum Corporate Income Tax (To Schedule 2 Item 12)')) {
                        $greyRows[] = $row;
                    }

                    if ($colA === '7' && str_contains($label, 'Total Tax Credits/Payments (Sum of Items 1 to 6b)')) {
                        $greyRows[] = $row;
                    }

                    // Level 3: Schedule 2 key totals
                    if ($inSchedule2 && $colA === '5' && str_contains($label, 'Total Gross Income (Sum of Items 3 and 4)')) {
                        $greyRows[] = $row;
                    }
                }

                // Level 1 (darkest): part headers
                foreach ($darkRows as $row) {
                    $range = "A{$row}:{$highestColumn}{$row}";
                    $sheet->getStyle($range)->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['argb' => 'FF2471A3'],
                        ],
                        'font' => [
                            'bold' => true,
                            'color' => ['argb' => 'FFFFFFFF'],
                        ],
                    ]);
                }

                // Level 2 (medium): schedule subheaders
                foreach (array_unique($subHeaderRows) as $row) {
                    if (in_array($row, $darkRows, true)) {
                        continue;
                    }
                    $range = "A{$row}:{$highestColumn}{$row}";
                    $sheet->getStyle($range)->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['argb' => 'FF5499C7'],
                        ],
                        'font' => [
                            'bold' => true,
                            'color' => ['argb' => 'FFFFFFFF'],
                        ],
                    ]);
                }

                // Level 3 (light): total rows
                foreach (array_unique($greyRows) as $row) {
                    if (in_array($row, $darkRows, true) || in_array($row, $subHeaderRows, true)) {
                        continue;
                    }
                    $range = "A{$row}:{$highestColumn}{$row}";
                    $sheet->getStyle($range)->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['argb' => 'FFD4E6F1'],
                        ],
                    ]);
                }
            },
        ];
    }
}
