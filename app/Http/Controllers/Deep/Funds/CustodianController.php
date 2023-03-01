<?php

namespace App\Http\Controllers\Deep\Funds;

use App\Models\Currency;
use App\Models\Funds\Custodian;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustodianController extends Controller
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

        $currencies = Currency::select('id', 'name')->get();
        $search = $request->get('search', '');
        $custodians = Custodian::organizationWide()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.funds.custodians.table', compact('custodians'));
        }

        return view(
            'deep.funds.custodians.index',
            compact('breadcrumbs', 'custodians', 'currencies')
        );
    }

    public function store(CustodianStoreRequest $request)
    {
        $cd = new Custodian();

        $ba->organization_id = auser()->active_organization_id;
        $ba->bank_id = $request->bank_id;
        $ba->account_number = vaultin($request->account_number);
        $ba->routing_number = $request->routing_number;
        $ba->label = $request->label;
        $ba->account_type_id = $request->account_type_id;
        $ba->currency_id = $request->currency_id;
        $ba->save();

        $bbf = BankBalance::accountWide($ba->id)
            ->whereRemarks('beginning balance')->first();
        if(!$bbf){
            $bb = BankBalance::create([
                'bank_account_id' => $ba->id,
                'date' => date('Y-m-d'),
                'balance' => 0,
                'remarks' => 'beginning balance'
            ]);
        }

        return redirect()->back()
            ->withSuccess('Successfully Created Bank Account');
    }
}
