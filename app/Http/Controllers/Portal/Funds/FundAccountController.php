<?php

namespace App\Http\Controllers\Portal\Funds;

use App\Http\Controllers\Controller;
use App\Models\Funds\FundAccount;
use App\Models\Funds\FundBalance;
use App\Models\Funds\Custodian;
use App\Models\Currency;
use App\Http\Requests\Portal\FundAccountStoreRequest;
use App\Http\Requests\Portal\FundAccountUpdateRequest;
use Illuminate\Http\Request;

class FundAccountController extends Controller
{
    public function index(Request $request)
    {
        $org = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Company'],
            ['name' => $org->name],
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
        $custodians = Custodian::select('id','name')->get();

        if ($request->ajax()) {
            return view('portal.funds.fund-accounts.table', compact('fundAccounts'));
        }

        return view(
            'portal.funds.fund-accounts.index',
            compact('breadcrumbs', 'fundAccounts','currencies','custodians')
        );
    }

    public function store(FundAccountStoreRequest $request)
    {
        $org = auser()->organization;
        $fa = new FundAccount();

        $fa->organization_id = auser()->active_organization_id;
        $fa->label = $request->label;
        $fa->purpose = $request->purpose;
        $fa->category = $request->category;
        $fa->currency_id = $request->currency_id;
        $fa->custodian_id = $request->custodian_id;
        $fa->save();

        $bbf = FundBalance::accountWide($fa->id)
            ->whereRemarks('beginning balance')->first();
        if(!$bbf){
            $bb = FundBalance::create([
                'organization_id' => $org->id,
                'fund_account_id' => $fa->id,
                'date' => date('Y-m-d'),
                'balance' => 0,
                'remarks' => 'beginning balance'
            ]);
        }

        return redirect()->route('portal.fund-accounts.index')
            ->withSuccess('Successfully Created Fund Account');
    }

    public function edit($id)
    {
        $ba = FundAccount::find($id);
        return response()->json($ba);
    }
    
    public function update(FundAccountUpdateRequest $request,$id)
    {
        $fa = FundAccount::find($id);

        $fa->organization_id = auser()->active_organization_id;
        $fa->label = $request->label;
        $fa->purpose = $request->purpose;
        $fa->category = $request->category;
        $fa->currency_id = $request->currency_id;
        $fa->custodian_id = $request->custodian_id;
        $fa->save(); //saveQuietly() if want to disable update event

        return redirect()->route('portal.fund-accounts.index')
            ->withSuccess('Successfully Created Custodian');
    }

    public function destroy($id)
    {
        FundAccount::find($id)->deleteQuietly(); //deleteQuietly disable deleted event

        return redirect()->route('portal.fund-accounts.index')
            ->withSuccess('Successfully Deleted Custodian');
    }

    public function batchDelete(Request $request)
    {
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

        return redirect()->route('portal.fund-accounts.index')
            ->withSuccess('Selected entries have been deleted!');
    }
}
