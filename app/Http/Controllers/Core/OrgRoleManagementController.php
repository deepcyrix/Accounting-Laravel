<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class OrgRoleManagementController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view roles');

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Organization Roles Management'],
        ];

        $search = $request->get('search', '');
        $users = User::search($search)
            ->with('roles')
            ->paginate(10)
            ->withQueryString();
        $roles = Role::all();
        $organizations = Organization::all();

        $organizationRoles = [];
        //organization-roles mapping
        foreach ($organizations as $organization) {
            if (!$organization->active_organization_id) {
                $organizationRoles[0] = $roles->where('active_organization_id', null)
                ->map(function ($role) use ($organization) {
                    return [
                        'id' => $role->id,
                        'name' => $role->name,
                        'organization' => 'DeepEnd',
                    ];
                })
                ->values()
                ->toArray();
            }
            $organizationRoles[$organization->id] = $roles->where('active_organization_id', $organization->id)
                ->map(function ($role) use ($organization) {
                    return [
                        'id' => $role->id,
                        'name' => $role->name,
                        'organization' => $organization->name,
                    ];
                })
                ->values()
                ->toArray();
        }

        if ($request->ajax()) {
            return view('core.org-roles.table', compact('users'));
        }

        return view(
            'core.org-roles.index',
            compact(
                'roles',
                'users',
                'breadcrumbs',
                'search',
                'organizations',
                'organizationRoles'
            )
        );
    }

    public function edit($id)
    {
        $user = User::with('roles')->find($id);
        $roles = [];
        foreach ($user->organizations as $org) {
            $orgId = $org->id;
            setPermissionsTeamId($org->id);
             // Get roles for this organization and attach organization ID to each role
            $orgRoles = $user->roles()->pluck('id')->map(function($roleId) use ($orgId) {
                return [$roleId, $orgId];
            })->all();

            // Merge roles for this organization with existing roles
            $roles = array_merge($roles, $orgRoles);
        }
        //$roles = $user->roles()->pluck('id');
        $organizations = $user->organizations->pluck('id');
        setPermissionsTeamId($user->active_organization_id);
        if (count($user->roles()->whereNull('roles.active_organization_id')->get()) > 0) {
            $organizations->push(0);
        }
        if (empty($roles)) {
            // $roles = $user->roles->pluck('id');
            foreach ($user->roles as $role) {
                $roles[$role->active_organization_id][] = [$role->id, $role->active_organization_id];
            }
            // $organizations = [0];
        }
        return response()->json([
            'user' => $user,
            'roles' => $roles,
            'organizations' => $organizations,
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);
        $this->authorize('update', $user);

        foreach ($request->organizations as $organization) {
            $exroles = $user->getRoleNames(); // Assuming getRoleNames() returns an array of role names
            setPermissionsTeamId($organization ?? 1);
            
            // Check if there are roles selected
            if (!empty($request->roles)) {
                // Check if roles need to be reassigned
                if ($exroles->toArray() !== $request->roles) {
                    $user->roles()->detach();
                    foreach ($request->roles as $roleArray) {
                        $rolex = explode(',', $roleArray);
                        $role = Role::find($rolex[0]);
                        dd($rolex,$roleArray);
                        if ($role && $role->active_organization_id == $rolex[1]) {
                            $user->assignRole($role->name);
                            setPermissionsTeamId($user->active_organization_id);
                        }
                    }
                }
            }
        }
        $user->organizations()->detach();
        $user->organizations()->attach($request->organizations);

        session()->flash('success', 'Selected user has been updated!');

        return redirect()->route('core.organization-roles.index');
    }
}
