<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Signatory;
use App\Models\Vendor;
use Illuminate\Http\Request;

class InterfaceController extends Controller
{
    public function getOptions()
    {
        $options = Customer::organizationWide()
            ->get();
        $formattedOptions = [];
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => $option->id,
                'text' => $option->entry,
            ];
        }

        return response()->json($formattedOptions);
    }

    public function getDetails($id)
    {
        $customer = Customer::find($id);
        $address = $customer->primaryAddress() ? $customer->primaryAddress()->entry_display : null;

        return response()->json(['customer' => $customer, 'address' => $address]);
    }

    public function getVendors()
    {
        return response()->json(
            Vendor::organizationWide()
            ->get()
            ->map(fn ($vendor) => ['id' => $vendor->id, 'text' => $vendor->entry])
        );
    }

    public function getVendor($id)
    {
        $vendor = Vendor::find($id);
        $address = $vendor->primaryAddress() ? $vendor->primaryAddress()->entry_display : null;
        return response()->json([
            'vendor' => $vendor,
            'address' => $address,
            'formAddress' => $vendor->primaryAddress() ?? null
        ]);
    }

    public function getSignatories($type)
    {
        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', $type)->get()->sortBy('level');
        return response()->json($signatories);
    }

    public function saveSignatories(Request $request)
    {

        // $vendor = Vendor::find($id);
        // $address = $vendor->primaryAddress() ? $vendor->primaryAddress()->entry_display : null;
        // return response()->json([
        //     'vendor' => $vendor,
        //     'address' => $address,
        //     'formAddress' => $vendor->primaryAddress() ?? null
        // ]);
    }
}
