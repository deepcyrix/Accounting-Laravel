<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Core\InvoiceController;
use App\Http\Requests\Portal\InvoiceExStoreRequest;
use App\Http\Requests\Portal\InvoiceExUpdateRequest;
//use App\Models\Address;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\Inflows\Downpayment;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\ItemBreakdown;
use App\Models\Project;
use App\Models\User;
use DB;
use Illuminate\Http\Request;
use Str;

class ServiceInvoiceExController extends InvoiceController
{
    public function create()
    {
        $this->authorize('create', Invoice::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.service-invoices.index'), 'name'=>'Service Invoices'],
            ['name'=> 'Create VAT Exclusive Service Invoice for ' . $org->name],
        ];

        $customers = Customer::organizationWide()->get();
        //$address = Address::clientAddress()->first();
        $projects = Project::organizationWide()->get();

        return view(
            'portal.inflows.service-invoices.createEx',
            compact('breadcrumbs', 'org', 'customers', 'projects')
        );
    }

    public function store(InvoiceExStoreRequest $request)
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
            $inv = new Invoice();
            $inv->category = 'service';
            $this->storeInvoiceEx($inv, $request);
            DB::commit();

            return redirect()->route('portal.service-invoices.showEx', vaultin($inv->code))->with('success', 'VAT Exclusive invoice saved!');
            //return redirect()->route('portal.service-invoices.index');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.service-invoices.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $org = auser()->organization;
        $decipher = vaultout($cipher);
        $invoice = Invoice::whereCode($decipher)->first();
        $this->authorize('view', $invoice, Invoice::class);

        if ($invoice && $invoice->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.service-invoices.index'), 'name'=>'Service Invoices'],
                ['name'=>   'Exclusive Service Invoice Entry details'],
            ];
            $activities = Activity::where('subject_type', Invoice::class)
                ->where('subject_id', $invoice->id)
                ->get();

            return view('portal.inflows.service-invoices.showEx', compact('breadcrumbs', 'org', 'invoice', 'activities'));
        } else {
            return redirect()->route('portal.service-invoices.index')
                ->with('danger', 'Invalid invoice entry..');
        }
    }

    public function edit($cipher)
    {
        $org = auser()->organization;
        $inv = Invoice::with('invoiceItems.itemBreakdowns')->whereCode(vaultout($cipher))->first();
        $this->authorize('update', $inv, Invoice::class);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.service-invoices.index'), 'name'=>'Service Invoices'],
            ['name'=> 'Edit Service Invoice Entry for ' . $org->name . ' #' . $inv->code],
        ];

        $customers = Customer::organizationWide()->get();
        //$address = Address::clientAddress()->first();
        $projects = Project::organizationWide()->get();

        return view(
            'portal.inflows.service-invoices.editEx',
            compact('breadcrumbs', 'org', 'inv', 'customers', 'projects')
        );
    }

    public function update(InvoiceExUpdateRequest $request, $cipher)
    {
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
            $decipher = vaultout($cipher);
            $inv = Invoice::organizationWide()->whereCode($decipher)->first();
            $this->authorize('update', $inv, Invoice::class);
            $inv->category = 'service';
            $this->updateInvoiceEx($inv, $request);
            DB::commit();

            return redirect()->route('portal.service-invoices.showEx', vaultin($inv->code))->with('success', 'VAT Exclusive invoice saved!');
            //return redirect()->route('portal.service-invoices.index');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.service-invoices.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }
}
