<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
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

        if ($request->ajax()) {
            return view('core.vendors.table', compact('vendors'));
        }

        return view('core.vendors.index', compact('breadcrumbs', 'vendors', 'search'));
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
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $ip = new Vendor();
        $ip->name = $request->name;
        $ip->save();

        return redirect()->route('core.vendors.index')->with('success', 'Successfully Created Vendor');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function show(Vendor $vendor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $ip = Vendor::find($id);

        return response()->json($ip);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $ip = Vendor::find($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $ip->name = $request->name;
        $ip->save();

        return redirect()->route('core.vendors.index')->with('success', 'Successfully Updated Vendor');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $ip = Vendor::find($id)->delete();

        return redirect()->route('core.vendors.index')->with('success', 'Successfully Deleted Vendor');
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

        foreach ($vendors as $ip) {
            $ip->delete();
        }

        return redirect()->route('core.vendors.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
