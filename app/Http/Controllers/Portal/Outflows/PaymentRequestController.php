<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Models\TaxCode;
use App\Http\Controllers\Controller;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\ProjectCashAdvance;
use Illuminate\Http\Request;

class PaymentRequestController extends Controller
{
    public function index(Request $request)
    {
        // Artisan::call('cache:forget spatie.permission.cache');
        $this->authorize('view-any', PaymentRequest::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Payment Requests for ' . $org->name],
        ];

        $search = $request->get('search', '');
        $paymentRequests = PaymentRequest::organizationWide()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.outflows.payment-requests.table', compact('paymentRequests'));
        }

        return view('portal.outflows.payment-requests.index', compact('breadcrumbs', 'paymentRequests', 'search'));
    }

    public function create(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link' => route('portal.payment-requests.index'), 'name'=>'Payment Requests'],
            ['name'=>'Create PRF for ' . $org->name],
        ];

        if ($request->has('caid')) {
            $ca = CashAdvance::whereCode($request->caid)->first();
            if ($ca && $ca->payment_request_id == null) {
                if ($ca->status == 'approved' || $ca->status == 'released') {
                    $caid = $request->caid;
                }

                return view('portal.outflows.payment-requests.wca', compact('breadcrumbs', 'caid', 'ca', 'org'));
            } else {
                return redirect()->route('portal.cash-advances.show', $request->caid)->with('danger', 'Cannot create payment request for this cash advance entry.');
            }
        }

        if ($request->has('pcaid')) {
            $pca = ProjectCashAdvance::whereCode($request->pcaid)->first();
            if ($pca && $pca->payment_request_id == null) {
                if ($pca->status == 'approved' || $pca->status == 'released') {
                    $pcaid = $request->pcaid;
                }

                return view('portal.outflows.payment-requests.wpca', compact('breadcrumbs', 'pcaid', 'pca', 'org'));
            } else {
                return redirect()->route('portal.project-cash-advances.show', $request->pcaid)->with('danger', 'Cannot create payment request for this project cash advance entry.');
            }
        }

        $taxCodes = TaxCode::all();
        $cashAdvances = CashAdvance::organizationWide()->whereStatus('approved')->get();
        $projectCashAdvances = ProjectCashAdvance::organizationWide()->whereStatus('approved')->get();

        return view('portal.outflows.payment-requests.create', compact('breadcrumbs', 'org', 'cashAdvances', 'projectCashAdvances', 'taxCodes'));
    }
}
