<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Activity;

class OrganizationLogController extends Controller
{
    public function index()
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $activities = Activity::organizationWide()
            ->latest()
            ->paginate();

        return view('portal.organization.activities', compact('breadcrumbs', 'organization', 'activities'));
    }
}
