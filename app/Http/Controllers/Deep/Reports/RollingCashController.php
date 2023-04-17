<?php

namespace App\Http\Controllers\Deep\Reports;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankBalance;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RollingCashController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for ' . $organization->name],
        ];

        $daysBefore = daysBefore();
        $daysFromNow = daysFromNow();

        $bankBalances = BankBalance::organizationWide()
            ->whereIn('date', $daysBefore)
            ->where('organization_id', '=', $organization->id)
            ->where('status', '=', 'confirmed')
            ->orderBy('date', 'asc')
            ->get();
            
        $invoices = Invoice::organizationWide()
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->where(function ($query) {
                $query->where('due_date', '<=', now()->format('Y-m-d'))
                    ->orWhere('due_date', '>', now()->format('Y-m-d'));
            })->get();

        $otherInflows = OtherInflow::organizationWide()
            ->where('status', 'active')
            ->where(function ($query) {
                $query->where('expected_date', '<=', now()->format('Y-m-d'))
                    ->orWhere('expected_date', '>', now()->format('Y-m-d'));
            })->get();

        $paymentRequests = PaymentRequest::organizationWide()
            ->where('req_payment_date', '<=', date('Y-m-d'))
            ->whereHas('statusFlags', function($query) {
                $query->whereIn('name', ['Approved/Uploaded PDF', 'Closed']);
            })->get();

        $budgetAllocations = BudgetAllocation::organizationWide()
            ->where(function ($query) {
                $query->where('approx_date', '<=', date('Y-m-d'))
                    ->whereIn('status', ['uploaded', 'submitted']);
            })->get();

        $bankBalanceAmt = $bankBalances->sum('balance');
        $invoiceBalanceAmt = $invoices->sum('balance');
        $otherInflowAmt = $otherInflows->sum('expected_amt');
        $availableCashAmt = floatval($bankBalanceAmt) + floatval($invoiceBalanceAmt) + floatval($otherInflowAmt);
        $paymentRequestAmt = $paymentRequests->sum('total_amt');
        $budgetAllocationAmt = $budgetAllocations->sum('total_amt');
        $disbursementAmt = floatval($paymentRequestAmt) + floatval($budgetAllocationAmt);
        $forecastAmt = floatval($availableCashAmt) - floatval($disbursementAmt);

        // dd($paymentRequests, $budgetAllocations);

        return view('deep.reports.rolling-cash.daily', compact('breadcrumbs', 'daysBefore', 'daysFromNow', 'organization', 'bankBalances', 'invoices', 'otherInflows', 'paymentRequests', 'budgetAllocations', 'bankBalanceAmt', 'invoiceBalanceAmt', 'otherInflowAmt', 'availableCashAmt', 'paymentRequestAmt', 'budgetAllocationAmt', 'forecastAmt'));
    }

    public function viewing(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Reports'],
            ['name'=>'Rolling Cash Flow Forecast Report for GFTG Property Holdings Corporation'],
        ];

        return view('deep.reports.forda-screenshots.rcff-daily', compact('breadcrumbs'));
    }
}
