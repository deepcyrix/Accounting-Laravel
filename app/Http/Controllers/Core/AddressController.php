<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddressStoreRequest;
use App\Http\Requests\AddressUpdateRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Models\Address;
use App\Models\Customer;
use App\Models\Organization;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    //will redirect to index.php
    public function index(Request $request)
    {
        $this->authorize('view-any', Address::class);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Addresss'],
        ];

        $organizations = Organization::select('id', 'name')->get();
        $users = User::select('id', 'first_name', 'last_name')->get();
        $customers = Customer::select('id', 'first_name', 'last_name', 'middle_name', 'company_name')->get();
        $vendors = Vendor::select('id', 'first_name', 'last_name', 'middle_name', 'company_name')->get();

        $search = $request->get('search', '');
        $addresses = Address::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('core.addresses.table', compact('addresses'));
        }

        return view('core.addresses.index', compact('breadcrumbs', 'addresses', 'users', 'organizations', 'customers', 'vendors', 'search'));
    }

    public function store(AddressStoreRequest $request)
    {
        $this->authorize('create', Address::class);

        $moduleName = $request->module;
        $className = 'App\Models\\'.$moduleName;
        if (class_exists($className)) {
            if ($request->selentries && count($request->selentries) > 0) {
                $moduleInstance = new $className();
                foreach ($request->selentries as $entry) {
                    $sentry = $moduleInstance::find($entry);
                    $address = new Address();
                    $address->type = $request->type;
                    $address->line = $request->line;
                    $address->line2 = $request->line2;
                    $address->city = $request->city;
                    $address->region = $request->region;
                    $address->country = $request->country;
                    $address->zip = $request->zip;
                    $address->save();
                    $sentry->addresses()->save($address);
                }

                return redirect()
                    ->route(
                        url()->previous() === route(userSide().'.addresses.index') ?
                        userSide().'.addresses.index' :
                        userSide().'.addresses.book',
                        ['model' => class_basename($sentry), 'id' => encrypt($sentry->code)]
                    )
                    ->withSuccess('Address added successfully!');
            } else {
                if ($sentry) {
                    return redirect()
                        ->route(
                            url()->previous() === route(userSide().'.addresses.index') ?
                            userSide().'.addresses.index' :
                            userSide().'.addresses.book',
                            ['model' => class_basename($sentry), 'id' => encrypt($sentry->code)]
                        )
                        ->withDanger('No addressable entries!');
                } else {
                    return redirect()->back()->withDanger('No addressable entries!');
                }
            }
        } else {
            if ($sentry) {
                return redirect()
                    ->route(
                        url()->previous() === route(userSide().'.addresses.index') ?
                        userSide().'.addresses.index' :
                        userSide().'.addresses.book',
                        ['model' => class_basename($sentry), 'id' => encrypt($sentry->code)]
                    )
                    ->withDanger('Module is not valid!');
            } else {
                return redirect()->back()->withDanger('Module is not valid!');
            }
        }
    }

    public function edit($id)
    {
        $address = Address::find($id);

        return response()->json($address);
    }

    public function update(AddressUpdateRequest $request, $id)
    {
        $address = Address::find($id);
        $this->authorize('update', $address);

        $validated = $request->validated();
        $address->type = $request->type;
        $address->line = $request->line;
        $address->line2 = $request->line2;
        $address->city = $request->city;
        $address->region = $request->region;
        $address->country = $request->country;
        $address->zip = $request->zip;
        $address->save();

        if (url()->previous() === route(userSide().'.addresses.index')) {
            return redirect()
                ->route(userSide().'.addresses.index')
                ->withSuccess('Address updated successfully!');
        } else {
            return redirect()
                ->back()
                ->withSuccess('Address updated successfully!');
        }
    }

    public function destroy(Request $request, $id)
    {
        $address = Address::findOrFail($id);
        $this->authorize('delete', $address);

        $address->delete();

        if (url()->previous() === route(userSide().'.addresses.index')) {
            return redirect()
                ->route(userSide().'.addresses.index')
                ->withSuccess('Address deleted successfully!');
        } else {
            return redirect()
                ->back()
                ->withSuccess('Address deleted successfully!');
        }
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        Address::whereIn('id', $bulkids)->delete();

        return redirect()->route(userSide().'.addresses.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function book($model, $cipher)
    {
        $decipher = decrypt($cipher);
        $modelClass = 'App\\Models\\'.ucfirst($model);
        $organization = auser()->organization;

        if (! class_exists($modelClass)) {
            abort(404);
        }

        $modelClass = $modelClass::where('code', $decipher)->first();
        $table_name = method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable();
        $masterlist_url = route("portal.{$table_name}.index");
        $model_url = route("portal.{$table_name}.show", encrypt($modelClass->code));

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['link' => $masterlist_url, 'name' => snakeToWords(pluralize(method_exists($modelClass, 'getTableName') ? $modelClass->getTableName() : $modelClass->getTable()))],
            ['link'=> $model_url, 'name' => $modelClass->entry],
            ['name' => 'Address Book'],
        ];

        return view('core.address-book', compact('breadcrumbs', 'modelClass'));
    }

    /**
     * Setting the active status of the address can be modified
     * into each type if necessary.
     */
    public function setActive(Request $request, $model, $cipher)
    {
        $decipher = decrypt($cipher);
        $modelClass = 'App\\Models\\'.ucfirst($model);

        if (! class_exists($modelClass)) {
            abort(404);
        }

        $modelClass = $modelClass::where('code', $decipher)->first();

        $modelClass->addresses()->update(['is_active' => false]);
        $address = $modelClass->addresses()->find($request->address_id);
        $address->is_active = true;
        $address->save();

        return redirect()->route(userSide().'.addresses.book', ['model' => class_basename($modelClass), 'id' => encrypt($modelClass->code)])
            ->with('success', 'Address Successfully set to Default!');
    }
}
