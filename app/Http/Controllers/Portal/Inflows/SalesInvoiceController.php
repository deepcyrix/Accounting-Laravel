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

class SalesInvoiceController extends InvoiceController
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Invoice::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Documents'],
            ['name' => 'Sales Invoices for ' . $organization->name],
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
            ->whereCategory('sales')
            ->statusSort($status, $listedStatus)
            ->search($search)
            ->sortable()
            ->latest();

        $invoices = setSessionDateRangePaginate($request, 'invoices', $invoices, 'inv_date');
        $request->session()->put('category', 'sales');

        if ($request->ajax()) {
            return view('portal.inflows.sales-invoices.table', compact('invoices'));
        }

        return view('portal.inflows.sales-invoices.index', compact('breadcrumbs', 'organization', 'invoices', 'customers', 'listedStatus'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Invoice::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link' => route('portal.sales-invoices.index'), 'name'=>'Sales Invoices'],
            ['name'=>'Create Sales Invoice for ' . $organization->name],
        ];

        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'sales-invoices')->get()->sortBy('level');
        $projects = Project::organizationWide()->get();
        $orders = SalesOrder::organizationWide()->get();
        $taxcodes = Taxcode::all();
        $taxcodes->prepend(['id' => 0, 'atc_entry' => 'Select..']);

        if ($request->has('soid')) {
            $soid_cipher = $request->soid;
            $order = SalesOrder::whereCode(vaultout($soid_cipher))->first();
            $invoice = Invoice::where('sales_order_id', $order->id)->first();

            if ($invoice) {
                return redirect()->route(userSide() . '.sales-invoices.show', $soid_cipher)->withDanger('Cannot create sales invoice for this sales order entry.');
            } else {
                if ($order->currentStatus()->name == 'Approved by client') {
                    return view(userSide() . '.inflows.sales-invoices.create-wso', compact('breadcrumbs', 'soid_cipher', 'order', 'taxcodes', 'organization', 'projects', 'signatories'));
                } else {
                    return redirect()->back()->withDanger('Cannot create sales invoice for this sales order entry.');
                }
            }
        }

        return view(userSide() . '.inflows.sales-invoices.create', compact('breadcrumbs', 'organization', 'orders', 'taxcodes', 'projects', 'signatories'));
    }

    public function store(InvoiceStoreRequest $request)
    {
        $this->authorize('create', Invoice::class);
        $isValidJson = Str::isJson($request->invLines);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Sales Invoice items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $invoice = new Invoice();
            $invoice->category = 'sales';
            $id = isset($request->sales_order_id) ? vaultout($request->sales_order_id) : null;
            $order = SalesOrder::where('code', $id)->first();
            if ($order) {
                $invoice->sales_order_id = $order->id;
                $status = new StatusFlag([
                    'name' => 'With sales invoice',
                    'remarks' => 'Sales Order has been marked with sales invoices created',
                ]);
                $order->statusFlags()->save($status);
                tracelog($order, 'marked with sales invoice created');
                Notification::send($order->creator, new StatusChangedNotification($order));
            }
            $this->storeInvoice($invoice, $request);
            DB::commit();

            return redirect()->route('portal.sales-invoices.show', vaultin($invoice->code))->with('success', 'Sales Invoice saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.sales-invoices.index')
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
            ['link' => route('portal.sales-invoices.index'), 'name'=>'Sales Invoices'],
            ['name'=>'Update Sales Invoice for ' . $organization->name],
        ];

        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();
        $orders = SalesOrder::organizationWide()->get();
        $taxcodes = Taxcode::all();
        $taxcodes->prepend(['id' => 0, 'atc_entry' => 'Select..']);

        return view(
            userSide() . '.inflows.sales-invoices.edit',
            compact('breadcrumbs', 'organization', 'orders', 'taxcodes', 'customers', 'projects', 'inv')
        );
    }

    public function update(InvoiceUpdateRequest $request, $cipher)
    {
        $isValidJson = Str::isJson($request->invLines);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Sales Invoice items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $invoice = Invoice::where('code', vaultout($cipher))->first();
            $this->authorize('update', $invoice, Invoice::class);
            $invoice->category = 'sales';
            $id = isset($request->sales_order_id) ? vaultout($request->sales_order_id) : null;
            $order = SalesOrder::where('code', $id)->first();
            if ($order) {
                $invoice->sales_order_id = $order->id;
                $status = new StatusFlag([
                    'name' => 'With sales invoice',
                    'remarks' => 'Sales Order has been marked with sales invoices updated',
                ]);
                $order->statusFlags()->save($status);
                tracelog($order, 'marked with sales invoice updated');
            }
            $this->updateInvoice($invoice, $request);
            DB::commit();

            return redirect()->route('portal.sales-invoices.show', vaultin($invoice->code))->with('success', 'Sales Invoice saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.sales-invoices.index')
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
                ['link'=> route('portal.sales-invoices.index'), 'name'=>'Sales Invoices'],
                ['name'=>   'Sales Invoice Entry details'],
            ];

            if ($invoice->signatories->count() > 0) {
                $signatories = $invoice->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'sales-invoices')->get()->sortBy('level');
            }

            $statuses = listStatuses('sales-invoices', $invoice);
            $activities = Activity::where('subject_type', Invoice::class)
                ->where('subject_id', $invoice->id)
                ->get();

            return view('portal.inflows.sales-invoices.show', compact('breadcrumbs', 'organization', 'cipher', 'statuses', 'invoice', 'activities', 'signatories'));
        } else {
            return redirect()->route('portal.sales-invoices.index')
                ->with('danger', 'Invalid invoice entry..');
        }
    }

    public function destroy($id)
    {
        $invoice = Invoice::organizationWide()
            ->where('id', $id)->first();
        $this->authorize('delete', $invoice, Invoice::class);
        $invoice->delete();

        return redirect()->route('portal.sales-invoices.index')
                ->with('success', 'Sales Invoice entry deleted!');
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

        return redirect()->route('portal.sales-invoices.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function submit($cipher)
    {
        $invoice = Invoice::whereCode(vaultout($cipher))->firstOrFail();
        if ($invoice) {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => 'Sales Invoice sent to client for review',
            ]);
            $invoice->statusFlags()->save($status);
            Notification::send($invoice->creator, new StatusChangedNotification($invoice));
            tracelog($invoice, 'sent to client for review');
        }

        return redirect()->route(userSide() . '.sales-invoices.show', $cipher)
            ->withSuccess('Sales Invoice has been marked as sent to client.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);
        $this->uploadForm($cipher);

        return redirect()->route(userSide() . '.sales-invoices.show', $cipher)
            ->withSuccess('Sales Invoice form file has been uploaded.');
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
            Notification::send($invoice->creator, new StatusChangedNotification($invoice));
            tracelog($invoice, 'uploaded EWT 2307 Tax certificate file');
        }

        return redirect()->route(userSide() . '.sales-invoices.show', $cipher)
            ->withSuccess('EWT 2307 Tax certificate file has been uploaded.');
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', Invoice::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.sales-invoices.index'), 'name'=>'Invoices'],
            ['name'=>'Sales Invoices Archives for ' . $organization->name],
        ];
        $search = $request->get('search', '');

        $invoices = Invoice::organizationWide()
            ->onlyTrashed()
            ->whereCategory('sales')
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.inflows.sales-invoices.table', compact('invoices'));
        }

        return view('portal.inflows.sales-invoices.archives', compact('breadcrumbs', 'invoices'));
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

        return redirect()->route('portal.sales-invoices.archives')
                ->with('success', 'Sales Invoice entry deleted!');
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

        return redirect()->route('portal.sales-invoices.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $inv = Invoice::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $inv, Invoice::class);
        $inv->restore();

        session()->flash('success', 'Sales Invoice entry has been restored successfully!');

        return redirect()->route('portal.sales-invoices.archives');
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

        return redirect()->route('portal.sales-invoices.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
