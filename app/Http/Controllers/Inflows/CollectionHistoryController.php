<?php

namespace App\Http\Controllers\Inflows;

use App\Http\Controllers\Controller;
use App\Models\Inflows\CollectionHistory;
use App\Models\Inflows\Invoice;
use App\Models\MediaFile;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class CollectionHistoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'cipher' => 'required|string',
            'date' => 'required|date',
            'amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'type' => 'required|string|in:'.implode(",", CollectionHistory::ALLOWED_COLLECTIBLE_TYPES),
            'reference' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:255',
            'inv_type' => 'string|in:sales-invoices,service-invoices,progress-billing-invoices',
            'other_notes' => 'nullable|string|max:255'
        ]);

        $invoice = Invoice::whereCode(decrypt($request->cipher))->firstOrFail();
        $current_status = $invoice->currentStatus()->name;
        if ($invoice) {
            if ($current_status == 'Fully collected') {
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
                    'other_notes' => $request->other_notes,
                    'creator_id' => auser()->id ?? null,
                ]);
                $invoice->histories()->attach($ch->id, ['amount' => $request->amount_paid]);
                $balanceLeft = round(floatval($invoice->balance) - floatval($request->amount_paid), 2);
                $invoice->collection_status = 'partial';
                $invoice->ptd = $invoice->histories->sum('pivot.amount');
                $invoice->balance = $balanceLeft;
                $invoice->save();
                $this->uploadFiles(encrypt($invoice->code), $request, $ch);
    
                if ($current_status != 'Partially collected') {
                    $status = new StatusFlag([
                        'name' => 'Partially collected',
                        'remarks' => "Invoice was set to partially collected with reference ID $ch->reference",
                    ]);
                    $invoice->statusFlags()->save($status);
                    tracelog($invoice, 'set to partially collected');
                    if ($invoice->statusFlags()->where('name', 'Partially collected')->count() == 1) {
                        Notification::send($invoice->creator, new StatusChangedNotification($invoice));
                    }
                }
    
                if ($balanceLeft <= 0) {
                    $invoice->ptd = $invoice->histories->sum('pivot.amount');
                    $invoice->collection_status = 'paid';
                    $invoice->balance = 0;
                    $invoice->save();
                    if($invoice->statusFlags->filter(fn($status) => $status->name === "Partially collected")->count() == 1){
                        $status = new StatusFlag([
                            'name' => 'Fully collected',
                            'remarks' => 'Invoice was set to fully collected',
                        ]);
                        $invoice->statusFlags()->save($status);
                        tracelog($invoice, 'set to fully collected');
                        Notification::send($invoice->creator, new StatusChangedNotification($invoice));
                    }
                    else if ($invoice->statusFlags->filter(fn($status) => $status->name === "Partially collected")->count() > 1) {
                        $partial_status = $invoice->currentStatus();
                        $partial_status->delete();
                        Notification::send($invoice->creator, new StatusChangedNotification($invoice));
                        tracelog($invoice, 'uploaded CWT 2307 Tax certificate file');
                    }
                }
                $invoice->received();
    
                return redirect()
                    ->route(userside().'.'.$request->inv_type.'.show', $request->cipher)
                    ->withSuccess("Collection history for invoice #$invoice->code was added successfully!");
            }
        }
    }

    protected function uploadFiles($cipher, $request, $collection, $isForm = false, $remarks = null)
    {
        $invoice = Invoice::whereCode(decrypt($cipher))->firstOrFail();
        if (request()->hasFile('attachments')) {
            $obfusedEntryCode = obfuscate($invoice->code);
            foreach ($request->file('attachments') as $file) {
                $obfusedId = obfuscate($collection->id);
                $uuid = Str::uuid();
                $ftype = $isForm ? 'ff' : 'sf';
                $basicName = filePrefix($uuid).$file->extension();
                $filename = obfuscate($invoice->organization->code)."/$request->inv_type/$obfusedEntryCode/collection-histories/$obfusedId/$ftype/".$basicName;
                $path = $filename;
                storeSftpFile($path, $file);
                $media = new MediaFile([
                    'name' => $basicName,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => $ftype,
                    'remarks' => $remarks,
                    'creator_id' => auser()->id,
                ]);
                $collection->attachments()->save($media);
                $collection->save();
            }
        }
    }


    public function destroy(Request $request, $id)
    {
        $invoice = Invoice::whereCode(decrypt($request->cipher))->with('histories')->firstOrFail();
        $history = CollectionHistory::with('invoice')->findOrFail(decrypt($id));
        $current_status = $invoice->currentStatus()->name;
        if($current_status == 'Fully collected'){
            $status = $invoice->currentStatus();
            $status->delete();
            tracelog($invoice, 'reverse to partially collected');
            // $invoice->currentStatus()->delete();
            // return redirect()
            //     ->route(userside().'.'.$request->inv_type.'.show', $request->cipher)
            //     ->withWarning("Collection history for invoice #$invoice->code was unable to be deleted if status is Fully Collected!");
        }
        
        if($current_status == 'Tax certificate on-hand') {
            $status = new StatusFlag([
                'name' => 'Partially collected',
                'remarks' => "Invoice was set to partially collected with reference ID $history->reference",
            ]);
            $invoice->statusFlags()->save($status);
            tracelog($invoice, 'reverse to partially collected');
        }

        $paid_to_date = $invoice->histories->where('id','=',$history->id)->sum('pivot.amount');
        $invoice->histories()->detach($history);
        $invoice->ptd = $invoice->histories->sum('pivot.amount');
        $invoice->balance = $invoice->balance + $paid_to_date;
        $invoice->saveQuietly();
        $history->delete();

        return redirect()
                ->route(userside().'.'.$request->inv_type.'.show', $request->cipher)
                ->withSuccess("Collection history for invoice #$invoice->code was deleted successfully!");
    }
}
