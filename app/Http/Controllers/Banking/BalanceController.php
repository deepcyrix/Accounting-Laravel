<?php

namespace App\Http\Controllers\Banking;

use App\Http\Controllers\Controller;
use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BalanceController extends Controller
{
    public function index(Request $request, $cipher)
    {
        $this->authorize('view-any', BankAccount::class);

        $bankAccount = BankAccount::find(decrypt($cipher));
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Banking'],
            ['link' => route(userside().'.bank-accounts.index'), 'name' => 'Banks Accounts'],
            ['name' => $bankAccount->bank_filter],
        ];

        $search = $request->get('search', '');
        $balances = BankBalance::organizationWide()
            ->accountWide($bankAccount->id)
            ->search($search)
            ->sortable()
            ->orderBy('date', 'desc')
            ->paginate(20)
            ->withQueryString();

        if ($request->ajax()) {
            return view('banking.balances.table', compact('balances'));
        }

        return view('banking.balances.index', compact('breadcrumbs', 'cipher', 'balances'));
    }

    public function show($id)
    {
        $balance = BankBalance::query()->findOrFail($id);

        return response()->json($balance);
    }

    public function sync($cipher)
    {
        $this->authorize('view-any', BankAccount::class);
        $account = BankAccount::find(decrypt($cipher));

        $startTransaction = $account->beginning_entry;
        $latestDate = Carbon::parse($startTransaction->date);
        $currentDate = Carbon::now();

        while ($latestDate->lessThanOrEqualTo($currentDate)) {
            $latestDateFormatted = $latestDate->format('Y-m-d');
            $latestTransaction = $account->transactions()->where('date', '<=', $latestDateFormatted)
                ->latest('date')
                ->orderBy('level', 'desc')
                ->first();
            if (! $latestTransaction) {
                $latestTransaction = $account->balances()->where('date', '<=', $latestDateFormatted)
                    ->latest('date')->first();
            }
            $latestDatebalanceEntry = BankBalance::accountWide($account->id)
                ->dateWide($latestDateFormatted)->get();
            $countEntries = $latestDatebalanceEntry->where('status', 'running')->count();
            if ($countEntries >= 1) {
                foreach ($latestDatebalanceEntry->where('status', 'running') as $entry) {
                    $entry->delete();
                    $countEntries -= 1;
                }
            }
            if ($countEntries == 0) {
                $bb = BankBalance::create([
                    'organization_id' => $account->organization_id,
                    'bank_account_id' => $account->id,
                    'date' => $latestDateFormatted,
                    'balance' => $latestTransaction->balance,
                    'status' => 'running',
                ]);
            }
            $latestDate->addDays(1);
        }

        return redirect()
            ->route(userside().'.bank-balances.index', $cipher)
            ->withSuccess('Bank balance history synced to date..');
    }

    public function update(Request $request, $id)
    {
        $balance = BankBalance::query()->findOrFail($id);

        $balance->update(['balance' => $request->input('balance')]);

        $cipher = encrypt($balance->bankAccount->id);

        return redirect()->route(userside().'.bank-balances.index', $cipher)->withSuccess('Bank Balance Updated Successfully');
    }
}
