<?php

use App\Models\Banking\BankBalance;
use App\Models\Banking\BankStatement;
use App\Models\Customer;
use App\Models\Permission;
use App\Models\Signatory;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

function createMoneyable($model)
{
    $model->moneyable()->create([
        'currency_id' => auser()->organization->currency_id,
    ]);
}

/**
 * Create signatory records based on the request data and associate them with the given model.
 *
 * @param  \Illuminate\Database\Eloquent\Model  $model The model to associate signatories with.
 * @param  \Illuminate\Http\Request  $request The request containing signatory data.
 * @return void
 */
function createSignatories($model, $request)
{
    $model->signatories()->delete();
    if (is_array($request->signatories) && is_countable($request->signatories)) {
        foreach ($request->signatories as $i => $signatoryData) {
            $organizationId = auser()->active_organization_id;
            // Check if any of the required fields are null
            if (
                $signatoryData['sign_title'] !== null &&
                $signatoryData['sign_name'] !== null &&
                $signatoryData['sign_position'] !== null
            ) {
                $signatory = new Signatory([
                    'organization_id' => $organizationId,
                    'title' => $signatoryData['sign_title'],
                    'name' => $signatoryData['sign_name'],
                    'position' => $signatoryData['sign_position'],
                    'level' => $i + 1,
                ]);
                $model->signatories()->save($signatory);
            }
        }
    }
}

/**
 * Get the validation rules for signatories.
 *
 * @return array
 */
function getSignatoryRules()
{
    return [
        'signatories' => 'nullable|array|min:1',
        'signatories.*.sign_title' => 'nullable|string',
        'signatories.*.sign_name' => 'required_with:signatories.*.sign_title|nullable|string',
        'signatories.*.sign_position' => 'required_with:signatories.*.sign_title|nullable|string',
    ];
}

/**
 * Get the validation messages for signatories.
 *
 * @return array
 */
function getSignatoryMessages()
{
    return [
        'signatories.*.sign_name.required_with' => 'Signatory name is missing.',
        'signatories.*.sign_position.required_with' => 'Signatory position is missing.',
    ];
}

/**
 * @param string $date
 * @return bool
 */
function hasBankBalance($date)
{
    return BankBalance::where('date', $date)->exists();
}

/**
 * @param string $date
 * @return bool
 */
function hasBankStatement($date)
{
    return BankStatement::where('date', $date)->exists();
}

/**
 * @param string $str
 * @return int|null
 */
function getPermissionId($str)
{
    $permission = Permission::where('name', $str)->first();
    $id = $permission->id ?? null;

    return $id;
}

/**
 * @param string $strName
 * @return int
 */
function getPayee($strName)
{
    $payee = Vendor::find($strName);
    if ($payee) {
        $payee_id = $payee->id;
    } else {
        $name = determineName($strName);
        $payee = Vendor::create([
            'organization_id' => auser()->active_organization_id,
            'first_name' => $name[0],
            'last_name' => $name[1],
        ]);
        tracelog($payee, 'has been created');
        $payee_id = $payee->id;
    }

    return $payee_id;
}

/**
 * @param string $strName
 * @return int
 */
function getCustomer($strName)
{
    $customer = Customer::find($strName);
    if ($customer) {
        $customer_id = $customer->id;
    } else {
        $name = determineName($strName);
        $customer = Customer::create([
            'organization_id' => auser()->active_organization_id,
            'first_name' => $name[0],
            'last_name' => $name[1],
        ]);
        tracelog($customer, 'has been created');
        $customer_id = $customer->id;
    }

    return $customer_id;
}

/**
 * @param string $string
 * @return string
 */
function inputTaxType($string)
{
    switch($string) {
        case 'cgne': return 'Capital Goods not exceeding 1M';
            break;
        case 'cge': return 'Capital Goods exceeding 1M';
            break;
        case 'dpg': return 'Domestic Purchases of Goods';
            break;
        case 'ig': return 'Importation of Goods';
            break;
        case 'dps': return 'Domestic Purchase of Services';
            break;
        case 'srn': return 'Services Rendered by Non-Residents';
            break;
        case 'oth': return 'Others';
            break;
        default: return '';
            break;
    }
}

