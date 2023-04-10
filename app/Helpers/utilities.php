<?php

use App\Models\Customer;
use App\Models\Vendor;

function getPayee($strName)
{
	$payee = Vendor::find($strName);
    if($payee){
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
    $customer = Vendor::find($strName);
    if($customer){
        $customer_id = $customer->id;
    } else {
        $name = determineName($strName);
        $customer = Vendor::create([
            'organization_id' => auser()->active_organization_id,
            'first_name' => $name[0],
            'last_name' => $name[1],
        ]);
        tracelog($customer, 'has been created');
        $customer_id = $customer->id;
    }

    return $customer_id;
}