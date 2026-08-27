<?php
// AI-CONTEXT-NOTE:{"R":"Controller for the Sales Recon Report: renders the filtered web table (prepareIndexData) and dispatches the Excel export (export) and PDF (generatePdf).","IDD":[{"?":"export() must resolve filters identically to prepareIndexData so Excel matches the filtered web table: period_range parsed to start/end dates, select_invoices as invoice-type filter, plus search/categories/customer_code"}],"A":[{"!!!":"app/Exports/Reports/SalesRecon/Detailed.php","CRITICAL":"Receives all filters from export(); param names/semantics must stay in sync or Excel diverges from web"},{"!":"resources/views/reports/sales-recon/index.blade.php","How it's affected":"filter form and export modal URL define which query params arrive here"},{"?":"resources/views/reports/sales-recon/table.blade.php","How it's affected":"renders data from prepareIndexData"}],"AB":[{"?":"Livewire filter components (search-input, status-select, period-range-select, category-filter, entity-select)","What changes to it impact this file":"param names (search/select_invoices/period_range/categories/customer_code) are contractual"},{"?":"Invoice scopes organizationWide/search","What changes to it impact this file":"alter row filtering"}],"E":[{"!!!":"Export Excel with search + select_invoices + period_range + customer filters active; rows and totals must equal the filtered web table","!!":"period_range must be parsed in export() not just start_date/end_date"},{"*":"php -l after edits; verify no decrypt() on customer_code (plain code lookup)"}]}

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\SalesRecon\Detailed;
use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SalesReconReportController extends Controller
{
    public function prepareIndexData(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Sales Recon Report for '.$organization->name],
        ];


        if ($request->period_range) {
            $periodRange = $request->period_range;
            $dateRange = explode(' - ', $periodRange);

            if (! $dateRange[1]) {
                session()->flash('error', 'Invalid date range!'.json_encode($dateRange));
            } else {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
                $request->validate([
                    'start_date' => 'required|date_format:m/d/Y|before_or_equal:end_date',
                    'end_date' => 'required|date_format:m/d/Y|after_or_equal:start_date',
                ]);
            }
        }

        $startDate = date('Y-m-d', strtotime($request->start_date ?? '-5 years'));
        $endDate = date('Y-m-d', strtotime($request->end_date ?? 'now'));


        $search = $request->get('search', '');
        $sort = $request->get('sort', 'default_column');
        $direction = $request->get('direction', 'asc');
        $category = $request->get('select_invoices', '');

        $customer = null;
        if (request()->customer_code) {
            $customer = Customer::where('code', request()->customer_code)->firstOrFail();
        }

        $request->merge(['category'=> $category]);
        $encryptedIds = $request->get('categories', []);

        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $timeStampStart = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $timeStampEnd = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
        $query = Invoice::organizationWide()
            ->search($search)
            ->with('customer')
            ->whereBetween('inv_date', [$timeStampStart, $timeStampEnd])
            ->when($category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->when(!empty($allCategoryIds), function ($query) use ($allCategoryIds) {
                $query->whereHas('categories', function ($q) use ($allCategoryIds) {
                    $q->whereIn('categories.id', $allCategoryIds);
                });
            })
            ->when(!empty($customer), function ($query) use ($customer){
                $query->whereHas('customer', function ($q) use($customer){
                    $q->where('customers.id', $customer->id);
                });
            })
            ->withSum(['debitNotes as total_decrease' => function($query) use($timeStampEnd){
                $query->where('amount_type', 'decrease');
                $query->where('date', '<=', $timeStampEnd);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->withSum(['debitNotes as total_increase' => function($query) use($timeStampEnd){
                $query->where('amount_type', 'increase');
                $query->where('date', '<=', $timeStampEnd);
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->sortable();

        $queryGet = $query
            ->get()
            ->map(function ($invoice) {
                //Adjusted based on Debit Notes
                $invoice->adjusted_total = $invoice->subtotal + $invoice->total_increase - $invoice->total_decrease;
                $invoice->debit_compute = $invoice->total_increase - $invoice->total_decrease;
                return $invoice;
            });
        $totalVat = $queryGet->sum('vat');

        // $totalInvoiceExVat = $query->sum('subtotal_sales') - $totalVat;
        $totalInvoiceExVat = $queryGet->sum('subtotal') - floatVal($totalVat);
        $totalDebitNote = $queryGet->sum('debit_compute');
        $totalCwt = $queryGet->sum('ewt');
        $totalBalance = $queryGet->sum('balance');
        $totalPaid = $queryGet->sum('ptd');
        $grandTotal = $queryGet->sum('adjusted_total');

        if($isPaginated == true) {
            $invoices = CollectionHelper::paginate($queryGet, 25);
        }
        else{
            $invoices = $queryGet;
        }


        return compact(
            'organization',
            'breadcrumbs',
            'invoices',
            'totalInvoiceExVat',
            'totalCwt',
            'totalVat',
            'totalBalance',
            'totalDebitNote',
            'totalPaid',
            'grandTotal',
            'customer',
        );
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', \App\Policies\SalesReconReportPolicy::class);
        $data = $this->prepareIndexData($request, true);

        return view('reports.sales-recon.index',$data);
    }

    public function export(Request $request)
    {
        $this->authorize('export', \App\Policies\SalesReconReportPolicy::class);
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        // Mirror prepareIndexData: resolve the period range exactly like the web report
        if ($request->period_range) {
            $dateRange = explode(' - ', $request->period_range);
            if ($dateRange[1]) {
                $request->merge([
                    'start_date' => $dateRange[0],
                    'end_date' => $dateRange[1],
                ]);
            }
        }

        $category = $request->get('select_invoices', '');
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $search = $request->get('search', '');
        $categories = $request->get('categories', []);
        $customer = $request->get('customer_code');


        $exportClass = new Detailed(
            $organization->id,
            $category,
            $startDate,
            $endDate,
            $search,
            $categories,
            $customer,
        );
        $returnRoute = 'portal.sales-recons.index';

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

    protected function preparePdf($category = 'detailed')
    {
        $data = $this->prepareIndexData(request(), false);
        $documentView = "reports.sales-recon.document-table";
        $reportTitle = "Sales Recon Report (Detailed)";
        $filename = "{$data['organization']->name} Sales Recon Report";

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
        $this->authorize('export', \App\Policies\SalesReconReportPolicy::class);
        $data = $this->preparePdf($request->category);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=".$data['filename'].".pdf",
        ]);
    }
}
