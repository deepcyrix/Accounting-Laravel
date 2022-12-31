<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrganizationCollection;
use App\Http\Resources\OrganizationResource;
use App\Models\Platform;
use Illuminate\Http\Request;

class PlatformOrganizationsController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Platform $platform
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Platform $platform)
    {
        $this->authorize('view', $platform);

        $search = $request->get('search', '');

        $organizations = $platform
            ->organizations()
            ->search($search)
            ->latest()
            ->paginate();

        return new OrganizationCollection($organizations);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Platform $platform
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Platform $platform)
    {
        $this->authorize('create', Organization::class);

        $validated = $request->validate([
            'name' => ['required', 'max:255', 'string'],
        ]);

        $organization = $platform->organizations()->create($validated);

        return new OrganizationResource($organization);
    }
}
