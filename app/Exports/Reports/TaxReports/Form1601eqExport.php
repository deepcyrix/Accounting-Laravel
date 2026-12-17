<?php

namespace App\Exports\Reports\TaxReports;

use App\Exports\Reports\Concerns\MirrorsTemplateStyles;
use App\Services\Reports\TaxReports\Form1601eqPrefillService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class Form1601eqExport implements FromView, WithEvents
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
        return 'Q'.$from->quarter;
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

                $this->setTemplateColumnWidths($sheet, [
                    'A' => 4.5625,
                    'B' => 4.5625,
                    'C' => 55.5625,
                    'E' => 8.5625,
                    'F' => 13.5625,
                    'G' => 13.5625,
                    'H' => 13.5625,
                    'I' => 13.5625,
                    'J' => 13.5625,
                    'K' => 13.5625,
                    'L' => 13.5625,
                    'M' => 13.5625,
                ]);

                $sheet->getColumnDimension('D')->setAutoSize(true);

                $this->fillTemplateRange($sheet, 'A5:M5', self::FILL_DARK);
                $this->fillTemplateRange($sheet, 'A14:M14', self::FILL_DARK);
                $this->fillTemplateRange($sheet, 'A24:M24', self::FILL_LIGHT);
                $this->fillTemplateRange($sheet, 'A32:M32', self::FILL_LIGHT);

                $this->formatTemplateNumbers($sheet, 'D1:D12', self::NUMBER_ACCOUNTING);
                $this->formatTemplateNumbers($sheet, "F17:{$highestColumn}{$highestRow}", self::NUMBER_ACCOUNTING);

                $this->alignTemplateRange($sheet, 'A6:A12', Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, "A17:A{$highestRow}", Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, 'B6:C12', Alignment::HORIZONTAL_LEFT);
                $this->alignTemplateRange($sheet, 'B15:E23', Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "F15:{$highestColumn}16", Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "F17:{$highestColumn}{$highestRow}", Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, 'B23', Alignment::HORIZONTAL_LEFT);
                $this->alignTemplateRange($sheet, 'A24', Alignment::HORIZONTAL_LEFT);
                $this->alignTemplateRange($sheet, 'A32', Alignment::HORIZONTAL_LEFT);
            },
        ];
    }
}
