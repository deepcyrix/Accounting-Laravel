<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Str;

class OrganizationController extends Controller
{
    public function index()
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        return view('portal.organization.index', compact('breadcrumbs', 'organization'));
    }

    public function refresh()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('portal.organization.index')
            ->withSuccess('Permissions successfully refreshed!');
    }

    public function activate($cipher)
    {
        $organization = Organization::whereCode(vaultout($cipher))->first();
        setPermissionsTeamId($organization->id);
        $user = auser();
        $user->active_organization_id = $organization->id;
        $user->save();

        return redirect()->route('portal.organization.index')
            ->withSuccess('Successfully switch active organization to ' . $organization->name);
    }

    public function retrieve($uuid)
    {
        $org = Organization::whereUuid($uuid)->firstOrFail();
        if ($org->logo) {
            // return directAwsFile($org->logo);
            $pathToFile = config('solarflow.primecc_url') . '/storage/' . $org->logo;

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
            $pathToFile = config('solarflow.primecc_url') . '/storage/' . $org->icon_logo;

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }
}
