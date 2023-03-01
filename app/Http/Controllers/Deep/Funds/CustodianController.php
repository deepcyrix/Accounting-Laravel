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

        $cd->organization_id = auser()->active_organization_id;
        $cd->name = $request->name;
        $cd->position = $request->position;
        $cd->email = $request->email;
        $cd->contact_num = $request->contact_num;
        $cd->save();

        return redirect()->back()
            ->withSuccess('Successfully Created Custodian');
    }
}
