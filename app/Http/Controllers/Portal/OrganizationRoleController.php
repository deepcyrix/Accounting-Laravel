<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\OrganizationRoleRequest;
use App\Models\Activity;
use App\Models\Role;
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
            ['name' => 'Roles'],
        ];

        $search = $request->get('search', '');
        $roles = Role::
            activeOrganizationWide()
            ->search($search)
            ->latest()
            ->paginate(50)
            ->withQueryString();

        if ($request->ajax()) {
            return view('portal.organization.roles.table', compact('roles'));
        }

        $activities = Activity::organizationWide()
            ->where('subject_type', Role::class)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('portal.organization.roles.index', compact(
            'breadcrumbs',
            'organization',
            'roles',
            'activities'
        ));
    }

    public function create()
    {
        $organization = auser()->organization;
        $this->authorize('create roles');
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
            ['link' => route('portal.organization.roles.index'), 'name' => 'Roles'],
            ['name' => 'Create Role'],
        ];

        $modules = getDocModules([
            'include_groups' => [
                'transactional',
                'master',
                'system',
                'reports'
            ],
            'exclude' => [
                'Debit Note'
            ]
        ]);
        // $safePermissions = getSafePermissions();

        // $firstHalfModules = array_slice($modules, 0, floor(count($modules) / 2));
        $firstHalfModules = $modules->take($modules->count()/2);
        $secondHalfModules = $modules->skip($modules->count()/2);

        return view('portal.organization.roles.create',
            compact(
                'breadcrumbs',
                'firstHalfModules', 
                'secondHalfModules'
            ));
    }

    public function store(OrganizationRoleRequest $request)
    {
        $this->authorize('create roles');
        $role = Role::create([
            'name' => $request->role,
            'active_organization_id' => auser()->active_organization_id,
        ]);

        $role->syncPermissions($request->permissions);
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $role->createColumns();

        return redirect()
            ->route('portal.organization.roles.index')
            ->withSuccess('Role created successfully!');
    }

    public function edit($id)
    {
        $role = Role::find($id);
        $this->authorize('update roles', $role);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
            ['link' => route('portal.organization.roles.index'), 'name' => 'Roles'],
            ['name' => 'Edit Role'],
        ];

        $modules = getDocModules([
            'include_groups' => [
                'transactional',
                'master',
                'system',
                'reports'
            ],
            'exclude' => [
                'Debit Note'
            ]
        ]);
        // $safePermissions = getSafePermissions();

        $firstHalfModules = $modules->take($modules->count()/2);
        $secondHalfModules = $modules->skip($modules->count()/2);

        $rolePermissions = DB::table('role_has_permissions')
            ->where('role_has_permissions.role_id', $role->id)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();

        return view('portal.organization.roles.edit',
            compact('role', 'breadcrumbs', 'firstHalfModules', 'secondHalfModules', 'rolePermissions'));
    }

    public function update(OrganizationRoleRequest $request, $id)
    {
        $organization = auser()->organization;

        $role = Role::find($id);
        $this->authorize('update roles', $role);
        //For Activity Log
        $original = $role->getOriginal();
        $originalPermissions = $role->permissions->pluck('name')->toArray();

        $role->revokePermissionTo($request->safePermissions);

        $role->name = $request->role;
        $role->save();

        $role->givePermissionTo($request->permissions);
        // $role->syncPermissions($request->permissions);
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $role->updateColumns($original, $originalPermissions);

        return redirect()
            ->route('portal.organization.roles.index')
            ->withSuccess('Role updated successfully!');
    }

    public function destroy($id)
    {
        $this->authorize('delete roles');
        $role = Role::find($id);
        $role->delete();
        // DB::table('roles')->where('id', $id)->delete();
        session()->flash('success', 'Role deleted successfully!');

        return redirect()->route('portal.organization.roles.index');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        DB::table('roles')->whereIn('id', $bulkids)->delete();

        return redirect()->route('portal.organization.roles.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
