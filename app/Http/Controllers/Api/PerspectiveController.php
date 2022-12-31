<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PerspectiveStoreRequest;
use App\Http\Requests\PerspectiveUpdateRequest;
use App\Http\Resources\PerspectiveCollection;
use App\Http\Resources\PerspectiveResource;
use App\Models\Perspective;
use Illuminate\Http\Request;

class PerspectiveController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Perspective::class);

        $search = $request->get('search', '');

        $perspectives = Perspective::search($search)
            ->latest()
            ->paginate();

        return new PerspectiveCollection($perspectives);
    }

    /**
     * @param \App\Http\Requests\PerspectiveStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(PerspectiveStoreRequest $request)
    {
        $this->authorize('create', Perspective::class);

        $validated = $request->validated();

        $perspective = Perspective::create($validated);

        return new PerspectiveResource($perspective);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Perspective $perspective
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Perspective $perspective)
    {
        $this->authorize('view', $perspective);

        return new PerspectiveResource($perspective);
    }

    /**
     * @param \App\Http\Requests\PerspectiveUpdateRequest $request
     * @param \App\Models\Perspective $perspective
     * @return \Illuminate\Http\Response
     */
    public function update(
        PerspectiveUpdateRequest $request,
        Perspective $perspective
    ) {
        $this->authorize('update', $perspective);

        $validated = $request->validated();

        $perspective->update($validated);

        return new PerspectiveResource($perspective);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Perspective $perspective
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Perspective $perspective)
    {
        $this->authorize('delete', $perspective);

        $perspective->delete();

        return response()->noContent();
    }
}
