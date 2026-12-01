<?php

namespace App\Http\Controllers\Reports\TaxReports;

use App\Http\Controllers\Controller;
use App\Models\Core\JournalEntry;
use App\Services\Reports\TaxReports\Form2550qPrefillService as Form2550qQueryService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class Form2550qController extends Controller
{
    public function index(Request $request, Form2550qQueryService $prefill)
    {
        $this->authorize('viewAny', JournalEntry::class);

        $organization = auser()->organization ?? null;

        $postingStatus = $request->input('posting_status', 'Posted');
        if (! in_array($postingStatus, ['Posted', 'For Posting'], true)) {
            $postingStatus = 'Posted';
        }

        $asOfDate = $request->filled('as_of_date')
            ? Carbon::parse($request->input('as_of_date'))->startOfDay()
            : Carbon::now()->startOfDay();

        $periods = $this->resolvePeriods($asOfDate);

        $periodPrefills = [];
        foreach ($periods as $period) {
            $periodPrefills[] = $organization
                ? $prefill->build($organization->id, $period['from'], $period['to'], $postingStatus)
                : $this->emptyPrefill($period['from'], $period['to'], $postingStatus);
        }

        $breadcrumbs = [
            ['name' => 'Reports', 'link' => '#'],
            ['name' => 'Tax Report', 'link' => route('portal.tax-report')],
            ['name' => 'Form 2550Q'],
        ];

        return view('reports.tax-reports.form-2550q', [
            'breadcrumbs' => $breadcrumbs,
            'prefilled' => $periodPrefills[0] ?? $this->emptyPrefill($periods[0]['from'], $periods[0]['to'], $postingStatus),
            'periodPrefills' => $periodPrefills,
            'periods' => $periods,
            'asOfDate' => $asOfDate,
            'from' => $periods[0]['from'],
            'to' => $periods[0]['to'],
            'postingStatus' => $postingStatus,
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
}
