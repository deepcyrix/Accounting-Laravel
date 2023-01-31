<?php

namespace App\Http\Controllers\Deep;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrganizationStoreRequest;
use App\Http\Requests\OrganizationUpdateRequest;
use App\Models\Organization;
use App\Models\Platform;
use Illuminate\Http\Request;
use Str;

class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', Organization::class);

        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Organizations'],
        ];

        $search = $request->get('search', '');
        $platforms = Platform::all();
        $organizations = Organization::search($search)
            ->with('platforms')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.organizations.table', compact('organizations'));
        }

        return view('deep.organizations.index', compact('breadcrumbs', 'organizations', 'platforms', 'search'));
    }

    public function store(OrganizationStoreRequest $request)
    {
        $this->authorize('create', Organization::class);

        $org = new Organization();
        $org->name = $request->name;
        $org->type = $request->type;
        $org->status = $request->status;

        $uuid = Str::uuid();
        $org->uuid = $uuid;
        if (request()->hasFile('logo')) {
            $file = request()->file('logo');
            $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            $path = $file->storeAs('logos', $path, 's3');
            $org->logo = $path;
        }

        if (request()->hasFile('icon_logo')) {
            $file = request()->file('icon_logo');
            $filename = str_replace(' ', '_', $uuid) . '_icon_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            $path = $file->storeAs('logos', $path, 's3');
            $org->icon_logo = $path;
        }
        $org->save();

        foreach ($request->platforms as $platform) {
            $org->platforms()->attach([$platform]);
        }

        return redirect()
            ->route('deep.organizations.index')
            ->withSuccess('Organization added successfully!');
    }

    public function show(Request $request, $cipher)
    {
        $org = Organization::whereCode(vaultout($cipher))->first();
        $this->authorize('view', $org);

        // $breadcrumbs = [
        //     ['link' => '/', 'name'=>'Home'],
        //     ['link' => route('deep.organizations.index'), 'name' => 'Organizations'],
        //     ['name' => $org->name]
        // ];

        return view('deep.organizations.show', compact('org', 'cipher'));
    }

    public function showSubOrgs(Request $request, $cipher)
    {
        $org = Organization::whereCode(vaultout($cipher))->first();
        $this->authorize('view', $org);

        return view('deep.organizations.suborgs', compact('org', 'cipher'));
    }

    public function edit($id)
    {
        $organization = Organization::find($id);
        $platforms = $organization->platforms->pluck('id');

        return response()->json([$organization, $platforms]);
    }

    public function update(OrganizationUpdateRequest $request, $id)
    {
        $org = Organization::find($id);
        $this->authorize('update', $org);

        $validated = $request->validated();
        $org->name = $request->name;
        $org->type = $request->type;
        $org->status = $request->status;

        $uuid = Str::uuid();
        $org->uuid = $uuid;
        if (request()->hasFile('logo')) {
            if ($org->logo) {
                deleteAwsFile($org->logo);
            }
            $file = request()->file('logo');
            $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            $path = $file->storeAs('logos', $path, 's3');
            $org->logo = $path;
        }

        if (request()->hasFile('icon_logo')) {
            if ($org->icon_logo) {
                deleteAwsFile($org->icon_logo);
            }
            $file = request()->file('icon_logo');
            $filename = str_replace(' ', '_', $uuid) . '_icon_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
            $path = $filename;
            $path = $file->storeAs('logos', $path, 's3');
            $org->icon_logo = $path;
        }
        $org->save();

        $org->platforms()->detach();
        foreach ($request->platforms as $platform) {
            $org->platforms()->attach([$platform]);
        }

        return redirect()
            ->route('deep.organizations.index')
            ->withSuccess('Organization updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $org = Organization::find($id);
        $this->authorize('delete', $org);

        $org->delete();

        return redirect()
            ->route('deep.organizations.index')
            ->withSuccess('Organization deleted successfully!');
    }

    public function batchDelete(Request $request)
    {
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        Organization::whereIn('id', $bulkids)->delete();

        return redirect()->route('deep.organizations.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function retrieve($uuid)
    {
        $org = Organization::whereUuid($uuid)->firstOrFail();
        if ($org->logo) {
            // return directAwsFile($org->logo);
            $pathToFile = 'https://www.deepofficehub.com/storage/' . $org->logo;

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    public function retrieveIcon($uuid)
    {
        $org = Organization::whereUuid($uuid)->firstOrFail();
        if ($org->icon_logo) {
            // return directAwsFile($org->icon_logo);
            $pathToFile = 'https://www.deepofficehub.com/storage/' . $org->icon_logo;

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }
}
