<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Organization;
use App\Exports\Core\ApprovedEntries\ApprovedEntriesExport;
use App\Exports\Core\ReviewedEntries\ReviewedEntriesExport;
use App\Jobs\ProcessExport;
use Illuminate\Http\Request;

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

    /**
     * Export approved entries using background job
     */
    public function exportApprovedEntries(Request $request)
    {
        $this->authorize('view-any', Organization::class);

        $request->validate([
            'file_name' => 'required|string|max:255',
        ]);

        $organization = auser()->organization;
        $user = auser();
        $tableType = 'organization_based';

        // Get filter values from the request
        $selectedModule = $request->input('selected_module');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Dispatch job for background processing
        ProcessExport::dispatch(
            new ApprovedEntriesExport($organization->id, $tableType, $selectedModule, $startDate, $endDate),
            $request->file_name,
            $user,
            'local_public'
        )
        ->onConnection('redis')
        ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()->route('portal.organization.approved-entries')
            ->with('info', 'Your export has been initiated and will be processed in the background.');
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

    /**
     * Export reviewed entries using background job
     */
    public function exportReviewedEntries(Request $request)
    {
        $this->authorize('view-any', Organization::class);

        $request->validate([
            'file_name' => 'required|string|max:255',
        ]);

        $organization = auser()->organization;
        $user = auser();
        $tableType = 'organization_based';

        // Get filter values from the request
        $selectedModule = $request->input('selected_module');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Dispatch job for background processing
        ProcessExport::dispatch(
            new ReviewedEntriesExport($organization->id, $tableType, $selectedModule, $startDate, $endDate),
            $request->file_name,
            $user,
            'local_public'
        )
        ->onConnection('redis')
        ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()->route('portal.organization.reviewed-entries')
            ->with('info', 'Your export has been initiated and will be processed in the background.');
    }
}
