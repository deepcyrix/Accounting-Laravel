<?php

namespace App\Http\Controllers\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Portal\CaQuickStoreRequest;
use App\Http\Requests\Portal\CashAdvanceStoreRequest;
use App\Http\Requests\Portal\CashAdvanceUpdateRequest;
use App\Models\Activity;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
use App\Models\Project;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\Outflows\PaymentRequest;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Storage;

class BaseCashAdvanceController extends Controller
{
    protected $moduleClass;
    protected $subModuleClass;
    protected $moduleRequestClass;
    protected $kbModulePlural;
    protected $ucModulePlural;
    protected $ucModuleSingle;

    protected function setModuleName($kbModulePlural)
    {
        $subModuleMap = [
            'cash-advances' => Liquidation::class,
            'project-cash-advances' => ProjectLiquidation::class,
        ];

        $classPrefix = 'App\Models\Outflows\\';
        $requestClassPrefix = 'App\Http\Requests\Advances\\';
        $this->kbModulePlural = $kbModulePlural;
        $this->moduleClass = $classPrefix . kebabToPascal($this->kbModulePlural);
        $this->subModuleClass = $subModuleMap[$this->kbModulePlural];
        $this->moduleRequestClass = $requestClassPrefix .
            kebabToPascal($this->kbModulePlural) . 'StoreRequest';
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userSide = userSide();
        $moduleGroup = $isView ? "outflows.$this->kbModulePlural" : $this->kbModulePlural;

        return "$userSide.$moduleGroup.$redirect";
    }

    private function getOrganization()
    {
        return auser()->organization;
    }

