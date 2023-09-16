<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Project;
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
            'formAddress' => $vendor->primaryAddress() ?? null,
        ]);
    }

    public function getSignatories($type)
    {
        $signatories = DefaultSignatory::organizationWide()
                ->typeWide($type)->get()->sortBy('level');

        return response()->json($signatories);
    }

    public function getEntrySignatories($type, $entry)
    {
        $inflows = [
            'acknowledgement-receipts',
            'sales-invoices',
            'service-invoices',
            'progress-billing-invoices',
            'sales-orders',
            'job-orders',
            'other-inflows',
        ];

        $outflows = [
            'cash-advances',
            'project-cash-advances',
            'payment-requests',
            'cash-vouchers',
            'check-vouchers',
            'petty-cash-vouchers',
            'telex-vouchers',
            'budget-allocations',
        ];

        $className = kebabToPascal($type);
        if (in_array($type, $inflows)) {
            $modelClass = "\\App\\Models\\Inflows\\$className";
        } elseif (in_array($type, $outflows)) {
            $modelClass = "\\App\\Models\\Outflows\\$className";
        } else {
            return response()->json('No class found..');
        }

        $entry = $modelClass::findOrFail($entry);
        if ($entry && $entry->signatories->count() > 0) {
            $signatories = $entry->signatories;
        } else {
            $signatories = DefaultSignatory::organizationWide()
                ->typeWide($type)->get()->sortBy('level');
        }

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

    public function getProjects()
    {
        return response()->json(['results' =>
            Project::organizationWide()
            ->where('status','active')
            ->get()
            ->map(fn ($project) => ['id' => $project->id, 'text' => $project->name])
        ]);
    }

    public function getProject($id)
    {
        return response()->json(Project::query()->findOrFail($id));
    }
}
