<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Jobs\SendAddUserJob;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Rules\DecryptAndCheckIfExists;
use Illuminate\Http\Request;
use stdClass;

class OrgRoleManagementController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view roles');

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization Roles Management'],
        ];

        $search = $request->get('search', '');
        $users = User::search($search)
            ->with('roles')
            ->paginate(10)
            ->withQueryString();
        $roles = Role::all();
        $organizations = Organization::all();

        $roleOrganizations = [];

        // roles-organizations mapping
        // foreach ($roles as $role) {
        //     if (! $role->active_organization_id) {
        //         $roleOrganizations[$role->id] = [
        //             'id' => [$role->id, 0],
        //             'name' => $role->name,
        //             'organization_id' => 0,
        //             'organization_name' => 'DeepEnd',
        //         ];
        //     } else {
        //         $organization = $organizations->firstWhere('id', $role->active_organization_id);
        //         $roleOrganizations[$role->id] = [
        //             'id' => [$role->id, $organization->id],
        //             'name' => $role->name,
        //             'organization_id' => $organization->id,
        //             'organization_name' => $organization->name,
        //         ];
        //     }
        // }
        foreach ($roles as $role) {
            if (!$role->active_organization_id) {
                $roleOrganizations[$role->id] = [
                    'id' => [$role->id, 0],
                    'name' => $role->name,
                    'organization_id' => 0,
                    'organization_name' => 'DeepEnd',
                ];
            } else {
                $organization = $organizations->firstWhere('id', $role->active_organization_id);
                if ($organization) {
                    $roleOrganizations[$role->id] = [
                        'id' => [$role->id, $organization->id],
                        'name' => $role->name,
                        'organization_id' => $organization->id,
                        'organization_name' => $organization->name,
                    ];
                } else {
                    // Fallback if organization is not found
                    $roleOrganizations[$role->id] = [
                        'id' => [$role->id, 0],
                        'name' => $role->name,
                        'organization_id' => 0,
                        'organization_name' => 'Unknown',
                    ];
                }
            }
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
                'roleOrganizations'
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
            $orgRoles = $user->roles()->pluck('id')->map(function ($roleId) use ($orgId) {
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
                $roles[] = [$role->id, 0];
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

        $exroles = $user->getRoleNames(); // Assuming getRoleNames() returns an array of role names
        setPermissionsTeamId(1);
        $user->roles()->detach();
        foreach ($user->organizations as $org) {
            setPermissionsTeamId($org);
            $user->roles()->detach();
        }
        $user->organizations()->detach();
        $user->organizations()->attach($request->organizations);
        foreach ($request->roles as $roleArray) {
            // $rolex = explode(',', $roleArray);
            $role = Role::find($roleArray);
            if ($role && $role->active_organization_id == $role->active_organization_id) {
                setPermissionsTeamId($role->active_organization_id ?? 1);
                $user->assignRole($role->name);
                setPermissionsTeamId($user->active_organization_id ?? $role->active_organization_id);
                $user->type = 'clientend';
                $user->active_organization_id = getPermissionsTeamId();
                $user->save();
            } elseif ($role && $role->active_organization_id == null) {
                setPermissionsTeamId(1);
                $user->assignRole($role->name);
                $user->type = 'deepend';
                $user->save();
            }
        }

        session()->flash('success', 'Selected user has been updated!');

        return redirect()->route('core.organization-roles.index');
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'organization' => [
                'required',
                new DecryptAndCheckIfExists('mysql2.organizations', 'id', 'Organization not found.'),
            ],
            'user_id' => [
                'required',
                new DecryptAndCheckIfExists('mysql2.users', 'id', 'Organization not found.'),
            ],
            'roles' => 'required|array|min:1',
        ]);
        $this->authorize('create', User::class);
        $user = User::with('organizations')->findOrFail(decrypt($request->user_id));
        $organization = Organization::find(decrypt($request->organization));
        $roles = collect([]);
        foreach ($request->roles as $role) {
            $find = Role::select('id', 'name', 'active_organization_id')->findOrFail($role);
            $roles->push($find);
        }

        $user->organizations()->attach($organization->id);
        $user->save();
        foreach ($roles as $roleName) {
            $role = \App\Models\Role::where('name', $roleName->name)
                ->whereActiveOrganizationId($organization->id)
                ->firstOrFail();
            if ($role) {
                $user->assignRole($role);
            }
        }
        $object = new stdClass();
        $object->user = $user;
        $object->organization = $organization;

        SendAddUserJob::dispatch($user->email, $object, $roles)
            ->onConnection('redis')->onQueue('emails');

        session()->flash('success', 'User has been added to the organization!');

        return redirect()->route('core.organization-roles.index');
    }
}
