<?php

namespace App\Http\Controllers;

use App\Http\Requests\PerspectiveStoreRequest;
use App\Http\Requests\PerspectiveUpdateRequest;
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
            ->paginate(5)
            ->withQueryString();

        return view(
            'app.perspectives.index',
            compact('perspectives', 'search')
        );
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $this->authorize('create', Perspective::class);

        return view('app.perspectives.create');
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

        return redirect()
            ->route('perspectives.edit', $perspective)
            ->withSuccess(__('crud.common.created'));
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Perspective $perspective
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Perspective $perspective)
    {
        $this->authorize('view', $perspective);

        return view('app.perspectives.show', compact('perspective'));
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Perspective $perspective
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, Perspective $perspective)
    {
        $this->authorize('update', $perspective);

        return view('app.perspectives.edit', compact('perspective'));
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

        return redirect()
            ->route('perspectives.edit', $perspective)
            ->withSuccess(__('crud.common.saved'));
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

        return redirect()
            ->route('perspectives.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
