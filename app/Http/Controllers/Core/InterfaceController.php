<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Approver;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use App\Models\ConversionRate;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Feedback;
use App\Models\Funds\FundBalance;
use App\Models\Funds\FundTransaction;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\ContractTerm;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowPeriod;
use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\ServiceItem;
use App\Models\Organization;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class InterfaceController extends Controller
{


    public function getVendors()
    {
        $options = Vendor::organizationWide()
            ->where('is_active', true)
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

    public function getVendor($id)
    {
        $vendor = Vendor::find($id);
        $address = $vendor->activeAddress()?->entry_display;

        return response()->json([
            'vendor' => $vendor, 'address' => $address,
        ]);
    }

    public function getProjects($customerId = null)
    {
        if ($customerId != 'undefined') {
            $options = Project::organizationWide()
                ->where('is_active', true)
                ->customerWide($customerId)
                ->orWhere(function($query){
                    $query->organizationWide();
                    $query->where('code', 'LIKE', '%00000%');
                })
                ->get()
                ->sortByDesc(function($project) {
                    // Ensures the data ending with 00000 is first
                    return Str::endsWith($project->code, '00000') ? 1 : 0;
                });
        } else {
            //filter out vendors
            $options = Project::organizationWide()
                ->where('is_active', true)
                ->get()
                ->sortByDesc(function($project) {
                    // Ensures the data ending with 00000 is first
                    return Str::endsWith($project->code, '00000') ? 1 : 0;
                });
        }

        $formattedOptions = [];
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => $option->id,
                'text' => $option->name,
            ];
        }

        return response()->json($formattedOptions);
    }

    public function getVendorProjects($vendorId = null)
    {
        if ($vendorId != null) {
            $options = Project::organizationWide()
                ->select(['id','name','code'])
                ->where('is_active', true)
                ->vendorWide($vendorId)
                ->orWhere(function($query){
                    $query->organizationWide();
                    $query->where('code', 'LIKE', '%00000%');
                })
                ->get()
                ->sortByDesc(function($project) {
                    // Ensures the data ending with 00000 is first
                    return Str::endsWith($project->code, '00000') ? 1 : 0;
                });
        } else {
            //filter out customers
            $options = Project::organizationWide()
                ->select(['id','name','code'])
                ->where('is_active', true)
                ->get()
                ->sortByDesc(function($project) {
                    // Ensures the data ending with 00000 is first
                    return Str::endsWith($project->code, '00000') ? 1 : 0;
                });
                // ->where('customer_id', null)->get();
        }

        $formattedOptions = [];
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => $option->id,
                'text' => $option->name,
            ];
        }

        return response()->json($formattedOptions);
    }

    public function getProductItems()
    {
        $options = ProductItem::organizationWide()->get();
        $formattedOptions = [];
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => $option->id,
                'text' => $option->name,
            ];
        }

        return response()->json($formattedOptions);
    }

    public function getServiceItems()
    {
        $projectId = request('project_id');
        $is_all = request('is_all');

        if($projectId !== null) {
            $options = ServiceItem::organizationWide()->where('project_id', $projectId)->get();
        }
        else if ($is_all){
            $options = ServiceItem::organizationWide()->get();
        } else {
            $options = ServiceItem::organizationWide()->whereNull('project_id')->get();
        }
        $formattedOptions = [];
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => $option->id,
                'text' => $option->name,
            ];
        }

        return response()->json($formattedOptions);
    }


    public function getProductDetails($id)
    {
        $product = ProductItem::findOrFail($id);
        if ($product) {
            $response = [
                'itemId' => $product->id,
                'itemText' => $product->name,
                'description' => $product->description,
                'vat_type' => $product->vat_type,
                'quantity' => $product->duration,
                'unit' => $product->unit,
                'amount' => $product->amount,
                'breakdowns' => $product->breakdowns->count() > 0 ? $product->breakdowns : null,
            ];

            return response()->json($response);
        }
    }

    public function getServiceDetails($id)
    {
        $si = ServiceItem::findOrFail($id);
        if ($si) {
            $breakdowns = $si->breakdowns;
            if ($breakdowns->count() > 0) {
                return response()->json([
                    'itemId' => $si->id,
                    'itemText' => $si->name,
                    'description' => $si->description,
                    'vat_type' => $si->vat_type,
                    'quantity' => $si->duration,
                    'amount' => $si->amount,
                    'breakdowns' => $breakdowns,
                ]);
            }

            return response()->json([
                'itemId' => $si->id,
                'itemText' => $si->name,
                'description' => $si->description,
                'vat_type' => $si->vat_type,
                'quantity' => $si->duration,
                'amount' => $si->amount,
                'breakdowns' => null,
            ]);
        }
    }

    public function getProject($id)
    {
        $project = Project::findOrFail($id);

        return response()->json([
            'project' => $project,
            'cipher' => encrypt($project->code)
        ]);
    }

    public function getTermAmount($id)
    {
        $term = ContractTerm::findOrFail($id);

        return response()->json($term);
    }

    public function getProjectTerms($id)
    {
        $project = Project::findOrFail($id);
        $terms = $project?->terms()
            ->with('invoice')
            ->orderBy('created_at', 'asc')
            ->get();

        $serviceItems = $project?->serviceItems()
            ->with('breakdowns')
            ->orderBy('created_at', 'asc')
            ->get();

        if ($terms?->count() < 1) {
            return response()->json([
                'project' => $project,
                'cipher' => encrypt($project->code),
                'message' => 'No Project terms found. Please add term..',
            ]);
        }

        if ($serviceItems?->count() < 1) {
            return response()->json([
                'project' => $project,
                'cipher' => encrypt($project->code),
                'message' => 'No Project service items found. Please add..',
            ]);
        }

        return response()->json([
            'project' => $project,
            'cipher' => encrypt($project->code),
            'terms' => $terms,
            'serviceItems' => $serviceItems,
        ]);
    }

    public function getSignatories($type)
    {
        $signatories = DefaultSignatory::organizationWide()
            ->typeWide($type)->get()->sortBy('level');
        $approvers = Approver::organizationWide()
            ->get();

        return response()->json([
            'signatories' => $signatories,
            'approvers' => $approvers,
        ]);
    }

    public function getApprovers()
    {
        $approvers = Approver::organizationWide()
            ->get();

        return response()->json($approvers);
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
            'other-inflow-periods' => OtherInflowPeriod::class,
            'cash-advances' => CashAdvance::class,
            'project-cash-advances' => ProjectCashAdvance::class,
            'payment-requests' => PaymentRequest::class,
            'cash-vouchers' => CashVoucher::class,
            'check-vouchers' => CheckVoucher::class,
            'petty-cash-vouchers' => PettyCashVoucher::class,
            'telex-vouchers' => TelexVoucher::class,
            'vouchers' => Voucher::class,
            'budget-allocations' => BudgetAllocation::class,
            'budget-allocation-periods' => BudgetAllocationPeriod::class,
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
        $approvers = Approver::organizationWide()
            ->get();

        return response()->json([
            'signatories' => $signatories,
            'approvers' => $approvers,
        ]);
    }

    public function getFundingPreviousBalance($fund_account_id, $date, $code = null)
    {
        $decipher = null;
        if ($code) {
            $decipher = decrypt($code);
        }
        $transaction = FundTransaction::accountWide($fund_account_id)
            ->where('code', $decipher)
            ->where('date', '<=', $date)
            ->orderBy('date', 'desc')
            ->orderBy('level', 'desc')
            ->first();
        $type = true;
        if (! $transaction) {
            $transaction = FundTransaction::accountWide($fund_account_id)
                ->where('date', '<=', $date)
                ->orderBy('date', 'desc')
                ->orderBy('level', 'desc')
                ->first();
            $type = false;
        }
        if (! $transaction) {
            $transaction = FundBalance::accountWide($fund_account_id)
                ->whereStatus('beginning')
                ->first();
        }

        return response()->json([
            'transaction' => $transaction,
            'type' => $type,
        ]);
    }


    public function checkCustomerDuplicate(Request $request)
    {
        $firstName = $request->get('first_name');
        $middleName = $request->get('middle_name');
        $lastName = $request->get('last_name');
        $companyName = $request->get('company_name');
        $type = $request->get('type');

        $customer = Customer::find($request->get('customer_id'));

        if($customer) {
            return response()->json([
                'duplicate' => false
            ]);
        }

        if($type == 'ind') {
            $data = Validator::validate([
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName
            ], [
                'first_name' => 'required',
                'middle_name' => 'nullable',
                'last_name' => 'required'
            ]);

            $customer = Customer::organizationWide()
                ->where('first_name', 'like', "%".$data['first_name']."%")
                ->when($data['middle_name'] !== null, function ($q) use ($data) {
                    $q->where('middle_name', 'like', "%".$data['middle_name']."%");
                })
                ->where('last_name','like', "%".$data['last_name']."%")
                ->exists();

            return response()->json([
                'duplicate' => $customer,
            ]);
        }

        if($type == 'corp') {
            $data = Validator::validate([
                'company_name' => $companyName,
            ], [
                'company_name' => 'required',
            ]);

            $customer = Customer::organizationWide()
                ->where('company_name', 'like', '%'.$data['company_name'].'%')
                ->exists();

            return response()->json([
                'duplicate' => $customer
            ]);
        }

        throw ValidationException::withMessages(['type' => 'Type field only accepts, `individual` and `corporate`']);
    }

    public function checkVendorDuplicate(Request $request)
    {
        $firstName = $request->get('first_name');
        $middleName = $request->get('middle_name');
        $lastName = $request->get('last_name');
        $companyName = $request->get('company_name');
        $type = $request->get('type');

        $vendor = Vendor::find($request->get('vendor_id'));

        if($vendor) {
            return response()->json([
                'duplicate' => false
            ]);
        }

        if($type == 'ind') {
            $data = Validator::validate([
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName
            ], [
                'first_name' => 'required',
                'middle_name' => 'nullable',
                'last_name' => 'required'
            ]);

            $vendor = Vendor::organizationWide()
                ->where('first_name', 'like', "%".$data['first_name']."%")
                ->when($data['middle_name'] !== null, function ($q) use ($data) {
                    $q->where('middle_name', 'like', "%".$data['middle_name']."%");
                })
                ->where('last_name','like', "%".$data['last_name']."%")
                ->exists();

            return response()->json([
                'duplicate' => $vendor,
            ]);
        }

        if($type == 'corp') {
            $data = Validator::validate([
                'company_name' => $companyName,
            ], [
                'company_name' => 'required',
            ]);

            $vendor = Vendor::organizationWide()
                ->where('company_name', 'like', '%'.$data['company_name'].'%')
                ->exists();

            return response()->json([
                'duplicate' => $vendor
            ]);
        }

        throw ValidationException::withMessages(['type' => 'Type field only accepts, `individual` and `corporate`']);
    }
}
