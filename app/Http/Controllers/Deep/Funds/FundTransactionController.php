<?php

namespace App\Http\Controllers\Deep\Funds;

use App\Http\Controllers\Controller;
use App\Models\Funds\FundTransaction;
use App\Models\Funds\FundAccount;
use App\Models\Funds\FundBalance;
use App\Http\Requests\Deep\FundTransactionStoreRequest;
use App\Http\Requests\Deep\FundTransactionUpdateRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FundTransactionController extends Controller
{
    public function index(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => $org->name],
            ['name' => 'Fund Transactions'],
        ];

        $latestAcct = FundAccount::organizationWide()->latest()->first();
        if(!$latestAcct){
            return redirect()->route('deep.fund-accounts.index')
            ->with('info', 'Please create Fund Account first..');
        }

        if($request->has('fund_account_id')){
            $latestAcct = FundAccount::find(vaultout($request->fund_account_id));
        }

        $fundAcctId = $latestAcct->id;
        $year = date('Y');

        $fundAccounts = FundAccount::organizationWide()->get();

        return view(
            'deep.funds.fund-transactions.index',
            compact('breadcrumbs', 'org', 'fundAccounts', 'latestAcct', 'year')
        );
    }

    public function store(FundTransactionStoreRequest $request)
    {
        $validated = $request->validated();
        $org = auser()->organization;
        $fundAcctId = $request->fund_account_id;

        $reqDate = Carbon::parse($request->date);

        // $latest_bb = BankBalance::accountWide($fundAcctId)
        //     ->where('remarks', 'beginning balance')->first();
        // if(!$latest_bb){
        //     return redirect()->back()
        //     ->withDanger('Cannot create entry when ending balance has no beginning balance.');
        // }


        $ft = new FundTransaction();
        $ft->organization_id = auser()->active_organization_id;
        $ft->fund_account_id = $fundAcctId;
        $ft->date = $request->date;
        $ft->desc = $request->desc;
        $ft->withdrawal = $request->withdrawal;
        $ft->deposit = $request->deposit;
        $ft->vat_input = $request->vat_input;
        $ft->vat_output = $request->vat_output;
        $ft->remarks = $request->remarks;
        $ft->balance = $request->balance;

        $ft->save();
        if (request()->hasFile('source_doc')) {
            foreach ($request->file('source_doc') as $file) {
                $uuid = Str::uuid();
                $btsd = $ft->attachments()->whereType('ff')->first();
                if ($btsd && Storage::disk('attachments')->exists($btsd->attachment)) {
                    Storage::disk('attachments')->delete($btsd->attachment);
                }
                //$file = request()->file('source_doc');
                $filename = $org->code . '/source-docs/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('attachments', $path);
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                ]);
                $ft->source_doc = $path;
                $ft->attachments()->save($media);
            }
            
        }
        return redirect()->route('deep.fund-transactions.index')
            ->withSuccess('Successfully Created Fund Transaction');
    }

    public function destroy($id)
    {
        FundTransaction::find($id)->delete();
        return redirect()->route('deep.fund-transactions.index')->with('success', 'Successfully Deleted Fund Transaction');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to approve.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $bts = FundTransaction::find($bulkids);

        foreach ($bts as $bt) {
            $bt->delete();
        }

        return redirect()->route('deep.fund-transactions.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function fetch(Request $request)
    {
        $limit = $request->input('length');
        $start = $request->input('start');
        $search = $request->input('search.value');
        $recordTotal = FundTransaction::all()->count();
        $totalFiltered = $recordTotal;
        $fund_account_id = $request->input('xfund_account_id');
        $xyear = $request->input('xyear');

        $fundTrans = FundTransaction::query();
        if (empty($search)) {
            $fundTrans->limit($limit);
        } else {
            $fundTrans->search($search)
                      ->offset($start)
                      ->limit($limit);
        }

        $fundAccount = FundAccount::find($fund_account_id);
        if ($fund_account_id) {
            $fundTrans->where('fund_account_id', $fund_account_id);
            $request->session()->put('fund_account_id', $fund_account_id);
        }
        if ($xyear) {
            $fundTrans->whereYear('date', $xyear);
            $request->session()->put('xyear', $xyear);
        }
        $fundTrans = $fundTrans->get();

        $data = [];
        if (!empty($fundTrans)) {
            foreach ($fundTrans as $fundTran) {
                $dataItem['id'] = $fundTran->id;
                $dataItem['code'] = $fundTran->code;
                $dataItem['date'] = date('d-M-y', strtotime($fundTran->date));
                $dataItem['desc'] = $fundTran->desc;
                $dataItem['withdrawal'] = emptyFlag($fundTran->withdrawal)? null: format2Dec($fundTran->withdrawal);
                $dataItem['deposit'] = emptyFlag($fundTran->deposit)? null: format2Dec($fundTran->deposit);
                $dataItem['balance'] = format2Dec($fundTran->balance);
                $dataItem['remarks'] = $fundTran->remarks;
                $dataItem['fund_account_id'] = $fundTran->fund_account_id;
                $dataItem['source_doc'] = $fundTran->source_doc ?? 'No File Attached';
                $dataItem['vat_input'] = format2Dec($fundTran->vat_input);
                $dataItem['vat_output'] = format2Dec($fundTran->vat_output);
                $dataItem['confirmed_beb'] = $fundTran->confirmedBeb();
                // $dataItem['with_fund_statement'] = $fundTran->hasfundStatement();
                $dataItem['created_at'] = $fundTran->created_at->diffForHumans();
                $dataItem['vaultInCode'] = vaultin($fundTran->code);
                $data[] = $dataItem;
            }
        }

        if ($data) {
            return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => intval($recordTotal),
            'recordsFiltered' => intval($totalFiltered),
            'code' => 200,
            'data' => $data,
            ]);
        } else {
            return response()->json([
            'message' => 'Empty records received..',
            'recordsTotal' => intval(0),
            'recordsFiltered' => intval(0),
            'code' => 500,
            'data' => [],
            ]);
        }
    }

    public function edit($cipher)
    {
        $ba = FundTransaction::whereCode(vaultout($cipher))->first();

        return response()->json($ba);
    }

    public function update(FundTransactionUpdateRequest $request,$cipher)
    {
        $validated = $request->validated();
        $org = auser()->organization;
        $fundAcctId = $request->fund_account_id;
        $decipher = vaultout($cipher);
        
        $reqDate = Carbon::parse($request->date);

        // $latest_bb = BankBalance::accountWide($fundAcctId)
        //     ->where('remarks', 'beginning balance')->first();
        // if(!$latest_bb){
        //     return redirect()->back()
        //     ->withDanger('Cannot create entry when ending balance has no beginning balance.');
        // }


        $ft = FundTransaction::organizationWide()->where('code', $decipher)->first();
        $ft->organization_id = auser()->active_organization_id;
        $ft->fund_account_id = $fundAcctId;
        $ft->date = $request->date;
        $ft->desc = $request->desc;
        $ft->withdrawal = $request->withdrawal;
        $ft->deposit = $request->deposit;
        $ft->vat_input = $request->vat_input;
        $ft->vat_output = $request->vat_output;
        $ft->remarks = $request->remarks;
        $ft->balance = $request->balance;

        $ft->save();
        if (request()->hasFile('source_doc')) {
            foreach ($request->file('source_doc') as $file) {
                $uuid = Str::uuid();
                $btsd = $ft->attachments()->whereType('ff')->first();
                if ($btsd && Storage::disk('attachments')->exists($btsd->attachment)) {
                    Storage::disk('attachments')->delete($btsd->attachment);
                }
                //$file = request()->file('source_doc');
                $filename = $org->code . '/source-docs/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('attachments', $path);
                $media = new MediaFile([
                    'name' => $filename,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                ]);
                $ft->source_doc = $path;
                $ft->attachments()->save($media);
            }
            
        }
        return redirect()->route('deep.fund-transactions.index')
            ->withSuccess('Successfully Updated Fund Transaction');
    }

}
