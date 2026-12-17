<?php

namespace App\Exports\Reports\TaxReports;

use App\Exports\Reports\Concerns\MirrorsTemplateStyles;
use App\Services\Reports\TaxReports\QuarterlyAlphalistOfPayeesPrefillService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class QuarterlyAlphalistOfPayeesExport implements FromView, WithEvents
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
        $periods = $this->resolvePeriods($asOfDate);
        $prefill = app(QuarterlyAlphalistOfPayeesPrefillService::class);

        $periodPrefills = [];
        foreach ($periods as $period) {
            $periodPrefills[] = $this->organizationId
                ? $prefill->build($this->organizationId, $period['from'], $period['to'], $this->postingStatus)
                : $this->emptyPrefill($period['from'], $period['to'], $this->postingStatus);
        }

        return view('exports.reports.tax-reports.quarterly-alphalist-of-payees', [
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
        $quarter = '(Q'.$from->quarter.') ';

        if ($from->isSameDay($from->copy()->startOfQuarter()) && $to->isSameDay($from->copy()->endOfQuarter())) {
            return $quarter.$from->format('M').'-'.$to->format('M').' '.$from->format('Y');
        }

        return $quarter.$from->format('M j').'-'.$to->format('M j, Y');
    }

    protected function emptyPrefill(?Carbon $from = null, ?Carbon $to = null, string $status = 'Posted'): array
    {
        return [
            'qap_rows' => [],
            'totals' => [
                'total_tax_base' => 0.0,
                'total_tax_withheld' => 0.0,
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

                $this->setTemplateColumnWidths($sheet, [
                    'A' => 13.5625,
                    'B' => 13.5625,
                    'C' => 13.5625,
                    'D' => 13.5625,
                    'E' => 13.5625,
                    'F' => 13.5625,
                    'G' => 13.5625,
                    'H' => 13.5625,
                    'I' => 15.5625,
                    'J' => 13.5625,
                    'K' => 15.5625,
                ]);

                foreach (['C', 'E', 'F', 'G', 'H'] as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }

                $this->fillTemplateRange($sheet, 'A5:K5', self::FILL_DARK);
                $this->alignTemplateRange($sheet, 'A5:K5', Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "A6:B{$highestRow}", Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "C6:C{$highestRow}", Alignment::HORIZONTAL_LEFT);
                $this->alignTemplateRange($sheet, "D6:H{$highestRow}", Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "I6:I{$highestRow}", Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, "J6:J{$highestRow}", Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "K6:K{$highestRow}", Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, "A{$highestRow}", Alignment::HORIZONTAL_RIGHT);
                $this->formatTemplateNumbers($sheet, "I5:K{$highestRow}", self::NUMBER_ACCOUNTING);
            },
        ];
    }
}
