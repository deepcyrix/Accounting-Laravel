<?php

namespace App\Http\Controllers\Inflows;

use App\Http\Controllers\Controller;
use App\Models\Inflows\CollectionHistory;
use App\Models\Inflows\Invoice;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class CollectionHistoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'cipher' => 'required|string',
            'date' => 'required|date',
            'amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'type' => 'required|string|in:'.implode(",", CollectionHistory::ALLOWED_COLLECTIBLE_TYPES),
            'reference' => 'required|string',
            'remarks' => 'nullable|string',
            'inv_type' => 'string|in:sales-invoices,service-invoices,progress-billing-invoices',
        ]);

        $invoice = Invoice::whereCode(decrypt($request->cipher))->firstOrFail();
        if ($invoice) {
            if ($invoice->currentStatus()->name == 'Fully collected') {
                return redirect()
                    ->route(userside().'.'.$request->inv_type.'.show', $request->cipher)
                    ->withWarning("The collection process for invoice #$invoice->code has already been completed.");
            }
            else{
                $ch = CollectionHistory::create([
                    // 'invoice_id' => $invoice->id,
                    'customer_id' => $invoice->customer->id ?? null,
                    'date' => $request->date,
                    'type' => $request->type,
                    'amount' => $request->amount,
                    'reference' => $request->reference,
                    'remarks' => $request->remarks,
                    'credit' => $request->credit,
                ]);
                $invoice->histories()->attach($ch->id, ['amount' => $request->amount_paid]);
                $balanceLeft = floatval($invoice->balance) - floatval($request->amount_paid);
                $invoice->collection_status = 'partial';
                $invoice->ptd = $invoice->histories->sum('pivot.amount');
                $invoice->balance = $balanceLeft;
                $invoice->save();
    
                $status = new StatusFlag([
                    'name' => 'Partially collected',
                    'remarks' => "Invoice was set to partially collected with reference ID $ch->reference",
                ]);
                $invoice->statusFlags()->save($status);
                tracelog($invoice, 'set to partially collected');
                if ($invoice->statusFlags()->where('name', 'Partially collected')->count() == 1) {
                    Notification::send($invoice->creator, new StatusChangedNotification($invoice));
                }
    
                if ($balanceLeft <= 0) {
                    $invoice->ptd = $invoice->histories->sum('pivot.amount');
                    $invoice->collection_status = 'paid';
                    $invoice->balance = 0;
                    $invoice->save();
    
                    $status = new StatusFlag([
                        'name' => 'Fully collected',
                        'remarks' => 'Invoice was set to fully collected',
                    ]);
                    $invoice->statusFlags()->save($status);
                    tracelog($invoice, 'set to fully collected');
                    Notification::send($invoice->creator, new StatusChangedNotification($invoice));
                }
                $invoice->received();
    
                return redirect()
                    ->route(userside().'.'.$request->inv_type.'.show', $request->cipher)
                    ->withSuccess("Collection history for invoice #$invoice->code was added successfully!");
            }
        }
    }

    public function edit($cipher)
    {
        $decipher = decrypt($cipher);
        $history = CollectionHistory::find($decipher);

        return response()->json($history);
    }

    public function update(Request $request, $cipher)
    {
        $request->validate([
            'cipher' => 'required|string',
            'date' => 'required|date',
            'amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'type' => 'required|string|in:'.implode(",", CollectionHistory::ALLOWED_COLLECTIBLE_TYPES),
            'reference' => 'required|string',
            'remarks' => 'nullable|string',
            'inv_type' => 'string|in:sales-invoices,service-invoices,progress-billing-invoices',
        ]);
        $invoice = Invoice::whereCode(decrypt($request->cipher))->firstOrFail();

        if ($invoice) {
            $decipher = decrypt($cipher);
            $ch = CollectionHistory::find($decipher);
            $invoice->histories()->detach($ch);
            // $ch->invoice_id = $invoice->id;
            $ch->customer_id = $invoice->customer->id ?? null;
            $ch->date = $request->date;
            $ch->type = $request->type;
            $ch->amount = $request->amount;
            $ch->reference = $request->reference;
            $ch->remarks = $request->remarks;
            $ch->credit = $request->credit;
            $ch->save();

            // $invoice->histories()->save($ch);
            $invoice->histories()->attach($ch->id, ['amount' => $request->amount_paid]);
            $balanceLeft = floatval($invoice->total - $invoice?->ewt) - floatval($invoice->histories->sum('pivot.amount'));
            $invoice->collection_status = 'partial';
            // $invoice->ptd = floatval($invoice->ptd) + floatval($ch->amount);
            $invoice->ptd = $invoice->histories->sum('pivot.amount');
            $invoice->balance = $balanceLeft;
            $invoice->save();

            if ($invoice->ptd > $balanceLeft) {
                $invoice->ptd = floatval($invoice->histories->sum('amount')) - floatval($invoice->histories->sum('credit'));
                $invoice->save();
            }

            if ($balanceLeft != 0 && $invoice->currentStatus()->name == 'Fully collected') {
                // $current = $invoice->currentStatus();
                // $invoice->statusFlags()->where('id',$current->id)->dissociate();
                $status = new StatusFlag([
                    'name' => 'Partially collected',
                    'remarks' => "Invoice was set to partially collected with reference ID $ch->reference",
                ]);
                $invoice->statusFlags()->save($status);
                tracelog($invoice, 'set to partially collected');
            }

            if ($balanceLeft <= 0) {
                $invoice->collection_status = 'paid';
                $invoice->balance = 0;
                $invoice->save();

                $status = new StatusFlag([
                    'name' => 'Fully collected',
                    'remarks' => 'Invoice was set to fully collected',
                ]);
                $invoice->statusFlags()->save($status);
                tracelog($invoice, 'set to fully collected');
                // Notification::send($invoice->creator, new StatusChangedNotification($invoice));
            }

            return redirect()
                ->route(userside().'.'.$request->inv_type.'.show', $request->cipher)
                ->withSuccess("Collection history for invoice #$invoice->code was updated successfully!");
        }
    }
}
