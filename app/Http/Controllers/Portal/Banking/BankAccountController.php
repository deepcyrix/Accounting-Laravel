<?php

namespace App\Http\Controllers\Portal\Banking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\BankAccountStoreRequest;
use App\Http\Requests\Portal\BankAccountUpdateRequest;
use App\Models\Bank;
use App\Models\Banking\AccountType;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankStatement;
use App\Models\Banking\BankTransaction;
use App\Models\Currency;
use Carbon\Carbon;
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

    public function store(BankAccountStoreRequest $request)
    {
        $org = auser()->organization;
        $ba = new BankAccount();

        $ba->organization_id = $org->id;
        $ba->bank_id = $request->bank_id;
        $ba->account_number = vaultin($request->account_number);
        $ba->routing_number = $request->routing_number;
        $ba->label = $request->label;
        $ba->account_type_id = $request->account_type_id;
        $ba->currency_id = $request->currency_id;
        $ba->save();

        $bbf = BankBalance::accountWide($ba->id)
            ->whereRemarks('beginning balance')->first();
        if (!$bbf) {
            $bb = BankBalance::create([
                'organization_id' => $org->id,
                'bank_account_id' => $ba->id,
                'date' => date('Y-m-d'),
                'balance' => 0,
                'remarks' => 'beginning balance',
            ]);
        }

        // return redirect()->route('portal.bank-accounts.index')
        //     ->withSuccess('Successfully Created Bank Account');
        return redirect()->route('portal.bank-transactions.index')
            ->withSuccess('Successfully Created Bank Account');
    }

    public function update(BankAccountUpdateRequest $request, $id)
    {
        $org = auser()->organization;
        $ba = BankAccount::find($id);

        $ba->organization_id = $org->id;
        $ba->bank_id = $request->bank_id;
        $ba->account_number = vaultin($request->account_number);
        $ba->routing_number = $request->routing_number;
        $ba->label = $request->label;
        $ba->account_type_id = $request->account_type_id;
        $ba->currency_id = $request->currency_id;
        $ba->save();

        return redirect()->route('portal.bank-accounts.index')
            ->withSuccess('Successfully Updated Bank Account');
    }

    public function destroy($id)
    {
        BankAccount::find($id)->delete();

        return redirect()->route('portal.bank-accounts.index')
            ->withSuccess('Successfully Deleted Bank Account');
    }

    public function edit($id)
    {
        $ba = BankAccount::find($id);
        $account_number = vaultout($ba->account_number);

        return response()->json([$ba, $account_number]);
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'beb_date' => 'required|date:Y-m-d',
            'bank_account_id' => 'required|numeric|exists:bank_accounts,id',
        ]);

        $date = Carbon::parse($request->beb_date)->format('Y-m-d');
        $datex = Carbon::parse($request->beb_date)->format('M d, Y');
        $bankAccountId = $request->bank_account_id;
        $bankAcct = BankAccount::find($bankAccountId);
        $latestTransaction = BankTransaction::bank($bankAccountId)->todate($date)->latest()->first();
        $balanceEntry = BankBalance::accountWide($bankAccountId)->dateWide($date)->first();

        //$balanceEntry is null
        if ($balanceEntry->status != 'confirmed') {
            $balanceEntry = BankBalance::create([
                'organization_id' => $bankAcct->organization->id,
                'balance' => $latestTransaction->balance,
                'date' => $date,
                'bank_account_id' => $bankAccountId,
                'status' => 'confirmed',
            ]);
        }

        return response()->json(['msg' => 'Bank Ending Balance for ' . $datex . ' has been confirmed with amount, ' . $bankAcct->currency->symbol . $balanceEntry->balance]);
    }

    public function unconfirm(Request $request)
    {
        $request->validate([
            'beb_date' => 'required|date:Y-m-d',
            'bank_account_id' => 'required|numeric|exists:bank_accounts,id',
        ]);

        $date = Carbon::parse($request->beb_date)->format('Y-m-d');
        $datex = Carbon::parse($request->beb_date)->format('M d, Y');
        $bankAccountId = $request->bank_account_id;
        $bankAcct = BankAccount::find($bankAccountId);
        $latestTransaction = BankTransaction::bank($bankAccountId)->todate($date)->latest()->first();
        $balanceEntry = BankBalance::accountWide($bankAccountId)->dateWide($date)->first();

        if ($balanceEntry->status == 'confirmed') {
            $balanceEntry->status = 'running';
        }

        if ($latestTransaction->status == 'confirmed') {
            $latestTransaction->status = 'running';
        }

        return response()->json(['msg' => 'Bank Ending Balance for ' . $datex . ' has been unconfirmed..']);
    }

    public function fetchBalance($id)
    {
        $ba = BankAccount::find($id);
        //$bb = BankBalance::accountWide($ba->id)->todate()->confirmed()->latest()->first() ?? ['balance'=> 0.00];
        $bb = $ba->current_balance ?? '0.00';
        $currency = $ba->currency;

        return response()->json([$bb, $currency]);
    }

    public function fetchDateBalance($id, $date)
    {
        $date = Carbon::parse($date)->format('Y-m-d');
        $ba = BankAccount::find($id);
        $bb = BankBalance::accountWide($ba->id)->dateWide($date)->confirmed()->first();

        return response()->json($bb);
    }

    public function fetchStatement($id, $date)
    {
        $date = Carbon::parse($date)->format('Y-m-d');
        $ba = BankAccount::find($id);
        $bs = BankStatement::accountWide($ba->id)->dateWide($date)->first();

        return response()->json($bs);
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

    public function updateBeginning(Request $request)
    {
        $request->validate([
            'bank_account_id' => 'required',
            'balance' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'date' => 'required|date',
        ]);

        $bb = BankBalance::accountWide(vaultout($request->bank_account_id))
            ->where('remarks', 'beginning balance')->first();

        if ($bb) {
            $bb->balance = $request->balance;
            $bb->date = $request->date;
            $bb->status = 'confirmed';
            $bb->save();

            return redirect()->back()
            ->withSuccess('Beginning balance for ' . $bb->bankAccount->bank_filter . ' has been updated!');
        } else {
            return redirect()->back()
            ->withDanger('Something went wrong!');
        }
    }
}

