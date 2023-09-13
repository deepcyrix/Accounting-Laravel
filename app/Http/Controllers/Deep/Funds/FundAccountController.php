<?php

namespace App\Http\Controllers\Deep\Funds;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Deep\FundAccountStoreRequest;
use App\Http\Requests\Deep\FundAccountUpdateRequest;
use App\Models\Currency;
use App\Models\Funds\Custodian;
use App\Models\Funds\FundAccount;
use App\Models\Funds\FundBalance;
use App\Models\Funds\FundTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FundAccountController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', FundAccount::class);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Company'],
            ['name' => $organization->name],
            ['name'=> 'Fund Accounts'],
        ];

        $search = $request->get('search', '');
        $fundAccounts = FundAccount::organizationWide()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $currencies = Currency::select('id', 'name')->get();
        $custodians = Custodian::select('id', 'name')->get();

        if ($request->ajax()) {
            return view('deep.funds.fund-accounts.table', compact('fundAccounts'));
        }

        return view(
            'deep.funds.fund-accounts.index',
            compact('breadcrumbs', 'fundAccounts', 'currencies', 'custodians')
        );
    }

    public function store(FundAccountStoreRequest $request)
    {
        $this->authorize('create', FundAccount::class);

        $organization = auser()->organization;
        $fa = new FundAccount();

        $fa->organization_id = auser()->active_organization_id;
        $fa->label = $request->label;
        $fa->purpose = $request->purpose;
        $fa->category = $request->category;
        $fa->currency_id = $request->currency_id;
        $fa->custodian_id = $request->custodian_id;
        $fa->creator_id = auser()->id;
        $fa->save();

        // $bbf = FundBalance::accountWide($fa->id)
        //     ->whereRemarks('beginning balance')->first();
        // if (!$bbf) {
        //     $bb = FundBalance::create([
        //         'organization_id' => $organization->id,
        //         'fund_account_id' => $fa->id,
        //         'date' => date('Y-m-d'),
        //         'balance' => 0,
        //         'remarks' => 'beginning balance',
        //     ]);
        // }

        FundBalance::accountWide($fa->id)
            ->whereRemarks('beginning balance')
            ->firstOrCreate([
                'organization_id' => $organization->id,
                'fund_account_id' => $fa->id,
                'date' => $request->date ?? date('Y-m-d'),
                'balance' => $request->balance ?? 0,
                'status' => 'beginning',
                'remarks' => 'beginning balance',
            ]);

        // return redirect()->route('deep.fund-accounts.index')
        //     ->withSuccess('Successfully Created Fund Account');
        return redirect()->route('deep.fund-transactions.index')
            ->withSuccess('Successfully Created Fund Account');
    }

    public function edit($id)
    {
        $ba = FundAccount::find($id);
        $bbalance = $ba->beginning_entry->balance ?? 0;
        $bbdate = $ba->beginning_entry->date;

        return response()->json([$ba, $bbalance, $bbdate]);
    }

    public function update(FundAccountUpdateRequest $request, $id)
    {
        $this->authorize('update', FundAccount::class);

        $fa = FundAccount::find($id);

        $fa->organization_id = auser()->active_organization_id;
        $fa->label = $request->label;
        $fa->purpose = $request->purpose;
        $fa->category = $request->category;
        $fa->currency_id = $request->currency_id;
        $fa->custodian_id = $request->custodian_id;
        $fa->save(); //saveQuietly() if want to disable update event

        return redirect()->route('deep.fund-accounts.index')
            ->withSuccess('Successfully Updated Fund Account');
    }

    public function destroy($id)
    {
        $this->authorize('delete', FundAccount::class);

        FundAccount::find($id)->deleteQuietly(); //deleteQuietly disable deleted event

        return redirect()->route('deep.fund-accounts.index')
            ->withSuccess('Successfully Deleted Fund Account');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', FundAccount::class);

        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $records = FundAccount::whereIn('id', $bulkids)->get();

        foreach ($records as $record) {
            $record->deleteQuietly();
        }//deleteQuietly disable deleted event

        return redirect()->route('deep.fund-accounts.index')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function confirm(Request $request)
    {
        $this->authorize('update', FundAccount::class);

        $request->validate([
            'beb_date' => 'required|date:Y-m-d',
            'fund_account_id' => 'required|numeric|exists:fund_accounts,id',
        ]);

        $date = Carbon::parse($request->beb_date)->format('Y-m-d');
        $datex = Carbon::parse($request->beb_date)->format('M d, Y');
        $fundAccountId = $request->fund_account_id;
        $fundAcct = FundAccount::find($fundAccountId);
        $latestTransaction = FundTransaction::fund($fundAccountId)->todate($date)->latest()->first();
        $balanceEntry = FundBalance::accountWide($fundAccountId)->dateWide($date)->first();

        //$balanceEntry is null
        if ($balanceEntry->status != 'confirmed') {
            $balanceEntry = FundBalance::create([
                'organization_id' => $fundAcct->organization->id,
                'balance' => $latestTransaction->balance,
                'date' => $date,
                'fund_account_id' => $fundAccountId,
                'status' => 'confirmed',
            ]);
        }

        return response()->json(['msg' => 'fund Ending Balance for ' . $datex . ' has been confirmed with amount, ' . $fundAcct->currency->symbol . $balanceEntry->balance]);
    }

    public function unconfirm(Request $request)
    {
        $this->authorize('update', FundAccount::class);

        $request->validate([
            'beb_date' => 'required|date:Y-m-d',
            'fund_account_id' => 'required|numeric|exists:fund_accounts,id',
        ]);

        $date = Carbon::parse($request->beb_date)->format('Y-m-d');
        $datex = Carbon::parse($request->beb_date)->format('M d, Y');
        $fundAccountId = $request->fund_account_id;
        $fundAcct = FundAccount::find($fundAccountId);
        $latestTransaction = FundTransaction::fund($fundAccountId)->todate($date)->latest()->first();
        $balanceEntry = FundBalance::accountWide($fundAccountId)->dateWide($date)->first();

        if ($balanceEntry->status == 'confirmed') {
            $balanceEntry->status = 'running';
        }

        if ($latestTransaction->status == 'confirmed') {
            $latestTransaction->status = 'running';
        }

        return response()->json(['msg' => 'Fund Ending Balance for ' . $datex . ' has been unconfirmed..']);
    }

    public function fetchBalance($id)
    {
        $ba = FundAccount::find($id);
        //$bb = BankBalance::accountWide($ba->id)->todate()->confirmed()->latest()->first() ?? ['balance'=> 0.00];
        $bb = $ba->current_balance ?? '0.00';
        $currency = $ba->currency;

        return response()->json([$bb, $currency]);
    }

    public function updateBeginning(Request $request)
    {
        $this->authorize('update', FundAccount::class);

        $request->validate([
            'fund_account_id' => 'required',
            'balance' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'date' => 'required|date',
        ]);

        $bb = FundBalance::accountWide(vaultout($request->fund_account_id))
            ->where('remarks', 'beginning balance')->first();

        if ($bb) {
            $bb->balance = $request->balance;
            $bb->date = $request->date;
            $bb->save();

            return redirect()->back()
            ->withSuccess('Beginning balance for ' . $bb->fundAccount->label . ' has been updated!');
        } else {
            return redirect()->back()
            ->withDanger('Something went wrong!');
        }
    }
}
