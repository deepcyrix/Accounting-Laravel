<?php

namespace App\Http\Controllers\Deep\Banking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\BankTransactionStoreRequest;
use App\Http\Requests\Deep\BankTransactionUpdateRequest;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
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


        $bankAcctId = $latestAcct->id;
        $year = date('Y');

        // $search = $request->get('search', '');
        // $transactions = BankTransaction::organizationWide()
        //     ->search($search)
        //     ->sortable()
        //     ->where('bank_account_id', $bankAcctId)
        //     ->latest()
        //     ->paginate(10)
        //     ->withQueryString();        

        $bankAccounts = BankAccount::organizationWide()->get();
        // // $startdate = Carbon::now()->startOfMonth('m-d-Y');
        // // $enddate = Carbon::now()->endOfMonth('m-d-Y');

        // if($request->has('bank_account_id')){
        //     if($latestAcct->id != $request->bank_account_id){
        //         // $bankAcctId = $request->bank_account_id;
        //         $latestAcct = BankAccount::findOrFail($request->bank_account_id);
        //         $bankAcctId = $latestAcct->id;
        //         $transactions = BankTransaction::organizationWide()
        //             ->search($search)
        //             ->sortable()
        //             ->where('bank_account_id', $bankAcctId)
        //             ->latest()
        //             ->paginate(10)
        //             ->withQueryString();
        //         // dd($bankAcctId, $transactions);
        //     }
        // }

        // if($request->has('year')){
        //     if($year != $request->year){
        //         $year = $request->year;
        //         $transactions = BankTransaction::organizationWide()
        //             ->search($search)
        //             ->sortable()
        //             ->where('bank_account_id', $bankAcctId)
        //             ->whereYear('date', $year)
        //             ->latest()
        //             ->paginate(10)
        //             ->withQueryString();
        //     }
        // }

        // //Group by the collection here
        // $transactions->setCollection($transactions->groupBy(function ($record) {
        //     return Carbon::parse($record->date)->format('Y-m-d');
        // }));

        // $msg = 'Viewing Bank Transactions for Bank Account '. $latestAcct->bank_filter;
        // if($request->has('year')){
        //     $msg = $msg. ' for year '. $year;
        // }
        // session()->flash('success', $msg);

        // if ($request->ajax()) {
        //     return view('deep.banking.transactions.table', compact('transactions'));
        // }        

        return view(
            'deep.banking.transactions.index',
            compact('breadcrumbs', 'org', 'bankAccounts', 'latestAcct', 'year')
        );
    }

    public function store(BankTransactionStoreRequest $request)
    {
        $validated = $request->validated();
        $org = auser()->organization;
        $bankAcctCode = $request->bank_account_id;

        $bx = BankBalance::accountWide($request->bank_account_id)->where('date', $request->date)->count();
        if($bx > 0){
            return redirect()->back()
            ->withDanger('Cannot create entry when ending balance has been confirmed.');
        }

        $bt = new BankTransaction();
        $bt->organization_id = auser()->active_organization_id;
        $bt->bank_account_id = $bankAcctCode;
        $bt->date = $request->date;
        $bt->desc = $request->desc;
        $bt->withdrawal = $request->withdrawal;
        $bt->deposit = $request->deposit;
        $bt->vat_input = $request->vat_input;
        $bt->vat_output = $request->vat_output;
        $bt->remarks = $request->remarks;
        $bt->balance = $request->balance;
        //'transaction_status_id', for update

        $uuid = Str::uuid();
        if (request()->hasFile('source_doc')) {
            $btsd = $bt->attachments()->whereType('ff')->first();
            if ($btsd && Storage::disk('attachments')->exists($btsd->attachment)) {
                Storage::disk('attachments')->delete($btsd->attachment);
            }
            $file = request()->file('source_doc');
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
        $bt->save();

        // if (request()->hasFile('source_doc')) {
        //     $file = request()->file('source_doc');
        //     $filename = str_replace(' ', '_', $bt->code) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
        //     $path = $filename;
        //     request()->source_doc->storeAs('source_docs', $path);
        //     $bt->source_doc = $path;
        //     $bt->save();
        // }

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
            if ($bt->source_doc && Storage::disk('source_docs')->exists($bt->source_doc)) {
                Storage::disk('source_docs')->delete($bt->source_doc);
            }
            $file = request()->file('source_doc');
            $filename = str_replace(' ', '_', $bt->id) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            request()->source_doc->storeAs('source_docs', $path);
            $bt->source_doc = $path;
            $bt->save();
        }

        return redirect()->route('deep.bank-transactions.index')->with('success', 'Successfully Updated Bank Transaction');
    }

    public function destroy($id)
    {
        $bankTran = BankTransaction::find($id)->delete();

        return redirect()->back()->with('success', 'Successfully Deleted Bank Transaction');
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

    public function confirm(Request $request)
    {
        $request->validate([
            'beb_date' => 'required|date:Y-m-d',
            'bank_account_id' => 'required|numeric'
        ]);

        $date = Carbon::parse($request->beb_date)->format('Y-m-d');
        $bankAccountId = $request->bank_account_id;
        $bankAcct = BankAccount::find($bankAccountId);

        $endingBalance = DB::table('bank_transactions')
                        ->selectRaw('IFNULL(SUM(deposit), 0) - IFNULL(SUM(withdrawal), 0) AS ending_balance')
                        ->where('bank_account_id', $bankAccountId)
                        ->where('date', '<', $date)
                        ->value('ending_balance');

        $balance = BankBalance::create([
            'balance' => $endingBalance,
            'date' => $date,
            'bank_account_id' => $bankAccountId,
        ]);

        return redirect()->back()->with('success', 'Bank Ending Balance for ' . $date . ' has been confirmed with ending balance, '. $bankAcct->currency->symbol .$endingBalance);
    }

    public function fetch(Request $request)
    {
        $limit = $request->input('length');
        $start = $request->input('start');
        $search = $request->input('search.value');
        $recordTotal = BankTransaction::all()->count();
        $totalFiltered = $recordTotal;
        $bank_account_id = $request->input('bank_account_id');

        $bankTrans = BankTransaction::query();
        if (empty($search)) {
            $bankTrans->limit($limit);
        } else {
            $bankTrans->search($search)
                      ->offset($start)
                      ->limit($limit);
        }

        if ($bank_account_id) {
            $bankTrans->where('bank_account_id', $bank_account_id);
        }
        $bankTrans = $bankTrans->get();

        $data = [];
        if (!empty($bankTrans)) {
            foreach ($bankTrans as $bankTran) {
                $dataItem['id'] = $bankTran->id;
                $dataItem['code'] = $bankTran->code;
                $dataItem['date'] = date('d-M-y', strtotime($bankTran->date));
                $dataItem['desc'] = $bankTran->desc;
                $dataItem['withdrawal'] = $bankTran->withdrawal;
                $dataItem['deposit'] = $bankTran->deposit;
                $dataItem['balance'] = $bankTran->balance;
                $dataItem['remarks'] = $bankTran->remarks;
                $dataItem['bank_account_id'] = $bankTran->bankAccount->label;
                $dataItem['source_doc'] = $bankTran->source_doc ?? 'No File Attached';
                $dataItem['vat_input'] = $bankTran->vat_input;
                $dataItem['vat_output'] = $bankTran->vat_output;
                $dataItem['confirmed_beb'] = $bankTran->confirmedBeb();
                $dataItem['created_at'] = $bankTran->created_at->diffForHumans();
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
}
