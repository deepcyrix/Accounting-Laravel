<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Inflows\Invoice;
use App\Models\MediaFile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Str;

class ProgressInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Invoice::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Documents'],
            ['name' => 'Progress Billing Invoices for ' . $org->name],
        ];

        $customers = Customer::organizationWide()->get();
        $search = $request->get('search', '');
        $invoices = Invoice::organizationWide()
            ->whereCategory('progress-billing')
            ->search($search)
            ->sortable()
            ->latest();

        $invoices = setSessionDateRangePaginate($request, 'invoices', $invoices, 'inv_date');

        if ($request->ajax()) {
            return view('portal.inflows.progress-billing-invoices.table', compact('invoices'));
        }

        return view('portal.inflows.progress-billing-invoices.index', compact('breadcrumbs', 'org', 'invoices', 'customers'));
    }

    public function destroy($id)
    {
        $invoice = Invoice::organizationWide()
            ->where('id', $id)->first();
        $this->authorize('delete', $invoice, Invoice::class);
        $invoice->delete();

        return redirect()->route('portal.progress-billing-invoices.index')
                ->with('success', 'Progress Billing Invoice entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', Invoice::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $invoices = Invoice::find($bulkids);
        foreach ($invoices as $inv) {
            $inv->delete();
        }

        return redirect()->route('portal.progress-billing-invoices.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function submit($cipher)
    {
        $inv = Invoice::whereCode(vaultout($cipher))->firstOrFail();
        if ($inv) {
            $inv->status = 'submitted';
            $inv->saveQuietly();
            $inv->submitted();
        }
        if ($inv->type == 'ExVAT') {
            return redirect()->route('portal.progress-billing-invoices.showEx', vaultin($inv->code))->withSuccess('Progress Billing Invoice Entry has been submitted for printing.');
        }
        if ($inv->type == 'IncVAT') {
            return redirect()->route('portal.progress-billing-invoices.showInc', vaultin($inv->code))->withSuccess('Progress Billing Invoice Entry has been submitted for printing.');
        }
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'attachment' => 'required|file',
        ]);

        $inv = Invoice::whereCode(vaultout($cipher))->firstOrFail();
        if ($inv) {
            $inv->status = 'approved';
            $inv->uploaded_date = date('Y-m-d H:i:s');

            $uuid = Str::uuid();
            if (request()->hasFile('attachment')) {
                $file = request()->file('attachment');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('invoices/' . $inv->organization->code, $path, 's3');
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                ]);
                $inv->mediaFiles()->save($media);
            }
            $inv->saveQuietly();
            $inv->uploaded();
        }
        if ($inv->type == 'ExVAT') {
            return redirect()->route('portal.progress-billing-invoices.showEx', $cipher)->withSuccess('Progress Billing Invoice offline file has been uploaded.');
        }
        if ($inv->type == 'IncVAT') {
            return redirect()->route('portal.progress-billing-invoices.showInc', $cipher)->withSuccess('Progress Billing Invoice offline file has been uploaded.');
        }
    }

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.progress-billing-invoices.index'), 'name'=>'Invoices'],
            ['name'=>'Progress Billing Invoices Archives for ' . $org->name],
        ];
        $search = $request->get('search', '');

        $invoices = Invoice::organizationWide()
            ->onlyTrashed()
            ->whereCategory('progress-billing')
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.inflows.progress-billing-invoices.table', compact('invoices'));
        }

        return view('portal.inflows.progress-billing-invoices.archives', compact('breadcrumbs', 'invoices'));
    }

    public function forceDelete($id)
    {
        $invoice = Invoice::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('delete', $invoice, Invoice::class);
        foreach ($invoice->downpayments() as $dw) {
            $dw->delete();
        }

        $invoice->forceDelete();

        return redirect()->route('portal.progress-billing-invoices.archives')
                ->with('success', 'Progress Billing Invoice entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('delete-any', Invoice::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $invoices = Invoice::withTrashed()->find($bulkids);
        foreach ($invoices as $inv) {
            $inv->downpayments()->delete();
            $inv->forceDelete();
        }

        return redirect()->route('portal.progress-billing-invoices.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $inv = Invoice::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $inv, Invoice::class);
        $inv->restore();

        session()->flash('success', 'Progress Billing Invoice entry has been restored successfully!');

        return redirect()->route('portal.progress-billing-invoices.archives');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', Invoice::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $invoices = Invoice::withTrashed()->find($bulkids);
        foreach ($invoices as $inv) {
            $inv->restore();
        }

        return redirect()->route('portal.progress-billing-invoices.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
