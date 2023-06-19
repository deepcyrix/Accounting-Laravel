<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\VendorStoreRequest;
use App\Http\Requests\VendorUpdateRequest;
use App\Models\Organization;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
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
            ['name' => 'Vendors'],
        ];

        $search = $request->get('search', '');
        $vendors = Vendor::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $organizations = Organization::all();

        if ($request->ajax()) {
            return view('core.vendors.table', compact('vendors'));
        }

        return view('core.vendors.index', compact('breadcrumbs', 'organizations', 'vendors', 'search'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(VendorStoreRequest $request)
    {
        $vendor = new Vendor();
        $vendor->organization_id = $request->organization_id;
        $vendor->company_name = $request->company_name;
        $vendor->first_name = $request->first_name;
        $vendor->middle_name = $request->middle_name;
        $vendor->last_name = $request->last_name;
        $vendor->email = $request->email;
        $vendor->tin = $request->tin;
        $vendor->save();

        return redirect()->route('core.vendors.index')->with('success', 'Successfully created vendor');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $vendor = Vendor::find($id);

        return response()->json($vendor);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function update(VendorUpdateRequest $request, $id)
    {
        $vendor = Vendor::find($id);
        $vendor->organization_id = $request->organization_id;
        $vendor->company_name = $request->company_name;
        $vendor->first_name = $request->first_name;
        $vendor->middle_name = $request->middle_name;
        $vendor->last_name = $request->last_name;
        $vendor->email = $request->email;
        $vendor->tin = $request->tin;
        $vendor->save();

        return redirect()->route('core.vendors.index')->with('success', 'Successfully updated vendor');
    }

    public function ajaxStore(VendorStoreRequest $request)
    {
        $vendor = new Vendor();
        $vendor->organization_id = $request->organization_id;
        $vendor->company_name = $request->company_name;
        $vendor->first_name = $request->first_name;
        $vendor->middle_name = $request->middle_name;
        $vendor->last_name = $request->last_name;
        $vendor->email = $request->email;
        $vendor->tin = $request->tin;
        $vendor->save();

        return response()->json(['message' => 'Vendor created successfully']);
    }

    public function fetch(Request $request)
    {
        // Retrieve the options data from the database or any other source
        $vendors = Vendor::organizationWide()->get();

        // Return the options data as JSON response
        return response()->json($vendors);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $vendor = Vendor::find($id)->delete();

        return redirect()->route('core.vendors.index')->with('success', 'Successfully deleted vendor');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to approve.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $vendors = Vendor::find($bulkids);

        foreach ($vendors as $vendor) {
            $vendor->delete();
        }

        return redirect()->route('core.vendors.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
