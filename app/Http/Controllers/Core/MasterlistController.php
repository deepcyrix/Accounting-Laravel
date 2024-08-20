<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Models\Address;
use App\Models\Organization;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class MasterlistController extends Controller
{
    protected $moduleClass;

    protected $kbModulePlural;

    protected $ucModulePlural;

    protected $ucModuleSingle;

    protected function setModuleName($kbModulePlural)
    {
        $classPrefix = 'App\Models\\';
        $this->kbModulePlural = $kbModulePlural;
        $this->moduleClass = $classPrefix.kebabToPascal($this->kbModulePlural);
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getReturnPath($redirect)
    {
        return "core.$this->kbModulePlural.$redirect";
    }

    private function getEntryField()
    {
        return kebabToSnake($this->kbModulePlural).'_edit_id';
    }

    public function index(Request $request)
    {
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => $this->ucModulePlural],
        ];

        $search = $request->get('search', '');
        $entries = $this->moduleClass::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $organizations = Organization::all();

        if ($request->ajax()) {
            return view($this->getReturnPath('table'), compact('entries'));
        }

        return view(
            $this->getReturnPath('index'),
            compact('breadcrumbs', 'organizations', 'entries', 'search')
        );
    }

    public function store(Request $request)
    {
        $storeRequestClass = 'App\Http\Requests\Masterlist\\'.
            kebabToPascal($this->kbModulePlural).'AddressNullStoreRequest';
        $request->validate((new $storeRequestClass())->rules());

        $this->checkExist($request);

        $entry = new $this->moduleClass();
        $entry->organization_id = auser()->active_organization_id;

        $entry->company_name = null;
        $entry->first_name = null;
        $entry->middle_name = null;
        $entry->last_name = null;
        if ($request->company_name) {
            $entry->company_name = $request->company_name;
        }
        if (! $request->company_name) {
            $entry->first_name = $request->first_name;
            $entry->middle_name = $request->middle_name;
            $entry->last_name = $request->last_name;
        }

        $entry->email = $request->email;
        $entry->tin = $request->tin;
        $entry->contact_num = $request->contact_num;

        if($request->term_id && $request->term_id > 0){
            $entry->term_id = $request->term_id;
        }

        $entry->save();

        if ($request->line) {
            // Validate the request data
            $request->validate([
                'line' => 'required',
                'city' => 'nullable',
                'region' => 'nullable',
                'country' => 'required',
                'zip' => 'nullable',
                // Add any other validation rules as needed
            ]);

            $address = new Address();
            $address->type = 'primary';
            $address->line = $request->line;
            $address->city = $request->city;
            $address->region = $request->region;
            $address->country = $request->country;
            $address->zip = $request->zip;
            $address->is_active = true;
            $address->save();
            $entry->addresses()->save($address);
        }

        return redirect()
            ->back()
            // ->route($this->getReturnPath('index'))
            ->withSuccess("Successfully created $this->ucModuleSingle");
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $si = $this->moduleClass::find($id);

        return response()->json($si);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $storeRequestClass = 'App\Http\Requests\Masterlist\\'.
            kebabToPascal($this->kbModulePlural).'AddressNullStoreRequest';
        $request->validate((new $storeRequestClass())->rules());
        $entry = $this->moduleClass::find($id);

        $this->checkExist($request, $entry);

        $entry->organization_id = auser()->active_organization_id;

        $entry->company_name = null;
        $entry->first_name = null;
        $entry->middle_name = null;
        $entry->last_name = null;
        if ($request->company_name) {
            $entry->company_name = $request->company_name;
        }
        if (! $request->company_name) {
            $entry->first_name = $request->first_name;
            $entry->middle_name = $request->middle_name;
            $entry->last_name = $request->last_name;
        }

        $entry->email = $request->email;
        $entry->tin = $request->tin;
        $entry->contact_num = $request->contact_num;
        if($request->term_id && $request->term_id > 0){
            $entry->term_id = $request->term_id;
        }
        $entry->save();

        if ($request->line) {
            // Validate the request data
            $request->validate([
                'line' => 'required',
                'city' => 'required',
                'region' => 'required',
                'country' => 'required',
                'zip' => 'required',
                // Add any other validation rules as needed
            ]);

            $address = $entry->addresses()->find($entry->address_id);
            if ($address) {
                $address->type = 'primary';
                $address->line = $request->line;
                $address->city = $request->city;
                $address->region = $request->region;
                $address->country = $request->country;
                $address->zip = $request->zip;
                $address->is_active = true;
                $address->save();
            } else {
                $address = new Address();
                $address->type = 'primary';
                $address->line = $request->line;
                $address->city = $request->city;
                $address->region = $request->region;
                $address->country = $request->country;
                $address->zip = $request->zip;
                $address->is_active = true;
                $address->save();
                $entry->addresses()->save($address);
            }
        }

        return redirect()
            ->back()
            // ->route($this->getReturnPath('index'))
            ->withSuccess("Successfully updated $this->ucModuleSingle");
    }

    public function ajaxStore(Request $request)
    {
        $storeRequestClass = 'App\Http\Requests\Masterlist\\'.
            kebabToPascal($this->kbModulePlural).'AddressNullStoreRequest';
        $request->validate((new $storeRequestClass())->rules());

        $this->checkExist($request);

        $entry = new $this->moduleClass();
        $entry->organization_id = auser()->active_organization_id;

        $entry->company_name = null;
        $entry->first_name = null;
        $entry->middle_name = null;
        $entry->last_name = null;
        if ($request->company_name) {
            $entry->company_name = $request->company_name;
        }
        if (! $request->company_name) {
            $entry->first_name = $request->first_name;
            $entry->middle_name = $request->middle_name;
            $entry->last_name = $request->last_name;
        }

        $entry->email = $request->email;
        $entry->tin = $request->tin;
        $entry->contact_num = $request->contact_num;
        if($request->term_id && $request->term_id > 0){
            $entry->term_id = $request->term_id;
        }
        $entry->save();

        if ($request->line) {
            // Validate the request data
            $request->validate([
                'line' => 'required',
                'city' => 'nullable',
                'region' => 'nullable',
                'country' => 'required',
                'zip' => 'nullable',
                // Add any other validation rules as needed
            ]);

            $address = new Address();
            $address->type = 'primary';
            $address->line = $request->line;
            $address->city = $request->city;
            $address->region = $request->region;
            $address->country = $request->country;
            $address->zip = $request->zip;
            $address->is_active = true;
            $address->save();
            $entry->addresses()->save($address);
        }

        return response()
            ->json([
                'message' => "$this->ucModuleSingle created successfully",
            ]);
    }

    public function ajaxUpdate(Request $request)
    {
        $storeRequestClass = 'App\Http\Requests\Masterlist\\'.
            kebabToPascal($this->kbModulePlural).'AddressNullStoreRequest';
        $request->validate((new $storeRequestClass())->rules());
        $field = $this->getEntryField();
        $entry = $this->moduleClass::find($request->$field);

        $this->checkExist($request, $entry);

        if ($entry) {
            $entry->organization_id = auser()->active_organization_id;

            $entry->company_name = null;
            $entry->first_name = null;
            $entry->middle_name = null;
            $entry->last_name = null;
            if ($request->company_name) {
                $entry->company_name = $request->company_name;
            }
            if (! $request->company_name) {
                $entry->first_name = $request->first_name;
                $entry->middle_name = $request->middle_name;
                $entry->last_name = $request->last_name;
            }

            $entry->email = $request->email;
            $entry->tin = $request->tin;
            $entry->contact_num = $request->contact_num;
            if($request->term_id && $request->term_id > 0){
                $entry->term_id = $request->term_id;
            }
            $entry->save();

            if ($request->line) {
                if ($entry->activeAddress()) {
                    $address = $entry->activeAddress();
                } else {
                    $address = new Address();
                    $address->type = 'primary';
                }
                $address->line = $request->line;
                $address->city = $request->city;
                $address->region = $request->region;
                $address->country = $request->country;
                $address->zip = $request->zip;
                $address->is_active = true;
                $address->save();
                if (! $entry->activeAddress()) {
                    $entry->addresses()->save($address);
                }
            }

            return response()
                ->json([
                    'message' => "$this->ucModuleSingle updated successfully",
                    $field => $entry->id,
                ]);
        } else {
            return response()->json([
                'message' => "$this->ucModuleSingle not found..",
            ]);
        }
    }

    public function checkExist($request, $entry = null)
    {
        $existQuery = $this->moduleClass::query();

        if ($request->filled('company_name')) {
            $existQuery->where('company_name', 'like', '%'.$request->company_name.'%');
        } elseif ($request->filled('first_name') && $request->filled('last_name') && $request->filled('email')) {
            $existQuery->where('first_name', 'like', '%'.$request->first_name.'%')
                ->where('last_name', 'like', '%'.$request->last_name.'%')
                ->where('email', $request->email);
        } elseif ($request->filled('email')) {
            $existQuery->where('email', $request->email);
        } else {
            // No specific criteria provided, return false
            return false;
        }

        $exist = $existQuery->first();

        if ($exist && (! $entry || $exist->id != $entry->id)) {
            return redirect()->back()->withWarning('Similar Entry already exists!');
        }

        return false;
    }

    public function fetch(Request $request)
    {
        $entries = $this->moduleClass::organizationWide()->get();

        return response()->json($entries);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->moduleClass::find($id)->delete();

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("Successfully deleted $this->ucModuleSingle");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        $lists = $this->moduleClass::findOrFail($bulkids);
        foreach ($lists as $entry) {
            $entry->delete();
        }

        return redirect()
            ->back()
            // ->route($this->getReturnPath('index'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'importfile' => 'required|file|mimes:xlsx,xls',
        ]);

        if ($request->hasFile('importfile')) {
            $file = $request->file('importfile');
            $filePath = $file->path();
            $headers = (new FastExcel)->sheet(1)->import($filePath)->first();
            //Add the validation header here
            $requiredHeaders = ['Code', 'Company', 'First Name', 'Middle Name', 'Last Name', 'Email',
                'TIN', 'Organization', 'Address ID', 'Address Type', 'Line 1', 'Line 2', 'City', 'Region', 'Country', 'Zip', 'Default', ];

            $missingHeaders = array_diff($requiredHeaders, array_keys($headers));

            if (count($missingHeaders) > 0) {
                return redirect()
                    ->back()
                    ->withDanger('Invalid file format. Missing headers: '
                        .implode(', ', $missingHeaders));
            }
            $entry = (new FastExcel())->sheet(1)->import($file, function ($line) {
                $entry = $this->moduleClass::where('code', '=', $line['Code'])->first();
                $organization = Organization::where('name', 'LIKE', "%{$line['Organization']}%")->first();
                if ($entry) {
                    $entry->code = $line['Code'];
                    $entry->company_name = ucwords($line['Company']);
                    $entry->first_name = ucfirst($line['First Name']);
                    $entry->middle_name = ucfirst($line['Middle Name']);
                    $entry->last_name = ucfirst($line['Last Name']);
                    $entry->email = $line['Email'];
                    $entry->tin = $line['TIN'];
                    $entry->organization_id = $organization->id ?? '';
                    $entry->contact_num = $line['Contact Num'];
                    $entry->save();
                } else {
                    $entry = $this->moduleClass::create(
                        [
                            'code' => $line['Code'] ?? '',
                            'company_name' => ucwords($line['Company']),
                            'first_name' => ucfirst($line['First Name']),
                            'middle_name' => ucfirst($line['Middle Name']),
                            'last_name' => ucfirst($line['Last Name']),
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
                        $address->zip = ! empty($line['Zip']) ? $line['Zip'] : null;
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
                                'is_active' => $line['Default'] == 'yes' ? true : false,
                                'zip' => ! empty($line['Zip']) ? $line['Zip'] : null,
                            ]
                        );
                    }
                    $entry->addresses()->save($address);
                }

                return $entry;
            });
        }

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle data has been imported! Existing entries were updated!");
    }
}
