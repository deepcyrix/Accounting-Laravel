<?php

namespace App\Exports\Reports\TaxReports;

use App\Exports\Reports\Concerns\MirrorsTemplateStyles;
use App\Services\Reports\TaxReports\SummaryAlphalistOfWithholdingTaxesPrefillService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SummaryAlphalistOfWithholdingTaxesExport implements FromView, WithEvents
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
        $prefill = app(SummaryAlphalistOfWithholdingTaxesPrefillService::class);

        $periodPrefills = [];
        foreach ($periods as $period) {
            $periodPrefills[] = $this->organizationId
                ? $prefill->build($this->organizationId, $period['from'], $period['to'], $this->postingStatus)
                : $this->emptyPrefill($period['from'], $period['to'], $this->postingStatus);
        }

        return view('exports.reports.tax-reports.summary-alphalist-of-withholding-taxes', [
            'periods' => $periods,
            'periodPrefills' => $periodPrefills,
            'asOfDate' => $asOfDate,
            'postingStatus' => $this->postingStatus,
            'organization' => $this->organization,
        ]);
    }

    protected function resolvePeriods(Carbon $asOfDate): array
    {
        $year = $asOfDate->year;
        $periods = [];

        foreach ([1, 2, 3, 4] as $quarter) {
            $start = Carbon::create($year, (($quarter - 1) * 3) + 1, 1)->startOfQuarter();
            $end = $start->copy()->endOfQuarter();

            $periods[] = [
                'label' => $this->formatPeriodLabel($start, $end),
                'from' => $start,
                'to' => $end,
            ];
        }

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
            'sawt_rows' => [],
            'totals' => [
                'total_amount' => 0.0,
                'total_withheld' => 0.0,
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
                    'A' => 15.5625,
                    'B' => 13.5625,
                    'C' => 13.5625,
                    'E' => 13.5625,
                    'F' => 13.5625,
                    'G' => 13.5625,
                    'H' => 13.5625,
                ]);

                $sheet->getColumnDimension('D')->setAutoSize(true);

                $this->fillTemplateRange($sheet, 'A5:H5', self::FILL_DARK);
                $this->alignTemplateRange($sheet, 'A5:H5', Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "A6:C{$highestRow}", Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "D6:D{$highestRow}", Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "E6:E{$highestRow}", Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "F6:F{$highestRow}", Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, "G6:G{$highestRow}", Alignment::HORIZONTAL_CENTER);
                $this->alignTemplateRange($sheet, "H6:H{$highestRow}", Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, 'A11', Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, "A{$highestRow}", Alignment::HORIZONTAL_RIGHT);
                $this->formatTemplateNumbers($sheet, "F5:H{$highestRow}", self::NUMBER_ACCOUNTING);
            },
        ];
    }
}
