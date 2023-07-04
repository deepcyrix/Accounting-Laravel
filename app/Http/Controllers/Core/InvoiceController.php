<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Inflows\Downpayment;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\ItemBreakdown;
use App\Models\MediaFile;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use Illuminate\Support\Facades\Notification;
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
        if ($project) {
            $inv->project_id = $project->id;
        } else {
            $project = Project::create([
                'name' => $request->project_id,
            ]);
            tracelog($project, 'created');
            $inv->project_id = $project->id;
        }

        $inv->tax_code_id = $request->tax_code_id;
        $inv->creator_id = auser()->id;

        $inv->subtotal = $request->subtotal;
        $inv->subtotal_sales = $request->subtotalSales;

        if ($request->tax_code_id) {
            $inv->ewt = $request->ewt;
            $inv->total_lewt = $request->totalDue;
        }
        $inv->vatable = $request->vatable;
        $inv->vatx = $request->vatx;
        $inv->vatz = $request->vatz;
        $inv->vat = $request->vat;
        $inv->total = $request->total;
        $inv->balance = $request->totalDue;

        $inv->private_notes = $request->private_notes;
        $inv->public_notes = $request->public_notes;
        $inv->save();

        if ($request->invStatus == 'draft') {
            $status = new StatusFlag([
                'name' => 'Draft',
                'remarks' => 'Invoice draft created',
            ]);
            $inv->statusFlags()->save($status);
            tracelog($inv, 'drafted');
        } else {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => 'Invoice sent to client for review',
            ]);
            $inv->statusFlags()->save($status);
            tracelog($inv, 'sent to client for review');
        }

        $invItems = json_decode($request->invLines);
        $count = $invItems ? count($invItems) : 0;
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
                if ($countBrk > 0) {
                    foreach ($invs->breakdowns as $brk) {
                        if (isset($brk->brk_desc, $brk->brk_qty)) {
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
        if ($project) {
            $inv->project_id = $project->id;
        } else {
            $project = Project::create([
                'name' => $request->project_id,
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

        if ($request->invStatus == 'draft') {
            $status = new StatusFlag([
                'name' => 'Draft',
                'remarks' => 'Invoice draft updated',
            ]);
            $inv->statusFlags()->save($status);
            tracelog($inv, 'draft updated');
        } else {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => 'Invoice sent to client for review',
            ]);
            $inv->statusFlags()->save($status);
            tracelog($inv, 'sent to client for review');
        }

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
                        'vat_type' => $invs->vat_type,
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
        $count = $downitems ? count($downitems) : 0;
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
                    'type' => $isForm ? 'ff' : 'sf',
                    'remarks' => $remarks,
                    'creator_id' => auser()->id
                ]);
                $invoice->attachments()->save($media);
            }
            tracelog($invoice, 'uploaded with form file');
        }
    }

    public function submit($cipher)
    {
        $invoice = Invoice::whereCode(vaultout($cipher))->firstOrFail();
        if ($invoice) {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => 'Invoice sent to client for review',
            ]);
            $inv->statusFlags()->save($status);
            tracelog($inv, 'sent to client');
        }

        return redirect()->route(userSide() . '.sales-orders.show', $cipher)->withSuccess('Invoice Entry has been marked as sent to client.');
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
