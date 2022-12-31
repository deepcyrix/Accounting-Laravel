<?php

namespace App\Http\Controllers;

use App\Http\Requests\VerbStoreRequest;
use App\Http\Requests\VerbUpdateRequest;
use App\Models\Module;
use App\Models\Verb;
use Illuminate\Http\Request;

class VerbController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Verb::class);

        $search = $request->get('search', '');

        $moduleVerbs = Verb::search($search)
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('app.module_verbs.index', compact('moduleVerbs', 'search'));
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $this->authorize('create', Verb::class);

        $modules = Module::pluck('name', 'id');

        return view('app.module_verbs.create', compact('modules'));
    }

    /**
     * @param \App\Http\Requests\VerbStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(VerbStoreRequest $request)
    {
        $this->authorize('create', Verb::class);

        $validated = $request->validated();

        $moduleVerb = Verb::create($validated);

        return redirect()
            ->route('module-verbs.edit', $moduleVerb)
            ->withSuccess(__('crud.common.created'));
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Verb $moduleVerb
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Verb $moduleVerb)
    {
        $this->authorize('view', $moduleVerb);

        return view('app.module_verbs.show', compact('moduleVerb'));
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Verb $moduleVerb
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, Verb $moduleVerb)
    {
        $this->authorize('update', $moduleVerb);

        $modules = Module::pluck('name', 'id');

        return view('app.module_verbs.edit', compact('moduleVerb', 'modules'));
    }

    /**
     * @param \App\Http\Requests\VerbUpdateRequest $request
     * @param \App\Models\Verb $moduleVerb
     * @return \Illuminate\Http\Response
     */
    public function update(
        VerbUpdateRequest $request,
        Verb $moduleVerb
    ) {
        $this->authorize('update', $moduleVerb);

        $validated = $request->validated();

        $moduleVerb->update($validated);

        return redirect()
            ->route('module-verbs.edit', $moduleVerb)
            ->withSuccess(__('crud.common.saved'));
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Verb $moduleVerb
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Verb $moduleVerb)
    {
        $this->authorize('delete', $moduleVerb);

        $moduleVerb->delete();

        return redirect()
            ->route('module-verbs.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
