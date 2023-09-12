<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerStoreRequest;
use App\Http\Requests\CustomerUpdateRequest;
use App\Models\Address;
use App\Models\Customer;
use App\Models\Organization;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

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
        $customer = new Customer();
        $customer->organization_id = $request->organization_id;
        $customer->company_name = $request->company_name;
        $customer->first_name = $request->first_name;
        $customer->middle_name = $request->middle_name;
        $customer->last_name = $request->last_name;
        $customer->email = $request->email;
        $customer->tin = $request->tin;
        $customer->contact_num = $request->contact_num;
        $customer->save();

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
        $customer = Customer::find($id);
        $customer->organization_id = auser()->active_organization_id;
        $customer->company_name = $request->company_name;
        $customer->first_name = $request->first_name;
        $customer->middle_name = $request->middle_name;
        $customer->last_name = $request->last_name;
        $customer->email = $request->email;
        $customer->tin = $request->tin;
        $customer->contact_num = $request->contact_num;
        $customer->save();

        return redirect()->route('core.customers.index')->with('success', 'Successfully Updated Customer');
    }

    public function ajaxStore(CustomerStoreRequest $request)
    {
        $customer = new Customer();
        $customer->organization_id = auser()->active_organization_id;
        $customer->company_name = $request->company_name;
        $customer->first_name = $request->first_name;
        $customer->middle_name = $request->middle_name;
        $customer->last_name = $request->last_name;
        $customer->email = $request->email;
        $customer->tin = $request->tin;
        $customer->contact_num = $request->contact_num;
        $customer->save();

        $address = new Address();
        $address->type = 'primary';
        $address->line = $request->line;
        $address->city = $request->city;
        $address->region = $request->region;
        $address->country = $request->country;
        $address->zip = $request->zip;
        $address->save();
        $customer->addresses()->save($address);

        return response()->json(['message' => 'Customer created successfully']);
    }

    public function ajaxUpdate(CustomerStoreRequest $request)
    {
        $customer = Customer::find($request->customer_edit_id);
        if ($customer) {
            $customer->organization_id = auser()->active_organization_id;
            $customer->company_name = $request->company_name;
            $customer->first_name = $request->first_name;
            $customer->middle_name = $request->middle_name;
            $customer->last_name = $request->last_name;
            $customer->email = $request->email;
            $customer->tin = $request->tin;
            $customer->contact_num = $request->contact_num;
            $customer->save();

            if ($customer->primaryAddress()) {
                $address = $customer->primaryAddress();
            } else {
                $address = new Address();
                $address->type = 'primary';
            }
            $address->line = $request->line;
            $address->city = $request->city;
            $address->region = $request->region;
            $address->country = $request->country;
            $address->zip = $request->zip;
            $address->save();
            if (!$customer->primaryAddress()) {
                $customer->addresses()->save($address);
            }

            return response()->json([
                'message' => 'Customer updated successfully',
                'customer_id' => $customer->id,
            ]);
        } else {
            return response()->json(['message' => 'Customer not found..']);
        }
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

    public function import(Request $request)
    {
        $request->validate([
            'importfile' => 'required|file|mimes:xlsx',
        ]);

        if ($request->hasFile('importfile')) {
            $file = $request->file('importfile');
            $filePath = $file->path();
            $headers = (new FastExcel)->sheet(1)->import($filePath)->first();
            //Add here the validation header here
            $requiredHeaders = ['Code', 'Company', 'First Name', 'Middle Name', 'Last Name', 'Email',
            'TIN', 'Organization', 'Address ID', 'Address Type', 'Line 1', 'Line 2', 'City', 'Region', 'Country', 'Zip', 'Default', ];

            $missingHeaders = array_diff($requiredHeaders, array_keys($headers));

            if (count($missingHeaders) > 0) {
                session()->flash('danger', 'Invalid file format. Missing headers: ' . implode(', ', $missingHeaders));

                return redirect()->back();
            }
            $customer = (new FastExcel())->sheet(1)->import($file, function ($line) {
                $customer = Customer::where('code', '=', $line['Code'])->first();
                $organization = Organization::where('name', 'LIKE', "%{$line['Organization']}%")->first();
                if ($customer) {
                    $customer->code = $line['Code'];
                    $customer->company_name = $line['Company'];
                    $customer->first_name = $line['First Name'];
                    $customer->middle_name = $line['Middle Name'];
                    $customer->last_name = $line['Last Name'];
                    $customer->email = $line['Email'];
                    $customer->tin = $line['TIN'];
                    $customer->organization_id = $organization->id ?? '';
                    $customer->contact_num = $line['Contact Num'];
                    $customer->save();
                } else {
                    $customer = Customer::create(
                        [
                            'code' => $line['Code'] ?? '',
                            'company_name' => $line['Company'],
                            'first_name' => $line['First Name'],
                            'middle_name' => $line['Middle Name'],
                            'last_name' => $line['Last Name'],
                            'email' => $line['Email'],
                            'tin' => $line['TIN'],
                            'contact_num' => $line['Contact Num'],
                            'organization_id' => $organization->id ?? '',
                        ]
                    );
                }
                if ($line['Address ID'] != null) {
                    $address = Address::find($line['Address ID']);
                    if ($address) {
                        $address->type = $line['Address Type'];
                        $address->line = $line['Line 1'];
                        $address->line2 = $line['Line 2'];
                        $address->city = $line['City'];
                        $address->region = $line['Region'];
                        $address->country = $line['Country'];
                        $address->zip = $line['Zip'];
                        $address->is_active = $line['Default'] == 'yes' ? true : false;
                        $address->save();
                    } else {
                        $address = Address::create(
                            [
                                'type' => $line['Address Type'],
                                'line' => $line['Line 1'],
                                'line2' => $line['Line 2'],
                                'city' => $line['City'],
                                'region' => $line['Region'],
                                'country' => $line['Country'],
                                'is_active'=> $line['Default'] == 'yes' ? true : false,
                                'zip' => $line['Zip'] ?? null,
                            ]
                        );
                    }
                    $customer->addresses()->save($address);
                }

                return $customer;
            });
        }
        session()->flash('success', 'Customer data has been imported! Existing entries were updated!');

        return redirect()->route('core.customers.index');
    }
}
