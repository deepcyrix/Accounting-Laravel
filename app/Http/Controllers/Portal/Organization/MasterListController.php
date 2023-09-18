<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Models\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MasterListController extends Controller
{
    public function customers(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
        ];

        //$customerIds = $organization->customers->pluck('id');
        $search = $request->get('search', '');

        $customers = Customer::organizationWide()
            ->search($search)
            ->paginate(10);

        setPermissionsTeamId($organization->id);
        if ($request->ajax()) {
            return view('portal.organization.master-lists.customers.table', compact('customers'));
        }

        return view('portal.organization.master-lists.customers.index',
        compact(
            'breadcrumbs',
            'organization',
            'customers'
        ));
    }
}
