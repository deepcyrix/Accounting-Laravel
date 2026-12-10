<?php

namespace App\Exports\Reports\TaxReports;

use App\Services\Reports\TaxReports\Form2550qPrefillService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Form2550qExport implements FromView, ShouldAutoSize, WithEvents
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
        $prefill = app(Form2550qPrefillService::class);
        $periods = $this->resolvePeriods($asOfDate);

        $periodPrefills = [];
        foreach ($periods as $period) {
            $periodPrefills[] = $this->organizationId
                ? $prefill->build($this->organizationId, $period['from'], $period['to'], $this->postingStatus)
                : $this->emptyPrefill($period['from'], $period['to'], $this->postingStatus);
        }

        return view('exports.reports.tax-reports.form-2550q', [
            'periods' => $periods,
            'periodPrefills' => $periodPrefills,
            'asOfDate' => $asOfDate,
            'postingStatus' => $this->postingStatus,
            'organization' => $this->organization,
        ]);
    }

    protected function resolvePeriods(Carbon $asOfDate): array
    {
        $currentQuarterStart = $asOfDate->copy()->startOfQuarter();
        $periods = [];

        for ($i = 3; $i >= 1; $i--) {
            $start = $currentQuarterStart->copy()->subQuarters($i)->startOfQuarter();
            $end = $start->copy()->endOfQuarter();
            $periods[] = [
                'label' => $this->formatPeriodLabel($start, $end),
                'from' => $start,
                'to' => $end,
            ];
        }

        $periods[] = [
            'label' => $this->formatPeriodLabel($currentQuarterStart, $asOfDate),
            'from' => $currentQuarterStart->copy(),
            'to' => $asOfDate->copy(),
        ];

        return $periods;
    }

    protected function formatPeriodLabel(Carbon $from, Carbon $to): string
    {
        return 'Quarter '.$from->quarter;
    }

    protected function emptyPrefill(?Carbon $from = null, ?Carbon $to = null, string $status = 'Posted'): array
    {
        return [
            'sales' => [
                'vatable_sales' => 0,
                'zero_rated_sales' => 0,
                'exempt_sales' => 0,
            ],
            'purchases' => [
                'domestic_purchases' => 0,
                'domestic_purchases_input_tax' => 0,
                'services_non_residents' => 0,
                'services_non_residents_input_tax' => 0,
                'importations' => 0,
                'importations_input_tax' => 0,
                'domestic_no_input' => 0,
                'vat_exempt_importations' => 0,
                'capital_goods_input_tax' => 0,
            ],
            'withheld' => 0,
            'meta' => [
                'from' => $from?->toDateString(),
                'to' => $to?->toDateString(),
                'entry_count' => 0,
                'status' => $status,
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                $sheet->getStyle("D1:G{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0.00;(#,##0.00);0.00');

                $darkRows = [];
                $subHeaderRows = [];
                $greyRows = [];

                for ($row = 1; $row <= $highestRow; $row++) {
                    $colA = trim((string) $sheet->getCell("A{$row}")->getValue());
                    $colB = trim((string) $sheet->getCell("B{$row}")->getValue());
                    $label = $colA.' '.$colB;

                    if (str_contains($label, 'Part I - Background Information')
                        || str_contains($label, 'Part II - Total Tax Payable')
                        || str_contains($label, 'Part IV - Details of VAT Computation')) {
                        $darkRows[] = $row;
                    }

                    if (str_contains($label, 'Sales & Output Tax')
                        || str_contains($label, 'Less: Allowable Input Tax')
                        || str_contains($label, 'Current Transactions - Purchases')
                        || str_contains($label, 'Current Transactions - Input Tax')
                        || str_contains($label, 'Less: Adjustment/Deductions from Input Tax')
                        || str_contains($label, 'Add: Penalties')) {
                        $subHeaderRows[] = $row;
                    }

                    $greyItems = ['15', '20', '21', '25', '26', '34A', '34B', '37', '43', '50A', '50B', '51', '57', '59', '60', '61'];
                    if (in_array($colA, $greyItems, true)) {
                        $greyRows[] = $row;
                    }
                }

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
