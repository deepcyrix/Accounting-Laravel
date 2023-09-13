<?php

namespace App\Http\Controllers\Deep\Funds;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Deep\CustodianStoreRequest;
use App\Http\Requests\Deep\CustodianUpdateRequest;
use App\Models\Currency;
use App\Models\Funds\Custodian;
use Illuminate\Http\Request;

class CustodianController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Company'],
            ['name' => $organization->name],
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
        $cd->creator_id = auser()->id;
        $cd->save();

        return redirect()->route('deep.custodians.index')
            ->withSuccess('Successfully Created Custodian');
    }

    public function edit($id)
    {
        $ba = Custodian::find($id);

        return response()->json($ba);
    }

    public function update(CustodianUpdateRequest $request, $id)
    {
        $cd = Custodian::find($id);

        $cd->organization_id = auser()->active_organization_id;
        $cd->name = $request->name;
        $cd->position = $request->position;
        $cd->email = $request->email;
        $cd->contact_num = $request->contact_num;
        $cd->save(); //saveQuietly() if want to disable update event

        return redirect()->route('deep.custodians.index')
            ->withSuccess('Successfully Created Custodian');
    }

    public function destroy($id)
    {
        Custodian::find($id)->deleteQuietly(); //deleteQuietly disable deleted event

        return redirect()->route('deep.custodians.index')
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
        $records = Custodian::whereIn('id', $bulkids)->get();

        foreach ($records as $record) {
            $record->deleteQuietly();
        }//deleteQuietly disable deleted event

        return redirect()->route('deep.custodians.index')
            ->withSuccess('Selected entries have been deleted!');
    }
}
