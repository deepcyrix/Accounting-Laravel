<?php

namespace App\Http\Controllers\Portal;

use App\Models\Module;
use App\Models\Role;
use App\Models\Verb;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizationRoleController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $search = $request->get('search', '');
        $roles = Role::withCount('users')
            ->activeOrganizationWide()
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.organization.roles.table', compact('roles'));
        }

        return view('portal.organization.roles.index', compact(
            'breadcrumbs',
            'organization',
            'roles',
        ));
    }

    public function create(Request $request)
    {
        $organization = auser()->organization;
        $this->authorize('view', $organization);

        $modules = getDocModules();
        $safePermissions = getSafePermissions();

        $firstHalfModules = array_slice($modules, 0, floor(count($modules) / 2));
        $secondHalfModules = array_slice($modules, floor(count($modules) / 2));
        $permissionChunks = array_chunk($safePermissions, 3);

        return view('portal.organization.roles.create',
            compact('firstHalfModules', 'secondHalfModules', 'safePermissions', 'permissionChunks'));
    }

    public function store(Request $request)
    {
        $this->authorize('create roles');
        $role = Role::create([
            'name' => $request->role,
            'active_organization_id' => auser()->active_organization_id,
        ]);

        $role->syncPermissions($request->permissions);
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()
            ->route('portal.organization.roles.index')
            ->withSuccess('Role created successfully!');
    }
}
