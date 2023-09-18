<?php

namespace App\Http\Controllers\Deep;

use App\Http\Controllers\Controller;
use App\Models\Organization;

class CompanyController extends Controller
{
    public function index()
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => "/", 'name'=>"Home"],
            ['name' => 'Company'],
            ['name' => $organization->name],
        ];

        return view('deep.company.index', compact('breadcrumbs', 'organization'));
    }

    public function refresh()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('deep.company')
            ->withSuccess('Permissions successfully refreshed!');
    }

    public function activate($cipher)
    {
        $organization = Organization::whereCode(vaultout($cipher))->first();
        setPermissionsTeamId($organization->id);
        $user = auser();
        $user->active_organization_id = $organization->id;
        $user->save();

        return redirect()->route('deep.company')
            ->withSuccess('Successfully switch active organization to ' . $organization->name);
    }

    public function retrieve($uuid)
    {
        $organization = Organization::whereUuid($uuid)->firstOrFail();
        if ($organization->logo) {
            // return directAwsFile($organization->logo);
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
            // return directAwsFile($organization->icon_logo);
            $pathToFile = config('solarflow.primecc_url') . '/storage/' . $organization->icon_logo;

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }
}
