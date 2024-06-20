<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VerbCollection;
use App\Http\Resources\VerbResource;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleModuleVerbsController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Module $module)
    {
        $this->authorize('view', $module);

        $search = $request->get('search', '');

        $moduleVerbs = $module
            ->moduleVerbs()
            ->search($search)
            ->latest()
            ->paginate();

        return new VerbCollection($moduleVerbs);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Module $module)
    {
        $this->authorize('create', Verb::class);

        $validated = $request->validate([
            'name' => ['required', 'max:255', 'string'],
        ]);

        $moduleVerb = $module->moduleVerbs()->create($validated);

        return new VerbResource($moduleVerb);
    }
}
