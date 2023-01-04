<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerbStoreRequest;
use App\Http\Requests\VerbUpdateRequest;
use App\Http\Resources\VerbCollection;
use App\Http\Resources\VerbResource;
use App\Models\Verb;
use Illuminate\Http\Request;

class ModuleVerbController extends Controller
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
            ->paginate();

        return new VerbCollection($moduleVerbs);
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

        return new VerbResource($moduleVerb);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Verb $moduleVerb
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Verb $moduleVerb)
    {
        $this->authorize('view', $moduleVerb);

        return new VerbResource($moduleVerb);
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

        return new VerbResource($moduleVerb);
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

        return response()->noContent();
    }
}
