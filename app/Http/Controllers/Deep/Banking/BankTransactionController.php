<?php

namespace App\Http\Controllers\Deep\Banking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\BankTransactionStoreRequest;
use App\Http\Requests\Deep\BankTransactionUpdateRequest;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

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

        $search = $request->get('search', '');
        $transactions = BankTransaction::organizationWide()->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();
        //Group by the collection here
        $transactions->setCollection($transactions->groupBy(function ($record) {
            return Carbon::parse($record->date)->format('Y-m-d');
        }));
        $bank_accounts = BankAccount::select('id', 'account_num', 'label')->get();

        if ($request->ajax()) {
            return view('deep.banking.transactions.table', compact('transactions'));
        }

        return view(
            'deep.banking.transactions.index',
            compact('breadcrumbs', 'org', 'bank_accounts', 'transactions')
        );
    }

    public function store(BankTransactionStoreRequest $request)
    {
        $validated = $request->validated();

        $bt = BankTransaction::create($validated);

        if (request()->hasFile('source_doc')) {
            $file = request()->file('source_doc');
            $filename = str_replace(' ', '_', $bt->id) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            request()->source_doc->storeAs('source_docs', $path);
            $bt->source_doc = $path;
            $bt->save();
        }

        return redirect()->back()->with('success', 'Successfully Created Bank Transaction');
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

    public function fetch(Request $request)
    {
        $limit = $request->input('length');
        $start = $request->input('start');
        $search = $request->input('search.value');
        $recordTotal = BankTransaction::all()->count();
        $totalFiltered = $recordTotal;

        if (empty($search)) {
            $bankTrans = BankTransaction::limit($limit)->get();
        } else {
            $bankTrans = BankTransaction::search($search)
                            ->offset($start)
                            ->limit($limit)
                            ->get();
        }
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
