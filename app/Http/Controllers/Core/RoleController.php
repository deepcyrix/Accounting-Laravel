<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleStoreRequest;
use App\Http\Requests\RoleUpdateRequest;
use DB;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view roles');

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Roles and Permissions'],
        ];

        $search = $request->get('search', '');
        $roles = Role::where('name', 'LIKE', '%' . $search . '%')
            ->orderBy('id', 'ASC')
            ->paginate(10)
            ->withQueryString();
        $permissions = Permission::get();
        if ($request->ajax()) {
            return view('core.roles.table', compact('roles'));
        }

        return view('core.roles.index', compact('roles', 'permissions', 'breadcrumbs', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create roles');
        $role = Role::orderBy('id', 'DESC')->get();

        $permissions = Permission::all();
        $entitiesx = [];
        foreach ($permissions as $permission) {
            $ranges = explode(' ', $permission->name);
            // if(count($ranges) > 2){
            //     dd($ranges);
            // }
            if ($ranges == 'delete') {
                dd($ranges);
            }
            if ($ranges == 'delete') {
                $records = [
                    'name'=>$ranges[2],
                ];
            } else {
                $records = [
                    'name'=>$ranges[1],
                ];
            }

            // $entities->push(array_unique($records));
            array_push($entitiesx, $records['name']);
        }
        $entities = array_unique($entitiesx);

        return view('core.roles.create', compact('role', 'entities'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RoleStoreRequest $request)
    {
        $this->authorize('create roles');
        $role = Role::create(['name' => $request->role]);
        $role->syncPermissions($request->permissions);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        session()->flash('success', 'Role created successfully!');

        return redirect()->route('core.roles.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $this->authorize('update roles');
        $role = Role::find($id);
        $rolePermissions = DB::table('role_has_permissions')->where('role_has_permissions.role_id', $id)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();
        $permissions = Permission::all();
        $entitiesx = [];
        foreach ($permissions as $permission) {
            $ranges = explode(' ', $permission->name);
            if ($ranges[1] == 'delete') {
                $records = [
                    'name'=>$ranges[2],
                ];
            } else {
                $records = [
                    'name'=>$ranges[1],
                ];
            }

            // $entities->push(array_unique($records));
            array_push($entitiesx, $records['name']);
        }
        $entities = array_unique($entitiesx);
        // $arrays = array();
        // foreach($entities as $entity){
        //     array_push($arrays,$entity['name']);
        // }
        // dd(array_unique($array));

        // $entities = [
        //     'clients', 'kycdocs', 'minutes', 'credentials', 'guides', 'working-papers', 'transactions', 'deliverables',
        //     'reports', 'queries', 'banks', 'contracts', 'customers', 'vendors', 'projects', 'employees', 'client-users',
        //     'inventories', 'fixed-assets', 'users', 'roles', 'permissions', 'documents', 'minute-items','teams'
        // ];

        return view('core.roles.edit', compact('role', 'rolePermissions', 'entities'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(RoleUpdateRequest $request, $id)
    {
        $this->authorize('update roles');
        $role = Role::find($id);
        $role->name = $request->name;
        $role->save();

        $role->syncPermissions($request->permissions);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        session()->flash('success', 'Role updated successfully!');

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

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        DB::table('roles')->whereIn('id', $bulkids)->delete();

        return redirect()->route('core.roles.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
