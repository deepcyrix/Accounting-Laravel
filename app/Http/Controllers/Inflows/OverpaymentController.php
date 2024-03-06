<?php

namespace App\Http\Controllers\Inflows;

use App\Http\Controllers\Controller;
use App\Models\Inflows\Overpayment;
use Illuminate\Http\Request;

class OverpaymentController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'status' => 'required|string|in:unapplied,refund,unclaimed',
            'remarks' => 'nullable|string|min:3',
        ]);

        $overpayment = Overpayment::where('invoice_id', $id)->first();
        if ($overpayment) {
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
        createMoneyable($overpayment);

        return redirect()
            ->route('portal.overpayments.index')
            ->withSuccess('Updated customer invoice overpayments status..');
    }
}
