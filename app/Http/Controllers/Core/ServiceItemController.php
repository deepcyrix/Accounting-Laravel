<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\ServiceItemStoreRequest;
use App\Http\Requests\Deep\ServiceItemUpdateRequest;
use App\Models\Inflows\ServiceItem;
use App\Models\Organization;
use Illuminate\Http\Request;

class ServiceItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Service Items'],
        ];

        $search = $request->get('search', '');
        $service_items = ServiceItem::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $organizations = Organization::all();

        if ($request->ajax()) {
            return view('core.service-items.table', compact('service_items'));
        }

        return view('core.service-items.index', compact('breadcrumbs', 'organizations', 'service_items', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ServiceItemStoreRequest $request)
    {
        $validated = $request->validated();

        $si = new ServiceItem();
        $si->name = $request->name;
        $si->organization_id = $request->organization_id;
        $si->amount = $request->amount;
        $si->kind = $request->kind;
        $si->vat_type = $request->vat_type;
        $si->description = $request->description;
        $si->save();

        return redirect()->route('core.service-items.index')->with('success', 'Successfully Created Service Item');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $si = ServiceItem::find($id);

        return response()->json($si);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ServiceItemUpdateRequest $request, $id)
    {
        $validated = $request->validated();

        $si = ServiceItem::find($id);
        $si->name = $request->name;
        $si->organization_id = $request->organization_id;
        $si->amount = $request->amount;
        $si->kind = $request->kind;
        $si->vat_type = $request->vat_type;
        $si->description = $request->description;
        $si->save();

        return redirect()->route('core.service-items.index')->with('success', 'Successfully Updated Service Item');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $si = ServiceItem::find($id)->delete();

        return redirect()->route('core.service-items.index')->with('success', 'Successfully Deleted Service Item');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to approve.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $sis = ServiceItem::find($bulkids);

        foreach ($sis as $si) {
            $si->delete();
        }

        return redirect()->route('core.service-items.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
