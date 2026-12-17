<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\SalesPurchaseSummary\PurchasesExport;
use App\Exports\Reports\SalesPurchaseSummary\SalesExport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Policies\PaymentListingReportPolicy;
use App\Policies\SalesSummaryReportPolicy;
use App\Services\Reports\SlsSlpReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SalesPurchaseSummaryReportController extends Controller
{
    public function sales(Request $request, SlsSlpReportService $reportService)
    {
        $this->authorize('view-any', SalesSummaryReportPolicy::class);

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);
        $postingStatus = $this->selectedPostingStatus($request);
        $organization = auser()->organization;
        $periods = $this->resolvePeriodsForYear($year, $asOfDate);

        $periodReports = [];
        foreach ($periods as $period) {
            $report = $reportService->partitionCompleteEntries(
                $reportService->sales($organization->id, $period['from'], $period['to'], $postingStatus)
            );
            $periodReports[] = [
                'label' => $period['label'],
                'from' => $period['from'],
                'to' => $period['to'],
                'rows' => $report['rows'],
                'incomplete_rows' => $report['incomplete_rows'],
                'incomplete_count' => $report['incomplete_count'],
            ];
        }

        $breadcrumbs = [
            ['name' => 'Reports', 'link' => '#'],
            ['name' => 'Tax Report', 'link' => route('portal.tax-report')],
            ['name' => 'Summary of Sales (SLS)'],
        ];

        return view('reports.tax-reports.summary-of-sales', [
            'periodReports' => $periodReports,
            'asOfDate' => $asOfDate,
            'selectedYear' => $year,
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'postingStatus' => $postingStatus,
        ]);
    }

    public function purchases(Request $request, SlsSlpReportService $reportService)
    {
        $this->authorize('view-any', PaymentListingReportPolicy::class);

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);
        $postingStatus = $this->selectedPostingStatus($request);
        $organization = auser()->organization;
        $periods = $this->resolvePeriodsForYear($year, $asOfDate);

        $periodReports = [];
        foreach ($periods as $period) {
            $report = $reportService->partitionCompleteEntries(
                $reportService->purchases($organization->id, $period['from'], $period['to'], $postingStatus)
            );
            $periodReports[] = [
                'label' => $period['label'],
                'from' => $period['from'],
                'to' => $period['to'],
                'rows' => $report['rows'],
                'incomplete_rows' => $report['incomplete_rows'],
                'incomplete_count' => $report['incomplete_count'],
            ];
        }

        $breadcrumbs = [
            ['name' => 'Reports', 'link' => '#'],
            ['name' => 'Tax Report', 'link' => route('portal.tax-report')],
            ['name' => 'Summary of Purchases (SLP)'],
        ];

        return view('reports.tax-reports.summary-of-purchases', [
            'periodReports' => $periodReports,
            'asOfDate' => $asOfDate,
            'selectedYear' => $year,
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'postingStatus' => $postingStatus,
        ]);
    }

    public function exportSales(Request $request, SlsSlpReportService $reportService)
    {
        $this->authorize('export', SalesSummaryReportPolicy::class);
        $validated = $request->validate(['file_name' => 'required|string|max:255']);

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);
        $postingStatus = $this->selectedPostingStatus($request);
        $organization = auser()->organization;
        $periods = $this->resolvePeriodsForYear($year, $asOfDate);

        $rows = collect();
        foreach ($periods as $period) {
            $rows = $rows->concat(
                $reportService->partitionCompleteEntries(
                    $reportService->sales($organization->id, $period['from'], $period['to'], $postingStatus)
                )['rows']
            );
        }

        $export = new SalesExport(
            $rows->values()->all(),
            ['name' => (string) ($organization->name ?? '')],
            $asOfDate->toDateString(),
            $postingStatus
        );

        ProcessExport::dispatch($export, $validated['file_name'], auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route('portal.tax-reports.summary-of-sales', ['year' => $year, 'posting_status' => $postingStatus])
            ->withInfo('Your export has begun and will be processed in the background.');
    }

    public function exportPurchases(Request $request, SlsSlpReportService $reportService)
    {
        $this->authorize('view-any', PaymentListingReportPolicy::class);
        $validated = $request->validate(['file_name' => 'required|string|max:255']);

        $year = $this->resolveYear($request);
        $asOfDate = $this->resolveAsOfDate($request, $year);
        $postingStatus = $this->selectedPostingStatus($request);
        $organization = auser()->organization;
        $periods = $this->resolvePeriodsForYear($year, $asOfDate);

        $rows = collect();
        foreach ($periods as $period) {
            $rows = $rows->concat(
                $reportService->partitionCompleteEntries(
                    $reportService->purchases($organization->id, $period['from'], $period['to'], $postingStatus)
                )['rows']
            );
        }

        $export = new PurchasesExport(
            $rows->values()->all(),
            ['name' => (string) ($organization->name ?? '')],
            $asOfDate->toDateString(),
            $postingStatus
        );

        ProcessExport::dispatch($export, $validated['file_name'], auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route('portal.tax-reports.summary-of-purchases', ['year' => $year, 'posting_status' => $postingStatus])
            ->withInfo('Your export has begun and will be processed in the background.');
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

    private function selectedPostingStatus(Request $request): string
    {
        $status = $request->input('posting_status', 'Posted');

        return in_array($status, ['Posted', 'For Posting', 'All'], true) ? $status : 'Posted';
    }
}
