<?php

namespace App\Http\Controllers\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\CollectionHistoryStoreRequest;
use App\Models\Inflows\AcknowledgementReceipt;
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
    public function store(CollectionHistoryStoreRequest $request)
    {
        $invoice = Invoice::whereCode(decrypt($request->cipher))->firstOrFail();
        $current_status = $invoice->userFacingStatus()->name;
        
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
        if ($request->receipt_id) {
            $receipt = AcknowledgementReceipt::findOrFail($request->receipt_id);
            $amount_allocate = $request->amount_to_allocate;
            $receipt->histories()->attach($ch->id, ['amount' => $amount_allocate]);
        }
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

            $hasPartialStatus = $invoice->statusFlags()
                ->where('name', 'Partially collected')
                ->exists();
            $hasFullyCollectedStatus = $invoice->statusFlags()
                ->where('name', 'Fully collected')
                ->exists();

            if ($hasPartialStatus && ! $hasFullyCollectedStatus) {
                $taxCertificateStatus = $invoice->statusFlags()
                    ->where('name', 'Tax certificate on-hand')
                    ->latest('id')
                    ->first();

                $status = new StatusFlag([
                    'name' => 'Fully collected',
                    'remarks' => 'Invoice was set to fully collected',
                ]);
                $invoice->statusFlags()->save($status);
                tracelog($invoice, 'set to fully collected');

                if ($taxCertificateStatus) {
                    $taxCertificateStatus->delete();
                    $invoice->statusFlags()->save(new StatusFlag([
                        'name' => 'Tax certificate on-hand',
                        'date' => $taxCertificateStatus->date,
                        'remarks' => $taxCertificateStatus->remarks,
                        'creator_id' => $taxCertificateStatus->creator_id,
                    ]));
                    tracelog($invoice, 'restored tax certificate on-hand status after full collection');
                }

                Notification::send($invoice->creator, new StatusChangedNotification($invoice));
            }
        }
        $invoice->received();

        return redirect()
            ->route(userside().'.'.$request->inv_type.'.show', $request->cipher)
            ->withSuccess("Collection history for invoice #$invoice->code was added successfully!");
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
        $history = CollectionHistory::with(['invoice', 'acknowledgementReceipts'])->findOrFail(decrypt($id));

        if ($history->acknowledgementReceipts->count() > 0) {
            foreach ($history->acknowledgementReceipts as $receipt) {
                $history->acknowledgementReceipts()->detach($receipt);
            }
        }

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

        $currentPtd = $invoice->ptd - $paid_to_date;
        $actual_balance = $invoice->total - $invoice->ewt;
        $invoice->histories()->detach($history);
        
        $invoice->balance = $actual_balance - ($invoice->histories->sum('pivot.amount') - $paid_to_date);
        $invoice->ptd = $currentPtd;
        $invoice->saveQuietly();
        $history->delete();

        return redirect()
                ->route(userside().'.'.$request->inv_type.'.show', $request->cipher)
                ->withSuccess("Collection history for invoice #$invoice->code was deleted successfully!");
    }
}
