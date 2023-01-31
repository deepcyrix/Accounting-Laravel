<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionStoreRequest;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view permissions');
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Module Permissions'],
        ];
        $search = $request->get('search', '');
        $permissions = Permission::where('name', 'LIKE', '%' . $search . '%')
            ->orderBy('id', 'ASC')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('core.permissions.table', compact('permissions'));
        }

        return view('core.permissions.index', compact('permissions', 'breadcrumbs', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PermissionStoreRequest $request)
    {
        $this->authorize('create permissions');
        Permission::create(['name' => $request->name]);
        // Permission::create(['name' => 'create-'.$request->name]);
        // Permission::create(['name' => 'read-'.$request->name]);
        // Permission::create(['name' => 'update-'.$request->name]);
        // Permission::create(['name' => 'delete-'.$request->name]);
        // Permission::create(['name' => 'export-'.$request->name]);
        // Permission::create(['name' => 'import-'.$request->name]);
        // Permission::create(['name' => 'bulk-delete-'.$request->name]);

        session()->flash('success', 'Permission has been added!');

        return redirect()->route('core.permissions.index');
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
        $permission = Permission::find($id);

        return response()->json($permission);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PermissionStoreRequest $request, $id)
    {
        $this->authorize('edit permissions');
        $permission = Permission::find($id);
        $permission->name = $request->name;
        $permission->save();

        session()->flash('success', 'Permission has been updated!');

        return redirect()->route('core.permissions.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->authorize('delete permissions');
        $permission = Permission::find($id);
        $permission->delete();

        session()->flash('success', 'Permission has been deleted!');

        return redirect()->route('core.permissions.index');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        Permission::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.permissions.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function refresh()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('core.permissions.index')
            ->withSuccess('Permissions successfully refreshed!');
    }

    public function fetch(Request $request)
    {
        $limit = $request->input('length');
        $start = $request->input('start');
        $search = $request->input('search.value');
        $recordTotal = Permission::all()->count();

        if (empty($search)) {
            $permissions = Permission::limit($limit)->get();
        } else {
            $permissions = Permission::where('name', 'LIKE', '%' . $search . '%')
                            ->orwhere('id', 'LIKE', '%' . $search . '%')
                            ->offset($start)
                            ->limit($limit)
                            ->get();
        }

        $data = [];
        if (!empty($permissions)) {
            foreach ($permissions as $permission) {
                $dataItem['id'] = $permission->id;
                $dataItem['name'] = $permission->name;
                $dataItem['action'] = permissionsAction($permission);
                $data[] = $dataItem;
            }
        }

        $json_data = [
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => intval($recordTotal),
            'recordsFiltered' => intval($recordTotal),
            'data'            => $data,
        ];

        echo json_encode($json_data);
    }
}
