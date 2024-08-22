<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\MediaFile;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function quickCreate(Request $request)
    {
        $this->authorize('create', Project::class);
        $request->validate([
            'name' => 'required|string',
            'customer_id' => 'nullable|numeric|exists:customers,id',
            'vendors' => 'nullable|array|min:1',
            'remarks' => 'nullable|string',
        ]);

        $project = Project::create([
            'name' => $request->name,
            'customer_id' => $request->customer_id,
            // 'vendor_id' => $request->vendor_id,
            'remarks' => $request->remarks,
        ]);
        $project->vendors()->attach($request->vendors);
        activity()
            ->performedOn($project)
            ->useLog($project->getTable())
            ->causedBy(auser())
            ->event('created')
            ->log("created project");

        return redirect()
            ->route('portal.master-lists.projects')
            ->withSuccess("Project $request->name has been added.");
    }

    public function quickUpdate(Request $request, $cipher)
    {
        $request->validate([
            'name' => 'required|string',
            'customer_id' => 'nullable|numeric|exists:customers,id',
            'vendors' => 'nullable|array|min:1',
            'remarks' => 'nullable|string',
        ]);

        $project = Project::whereCode(decrypt($cipher))->firstOrFail();
        $original = $project->getOriginal(); // For Activity log old property
        $this->authorize('update', $project, Project::class);
        if ($project) {
            $project->vendors()->detach();
            $project->name = $request->name;
            $project->customer_id = $request->customer_id;
            // $project->vendor_id = $request->vendor_id;
            $project->remarks = $request->remarks;
            $project->save();
            $project->vendors()->attach($request->vendors);
            // Activity Log
            $changes = collect($project->getChanges())
                ->except([
                    'created_at', 
                    'updated_at',
                    // Add Columns not to be recorded
                ]);
            // dd($addedVendors,$initialVendors, $updatedVendors,$request->vendors);
            if ($changes->isNotEmpty() || !empty($addedVendors)) {
                activity()
                    ->performedOn($project)
                    ->useLog($project->getTable())
                    ->causedBy(auser())
                    ->withProperties([
                        'organization_id' => $project->organization->id,
                        'old' => collect($original)->only(array_keys($changes->toArray())), // Capture old values for changed attributes
                        'new' => $changes, // Get only the changed attributes
                    ])
                    ->event('updated')
                    ->log("updated project information");
            }

            return redirect()
                ->route('portal.master-lists.projects')
                ->withSuccess("Project $request->name has been updated.");
        } else {
            return redirect()
                ->route('portal.master-lists.projects')
                ->withDanger("Project $request->name has not been updated.");
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $project = Project::where('code', $decipher)->with('invoices')->first();
        $this->authorize('view', $project, Project::class);
        $invoices = $project->invoices()?->categoryWide('progress-billing')->paginate(10);
        $invoicesx = $project->invoices()?->categoryWide('progress-billing')->get();
        if ($invoices) {
            $invoices->setCollection($invoices->groupBy('project'));
        }

        $totalPaidEx = 0;
        $totalPaidVat = 0;
        foreach ($invoicesx as $invoice) {
            if ($invoice->vat != 0) {
                $amount = $invoice->histories?->sum('amount');
                $result = $amount * (12 / 112);
            } else {
                $result = $invoice->vat;
            }
            $totalPaidVat += $result;

            if ($invoice->vat != 0) {
                $amount = $invoice->histories?->sum('amount');
                $vat = $amount * (12 / 112);
                $result = $amount - $vat;
            } else {
                $result = $invoice->ptd;
            }
            $totalPaidEx += $result;
        }

        $customers = Customer::organizationWide()->get();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Master List'],
            ['name' => $organization->name],
            ['link' => route('portal.master-lists.projects'), 'name' => 'Projects'],
            ['name' => $project->name],
        ];

        //Preloaded for Billing and Payment
        $termDrafts = collect([]);
        $terms = $project->terms->filter(function($term) {
            return $term->invoice()->exists();
        });
        foreach ($terms as $term) {
            $invoice = $term->invoice;
            $status = $invoice?->currentStatus()->name;
            $record = [
                'invoice' => $invoice,
                'term' => $term,
                'status' => $status,
            ];
            $termDrafts->push($record);
        }

        $activities = Activity::where('subject_type', 'App\Models\Project')
                ->where('subject_id', $project->id)
                ->get();

        $allInvoices = $project
            ->invoices()
            ?->where('category', '!=', 'progress-billing')
            ->orderBy('code', 'desc')
            ->paginate(10);

        if ($request->ajax()) {
            return view('portal.organization.master-lists.projects.table-invoice-show', compact(
                'allInvoices',
            ));
        }

        return view('portal.organization.master-lists.projects.show', compact(
            'breadcrumbs',
            'organization',
            'cipher',
            'project',
            'invoices',
            'customers',
            'termDrafts',
            'allInvoices',
            'invoicesx',
            'totalPaidVat',
            'totalPaidEx',
            'activities'
        ));
    }

    public function update(Request $request, $cipher)
    {
        $request->validate([
            'source' => 'required|string|in:info,contract',
            'name' => 'required_if:source,info|string',
            'status' => 'nullable|string|in:not-started,in-progress,on-hold,completed,cancelled',
            'lead' => 'nullable|string',
            'location' => 'nullable|string',
            'description' => 'nullable|string',
            'categories' => 'nullable|array|min:1',
            'customer_id' => 'required_if:source,contract|numeric|exists:customers,id',
            // 'amount' => 'required_if:source,contract|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'exvat' => 'nullable|numeric',
            'vat' => 'nullable|numeric',
            'start_date' => 'nullable|date',
            'completion_date' => 'nullable|date',
            'contract_date' => 'nullable|date',
            'amended_date' => 'nullable|date',
            'tax_type' => 'nullable|string|in:non-vat,vat,vatz,vatx',
            'sig_client' => 'nullable|string',
            'sig_contractors' => 'nullable|array|min:1',
        ]);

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
            $project->customer_id = $request->customer_id;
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
        // Activity Log
        $changes = collect($project->getChanges())
            ->except([
                'created_at', 
                'updated_at',
                // Add Columns not to be recorded
            ]);
        if ($changes->isNotEmpty()) {
            activity()
                ->performedOn($project)
                ->useLog($project->getTable())
                ->causedBy(auser())
                ->withProperties([
                    'organization_id' => $project->organization->id,
                    'old' => collect($original)->only(array_keys($changes->toArray())), // Capture old values for changed attributes
                    'new' => $changes, // Get only the changed attributes
                ])
                ->event('updated')
                ->log("updated project information");
        }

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

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $this->authorize('delete', $project, Project::class);
        $project->delete();
        activity()
            ->performedOn($project)
            ->useLog($project->getTable())
            ->causedBy(auser())
            ->event('deleted')
            ->log("deleted project");

        return redirect()->route('portal.master-lists.projects')->with('success', 'Successfully Deleted Project');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', Project::class);
        $bulkids = explode(',', $request->bulkids);
        $projects = Project::find($bulkids);

        foreach ($projects as $project) {
            $project->delete();
            activity()
                ->performedOn($project)
                ->useLog($project->getTable())
                ->causedBy(auser())
                ->event('deleted')
                ->log("deleted project");
        }

        return redirect()->route('portal.master-lists.projects')
            ->with('success', 'Selected entries have been deleted!');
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
            ->route('portal.master-lists.projects')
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
            ->route('portal.master-lists.projects')
            ->withSuccess("Successfully activated Project");
    }
}
