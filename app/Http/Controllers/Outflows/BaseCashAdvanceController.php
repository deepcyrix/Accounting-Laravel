<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\CashAdvanceExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Advances\CashAdvanceQuickRequest;
use App\Http\Requests\Advances\ProjectCashAdvanceQuickRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Jobs\ProcessExport;
use App\Models\Activity;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\Project;
use App\Notifications\StatusChangedNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class BaseCashAdvanceController extends Controller
{
    protected $moduleClass;

    protected $subModuleClass;

    protected $moduleRequestClass;

    protected $quickRequestClass;

    protected $kbModulePlural;

    protected $ucModulePlural;

    protected $ucModuleSingle;

    protected function setModuleName($kbModulePlural)
    {
        $subModuleMap = [
            'cash-advances' => Liquidation::class,
            'project-cash-advances' => ProjectLiquidation::class,
        ];

        $quickModuleMap = [
            'cash-advances' => CashAdvanceQuickRequest::class,
            'project-cash-advances' => ProjectCashAdvanceQuickRequest::class,
        ];

        $classPrefix = 'App\Models\Outflows\\';
        $requestClassPrefix = 'App\Http\Requests\Advances\\';
        $this->kbModulePlural = $kbModulePlural;
        $this->moduleClass = $classPrefix.kebabToPascal($this->kbModulePlural);
        $this->subModuleClass = $subModuleMap[$this->kbModulePlural];
        $this->quickRequestClass = $quickModuleMap[$this->kbModulePlural];
        $this->moduleRequestClass = $requestClassPrefix.
            kebabToPascal($this->kbModulePlural).'StoreRequest';
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userside = userside();
        $moduleGroup = $isView ? "outflows.$this->kbModulePlural" : $this->kbModulePlural;

        return "$userside.$moduleGroup.$redirect";
    }

    private function getOrganization()
    {
        return auser()->organization;
    }

    private function getCashAdvanceField()
    {
        return kebabToSnake($this->kbModulePlural).'_id';
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => "$this->ucModulePlural for $organization->name"],
        ];

        $listedStatus = listStatuses('cash-advances', null);

        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $advances = $this->moduleClass::organizationWide()
            ->with([
                'moneyable.currency',
                'creator',
            ])
            ->when(method_exists($this->moduleClass, 'project'), function ($query) {
                $query->with('project');
            })
            ->sortable()
            ->search($search)
            ->statusSort($status, $listedStatus)
            ->latest();

        $advances = setSessionDateRangePaginate($request, 'advances', $advances, 'request_date');

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('advances'));
        }

        return view(
            $this->getReturnPath('index', 1),
            compact('breadcrumbs', 'advances', 'search', 'listedStatus')
        );
    }

    public function create()
    {
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Create $this->ucModuleSingle Entry for $organization->name"],
        ];
        $signatories = DefaultSignatory::organizationWide()
            ->typeWide($this->kbModulePlural)
            ->get()->sortBy('level');
        $projects = null;
        if ($this->kbModulePlural == 'project-cash-advances') {
            $projects = Project::all();
        }

        return view(
            $this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'signatories', 'projects')
        );
    }

    public function quickCreate()
    {
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Create $this->ucModuleSingle Entry for $organization->name"],
        ];

        $projects = null;
        if ($this->kbModulePlural == 'project-cash-advances') {
            $projects = Project::all();
        }

        $signatories = DefaultSignatory::organizationWide()
            ->typeWide($this->kbModulePlural)->get()->sortBy('level');

        return view(
            $this->getReturnPath('quick-create', 1),
            compact('breadcrumbs', 'organization', 'signatories', 'projects')
        );
    }

    public function quickStore(Request $request)
    {
        $request->validate((new $this->quickRequestClass())->rules(), (new $this->moduleRequestClass())->messages());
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

            if ($this->kbModulePlural == 'project-cash-advances') {
                $advanceEntry->project_id = $request->project_id;
            }
            $advanceEntry->save();
            createSignatories($advanceEntry, $request);

            if ($advanceEntry->status == 'draft') {
                $advanceEntry->drafted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, 'drafted without breakdown');
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, 'saved for printing without breakdown');
            }
            DB::commit();
            $status_msg = [
                'draft' => "$this->ucModuleSingle entry saved as draft!",
                'submitted' => "$this->ucModuleSingle entry saved for printing!",
            ];

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($advanceEntry->code))
                ->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate((new $this->moduleRequestClass())->rules(), (new $this->moduleRequestClass())->messages());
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
            if ($this->kbModulePlural == 'project-cash-advances') {
                $advanceEntry->project_id = $request->project_id;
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
                tracelog($advanceEntry, 'drafted');
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, 'saved for printing');
            }
            DB::commit();
            $status_msg = [
                'draft' => "$this->ucModuleSingle entry saved as draft!",
                'submitted' => "$this->ucModuleSingle entry saved for printing!",
            ];

            return redirect()->route($this->getReturnPath('show'), encrypt($advanceEntry->code))->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $advanceEntry = $this->moduleClass::organizationWide()
            ->where('code', decrypt($cipher))->first();
        $this->authorize('view', $advanceEntry, $this->moduleClass);

        if ($advanceEntry && $advanceEntry->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['name' => "$this->ucModuleSingle Entry details"],
            ];

            $steps = [
                ['status' => 'draft', 'date' => humanify($advanceEntry->drafted_date), 'display' => 'Draft'],
                ['status' => 'submitted', 'date' => humanify($advanceEntry->submitted_date), 'display' => 'For Approval'],
                ['status' => 'uploaded', 'date' => humanify($advanceEntry->uploaded_date), 'display' => 'Pending Liquidations'],
                ['status' => 'liquidated', 'date' => humanify($advanceEntry->liquidated_date), 'display' => 'Liquidated'],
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

            return view(
                $this->getReturnPath('show', 1),
                compact(
                    'breadcrumbs',
                    'activities',
                    'signatories',
                    'organization',
                    'advanceEntry',
                    'paymentRequests',
                    'steps',
                    'cipher'
                )
            );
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
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Edit $this->ucModuleSingle Entry for $organization->name"],
        ];

        $advanceEntry = $this->moduleClass::organizationWide()
            ->whereCode(decrypt($cipher))
            ->first();
        $this->authorize('update', $advanceEntry, $this->moduleClass);

        $projects = null;
        if ($this->kbModulePlural == 'project-cash-advances') {
            $projects = Project::all();
        }

        if ($advanceEntry && $advanceEntry->status == 'draft' && $advanceEntry->organization_id == auser()->active_organization_id) {
            return view(
                $this->getReturnPath('edit', 1),
                compact('breadcrumbs', 'organization', 'advanceEntry', 'cipher', 'projects')
            );
        } else {
            return redirect()
                ->back()
                ->withDanger('Invalid action..');
        }
    }

    public function update(Request $request, $cipher)
    {
        $request->validate((new $this->moduleRequestClass())->rules(), (new $this->moduleRequestClass())->messages());
        DB::beginTransaction();
        try {
            $organization = $this->getOrganization();
            $advanceEntry = $this->moduleClass::organizationWide()
                ->whereCode(decrypt($cipher))
                ->lockForUpdate()->first();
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
            if ($this->kbModulePlural == 'project-cash-advances') {
                $advanceEntry->project_id = $request->project_id;
            }
            $advanceEntry->save();
            createSignatories($advanceEntry, $request);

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
                tracelog($advanceEntry, 'drafted');
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
                tracelog($advanceEntry, 'submitted');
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
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
        }
    }

    public function link(Request $request, $cipher)
    {
        $request->validate([
            'payment_request_id' => 'required|numeric|exists:payment_requests,id',
        ]);

        $advanceEntry = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($advanceEntry) {
            $advanceEntry->payment_request_id = $request->payment_request_id;
            $advanceEntry->save();
            tracelog($advanceEntry, 'linked with payment request');
        }

        return redirect()
            ->route($this->getReturnPath('show'), encrypt($advanceEntry->code))
            ->withSuccess("$this->ucModuleSingle Entry has been linked with Payment Request entry.");
    }

    public function submit($cipher)
    {
        $advanceEntry = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($advanceEntry) {
            $advanceEntry->status = 'submitted';
            $advanceEntry->submitted_date = date('Y-m-d H:i:s');
            $advanceEntry->save();
            tracelog($advanceEntry, 'submitted');
            Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
        }

        return redirect()
            ->route($this->getReturnPath('show'), encrypt($advanceEntry->code))
            ->withSuccess("$this->ucModuleSingle Entry has been submitted for printing.");
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        DB::beginTransaction();
        try {
            $advanceEntry = $this->moduleClass::whereCode(decrypt($cipher))
                ->lockForUpdate()->firstOrFail();
            if ($advanceEntry) {
                $advanceEntry->status = 'uploaded';
                $advanceEntry->uploaded_date = date('Y-m-d H:i:s');

                $uuid = Str::uuid();
                $obfusedEntryCode = obfuscate($advanceEntry->code);
                if (request()->hasFile('entity_upload_file')) {
                    $caff = $advanceEntry->attachments()->whereType('ff')->first();
                    if ($caff && sftpFileExists($caff->attachment)) {
                        deleteSftpFile($caff->attachment);
                    }
                    $file = request()->file('entity_upload_file');
                    $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                    $filename = obfuscate($advanceEntry->organization->code)."/$this->kbModulePlural/$obfusedEntryCode/ff/".$basicName;
                    $path = $filename;
                    storeSftpFile($path, $file);

                    $media = new MediaFile([
                        'name' => $basicName,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'ff',
                        'creator_id' => auser()->id,
                    ]);
                    $advanceEntry->attachments()->save($media);
                }
                $advanceEntry->save();
                DB::commit();
                tracelog($advanceEntry, 'uploaded');
                Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
            }

            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withSuccess("$this->ucModuleSingle form file has been uploaded.");
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
        }
    }

    public function liquidize($cipher)
    {
        $organization = $this->getOrganization();
        $advanceEntry = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();

        if ($advanceEntry && $advanceEntry->organization_id == auser()->active_organization_id) {
            if ($advanceEntry->status != 'uploaded') {
                return redirect()
                    ->route($this->getReturnPath('index'))
                    ->withDanger("Invalid $this->ucModuleSingle access..");
            }
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['link' => route($this->getReturnPath('show'), $cipher), 'name' => "$this->ucModuleSingle Details"],
                ['name' => "Attach Liquidation Form for $advanceEntry->code"],
            ];

            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $advanceEntry->id)->get();

            return view(
                $this->getReturnPath('liquidize', 1),
                compact('breadcrumbs', 'activities', 'organization', 'advanceEntry')
            );
        } else {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }
    }

    public function close($cipher)
    {
        $advanceEntry = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($advanceEntry) {
            $advanceEntry->status = 'approved';
            $advanceEntry->approved_date = date('Y-m-d H:i:s');
            $advanceEntry->save();
            tracelog($advanceEntry, 'locked and closed for modification');
            Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle Entry has been locked and closed for modification.");
    }

    public function approve($cipher)
    {
        $verb = 'approved';
        $advanceEntry = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($advanceEntry) {
            $advanceEntry->status = 'uploaded';
            $advanceEntry->save();
            $advanceEntry->approved(); // Fire event approved for Observer class
            Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been $verb.");
    }

    public function destroy($id)
    {
        $advanceEntry = $this->moduleClass::organizationWide()
            ->where('id', $id)->firstOrFail();
        $this->authorize('delete', $advanceEntry, $this->moduleClass);

        if ($advanceEntry->paymentRequest) {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Cannot delete $this->ucModuleSingle entry linked to payment Request!");
        }
        foreach ($advanceEntry->liquidations() as $lq) {
            $lq->delete();
            tracelog($advanceEntry, 'deleted');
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
            tracelog($advanceEntry, 'deleted');
        }

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function retrieve($uuid)
    {
        $advanceEntry = $this->moduleClass::whereUuid($uuid)->firstOrFail();
        if ($advanceEntry->attachment != null) {
            $pathToFile = storage_path('app/'.$advanceEntry->attachment);

            return response()->file($pathToFile, [
                'Content-Type' => 'application/pdf',
            ]);
        } else {
            $pathToFile = public_path().'/doi/assets/branding/maxima-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "$this->ucModuleSingle Archives for $organization->name"],
        ];
        $search = $request->get('search', '');

        $advances = $this->moduleClass::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(50)
            ->withQueryString();

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('advances'));
        }

        return view(
            $this->getReturnPath('archives', 1),
            compact('breadcrumbs', 'advances')
        );
    }

    public function forceDelete($id)
    {
        $advanceEntry = $this->moduleClass::organizationWide()
            ->withTrashed()
            ->where('id', $id)->firstOrFail();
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
            ->withSuccess('Selected entries have been deleted!');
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
        tracelog($cv, 'restored');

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
                    ->withWarning("$this->ucModuleSingle entry ".$lq->code.' cannot be restored!');
            }
            $lq->liquidations()->restore();
            $lq->restore();
            tracelog($lq, 'restored');
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been restored!');
    }

    public function export(ExportRequest $request)
    {
        // $this->authorize('export', $this->getCategoryPolicy());
        $organization = auser()->organization;

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }
        $status = session('status') ?? null;

        ProcessExport::dispatch(new CashAdvanceExport($organization->id, $startdate, $enddate, $this->moduleClass, $status), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
