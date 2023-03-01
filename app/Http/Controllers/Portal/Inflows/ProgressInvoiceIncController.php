<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\InvoiceIncStoreRequest;
use App\Http\Requests\Portal\InvoiceIncUpdateRequest;
//use App\Models\Address;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\Perspective;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\InvoicePeriod;
use App\Models\Inflows\ServiceItem;
use App\Models\Project;
use App\Models\User;
use DB;
use Illuminate\Http\Request;
use Str;

class ProgressInvoiceIncController extends Controller
{
    public function create()
    {
        $this->authorize('create', Invoice::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.progress-billing-invoices.index'), 'name'=>'Progress Billing Invoices'],
            ['name'=> 'Create VAT Inclusive Progress Billing Invoice for ' . $org->name],
        ];

        $invoicePeriods = InvoicePeriod::all();
        $num = Invoice::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
        $invoiceNum = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        $projects = Project::organizationWide()->get();
        $serviceItems = ServiceItem::organizationWide()->incVat()->get();
        $customers = Customer::organizationWide()->get();
        //$address = Address::clientAddress()->first();

        return view(
            'portal.inflows.progress-billing-invoices.createInc',
            compact(
                'breadcrumbs',
                'org',
                'customers',
                'serviceItems',
                'invoicePeriods',
                'invoiceNum',
                'projects'
            )
        );
    }

    public function store(InvoiceIncStoreRequest $request)
    {
        $this->authorize('create', Invoice::class);
        $isValidJson = Str::isJson($request->invLines);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Progress Billing Invoice items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $org = auser()->organization;
            $inv = new Invoice();
            $inv->category = 'progress-billing';
            $inv->organization_id = $org->id;
            $inv->inv_date = $request->inv_date;
            $inv->due_date = $request->due_date;
            $inv->customer_id = $request->customer_id;
            $inv->sales_order_id = $request->sales_order_id;
            $inv->ptd = $request->ptd;
            $inv->type = 'IncVAT';
            $inv->status = $request->invStatus;
            // $inv->approver_id = $request->approver_id;
            $inv->project_id = $request->project_id;
            $inv->subtotal = $request->subtotal;
            $inv->vatable = $request->vatable;
            $inv->vatx = $request->vatx;
            $inv->vatz = $request->vatz;
            $inv->vat = $request->vat;
            $inv->total = $request->total;
            $inv->balance = $request->ptd > 0 ? floatval($request->total) - floatval($request->ptd) : 0;
            $inv->private_notes = $request->private_notes;
            $inv->public_notes = $request->public_notes;
            $inv->save();

            $invItems = json_decode($request->invLines);
            $count = count($invItems);
            if ($count > 0) {
                foreach ($invItems as $invs) {
                    $invi = new InvoiceItem();
                    $invi->invoice_id = $inv->id;
                    $invi->invoice_period_id = $invs->invoice_period_id;
                    $invi->service_item_id = $invs->item->id;
                    $invi->qty = $invs->quantity;
                    $invi->subtotal = $invs->subtotal;
                    $invi->save();
                }
            }

            if ($inv->status == 'draft') {
                $inv->drafted_date = date('Y-m-d H:i:s');
                $inv->save();
            } else {
                // $recipient = User::find($request->approver_id);
                $inv->submitted_date = date('Y-m-d H:i:s');
                // $inv->approver_id = $recipient->id;
                $inv->save();
                // $details = [
                //     'full_name' => $recipient->full_name,
                //     'code' => $ca->code
                // ];
                // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
                // Notification::send($recipient, new CashAdvanceForApprovalNotification($ca));
            }
            DB::commit();

            return redirect()->route('portal.progress-billing-invoices.showInc', vaultin($inv->code))
                ->with('success', 'VAT Inclusive invoice saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.progress-billing-invoices.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $org = auser()->organization;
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

            $perspectives = Perspective::all();
            // foreach($perspectives as $perspective){
            //     dd(json_encode($perspective->categories));
            //     foreach($perspective->categories as $cat){
            //         dd($cat->descendants);
            //     }
            // }
            $activities = Activity::where('subject_type', Invoice::class)
                ->where('subject_id', $invoice->id)
                ->get();

            return view('portal.inflows.progress-billing-invoices.showInc', compact('breadcrumbs', 'org', 'invoice', 'activities'));
        } else {
            return redirect()->route('portal.progress-billing-invoices.index')
                ->with('danger', 'Invalid invoice entry..');
        }
    }

