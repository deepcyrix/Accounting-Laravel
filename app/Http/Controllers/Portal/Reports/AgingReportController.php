<?php

namespace App\Http\Controllers\Portal\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use App\Policies\RollingCashPolicy;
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
            ['name' => 'Rolling Cash Flow Forecast Report for ' . $organization->name],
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
}
