<?php

namespace App\Http\Controllers\Portal\Banking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\BankTransactionStoreRequest;
use App\Http\Requests\Portal\BankTransactionUpdateRequest;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankTransaction;
use App\Models\Organization;
use Illuminate\Http\Request;
use Carbon\Carbon;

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
        $bank_accounts = BankAccount::select('id','account_num','label')->get();

        if ($request->ajax()) {
            return view('portal.banking.transactions.table', compact('transactions'));
        }

        return view('portal.banking.transactions.index',
        compact('breadcrumbs', 'org', 'bank_accounts','transactions'));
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
        $bt = BankTransaction::organizationWide()->where('code',$decipher)->first();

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

        return redirect()->route('portal.bank-transactions.index')->with('success', 'Successfully Updated Bank Transaction');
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

        return redirect()->route('portal.bank-transactions.index')
            ->with('success', 'Selected entries have been deleted!');
    }

}
