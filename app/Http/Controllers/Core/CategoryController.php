<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\CategoryFormRequest;
use App\Models\Core\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Category::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Categories'],
        ];
        $search = $request->get('search', '');

        return view(
            'portal.organization.master-lists.categories.index',
            compact('breadcrumbs','search')
        );
    }

    public function store(CategoryFormRequest $request)
    {
        $this->authorize('create', Category::class);

        $entry = new Category();
        $entry->organization_id = auser()->active_organization_id;
        $entry->name = $request->name;
        $entry->description = $request->description;
        $entry->color = $request->color;
        if ($request->parent_id) {
            $entry->parent_id = $request->parent_id;
        }
        $entry->save();

        return redirect()
            ->route('portal.categories.index')
            ->withSuccess("Successfully created category");
    }

    public function update(CategoryFormRequest $request, $id)
    {
        $entry = Category::findOrFail(decrypt($id));
        $this->authorize('update', $entry, Category::class);

        $entry->name = $request->name;
        $entry->description = $request->description;
        $entry->color = $request->color;
        if ($request->parent_id) {
            $entry->parent_id = $request->parent_id;
        }
        else {
            $entry->parent_id = null;
        }
        $entry->save();

        return redirect()
            ->route('portal.categories.index')
            ->withSuccess("Successfully updated category");
    }
    public function destroy(Request $request, $id)
    {
        $category = Category::findOrFail(decrypt($id));
        $this->authorize('delete', $category, Category::class);
        
        $category->delete();

        return redirect()
            ->route('portal.categories.index')
            ->withSuccess("Successfully updated category");
    }

    public function batchDelete(BulkActionsRequest $request)
    {

    }
}