    public function edit($cipher)
    {
        $org = auser()->organization;
        $inv = Invoice::with('invoiceItems.serviceItem')
            ->with('invoiceItems.invoicePeriod')
            ->whereCode(vaultout($cipher))
            ->first();
        $this->authorize('update', $inv, Invoice::class);
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.progress-billing-invoices.index'), 'name'=>'Progress Billing Invoices'],
            ['name'=> 'Edit Progress Billing Invoice Entry for ' . $org->name . ' #' . $inv->code],
        ];

        $invoicePeriods = InvoicePeriod::all();
        $num = Invoice::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
        $invoiceNum = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        $projects = Project::organizationWide()->get();
        $serviceItems = ServiceItem::organizationWide()->incVat()->get();
        $customers = Customer::organizationWide()->get();

        return view(
            'portal.inflows.progress-billing-invoices.editInc',
            compact(
                'breadcrumbs',
                'org',
                'inv',
                'customers',
                'serviceItems',
                'invoicePeriods',
                'invoiceNum',
                'projects'
            )
        );
    }

    public function update(InvoiceIncUpdateRequest $request, $cipher)
    {
        $isValidJson = Str::isJson($request->invLines);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Progress Billing Invoice items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $org = auser()->organization;
            $decipher = vaultout($cipher);
            $inv = Invoice::organizationWide()->where('code', $decipher)->first();
            $this->authorize('update', $inv, Invoice::class);
            $inv->category = 'progress-billing';
            $inv->organization_id = $org->id;
            $inv->inv_date = $request->inv_date;
            $inv->due_date = $request->due_date;
            $inv->customer_id = $request->customer_id;
            $inv->sales_order_id = $request->sales_order_id;
            $inv->ptd = $request->ptd;
            $inv->type = 'IncVAT';
            $inv->status = $request->invStatus;
            // $inv->approver_id = $request->approver_id;
            $inv->project_id = $request->project_id;
            $inv->subtotal = $request->subtotal;
            $inv->vatable = $request->vatable;
            $inv->vatx = $request->vatx;
            $inv->vatz = $request->vatz;
            $inv->vat = $request->vat;
            $inv->total = $request->total;
            $inv->balance = $request->ptd > 0 ? floatval($request->total) - floatval($request->ptd) : 0;
            $inv->private_notes = $request->private_notes;
            $inv->public_notes = $request->public_notes;
            $inv->save();

            $invItems = json_decode($request->invLines);
            $count = count($invItems);
            if ($count > 0) {
                foreach ($invItems as $invs) {
                    $invi = InvoiceItem::updateOrCreate(
                        ['id' => $invs->id ?? ''],
                        [
                            'invoice_id' => $inv->id,
                            'invoice_period_id' => $invs->invoice_period_id,
                            'service_item_id' => $invs->item,
                            'qty' => $invs->quantity,
                            'subtotal' => $invs->subtotal,
                        ]
                    );
                }
            }

            if ($inv->status == 'draft') {
                $inv->drafted_date = date('Y-m-d H:i:s');
                $inv->save();
                activity()
                    ->performedOn($inv)
                    ->useLog('inv')
                    ->causedBy(auser()->id)
                    ->log('drafted');
            } else {
                // $recipient = User::find($request->approver_id);
                $inv->submitted_date = date('Y-m-d H:i:s');
                // $inv->approver_id = $recipient->id;
                $inv->save();
                activity()
                    ->performedOn($inv)
                    ->useLog('inv')
                    ->causedBy(auser()->id)
                    ->log('submitted');
                // $details = [
                //     'full_name' => $recipient->full_name,
                //     'code' => $ca->code
                // ];
                // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
                // Notification::send($recipient, new CashAdvanceForApprovalNotification($ca));
            }
            DB::commit();

            return redirect()->route('portal.progress-billing-invoices.showInc', vaultin($inv->code))
                ->with('success', 'VAT Inclusive invoice saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.progress-billing-invoices.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }
}
