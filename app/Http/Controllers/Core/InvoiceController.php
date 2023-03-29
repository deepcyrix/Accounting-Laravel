<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use App\Models\Project;
use App\Models\Inflows\Downpayment;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceStatus;
use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\ItemBreakdown;
use Illuminate\Http\Request;
use DB;
use Str;

class InvoiceController extends Controller
{
    protected function storeInvoice($inv, $request)
    {
        $inv->organization_id = auser()->active_organization_id;
        $inv->inv_date = $request->inv_date;
        $inv->due_date = $request->due_date;
        $inv->customer_id = $request->customer_id;
        
        $project = Project::find($request->project_id);
        if($project){
            $inv->project_id = $project->id;
        } else {
            $project = Project::create([
                'name' => $request->project_id
            ]);
            $inv->project_id = $project->id;
        }

        $inv->tax_code_id = $request->tax_code_id;
        $inv->creator_id = auser()->id;

        $inv->subtotal = $request->subtotal;
        $inv->vatable = $request->vatable;
        $inv->vatx = $request->vatx;
        $inv->vatz = $request->vatz;
        $inv->vat = $request->vat;
        $inv->total = $request->total;
        $inv->balance = $request->totalDue;

        $inv->private_notes = $request->private_notes;
        $inv->public_notes = $request->public_notes;
        $inv->save();

        $invStatus = new InvoiceStatus();
        $invStatus->invoice_id = $inv->id;
        if($request->invStatus == 'draft'){
            tracelog($inv, 'drafted');
            $invStatus->status = 'Draft';
            $invStatus->note = 'Invoice draft created';
        } else {
            tracelog($inv, 'sent to client for review');
            $invStatus->status = 'Sent to client';
            $invStatus->note = 'Invoice sent to client for review';
        }
        $invStatus->save();

        $invItems = json_decode($request->invLines);
        $count =  $invItems ? count($invItems) : 0;
        if ($count > 0) {
            foreach ($invItems as $invs) {
                $invi = new InvoiceItem();
                $invi->invoice_id = $inv->id;
                $invi->item = $invs->item;
                $invi->description = $invs->description;
                $invi->qty = $invs->quantity;
                $invi->unit_cost = $invs->unit_cost;
                $invi->subtotal = $invs->subtotal;
                $invi->vat_type = $invs->vat_type;
                $invi->save();
                $countBrk = count($invs->breakdowns);
                if($countBrk > 0){
                    foreach ($invs->breakdowns as $brk) {
                        if(isset($brk->brk_desc, $brk->brk_qty)){
                            $bri = new ItemBreakdown();
                            $bri->invoice_item_id = $invi->id;
                            $bri->description = $brk->brk_desc;
                            $bri->qty = $brk->brk_qty;
                            $bri->save();
                        }
                        //suppose to cancel the whole process
                        // else{
                            
                        //     return redirect()->back()
                        //     ->with('danger', 'item breakdowns contain invalid format.')
                        //     ->withInput();
                        // }
                        
                    }
                }
            }
        }

        $downitems = json_decode($request->downpayments);
        $count = $downitems ? count($downitems) : 0;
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
    }

    protected function updateInvoice($inv, $request)
    {
        $inv->organization_id = auser()->active_organization_id;
        $inv->inv_date = $request->inv_date;
        $inv->due_date = $request->due_date;
        $inv->customer_id = $request->customer_id;
        
        $project = Project::find($request->project_id);
        if($project){
            $inv->project_id = $project->id;
        } else {
            $project = Project::create([
                'name' => $request->project_id
            ]);
            $inv->project_id = $project->id;
        }

        $inv->tax_code_id = $request->tax_code_id;
        $inv->creator_id = auser()->id;

        $inv->subtotal = $request->subtotal;
        $inv->vatable = $request->vatable;
        $inv->vatx = $request->vatx;
        $inv->vatz = $request->vatz;
        $inv->vat = $request->vat;
        $inv->total = $request->total;
        $inv->balance = $request->totalDue;

        $inv->private_notes = $request->private_notes;
        $inv->public_notes = $request->public_notes;
        $inv->save();

        $invStatus = new InvoiceStatus();
        $invStatus->invoice_id = $inv->id;
        if($request->invStatus == 'draft'){
            tracelog($inv, 'drafted');
            $invStatus->status = 'Draft';
            $invStatus->note = 'Invoice draft updated';
        } else {
            tracelog($inv, 'sent to client for review');
            $invStatus->status = 'Sent to client';
            $invStatus->note = 'Invoice sent to client for review';
        }
        $invStatus->save();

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
                        'vat_type' => $invs->vat_type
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

    }

