<?php

namespace App\Exports\Reports\TaxReports;

use App\Services\Reports\TaxReports\Form1601eqPrefillService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Form1601eqExport implements FromView, ShouldAutoSize, WithEvents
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
        $prefill = app(Form1601eqPrefillService::class);
        $periods = $this->resolvePeriods($asOfDate);

        $periodPrefills = [];
        foreach ($periods as $period) {
            $periodPrefills[] = $this->organizationId
                ? $prefill->build($this->organizationId, $period['from'], $period['to'], $this->postingStatus)
                : $this->emptyPrefill($period['from'], $period['to'], $this->postingStatus);
        }

        return view('exports.reports.tax-reports.form-1601eq', [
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
            'atc_rows' => [],
            'totals' => [
                'total_taxes_withheld' => 0.0,
                'remittance_1st_month' => 0.0,
                'remittance_2nd_month' => 0.0,
                'remittance_3rd_month' => 0.0,
                'tax_remitted_previously' => 0.0,
                'over_remittance_previous_quarter' => 0.0,
                'other_payments_made' => 0.0,
                'total_remittances_made' => 0.0,
                'tax_still_due' => 0.0,
                'surcharge' => 0.0,
                'interest' => 0.0,
                'compromise' => 0.0,
                'total_penalties' => 0.0,
                'total_amount_still_due' => 0.0,
            ],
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

                $sheet->getStyle("D1:{$highestColumn}{$highestRow}")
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
                        || str_contains($label, 'Part II - Computation of Tax')) {
                        $darkRows[] = $row;
                    }

                    if (str_contains($label, 'Less: Remittances Made')
                        || str_contains($label, 'Add: Penalties')) {
                        $subHeaderRows[] = $row;
                    }

                    $greyItems = ['19', '24', '25', '29', '30'];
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
