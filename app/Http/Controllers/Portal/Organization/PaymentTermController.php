<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Models\Activity;
use App\Models\PaymentTerm;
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

        $search = $request->get('search', '');
        $paymentTerms = PaymentTerm::organizationWide()
            ->search($search)
            ->paginate(20)
            ->withQueryString();

        $activities = Activity::organizationWide()
            ->where('subject_type', PaymentTerm::class)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($request->ajax()) {
            return view('portal.organization.payment-terms.table', compact('paymentTerms'));
        }

        return view('portal.organization.payment-terms.index', compact('breadcrumbs', 'paymentTerms', 'activities', 'organization'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number_in_days' => 'required|integer',
        ]);

        PaymentTerm::create([
            'organization_id' => auser()->active_organization_id,
            'name' => $request->name,
            'number_in_days' => $request->number_in_days,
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

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number_in_days' => 'required|integer',
        ]);

        PaymentTerm::find($id)->update([
            'organization_id' => auser()->active_organization_id,
            'name' => $request->name,
            'number_in_days' => $request->number_in_days,
        ]);

        return redirect()
            ->route('portal.organization.payment-terms.index')
            ->withSuccess('Payment term updated successfully!');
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
