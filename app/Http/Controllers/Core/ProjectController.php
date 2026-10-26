<?php

namespace App\Http\Controllers\Core;

use App\Helpers\CollectionHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Deep\ProjectStoreRequest;
use App\Http\Requests\Deep\ProjectUpdateRequest;
use App\Http\Requests\Masterlist\ProjectProfileRequest;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\MediaFile;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ProjectController extends Controller
{

    public function index(Request $request)
    {
        // $this->authorize('view-any', Project::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['name' => 'Projects']
        ];

        //$customerIds = $organization->customers->pluck('id');
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $dataQuality = $request->get('data_quality', '');
        $vendorId = $request->get('vendor_id', '');
        $customerId = $request->get('customer_id', '');
        $attachments = array_values(array_filter((array) $request->get('attachments', [])));

        // Details for the duplicate warning icons shown on the duplicates view.
        $dupDetails = $dataQuality == 'duplicates' ? Project::duplicateDetails() : [];

        $collectionProjects = Project::organizationWide()
            ->with(['customer', 'invoices', 'files'])
            ->sortable()
            ->search($search)
            ->when($status, function($query, $status){
                if (in_array($status, ['actives', 'active'], true)) {
                    $query->where('is_active', true);
                }
                else if ($status == 'deactivated') {
                    $query->where('is_active', false);
                }
                else if ($status == 'missing_files') {
                    // Matches the "Missing Contract Files" stat card.
                    $query->where('is_active', true);
                    $query->where(function($query){
                        $query->where('amount', '>', 0);
                        $query->whereDoesntHave('files');
                    });
                }
            })
            ->when($dataQuality == 'missing_files', function($query){
                $query->where('amount', '>', 0);
                $query->whereDoesntHave('files');
            })
            ->when($dataQuality == 'duplicates', function($query) use ($dupDetails){
                $query->whereIn('id', array_keys($dupDetails));
            })
            ->when($vendorId, function($query, $vendorId){
                $query->whereHas('vendors', function($query) use ($vendorId){
                    $query->where('vendors.id', $vendorId);
                });
            })
            ->when($customerId, function($query, $customerId){
                $query->where(function($query) use ($customerId){
                    $query->where('customer_id', $customerId)
                        ->orWhereHas('customers', function($query) use ($customerId){
                            $query->where('customers.id', $customerId);
                        });
                });
            })
            ->when($attachments, function($query) use ($attachments){
                // Each selection is a "has this document" condition; selecting
                // several keeps projects that have any one of them.
                $invoiceCategories = [
                    'progress_billing_invoice' => 'progress-billing',
                    'sales_invoice' => 'sales',
                    'service_billing' => 'service',
                ];

                $relations = [
                    'acknowledgement_receipt' => 'acknowledgementReceipts',
                    'payment_request' => 'paymentRequests',
                    'project_cash_advance' => 'projectCashAdvances',
                    'budget_allocation' => 'budgetAllocations',
                ];

                $query->where(function($query) use ($attachments, $invoiceCategories, $relations){
                    foreach ($attachments as $attachment) {
                        if (isset($invoiceCategories[$attachment])) {
                            $query->orWhereHas('invoices', function($query) use ($invoiceCategories, $attachment){
                                $query->where('category', $invoiceCategories[$attachment]);
                            });
                        } elseif (isset($relations[$attachment])) {
                            $query->orWhereHas($relations[$attachment]);
                        }
                    }
                });
            })
            ->get()
            ->sortByDesc(function($project) {
                // Ensures the data ending with 00000 is first
                return Str::endsWith($project->code, '00000') ? 1 : 0;
            });
            // ->paginate(50);
        //Converts the Collection into paginated
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 50; // Items per page
        $projects = new LengthAwarePaginator(
            $collectionProjects->forPage($currentPage, $perPage), // Get items for current page
            $collectionProjects->count(), // Total items
            $perPage, // Items per page
            $currentPage, // Current page
            ['path' => LengthAwarePaginator::resolveCurrentPath()] // Pagination path
        );

        setPermissionsTeamId($organization->id);
        if ($request->ajax()) {
            return view('portal.organization.master-lists.projects.table', compact('projects', 'dupDetails'));
        }

        // Options for the filter panel: every vendor and customer of the organization.
        $vendorOptions = Vendor::organizationWide()
            ->orderBy('company_name')
            ->orderBy('first_name')
            ->get(['id', 'code', 'company_name', 'first_name', 'middle_name', 'last_name'])
            ->mapWithKeys(function ($vendor) {
                return [$vendor->id => $vendor->entry ?: $vendor->code];
            });

        $customerOptions = Customer::organizationWide()
            ->orderBy('company_name')
            ->orderBy('first_name')
            ->get(['id', 'code', 'company_name', 'first_name', 'middle_name', 'last_name'])
            ->mapWithKeys(function ($customer) {
                return [$customer->id => $customer->entry ?: $customer->code];
            });

        return view(
            'portal.organization.master-lists.projects.index',
            compact(
                'breadcrumbs',
                'organization',
                'projects',
                'vendorOptions',
                'customerOptions',
                'dupDetails'
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProjectStoreRequest $request)
    {
        $project = new Project();
        $project->name = $request->name;
        $project->organization_id = $request->organization_id;
        $project->start = $request->start;
        $project->due = $request->due;
        $project->amount = $request->amount ?? 0;
        $project->remarks = $request->remarks;
        $project->save();
        $project->organization_id = $request->organization_id;
        $project->save();

        return redirect()->route('core.projects.index')->with('success', 'Successfully Created Project');
    }

    public function quickCreate(Request $request)
    {
        $this->authorize('create', Project::class);
        $request->validate([
            'name' => 'required|string',
            'has_progress_billing' => 'required|boolean',
            'remarks' => 'nullable|string',
        ]);

        $project = Project::create([
            'name' => $request->name,
            'has_progress_billing' => $request->has_progress_billing,
            'remarks' => $request->remarks,
        ]);
        $project->vendors()->attach($request->vendors);
        return redirect()
            ->route('portal.projects.index')
            ->withSuccess("Project $request->name has been added.");
    }

    public function quickUpdate(Request $request, $cipher)
    {
        $request->validate([
            'name' => 'required|string',
            'has_progress_billing' => 'required|boolean',
            'remarks' => 'nullable|string',
        ]);

        $project = Project::whereCode(decrypt($cipher))->firstOrFail();
        $original = $project->getOriginal(); // For Activity log old property
        $this->authorize('update', $project, Project::class);
        if ($project) {
            $project->name = $request->name;
            $project->has_progress_billing = $request->has_progress_billing;
            $project->remarks = $request->remarks;
            $project->save();

            return redirect()
                ->route('portal.projects.index')
                ->withSuccess("Project $request->name has been updated.");
        } else {
            return redirect()
                ->route('portal.projects.index')
                ->withDanger("Project $request->name has not been updated.");
        }
    }

    public function update(ProjectProfileRequest $request, $cipher)
    {
        $project = Project::whereCode(decrypt($cipher))->firstOrFail();
        $original = $project->getOriginal(); // For Activity log old property
        if ($request->source == 'info') {
            $project->name = $request->name;
            $project->status = $request->status;
            $project->lead = $request->lead;
            $project->location = $request->location;
            $project->description = $request->description;
            $project->category = $request->categories ? implode(', ', $request->categories) : null;
        } else {
            // All about Customer
            $project->customers()->detach($project->customer?->id);
            $project->customer_id = $request->customer_id;
            attachCustomerToProject(project: $project, customerId: $request->customer_id, isProgressBilling: true);

            $project->exvat = $request->exvat ?? 0;
            $project->vat = $request->vat ?? 0;
            $project->amount = floatval($request->exvat ?? 0) + floatval($request->vat ?? 0);
            $project->start_date = $request->start_date;
            $project->completion_date = $request->completion_date;
            $project->contract_date = $request->contract_date;
            $project->amended_date = $request->amended_date;
            $project->tax_type = $request->tax_type;
            $project->sig_client = $request->sig_client;
            if ($request->sig_contractors) {
                $project->sig_contractors = implode(', ', $request->sig_contractors);
            }
        }
        $project->save();
        return redirect()
            ->route('portal.projects.show', $cipher)
            ->withSuccess("Project $request->source has been uploaded.");
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);
        $this->uploadForm($cipher);

        return redirect()
            ->route('portal.projects.show', $cipher)
            ->withSuccess('Project Contract file has been uploaded.');
    }

    protected function uploadForm($cipher, $isForm = true, $remarks = null)
    {
        $project = Project::whereCode(decrypt($cipher))->firstOrFail();
        if ($project) {
            $uuid = Str::uuid();
            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');

                $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                $filename = obfuscate($project->organization->code).'/project-contracts/sf/'.$basicName;
                $path = $filename;
                storeSftpFile($path, $file);

                $media = new MediaFile([
                    'name' => $basicName,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => $isForm ? 'ff' : 'sf',
                    'remarks' => $remarks,
                    'creator_id' => auser()->id,
                ]);
                $project->attachments()->save($media);
            }
            tracelog($project, 'uploaded with form file');
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $project = Project::where('code', $decipher)
            ->with([
                'invoices',
                'vendors',
                'customers',
            ])
            ->firstOrFail();
        $this->authorize('view', $project, Project::class);

        $customers = Customer::select('id', 'code', 'first_name', 'last_name', 'company_name')
            ->organizationWide()
            ->get();
        $customers = collect([]);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['link' => route('portal.projects.index'), 'name' => 'Projects'],
            ['name' => $project->name],
        ];

        $activities = Activity::where('subject_type', Project::class)
                ->where('subject_id', $project->id)
                ->orderBy('created_at', 'desc')
                ->get();


        return view('portal.organization.master-lists.projects.show', compact(
            'breadcrumbs',
            'organization',
            'cipher',
            'project',
            'customers',
            'activities'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $project = Project::findOrFail($id);

        return response()->json($project);
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $this->authorize('delete', $project, Project::class);
        $project->delete();

        return redirect()->route('portal.projects.index')->with('success', 'Successfully Deleted Project');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', Project::class);
        $bulkids = explode(',', $request->bulkids);
        $projects = Project::find($bulkids);

        foreach ($projects as $project) {
            $project->delete();
        }

        return redirect()->route('portal.projects.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function archives(Request $request)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => "{$organization->name}"],
            ['link' => route('portal.projects.index'), 'name' => 'Projects'],
            ['name' => "Project Archives for $organization->name"],
        ];

        $search = $request->get('search', '');

        $collectionProjects = Project::organizationWide()
            ->onlyTrashed()
            ->with(['customer', 'invoices', 'files'])
            ->sortable()
            ->search($search)
            ->orderBy('deleted_at', 'desc')
            ->get()
            ->sortByDesc(function($project) {
                // Ensures the data ending with 00000 is first
                return Str::endsWith($project->code, '00000') ? 1 : 0;
            });

        $projects = CollectionHelper::paginate($collectionProjects, 50);

        return view(
            'portal.organization.master-lists.projects.archives',
            compact(
                'breadcrumbs',
                'organization',
                'projects'
            )
        );
    }

    public function restore(Request $request, $cipher)
    {
        $project = Project::organizationWide()->withTrashed()->findOrFail(decrypt($cipher));

        $project->restore();

        return redirect()
            ->route('portal.projects.archives')
            ->withSuccess("Project entry has been restored successfully!");
    }

    public function forceDelete(Request $request, $cipher)
    {
        $project = Project::organizationWide()->withTrashed()->findOrFail(decrypt($cipher));

        $project->forceDelete();

        return redirect()
            ->route('portal.projects.archives')
            ->withSuccess("Project entry has been deleted successfully!");
        
    }

    public function deactivate(Request $request, $cipher)
    {
        $entity = Project::findOrFail(decrypt($cipher));
        $this->authorize('delete', $entity, Project::class);
        if ($entity->is_active) {
            $entity->is_active = 0;
        }
        $entity->save();
        activity()
            ->performedOn($entity)
            ->useLog($entity->getTable())
            ->causedBy(auser())
            ->event('deactivated')
            ->log("deactivated project");

        return redirect()
            ->route('portal.projects.index')
            ->withSuccess("Successfully deactivated Project");
    }

    public function activate(Request $request, $cipher)
    {
        $entity = Project::findOrFail(decrypt($cipher));
        $this->authorize('delete', $entity, Project::class);
        if (! $entity->is_active) {
            $entity->is_active = 1;
        }
        $entity->save();
        activity()
            ->performedOn($entity)
            ->useLog($entity->getTable())
            ->causedBy(auser())
            ->event('activated')
            ->log("activated project");

        return redirect()
            ->route('portal.projects.index')
            ->withSuccess("Successfully activated Project");
    }

    public function ajaxStore(ProjectStoreRequest $request)
    {
        $project = new Project();
        $project->name = $request->name;
        $project->organization_id = auser()->active_organization_id;
        // $project->start = $request->start;
        // $project->due = $request->due;
        $project->amount = $request->amount ?? 0;
        $project->remarks = $request->remarks;
        $project->customer_id = $request->customer_id;
        // $project->vendor_id = $request->vendor_id;
        $project->save();
        $project->vendors()->attach($request->vendors);

        return response()->json([
            'message' => 'Successfully Created Project',
            'project' => $project,
        ]);
    }

    public function ajaxUpdate(ProjectUpdateRequest $request)
    {
        $project = Project::findOrFail($request->project_id);
        $project->name = $request->name;
        $project->organization_id = auser()->active_organization_id;
        $project->customer_id = $request->customer_id;
        // $project->vendor_id = $request->vendor_id;
        // $project->start = $request->start;
        // $project->due = $request->due;
        $project->amount = $request->amount ?? 0;
        $project->remarks = $request->remarks;
        $project->save();
        $project->vendors()->attach($request->vendors);

        return response()->json([
            'message' => 'Project updated successfully',
            'project' => $project,
        ]);
    }

    public function createDefaultProject(Request $request)
    {
        $this->authorize('create', Project::class);

        $hasExistingCode = Project::organizationWide()
            ->where('code', 'LIKE', '%00000')
            ->exists();

        if ($hasExistingCode) {
            return redirect()
                ->route('portal.projects.index')
                ->withErrors("Cannot create a new internal project. An internal project is already exists.");
        }

        $project = new Project();
        $project->name = auser()->organization->name;
        $project->remarks = "For internal transaction purposes";
        $project->status = "in-progress";
        $project->organization_id = auser() ? auser()->active_organization_id : 1;

        //Code generation
        $baseCode = "PRJ".date('ymd');
        $code = $baseCode.generateShortUUID().str_pad(0, 5, '0', STR_PAD_LEFT);
        $project->code = $code;

        $project->saveQuietly();

        return redirect()
            ->route('portal.projects.index')
            ->withSuccess("Project has been added.");
    }
}
