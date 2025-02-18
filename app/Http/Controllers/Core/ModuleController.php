<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\ModuleStoreRequest;
use App\Http\Requests\ModuleUpdateRequest;
use App\Models\Module;
use App\Models\Permission;
use App\Models\Verb;
use Illuminate\Http\Request;
// use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;

class ModuleController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Module::class);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Modules'],
        ];

        $search = $request->get('search', '');
        $modules = Module::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $verbs = Verb::all();

        if ($request->ajax()) {
            return view('core.modules.table', compact('modules'));
        }

        return view('core.modules.index', compact('breadcrumbs', 'modules', 'search', 'verbs'));
    }

    public function store(ModuleStoreRequest $request)
    {
        $this->authorize('create', Module::class);

        $module = new Module();
        $module->name = $request->name;
        // $module->type = $request->type;
        $module->save();

        $module->verbs()->attach($request->verbs);
        foreach ($request->verbs as $verb) {
            $verb = Verb::find($verb);
            $pername = $verb->name.' '.kebize($module->name);
            $permission = Permission::where('name', $pername)->first();
            if (! $permission) {
                Permission::create(['name' => $pername]);
            }
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()
            ->route('core.modules.index')
            ->withSuccess('Module added successfully!');
    }

    public function edit($id)
    {
        $module = Module::find($id);
        $verbs = $module->verbs->pluck('id');

        return response()->json([
            'module' => $module,
            'verbs' => $verbs,
        ]);
    }

    public function update(ModuleUpdateRequest $request, $id)
    {
        $module = Module::find($id);
        $this->authorize('update', $module);

        //$verbs = Verb::pluck('name');
        //$permissions = Permission::select('id')->where('name', 'LIKE', '%' . $module->name . '%')->get();
        $pluralized = Str::plural(Str::lower(Str::replace(' ', '', $module->name)));
        $permissions = Permission::select('id')->where('name', 'LIKE', '%'.$pluralized.'%')->pluck('id');
        // Permission::whereIn('id', $permissions)->delete();
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $module->verbs()->detach();
        $module->verbs()->attach($request->verbs);

        foreach ($request->verbs as $verb) {
            $verb = Verb::find($verb);
            $pername = $verb->name.' '.kebize($request->name);
            $permission = Permission::where('name', $pername)->first();
            if (! $permission) {
                Permission::create(['name' => $pername]);
            }
        }

        $validated = $request->validated();
        $module->name = $request->name;
        // $module->type = $request->type;
        $module->save();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()
            ->route('core.modules.index')
            ->withSuccess('Module updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $module = Module::findOrFail($id);
        $this->authorize('delete', $module);

        $permissions = Permission::select('id')->where('name', 'LIKE', '%'.$module->name.'%')->get();
        Permission::whereIn('id', $permissions)->delete();

        $module->verbs()->detach();

        $module->delete();

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()
            ->route('core.modules.index')
            ->withSuccess('Module deleted successfully!');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        Module::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.modules.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
