<?php

namespace App\Exports\Reports\TaxReports;

use App\Exports\Reports\Concerns\MirrorsTemplateStyles;
use App\Services\Reports\TaxReports\Form2550qPrefillService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class Form2550qExport implements FromView, WithEvents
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
        return 'Q'.$from->quarter;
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

                $this->setTemplateColumnWidths($sheet, [
                    'A' => 4.5625,
                    'B' => 4.5625,
                    'C' => 26.6875,
                    'D' => 40.5625,
                    'E' => 13.5625,
                    'F' => 13.5625,
                    'G' => 13.5625,
                    'H' => 13.5625,
                ]);

                $this->fillTemplateRange($sheet, 'A5:H5', self::FILL_DARK);
                $this->fillTemplateRange($sheet, 'A13:D13', self::FILL_DARK);
                $this->fillTemplateRange($sheet, 'E13:H13', self::FILL_DARK);
                $this->fillTemplateRange($sheet, 'A29:H29', self::FILL_DARK);
                $this->fillTemplateRange($sheet, 'A15:H15', self::FILL_LIGHT);
                $this->fillTemplateRange($sheet, 'A22:H22', self::FILL_LIGHT);
                $this->fillTemplateRange($sheet, 'A30:H30', self::FILL_LIGHT);
                $this->fillTemplateRange($sheet, 'A40:H40', self::FILL_LIGHT);
                $this->fillTemplateRange($sheet, 'A47:H47', self::FILL_LIGHT);
                $this->fillTemplateRange($sheet, 'A55:H55', self::FILL_LIGHT);
                $this->fillTemplateRange($sheet, 'A62:H62', self::FILL_LIGHT);

                $this->formatTemplateNumbers($sheet, "E13:H{$highestRow}", self::NUMBER_ACCOUNTING);

                $this->alignTemplateRange($sheet, 'A6:A11', Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, 'A14:A72', Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, 'B6:D72', Alignment::HORIZONTAL_LEFT);
                $this->alignTemplateRange($sheet, 'E14:H72', Alignment::HORIZONTAL_RIGHT);
                $this->alignTemplateRange($sheet, 'E13:H13', Alignment::HORIZONTAL_CENTER);

                foreach ([15, 22, 29, 30, 40, 47, 55, 62] as $row) {
                    $this->alignTemplateRange($sheet, "A{$row}:H{$row}", Alignment::HORIZONTAL_LEFT);
                }

                $this->alignTemplateRange($sheet, 'B23:B26', Alignment::HORIZONTAL_RIGHT);
            },
        ];
    }
}
