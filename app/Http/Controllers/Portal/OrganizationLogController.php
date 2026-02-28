<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Organization;

class OrganizationLogController extends Controller
{
    public function index()
    {
        $this->authorize('view-any', Organization::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $activities = Activity::organizationWide()
            ->latest()
            ->paginate();

        return view('portal.organization.activities', compact('breadcrumbs', 'organization', 'activities'));
    }

    public function approvedEntries()
    {
        $this->authorize('view-any', Organization::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
            ['name' => 'Approved Entries']
        ];

        return view('portal.organization.approved-entries.index', compact(
            'breadcrumbs',
            'organization'
        ));
    }

    public function reviewedEntries()
    {
        $this->authorize('view-any', Organization::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
            ['name' => 'Reviewed Entries']
        ];

        return view('portal.organization.reviewed-entries.index', compact(
            'breadcrumbs',
            'organization'
        ));
    }
}
