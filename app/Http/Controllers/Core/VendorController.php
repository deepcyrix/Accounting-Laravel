<?php

namespace App\Http\Controllers\Core;

use App\Exports\Masterlist\VendorExport;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Imports\VendorImport;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessImport;
use App\Models\Activity;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends MasterlistController
{
    public function __construct()
    {
        $this->setModuleName('vendors');
    }

    public function index(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['name' => 'Vendors']
        ];

        $search = $request->get('search', '');

        // Start with base query
        $query = Vendor::organizationWide();

        // Apply search if present
        if (!empty($search)) {
            $query->search($search);
        }

        // Apply filter from widget clicks
        if ($request->has('status')) {
            switch($request->status) {
                case 'active':
                    $query->where('is_active', true);
                    break;
                case 'deactivated':
                    $query->where('is_active', false);
                    break;
                case 'corporate':
                    $query->where('is_active', true)
                        ->whereNotNull('company_name')
                        ->where('company_name', '!=', '');
                    break;
                case 'individual':
                    $query->where('is_active', true)
                        ->where(function($q) {
                            $q->whereNull('company_name')
                                ->orWhere('company_name', '');
                        });
                    break;
                case 'missing_files':
                    $query->where('is_active', true)
                        ->whereDoesntHave('vendorFiles');
                    break;
            }
        }

        // Apply sorting and pagination
        $vendors = $query->sortable()
            ->orderBy('id','desc')
            ->search($search)
            ->paginate(50);

        setPermissionsTeamId($organization->id);

        if ($request->ajax()) {
            return view('portal.organization.master-lists.vendors.table', compact('vendors'));
        }

        return view(
            'portal.organization.master-lists.vendors.index',
            compact('breadcrumbs', 'organization', 'vendors')
        );
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);

        $vendor = Vendor::organizationWide()
            ->where('code', $decipher)
            ->firstOrFail();
        $this->authorize('view', $vendor, Vendor::class);

        $paymentRequests = $vendor->paymentRequests()->paginate(10);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['link' => route('portal.vendors.index'), 'name' => 'Vendors'],
            ['name' => $vendor->entry],
        ];

        $activities = Activity::where('subject_type', 'App\Models\Vendor')
                ->where('subject_id', $vendor->id)
                ->orderBy('created_at','desc')
                ->get();

        return view('portal.organization.master-lists.vendors.show', compact(
            'breadcrumbs',
            'organization',
            'cipher',
            'vendor',
            'paymentRequests',
            'activities'
        ));
    }

    public function archives(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => "{$organization->name}"],
            ['link' => route('portal.vendors.index'), 'name' => 'Vendors'],
            ['name' => "Vendor Archives for $organization->name"],
        ];

        $search = $request->get('search', '');

        $vendors = Vendor::organizationWide()
            ->sortable()
            ->onlyTrashed()
            ->search($search)
            ->orderBy('id','desc')
            ->paginate(50);

        if ($request->ajax()) {
            return view('portal.organization.master-lists.vendors.table', compact('vendors'));
        }

        return view(
            'portal.organization.master-lists.vendors.archives',
            compact(
                'breadcrumbs',
                'organization',
                'vendors'
            )
        );
    }

    public function restore(Request $request, $cipher)
    {
        $vendor = Vendor::organizationWide()->withTrashed()->findOrFail(decrypt($cipher));

        $vendor->restore();

        return redirect()
            ->route('portal.vendors.archives')
            ->withSuccess("Vendor entry has been restored successfully!");
    }

    public function forceDelete(Request $request, $cipher)
    {
        $vendor = Vendor::organizationWide()->withTrashed()->findOrFail(decrypt($cipher));

        $vendor->forceDelete();

        return redirect()
            ->route('portal.vendors.archives')
            ->withSuccess("Vendor entry has been deleted successfully!");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', Vendor::class);
        $bulkids = explode(',', $request->bulkids);
        $lists = Vendor::find($bulkids);
        foreach ($lists as $entry) {
            $entry->delete();
        }

        return redirect()
            // ->route($this->getReturnPath('index'))
            ->route('portal.vendors.index')
            ->withSuccess('Selected entries have been deleted!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'importfile' => 'required|file|mimes:xlsx,xls|max:30720', //30MB max size
        ]);

        if ($request->hasFile('importfile')) {
            $file = $request->file('importfile')->storePublicly('imports/temp', 'local_public');
            $organization = auser()->organization;
            $creator = auser()->id;

            ProcessImport::dispatch(new VendorImport($organization, $creator), $file, auth()->user(), 'local_public')
                ->onConnection('redis')
                ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_import');
        } else {
            return redirect()
                ->route('portal.vendors.index')
                ->withWarning('No Selected File');
        }

        return redirect()
            ->route('portal.vendors.index')
            ->withSuccess('Vendor data has been imported! Existing entries were updated!');
    }

    public function export(ExportRequest $request)
    {
        $organization = auser()->organization;

        ProcessExport::dispatch(new VendorExport($organization->id), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route('portal.vendors.index')
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