    private function getCashAdvanceField()
    {
        return kebabToSnake($this->kbModulePlural) . '_id';
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => "/", 'name' => "Home"],
            ['name' => "Documents"],
            ['name' => "$this->ucModulePlural for $organization->name"],
        ];

        $search = $request->get('search', '');
        $advances = $this->moduleClass::organizationWide()
            ->sortable()
            ->search($search)
            ->latest();

        $advances = setSessionDateRangePaginate($request, 'advances', $advances, 'request_date');

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('advances'));
        }

        return view($this->getReturnPath('index', 1),
            compact('breadcrumbs', 'advances', 'search'));
    }

    public function create()
    {
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => "/", 'name' => "Home"],
            ['name' => "Documents"],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Create $this->ucModuleSingle Entry for $organization->name"],
        ];
        $signatories = DefaultSignatory::organizationWide()
            ->typeWide($this->kbModulePlural)
            ->get()->sortBy('level');
        $projects = null;
        if($this->kbModulePlural == 'project-cash-advances'){
            $projects = Project::all();
        }

        return view($this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'signatories', 'projects'));
    }

    public function quickCreate()
    {
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => "/", 'name' => "Home"],
            ['name' => "Documents"],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Create $this->ucModuleSingle Entry for $organization->name"],
        ];

        $projects = null;
        if($this->kbModulePlural == 'project-cash-advances'){
            $projects = Project::all();
        }

        $signatories = DefaultSignatory::organizationWide()
                ->typeWide($this->kbModulePlural)->get()->sortBy('level');

        return view($this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'signatories', 'projects'));
    }

    public function quickStore(CaQuickStoreRequest $request)
    {
        $this->authorize('create', $this->moduleClass);
        DB::beginTransaction();
        try {
            $organization = $this->getOrganization();
            $advanceEntry = new $this->moduleClass();
            $advanceEntry->organization_id = $organization->id;
            $advanceEntry->creator_id = auser()->id;
            $advanceEntry->request_date = $request->request_date;
            $advanceEntry->requestor = $request->requestor;
            $advanceEntry->status = $request->status;
            $advanceEntry->budget_amt = $request->budget_amt;
            $advanceEntry->purpose = $request->purpose;

            if($this->kbModulePlural == 'project-cash-advances') {
                if (is_numeric($request->project)) {
                    $project = Project::find($request->project);
                    if (!$project) {
                        return redirect()
                            ->route('portal.payment-requests.index')
                            ->withDanger("Invalid Project ID received");
                    }
                } else {
                    $project = Project::create([
                        'name' => $request->project,
                    ]);
                }
                $advanceEntry->project_id = $project->id;
            }
            $advanceEntry->save();
            createSignatories($advanceEntry, $request);

            if ($advanceEntry->status == 'draft') {
                $advanceEntry->drafted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, "drafted without breakdown");
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, "saved for printing without breakdown");
            }
            DB::commit();
            $status_msg = [
                'draft' => "$this->ucModuleSingle entry saved as draft!",
                'submitted' => "$this->ucModuleSingle entry saved for printing!",
            ];

            return redirect()
                ->route($this->getReturnPath('show'), vaultin($advanceEntry->code))
                ->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong. Please try again." . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate((new $this->moduleRequestClass())->rules());
        $this->authorize('create', $this->moduleClass);
        DB::beginTransaction();
        try {
            $organization = $this->getOrganization();
            $advanceEntry = new $this->moduleClass();
            $advanceEntry->organization_id = $organization->id;
            $advanceEntry->creator_id = auser()->id;
            $advanceEntry->request_date = $request->request_date;
            $advanceEntry->requestor = $request->requestor;
            $advanceEntry->status = $request->status;
            $advanceEntry->budget_amt = $request->budget_amt;
            $advanceEntry->purpose = $request->purpose;
            if($this->kbModulePlural == 'project-cash-advances') {
                if (is_numeric($request->project)) {
                    $project = Project::find($request->project);
                    if (!$project) {
                        return redirect()
                            ->route('portal.payment-requests.index')
                            ->withDanger("Invalid Project ID received");
                    }
                } else {
                    $project = Project::create([
                        'name' => $request->project,
                    ]);
                }
                $advanceEntry->project_id = $project->id;
            }
            $advanceEntry->save();
            createSignatories($advanceEntry, $request);

            $cashAdvanceField = $this->getCashAdvanceField();
            $count = count($request->lq_item_group);
            for ($i = 0; $i < $count; $i++) {
                $lq = new $this->subModuleClass();
                $lq->organization_id = $organization->id;
                $lq->$cashAdvanceField = $advanceEntry->id;
                $lq->budget_item = $request->lq_item_group[$i]['lq_budget_item'];
                $lq->budget_amt = $request->lq_item_group[$i]['lq_budget_amt'];
                $lq->purpose = $request->lq_item_group[$i]['lq_purpose'];
                $lq->save();
            }

            if ($advanceEntry->status == 'draft') {
                $advanceEntry->drafted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, "drafted");
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, "saved for printing");
            }
            DB::commit();
            $status_msg = [
                'draft' => "$this->ucModuleSingle entry saved as draft!",
                'submitted' => "$this->ucModuleSingle entry saved for printing!",
            ];

            return redirect()->route($this->getReturnPath('show'), vaultin($advanceEntry->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $advanceEntry = $this->moduleClass::organizationWide()
            ->where('code', vaultout($cipher))->first();
        $this->authorize('view', $advanceEntry, $this->moduleClass);

        if ($advanceEntry && $advanceEntry->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link' => "/", 'name' => "Home"],
                ['name' => "Documents"],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['name' =>   "$this->ucModuleSingle Entry details"],
            ];

            $steps = [
                ['status' => 'draft', 'date' => humanify($advanceEntry->drafted_date), 'display' => 'Draft'],
                ['status' => 'submitted', 'date' => humanify($advanceEntry->submitted_date), 'display' => 'For Printing'],
                ['status' => 'uploaded', 'date' => humanify($advanceEntry->uploaded_date), 'display' => 'Approved/Uploaded PDF'],
                ['status' => 'liquidated', 'date' => humanify($advanceEntry->liquidated_date), 'display' => 'With Liquidations'],
                ['status' => 'approved', 'date' => humanify($advanceEntry->approved_date), 'display' => 'Closed'],
            ];

            if ($advanceEntry->signatories->count() > 0) {
                $signatories = $advanceEntry->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->typeWide($this->kbModulePlural)->get()->sortBy('level');
            }
            $paymentRequests = PaymentRequest::organizationWide()->get();
            $activities = Activity::where('subject_type', $this->moduleClass)->where('subject_id', $advanceEntry->id)->get();

            return view($this->getReturnPath('show', 1),
                compact('breadcrumbs', 'activities', 'signatories', 'organization',
                'advanceEntry', 'paymentRequests', 'steps', 'cipher'));
        } else {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }
    }

    public function edit($cipher)
    {
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => "/", 'name' => "Home"],
            ['name' => "Documents"],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Edit $this->ucModuleSingle Entry for $organization->name"],
        ];

        $advanceEntry = $this->moduleClass::organizationWide()
            ->whereCode(vaultout($cipher))
            ->lockForUpdate()->first();
        $this->authorize('update', $advanceEntry, $this->moduleClass);

        $projects = null;
        if($this->kbModulePlural == 'project-cash-advances'){
            $projects = Project::all();
        }

        if ($advanceEntry && $advanceEntry->status == 'draft' && $advanceEntry->organization_id == auser()->active_organization_id) {
            return view($this->getReturnPath('edit', 1),
                compact('breadcrumbs', 'organization', 'advanceEntry', 'cipher', 'projects'));
        } else {
            return redirect()
                ->back()
                ->withDanger("Invalid action..");
        }
    }

    public function update(Request $request, $cipher)
    {
        $request->validate((new $this->moduleRequestClass())->rules());
        DB::beginTransaction();
        try {
            $organization = $this->getOrganization();
            $advanceEntry = $this->moduleClass::organizationWide()
                ->whereCode(vaultout($cipher))->first();
            $this->authorize('update', $advanceEntry, $this->moduleClass);
            $advanceEntry->request_date = $request->request_date;
            $advanceEntry->requestor = $request->requestor;
            $advanceEntry->status = $request->status;
            $advanceEntry->budget_amt = $request->budget_amt;
            $advanceEntry->purpose = $request->purpose;
            $advanceEntry->approved_by = $request->approved_by;
            $advanceEntry->released_by = $request->released_by;
            $advanceEntry->validated_by = $request->validated_by;
            $advanceEntry->liquidated_by = $request->liquidated_by;
            if($this->kbModulePlural == 'project-cash-advances') {
                if (is_numeric($request->project)) {
                    $project = Project::find($request->project);
                    if (!$project) {
                        return redirect()
                            ->route('portal.payment-requests.index')
                            ->withDanger("Invalid Project ID received");
                    }
                } else {
                    $project = Project::create([
                        'name' => $request->project,
                    ]);
                }
                $advanceEntry->project_id = $project->id;
            }
            $advanceEntry->save();

            $cashAdvanceField = $this->getCashAdvanceField();
            $this->subModuleClass::where($cashAdvanceField, $advanceEntry->id)->delete();
            if ($request->lq_item_group) {
                $count = count($request->lq_item_group);
                for ($i = 0; $i < $count; $i++) {
                    $lq = new $this->subModuleClass();
                    $lq->organization_id = $organization->id;
                    $lq->$cashAdvanceField = $advanceEntry->id;
                    $lq->budget_item = $request->lq_item_group[$i]['lq_budget_item'];
                    $lq->budget_amt = $request->lq_item_group[$i]['lq_budget_amt'];
                    $lq->purpose = $request->lq_item_group[$i]['lq_purpose'];
                    $lq->save();
                }
            }

            if ($advanceEntry->status == 'draft') {
                $advanceEntry->drafted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, "drafted");
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, "submitted");
            }
            DB::commit();

            $status_msg = [
                'draft' => "$this->ucModuleSingle entry saved as draft!",
                'submitted' => "$this->ucModuleSingle entry submitted for approval!",
            ];

            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong. Please try again." . $e->getMessage());
        }
    }

    public function submit($cipher)
    {
        $advanceEntry = $this->moduleClass::whereCode(vaultout($cipher))->firstOrFail();
        if ($advanceEntry && $advanceEntry->creator_id == auser()->id) {
            $advanceEntry->status = 'submitted';
            $advanceEntry->submitted_date = date('Y-m-d H:i:s');
            $advanceEntry->save();
            tracelog($advanceEntry, "submitted");
            Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
        }

        return redirect()
            ->route($this->getReturnPath('show'), vaultin($advanceEntry->code))
            ->withSuccess("$this->ucModuleSingle Entry has been submitted for printing.");
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        DB::beginTransaction();
        try {
            $advanceEntry = $this->moduleClass::whereCode(vaultout($cipher))->firstOrFail();
            if ($advanceEntry && $advanceEntry->creator_id == auser()->id) {
                $advanceEntry->status = 'uploaded';
                $advanceEntry->uploaded_date = date('Y-m-d H:i:s');

                $uuid = Str::uuid();
                if (request()->hasFile('entity_upload_file')) {
                    $caff = $advanceEntry->attachments()->whereType('ff')->first();
                    if ($caff && Storage::disk('attachments')->exists($caff->attachment)) {
                        Storage::disk('attachments')->delete($caff->attachment);
                    }
                    $file = request()->file('entity_upload_file');
                    $filename = $advanceEntry->organization->code . "/$this->kbModulePlural/ff/" . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'ff',
                        'creator_id' => auser()->id,
                    ]);
                    $advanceEntry->attachments()->save($media);
                }
                $advanceEntry->save();
                DB::commit();
                tracelog($advanceEntry, "uploaded");
                Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
            }

            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withSuccess("$this->ucModuleSingle form file has been uploaded.");
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong. Please try again." . $e->getMessage());
        }
    }

    public function liquidize($cipher)
    {
        $organization = $this->getOrganization();
        $advanceEntry = $this->moduleClass::whereCode(vaultout($cipher))->firstOrFail();

        if ($advanceEntry && $advanceEntry->organization_id == auser()->active_organization_id) {
            if ($advanceEntry->status != 'uploaded') {
                return redirect()
                    ->route($this->getReturnPath('index'))
                    ->withDanger("Invalid $this->ucModuleSingle access..");
            }
            $breadcrumbs = [
                ['link' => "/", 'name' => "Home"],
                ['name' => "Documents"],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['link' => route($this->getReturnPath('show'), $cipher), 'name' => "$this->ucModuleSingle Details"],
                ['name' => "Attach Liquidation Form for $advanceEntry->code"],
            ];

            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $advanceEntry->id)->get();

            return view($this->getReturnPath('liquidize', 1), compact(
                'breadcrumbs',
                'activities',
                'organization',
                'advanceEntry'
            ));
        } else {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }
    }

    public function approve($cipher)
    {
        $advanceEntry = $this->moduleClass::whereCode(vaultout($cipher))->firstOrFail();
        if ($advanceEntry && $advanceEntry->creator_id == auser()->id) {
            $advanceEntry->status = 'approved';
            $advanceEntry->approved_date = date('Y-m-d H:i:s');
            $advanceEntry->save();
            tracelog($advanceEntry, "locked and closed for modification");
            Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle Entry has been locked and closed for modification.");
    }

    public function destroy($id)
    {
        $advanceEntry = $this->moduleClass::organizationWide()
            ->where('id', $id)->first();
        $this->authorize('delete', $advanceEntry, $this->moduleClass);

        foreach ($advanceEntry->liquidations() as $lq) {
            $lq->delete();
            tracelog($advanceEntry, "deleted");
        }
        $advanceEntry->delete();

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $advances = $this->moduleClass::find($bulkids);
        foreach ($advances as $advanceEntry) {
            if ($advanceEntry->liquidations) {
                $advanceEntry->liquidations()->delete();
            }
            $advanceEntry->delete();
            tracelog($advanceEntry, "deleted");
        }

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("Selected entries have been deleted!");
    }

    public function retrieve($uuid)
    {
        $advanceEntry = $this->moduleClass::whereUuid($uuid)->firstOrFail();
        if ($advanceEntry->attachment != null) {
            $pathToFile = storage_path('app/' . $advanceEntry->attachment);

            return response()->file($pathToFile, [
                'Content-Type' => 'application/pdf',
            ]);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/fw-logo-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link'=>"/", 'name' => "Home"],
            ['name' => "Documents"],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "$this->ucModuleSingle Archives for $organization->name"],
        ];
        $search = $request->get('search', '');

        $advances = $this->moduleClass::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('advances'));
        }

        return view($this->getReturnPath('archives', 1),
            compact('breadcrumbs', 'advances'));
    }

    public function forceDelete($id)
    {
        $advanceEntry = $this->moduleClass::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('force-delete', $advanceEntry, $this->moduleClass);
        foreach ($advanceEntry->liquidations() as $lq) {
            $lq->withTrashed()->forceDelete();
        }
        $advanceEntry->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Project $this->ucModuleSingle entry deleted!');
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('force-delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $advances = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($advances as $lq) {
            $lq->liquidations()->forceDelete();
            $lq->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("Selected entries have been deleted!");
    }

    public function restore($id)
    {
        $cv = $this->moduleClass::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $cv, $this->moduleClass);
        if ($cv->hasExistingRelatedToPaymentRequest()) {
            return redirect()
                ->route($this->getReturnPath('archives'))
                ->withWarning("$this->ucModuleSingle entry cannot be restored!");
        }
        $cv->restore();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry has been restored successfully!");
    }

    public function batchRestore(BulkActionsRequest $request)
    {
        $this->authorize('restore-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $advances = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($advances as $lq) {
            if ($lq->hasExistingRelatedToPaymentRequest()) {
                return redirect()
                    ->route($this->getReturnPath('archives'))
                    ->withWarning("$this->ucModuleSingle entry " . $lq->code . ' cannot be restored!');
            }
            $lq->liquidations()->restore();
            $lq->restore();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("Selected entries have been restored!");
    }
}