/**
 * @param string $model
 * @param string|mixed|Model $entry
 * @return string[]
 */
function listStatuses($model, $entry)
{
    switch($model) {
        case 'sales-orders':
            $statuses = [
                'Draft',
                'Sent to client',
                'Approved by client',
                'With sales invoice',
                'Fulfilled',
            ];
            break;
        case 'job-orders':
            $statuses = [
                'Draft',
                'Sent to client',
                'Approved by client',
                'With service invoice',
                'Served',
            ];
            break;
        case 'prf':
            $statuses = [
                'Draft',
                'For Printing',
                'Approved/Uploaded PDF',
                'Closed',
            ];
            if ($entry?->mop == 'wt') {
                array_splice($statuses, 3, 0, 'WT File Uploaded');
            }
            if (auser()->type == 'deepend') {
                array_push($statuses, 'Document Reviewed');
                if ($entry->tax_code_id) {
                    array_push($statuses, 'EWT File Uploaded');
                }
            }
            break;
        case 'acknowledgement-receipts':
            $statuses = [
                'Draft',
                'Pending',
                'Received',
                'With File',
            ];
            break;
        case 'other-inflows':
            $statuses = [
                'draft' => 'Draft',
                'active' => 'Active',
                'received' => 'Completed',
            ];
            break;
        case 'cash-advances':
            $statuses = [
                'draft' => 'Draft',
                'submitted' => 'For Approval',
                'uploaded' => 'Pending Liquidation',
                'liquidated' => 'Liquidated',
                'approved' => 'Closed',
            ];
            break;
        case 'cash-vouchers':
            $statuses = [
                'draft' => 'Draft',
                'submitted' => 'For Approval',
                'uploaded' => 'Approved',
                'approved' => 'Closed',
            ];
            break;
        case 'budget-allocations':
            $statuses = [
                'draft' => 'Draft',
                'active' => 'Ongoing',
                'processed' => 'Completed',
            ];
            break;
        case 'bank-accounts':
            $statuses = [
                'active' => 'Active',
                'inactive' => 'Inactive',
                'closed' => 'Closed',
            ];
            break;
        case 'fund-accounts':
            $statuses = [
                'petty-cash' => 'Petty Cash Fund',
                'revolving' => 'Revolving Fund',
            ];
            break;
        default:
            $statuses = [
                'Draft',
                'Sent to client',
                'Partially collected',
                // 'Fully collected',
            ];

            if ($entry->tax_code_id) {
                array_push($statuses, 'Tax certificate receivable');
                array_push($statuses, 'Tax certificate on-hand');
            } else {
                array_push($statuses, 'Fully collected');
            }
            break;
    }

    return $statuses;
}

function listModuleStatuses($model)
{
    switch($model) {
        case 'sales-orders':
            $statuses = [
                'Draft',
                'Sent to client',
                'Approved by client',
                'With sales invoice',
                'Fulfilled',
            ];
            break;
        case 'job-orders':
            $statuses = [
                'Draft',
                'Sent to client',
                'Approved by client',
                'With service invoice',
                'Served',
            ];
            break;
        case 'prf':
            $statuses = [
                'Draft',
                'For Printing',
                'Approved/Uploaded PDF',
                'Closed',
                'WT File Uploaded',
                'Document Reviewed',
                'EWT File Uploaded',
            ];
            break;

        default:
            $statuses = [
                'Draft',
                'Sent to client',
                'Partially collected',
                'Fully collected',
                'Tax certificate on-hand',
            ];
            break;
    }

    return $statuses;
}

function filterUsersByPermission(array $permissions)
{
    return User::query()
        ->whereHas('organizations', function ($q) {
            $q->where('organizations.id', '=', auser()->active_organization_id);
        })
        ->with(['roles', 'permissions'])
        ->get()
        ->filter(function ($user) use ($permissions) {
            return $user->hasAnyPermission([$permissions]);
        });
}

