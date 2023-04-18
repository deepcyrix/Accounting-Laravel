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
            ->where('date', $daysBefore[0])
            ->where('status', '=', 'confirmed')
            ->orderBy('date', 'asc')
            ->get();

        $bankBalances = BankBalance::organizationWide()
            ->whereIn('date', $daysBefore)
            ->where('organization_id', '=', $organization->id)
            ->where('status', '=', 'confirmed')
            ->orderBy('date', 'asc')
            ->get();
            
        $invoices = Invoice::organizationWide()
            ->whereIn('collection_status', ['unpaid', 'partial'])
            ->where(function ($query) use ($daysFromNow) {
                $query->where('due_date', '<=', end($daysFromNow))
                    ->orWhere('due_date', '>', $daysFromNow[0]);
            })->get();


        $otherInflows = OtherInflow::organizationWide()
            ->where('status', 'active')
            ->where(function ($query) use ($daysFromNow) {
                $query->where('expected_date', '<=', end($daysFromNow))
                    ->orWhere('expected_date', '>', $daysFromNow[0]);
            })->get();

        $paymentRequests = PaymentRequest::organizationWide()
            ->where(function ($query) use ($daysFromNow) {
                $query->where('req_payment_date', '<=', end($daysFromNow))
                    ->orWhere('req_payment_date', '>', $daysFromNow[0]);
            })
            ->whereHas('statusFlags', function($query) {
                $query->whereIn('name', ['Approved/Uploaded PDF', 'Closed']);
            })->get();

        $budgetAllocations = BudgetAllocation::organizationWide()
            ->where(function ($query) use ($daysFromNow) {
                $query->where('approx_date', '<=', end($daysFromNow))
                    ->orWhere('approx_date', '>', $daysFromNow[0]);
            })
            ->whereIn('status', ['uploaded', 'submitted'])
            ->get();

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
