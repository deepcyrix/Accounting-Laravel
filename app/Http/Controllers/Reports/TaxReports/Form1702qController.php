<?php

namespace App\Http\Controllers\Reports\TaxReports;

use App\Http\Controllers\Controller;
use App\Models\Core\JournalEntry;
use App\Services\Reports\TaxReports\Form1702qPrefillService as Form1702qQueryService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class Form1702qController extends Controller
{
    public function index(Request $request, Form1702qQueryService $prefill)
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
            $quarterTo = $period['to']->copy();
            $ytdTo = ($period['ytd_to'] ?? $period['to'])->copy();
            $ytdFrom = ($period['ytd_from'] ?? $period['from']->copy()->startOfYear())->copy();

            $periodPrefills[] = $organization
                ? $prefill->build(
                    $organization->id,
                    $ytdFrom,
                    $ytdTo,
                    $period['from'],
                    $quarterTo,
                    $postingStatus
                )
                : $this->emptyPrefill($period['from'], $quarterTo, $postingStatus);
        }

        $breadcrumbs = [
            ['name' => 'Reports', 'link' => '#'],
            ['name' => 'Tax Report', 'link' => route('portal.tax-report')],
            ['name' => 'Form 1702Q'],
        ];

        return view('reports.tax-reports.form-1702q', [
            'breadcrumbs' => $breadcrumbs,
            'prefilled' => $periodPrefills[0] ?? $this->emptyPrefill($periods[0]['from'], $periods[0]['to'], $postingStatus),
            'periodPrefills' => $periodPrefills,
            'periods' => $periods,
            'asOfDate' => $asOfDate,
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
                'ytd_from' => $start->copy()->startOfYear(),
                'ytd_to' => $end,
            ];
        }

        $periods[] = [
            'label' => $this->formatPeriodLabel($currentQuarterStart, $asOfDate),
            'from' => $currentQuarterStart->copy(),
            'to' => $asOfDate->copy(),
            'ytd_from' => $asOfDate->copy()->startOfYear(),
            'ytd_to' => $asOfDate->copy(),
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
            'schedule1' => $this->emptyIncomeStatement(),
            'schedule1_q' => $this->emptyIncomeStatement(),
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
}
