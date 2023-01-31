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
            $ca = CashAdvance::whereCode($request->caid)->first();
            $cr = new CashReturn();
            $cr->cash_advance_id = $ca->id;

            activity()
                ->performedOn($ca)
                ->useLog('ca')
                ->causedBy(auser()->id)
                ->log('updated with cash return');
        } else {
            $ca = ProjectCashAdvance::whereCode($request->caid)->first();
            $cr = new ProjectCashReturn();
            $cr->project_cash_advance_id = $ca->id;

            activity()
                ->performedOn($ca)
                ->useLog('pca')
                ->causedBy(auser()->id)
                ->log('updated with cash return');
        }

        if ($ca) {
            $cr->cash_returned = $request->cash_returned;
            $cr->received_by = $request->receiver;
            $cr->returned_date = $request->returned_date;
            $cr->variance = $ca->variance_value > $cr->cash_returned ? 'under' : 'over';
            $cr->variance_value = abs(floatval($ca->variance_value)) - abs(floatval($request->cash_reimbursed));
            $cr->save();

            activity()
                ->performedOn($cr)
                ->useLog('cr')
                ->causedBy(auser()->id)
                ->log('added');
        }

        $entity = $request->type == 'ca' ? 'cash-advances' : 'project-cash-advances';

        return redirect()->route('portal.' . $entity . '.show', vaultin($ca->code))->withSuccess('Cash Return entry saved!');
    }
}
