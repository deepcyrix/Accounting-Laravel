<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Models\Address;
use App\Models\Organization;
use Illuminate\Http\Request;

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
        $side = 'portal';
        if (userSide() == 'deep') {
            $side = 'core';
        }
        return "$side.$this->kbModulePlural.$redirect";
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
        $request->validate($this->getStoreRequestRules($request));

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

        $this->setAdditionalFields($entry, $request);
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
        $request->validate($this->getStoreRequestRules($request));
        $entry = $this->moduleClass::find($id);

        $this->checkExist($request, $entry);

        $original = $entry->getOriginal(); // For Activity log old property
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

        $this->setAdditionalFields($entry, $request);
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
        $request->validate($this->getStoreRequestRules($request));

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

        $this->setAdditionalFields($entry, $request);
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
        $request->validate($this->getStoreRequestRules($request));
        $field = $this->getEntryField();
        $entry = $this->moduleClass::find($request->$field);

        $this->checkExist($request, $entry);
        $original = $entry->getOriginal(); // For Activity log old property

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

            $this->setAdditionalFields($entry, $request);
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

    protected function setAdditionalFields($entry, Request $request): void
    {
    }

    protected function getStoreRequestRules(Request $request): array
    {
        $storeRequestClass = 'App\Http\Requests\Masterlist\\'.
            kebabToPascal($this->kbModulePlural).'AddressNullStoreRequest';
        $storeRequest = new $storeRequestClass();
        $storeRequest->replace($request->all());

        return $storeRequest->rules();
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
        $entity = $this->moduleClass::findOrFail($id);
        $this->authorize('delete', $entity, $this->moduleClass);
        $entity->delete();

        return redirect()
            ->back()
            // ->route($this->getReturnPath($this->kbModulePlural, 1))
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

    public function deactivate(Request $request, $cipher)
    {
        $entity = $this->moduleClass::findOrFail(decrypt($cipher));
        $this->authorize('delete', $entity, $this->moduleClass);
        if ($entity->is_active) {
            $entity->is_active = 0;
        }
        $entity->save();
        activity()
            ->performedOn($entity)
            ->useLog($entity->getTable())
            ->causedBy(auser())
            ->event('deactivated')
            ->log("deactivated");

        return redirect()
            ->back()
            // ->route($this->getReturnPath('index'))
            ->withSuccess("Successfully deactivated $this->ucModuleSingle");
    }

    public function activate(Request $request, $cipher)
    {
        $entity = $this->moduleClass::findOrFail(decrypt($cipher));
        $this->authorize('delete', $entity, $this->moduleClass);
        if (! $entity->is_active) {
            $entity->is_active = 1;
        }
        $entity->save();
        activity()
            ->performedOn($entity)
            ->useLog($entity->getTable())
            ->causedBy(auser())
            ->event('activated')
            ->log("activated");

        return redirect()
            ->back()
            // ->route($this->getReturnPath('index'))
            ->withSuccess("Successfully activated $this->ucModuleSingle");
    }

}
