<?php

namespace App\Http\Controllers\Reports\TaxReports;

use App\Exports\Reports\TaxReports\QuarterlyAlphalistOfPayeesExport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\JournalEntry;
use App\Services\Reports\TaxReports\QuarterlyAlphalistOfPayeesPrefillService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class QuarterlyAlphalistOfPayeesController extends Controller
{
    public function index(Request $request, QuarterlyAlphalistOfPayeesPrefillService $prefill)
    {
        $this->authorize('viewAny', JournalEntry::class);

        $organization = auser()->organization ?? null;

        $postingStatus = $request->input('posting_status', 'Posted');
        if (! in_array($postingStatus, ['Posted', 'For Posting', 'All'], true)) {
            $postingStatus = 'Posted';
        }

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);
        $periods = $this->resolvePeriodsForYear($year, $asOfDate);

        $periodPrefills = [];
        foreach ($periods as $period) {
            $periodPrefills[] = $organization
                ? $prefill->build($organization->id, $period['from'], $period['to'], $postingStatus)
                : $this->emptyPrefill($period['from'], $period['to'], $postingStatus);
        }

        $currentPrefill = $periodPrefills[count($periodPrefills) - 1] ?? $this->emptyPrefill($periods[0]['from'], $periods[0]['to'], $postingStatus);
        $incompleteRows = collect($periodPrefills)
            ->flatMap(fn ($p) => $p['incomplete_rows'] ?? [])
            ->values()
            ->all();

        $breadcrumbs = [
            ['name' => 'Reports', 'link' => '#'],
            ['name' => 'Tax Report', 'link' => route('portal.tax-report')],
            ['name' => 'Quarterly Alphalist of Payees (QAP)'],
        ];

        return view('reports.tax-reports.quarterly-alphalist-of-payees', [
            'breadcrumbs' => $breadcrumbs,
            'periods' => $periods,
            'periodPrefills' => $periodPrefills,
            'qapRows' => $currentPrefill['qap_rows'] ?? [],
            'incompleteRows' => $incompleteRows,
            'incompleteCount' => count($incompleteRows),
            'asOfDate' => $asOfDate,
            'selectedYear' => $year,
            'postingStatus' => $postingStatus,
        ]);
    }

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255',
        ]);

        $this->authorize('viewAny', JournalEntry::class);

        $organization = auser()->organization ?? null;
        $postingStatus = $request->input('posting_status', 'Posted');
        if (! in_array($postingStatus, ['Posted', 'For Posting', 'All'], true)) {
            $postingStatus = 'Posted';
        }

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);

        ProcessExport::dispatch(
            new QuarterlyAlphalistOfPayeesExport($organization?->id, $asOfDate->toDateString(), $postingStatus, [
                'name' => (string) ($organization->name ?? ''),
            ]),
            $request->file_name,
            auser(),
            'local_public'
        )
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()->route('portal.tax-reports.quarterly-alphalist-of-payees', $request->except('file_name'))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    protected function resolveYear(Request $request): int
    {
        $year = (int) $request->input('year', now()->year);

        return $year >= 2000 && $year <= ((int) now()->year + 1) ? $year : (int) now()->year;
    }

    protected function resolveAsOfDate(Request $request, int $year): Carbon
    {
        if ($request->filled('as_of_date') && ! $request->filled('year')) {
            return Carbon::parse($request->input('as_of_date'))->startOfDay();
        }

        $endOfYear = Carbon::create($year, 12, 31)->startOfDay();

        return $year === (int) now()->year ? now()->startOfDay()->min($endOfYear) : $endOfYear;
    }

    protected function resolvePeriodsForYear(int $year, Carbon $asOfDate): array
    {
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
            'qap_rows' => [],
            'incomplete_rows' => [],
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
