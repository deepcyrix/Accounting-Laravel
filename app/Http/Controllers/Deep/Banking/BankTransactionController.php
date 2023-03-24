<?php

namespace App\Http\Controllers\Deep\Banking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\BankTransactionStoreRequest;
use App\Http\Requests\Deep\BankTransactionUpdateRequest;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use App\Models\Banking\BankStatement;
use App\Models\Activity;
use App\Models\MediaFile;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Storage;
use Str;

class BankTransactionController extends Controller
{
    public function index(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => $org->name],
            ['name' => 'Banks List'],
            ['name' => 'Bank Transactions'],
        ];

        $latestAcct = BankAccount::organizationWide()->latest()->first();
        if(!$latestAcct){
            return redirect()->route('deep.bank-accounts.index')
            ->with('info', 'Please create Bank Account first..');
        }

        if($request->has('bank_account_id')){
            $latestAcct = BankAccount::find(vaultout($request->bank_account_id));
        }

        $bankAcctId = $latestAcct->id;
        $year = date('Y');

        $bankAccounts = BankAccount::organizationWide()->get();

        return view(
            'deep.banking.transactions.index',
            compact('breadcrumbs', 'org', 'bankAccounts', 'latestAcct', 'year')
        );
    }

    public function store(BankTransactionStoreRequest $request)
    {
        $validated = $request->validated();
        $org = auser()->organization;
        $bankAcctId = $request->bank_account_id;

        $reqDate = Carbon::parse($request->date);
        // if($reqDate->isPast()){
        //     return redirect()->back()
        //     ->withDanger('Cannot create entry when request date is in the past.');
        // }

        // $bx = BankBalance::accountWide($bankAcctId)->where('date', $request->date)->whereStatus('confirmed')->whereNull('remarks')->count();
        // if($bx > 0){
        //     return redirect()->back()
        //     ->withDanger('Cannot create entry when ending balance has been confirmed.');
        // }

        $latest_bb = BankBalance::accountWide($bankAcctId)
            ->where('remarks', 'beginning balance')->first();
        //dd($latest_bb->date >= Carbon::parse($request->date));

        if($latest_bb->balance == 0 && $request->txntype == 'withdrawal'){
            return redirect()->back()
            ->withDanger('Cannot create withdraw entry when ending balance has 0.00.');
        }
        // else if($latest_bb && $request->txntype == 'deposit'){
        //     $latest_bb->balance = $request->balance;
        //     $latest_bb->date = $request->date;
        //     $latest_bb->status = 'confirmed';
        //     $latest_bb->save();
        // }
        else if(Carbon::parse($latest_bb->date) > Carbon::parse($request->date)){
            //dd('success');
            return redirect()->back()
            ->withDanger('Cannot create entry when entered date overlaps the latest bank balance date');
        }
        
        

        $previousBalance = BankBalance::where('bank_account_id', $bankAcctId)
                ->where('date', $request->date)
                ->value('balance');
        
        if($previousBalance === null){
            BankBalance::create([
                'organization_id' => $org->id,
                'bank_account_id' => $bankAcctId,
                'date' => $request->date,
                'balance' => $request->balance,
                'status' => 'running',
                'remarks' => 'Running Balance'
            ]);
        }

        // $bt_cnt = BankTransaction::accountWide($bankAcctId)->count();
        // $bb_cnt = BankBalance::accountWide($bankAcctId)->count();

        // if($bt_cnt > 0){
        //     $latestbb = BankTransaction::accountWide($bankAcctId)
        //         ->latest('date')->latest()->first();
        // } else {
        //     if($bb_cnt > 0 && $bb_cnt < 2){
        //         $latestbb = $latest_bb;
        //     } else {
        //         $latestbb = BankBalance::accountWide($bankAcctId)
        //         ->latest('date')->latest()->first();
        //     }
        // }

        $bt = new BankTransaction();
        $bt->organization_id = auser()->active_organization_id;
        $bt->bank_account_id = $bankAcctId;
        $bt->date = $request->date;
        $bt->desc = $request->desc;
        $bt->withdrawal = $request->withdrawal;
        $bt->deposit = $request->deposit;
        $bt->vat_input = $request->vat_input;
        $bt->vat_output = $request->vat_output;
        $bt->remarks = $request->remarks;
        $bt->balance = $request->balance;

        $bt->save();
        if (request()->hasFile('source_doc')) {
            foreach ($request->file('source_doc') as $file) {
                $uuid = Str::uuid();
                $btsd = $bt->attachments()->whereType('ff')->first();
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
                $bt->source_doc = $path;
                $bt->attachments()->save($media);
            }
            
        }
        return redirect()->back()
            ->withSuccess('Successfully Created Bank Transaction');
    }

    public function edit($cipher)
    {
        $ba = BankTransaction::whereCode(vaultout($cipher))->first();

        return response()->json($ba);
    }

    public function update(BankTransactionUpdateRequest $request, $cipher)
    {
        $validated = $request->validated();
        $org = auser()->organization;
        $decipher = vaultout($cipher);
        $bt = BankTransaction::organizationWide()->where('code', $decipher)->first();

        $bt->update($validated);
        if (request()->hasFile('source_doc')) {
            foreach ($request->file('source_doc') as $file) {
                $uuid = Str::uuid();
                $btsd = $bt->attachments()->whereType('ff')->first();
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
                $bt->source_doc = $path;
                $bt->attachments()->save($media);
            }
            
        }

        return redirect()->route('deep.bank-transactions.index')->with('success', 'Successfully Updated Bank Transaction');
    }

    public function destroy($id)
    {
        BankTransaction::find($id)->delete();
        return redirect()->route('deep.bank-transactions.index')->with('success', 'Successfully Deleted Bank Transaction');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to approve.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $bts = BankTransaction::find($bulkids);

        foreach ($bts as $bt) {
            $bt->delete();
        }

        return redirect()->route('deep.bank-transactions.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function fetch(Request $request)
    {
        $limit = $request->input('length');
        $start = $request->input('start');
        $search = $request->input('search.value');
        $recordTotal = BankTransaction::all()->count();
        $totalFiltered = $recordTotal;
        $bank_account_id = $request->input('xbank_account_id');
        $xyear = $request->input('xyear');

        $bankTrans = BankTransaction::query();
        if (empty($search)) {
            $bankTrans->limit($limit);
        } else {
            $bankTrans->search($search)
                      ->offset($start)
                      ->limit($limit);
        }

        $bankAccount = BankAccount::find($bank_account_id);
        if ($bank_account_id) {
            $bankTrans->where('bank_account_id', $bank_account_id);
            $request->session()->put('bank_account_id', $bank_account_id);
        }
        if ($xyear) {
            $bankTrans->whereYear('date', $xyear);
            $request->session()->put('xyear', $xyear);
        }
        $bankTrans = $bankTrans->get();

        $data = [];
        if (!empty($bankTrans)) {
            foreach ($bankTrans as $bankTran) {
                $dataItem['id'] = $bankTran->id;
                $dataItem['code'] = $bankTran->code;
                $dataItem['date'] = date('d-M-y', strtotime($bankTran->date));
                $dataItem['desc'] = $bankTran->desc;
                $dataItem['withdrawal'] = emptyFlag($bankTran->withdrawal)? null: format2Dec($bankTran->withdrawal);
                $dataItem['deposit'] = emptyFlag($bankTran->deposit)? null: format2Dec($bankTran->deposit);
                $dataItem['balance'] = format2Dec($bankTran->balance);
                $dataItem['remarks'] = $bankTran->remarks;
                $dataItem['bank_account_id'] = $bankTran->bank_account_id;
                $dataItem['source_doc'] = $bankTran->source_doc ?? 'No File Attached';
                $dataItem['vat_input'] = format2Dec($bankTran->vat_input);
                $dataItem['vat_output'] = format2Dec($bankTran->vat_output);
                $dataItem['confirmed_beb'] = $bankTran->confirmedBeb();
                $dataItem['with_bank_statement'] = $bankTran->hasBankStatement();
                $dataItem['created_at'] = $bankTran->created_at->diffForHumans();
                $dataItem['vaultInCode'] = $bankTran->vaultInCode;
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

    public function uploadStatement(Request $request,$id)
    {
        $request->validate([
            'entity_upload_file' => 'required|file',
        ]);

        DB::beginTransaction();
        try {
            $group = date('Y-m-d', strtotime($request->group_date));
            $bt = BankTransaction::where('bank_account_id',$id)
                ->where('date',$group)
                ->firstOrFail();
            
            if($bt){
                $uuid = Str::uuid();
                $bs = new BankStatement();
                $bs->date = $group;
                $bs->ref = $request->ref;
                $bs->description = $request->description;
                $bs->remarks = $request->remarks;
                $bs->bank_account_id = $id;
                $bs->save();

                if (request()->hasFile('entity_upload_file')) {

                    $file = request()->file('entity_upload_file');
                    $filename = $bt->organization->code . '/bank-transaction/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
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

    public function multipleUpload(Request $request,$id)
    {
        $request->validate([
            'entity_upload_file' => 'required|file',
        ]);

        DB::beginTransaction();

        try {
            $ranges = explode(' - ', $request->group_date2);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
            
            $bts = BankTransaction::where('bank_account_id',1)
                ->whereBetween('date',[$startdate->startOfDay(), $enddate->endOfDay()])
                ->get()
                ->groupBy(function($statement) {
                    return Carbon::parse($statement->date)->format('Y-m-d');
                });
            
            foreach($bts as $key => $rows){
                foreach($rows as $bt){
                    if($bt->hasBankStatement){
                        continue;
                    }
                }
                $uuid = Str::uuid();
                $bs = new BankStatement();
                $bs->date = $key;
                $bs->ref = $request->ref2;
                $bs->description = $request->description2;
                $bs->remarks = $request->remarks2;
                $bs->bank_account_id = $id;
                $bs->save();
                if (request()->hasFile('entity_upload_file')) {

                    $file = request()->file('entity_upload_file');
                    $filename = $bt->organization->code . '/bank-statement/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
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
                
                
            }
            DB::commit();
                
            return response()->json(['status'=>'success']);
            
            
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json($e);
        }
    }

    public function fetchBankStatement(Request $request)
    {
        $statements = BankStatement::where('bank_account_id', $request->bank_account_id)
            ->whereHas('attachments')
            ->with('attachments')
            ->get()
            ->groupBy(function($statement) {
                return $statement->date;
            });
        
        $list = [];
        foreach ($statements as $key => $records) {
            foreach ($records as $record) {
                foreach ($record->attachments as $media) {
                    $list[$key][] = [
                        'filename' => $media->name
                    ];
                }
            }
        }
        $grouped = collect($list);
        return response()->json(['grouped'=>$grouped]);
    }
}
