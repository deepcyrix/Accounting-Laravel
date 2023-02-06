<?php

namespace App\Http\Controllers\Core;

use App\Models\Customer;
use App\Models\Organization;
use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\ServiceItemStoreRequest;
use App\Http\Requests\Deep\ServiceItemUpdateRequest;
use Illuminate\Http\Request;

class CustomerController extends Controller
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
            ['name' => 'Customers'],
        ];

        $search = $request->get('search', '');
        $customers = Customer::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $organizations = Organization::all();

        if ($request->ajax()) {
            return view('core.customers.table', compact('customers'));
        }

        return view('core.customers.index', compact('breadcrumbs','organizations', 'customers','search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'organization_id' => 'required|exists:mysql2.organizations,id'
        ]);

        $cus = new Customer();
        $cus->name = $request->name;
        $cus->organization_id = $request->organization_id;
        $cus->save();

        return redirect()->route('core.customers.index')->with('success', 'Successfully Created Customer');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $si = Customer::find($id);

        return response()->json($si);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'organization_id' => 'required|exists:mysql2.organizations,id'
        ]);

        $cus = Customer::find($id);
        $cus->name = $request->name;
        $cus->organization_id = $request->organization_id;
        $cus->save();

        return redirect()->route('core.customers.index')->with('success', 'Successfully Updated Customer');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $si = Customer::find($id)->delete();

        return redirect()->route('core.customers.index')->with('success', 'Successfully Deleted Customer');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to approve.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $customers = Customer::find($bulkids);

        foreach ($customers as $p) {
            $p->delete();
        }

        return redirect()->route('core.customers.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
