<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Models\Outflows\PaymentRequest;
use Illuminate\Http\Request;

class PaymentRequestController extends Controller
{
    public function index(Request $request)
    {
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
}
