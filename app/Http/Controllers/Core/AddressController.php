<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddressStoreRequest;
use App\Http\Requests\AddressUpdateRequest;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Address::class);

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Addresss'],
        ];

        $search = $request->get('search', '');
        $addresses = Address::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('core.addresses.table', compact('addresses'));
        }

        return view('core.addresses.index', compact('breadcrumbs', 'addresses', 'search'));
    }

    public function store(AddressStoreRequest $request)
    {
        $this->authorize('create', Address::class);

        $address = new Address();
        $address->line = $request->line;
        $address->line2 = $request->line2;
        $address->city = $request->city;
        $address->region = $request->region;
        $address->country = $request->country;
        $address->zip = $request->zip;
        $address->save();

        return redirect()
            ->route('core.addresses.index')
            ->withSuccess('Address added successfully!');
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
        $address->line = $request->line;
        $address->line2 = $request->line2;
        $address->city = $request->city;
        $address->region = $request->region;
        $address->country = $request->country;
        $address->zip = $request->zip;
        $address->save();

        return redirect()
            ->route('core.addresses.index')
            ->withSuccess('Address updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $address = Address::find($id);
        $this->authorize('delete', $address);

        $address->delete();

        return redirect()
            ->route('core.addresses.index')
            ->withSuccess('Address deleted successfully!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        Address::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.addresses.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
