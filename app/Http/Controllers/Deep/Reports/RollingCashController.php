<?php

namespace App\Http\Controllers\Deep\Reports;

use App\Models\Banking\BankBalance;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\BudgetAllocation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;

class RollingCashController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Reports'],
            ['name' => 'Rolling Cash Flow Forecast Report for '.$organization->name],
        ];

        $workingDays = collect();
        $today = Carbon::today();

        while ($workingDays->count() < 5) {
            if ($today->isWeekday()) {
                $workingDays->push($today->copy());
            }
            $today->subDay();
        }

        $bankBalances = BankBalance::organizationWide()
            ->whereIn('date', $workingDays)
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
            ->where(function($query) {
                $query->where('req_payment_date', '<=', date('Y-m-d'))
                    ->whereIn('status', ['release', 'approved']);
            })->get();

        $budgetAllocations = BudgetAllocation::organizationWide()
            ->where(function($query) {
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

        return view('deep.reports.rolling-cash.daily', compact('breadcrumbs', 'workingDays', 'organization', 'bankBalances', 'invoices', 'otherInflows', 'paymentRequests', 'budgetAllocations', 'bankBalanceAmt', 'invoiceBalanceAmt', 'otherInflowAmt', 'availableCashAmt', 'paymentRequestAmt', 'budgetAllocationAmt', 'forecastAmt'));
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