    protected function storeInvoiceEx($inv, $request)
    {
        $inv->organization_id = auser()->active_organization_id;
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
        } else {
            $inv->submitted_date = date('Y-m-d H:i:s');
            $inv->save();
        }
    }

    protected function updateInvoiceEx($inv, $request)
    {
        $inv->organization_id = auser()->active_organization_id;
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
            // activity()
            //     ->performedOn($inv)
            //     ->useLog('inv')
            //     ->causedBy(auser()->id)
            //     ->log('drafted');
        } else {
            $inv->submitted_date = date('Y-m-d H:i:s');
            $inv->save();
            // activity()
            //     ->performedOn($inv)
            //     ->useLog('inv')
            //     ->causedBy(auser()->id)
            //     ->log('submitted');
        }
    }

    protected function storeInvoiceInc($inv, $request)
    {
        $inv->organization_id = auser()->active_organization_id;
        $inv->inv_date = $request->inv_date;
        $inv->due_date = $request->due_date;
        $inv->customer_id = $request->customer_id;
        $inv->sales_order_id = $request->sales_order_id;
        $inv->ptd = $request->ptd;
        $inv->type = 'IncVAT';
        $inv->status = $request->invStatus;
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
            $inv->submitted_date = date('Y-m-d H:i:s');
            $inv->save();
        }
    }

    protected function updateInvoiceInc($inv, $request)
    {
        $inv->organization_id = auser()->active_organization_id;
        $inv->inv_date = $request->inv_date;
        $inv->due_date = $request->due_date;
        $inv->customer_id = $request->customer_id;
        $inv->sales_order_id = $request->sales_order_id;
        $inv->ptd = $request->ptd;
        $inv->type = 'IncVAT';
        $inv->status = $request->invStatus;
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
            // activity()
            //     ->performedOn($inv)
            //     ->useLog('inv')
            //     ->causedBy(auser()->id)
            //     ->log('drafted');
        } else {
            $inv->submitted_date = date('Y-m-d H:i:s');
            $inv->save();
            // activity()
            //     ->performedOn($inv)
            //     ->useLog('inv')
            //     ->causedBy(auser()->id)
            //     ->log('submitted');
        }
    }

    protected function uploadForm($cipher, $isForm = true, $remarks = null)
    {
        $invoice = Invoice::whereCode(vaultout($cipher))->firstOrFail();
        if ($invoice) {
            $uuid = Str::uuid();
            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('invoices/' . $invoice->organization->code, $path);
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => $isForm? 'ff':'sf',
                    'remarks' => $remarks
                ]);
                $invoice->attachments()->save($media);
            }
            tracelog($invoice, 'uploaded form file');
        }
    }

    public function submit($cipher)
    {
        $invoice = Invoice::whereCode(vaultout($cipher))->firstOrFail();
        if ($invoice) {
            $orderStatus = new InvoiceStatus();
            $orderStatus->sales_order_id = $order->id;
            tracelog($order, 'sent to client for review');
            $orderStatus->status = 'Sent to client';
            $orderStatus->note = 'Invoice sent to client for review';
            $orderStatus->save();
        }

        return redirect()->route(userSide().'.sales-orders.show', $cipher)->withSuccess('Invoice Entry has been marked as sent to client.');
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
