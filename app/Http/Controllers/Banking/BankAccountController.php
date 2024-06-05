<?php

namespace App\Http\Controllers\Banking;

use App\Exports\Banking\BankAccountExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\BankAccountStoreRequest;
use App\Http\Requests\BankAccountUpdateRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Jobs\ProcessExport;
use App\Models\Bank;
use App\Models\Banking\AccountType;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankStatement;
use App\Models\Banking\BankTransaction;
use App\Models\Currency;
use App\Notifications\ModuleCreateNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class BankAccountController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', BankAccount::class);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Company'],
            ['name' => $organization->name],
            ['name'=> 'Bank Accounts'],
        ];

        $listedStatus = listStatuses('bank-accounts', null);

        $accountTypes = AccountType::all();
        $banks = Bank::all();
        $baseCurrency = $organization->currency_id ?? 111; //or PHP
        $targetCurrency = $organization->other_currency_id ?? 147; //or USD
        $currencies = Currency::select('id', 'name', 'iso_code', 'symbol')
            ->wherein('id', [$targetCurrency, $baseCurrency])->get();
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $bankAccounts = BankAccount::organizationWide()
            ->with([
                'creator',
                'currency',
                'balances',
                'accountType'
            ])
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('banking.accounts.table', compact('bankAccounts'));
        }

        return view(
            'banking.accounts.index',
            compact('breadcrumbs', 'banks', 'bankAccounts', 'accountTypes', 'currencies')
        );
    }

    public function store(BankAccountStoreRequest $request)
    {
        $this->authorize('create', BankAccount::class);

        $organization = auser()->organization;
        $currency = Currency::find($request->currency_id);
        $ba = BankAccount::create([
            'organization_id' => $organization->id,
            'bank_id' => $request->bank_id,
            'account_number' => encrypt($request->account_number),
            'routing_number' => $request->routing_number,
            'label' => $request->label,
            'account_type_id' => $request->account_type_id,
            'currency_id' => $request->currency_id,
            'currency_code' => $currency?->iso_code,
            'creator_id' => auser()->id,
        ]);

        BankBalance::accountWide($ba->id)
            ->whereRemarks('beginning balance')
            ->firstOrCreate([
                'organization_id' => $organization->id,
                'bank_account_id' => $ba->id,
                'date' => $request->date ?? date('Y-m-d'),
                'balance' => $request->balance ?? 0,
                'status' => 'beginning',
                'remarks' => 'beginning balance',
            ]);

        /**
         * Pass an Array value of permissions.
         */
        $users = filterUsersByPermission(['list bank-accounts']);
        Notification::send($users, new ModuleCreateNotification($ba));

        return redirect()->route(userside() . '.bank-transactions.index')
            ->withSuccess('Successfully Created Bank Account');
    }

    public function update(BankAccountUpdateRequest $request, $id)
    {
        $this->authorize('update', BankAccount::class);

        $organization = auser()->organization;
        $currency = Currency::find($request->currency_id);
        $ba = BankAccount::find($id);

        $ba->organization_id = $organization->id;
        $ba->bank_id = $request->bank_id;
        $ba->account_number = encrypt($request->account_number);
        $ba->routing_number = $request->routing_number;
        $ba->label = $request->label;
        $ba->account_type_id = $request->account_type_id;
        $ba->currency_id = $request->currency_id;
        $ba->currency_code = $currency?->iso_code;
        $ba->save();

        if ($request->balance && $request->balance > 0) {
            $bb = $ba->beginning_entry;
            $bb->date = $request->date;
            $bb->balance = $request->balance;
            $bb->save();
        }

        return redirect()->route(userside() . '.bank-accounts.index')
            ->withSuccess('Successfully Updated Bank Account');
    }

    public function destroy($id)
    {
        $this->authorize('delete', BankAccount::class);

        BankAccount::findOrFail($id)->delete();

        return redirect()->route(userside() . '.bank-accounts.index')
            ->withSuccess('Successfully Deleted Bank Account');
    }

    public function edit($id)
    {
        $ba = BankAccount::find($id);
        $account_number = decrypt($ba->account_number);
        $bbalance = $ba->beginning_entry->balance ?? 0;
        $bbdate = $ba->beginning_entry->date;

        return response()->json([$ba, $account_number, $bbalance, $bbdate]);
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'beb_date' => 'required|date:Y-m-d',
            'bank_account_id' => 'required|numeric|exists:bank_accounts,id',
            'trans_code' => 'required|alpha_num',
        ]);

        $requestDate = $request->beb_date;
        if (!ymdDateFormat($requestDate)) {
            $requestDate = Carbon::createFromFormat('d-M-y', $requestDate)->format('Y-m-d');
        }
        $bankAccountId = $request->bank_account_id;

        $bankAccount = BankAccount::find($bankAccountId);
        $balanceEntry = BankBalance::accountWide($bankAccountId)
            ->dateWide($requestDate)->whereStatus('running')->first();
        $latestTransaction = BankTransaction::where('code', $request->trans_code)->first();
        if (!$latestTransaction) {
            $latestTransaction = BankTransaction::accountWide($bankAccountId)
            ->dateWide($requestDate)->latest()->first();
        }

        if ($balanceEntry) {
            BankBalance::create([
                'organization_id' => $bankAccount->organization_id,
                'balance' => $latestTransaction->balance,
                'date' => $requestDate,
                'bank_account_id' => $bankAccountId,
                'status' => 'confirmed',
                'remarks' => $latestTransaction->code,
            ]);
        } else {
            return response()->json(['type' => 'error', 'msg' => 'Balance entry not found.']);
        }

        $dateFormatted = Carbon::parse($requestDate)->format('M d, Y');

        return response()->json([
            'type' => 'success',
            'msg' => 'Bank Ending Balance for ' . $dateFormatted . ' has been confirmed with amount, ' . $bankAccount->currency->symbol . $balanceEntry->balance,
        ]);
    }

    public function unconfirm(Request $request)
    {
        $request->validate([
            'beb_date' => 'required|date:Y-m-d',
            'bank_account_id' => 'required|numeric|exists:bank_accounts,id',
        ]);

        $date = $request->beb_date;
        $bankAccountId = $request->bank_account_id;

        $bankAccount = BankAccount::find($bankAccountId);
        $balanceEntry = BankBalance::accountWide($bankAccountId)
            ->dateWide($date)->whereStatus('confirmed')->first();
        if ($balanceEntry) {
            $balanceEntry->delete();
        } else {
            return response()->json(['type' => 'error', 'msg' => 'Balance entry not found.']);
        }

        $dateFormatted = Carbon::parse($date)->format('M d, Y');

        return response()->json([
            'type' => 'success',
            'msg' => 'Bank Ending Balance for ' . $dateFormatted . ' with amount, ' . $bankAccount->currency->symbol . $balanceEntry->balance . ' has been unconfirmed.',
        ]);
    }

    public function fetchBalance($id)
    {
        $bankAccountData = BankAccount::where('id', $id)->first();

        $bb = $bankAccountData->latest_entry?->balance ?? '0.00';
        $currency = $bankAccountData->currency;

        return response()->json([$bb, $currency]);
    }

    public function fetchDateBalance($id, $date)
    {
        $date = Carbon::parse($date)->format('Y-m-d');
        $ba = BankAccount::find($id);
        $bb = BankBalance::accountWide($ba->id)
            ->dateWide($date)
            ->confirmed()
            ->first();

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
        $this->authorize('delete-any', BankAccount::class);

        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        BankAccount::whereIn('id', $bulkids)->delete();

        return redirect()->route(userside() . '.bank-accounts.index')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function updateBeginning(Request $request)
    {
        $this->authorize('update', BankAccount::class);

        $request->validate([
            'bank_account_id' => 'required',
            'balance' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'date' => 'required|date',
        ]);

        $bb = BankBalance::accountWide(decrypt($request->bank_account_id))
            ->whereStatus('beginning')->first();

        if ($bb) {
            $bb->balance = $request->balance;
            $bb->date = $request->date;
            $bb->save();

            return redirect()->back()
            ->withSuccess('Beginning balance for ' . $bb->bankAccount->bank_filter . ' has been updated!');
        } else {
            return redirect()->back()
            ->withDanger('Something went wrong!');
        }
    }

    public function updateCurrent(Request $request)
    {
        $this->authorize('update', BankAccount::class);

        $request->validate([
            'bank_account_id' => 'required',
            'balance' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'date' => 'required|date',
        ]);

        $bb = BankBalance::accountWide(decrypt($request->bank_account_id))
            ->where('date', $request->date)
            ->orderBy('status', 'desc')->first();

        if ($bb) {
            $bb->balance = $request->balance;
            $bb->date = $request->date;
            $bb->save();

            return redirect()->back()
            ->withSuccess('Current balance for ' . $bb->bankAccount->bank_filter . ' has been updated!');
        } else {
            return redirect()->back()
            ->withDanger('Something went wrong!, No Balance is found..');
        }
    }

    public function activate($cipher)
    {
        $this->authorize('update', BankAccount::class);
        $ba = BankAccount::findOrFail(decrypt($cipher));
        $ba->status = 'active';
        $ba->save();

        $msg = 'Bank account ' . $ba->bank_filter . ' has been reactivated.';

        return redirect()->route(userside() . '.bank-accounts.index')
            ->withSuccess($msg);
    }

    public function deactivate($cipher)
    {
        $this->authorize('update', BankAccount::class);
        $ba = BankAccount::findOrFail(decrypt($cipher));
        $ba->status = 'inactive';
        $ba->save();

        $msg = 'Bank account ' . $ba->bank_filter . ' has been set to inactive.';

        return redirect()->route(userside() . '.bank-accounts.index')
            ->withSuccess($msg);
    }

    public function close($cipher)
    {
        $this->authorize('update', BankAccount::class);
        $ba = BankAccount::findOrFail(decrypt($cipher));
        $ba->status = 'closed';
        $ba->save();

        $msg = 'Bank account ' . $ba->bank_filter . ' has been set to closed.';

        return redirect()->route(userside() . '.bank-accounts.index')
            ->withSuccess($msg);
    }

    public function export(ExportRequest $request)
    {
        // $this->authorize('export', $this->getCategoryPolicy());
        $organization = auser()->organization;

        ProcessExport::dispatch(new BankAccountExport($organization->id), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
                ->route(userside() . '.bank-accounts.index')
                ->withInfo('Your Export has begun and will processed in background.');
    }
}
