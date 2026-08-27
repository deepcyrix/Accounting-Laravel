<?php
// AI-CONTEXT-NOTE:{"R":"CRUD + export controller for Banking > Bank Accounts; index serves both the All Bank Accounts tab and the Ending Balance Per Month tab.","IDD":[{"?":"export() branches on request tab param: endingBalancePerMonth dispatches BankAccountEndingBalanceExport (with year/search), otherwise BankAccountExport"}],"A":[{"!!!":"app/Exports/Banking/BankAccountEndingBalanceExport.php","CRITICAL":"instantiated when tab=endingBalancePerMonth"},{"!":"resources/views/banking/accounts/index.blade.php","How it's affected":"export modal URL forwards request params incl. tab/year; tabs drive index() branching"},{"?":"resources/views/banking/accounts/table-ending-balance.blade.php","How it's affected":"web view of the ending balance data"}],"AB":[{"?":"listStatuses('bank-accounts') config and BankAccount scopes (search, statusSort)","What changes to it impact this file":"row filtering/ordering on both tabs"}],"E":[{"!!!":"XLS export from Ending Balance Per Month tab must contain month-per-column balances, not the All Bank Accounts layout"},{"!!":"All Bank Accounts export unchanged"},{"*":"php -l after edits"}]}

namespace App\Http\Controllers\Banking;

use App\Exports\Banking\BankAccountExport;
use App\Exports\Banking\BankAccountEndingBalanceExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Banking\BankAccountStoreRequest;
use App\Http\Requests\Banking\BankAccountUpdateRequest;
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
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Company'],
            ['name' => $organization->name],
            ['name' => 'Bank Accounts'],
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
                // 'balances',
                'accountType',
            ])
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest()
            ->paginate(50)
            ->withQueryString();

        $endOfMonthDates = collect([]);
        if ($request->get('tab') == 'endingBalancePerMonth') {
            $year = $request->get('year') ?? Carbon::now()->year;
            $endOfMonthDates = [];

            for ($month = 1; $month <= 12; $month++) {
                $date = Carbon::createFromDate($year, $month, 1)->endOfMonth()->format('Y-m-d');
                $endOfMonthDates[] = $date;
            }
        }

        if ($request->ajax()) {
            return view('banking.accounts.table', compact('bankAccounts'));
        }

        return view(
            'banking.accounts.index',
            compact(
                'breadcrumbs',
                'banks',
                'bankAccounts',
                'accountTypes',
                'currencies',
                'endOfMonthDates'
            )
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
            'description' => $request->description,
            'account_type_id' => $request->account_type_id,
            'currency_id' => $request->currency_id,
            'currency_code' => $currency?->iso_code,
            'opening_balance' => $request->balance,
            'opening_date' => $request->date ?? date('Y-m-d'),
            'conversion_rate' => $request->conversion_rate ?? 0,
            'creator_id' => auser()->id,
        ]);

        /**
         * Pass an Array value of permissions.
         */
        $users = filterUsersByPermission(['list bank-accounts']);
        Notification::send($users, new ModuleCreateNotification($ba));

        return redirect()->route(userside().'.bank-transactions.index')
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
        $ba->description = $request->description;
        $ba->account_type_id = $request->account_type_id;
        $ba->currency_id = $request->currency_id;
        $ba->currency_code = $currency?->iso_code;
        $ba->opening_balance = $request->balance;
        $ba->opening_date = $request->date;
        $ba->conversion_rate = $request->conversion_rate;
        $ba->save();

        return redirect()->route(userside().'.bank-accounts.index')
            ->withSuccess('Successfully Updated Bank Account');
    }

    public function destroy($id)
    {
        $this->authorize('delete', BankAccount::class);

        BankAccount::findOrFail($id)->delete();

        return redirect()->route(userside().'.bank-accounts.index')
            ->withSuccess('Successfully Deleted Bank Account');
    }

    public function edit($id)
    {
        $ba = BankAccount::find($id);
        $account_number = decrypt($ba->account_number);
        // $bbalance = $ba->beginning_entry->balance ?? 0;
        // $bbdate = $ba->beginning_entry->date;

        return response()->json([$ba, $account_number]);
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
        $bankAccounts = BankAccount::findOrFail($bulkids);

        foreach ($bankAccounts as $ba) {
            $ba->delete();
        }

        return redirect()->route(userside().'.bank-accounts.index')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', BankAccount::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route(userSide().'.bank-accounts.index'), 'name' => 'Bank Accounts'],
            ['name' => "Bank Account Archives for $organization->name"],
        ];
        $listedStatus = listStatuses('bank-accounts', null);

        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $bankAccounts = BankAccount::organizationWide()
            ->onlyTrashed()
            ->with([
                'creator',
                'currency',
                // 'balances',
                'accountType',
            ])
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest()
            ->paginate(50)
            ->withQueryString();

            if ($request->ajax()) {
                return view('banking.accounts.table', compact('bankAccounts'));
            }

            return view(
                'banking.accounts.archives',
                compact('breadcrumbs', 'bankAccounts')
            );
    }

    public function forceDelete($id)
    {
        $voucher = BankAccount::organizationWide()
            ->withTrashed()
            ->where('id', $id)->firstOrFail();
        $this->authorize('force-delete', $voucher, BankAccount::class);

        $voucher->forceDelete();

        return redirect()
            ->route(userSide().'.bank-accounts.archives')
            ->withSuccess("Bank Account entry deleted!");
    }

    public function restore($id)
    {
        $voucher = BankAccount::organizationWide()->withTrashed()->findOrFail($id);
        $this->authorize('restore', $voucher, BankAccount::class);

        $voucher->restore();
        tracelog($voucher, 'restored');

        return redirect()
            ->route(userSide().'.bank-accounts.archives')
            ->withSuccess("BankAccount entry has been restored successfully!");
    }

    public function activate($cipher)
    {
        $this->authorize('update', BankAccount::class);
        $ba = BankAccount::findOrFail(decrypt($cipher));
        $ba->status = 'active';
        $ba->save();

        $msg = 'Bank account '.$ba->bank_filter.' has been reactivated.';

        return redirect()->route(userside().'.bank-accounts.index')
            ->withSuccess($msg);
    }

    public function deactivate($cipher)
    {
        $this->authorize('update', BankAccount::class);
        $ba = BankAccount::findOrFail(decrypt($cipher));
        $ba->status = 'inactive';
        $ba->save();

        $msg = 'Bank account '.$ba->bank_filter.' has been set to inactive.';

        return redirect()->route(userside().'.bank-accounts.index')
            ->withSuccess($msg);
    }

    public function close($cipher)
    {
        $this->authorize('update', BankAccount::class);
        $ba = BankAccount::findOrFail(decrypt($cipher));
        $ba->status = 'closed';
        $ba->save();

        $msg = 'Bank account '.$ba->bank_filter.' has been set to closed.';

        return redirect()->route(userside().'.bank-accounts.index')
            ->withSuccess($msg);
    }

    public function export(ExportRequest $request)
    {
        // $this->authorize('export', $this->getCategoryPolicy());
        $organization = auser()->organization;

        // Export must match the active tab: "Ending Balance Per Month" has its own layout
        if ($request->get('tab') === 'endingBalancePerMonth') {
            $export = new BankAccountEndingBalanceExport(
                $organization->id,
                $request->get('year'),
                $request->get('search', ''),
                $request->get('status', ''),
            );
        } else {
            $export = new BankAccountExport($organization->id);
        }

        ProcessExport::dispatch($export, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route(userside().'.bank-accounts.index')
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
