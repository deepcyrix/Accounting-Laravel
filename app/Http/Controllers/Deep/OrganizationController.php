<?php

namespace App\Http\Controllers\Deep;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\OrganizationStoreRequest;
use App\Http\Requests\OrganizationUpdateRequest;
use App\Models\Currency;
use App\Models\Industry;
use App\Models\Organization;
use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
        $industries = Industry::all();
        $currencies = Currency::all();
        $organizations = Organization::search($search)
            ->with('platforms')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.organizations.table', compact('organizations'));
        }

        return view('deep.organizations.index', compact(
            'breadcrumbs',
            'organizations',
            'platforms',
            'search',
            'industries',
            'currencies'
        ));
    }

    public function store(OrganizationStoreRequest $request)
    {
        $this->authorize('create', Organization::class);

        $organization = new Organization();
        $organization->name = $request->name;
        $organization->type = $request->type;
        $organization->industry_id = $request->industry_id;
        $organization->currency_id = $request->currency_id;
        $organization->other_currency_id = $request->other_currency_id;
        $organization->status = $request->status;

        $uuid = Str::uuid();
        $organization->uuid = $uuid;
        if (request()->hasFile('logo')) {
            if ($organization->logo) {
                deleteSftpFile($organization->logo);
            }
            $file = request()->file('logo');
            $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
            $filename = $organization->code . '/logos' . '/' . $basicName;
            $path = $filename;
            storeSftpFile($path, $file);
            $organization->logo = $path;
        }

        if (request()->hasFile('icon_logo')) {
            if ($organization->icon_logo) {
                deleteSftpFile($organization->icon_logo);
            }
            $file = request()->file('icon_logo');
            $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
            $filename = $organization->code . '/iconlogos' . '/' . $basicName;
            $path = $filename;
            storeSftpFile($path, $file);
            $organization->icon_logo = $path;
        }
        $organization->save();

        foreach ($request->platforms as $platform) {
            $organization->platforms()->attach([$platform]);
        }

        return redirect()
            ->route('deep.organizations.index')
            ->withSuccess('Organization added successfully!');
    }

    public function show(Request $request, $cipher)
    {
        $organization = Organization::whereCode(vaultout($cipher))->first();
        $this->authorize('view', $organization);

        return view('deep.organizations.show', compact('organization', 'cipher'));
    }

    public function showSubOrgs(Request $request, $cipher)
    {
        $organization = Organization::with(['children.industry', 'children' => fn ($q) => $q->withCount('users')])->whereCode(vaultout($cipher))->first();
        $this->authorize('view', $organization);

        return view('deep.organizations.suborgs', compact('organization', 'cipher'));
    }

    public function showSubApps($cipher)
    {
        $organization = Organization::with('platforms')->whereCode(vaultout($cipher))->first();

        return view('deep.organizations.sub-apps', compact('organization', 'cipher'));
    }

    public function edit($id)
    {
        $organization = Organization::find($id);
        $platforms = $organization->platforms->pluck('id');

        return response()->json([$organization, $platforms]);
    }

    public function update(OrganizationUpdateRequest $request, $id)
    {
        $organization = Organization::find($id);
        $this->authorize('update', $organization);

        $organization->name = $request->name;
        $organization->type = $request->type;
        $organization->industry_id = $request->industry_id;
        $organization->currency_id = $request->currency_id;
        $organization->other_currency_id = $request->other_currency_id;
        $organization->status = $request->status;

        $uuid = Str::uuid();
        $organization->uuid = $uuid;
        $organization->save();

        $client = new Client([
            'base_uri' => config('solarflow.primecc_url'),
        ]);

        if (request()->hasFile('logo')) {
            if ($organization->logo) {
                deleteSftpFile($organization->logo);
            }
            $file = request()->file('logo');
            $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
            $filename = $organization->code . '/logos' . '/' . $basicName;
            $path = $filename;
            storeSftpFile($path, $file);
            $organization->logo = $path;
        }

        if (request()->hasFile('icon_logo')) {
            if ($organization->icon_logo) {
                deleteSftpFile($organization->icon_logo);
            }
            $file = request()->file('icon_logo');
            $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
            $filename = $organization->code . '/iconlogos' . '/' . $basicName;
            $path = $filename;
            storeSftpFile($path, $file);
            $organization->icon_logo = $path;
        }

        $organization->platforms()->detach();
        foreach ($request->platforms as $platform) {
            $organization->platforms()->attach([$platform]);
        }

        return redirect()
            ->route('deep.organizations.index')
            ->withSuccess('Organization updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $organization = Organization::findOrFail($id);
        $this->authorize('delete', $organization);

        $organization->delete();

        return redirect()
            ->route('deep.organizations.index')
            ->withSuccess('Organization deleted successfully!');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        Organization::whereIn('id', $bulkids)->delete();

        return redirect()->route('deep.organizations.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function retrieve($uuid)
    {
        $organization = Organization::whereUuid($uuid)->firstOrFail();
        if ($organization->logo) {
            $pathToFile = config('solarflow.primecc_url') . '/storage/' . $organization->logo;

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    public function retrieveIcon($uuid)
    {
        $organization = Organization::whereUuid($uuid)->firstOrFail();
        if ($organization->icon_logo) {
            $pathToFile = config('solarflow.primecc_url') . '/storage/' . $organization->icon_logo;

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }
}
