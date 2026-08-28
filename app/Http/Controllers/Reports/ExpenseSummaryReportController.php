<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\ExpenseSummary\ByCategory\CategorySheets;
use App\Exports\Reports\ExpenseSummary\ByPeriod;
use App\Exports\Reports\ExpenseSummary\ByVendor;
use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\ExpenseSummaryFormRequest;
use App\Jobs\ProcessExport;
use App\Models\Outflows\PaymentRequest;
use App\Models\Reports\CustomReport;
use App\Services\Reports\ExpenseSummaryReport\PeriodService;
use App\Services\Reports\ExpenseSummaryReport\PrepareDataService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseSummaryReportController extends Controller
{

    /**
     * This Report gets the Payment Request ACTUAL expenses meaning officially released and authorized
     */

    public function prepareByPeriod(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Expense Summary Report for '.$organization->name],
        ];
        $type = 'by-period';
        $request->merge(['type' => $type]);

        $service = new PeriodService(
            startYear: $request->input('start_year'),
            range: $request->input('range', 5),
            startMonth: $request->input('start_month', 1),
            endMonth: $request->input('end_month', 12),
        );

        $periods = $service->getPeriodData();

        [$startDate, $endDate] = $service->getDateRange();

        $perPeriodService = new PrepareDataService();
        $totals = $perPeriodService->calculatePerPeriod($organization->id);

        $sort = $request->input('sort');
        $direction = $request->input('direction', 'asc');
        $periods['months'] = $perPeriodService->sortMonths($periods['months'], $totals['groupedValues'], $sort, $direction);


        return array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'periods' => $periods
        ], $totals);
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', \App\Policies\ExpenseSummaryReportPolicy::class);
        $data = $this->prepareByPeriod($request, false);

        return view('reports.expense-summary-report.index',$data);
    }


    public function prepareByVendorData(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Expense Summary Report for '.$organization->name],
        ];
        $type = 'by-vendor';
        $request->merge(['type' => $type]);

        $service = new PeriodService(
            startYear: $request->input('start_year'),
            range: $request->input('range', 5),
            startMonth: $request->input('start_month', 1),
            endMonth: $request->input('end_month', 12),
        );

        $periods = $service->getPeriodData();

        [$startDate, $endDate] = $service->getDateRange();

        $perVendorService = new PrepareDataService();
        $totals = $perVendorService->calculatePerVendor(
            $organization->id,
            $isPaginated,
            $startDate,
            $request->input('sort', $periods['years']->first()),
            $request->input('direction', 'desc'),
        );


        return array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'periods' => $periods
        ], $totals);
    }

    public function byVendor(Request $request)
    {
        $this->authorize('view-any', \App\Policies\ExpenseSummaryReportPolicy::class);
        $data = $this->prepareByVendorData($request, true);

        return view('reports.expense-summary-report.index',$data);
    }

    /**
     *  CATEGORY METHODS START
     */

    public function prepareByCategoryData(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Expense Summary Report for '.$organization->name],
        ];
        $type = 'by-category';
        $request->merge(['type' => $type]);

        $custom_reports = CustomReport::organizationWide()
            ->where('slug', 'expense-summary')
            ->orderBy('created_at')
            ->get();

        return [
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'custom_reports' => $custom_reports,
        ];

    }

    public function byCategory(Request $request)
    {
        $this->authorize('view-any', \App\Policies\ExpenseSummaryReportPolicy::class);
        $data = $this->prepareByCategoryData($request, false);

        return view('reports.expense-summary-report.index',$data);
    }

    public function store(ExpenseSummaryFormRequest $request)
    {
        DB::beginTransaction();

        $organization = auser()->organization;
        $reports = CustomReport::organizationWide()
            ->where('slug', 'expense-summary')
            ->get();

        // Temporary max scenario can create
        if ($reports->count() == 5) {
            return redirect()
                ->route('portal.expense-summaries.byCategory')
                ->withWarning('Maximum Reports has been reached.');
        }

        try{

            $custom_report = new CustomReport;
            $custom_report->organization_id = $organization->id;
            $custom_report->name = "Expense Summary";
            $custom_report->slug = 'expense-summary';
            $custom_report->label_name = $request->name;
            $custom_report->description = $request->description;
            $custom_report->creator_id = auser()->id;
            $custom_report->save();

            $custom_report->configurations()->updateOrCreate(
            ['key' => 'categories'],
            [
                'organization_id' => $organization->id,
                'value' => json_encode($request->categories),
                'value_type' => 'json'
            ]
            );

            DB::commit();
            return redirect()
                ->route('portal.expense-summaries.byCategory')
                ->withSuccess('Successfully created a report.');
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Creating Expense Summary Report {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        return redirect()
            ->route('portal.expense-summaries.byCategory')
            ->withDanger(
                "Report could not be saved. No changes were made.
                Please contact your system administrator if the issue continues."
            );
    }
}

    public function edit($id)
    {
        $cipher = decrypt($id);
        $report = CustomReport::organizationWide()
            ->where('id', $cipher)
            ->with('configurations')
            ->firstOrFail();

        return response()->json([
            'report' => $report
        ]);
    }

    public function update(ExpenseSummaryFormRequest $request, $id)
    {
        DB::beginTransaction();

        $organization = auser()->organization;

        try{

            $cipher = decrypt($id);
            $custom_report = CustomReport::findOrFail($cipher);
            $custom_report->organization_id = $organization->id;
            $custom_report->name = "Expense Summary";
            $custom_report->slug = 'expense-summary';
            $custom_report->label_name = $request->name;
            $custom_report->description = $request->description;
            $custom_report->creator_id = auser()->id;
            $custom_report->save();

            $custom_report->configurations()->updateOrCreate(
            ['key' => 'categories'],
            [
                'organization_id' => $organization->id,
                'value' => json_encode($request->categories),
                'value_type' => 'json'
            ]
            );

            DB::commit();
            return redirect()
                ->route('portal.expense-summaries.byCategory')
                ->withSuccess('Successfully created a report.');
        } catch (\Exception $e) {
        DB::rollBack();

        \Illuminate\Support\Facades\Log::error("Error Updating Expense Summary Report {$e->getMessage()}", [
            'stack' => $e->getTraceAsString()
        ]);

        return redirect()
            ->route('portal.expense-summaries.byCategory')
            ->withDanger(
                "Report could not be updated. No changes were made.
                Please contact your system administrator if the issue continues."
            );
    }
}


    public function destroy($id)
    {
        $cipher = decrypt($id);
        $report = CustomReport::organizationWide()
            ->where('id', $cipher)->firstOrFail();
        // $this->authorize('delete', $allocation, $this->moduleClass);
        $report->delete();
        // tracelog($allocation, 'deleted');

        return redirect()
            ->route('portal.expense-summaries.byCategory')
            ->withSuccess("Report entry deleted!");
    }

    /**
     *  CATEGORY METHODS END
     */

    public function preparePdf($request, $type = 'by-period')
    {
        $this->authorize('export', \App\Policies\ExpenseSummaryReportPolicy::class);
        $paperSize = 'A2';
        switch ($type) {
            case 'by-period':
                $data = $this->prepareByPeriod(request(), false);
                $documentView = "reports.expense-summary-report.by-period.document";
                $reportTitle = "Expense Summary Report (By Period)";
                $filename = "{$data['organization']->name} Expense Summary Report (By Period)";
                $orientation = 'landscape';

                break;

            case 'by-vendor':
                $data = $this->prepareByVendorData(request(), false);
                $documentView = "reports.expense-summary-report.by-vendor.document";
                $reportTitle = "Expense Summary Report (By Vendor)";
                $filename = "{$data['organization']->name} Expense Summary Report (By Vendor)";
                $orientation = 'landscape';
                $paperSize = 'A2';

                break;

            case 'by-category':
                $custom_report = CustomReport::findOrFail(decrypt(request()->get('custom_report')));

                $data = $this->prepareByCategoryData(request(), false);
                $documentView = "reports.expense-summary-report.by-category.document";
                $reportTitle = "Expense Summary Report ({$custom_report->label_name})";
                $filename = "{$data['organization']->name} Expense Summary Report ({$custom_report->label_name})";
                $orientation = 'portrait';

                request()->merge([
                    'report_id' => $custom_report->id
                ]);

                break;

            default:
                $data = $this->prepareByPeriod(request(), false);
                $documentView = "reports.expense-summary-report.by-period.document";
                $reportTitle = "Expense Summary Report (By Period)";
                $filename = "{$data['organization']->name} Expense Summary Report (By Period)";
                $orientation = 'landscape';

                break;
        }

        // Render the main content
        $html = view('reports._partials.report-layout', $data + [
            'documentView' => $documentView,
            'reportTitle' => $reportTitle,
        ])->render();

        // Render the footer content
        // $footerHtml = view('reports._partials.report-footer', ['organization' => $organization])->render();

        // Combine the main content and footer
        $fullHtml = $html;

        // Load the HTML into DOMPDF
        $pdf = Pdf::loadHTML($fullHtml);

        // Set paper size and orientation if needed
        $pdf->setPaper($paperSize, $orientation);

        // Set margins (top, right, bottom, left)
        $pdf->setOptions([
            'margin-top' => 8,
            'margin-right' => 8,
            'margin-bottom' => 21,
            'margin-left' => 8,
            'isRemoteEnabled' => true
        ]);

        // Render the PDF
        $pdfContent = $pdf->output();

        return [
            'pdfContent' => $pdfContent,
            'filename' => $filename
        ];
    }

    public function generatePdf(Request $request)
    {
        $data = $this->preparePdf($request, $request->type);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $data['filename'] . '.pdf"',
        ]);
    }

    public function export(Request $request)
    {
        $this->authorize('export', \App\Policies\ExpenseSummaryReportPolicy::class);
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        $type = request()->get('type', 'by-period');
        $start_year = request()->get('start_year', Carbon::now()->format('Y'));
        $start_month = request()->get('start_month', 1);
        $end_month = request()->get('end_month', 12);
        $range = request()->get('range', 5);

        switch ($type) {
            case 'by-period':
                $exportClass = new ByPeriod($organization->id, $start_year, $range,
                    request()->get('sort'),
                    request()->get('direction', 'asc'));
                $returnRoute = 'portal.expense-summaries.index';

                break;
            case 'by-vendor':
                $exportClass = new ByVendor(
                    $organization->id,
                    $start_year,
                    $range,
                    request()->get('sort'),
                    request()->get('direction'),
                );
                $returnRoute = 'portal.expense-summaries.byVendor';

                break;
            case 'by-category':
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request

                $custom_report = CustomReport::findOrFail(decrypt(request()->get('custom_report')));

                $exportClass = new CategorySheets(
                        organization_id: $organization->id,
                        custom_report: $custom_report,
                        start_month: $start_month,
                        end_month: $end_month,
                        start_year: $start_year,
                        range: $range,
                        has_breakdowns: $has_breakdowns,
                    );
                $returnRoute = "portal.expense-summaries.byCategory";

                break;
            default:
                $exportClass = new ByPeriod($organization->id, $start_year, $range);
                $returnRoute = 'portal.sales-summaries.index';

                break;
        }

        ProcessExport::dispatch(
            $exportClass,
            $request->file_name,
            $user,
            'local_public'
        )
        ->onConnection('redis')
        ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route($returnRoute, array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

}
