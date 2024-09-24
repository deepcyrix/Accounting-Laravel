<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Models\Activity;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends MasterListController
{
    public function __construct()
    {
        $this->setModuleName('customers');
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $customer = Customer::where('code', $decipher)->with('invoices')->first();
        $this->authorize('view', $customer, Customer::class);
        $invoices = $customer->invoices()->paginate(10);

        $invoices->setCollection($invoices->groupBy('project'));
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['link' => route('portal.master-lists.customers'), 'name' => 'Customers'],
            ['name' => $customer->entry],
        ];

        $activities = Activity::where('subject_type', 'App\Models\Customer')
                ->where('subject_id', $customer->id)
                ->orderBy('created_at','desc')
                ->get();

        return view('portal.organization.master-lists.customers.show', compact(
            'breadcrumbs',
            'organization',
            'cipher',
            'customer',
            'invoices',
            'activities'
        ));
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $this->authorize('delete', $customer, Customer::class);
        $customer->delete();

        return redirect()->route('portal.master-lists.customers')->with('success', 'Successfully Deleted Customer');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', Customer::class);
        $bulkids = explode(',', $request->bulkids);
        $customers = Customer::find($bulkids);

        foreach ($customers as $customer) {
            $customer->delete();
        }

        return redirect()->route('portal.master-lists.customers')
            ->with('success', 'Selected entries have been deleted!');
    }
}
