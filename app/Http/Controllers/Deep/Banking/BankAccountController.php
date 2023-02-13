<?php

namespace App\Http\Controllers\Portal\Banking;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\Banking\AccountType;
use App\Models\Banking\BankAccount;
use App\Models\Currency;
// use App\Http\Requests\Portal\BankAccountStoreRequest;
// use App\Http\Requests\Portal\BankAccountUpdateRequest;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    public function index(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Company'],
            ['name' => $org->name],
            ['name'=> 'Bank Accounts'],
        ];

        $accountTypes = AccountType::all();
        $banks = Bank::all();
        $currencies = Currency::select('id', 'name')->get();
        $search = $request->get('search', '');
        $bankAccounts = BankAccount::organizationWide()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.banking.bank-accounts.table', compact('bankAccounts'));
        }

        return view(
            'portal.banking.bank-accounts.index',
            compact('breadcrumbs', 'banks', 'bankAccounts', 'accountTypes', 'currencies')
        );
    }

    public function store(Request $request)
    {
        $org = auser()->organization;
        $ba = new BankAccount();

        $ba->organization_id = $org->id;
        $ba->bank_id = $request->bank_id;
        $ba->account_num = $request->account_num;
        $ba->label = $request->label;
        $ba->beginning_balance = $request->beginning_balance;
        $ba->account_type_id = $request->account_type_id;
        $ba->currency_id = $request->currency_id;
        $ba->save();

        return redirect()->back()
            ->withSuccess('Successfully Created Bank Account');
    }

    public function update(Request $request, $id)
    {
        $org = auser()->organization;
        $ba = BankAccount::find($id);

        $ba->organization_id = $org->id;
        $ba->bank_id = $request->bank_id;
        $ba->account_num = $request->account_num;
        $ba->label = $request->label;
        $ba->beginning_balance = $request->beginning_balance;
        $ba->account_type_id = $request->account_type_id;
        $ba->currency_id = $request->currency_id;
        $ba->save();

        return redirect()->back()
            ->withSuccess('Successfully Updated Bank Account');
    }

    public function destroy($id)
    {
        BankAccount::find($id)->delete();

        return redirect()->back()
            ->withSuccess('Successfully Deleted Bank Account');
    }

    public function edit($id)
    {
        $ba = BankAccount::whereId('id')->first();

        return response()->json($ba);
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        BankAccount::whereIn('id', $bulkids)->delete();

        return redirect()->route('portal.bank-accounts.index')
            ->withSuccess('Selected entries have been deleted!');
    }
}
