<?php

namespace App\Http\Controllers\Deep;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\PerspectiveStoreRequest;
use App\Http\Requests\Deep\PerspectiveUpdateRequest;
use App\Models\Category;
use App\Models\Module;
use App\Models\Perspective;
use Illuminate\Http\Request;

class PerspectiveController extends Controller
{
    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Settings'],
            ['name' => 'DIP List'],
        ];

        $perspectives = Perspective::with('categories')->get();

        return view('deep.perspectives.index', compact('perspectives', 'organization', 'breadcrumbs'));
    }

    public function create()
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Settings'],
            ['name' => 'DIP List'],
            ['name' => 'Create DIP Template'],
        ];

        $inflows = Module::whereType('inflows')->get();
        $outflows = Module::whereType('outflows')->get();
        $others = Module::whereNull('type')->get();
        $categories = Category::all();

        $treeData = [];
        // Format of the JsTree
        foreach ($categories as $module) {
            $treeData[] = [
                'id' => $module->id,
                'text' => $module->name,
                'parent' => $module->parent_id ?: '#',
            ];
        }

        return view(
            'deep.perspectives.create',
            compact(
                'inflows',
                'outflows',
                'others',
                'organization',
                'breadcrumbs',
                'treeData'
            )
        );
    }

    public function store(PerspectiveStoreRequest $request)
    {
        $this->authorize('create', Perspective::class);

        $categories = explode(',', $request->categories);

        $modules = explode(',', $request->modules);
        $perspective = new Perspective();
        $perspective->name = $request->name;
        $perspective->description = $request->description;
        $perspective->save();

        $perspective->attachCategories($categories);
        $perspective->modules()->attach($modules);

        return redirect()
            ->route('deep.settings.perspectives.index')
            ->withSuccess('DIP Template added successfully!');
    }

    public function edit($id)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Settings'],
            ['name' => 'DIP List'],
            ['name' => 'Edit DIP Template'],
        ];

        $perspective = Perspective::where('id', decrypt($id))->with('categories')->first();

        $inflows = Module::whereType('inflows')->get();
        $outflows = Module::whereType('outflows')->get();
        $others = Module::whereNull('type')->get();

        $categories = Category::all();
        $treeData = [];
        // Format of the JsTree
        foreach ($categories as $module) {
            $treeData[] = [
                'id' => $module->id,
                'text' => $module->name,
                'parent' => $module->parent_id ?: '#',
            ];
        }

        return view(
            'deep.perspectives.edit',
            compact(
                'perspective',
                'inflows',
                'outflows',
                'others',
                'organization',
                'breadcrumbs',
                'treeData'
            )
        );
    }

    public function update(PerspectiveUpdateRequest $request, $cipher)
    {
        $perspective = Perspective::where('id', decrypt($cipher))->first();
        $this->authorize('update', $perspective, Perspective::class);

        $categories = explode(',', $request->categories);

        $perspective->name = $request->name;
        $perspective->description = $request->description;
        $perspective->save();

        $perspective->attachCategories($categories);
        if ($request->modules) {
            $modules = explode(',', $request->modules);
            $perspective->modules()->attach($modules);
        }

        return redirect()
            ->route('deep.settings.perspectives.index')
            ->withSuccess('DIP Template updated successfully!');
    }
}
