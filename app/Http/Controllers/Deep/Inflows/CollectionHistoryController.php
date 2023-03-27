<?php

namespace App\Http\Controllers\Deep\Inflows;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceStatus;
use App\Models\Inflows\CollectionHistory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CollectionHistoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'cipher' => 'required|string',
            'date' => 'required|date',
            'amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'reference' => 'required|string',
            'remarks' => 'nullable|string',
            'inv_type' => 'string|in:sales-invoices,service-invoices,progress-billing-invoices'
        ]);

        $invoice = Invoice::whereCode(vaultout($request->cipher))->firstOrFail();
        if($invoice){
            $ch = CollectionHistory::create([
                'invoice_id' => $invoice->id,
                'date' => $request->date,
                'amount' => $request->amount,
                'reference' => $request->reference,
                'remarks' => $request->remarks,
            ]);
            $balanceLeft = floatval($invoice->balance) - floatval($ch->amount);
            $invoice->update([
                'collection_status' => 'partial',
                'ptd' => floatval($invoice->ptd) + floatval($ch->amount),
                'balance' => $balanceLeft,
            ]);

            $invStatus = new InvoiceStatus();
            $invStatus->invoice_id = $invoice->id;
            tracelog($invoice, 'set to partially collected');
            $invStatus->status = 'Partially collected';
            $invStatus->note = 'Invoice was set to partially collected with reference ID '. $ch->reference;
            $invStatus->save();

            if($balanceLeft <= 0){
                $invoice->update([
                    'collection_status' => 'paid',
                    'balance' => 0,
                ]);

                $invStatus = new InvoiceStatus();
                $invStatus->invoice_id = $invoice->id;
                tracelog($invoice, 'set to fully collected');
                $invStatus->status = 'Fully collected';
                $invStatus->note = 'Invoice was set to fully collected';
                $invStatus->save();
            }

            return redirect()->route(userSide().'.'.$request->inv_type.'.show', $request->cipher)
                ->withSuccess('Collection history for invoice #'. $invoice->code .' was added successfully!');
        }
    }
}
