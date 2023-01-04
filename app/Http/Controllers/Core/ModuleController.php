<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\ModuleStoreRequest;
use App\Http\Requests\ModuleUpdateRequest;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Module::class);

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Modules'],
        ];

        $search = $request->get('search', '');
        $modules = Module::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('core.modules.table', compact('modules'));
        }

        return view('core.modules.index', compact('breadcrumbs', 'modules', 'search'));
    }

    public function store(ModuleStoreRequest $request)
    {
        $this->authorize('create', Module::class);

        $module = new Module();
        $module->name = $request->name;
        $module->save();

        return redirect()
            ->route('core.modules.index')
            ->withSuccess('Module added successfully!');
    }

    public function edit($id)
    {
        $module = Module::find($id);

        return response()->json($module);
    }

    public function update(ModuleUpdateRequest $request, $id)
    {
        $module = Module::find($id);
        $this->authorize('update', $module);

        $validated = $request->validated();
        $module->name = $request->name;
        $module->save();

        return redirect()
            ->route('core.modules.index')
            ->withSuccess('Module updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $module = Module::find($id);
        $this->authorize('delete', $module);

        $module->delete();

        return redirect()
            ->route('core.modules.index')
            ->withSuccess('Module deleted successfully!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        Module::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.modules.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
