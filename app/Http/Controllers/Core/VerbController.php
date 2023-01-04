<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerbStoreRequest;
use App\Http\Requests\VerbUpdateRequest;
use App\Models\Verb;
use Illuminate\Http\Request;

class VerbController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Verb::class);

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Verbs'],
        ];

        $search = $request->get('search', '');
        $verbs = Verb::search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('core.verbs.table', compact('verbs'));
        }

        return view('core.verbs.index', compact('breadcrumbs', 'verbs', 'search'));
    }

    public function store(VerbStoreRequest $request)
    {
        $this->authorize('create', Verb::class);

        $verb = new Verb();
        $verb->name = $request->name;
        $verb->save();

        return redirect()
            ->route('core.verbs.index')
            ->withSuccess('Verb added successfully!');
    }

    public function edit($id)
    {
        $verb = Verb::find($id);

        return response()->json($verb);
    }

    public function update(VerbUpdateRequest $request, $id)
    {
        $verb = Verb::find($id);
        $this->authorize('update', $verb);

        $validated = $request->validated();
        $verb->name = $request->name;
        $verb->save();

        return redirect()
            ->route('core.verbs.index')
            ->withSuccess('Verb updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $verb = Verb::find($id);
        $this->authorize('delete', $verb);

        $verb->delete();

        return redirect()
            ->route('core.verbs.index')
            ->withSuccess('Verb deleted successfully!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        Verb::whereIn('id', $bulkids)->delete();

        return redirect()->route('core.verbs.index')
            ->with('success', 'Selected entries have been deleted!');
    }
}
