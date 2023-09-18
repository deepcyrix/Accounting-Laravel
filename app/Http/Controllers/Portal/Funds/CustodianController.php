<?php

namespace App\Http\Controllers\Portal\Funds;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CustodianStoreRequest;
use App\Http\Requests\Portal\CustodianUpdateRequest;
use App\Models\Currency;
use App\Models\Funds\Custodian;
use Illuminate\Http\Request;

class CustodianController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Custodian::class);

        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => "/", 'name'=>"Home"],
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
            return view('portal.funds.custodians.table', compact('custodians'));
        }

        return view(
            'portal.funds.custodians.index',
            compact('breadcrumbs', 'custodians', 'currencies')
        );
    }

    public function store(CustodianStoreRequest $request)
    {
        $this->authorize('create', Custodian::class);

        $cd = new Custodian();

        $cd->organization_id = auser()->active_organization_id;
        $cd->name = $request->name;
        $cd->position = $request->position;
        $cd->email = $request->email;
        $cd->contact_num = $request->contact_num;
        $cd->creator_id = auser()->id;
        $cd->save();

        return redirect()->route('portal.custodians.index')
            ->withSuccess('Successfully Created Custodian');
    }

    public function edit($id)
    {
        $ba = Custodian::find($id);

        return response()->json($ba);
    }

    public function update(CustodianUpdateRequest $request, $id)
    {
        $this->authorize('update', Custodian::class);

        $cd = Custodian::find($id);

        $cd->organization_id = auser()->active_organization_id;
        $cd->name = $request->name;
        $cd->position = $request->position;
        $cd->email = $request->email;
        $cd->contact_num = $request->contact_num;
        $cd->save(); //saveQuietly() if want to disable update event

        return redirect()->route('portal.custodians.index')
            ->withSuccess('Successfully Created Custodian');
    }

    public function destroy($id)
    {
        $this->authorize('delete', Custodian::class);

        Custodian::find($id)->deleteQuietly(); //deleteQuietly disable deleted event

        return redirect()->route('portal.custodians.index')
            ->withSuccess('Successfully Deleted Custodian');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', Custodian::class);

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

        return redirect()->route('portal.custodians.index')
            ->withSuccess('Selected entries have been deleted!');
    }
}
