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

        $month = $this->selectedMonth($request);
        $organization = auser()->organization;
        $report = $reportService->partitionCompleteEntries(
            $reportService->sales($organization->id, $month)
        );

        return view('reports.tax-reports.summary-of-sales', [
            'rows' => $report['rows'],
            'incompleteRows' => $report['incomplete_rows'],
            'incompleteCount' => $report['incomplete_count'],
            'month' => $month,
            'organization' => $organization,
        ]);
    }

    public function purchases(Request $request, SlsSlpReportService $reportService)
    {
        $this->authorize('view-any', PaymentListingReportPolicy::class);

        $month = $this->selectedMonth($request);
        $organization = auser()->organization;
        $report = $reportService->partitionCompleteEntries(
            $reportService->purchases($organization->id, $month)
        );

        return view('reports.tax-reports.summary-of-purchases', [
            'rows' => $report['rows'],
            'incompleteRows' => $report['incomplete_rows'],
            'incompleteCount' => $report['incomplete_count'],
            'month' => $month,
            'organization' => $organization,
        ]);
    }

    public function exportSales(Request $request, SlsSlpReportService $reportService)
    {
        $this->authorize('export', SalesSummaryReportPolicy::class);
        $validated = $request->validate(['file_name' => 'required|string|max:255']);

        $month = $this->selectedMonth($request);
        $organization = auser()->organization;
        $rows = $reportService->partitionCompleteEntries(
            $reportService->sales($organization->id, $month)
        )['rows'];
        $export = new SalesExport(
            $rows->all()
        );

        ProcessExport::dispatch($export, $validated['file_name'], auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route('portal.tax-reports.summary-of-sales', ['month' => $month->format('Y-m')])
            ->with('info', 'Your export has begun and will be processed in the background.');
    }

    public function exportPurchases(Request $request, SlsSlpReportService $reportService)
    {
        $this->authorize('view-any', PaymentListingReportPolicy::class);
        $validated = $request->validate(['file_name' => 'required|string|max:255']);

        $month = $this->selectedMonth($request);
        $organization = auser()->organization;
        $rows = $reportService->partitionCompleteEntries(
            $reportService->purchases($organization->id, $month)
        )['rows'];
        $export = new PurchasesExport(
            $rows->all()
        );

        ProcessExport::dispatch($export, $validated['file_name'], auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route('portal.tax-reports.summary-of-purchases', ['month' => $month->format('Y-m')])
            ->with('info', 'Your export has begun and will be processed in the background.');
    }

    private function selectedMonth(Request $request): Carbon
    {
        $request->merge([
            'month' => $request->input('month', now()->format('Y-m')),
        ]);
        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
        ]);

        return Carbon::createFromFormat('!Y-m', $validated['month']);
    }
}
