<?php

namespace App\Http\Controllers\Deep;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Role;
use Illuminate\Http\Request;

class OrganizationUserController extends Controller
{
    public function index(Request $request, $cipher)
    {
        $organization = Organization::whereCode(vaultout($cipher))->first();
        $this->authorize('view', $organization);

        $users = $organization->users()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $roles = Role::where('active_organization_id', $organization->id)->get();
        if ($request->ajax()) {
            return view('deep.organizations.users.table', compact('users'));
        }

        return view('deep.organizations.users.index', compact('users', 'roles', 'organization', 'cipher'));
    }
}
