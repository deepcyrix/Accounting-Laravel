<?php

use App\Models\Banking\BankBalance;
use App\Models\Banking\BankStatement;
use App\Models\Customer;
use App\Models\Permission;
use App\Models\Vendor;
use App\Models\Signatory;

/**
 * Create signatories and save them to the given model.
 *
 * @param Model $model The model to which the signatories will be attached.
 * @param Request $request The request containing the signatory data.
 * @return void
 */
function createSignatories($model, $request)
{
    // Get all input fields with names starting with "sign_title_", "sign_name_", and "sign_position_"
    $signTitles = $request->only(preg_grep('/^sign_title_\d+/', array_keys($request->all())));
    $signNames = $request->only(preg_grep('/^sign_name_\d+/', array_keys($request->all())));
    $signPositions = $request->only(preg_grep('/^sign_position_\d+/', array_keys($request->all())));

    $model->signatories()->delete(); //delete all signatures first

    // Loop through the arrays to get the values for each level
    foreach ($signTitles as $key => $value) {
        $level = substr($key, strrpos($key, '_') + 1);
        $title = $signTitles[$key];
        $name = $signNames["sign_name_" . $level];
        $position = $signPositions["sign_position_" . $level];

        $signatory = new Signatory([
            'organization_id' => auser()->active_organization_id,
            'title' => $title,
            'name' => $name,
            'position' => $position,
            'level' => $level,
        ]);
        $model->signatories()->save($signatory);
    }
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
 * @param string|mixed $entry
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
            if ($entry->mop == 'wt') {
                array_splice($statuses, 3, 0, 'WT File Uploaded');
            }
            if (auser()->type == 'deepend') {
                array_push($statuses, 'Document Reviewed');
                if ($entry->tax_code_id) {
                    array_push($statuses, 'EWT File Uploaded');
                }
            }
            break;

        default:
            $statuses = [
                'Draft',
                'Sent to client',
                'Partially collected',
                'Fully collected',
            ];

            if ($entry->tax_code_id) {
                array_push($statuses, 'Tax certificate on-hand');
            }
            break;
    }

    return $statuses;
}
