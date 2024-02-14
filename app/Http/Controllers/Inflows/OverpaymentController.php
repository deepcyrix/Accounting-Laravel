<?php

namespace App\Http\Controllers\Inflows;

use App\Http\Controllers\Controller;
use App\Models\Inflows\Overpayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class OverpaymentController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'orjs_id' => 'required|numeric|exists,invoices,id',
            'amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'status' => 'required|string|in:unapplied,refund,unclaimed',
            'remarks' => 'nullable|string|min:3',
        ]);

        $overpayment = Overpayment::where('invoice_id', $id)->first();
        if($overpayment) {
            $overpayment->status = $request->status;
            $overpayment->remarks = $request->remarks;
            $overpayment->save();
        } else {
            $overpayment = Overpayment::create([
                'organization_id' => auser()->active_organization_id,
                'invoice_id' => $id,
                'amount' => $request->amount,
                'status' => $request->status,
                'remarks' => $request->remarks,
            ]);
        }

        return redirect()
            ->route('portal.overpayments.index')
            ->withSuccess('Updated customer invoice overpayments status..');
    }
}
