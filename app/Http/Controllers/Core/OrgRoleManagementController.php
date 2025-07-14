<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Jobs\SendAddUserJob;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Rules\DecryptAndCheckIfExists;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            ->paginate(12)
            ->withQueryString();
        $roles = Role::all();
        $organizations = Organization::search($search)
            ->with('users')
            ->paginate(12);

        $roleOrganizations = [];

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

        // if ($request->ajax()) {
        //     return view('core.org-roles.table', compact('users'));
        // }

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

    public function show($cipher)
    {
        $this->authorize('view roles');

        $user = User::where('id', decrypt($cipher))->first();
        $organizations = Organization::select('id','code','name')->get();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => route('core.organization-roles.index'), 'name' => 'Organization Roles Management'],
            ['name' => "$user->full_name"]
        ];

        return view('core.org-roles.show', compact(
            'breadcrumbs',
            'user',
            'organizations',
        ));
    }

    /**
     * JSON data of the Organization Roles
     * @param $organization
     * @param $user
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function getOrganizationUsers($organization, $user)
    {
        $decrypt = decrypt($organization);
        $organization = Organization::find($decrypt);
        $user = User::with('roles')->find(decrypt($user));
        $roles = Role::whereActiveOrganizationId($organization->id)->get();
        $user_roles = DB::table('model_has_roles')
            ->where('model_id', $user->id)
            ->where('active_organization_id', $organization->id) // Ensure correct team filter
            ->pluck('role_id')
            ->toArray();

        return response()->json([
            'user_roles' => $user_roles,
            'roles' => $roles,
        ]);
    }

    /**
     * update user organization roles
     * @param \Illuminate\Http\Request $request
     * @param mixed $user
     * @param mixed $organization
     * @return mixed|\Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $user, $organization)
    {
        $user = User::find(decrypt($user));
        $this->authorize('update', $user);
        setPermissionsTeamId(decrypt($organization));

        $user->roles()->detach();
        foreach ($request->roles as $roleArray) {
            $role = Role::find($roleArray);
            if ($role && $role->active_organization_id == $role->active_organization_id) {
                setPermissionsTeamId($role->active_organization_id ?? 1);
                $user->assignRole($role->name);
                setPermissionsTeamId($user->active_organization_id ?? $role->active_organization_id);
                $user->type = 'clientend';
                $user->active_organization_id = getPermissionsTeamId();
                $user->save();
            }
        }

        setPermissionsTeamId(auser()->organization->id);

        session()->flash('success', 'Selected user has been updated!');

        return redirect()->route('core.organization-roles.show', encrypt($user->id));
    }

    public function removeOrganization(Request $request, $organization, $user)
    {
        $user = User::find(decrypt($user));
        $organization = Organization::find(decrypt($organization));

        // Detach user from organization (assuming a many-to-many relationship)
        $organization->users()->detach($user->id);

        // Remove roles associated with the organization if using Spatie's Permissions
        setPermissionsTeamId($organization->id);
        $user->roles()->detach();
        setPermissionsTeamId(auser()->organization->id); // Return to default

        session()->flash('success', "User has been removed to {$organization->name}!");

        return redirect()->route('core.organization-roles.show', encrypt($user->id));
    }

    public function addOrganizationToUser(Request $request, $user_cipher)
    {
        $this->authorize('view roles');

        $user = User::where('id', decrypt($user_cipher))->firstOrFail();

        $validated = $request->validate([
            'organizations'
        ]);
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
