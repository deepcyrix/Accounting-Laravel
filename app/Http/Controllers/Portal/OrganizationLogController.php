<?php

namespace App\Http\Controllers\Portal;

use App\Models\Activity;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
            ->get();
        return view('portal.organization.activities', compact('breadcrumbs', 'organization', 'activities'));
    }
}
