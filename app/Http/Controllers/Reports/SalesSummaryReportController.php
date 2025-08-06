<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\SalesSummary\ByPeriod;
use App\Exports\Reports\SalesSummary\Index;
use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Models\Inflows\Invoice;
use App\Services\Reports\SalesSummaryReport\PeriodService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SalesSummaryReportController extends Controller
{
    public function prepareByPeriod(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Sales Summary Report for '.$organization->name],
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

        $invoices = Invoice::organizationWide()
            ->whereBetween('inv_date', [$startDate, $endDate])
            ->get(['subtotal_sales', 'inv_date']);

        $groupedSales = $invoices->groupBy(function ($invoice) {
            return Carbon::parse($invoice->inv_date)->format('Y-F'); // e.g., "2023-January"
        })->map(function ($group) {
            return $group->sum('subtotal_sales');
        });

        $yearlyTotals = $invoices->groupBy(function ($invoice) {
            return Carbon::parse($invoice->inv_date)->format('Y');
        })->map(function ($group) {
            return $group->sum('subtotal_sales');
        });


        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'periods',
            'groupedSales',
            'yearlyTotals'
        );
    }


    public function index(Request $request)
    {
        
        $data = $this->prepareByPeriod($request, false);
        
        return view('reports.sales-summary.index',$data);
    }

    public function prepareByCategory(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Sales Summary Report for '.$organization->name],
        ];
        $type = 'by-category';
        $request->merge(['type' => $type]);

        return compact(
            'organization',
            'breadcrumbs',
            'type',
        );
    }

    public function byCategory(Request $request)
    {
        $data = $this->prepareByCategory($request, false);

        return view('reports.sales-summary.index', $data);
    }

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        $start_year = request()->get('start_year');

        $exportClass = new ByPeriod($organization->id, $start_year);
        $returnRoute = 'portal.sales-summaries.index';

        ProcessExport::dispatch(
            $exportClass, 
            $request->file_name, 
            $user, 
            'local_public'
        )
        ->onConnection('redis')
        ->onQueue('export');

        return redirect()
            ->route($returnRoute, array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    protected function preparepdf($category = 'by-period')
    {

        switch ($category) {
            case 'by-period':
                $data = $this->prepareByPeriod(request(), false);
                $documentView = "reports.sales-summary.by-period.document";
                $reportTitle = "Sales Summary Report (By Period)";
                $filename = "{$data['organization']->name} Sales Summary Report (By Period)";
                
                break;

            default:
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
        $pdf->setPaper('A2', 'landscape');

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
        $data = $this->preparePdf($request->category);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=".$data['filename'].".pdf",
        ]);
    }
}
