<?php

namespace App\Http\Controllers\Deep;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Role;
use Illuminate\Http\Request;

class OrganizationRoleController extends Controller
{
    public function index(Request $request, $cipher)
    {
        $organization = Organization::whereCode(vaultout($cipher))->first();
        $this->authorize('view', $organization);

        $search = $request->get('search', '');
        $roles = Role::withCount('users')->where('name', 'LIKE', '%' . $search . '%')->where('active_organization_id', $organization->id)
            ->orderBy('id', 'ASC')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.organizations.roles.table', compact('roles'));
        }

        return view('deep.organizations.roles.index', compact('roles', 'organization', 'cipher'));
    }

    public function create(Request $request, $cipher)
    {
        $organization = Organization::whereCode(vaultout($cipher))->first();
        $this->authorize('view', $organization);

        $search = $request->get('search', '');
        $roles = Role::withCount('users')->where('name', 'LIKE', '%' . $search . '%')->where('active_organization_id', $organization->id)
            ->orderBy('id', 'ASC')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.organizations.roles.table', compact('roles'));
        }

        return view('deep.organizations.roles.index', compact('roles', 'organization', 'cipher'));
    }
}
