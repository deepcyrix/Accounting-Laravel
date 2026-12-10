<?php

namespace App\Exports\Reports\TaxReports;

use App\Services\Reports\TaxReports\QapPrefillService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class QapExport implements FromView, ShouldAutoSize
{
    public function __construct(
        public ?int $organizationId,
        public string $asOfDate,
        public string $postingStatus = 'Posted',
    ) {}

    public function view(): View
    {
        $asOfDate = Carbon::parse($this->asOfDate)->startOfDay();
        $periods = $this->resolvePeriods($asOfDate);
        $prefill = app(QapPrefillService::class);

        $periodPrefills = [];
        foreach ($periods as $period) {
            $periodPrefills[] = $this->organizationId
                ? $prefill->build($this->organizationId, $period['from'], $period['to'], $this->postingStatus)
                : $this->emptyPrefill($period['from'], $period['to'], $this->postingStatus);
        }

        return view('exports.reports.tax-reports.qap', [
            'periods' => $periods,
            'periodPrefills' => $periodPrefills,
            'asOfDate' => $asOfDate,
            'postingStatus' => $this->postingStatus,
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
}
