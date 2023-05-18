<?php

use App\Models\Customer;
use App\Models\Vendor;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankStatement;
use App\Models\Permission;

function hasBankBalance($date)
{
    return BankBalance::where('date', $date)->exists();
}

function hasBankStatement($date)
{
    return BankStatement::where('date', $date)->exists();
}

function getPermissionId($str)
{
    $permission = Permission::where('name', $str)->first();
    $id = $permission->id ?? null;

    return $id;
}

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
