<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Project;
use App\Models\Vendor;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\SalesOrder;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\TelexVoucher;

use Illuminate\Http\Request;

class InterfaceController extends Controller
{
    public function getCustomers()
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

    public function getCustomer($id)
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
        $modules = [
            'acknowledgement-receipts' => AcknowledgementReceipt::class,
            'sales-invoices' => Invoice::class,
            'service-invoices' => Invoice::class,
            'progress-billing-invoices' => Invoice::class,
            'sales-orders' => SalesOrder::class,
            'job-orders' => SalesOrder::class,
            'other-inflows' => OtherInflow::class,
            'cash-advances' => CashAdvance::class,
            'project-cash-advances' => ProjectCashAdvance::class,
            'payment-requests' => PaymentRequest::class,
            'cash-vouchers' => CashVoucher::class,
            'check-vouchers' => CheckVoucher::class,
            'petty-cash-vouchers' => PettyCashVoucher::class,
            'telex-vouchers' => TelexVoucher::class,
            'budget-allocations' => BudgetAllocation::class,
        ];

        if (array_key_exists($type, $modules)) {
            $modelClass = $modules[$type];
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
        return response()->json(Project::findOrFail($id));
    }
}
