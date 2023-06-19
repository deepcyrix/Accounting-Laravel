<?php

namespace App\Http\Controllers\Portal\Funds;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\FundTransactionStoreRequest;
use App\Http\Requests\Portal\FundTransactionUpdateRequest;
use App\Models\Funds\FundAccount;
use App\Models\Funds\FundBalance;
use App\Models\Funds\FundStatement;
use App\Models\Funds\FundTransaction;
use App\Models\MediaFile;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Str;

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
        if (!$latestAcct) {
            return redirect()->route('portal.fund-accounts.index')
            ->with('info', 'Please create Fund Account first..');
        }

        if ($request->has('fund_account_id')) {
            $latestAcct = FundAccount::find(vaultout($request->fund_account_id));
        }

        $fundAcctId = $latestAcct->id;
        $year = date('Y');

        $fundAccounts = FundAccount::organizationWide()->get();

        return view(
            'portal.funds.fund-transactions.index',
            compact('breadcrumbs', 'org', 'fundAccounts', 'latestAcct', 'year')
        );
    }

    public function store(FundTransactionStoreRequest $request)
    {
        $validated = $request->validated();
        $org = auser()->organization;
        $fundAcctId = $request->fund_account_id;

        $reqDate = Carbon::parse($request->date);

        $reqDate = Carbon::parse($request->date);

        $latest_bb = FundBalance::accountWide($fundAcctId)
            ->where('remarks', 'beginning balance')->first();
        //dd($latest_bb->date >= Carbon::parse($request->date));

        if ($latest_bb->balance == 0 && $request->txntype == 'withdrawal') {
            return redirect()->back()
            ->withDanger('Cannot create withdraw entry when ending balance has 0.00.');
        } elseif (Carbon::parse($latest_bb->date) > Carbon::parse($request->date)) {
            //dd('success');
            return redirect()->back()
            ->withDanger('Cannot create entry when entered date overlaps the latest fund balance date');
        }

        $previousBalance = FundBalance::where('fund_account_id', $fundAcctId)
                ->where('date', $request->date)
                ->value('balance');

        if ($previousBalance === null) {
            FundBalance::create([
                'organization_id' => $org->id,
                'fund_account_id' => $fundAcctId,
                'date' => $request->date,
                'balance' => $request->balance,
                'status' => 'running',
                'remarks' => 'Running Balance',
            ]);
        }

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

        return redirect()->route('portal.fund-transactions.index')
            ->withSuccess('Successfully Created Fund Transaction');
    }

    public function destroy($id)
    {
        FundTransaction::find($id)->delete();

        return redirect()->route('portal.fund-transactions.index')->with('success', 'Successfully Deleted Fund Transaction');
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

        return redirect()->route('portal.fund-transactions.index')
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
                $dataItem['withdrawal'] = emptyFlag($fundTran->withdrawal) ? null : format2Dec($fundTran->withdrawal);
                $dataItem['deposit'] = emptyFlag($fundTran->deposit) ? null : format2Dec($fundTran->deposit);
                $dataItem['balance'] = format2Dec($fundTran->balance);
                $dataItem['remarks'] = $fundTran->remarks;
                $dataItem['fund_account_id'] = $fundTran->fund_account_id;
                $dataItem['source_doc'] = $fundTran->attachments()->first() ?? 'No File Attached';
                $dataItem['vat_input'] = format2Dec($fundTran->vat_input);
                $dataItem['vat_output'] = format2Dec($fundTran->vat_output);
                $dataItem['confirmed_beb'] = $fundTran->confirmedBeb();
                $dataItem['with_fund_statement'] = $fundTran->hasFundStatement();
                $dataItem['fund_statement_file'] = $fundTran->hasFundStatementFile();
                $dataItem['created_at'] = $fundTran->created_at->diffForHumans();
                $dataItem['vaultInCode'] = $fundTran->vaultInCode;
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

    public function uploadStatement(Request $request, $id)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:jpg,jpeg,png,pdf,docs,txt',
        ]);

        DB::beginTransaction();
        try {
            $group = date('Y-m-d', strtotime($request->group_date));
            $bt = FundTransaction::where('fund_account_id', $id)
                ->where('date', $group)
                ->firstOrFail();

            if ($bt) {
                $uuid = Str::uuid();
                $bs = new FundStatement();
                $bs->date = $group;
                $bs->ref = $request->ref;
                $bs->description = $request->description;
                $bs->remarks = $request->remarks;
                $bs->fund_account_id = $id;
                $bs->save();

                if (request()->hasFile('entity_upload_file')) {
                    $file = request()->file('entity_upload_file');
                    $filename = $bt->organization->code . '/fund-transaction/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'sf',
                    ]);
                    $bs->attachments()->save($media);
                }
                DB::commit();

                return response()->json(['status'=>'success']);
            }
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json($e);
        }
    }

    public function fetchFundStatement(Request $request)
    {
        $xyear = $request->input('xyear');
        $statements = FundStatement::where('fund_account_id', $request->fund_account_id)
            ->whereHas('attachments')
            ->whereYear('date', $xyear)
            ->with('attachments')
            ->get()
            ->groupBy(function ($statement) {
                return $statement->date;
            });

        $list = [];
        foreach ($statements as $key => $records) {
            foreach ($records as $record) {
                foreach ($record->attachments as $media) {
                    $list[$key][] = [
                        'filename' => $media->name,
                        'uuid' => $media->uuid,
                    ];
                }
            }
        }
        $grouped = collect($list);

        return response()->json(['grouped'=>$grouped]);
    }

    public function edit($cipher)
    {
        $ba = FundTransaction::whereCode(vaultout($cipher))->first();

        return response()->json($ba);
    }

    public function update(FundTransactionUpdateRequest $request, $cipher)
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

        return redirect()->route('portal.fund-transactions.index')
            ->withSuccess('Successfully Updated Fund Transaction');
    }
}
