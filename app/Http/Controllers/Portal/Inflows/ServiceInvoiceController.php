<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Core\InvoiceController;
use App\Http\Requests\Portal\InvoiceStoreRequest;
use App\Http\Requests\Portal\InvoiceUpdateRequest;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\Project;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\SalesOrderStatus;
use App\Models\MediaFile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;
use Str;

class ServiceInvoiceController extends InvoiceController
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Invoice::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Documents'],
            ['name' => 'Service Invoices for ' . $org->name],
        ];

        $customers = Customer::organizationWide()->get();
        $search = $request->get('search', '');
        $invoices = Invoice::organizationWide()
            ->whereCategory('service')
            ->search($search)
            ->sortable()
            ->latest();

        $invoices = setSessionDateRangePaginate($request, 'invoices', $invoices, 'inv_date');

        if ($request->ajax()) {
            return view('portal.inflows.service-invoices.table', compact('invoices'));
        }

        return view('portal.inflows.service-invoices.index', compact('breadcrumbs', 'org', 'invoices', 'customers'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', Invoice::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link' => route('portal.service-invoices.index'), 'name'=>'Service Invoices'],
            ['name'=>'Create Service Invoice for ' . $organization->name],
        ];

        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();
        $orders = SalesOrder::organizationWide()->get();

        if ($request->has('soid')) {
            $soid_cipher = $request->soid;
            $order = SalesOrder::whereCode(vaultout($soid_cipher))->first();
            $invoice = Invoice::where('sales_order_id', $order->id)->first();

            if($invoice){
                return redirect()->route(userSide(). '.service-invoices.show', $soid_cipher)->withDanger('Cannot create service invoice for this service order entry.');
            } else {
                if($order->currentStatus()->name == 'Approved by client'){
                    return view(userSide(). '.inflows.service-invoices.create-wjo', compact('breadcrumbs', 'soid_cipher', 'order', 'organization', 'customers', 'projects'));
                } else {
                    return redirect()->back()->withDanger('Cannot create service invoice for this service order entry.');
                }
            }
        }

        return view(userSide(). '.inflows.service-invoices.create', compact('breadcrumbs', 'organization', 'orders', 'customers', 'projects'));
    }

    public function store(InvoiceStoreRequest $request)
    {
        $this->authorize('create', Invoice::class);
        $isValidJson = Str::isJson($request->invLines);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Service Invoice items contain invalid format.');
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
            $invoice->category = 'service';
            $order = SalesOrder::whereCode(vaultout($request->sales_order_id))->firstOrFail();
            if ($order) {
                $invoice->sales_order_id = $order->id;
                $orderStatus = new SalesOrderStatus();
                $orderStatus->sales_order_id = $order->id;
                tracelog($order, 'marked with service invoices created');
                $orderStatus->status = 'With service invoice';
                $orderStatus->note = 'Job Order has been marked with service invoices created';
                $orderStatus->save();
            }
            $this->storeInvoice($invoice, $request);
            DB::commit();

            return redirect()->route('portal.service-invoices.show', vaultin($invoice->code))->with('success', 'VAT Exclusive invoice saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.service-invoices.index')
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
                ['link'=> route('portal.service-invoices.index'), 'name'=>'Service Invoices'],
                ['name'=>   'Service Invoice Entry details'],
            ];
            $activities = Activity::where('subject_type', Invoice::class)
                ->where('subject_id', $invoice->id)
                ->get();

            return view('portal.inflows.service-invoices.show', compact('breadcrumbs', 'organization', 'invoice', 'activities'));
        } else {
            return redirect()->route('portal.service-invoices.index')
                ->with('danger', 'Invalid invoice entry..');
        }
    }

    public function destroy($id)
    {
        $invoice = Invoice::organizationWide()
            ->where('id', $id)->first();
        $this->authorize('delete', $invoice, Invoice::class);
        $invoice->delete();

        return redirect()->route('portal.service-invoices.index')
                ->with('success', 'Service Invoice entry deleted!');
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

        return redirect()->route('portal.service-invoices.index')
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
            return redirect()->route('portal.service-invoices.showEx', vaultin($inv->code))->withSuccess('Service Invoice Entry has been submitted for printing.');
        }
        if ($inv->type == 'IncVAT') {
            return redirect()->route('portal.service-invoices.showInc', vaultin($inv->code))->withSuccess('Service Invoice Entry has been submitted for printing.');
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
            return redirect()->route('portal.service-invoices.showEx', $cipher)->withSuccess('Service Invoice offline file has been uploaded.');
        }
        if ($inv->type == 'IncVAT') {
            return redirect()->route('portal.service-invoices.showInc', $cipher)->withSuccess('Service Invoice offline file has been uploaded.');
        }
    }

    public function archives(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('portal.service-invoices.index'), 'name'=>'Invoices'],
            ['name'=>'Service Invoices Archives for ' . $org->name],
        ];
        $search = $request->get('search', '');

        $invoices = Invoice::organizationWide()
            ->onlyTrashed()
            ->whereCategory('service')
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.inflows.service-invoices.table', compact('invoices'));
        }

        return view('portal.inflows.service-invoices.archives', compact('breadcrumbs', 'invoices'));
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

        return redirect()->route('portal.service-invoices.archives')
                ->with('success', 'Service Invoice entry deleted!');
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

        return redirect()->route('portal.service-invoices.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $inv = Invoice::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $inv, Invoice::class);
        $inv->restore();

        session()->flash('success', 'Service Invoice entry has been restored successfully!');

        return redirect()->route('portal.service-invoices.archives');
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

        return redirect()->route('portal.service-invoices.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
