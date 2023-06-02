<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerStoreRequest;
use App\Http\Requests\CustomerUpdateRequest;
use App\Models\Customer;
use App\Models\Organization;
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

        return view('core.customers.index', compact('breadcrumbs', 'organizations', 'customers', 'search'));
    }

    public function store(CustomerStoreRequest $request)
    {
        $cus = new Customer();
        $cus->organization_id = $request->organization_id;
        $cus->company_name = $request->company_name;
        $cus->first_name = $request->first_name;
        $cus->middle_name = $request->middle_name;
        $cus->last_name = $request->last_name;
        $cus->email = $request->email;
        $cus->tin = $request->tin;
        $cus->save();

        return redirect()->route('core.customers.index')->with('success', 'Successfully created customer');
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
    public function update(CustomerUpdateRequest $request, $id)
    {
        $cus = Customer::find($id);
        $cus->organization_id = $request->organization_id;
        $cus->company_name = $request->company_name;
        $cus->first_name = $request->first_name;
        $cus->middle_name = $request->middle_name;
        $cus->last_name = $request->last_name;
        $cus->email = $request->email;
        $cus->tin = $request->tin;
        $cus->save();

        return redirect()->route('core.customers.index')->with('success', 'Successfully Updated Customer');
    }

    public function ajaxStore(CustomerStoreRequest $request)
    {
        $cus = new Customer();
        $cus->organization_id = $request->organization_id;
        $cus->company_name = $request->company_name;
        $cus->first_name = $request->first_name;
        $cus->middle_name = $request->middle_name;
        $cus->last_name = $request->last_name;
        $cus->email = $request->email;
        $cus->tin = $request->tin;
        $cus->save();

        return response()->json(['message' => 'Customer created successfully']);
    }

    public function fetch(Request $request)
    {
        // Retrieve the options data from the database or any other source
        $customers = Customer::organizationWide()->get();

        // Return the options data as JSON response
        return response()->json($customers);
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

        foreach ($customers as $customer) {
            $customer->delete();
        }

        return redirect()->route('core.customers.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
