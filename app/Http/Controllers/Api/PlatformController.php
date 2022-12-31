<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlatformStoreRequest;
use App\Http\Requests\PlatformUpdateRequest;
use App\Http\Resources\PlatformCollection;
use App\Http\Resources\PlatformResource;
use App\Models\Platform;
use Illuminate\Http\Request;

class PlatformController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Platform::class);

        $search = $request->get('search', '');

        $platforms = Platform::search($search)
            ->latest()
            ->paginate();

        return new PlatformCollection($platforms);
    }

    /**
     * @param \App\Http\Requests\PlatformStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(PlatformStoreRequest $request)
    {
        $this->authorize('create', Platform::class);

        $validated = $request->validated();

        $platform = Platform::create($validated);

        return new PlatformResource($platform);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Platform $platform
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Platform $platform)
    {
        $this->authorize('view', $platform);

        return new PlatformResource($platform);
    }

    /**
     * @param \App\Http\Requests\PlatformUpdateRequest $request
     * @param \App\Models\Platform $platform
     * @return \Illuminate\Http\Response
     */
    public function update(PlatformUpdateRequest $request, Platform $platform)
    {
        $this->authorize('update', $platform);

        $validated = $request->validated();

        $platform->update($validated);

        return new PlatformResource($platform);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Platform $platform
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Platform $platform)
    {
        $this->authorize('delete', $platform);

        $platform->delete();

        return response()->noContent();
    }
}
