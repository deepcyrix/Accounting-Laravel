<?php

namespace App\Http\Controllers\Core;

use App\Exports\Core\Category\CategorySettingExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\CategoryFormRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Imports\Core\Category\CategorySettingImport;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessImport;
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

        $categories = Category::defaultOrder()
            ->organizationWide()
            ->search($search)
            // ->whereNull('parent_id')
            ->with('childrens')
            ->paginate(25);

        return view(
            'portal.organization.master-lists.categories.index',
            [
                'breadcrumbs' => $breadcrumbs,
                'search' => $search,
                'categories' => $categories
            ]
        );
    }

    public function store(CategoryFormRequest $request)
    {
        $this->authorize('create', Category::class);

        $entry = new Category();
        $entry->organization_id = auser()->active_organization_id;
        $entry->name = $request->name;
        // $entry->user_code = $request->user_code;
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
        // $entry->user_code = $request->user_code;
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
        $this->authorize('delete-any', Category::class);
        $bulkids = explode(',', $request->bulkids);
        $categories = Category::find($bulkids);

        foreach ($categories as $customer) {
            $customer->delete();
        }

        return redirect()->route('portal.categories.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function export(ExportRequest $request)
    {
        $organization = auser()->organization;

        $search = request()->get('search', '');

        ProcessExport::dispatch(new CategorySettingExport($organization->id, $search), $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route('portal.categories.index', array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'importfile' => 'required|file|mimes:xlsx,xls|max:30720', //30MB max size
        ]);

        if ($request->hasFile('importfile')) {
            $file = $request->file('importfile')->storePublicly('imports/temp', 'local_public');
            $organization = auser()->organization;
            $creator = auser()->id;

            ProcessImport::dispatch(new CategorySettingImport($organization, $creator), $file, auser(), 'local_public')
                ->onConnection('redis')
                ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_import');

        } else {
            return redirect()
                ->route('portal.customers.index')
                ->withWarning('No Selected File');
        }

        return redirect()
            ->route('portal.categories.index', array_merge(request()->all()))
            ->withInfo('Your Import has begun and will processed in background.');

    }
}
