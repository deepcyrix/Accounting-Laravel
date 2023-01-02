<?php

namespace App\Http\Controllers\Portal;

use App\Models\Organization;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Company'],
            ['name' => $organization->name],
        ];

        return view('portal.company.index', compact('breadcrumbs', 'organization'));
    }

    public function retrieve($uuid)
    {
        $org = Organization::whereUuid($uuid)->firstOrFail();
        if ($org->logo != null) {
            $pathToFile = storage_path('app/logos/' . $org->logo);

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/images/branding/fw-logo-rsz.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    public function retrieveIcon($uuid)
    {
        $org = Organization::whereUuid($uuid)->firstOrFail();
        if ($org->icon != null) {
            $pathToFile = storage_path('app/logos/' . $org->icon);

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/images/branding/fw-logo-icon-resize.png';

            return response()->download($pathToFile, null, [], null);
        }
    }
}
