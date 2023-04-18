<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\PerspectiveStoreRequest;
use App\Http\Requests\PerspectiveUpdateRequest;
use App\Models\Category;
use App\Models\Perspective;
use Illuminate\Http\Request;

class PerspectiveController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Perspective::class);

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Perspectives'],
        ];

        $search = $request->get('search', '');
        $perspectives = Perspective::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $categories = Category::whereNull('parent_id')->get();
        $categoriesx = Category::all();

        $treeData = [];
        // Format of the JsTree
        foreach ($categoriesx as $category) {
            $treeData[] = [
                'id' => $category->id,
                'text' => $category->name,
                'parent' => $category->parent_id ?: '#'
            ];
        }

        if ($request->ajax()) {
            return view('core.perspectives.table', compact('perspectives'));
        }

        return view('core.perspectives.index', compact('breadcrumbs', 'perspectives', 'categories', 
        'search','categoriesx','treeData'));
    }

    public function store(PerspectiveStoreRequest $request)
    {
        $this->authorize('create', Perspective::class);

        $perspective = new Perspective();
        $perspective->name = $request->name;
        $perspective->description = $request->description;
        // $perspective->attachCategories($request->categories);
        $perspective->save();
        $perspective->attachCategories($request->categories);
        // $perspective->attachCategories(collect([1, 2, 5]));

        return redirect()
            ->route('core.perspectives.index')
            ->withSuccess('Perspective added successfully!');
    }

    public function edit($id)
    {
        $perspective = Perspective::where('id',$id)->with('categories')->first();

        return response()->json($perspective);
    }

    public function update(PerspectiveUpdateRequest $request, $id)
    {
        $perspective = Perspective::find($id);
        $this->authorize('update', $perspective);

        $validated = $request->validated();
        $perspective->name = $request->name;
        $perspective->description = $request->description;
        $perspective->save();
        $perspective->detachCategories();
        $perspective->attachCategories($request->categories);

        return redirect()
            ->route('core.perspectives.index')
            ->withSuccess('Perspective updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $perspective = Perspective::find($id);
        $this->authorize('delete', $perspective);

        $perspective->delete();

        return redirect()
            ->route('core.perspectives.index')
            ->withSuccess('Perspective deleted successfully!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        Perspective::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.perspectives.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
