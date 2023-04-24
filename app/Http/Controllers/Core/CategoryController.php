<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryStoreRequest;
use App\Http\Requests\CategoryUpdateRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Category::class);

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Categories'],
        ];

        $search = $request->get('search', '');
        // $categories = Category::all();
        // dd($categories);//with('descendants')
        $allCategories = Category::all();
        $categories = Category::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();
        if ($request->ajax()) {
            return view('core.categories.table', compact('categories'));
        }

        return view('core.categories.index', compact('breadcrumbs', 'categories', 'allCategories', 'search'));
    }

    public function store(CategoryStoreRequest $request)
    {
        $this->authorize('create', Category::class);

        $category = new Category();
        $category->name = $request->name;
        $category->slug = Str::kebab($request->name);
        if ($request->parent_id) {
            $parent = Category::find($request->parent_id);
            $category->appendToNode($parent)->save();
        }
        $category->save();

        return redirect()
            ->route('core.categories.index')
            ->withSuccess('Category added successfully!');
    }

    public function edit($id)
    {
        $category = Category::find($id);

        return response()->json($category);
    }

    public function update(CategoryUpdateRequest $request, $id)
    {
        $category = Category::find($id);
        $this->authorize('update', $category);

        $validated = $request->validated();
        $category->name = $request->name;
        $category->slug = Str::kebab($request->name);
        if ($request->parent_id) {
            $parent = Category::find($request->parent_id);
            $category->appendToNode($parent)->save();
        }
        $category->save();

        return redirect()
            ->route('core.categories.index')
            ->withSuccess('Category updated successfully!');
    }

    public function ajaxStore(CategoryStoreRequest $request)
    {
        $this->authorize('create', Category::class);

        $category = new Category();
        $category->name = $request->name;
        $category->slug = Str::kebab($request->name);
        if ($request->parent_id) {
            $parent = Category::find($request->parent_id);
            $category->appendToNode($parent)->save();
        }
        $category->save();

        return response()->json(['data'=> $category]);
    }

    public function ajaxUpdate(CategoryUpdateRequest $request, $id)
    {
        $category = Category::find($id);
        $this->authorize('update', $category);

        $validated = $request->validated();
        $category->name = $request->name;
        $category->slug = Str::kebab($request->name);
        if ($request->parent_id) {
            $parent = Category::find($request->parent_id);
            $category->appendToNode($parent)->save();
        }
        $category->save();

        return response()->json('Success');
    }

    public function ajaxDestroy(Request $request, $id)
    {
        $category = Category::find($id);
        $this->authorize('delete', $category);

        $category->delete();

        return response()->json('Success');
    }

    public function fetch()
    {
        $categories = Category::all();

        $treeData = [];
        // Format of the JsTree
        foreach ($categories as $category) {
            $treeData[] = [
                'id' => $category->id,
                'text' => $category->name,
                'parent' => $category->parent_id ?: '#',
            ];
        }

        return response()->json($treeData);
    }

    public function destroy(Request $request, $id)
    {
        $category = Category::find($id);
        $this->authorize('delete', $category);

        $category->delete();

        return redirect()
            ->route('core.categories.index')
            ->withSuccess('Category deleted successfully!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        Category::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.categories.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
