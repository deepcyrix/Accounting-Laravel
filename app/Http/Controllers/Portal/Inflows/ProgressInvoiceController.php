<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Core\InvoiceController;
use App\Http\Requests\Portal\InvoiceStoreRequest;
use App\Http\Requests\Portal\InvoiceUpdateRequest;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\SalesOrder;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class ProgressInvoiceController extends InvoiceController
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Invoice::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Documents'],
            ['name' => 'Progress Billing Invoices for ' . $organization->name],
        ];

        $listedStatus = [
            'Draft',
            'Sent to client',
            'Partially collected',
            'Fully collected',
            'Tax Certificate On-hand',
        ];

        $customers = Customer::organizationWide()->get();
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $invoices = Invoice::organizationWide()
            ->whereCategory('progress-billing')
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest();

        $invoices = setSessionDateRangePaginate($request, 'invoices', $invoices, 'inv_date');
        $request->session()->put('category', 'progress-billing');

        if ($request->ajax()) {
            return view('portal.inflows.progress-billing-invoices.table', compact('invoices'));
        }

        return view('portal.inflows.progress-billing-invoices.index', compact('breadcrumbs', 'organization', 'invoices', 'customers', 'listedStatus'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Invoice::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link' => route('portal.progress-billing-invoices.index'), 'name'=>'Progress Billing Invoices'],
            ['name'=>'Create Progress Billing Invoice for ' . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'progress-billing-invoices')->get()->sortBy('level');
        $projects = Project::organizationWide()->get();
        $orders = SalesOrder::organizationWide()->get();
        $taxcodes = Taxcode::all();
        $taxcodes->prepend(['id' => 0, 'atc_entry' => 'Select..']);

        return view(userSide() . '.inflows.progress-billing-invoices.create', compact('breadcrumbs', 'organization', 'orders', 'taxcodes', 'projects', 'signatories'));
    }

    public function store(InvoiceStoreRequest $request)
    {
        $this->authorize('create', Invoice::class);
        $isValidJson = Str::isJson($request->invLines);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Progress Billing Invoice items contain invalid format.');
        }

        $isValidJson = Str::isJson($request->downpayments);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Downpayment items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $invoice = new Invoice();
            $invoice->category = 'progress-billing';
            $this->storeInvoice($invoice, $request);
            DB::commit();

            return redirect()->route('portal.progress-billing-invoices.show', vaultin($invoice->code))->with('success', 'Progress Billing Invoice saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.progress-billing-invoices.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function edit($cipher)
    {
        $organization = auser()->organization;
        $inv = Invoice::with('invoiceItems.itemBreakdowns')
            ->whereCode(vaultout($cipher))
            ->lockForUpdate()->first();
        $this->authorize('update', $inv, Invoice::class);

        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link' => route('portal.progress-billing-invoices.index'), 'name'=>'Progress-Billing Invoices'],
            ['name'=>'Update Progress Billing Invoice for ' . $organization->name],
        ];

        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();
        $orders = SalesOrder::organizationWide()->get();
        $taxcodes = Taxcode::all();
        $taxcodes->prepend(['id' => 0, 'atc_entry' => 'Select..']);

        return view(
            userSide() . '.inflows.progress-billing-invoices.edit',
            compact('breadcrumbs', 'organization', 'orders', 'taxcodes', 'customers', 'projects', 'inv')
        );
    }

    public function update(InvoiceUpdateRequest $request, $cipher)
    {
        $isValidJson = Str::isJson($request->invLines);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Progress Billing Invoice items contain invalid format.');
        }

        $isValidJson = Str::isJson($request->downpayments);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Downpayment items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $invoice = Invoice::where('code', vaultout($cipher))->first();
            $this->authorize('update', $invoice, Invoice::class);
            $invoice->category = 'progress-billing';

            $this->updateInvoice($invoice, $request);
            DB::commit();

            return redirect()->route('portal.progress-billing-invoices.show', vaultin($invoice->code))->with('success', 'Progress Billing Invoice saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.progress-billing-invoices.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = vaultout($cipher);
        $invoice = Invoice::where('code', $decipher)->first();
        $this->authorize('view', $invoice, Invoice::class);

        if ($invoice && $invoice->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.progress-billing-invoices.index'), 'name'=>'Progress Billing Invoices'],
                ['name'=>   'Progress Billing Invoice Entry details'],
            ];

            if ($invoice->signatories->count() > 0) {
                $signatories = $invoice->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'progress-billing-invoices')->get()->sortBy('level');
            }
            $statuses = listStatuses('progress-billing-invoices', $invoice);
            $activities = Activity::where('subject_type', Invoice::class)
                ->where('subject_id', $invoice->id)
                ->get();

            return view('portal.inflows.progress-billing-invoices.show', compact('breadcrumbs', 'organization', 'cipher', 'statuses', 'invoice', 'activities', 'signatories'));
        } else {
            return redirect()->route('portal.progress-billing-invoices.index')
                ->with('danger', 'Invalid invoice entry..');
        }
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
        $invoice = Invoice::whereCode(vaultout($cipher))->firstOrFail();
        if ($invoice) {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => 'Progress Billing Invoice sent to client for review',
            ]);
            $invoice->statusFlags()->save($status);
            tracelog($invoice, 'sent to client for review');
            Notification::send($invoice->creator, new StatusChangedNotification($invoice));
        }

        return redirect()->route(userSide() . '.progress-billing-invoices.show', $cipher)
        ->withSuccess('Progress Billing Invoice has been marked as sent to client.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);
        $this->uploadForm($cipher);

        return redirect()->route(userSide() . '.progress-billing-invoices.show', $cipher)->withSuccess('Progress Billing Invoice form file has been uploaded.');
    }

    public function uploadCert(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);
        $this->uploadForm($cipher, 0, 'EWT 2307 Tax certificate file');

        $invoice = Invoice::whereCode(vaultout($cipher))->firstOrFail();
        if ($invoice) {
            $status = new StatusFlag([
                'name' => 'Tax certificate on-hand',
                'remarks' => 'EWT 2307 Tax certificate file has been uploaded to invoice',
            ]);
            $invoice->statusFlags()->save($status);
            tracelog($invoice, 'uploaded EWT 2307 Tax certificate file');
            Notification::send($invoice->creator, new StatusChangedNotification($invoice));
        }

        return redirect()->route(userSide() . '.progress-billing-invoices.show', $cipher)->withSuccess('EWT 2307 Tax certificate file has been uploaded.');
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', Invoice::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.progress-billing-invoices.index'), 'name'=>'Invoices'],
            ['name'=>'Progress Billing Invoices Archives for ' . $organization->name],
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
        $this->authorize('force-delete', $invoice, Invoice::class);
        foreach ($invoice->downpayments() as $dw) {
            $dw->delete();
        }

        $invoice->forceDelete();

        return redirect()->route('portal.progress-billing-invoices.archives')
                ->with('success', 'Progress Billing Invoice entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('force-delete-any', Invoice::class);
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
