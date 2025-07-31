<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\RoleUpdateRequest;
use App\Models\Module;
use App\Models\Organization;
use App\Models\Role;
use App\Models\Verb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{

    public function index(Request $request)
    {
        $this->authorize('view roles');

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Roles and Permissions'],
        ];

        $search = $request->get('search', '');
        $roles = Role::where('name', 'LIKE', '%'.$search.'%')
            ->orderBy('id', 'ASC')
            ->paginate(10)
            ->withQueryString();
        $permissions = Permission::get();
        if ($request->ajax()) {
            return view('core.roles.table', compact('roles'));
        }

        return view('core.roles.index', compact('roles', 'permissions', 'breadcrumbs', 'search'));
    }

    public function create()
    {
        $this->authorize('create roles');
        $role = Role::orderBy('id', 'DESC')->get();
        $organizations = Organization::all(['id', 'name']);
        $permissions = Permission::all();

        $modules = Module::with('verbs')->get();

        $firstHalfModules = $modules->take($modules->count()/2);
        $secondHalfModules = $modules->skip($modules->count()/2);

        return view('core.roles.create',
            compact('role',
                // 'verbs', 
                // 'entities', 
                'firstHalfModules', 
                'secondHalfModules',
                'organizations', 
                'permissions'
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorize('create roles');
        $role = Role::create([
            'name' => $request->role,
            'active_organization_id' => $request->active_organization_id != 0 ? $request->active_organization_id : null,
        ]);

        $role->syncPermissions($request->permissions);
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()
            ->route('core.roles.index')
            ->withSuccess('Role created successfully!');
    }

    public function edit($id, $organization_id = null)
    {
        $role = Role::findOrFail(decrypt($id));
        $this->authorize('update', $role);
        $permissions = Permission::all();

        $modules = Module::with('verbs')->get();

        $firstHalfModules = $modules->take($modules->count()/2);
        $secondHalfModules = $modules->skip($modules->count()/2);

        $organizations = collect([]);
        $organization = null;
        if ($organization_id != null) {
            $organization = Organization::find(decrypt($organization_id));
        }
        else {
            $organizations = Organization::all(['id', 'name']);
        }
        

        $rolePermissions = DB::table('role_has_permissions')
            ->where('role_has_permissions.role_id', $role->id)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();

        return view('core.roles.edit',
            compact('role',
                'permissions', 
                'rolePermissions', 
                'firstHalfModules',
                'secondHalfModules',
                'organizations',
                'organization',
            )
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return
     */
    public function update(RoleUpdateRequest $request, $id, $organization_id = null)
    {
        $this->authorize('update roles');
        $role = Role::findOrFail(decrypt($id));
        $role->name = $request->name;
        if ($organization_id == null ) {
            $role->active_organization_id = $request->active_organization_id != 0 ? $request->active_organization_id : null;
        }
        $role->save();

        $role->syncPermissions($request->permissions);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        session()->flash('success', 'Role updated successfully!');

        if ($organization_id){

            return redirect()
                ->route('core.organizations.show', ['organization' => $organization_id, 'tab' => 'roles']);
        }
        return redirect()->route('core.roles.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->authorize('delete roles');
        DB::table('roles')->where('id', $id)->delete();
        session()->flash('success', 'Role deleted successfully!');

        return redirect()->route('core.roles.index');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        DB::table('roles')->whereIn('id', $bulkids)->delete();

        return redirect()->route('core.roles.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
