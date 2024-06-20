<?php

namespace App\Http\Controllers\Funding;

use App\Http\Controllers\Controller;
use App\Models\Funds\FundAccount;
use App\Models\Funds\FundBalance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BalanceController extends Controller
{
    public function index(Request $request, $cipher)
    {
        $this->authorize('view-any', FundAccount::class);

        $fundAccount = FundAccount::find(decrypt($cipher));
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Funding'],
            ['link' => route(userside().'.fund-accounts.index'), 'name' => 'Funding Accounts'],
            ['name' => $fundAccount->bank_filter],
        ];

        $search = $request->get('search', '');
        $balances = FundBalance::organizationWide()
            ->accountWide($fundAccount->id)
            ->search($search)
            ->sortable()
            ->orderBy('date', 'desc')
            ->paginate(20)
            ->withQueryString();

        if ($request->ajax()) {
            return view('funding.balances.table', compact('balances'));
        }

        return view('funding.balances.index', compact('breadcrumbs', 'cipher', 'balances'));
    }

    public function show($id)
    {
        $balance = FundBalance::query()->findOrFail($id);

        return response()->json($balance);
    }

    public function sync($cipher)
    {
        $this->authorize('view-any', FundAccount::class);
        $account = FundAccount::find(decrypt($cipher));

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
            $latestDatebalanceEntry = FundBalance::accountWide($account->id)
                ->dateWide($latestDateFormatted)->get();
            $countEntries = $latestDatebalanceEntry->where('status', 'running')->count();
            if ($countEntries >= 1) {
                foreach ($latestDatebalanceEntry->where('status', 'running') as $entry) {
                    $entry->delete();
                    $countEntries -= 1;
                }
            }
            if ($countEntries == 0) {
                $bb = FundBalance::create([
                    'organization_id' => $account->organization_id,
                    'fund_account_id' => $account->id,
                    'date' => $latestDateFormatted,
                    'balance' => $latestTransaction->balance,
                    'status' => 'running',
                ]);
            }
            $latestDate->addDays(1);
        }

        return redirect()
            ->route(userside().'.fund-balances.index', $cipher)
            ->withSuccess('Fund balance history synced to date..');
    }

    public function update(Request $request, $id)
    {
        $balance = FundBalance::query()->findOrFail($id);

        $balance->update(['balance' => $request->input('balance')]);

        $cipher = encrypt($balance->fundAccount->id);

        return redirect()->route(userside().'.fund-balances.index', $cipher)->withSuccess('Fund Balance Updated Successfully');
    }
}
