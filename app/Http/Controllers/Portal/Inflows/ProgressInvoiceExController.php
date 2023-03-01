<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Controller;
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

class ProgressInvoiceExController extends Controller
{
    public function create()
    {
        $this->authorize('create', Invoice::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=> '/', 'name'=>'Home'],
            ['name'=> 'Documents'],
            ['link'=> route('portal.progress-billing-invoices.index'), 'name'=>'Progress Billing Invoices'],
            ['name'=> 'Create VAT Exclusive Progress Billing Invoice for ' . $org->name],
        ];

        $customers = Customer::organizationWide()->get();
        //$address = Address::clientAddress()->first();
        $projects = Project::organizationWide()->get();

        return view(
            'portal.inflows.progress-billing-invoices.createEx',
            compact('breadcrumbs', 'org', 'customers', 'projects')
        );
    }

    public function store(InvoiceExStoreRequest $request)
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
            $org = auser()->organization;
            $inv = new Invoice();
            $inv->category = 'progress-billing';
            $inv->organization_id = $org->id;
            $inv->inv_date = $request->inv_date;
            $inv->due_date = $request->due_date;
            $inv->customer_id = $request->customer_id;
            $inv->sales_order_id = $request->sales_order_id;
            $inv->status = $request->invStatus;
            $inv->type = 'ExVAT';
            $inv->project_id = $request->project_id;

            $inv->subtotal = $request->subtotal;
            $inv->vat = $request->vat;
            $inv->total = $request->total;
            $inv->balance = $request->totalDue;

            $inv->private_notes = $request->private_notes;
            $inv->public_notes = $request->public_notes;
            $inv->save();

            $invItems = json_decode($request->invLines);
            $count = count($invItems);
            if ($count > 0) {
                foreach ($invItems as $invs) {
                    $invi = new InvoiceItem();
                    $invi->invoice_id = $inv->id;
                    $invi->item = $invs->item;
                    $invi->description = $invs->description;
                    $invi->qty = $invs->quantity;
                    $invi->unit_cost = $invs->unit_cost;
                    $invi->subtotal = $invs->subtotal;
                    $invi->save();
                    foreach ($invs->breakdowns as $brk) {
                        $bri = new ItemBreakdown();
                        $bri->invoice_item_id = $invi->id;
                        $bri->description = $brk->brk_desc;
                        $bri->qty = $brk->brk_qty;
                        $bri->save();
                    }
                }
            }

            $downitems = json_decode($request->downpayments);
            $count = count($downitems);
            if ($count > 0) {
                $totalDown = 0;
                foreach ($downitems as $di) {
                    $dwn = new Downpayment();
                    $dwn->invoice_id = $inv->id;
                    $dwn->description = $di->dwn_desc;
                    $dwn->amount = $di->dwn_amt;
                    $dwn->amt_percentage = $di->dwn_percent;
                    $dwn->save();
                    $totalDown += $di->dwn_amt;
                }
                $inv->ptd = $totalDown;
                $inv->save();
            }

            if ($inv->status == 'draft') {
                $inv->drafted_date = date('Y-m-d H:i:s');
                $inv->save();
            // activity()
                //     ->performedOn($inv)
                //     ->useLog('inv')
                //     ->causedBy(auser()->id)
                //     ->log('drafted');
            } else {
                //$recipient = User::find($request->approver_id);
                $inv->submitted_date = date('Y-m-d H:i:s');
                //$inv->approver_id = $recipient->id;
                $inv->save();
                // activity()
                //     ->performedOn($inv)
                //     ->useLog('inv')
                //     ->causedBy(auser()->id)
                //     ->log('submitted');
                // $details = [
                //     'full_name' => $recipient->full_name,
                //     'code' => $ca->code
                // ];
                // dispatch(new SendSubmittedCashAdvanceEmail($recipient->email, $details));
                // Notification::send($recipient, new CashAdvanceForApprovalNotification($ca));
            }
            DB::commit();

            return redirect()->route('portal.progress-billing-invoices.showEx', vaultin($inv->code))->with('success', 'VAT Exclusive invoice saved!');
            //return redirect()->route('portal.progress-billing-invoices.index');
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
                ['name'=>   'Exclusive Progress Billing Invoice Entry details'],
            ];
            $activities = Activity::where('subject_type', Invoice::class)
                ->where('subject_id', $invoice->id)
                ->get();

            return view('portal.inflows.progress-billing-invoices.showEx', compact('breadcrumbs', 'org', 'invoice', 'activities'));
        } else {
            return redirect()->route('portal.progress-billing-invoices.index')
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
            ['link'=> route('portal.progress-billing-invoices.index'), 'name'=>'Progress Billing Invoices'],
            ['name'=> 'Edit Progress Billing Invoice Entry for ' . $org->name . ' #' . $inv->code],
        ];

        $customers = Customer::organizationWide()->get();
        //$address = Address::clientAddress()->first();
        $projects = Project::organizationWide()->get();

        return view(
            'portal.inflows.progress-billing-invoices.editEx',
            compact('breadcrumbs', 'org', 'inv', 'customers', 'projects')
        );
    }

    public function update(InvoiceExUpdateRequest $request, $cipher)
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
            $inv->status = $request->invStatus;
            $inv->type = 'ExVAT';
            $inv->project_id = $request->project_id;

            $inv->subtotal = $request->subtotal;
            $inv->vat = $request->vat;
            $inv->total = $request->total;
            $inv->balance = $request->totalDue;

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
                            'item' => $invs->item,
                            'description' => $invs->description,
                            'qty' => $invs->quantity,
                            'unit_cost' => $invs->unit_cost,
                            'subtotal' => $invs->subtotal,
                        ]
                    );
                    foreach ($invs->breakdowns as $brk) {
                        $bri = ItemBreakdown::updateOrCreate(
                            ['id' => $brk->id ?? ''],
                            [
                                'invoice_item_id' => $invi->id,
                                'description' => $brk->brk_desc,
                                'qty' => $brk->brk_qty,
                            ]
                        );
                    }
                }
            }

            $downitems = json_decode($request->downpayments);
            $count = count($downitems);
            if ($count > 0) {
                $totalDown = 0;
                foreach ($downitems as $di) {
                    $dwn = Downpayment::updateOrCreate(
                        ['id'=> $di->id ?? ''],
                        [
                            'invoice_id'=> $inv->id,
                            'description'=> $di->dwn_desc,
                            'amount'=> $di->dwn_amt,
                            'amt_percentage'=> $di->dwn_percent,
                        ]
                    );
                    $totalDown += $di->dwn_amt;
                }
                $inv->ptd = $totalDown;
                $inv->save();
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
                //$recipient = User::find($request->approver_id);
                $inv->submitted_date = date('Y-m-d H:i:s');
                //$inv->approver_id = $recipient->id;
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

            return redirect()->route('portal.progress-billing-invoices.showEx', vaultin($inv->code))->with('success', 'VAT Exclusive invoice saved!');
            //return redirect()->route('portal.progress-billing-invoices.index');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.progress-billing-invoices.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function removeItem($id)
    {
        $item = InvoiceItem::find($id);
        $item->itemBreakdowns()->delete();
        $item->delete();

        return response()->json('success');
    }

    public function removeBreak($id)
    {
        $item = ItemBreakdown::find($id);
        $item->delete();

        return response()->json('success');
    }

    public function removeDown($id)
    {
        $item = Downpayment::find($id);
        $item->delete();

        return response()->json('success');
    }
}
