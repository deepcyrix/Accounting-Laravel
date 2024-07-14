<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\PaymentTerm;
use Illuminate\Http\Request;

class PaymentTermController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', PaymentTerm::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Payment Terms'],
        ];

        $search = $request->get('search', '');
        $organizations = Organization::all();
        $paymentTerms = PaymentTerm::search($search)
            ->paginate(20)
            ->withQueryString();

        if ($request->ajax()) {
            return view('core.payment-terms.table', compact('paymentTerms'));
        }

        return view(
            'core.payment-terms.index',
            compact('breadcrumbs', 'paymentTerms', 'organizations', 'search')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'organization_id' => 'required|numeric|exists:mysql2.organizations,id',
            'name' => 'required|string|max:255',
            'number_in_days' => 'required|integer',
        ]);

        PaymentTerm::create([
            'organization_id' => $request->organization_id,
            'name' => $request->name,
            'number_in_days' => $request->number_in_days,
        ]);

        return redirect()
            ->route('core.payment-terms.index')
            ->withSuccess('Payment term added successfully!');
    }
}