/**
 * Get the title of the current url and parse it into documentation route
 *
 * @return array<string, string>
 */
function docRoute()
{
    $title = app()->view->getSections()['title'] ?? '';
    $parsedTitle = Str::kebab(Str::lower($title));
    $baseUrl = request()->getSchemeAndHttpHost();
    $latestDocVersion = config('app.documentation.version.latest', '1.0');
    $moduleTitle = '#';
    $documentationTitle = 'View Documentation Guide';

    $defaultReturn = ["{$baseUrl}/docs/{$latestDocVersion}/welcome", $documentationTitle];

    if($title === '') {
        return $defaultReturn;
    }

    collect([
        'sales-order',
        'job-order',
        'sales-invoice',
        'service-invoice',
        'progress-billing',
        'acknowledgement-receipt',
        'other-inflow'
    ])->map(function ($item) {

    });

    collect([
        'payment-request',
        'cash-advance',
        'project-cash-advance',
        'cash-voucher',
        'check-voucher',
        'petty-cash-voucher',
        'telex-voucher',
        'budget-allocation'
    ])->map(function ($item) {

    });


    // Use snake case and on singular word at the end of the word
    // switch(true) {
    //     // INFLOWS
    //     case Str::contains($parsedTitle, $expression = 'sales_order'):
    //         $moduleTitle = 'inflows/sales-orders';
    //         $expression = Str::title(Str::plural($expression));
    //         $documentationTitle = "View {$expression} Documentation";
    //         break;

    //     case Str::contains($parsedTitle, 'job_order'):
    //         $moduleTitle = 'inflows/job-orders';
    //         $documentationTitle = 'View Job Order Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'sales_invoice'):
    //         $moduleTitle = 'inflows/sales-invoices';
    //         $documentationTitle = 'View Sales Invoice Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'service_invoice'):
    //         $moduleTitle = 'inflows/service-invoices';
    //         $documentationTitle = 'View Service Invoice Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'progress_billing'):
    //         $moduleTitle = 'inflows/progress-billings';
    //         $documentationTitle = 'View Progress Billing Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'acknowledgement_receipt'):
    //         $moduleTitle = 'inflows/ack-reciepts';
    //         $documentationTitle = 'View Acknowledgement Receipt Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'other_inflow'):
    //         $moduleTitle = 'inflows/other-inflows';
    //         $documentationTitle = 'View Other Inflow Documentation';
    //         break;

    //     // OUTFLOWS
    //     case Str::contains($parsedTitle, 'payment_request'):
    //         $moduleTitle = 'outflows/payment-request';
    //         $documentationTitle = 'View Payment Request Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'cash_advance'):
    //         $moduleTitle = 'outflows/payment-request';
    //         $documentationTitle = 'View Cash Advance Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'project_cash_advance'):
    //         $moduleTitle = 'outflows/payment-request';
    //         $documentationTitle = 'View Project Cash Advance Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'cash_voucher'):
    //         $moduleTitle = 'outflows/payment-request';
    //         $documentationTitle = 'View Cash Voucher Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'check_voucher'):
    //         $moduleTitle = 'outflows/payment-request';
    //         $documentationTitle = 'View Check Voucher Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'petty_cash_voucher'):
    //         $moduleTitle = 'outflows/payment-request';
    //         $documentationTitle = 'View Petty Cash Voucher Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'telex_voucher'):
    //         $moduleTitle = 'outflows/payment-request';
    //         $documentationTitle = 'View Telex Voucehr Documentation';
    //         break;
    //     case Str::contains($parsedTitle, 'budget_allocation'):
    //         $moduleTitle = 'outflows/payment-request';
    //         $documentationTitle = 'View Budget Allocation Documentation';
    //         break;

    //     // BANKING
    // };

    if($moduleTitle === '#') {
        return $defaultReturn;
    }

    return ["{$baseUrl}/docs/{$latestDocVersion}/{$moduleTitle}", $documentationTitle];
}

