<?php

namespace App\Http\Controllers\Core;

use App\Models\Customer;
use App\Http\Controllers\Controller;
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
        return response()->json($customer);
    }
}
