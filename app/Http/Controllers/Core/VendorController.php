<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\VendorStoreRequest;
use App\Http\Requests\VendorUpdateRequest;
use App\Models\Address;
use App\Models\Organization;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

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
        $vendor->contact_num = $request->contact_num;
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
        $vendor->contact_num = $request->contact_num;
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
        $vendor->contact_num = $request->contact_num;
        $vendor->save();

        return response()->json(['message' => 'Vendor created successfully']);
    }

    public function ajaxStoreWithAddress(Request $request)
    {
        $request->validate([
            'vendor_edit_id' => 'nullable|exists:customers,id',
            'address_id' => 'nullable|exists:mysql2.addresses,id',
            'company_name' => 'nullable|required_without:first_name|string|max:50',
            'first_name' => 'nullable|required_without:company_name|string|max:50',
            'middle_name' => 'nullable|string|max:50',
            'last_name' => 'nullable|required_without:company_name|string|max:50',
            'email' => 'required|email|max:50',
            'tin' => 'required|regex:/^[\-0-9]+$/|min:9|max:12',
            'contact_num' => 'nullable|regex:/^[\+\-]?[0-9]+$/|min:10',

            'line' => ['required', 'max:255', 'string'],
            'city' => ['required', 'max:255', 'string'],
            'region' => ['required', 'max:255', 'string'],
            'country' => ['required', 'max:255', 'string'],
            'zip' => ['required', 'max:255', 'string'],
        ]);

        $cus = new Vendor();
        $cus->organization_id = auser()->active_organization_id;
        $cus->company_name = $request->company_name;
        $cus->first_name = $request->first_name;
        $cus->middle_name = $request->middle_name;
        $cus->last_name = $request->last_name;
        $cus->email = $request->email;
        $cus->tin = $request->tin;
        $cus->contact_num = $request->contact_num;
        $cus->save();

        $address = new Address();
        $address->type = 'primary';
        $address->line = $request->line;
        $address->city = $request->city;
        $address->region = $request->region;
        $address->country = $request->country;
        $address->zip = $request->zip;
        $address->save();
        $cus->addresses()->save($address);

        return response()->json(['message' => 'Customer created successfully']);
    }

    public function ajaxUpdateWithAddress(Request $request)
    {
        $request->validate([
            'vendor_edit_id' => 'nullable|exists:vendors,id',
            'address_id' => 'nullable|exists:mysql2.addresses,id',
            'company_name' => 'nullable|required_without:first_name|string|max:50',
            'first_name' => 'nullable|required_without:company_name|string|max:50',
            'middle_name' => 'nullable|string|max:50',
            'last_name' => 'nullable|required_without:company_name|string|max:50',
            'email' => 'required|email|max:50',
            'tin' => 'required|regex:/^[\-0-9]+$/|min:9|max:12',
            'contact_num' => 'nullable|regex:/^[\+\-]?[0-9]+$/|min:10',

            'line' => ['required', 'max:255', 'string'],
            'city' => ['required', 'max:255', 'string'],
            'region' => ['required', 'max:255', 'string'],
            'country' => ['required', 'max:255', 'string'],
            'zip' => ['required', 'max:255', 'string'],
        ]);

        $cus = Vendor::find($request->vendor_edit_id);

        abort_if(!$cus, 404, ['message' => 'Vendor not found']);

        $cus->organization_id = auser()->active_organization_id;
        $cus->company_name = $request->company_name;
        $cus->first_name = $request->first_name;
        $cus->middle_name = $request->middle_name;
        $cus->last_name = $request->last_name;
        $cus->email = $request->email;
        $cus->tin = $request->tin;
        $cus->contact_num = $request->contact_num;
        $cus->save();

        if ($cus->primaryAddress()) {
            $address = $cus->primaryAddress();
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
        if (!$cus->primaryAddress()) {
            $cus->addresses()->save($address);
        }

        return response()->json(['message' => 'Customer created successfully']);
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
            $requiredHeaders = ['Vendor Code', 'Company', 'First Name', 'Middle Name', 'Last Name', 'Email',
            'TIN', 'Organization', 'Address ID', 'Address Type', 'Line 1', 'Line 2', 'City', 'Region', 'Country', 'Zip', 'Default', ];

            $missingHeaders = array_diff($requiredHeaders, array_keys($headers));

            if (count($missingHeaders) > 0) {
                session()->flash('danger', 'Invalid file format. Missing headers: ' . implode(', ', $missingHeaders));

                return redirect()->back();
            }
            $vendor = (new FastExcel())->sheet(1)->import($file, function ($line) {
                $vendor = Vendor::where('code', '=', $line['Vendor Code'])->first();
                //$address = Address::find($line['Address ID']);
                $organization = Organization::where('name', 'LIKE', "%{$line['Organization']}%")->first();
                if ($vendor) {
                    $vendor->code = $line['Vendor Code'];
                    $vendor->company_name = $line['Company'];
                    $vendor->first_name = $line['First Name'];
                    $vendor->middle_name = $line['Middle Name'];
                    $vendor->last_name = $line['Last Name'];
                    $vendor->email = $line['Email'];
                    $vendor->tin = $line['TIN'];
                    $vendor->contact_num = $line['Contact Num'];
                    $vendor->organization_id = $organization->id ?? '';
                    $vendor->save();
                } else {
                    $vendor = Vendor::create(
                        [
                            'code' => $line['Vendor Code'] ?? '',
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
                    $vendor->addresses()->save($address);
                    //$vendor->addresses()->update(['is_active' => $line['Default'] == 'yes' ? true : false]);
                }

                return $vendor;
            });
        }
        session()->flash('success', 'Vendor data has been imported! Existing entries were updated!');

        return redirect()->route('core.vendors.index');
    }
}
