<?php

namespace App\Http\Controllers\Deep\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\LiquidationStoreRequest;
use App\Models\Outflows\Liquidation;
use Str;

class LiquidationController extends Controller
{
    public function index()
    {
        return view('deep.outflows.liquidations.index');
    }

    public function store(LiquidationStoreRequest $request)
    {
        $org = auser()->organization;
        $ca = Liquidation::clientWide()->whereCode($request->ca_code)->first();
        $ca->actual_amt = floatval($request->ca_actual_amt);
        if ($ca->budget_amt > $request->ca_actual_amt) {
            $ca->variance = 'under';
        } else {
            $ca->variance = 'over';
        }
        $ca->variance_value = floatval($ca->budget_amt) - floatval($request->ca_actual_amt);
        $ca->save();

        $count = count($request->lq_item_group);
        for ($i = 1; $i < $count; $i++) {
            if ($request->has('lq_item_group.' . $i . '.lq_id')) {
                $lq_id = $request->lq_item_group[$i]['lq_id'];
                $lq = Liquidation::find($lq_id);
            } else {
                $lq = new Liquidation();
                $lq->cash_advance_id = $ca->id;
                $lq->organization_id = $org->id;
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

            $uuid = Str::uuid();
            $lq->uuid = $uuid;
            $strFile = 'lq_item_group.' . $i . '.lq_attachment';
            if ($request->has($strFile)) {
                if ($request->hasFile($strFile)) {
                    $file = $request->file($strFile);
                    $filename = str_replace(' ', '_', $uuid) . '.' . $file->getClientOriginalExtension();
                    $path = '/' . $org->code . '/' . date('Y') . '/' . date('Y.m') . '/liquidations/' . $filename;
                    $request->lq_item_group[$i]['lq_attachment']->storeAs('attachments', $path);
                    $lq->attachment = $path;
                }
            }
            $lq->save();
        }

        $ca->status == 'liquidated';
        $ca->save();

        return redirect()->route('deep.liquidations.show', $request->ca_code)
            ->with('success', 'Liquidation form successfully associated.');
    }

    public function retrieve($uuid)
    {
        $lq = Liquidation::whereUuid($uuid)->firstOrFail();
        if ($lq->attachment != null) {
            $pathToFile = storage_path('app/attachments' . $lq->attachment);

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    public function destroy($id)
    {
        $lq = Liquidation::find($id);
        $lq->delete();

        return redirect()->route('deep.liquidations.index')
                ->with('success', 'Liquidation entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $liquidations = Liquidation::find($bulkids);
        foreach ($liquidations as $lq) {
            $lq->delete();
        }

        return redirect()->route('deep.liquidations.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
