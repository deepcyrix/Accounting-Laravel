<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\OrganizationSettings\PaymentTermRequest;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\PaymentTerm;
use App\Rules\DecryptAndCheckIfExists;
use App\Rules\DecryptBase64;
use Illuminate\Http\Request;

class PaymentTermController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $tabView = $request->tabView ?? 'global';
        $search = $request->get('search', '');
        $queryPaymentTerms = PaymentTerm::organizationWide()
            ->search($search)
            ->orderBy('number_in_days','desc');
        
        $paymentTerms = $tabView == 'global'
            ? $queryPaymentTerms->paginate(20)->withQueryString()
            : $queryPaymentTerms->get();

        $customers = Customer::organizationWide()
            ->search($search)
            ->whereHas('paymentTerm')
            ->paginate(20);

        $customersOptions = Customer::organizationWide()
            ->select('code', 'company_name','first_name','middle_name','last_name')
            ->search($search)
            // ->doesntHave('paymentTerm')
            ->get();


        $activities = Activity::organizationWide()
            ->where('subject_type', PaymentTerm::class)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $globalTerm = $organization->paymentTerms()->where('is_global', true)->exists();
        if ($globalTerm) {
            $globalTerm = $organization->paymentTerms->where('is_global', true)->first();
        }

        if ($request->ajax()) {
            return view('portal.organization.payment-terms.table', compact('paymentTerms'));
        }

        return view('portal.organization.payment-terms.index', 
        compact(
            'breadcrumbs', 
            'paymentTerms', 
            'tabView',
            'activities', 
            'organization',
            'customers',
            'globalTerm',
            'customersOptions',
        ));
    }

    public function store(PaymentTermRequest $request)
    {
        $organization = auser()->organization;
        if($request->is_global) {
            $globalTerm = $organization->paymentTerms()->where('is_global', true)->exists();
            if ($globalTerm) {
                $globalTerm = $organization->paymentTerms()->where('is_global', true)->first();
                $globalTerm->is_global = false;
                $globalTerm->save();
            }
        }
        PaymentTerm::create([
            'organization_id' => auser()->active_organization_id,
            'name' => $request->name,
            'number_in_days' => $request->number_in_days,
            'is_global' => $request->is_global ?? false,
        ]);

        return redirect()
            ->route('portal.organization.payment-terms.index')
            ->withSuccess('Payment term added successfully!');
    }

    public function edit($id)
    {
        $ba = PaymentTerm::find($id);

        return response()->json($ba);
    }

    public function update(PaymentTermRequest $request, $id)
    {

        $organization = auser()->organization;
        if($request->is_global) {
            $globalTerm = $organization->paymentTerms()->where('is_global', true)->exists();
            if ($globalTerm) {
                $globalTerm = $organization->paymentTerms()->where('is_global', true)->first();
                $globalTerm->is_global = false;
                $globalTerm->save();
            }
        }
        PaymentTerm::find($id)->update([
            'organization_id' => auser()->active_organization_id,
            'name' => $request->name,
            'number_in_days' => $request->number_in_days,
            'is_global' => $request->is_global ?? false,
        ]);

        return redirect()
            ->route('portal.organization.payment-terms.index')
            ->withSuccess('Payment term updated successfully!');
    }

    public function editAssignTerm($id)
    {
        $customer = Customer::find($id);

        return response()->json([
            'customer_code' => obfuscate($customer->code),
            'payment_term_code' => obfuscate($customer->paymentTerm->id) 
        ]);
    }
    public function assignTerm(Request $request)
    {
        $validated = $request->validate([
            'payment_term_code' => [
                'required',
                new DecryptBase64('payment_terms', 'id', 'Payment Term not found.'),
            ],
            'customer_code' => [
                'required',
                new DecryptBase64('customers', 'code', 'Customer not found.'),
            ],
        ]);
        
        $customer = Customer::where('code', deobfuscate($request->customer_code))->firstOrFail();
        $paymentTerm = PaymentTerm::where('id', deobfuscate($request->payment_term_code))->firstOrFail();

        $customer->term_id = $paymentTerm->id;
        $customer->save();

        return redirect()
            ->route('portal.organization.payment-terms.index',["tabView" => "customer"])
            ->withSuccess('Payment term assigned to customer successfully!');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        PaymentTerm::whereIn('id', $bulkids)->delete();

        return redirect()->route('portal.organization.payment-terms.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        PaymentTerm::find($id)->delete();

        return redirect()
            ->route('portal.organization.payment-terms.index')
            ->withSuccess('Payment term deleted successfully!');
    }
}
