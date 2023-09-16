<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CashReturnStoreRequest;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\CashReturn;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\ProjectCashReturn;

class CashReturnController extends Controller
{
    public function store(CashReturnStoreRequest $request)
    {
        if ($request->type == 'ca') {
            $advanceEntry = CashAdvance::whereCode($request->caid)->first();
            $cr = new CashReturn();
            $cr->cash_advance_id = $advanceEntry->id;
        } else {
            $advanceEntry = ProjectCashAdvance::whereCode($request->caid)->first();
            $cr = new ProjectCashReturn();
            $cr->project_cash_advance_id = $advanceEntry->id;
        }
        tracelog($advanceEntry, 'updated with cash return');

        if ($advanceEntry) {
            $cr->cash_returned = $request->cash_returned;
            $cr->received_by = $request->receiver;
            $cr->returned_date = $request->returned_date;
            $cr->variance = $advanceEntry->variance_value > $cr->cash_returned ? 'under' : 'over';
            $cr->variance_value = abs(floatval($advanceEntry->variance_value)) - abs(floatval($request->cash_reimbursed));
            $cr->save();
            tracelog($cr, 'added');
        }

        $entity = $request->type == 'ca' ? 'cash-advances' : 'project-cash-advances';

        return redirect()->route('portal.' . $entity . '.show', vaultin($advanceEntry->code))->withSuccess('Cash Return entry saved!');
    }
}
