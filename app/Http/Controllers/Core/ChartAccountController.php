<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ChartAccountFormRequest;
use App\Models\Core\ChartAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChartAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', ChartAccount::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => 'Chart Of Acconunts'],
        ];
        $search = $request->get('search', '');

        return view(
            'portal.organization.master-lists.chart-accounts.index',
            compact('breadcrumbs','search')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ChartAccountFormRequest $request)
    {
        $this->authorize('create', ChartAccount::class);

        $entry = new ChartAccount();
        $entry->organization_id = auser()->active_organization_id;
        $entry->label_name = $request->name;
        $entry->slug_name = Str::slug($request->name, '_');
        $entry->description = $request->description;
        // $entry->color = $request->color;
        if ($request->parent_id) {
            $entry->parent_id = $request->parent_id;
        }
        $entry->save();

        return redirect()
            ->route('portal.chart-accounts.index')
            ->withSuccess("Successfully created chart of account");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ChartAccountFormRequest $request, $id)
    {
        $entry = ChartAccount::findOrFail(decrypt($id));
        $this->authorize('update', $entry, ChartAccount::class);

        $entry->label_name = $request->name;
        $entry->slug_name = Str::slug($request->name, '_');
        $entry->description = $request->description;
        // $entry->color = $request->color;
        if ($request->parent_id) {
            $entry->parent_id = $request->parent_id;
        }
        else {
            $entry->parent_id = null;
        }
        $entry->save();

        return redirect()
            ->route('portal.chart-accounts.index')
            ->withSuccess("Successfully updated chart of account");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $coa = ChartAccount::findOrFail(decrypt($id));
        $this->authorize('delete', $coa, ChartAccount::class);
        
        $coa->delete();

        return redirect()
            ->route('portal.chart-accounts.index')
            ->withSuccess("Successfully updated chart of account");
    }
}
