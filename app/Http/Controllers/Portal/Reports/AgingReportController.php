<?php

namespace App\Http\Controllers\Portal\Reports;

use App\Http\Controllers\Controller;
use App\Models\Inflows\Invoice;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgingReportController extends Controller
{
    public function index()
    {
        return redirect()->route('portal.aging-reports.detailedReport');
    }

    public function detailedReport(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Detailed Aging Report for ' . $organization->name],
        ];

        $search = $request->get('search', '');
        $invoices = Invoice::organizationWide()
            ->search($search)
            ->sortable()
            ->where('due_date', '<=', Carbon::now())
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->orderBy('due_date')
            ->paginate(25)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.reports.aging-report.detailed.table', compact('invoices'));
        }

        return view('portal.reports.aging-report.detailed.index',compact(
            'organization',
            'breadcrumbs',
            'invoices'
        ));
    }

    public function perCustomer(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Detailed Aging Report for ' . $organization->name],
        ];

        $search = $request->get('search', '');
        $customers = Customer::organizationWide()
            ->search($search)
            ->with([
                'invoices' => function ($query) {
                    $query->where('due_date', '<=', Carbon::now());
                    $query->whereIn('collection_status', ['unpaid', 'partial']);
                }
            ])
            ->paginate(25)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.reports.aging-report.per-customer.table', compact('customers'));
        }

        return view('portal.reports.aging-report.per-customer.index',compact(
            'organization',
            'breadcrumbs',
            'customers'
        ));
    }

    public function statement(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Detailed Aging Report for ' . $organization->name],
        ];

        $search = $request->get('search', '');
        $customers = Customer::organizationWide()
            ->search($search)
            ->with([
                'invoices' => function ($query) {
                    $query->where('due_date', '<=', Carbon::now());
                    $query->whereIn('collection_status', ['unpaid', 'partial']);
                }
            ])
            ->get();
        $person = null;

        if ($request->has('customer')) {
            $person = Customer::find($request->customer);
            $request->session()->put('customer', $customer->id);
        }
        return view('portal.reports.aging-report.statement.index',compact(
            'organization',
            'breadcrumbs',
            'customers',
            'person'
        ));
    }
}
