<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\SalesSummary\ByCategory;
use App\Exports\Reports\SalesSummary\ByCustomer;
use App\Exports\Reports\SalesSummary\ByPeriod;
use App\Exports\Reports\SalesSummary\ByVatSales;
use App\Exports\Reports\SalesSummary\Index;
use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\SalesSummaryFormRequest;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\Reports\CustomReport;
use App\Services\Reports\SalesSummaryReport\PeriodService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function prepareByVatSales(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Sales Summary Report for '.$organization->name],
        ];

        $type = 'by-vat-sales';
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
            ->withSum(['invoiceItems as total_non_vat' => function($query){
                $query->where('vat_type', 'NVS');
            }], 'invoice_items.subtotal')
            ->get([
                'subtotal_sales', 
                'vatable', // VAT Sales
                'vatz', // Zero Rated VAT
                'vatx', // VAT Exempt
                'total_non_vat', // Non VAT
                'vat', // VAT
                'total', // Total VAT Inc
                'inv_date'
            ]);

        $totalsByYear = $invoices->groupBy(function ($invoice) {
            return $invoice->inv_date->format('Y'); // group by year
        })->map(function ($group) {
            return [
                'vat_sales'     => $group->sum('vatable'),
                'zero_rated'    => $group->sum('vatz'),
                'vat_exempt'    => $group->sum('vatx'),
                'non_vat'       => $group->sum('total_non_vat'),
                'subtotal_sales'=> $group->sum('subtotal_sales'),
                'vat_amount'    => $group->sum('vat'),
                'total_vat_inc' => $group->sum('total'),
            ];
        });

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'periods',
            'totalsByYear',
        );
    }

    public function byVatSales(Request $request)
    {
        $data = $this->prepareByVatSales($request, false);

        return view('reports.sales-summary.index', $data);
    }

    public function prepareByCustomer(Request $request, $isPaginated = false)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Sales Summary Report for '.$organization->name],
        ];

        $type = 'by-customer';
        $request->merge(['type' => $type]);

        $service = new PeriodService(
            startYear: $request->input('start_year'),
            range: $request->input('range', 5),
            startMonth: $request->input('start_month', 1),
            endMonth: $request->input('end_month', 12),
        );

        $periods = $service->getPeriodData();

        [$startDate, $endDate] = $service->getDateRange();

        // Eager load invoices for each customer, limited by date range
        $customers = Customer::organizationWide()
            ->with(['invoices' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('inv_date', [$startDate, $endDate])
                    ->select('id', 'customer_id', 'subtotal_sales', 'inv_date');
            }])
            ->get(['id', 'code', 'first_name', 'last_name', 'company_name'])
            ->sortBy(function ($customer) {
                return strtolower($customer->entry); // sort by custom accessor
            })
            ->values();

        $totalsByCustomerYear = [];

        foreach ($customers as $customer) {
            $totalsByCustomerYear[$customer->id] = $customer->invoices
                ->groupBy(function ($invoice) {
                    return $invoice->inv_date->format('Y');
                })
                ->map(function ($group) {
                    return $group->sum('subtotal_sales');
                })
                ->toArray();
        }

        $paginate_customers = $customers;
        if ($isPaginated) {
            $paginate_customers = CollectionHelper::paginate($customers, 25);
        }
        

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'periods',
            'customers',
            'totalsByCustomerYear',
            'paginate_customers',
        );
    }

    public function byCustomer(Request $request)
    {
        $data = $this->prepareByCustomer($request, true);

        return view('reports.sales-summary.index', $data);
    }


    /**
     *  CATEGORY METHODS START
     */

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

        $custom_reports = CustomReport::organizationWide()
            ->where('slug', 'sales-summary')
            ->orderBy('created_at')
            ->get();

        return compact(
            'organization',
            'breadcrumbs',
            'type',
            'custom_reports',
        );
    }

    public function byCategory(Request $request)
    {
        $data = $this->prepareByCategory($request, false);

        return view('reports.sales-summary.index', $data);
    }


    public function store(SalesSummaryFormRequest $request)
    {
        DB::beginTransaction();
        $organization = auser()->organization;
        $reports = CustomReport::organizationWide()
            ->where('slug', 'sales-summary')
            ->get();

        // Temporary max scenario can create
        if ($reports->count() == 5) {
            return redirect()
                ->route('portal.sales-summaries.byCategory')
                ->withWarning('Maximum Reports has been reached.');
        }

        try{
            $custom_report = new CustomReport;
            $custom_report->organization_id = $organization->id;
            $custom_report->name = "Sales Summary";
            $custom_report->slug = 'sales-summary';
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
                ->route('portal.sales-summaries.byCategory')
                ->withSuccess('Successfully created a report.');
        } catch(\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('portal.sales-summaries.byCategory')
                ->withDanger('Something went wrong. Please try again. '.$e->getMessage());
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

    public function update(SalesSummaryFormRequest $request, $id)
    {
        DB::beginTransaction();
        $organization = auser()->organization;

        try{
            $cipher = decrypt($id);
            $custom_report = CustomReport::findOrFail($cipher);
            $custom_report->organization_id = $organization->id;
            $custom_report->name = "Sales Summary";
            $custom_report->slug = 'sales-summary';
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
                ->route('portal.sales-summaries.byCategory')
                ->withSuccess('Successfully created a report.');
        } catch(\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('portal.sales-summaries.byCategory')
                ->withDanger('Something went wrong. Please try again. '.$e->getMessage());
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
            ->route('portal.sales-summaries.byCategory')
            ->withSuccess("Scenario entry deleted!");
    }


    /**
     *  CATEGORY METHODS END
     */

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        $start_year = request()->get('start_year');
        $type = request()->get('type');
        $range = request()->get('range', 5);


        switch ($type) {
            case 'by-period':
                $exportClass = new ByPeriod($organization->id, $start_year, $range);
                $returnRoute = 'portal.sales-summaries.index';
                break;

            case 'by-category':
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request

                $custom_report = CustomReport::findOrFail(decrypt(request()->get('custom_report')));
                
                $exportClass = new ByCategory(
                        $organization->id,
                        $custom_report,
                        $start_year,
                        $range,
                        $has_breakdowns,
                    );
                $returnRoute = "portal.sales-summaries.byCategory";
                break;

            case 'by-vat-sales':
                $exportClass = new ByVatSales($organization->id, $start_year, $range);
                $returnRoute = 'portal.sales-summaries.byVatSales';
                break;

            case 'by-customer':
                $exportClass = new ByCustomer($organization->id, $start_year, $range);
                $returnRoute = 'portal.sales-summaries.byCustomer';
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
        ->onQueue('export');

        return redirect()
            ->route($returnRoute, array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    protected function preparepdf($request, $type = 'by-period')
    {
        $paperSize = 'A2';
        switch ($type) {
            case 'by-period':
                $data = $this->prepareByPeriod(request(), false);
                $documentView = "reports.sales-summary.by-period.document";
                $reportTitle = "Sales Summary Report (By Period)";
                $filename = "{$data['organization']->name} Sales Summary Report (By Period)";
                $orientation = 'landscape';
                
                break;
            case 'by-vat-sales':
                $data = $this->prepareByVatSales(request(), false);
                $documentView = "reports.sales-summary.by-vat-sales.document";
                $reportTitle = "Sales Summary Report (By VAT Sales Type)";
                $filename = "{$data['organization']->name} Sales Summary Report (By VAT Sales Type)";
                $orientation = 'portrait';

                break;

            case 'by-customer':
                $data = $this->prepareByCustomer(request(), false);
                $documentView = "reports.sales-summary.by-customer.document";
                $reportTitle = "Sales Summary Report (By Customer)";
                $filename = "{$data['organization']->name} Sales Summary Report (By Customer)";
                $orientation = 'landscape';
                $paperSize = 'A3';

                break;

            case 'by-category':
                $custom_report = CustomReport::findOrFail(decrypt(request()->get('custom_report')));

                $data = $this->prepareByCategory(request(), false);
                $documentView = "reports.sales-summary.by-category.document";
                $reportTitle = "Sales Summary Report ({$custom_report->label_name})";
                $filename = "{$data['organization']->name} Sales Summary Report ({$custom_report->label_name})";
                $orientation = 'portrait';

                request()->merge([
                    'report_id' => $custom_report->id
                ]);

                break;

            default:
                $data = $this->prepareByPeriod(request(), false);
                $documentView = "reports.sales-summary.by-period.document";
                $reportTitle = "Sales Summary Report (By Period)";
                $filename = "{$data['organization']->name} Sales Summary Report (By Period)";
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
        $data = $this->preparePdf($request,$request->type);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=".$data['filename'].".pdf",
        ]);
    }
}
