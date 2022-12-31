<?php

namespace App\Http\Controllers\Deep;

use App\Models\Organization;
use App\Models\Module;
use App\Models\Verb;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;

class OrganizationRoleController extends Controller
{
    public function index(Request $request, $cipher)
    {
        $org = Organization::whereCode(vaultout($cipher))->first();
        $this->authorize('view', $org);

        $search = $request->get('search', '');
        $roles = Role::withCount('users')->where('name','LIKE','%'.$search.'%')->where('active_organization_id', $org->id)
            ->orderBy('id', 'ASC')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.organizations.roles.table', compact('roles'));
        }

        return view('deep.organizations.roles.index', compact('roles', 'org', 'cipher'));
    }

    public function create(Request $request, $cipher)
    {
        $org = Organization::whereCode(vaultout($cipher))->first();
        $this->authorize('view', $org);

        $search = $request->get('search', '');
        $roles = Role::withCount('users')->where('name','LIKE','%'.$search.'%')->where('active_organization_id', $org->id)
            ->orderBy('id', 'ASC')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.organizations.roles.table', compact('roles'));
        }

        return view('deep.organizations.roles.index', compact('roles', 'org', 'cipher'));
    }
}
