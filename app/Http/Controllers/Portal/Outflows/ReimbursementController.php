<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\ReimbursementStoreRequest;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\ProjectReimbursement;
use App\Models\Outflows\Reimbursement;

class ReimbursementController extends Controller
{
    public function store(ReimbursementStoreRequest $request)
    {
        if ($request->type == 'ca') {
            $ca = CashAdvance::whereCode($request->caid)->first();
            $cr = new Reimbursement();
            $cr->cash_advance_id = $ca->id;

            activity()
                ->performedOn($ca)
                ->useLog('ca')
                ->causedBy(auser()->id)
                ->log('updated with cash return');
        } else {
            $ca = ProjectCashAdvance::whereCode($request->caid)->first();
            $cr = new ProjectReimbursement();
            $cr->project_cash_advance_id = $ca->id;

            activity()
                ->performedOn($ca)
                ->useLog('pca')
                ->causedBy(auser()->id)
                ->log('updated with cash return');
        }

        if ($ca) {
            $cr->cash_reimbursed = $request->cash_reimbursed;
            $cr->reimbursed_by = $request->reimburser;
            $cr->reimbursed_date = $request->reimbursed_date;
            $cr->variance = $ca->variance_value > $cr->cash_reimbursed ? 'under' : 'over';
            $cr->variance_value = abs(floatval($ca->variance_value)) - abs(floatval($request->cash_reimbursed));
            $cr->save();

            activity()
                ->performedOn($cr)
                ->useLog('cr')
                ->causedBy(auser()->id)
                ->log('added');
        }

        $entity = $request->type == 'ca' ? 'cash-advances' : 'project-cash-advances';

        return redirect()->route('portal.' . $entity . '.show', vaultin($ca->code))->withSuccess('Reimbursement entry saved!');
    }
}
