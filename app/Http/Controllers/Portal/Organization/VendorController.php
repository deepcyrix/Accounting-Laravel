<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Requests\BulkActionsRequest;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends MasterListController
{
    public function __construct()
    {
        $this->setModuleName('vendors');
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $vendor = Vendor::where('code', $decipher)->first();
        $this->authorize('view', $vendor, Vendor::class);
        // $invoices = $customer->invoices()->where('category', 'progress-billing')->paginate(10);

        // $invoices->setCollection($invoices->groupBy('project'));
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['link' => route('portal.master-lists.vendors'), 'name' => 'Vendors'],
            ['name' => $vendor->entry],
        ];

        return view('portal.organization.master-lists.vendors.show', compact(
            'breadcrumbs',
            'organization',
            'cipher',
            'vendor',
            // 'invoices'
        ));
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', Vendor::class);
        $bulkids = explode(',', $request->bulkids);
        $lists = Vendor::find($bulkids);
        foreach ($lists as $entry) {
            $entry->delete();
        }

        return redirect()
            // ->route($this->getReturnPath('index'))
            ->route('portal.master-lists.vendors')
            ->withSuccess('Selected entries have been deleted!');
    }
}
