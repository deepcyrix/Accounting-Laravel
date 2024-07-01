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
use App\Models\Inflows\ProductItem;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\ServiceItem;
use App\Models\Organization;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\TelexVoucher;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;

class InterfaceController extends Controller
{
    public function getCustomers()
    {
        $options = Customer::organizationWide()
            ->get();
        $formattedOptions = [];
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => obfuscate($option->id),
                'text' => $option->entry,
            ];
        }

        return response()->json($formattedOptions);
    }

    public function getCustomerBasic($id)
    {
        $customer = Customer::find(deobfuscate($id));
        $address = $customer->primaryAddress()?->entry_display;
        
        return response()
            ->json([
                'customerId' => obfuscate($customer->id),
                'contactNum' => $customer->contact_num,
                'email' => $customer->email,
                'tin' => $customer->tin,
                'address' => $address,
                'entry' => $customer->entry
            ]);
    }

    public function getCustomer($id)
    {
        $customer = Customer::find(deobfuscate($id));
        $address = $customer->primaryAddress()?->entry_display;

        return response()->json([
            'customer' => $customer, 'address' => $address,
        ]);
    }

    public function getVendors()
    {
        $options = Vendor::organizationWide()
            ->get();
        $formattedOptions = [];
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => obfuscate($option->id),
                'text' => $option->entry,
            ];
        }

        return response()->json($formattedOptions);
    }

    public function getVendor($id)
    {
        $vendor = Vendor::find(deobfuscate($id));
        $address = $vendor->activeAddress()?->entry_display;

        return response()->json([
            'vendor' => $vendor, 'address' => $address,
        ]);
    }

    public function getProjects($customerId = null)
    {
        if ($customerId != 'undefined' || filled($customerId)) {
            $options = Project::organizationWide()
                ->customerWide(deobfuscate($customerId))->get();
        } else {
            $options = Project::organizationWide()
                ->where('vendor_id', null)->get();
        }

        $formattedOptions = [];
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => obfuscate($option->id),
                'text' => $option->name,
            ];
        }

        return response()->json($formattedOptions);
    }

    public function getVendorProjects($vendorId = null)
    {
        if ($vendorId != null) {
            $options = Project::organizationWide()
                ->vendorWide(deobfuscate($vendorId))->get();
        } else {
            $options = Project::organizationWide()
                ->where('customer_id', null)->get();
        }

        $formattedOptions = [];
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => obfuscate($option->id),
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
                'id' => obfuscate($option->id),
                'text' => $option->name,
            ];
        }

        return response()->json($formattedOptions);
    }

    public function getServiceItems()
    {
        $options = ServiceItem::organizationWide()->get();
        $formattedOptions = [];
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => obfuscate($option->id),
                'text' => $option->name,
            ];
        }

        return response()->json($formattedOptions);
    }

    public function getProjectServiceItems($projectId = null)
    {
        if ($projectId != 'undefined') {
            $options = ServiceItem::organizationWide()
                ->projectWide(deobfuscate($projectId))->get();
        } else {
            $options = ServiceItem::organizationWide()->get();
        }

        $formattedOptions = [];
        foreach ($options as $option) {
            $formattedOptions[] = [
                'id' => obfuscate($option->id),
                'text' => $option->name,
                'project_id' => obfuscate($option->project_id),
            ];
        }

        return response()->json($formattedOptions);
    }

    public function getProductDetails($id)
    {
        $product = ProductItem::findOrFail($id);
        if ($product) {
            $response = [
                'itemId' => obfuscate($product->id),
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
        $si = ServiceItem::findOrFail(deobfuscate($id));

        $breakdowns = $si->breakdowns;
        $response = [
            'itemId' => obfuscate($si->id),
            'itemText' => $si->name,
            'description' => $si->description,
            'vat_type' => $si->vat_type,
            'quantity' => $si->duration,
            'amount' => $si->amount,
            'breakdowns' => $breakdowns->isNotEmpty() ? $breakdowns : null,
        ];

        return response()->json($response);
    }

    public function getProjectBasic($id)
    {
        $project = Project::findOrFail(deobfuscate($id));
        return response()->json([
            'projectId' => obfuscate($project->id),
            'amount' => $project->amount,
            'name' => $project->name,
            'cipher' => encrypt($project->code)
        ]);
    }

    public function getProject($id)
    {
        $project = Project::findOrFail(deobfuscate($id));

        return response()->json([
            'project' => $project,
            'cipher' => encrypt($project->code)
        ]);
    }

    public function getTermAmount($id)
    {
        $term = ContractTerm::findOrFail(deobfuscate($id));
        return response()->json($term);
    }

    public function getProjectTerms($id)
    {
        $project = Project::findOrFail(deobfuscate($id));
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

    public function getContractTerms($id)
    {
        $project = Project::find(deobfuscate($id));
        $terms = $project->terms;

        return response()->json([
            'project' => $project,
            'terms' => $terms,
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
        $approvers = Approver::organizationWide()
            ->get();

        return response()->json([
            'signatories' => $signatories,
            'approvers' => $approvers,
        ]);
    }

    public function getPreviousBalance($bank_account_id, $date, $code = null)
    {
        $decipher = null;
        if ($code) {
            $decipher = decrypt($code);
        }
        $transaction = BankTransaction::accountWide($bank_account_id)
            ->organizationWide()
            ->where('code', $decipher)
            ->where('date', '<=', $date)
            ->orderBy('date', 'desc')
            ->orderBy('level', 'desc')
            ->first();
        $type = true;
        if (! $transaction) {
            $transaction = BankTransaction::accountWide($bank_account_id)
                ->organizationWide()
                ->where('date', '<=', $date)
                ->orderBy('date', 'desc')
                ->orderBy('level', 'desc')
                ->first();
            $type = false;
        }
        if (! $transaction) {
            $transaction = BankBalance::accountWide($bank_account_id)
                ->whereStatus('beginning')
                ->first();
        }

        return response()->json([
            'transaction' => $transaction,
            'type' => $type,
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

    public function getConvertionRate($date)
    {
        $rate = ConversionRate::query()->where('date', '=', Carbon::parse($date)->format('Y-m-d'))->first();

        return response()->json(['rate' => $rate?->amount ?? '']);
    }

    public function getFeedback($id)
    {
        $feedback = Feedback::query()
            ->where('platform_id', $id)
            ->where('user_id', auser()->id)
            ->where('organization_id', auser()->active_organization_id)
            ->first();

        abort_if(! $feedback, 404);

        $this->authorize('view', $feedback);

        return response()->json($feedback);
    }

    public function getOrganizationUsers($id)
    {
        $decrypt = decrypt($id);
        $organization = Organization::find($decrypt);
        $userIds = $organization->users->pluck('id');
        $availableUsers = User::whereNotIn('id', $userIds)
            ->where('type', '!=', 'deepend')
            ->inRandomOrder()
            ->get();
        $roles = Role::whereActiveOrganizationId($organization->id)->get();
        $users = collect([]);
        foreach ($availableUsers as $user) {
            $record = [
                'full_name' => $user->full_name,
                'id' => encrypt($user->id),
            ];
            $users->push($record);
        }

        return response()->json([
            'users' => $users,
            'roles' => $roles,
        ]);
    }
}
