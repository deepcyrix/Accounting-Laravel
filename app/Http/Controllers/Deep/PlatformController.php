<?php

namespace App\Http\Controllers\Deep;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlatformStoreRequest;
use App\Http\Requests\PlatformUpdateRequest;
use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlatformController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', Platform::class);

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Applications'],
        ];

        $search = $request->get('search', '');
        $platforms = Platform::search($search)
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('deep.platforms.index', compact('breadcrumbs', 'platforms', 'search'));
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
        $uuid = Str::uuid();
        $platform->uuid = $uuid;
        if (request()->hasFile('logo')) {
            $file = request()->file('logo');
            $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            request()->logo->storeAs('logos', $path);
            $platform->logo = $path;
        }
        $platform->save();

        return redirect()->route('deep.platforms.index')
            ->withSuccess('Platform added successfully!');
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Platform $platform
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Platform $platform)
    {
        $this->authorize('view', $platform);

        return view('app.platforms.show', compact('platform'));
    }

    public function edit($id)
    {
        $platform = Platform::find($id);

        return response()->json($platform);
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
        $platform->name = $request->name;
        $platform->alias = $request->alias;
        $platform->description = $request->description;
        $platform->url = $request->url;

        if (request()->hasFile('logo')) {
            $uuid = Str::uuid();
            $platform->uuid = $uuid;
            $file = request()->file('logo');
            $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            request()->logo->storeAs('logos', $path);
            $platform->logo = $path;
        }
        $platform->save();

        return redirect()
            ->route('deep.platforms.index')
            ->withSuccess('Platform updated successfully!');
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

        return redirect()
            ->route('deep.platforms.index')
            ->withSuccess('Platform has been successfully deleted!');
    }

    public function retrieve($uuid)
    {
        $platform = Platform::whereUuid($uuid)->firstOrFail();
        if ($platform->logo != null) {
            $pathToFile = storage_path('app/logos/' . $platform->logo);

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }
}
