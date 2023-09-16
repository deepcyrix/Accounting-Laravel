<?php

namespace App\Http\Controllers\Portal\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\LiquidationStoreRequest;
use App\Models\MediaFile;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\ProjectLiquidation;
use App\Notifications\StatusChangedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Storage;

class ProjectLiquidationController extends Controller
{
    public function index()
    {
        return view('portal.outflows.liquidations.index');
    }

    public function store(LiquidationStoreRequest $request)
    {
        $organization = auser()->organization;
        $advanceEntry = ProjectCashAdvance::organizationWide()->whereCode($request->ca_code)->first();
        $advanceEntry->actual_amt = floatval($request->ca_actual_amt);
        if ($advanceEntry->budget_amt > $request->ca_actual_amt) {
            $advanceEntry->variance = 'under';
        } else {
            $advanceEntry->variance = 'over';
        }
        $advanceEntry->variance_value = floatval($advanceEntry->budget_amt) - floatval($request->ca_actual_amt);
        $advanceEntry->status = 'liquidated';
        $advanceEntry->save();

        $count = count($request->lq_item_group);
        for ($i = 1; $i < $count; $i++) {
            if ($request->has('lq_item_group.' . $i . '.lq_id')) {
                $lq_id = $request->lq_item_group[$i]['lq_id'];
                $lq = ProjectLiquidation::find($lq_id);
            } else {
                $lq = new ProjectLiquidation();
                $lq->cash_advance_id = $advanceEntry->id;
                $lq->organization_id = $organization->id;
            }
            $budget_amt = $request->lq_item_group[$i]['lq_budget_amt'];
            $actual_amt = $request->lq_item_group[$i]['lq_actual_amt'];

            $lq->budget_item = $request->lq_item_group[$i]['lq_budget_item'];
            $lq->budget_amt = $budget_amt;
            $lq->purpose = $request->lq_item_group[$i]['lq_purpose'];
            $lq->supplier = $request->lq_item_group[$i]['lq_supplier'];
            $lq->date = $request->lq_item_group[$i]['lq_date'];
            $lq->ref_no = $request->lq_item_group[$i]['lq_ref'];
            $lq->actual_amt = $actual_amt;

            if ($budget_amt > $actual_amt) {
                $lq->variance = 'under';
            } else {
                $lq->variance = 'over';
            }
            $lq->variance_value = floatval($budget_amt) - floatval($actual_amt);
            $lq->save();

            $uuid = Str::uuid();
            $strFile = 'lq_item_group.' . $i . '.lq_attachment';
            if ($request->has($strFile)) {
                if ($request->hasFile($strFile)) {
                    foreach ($lq->attachments()->whereType('sf') as $lqsf) {
                        if (Storage::disk('attachments')->exists($lqsf->attachment)) {
                            Storage::disk('attachments')->delete($lqsf->attachment);
                        }
                    }
                    $file = request()->file($strFile);
                    $filename = $advanceEntry->organization->code . '/liquidations/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);

                    $media = new MediaFile([
                        'name' => $filename,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'sf',
                        'creator_id' => auser()->id,
                    ]);
                    $lq->attachments()->save($media);
                }
            }
        }
        tracelog($advanceEntry, 'attached with liquidations');
        Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));

        return redirect()->route('portal.project-cash-advances.show', vaultin($request->ca_code))
            ->withSuccess('Project Liquidation form successfully associated.');
    }

    public function retrieve($uuid)
    {
        $lq = ProjectLiquidation::whereUuid($uuid)->firstOrFail();
        if ($lq->attachment != null) {
            $pathToFile = storage_path('app/attachments' . $lq->attachment);

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }
}
