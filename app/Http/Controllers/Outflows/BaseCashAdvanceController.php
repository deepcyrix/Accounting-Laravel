<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\CashAdvanceExport;
use App\Exports\Outflows\Zip\CashAdvanceZipExport;
use App\Exports\Outflows\Zip\ProjectCashAdvanceZipExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Advances\CashAdvanceQuickRequest;
use App\Http\Requests\Advances\ProjectCashAdvanceQuickRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessExportZip;
use App\Models\Activity;
use App\Models\Core\Category;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
use App\Models\User;
use App\Models\Core\Review;
use App\Models\Outflows\CashAdvanceBudgetItem;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\ProjectBudgetItem;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use App\Services\PdfCacheManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;
use Spatie\LaravelPdf\Facades\Pdf;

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
            'cash-advances' => CashAdvanceBudgetItem::class,
            'project-cash-advances' => ProjectBudgetItem::class,
        ];

        $quickModuleMap = [
            'cash-advances' => CashAdvanceQuickRequest::class,
            'project-cash-advances' => ProjectCashAdvanceQuickRequest::class,
        ];

        $classPrefix = 'App\Models\Outflows\\';
        $requestClassPrefix = 'App\Http\Requests\Advances\\';
        $this->kbModulePlural = $kbModulePlural; // cash-advances
        $this->moduleClass = $classPrefix.kebabToPascal($this->kbModulePlural); // App\Models\..
        $this->subModuleClass = $subModuleMap[$this->kbModulePlural];
        $this->quickRequestClass = $quickModuleMap[$this->kbModulePlural];
        $this->moduleRequestClass = $requestClassPrefix.
            kebabToPascal($this->kbModulePlural).'StoreRequest';
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural)); // Cash Advances
        $this->ucModuleSingle = singularize($this->ucModulePlural); // Cash Advance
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

        // ==========================================================
        // Filter Request
        // ==========================================================
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $requirements_satisfied = $request->get('requirements_satisfied', '');
        $selectedApprover = $request->get('approver_select', '');
        $selectedReviewer = $request->get('reviewer_select', '');
        $has_reviewer = $request->get('has_reviewer', '');
        $has_approver = $request->get('has_approver', '');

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
            ->when($requirements_satisfied === 'true', function ($query) {
                $query->requirementsSatisfied();
            })
            ->when($requirements_satisfied === 'false', function ($query) {
                $query->requirementsNotSatisfied();
            })
            ->when($has_reviewer, function ($query) use ($request) {
                if ($request->get('has_reviewer') === 'with reviewer') {
                    $query->hasReviewerOrApprover('reviewer');
                } else {
                    $query->doesntHaveReviewerOrApprover('reviewer');
                }
            })
            ->when($has_approver, function ($query) use ($request) {
                if ($request->get('has_approver') === 'with approver') {
                    $query->hasReviewerOrApprover('approver');
                } else {
                    $query->doesntHaveReviewerOrApprover('approver');
                }
            })
            ->journalEntryFilter($request->has_journal_entry, 'budget_amt')
            ->whenUserHasAnyPermission(
                ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            )
            ->when($selectedApprover, function ($query) use($selectedApprover) {
                $user = User::findOrFail($selectedApprover);
                $query->assignedToUser($user, 'approver');
            })
            ->when($selectedReviewer, function ($query) use($selectedReviewer) {
                $user = User::findOrFail($selectedReviewer);
                $query->assignedToUser($user, 'reviewer');
            })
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
            $advanceEntry->code_optional = $request->code_optional;
            $advanceEntry->request_date = $request->request_date;
            $advanceEntry->requestor = $request->requestor;
            // $advanceEntry->status = $request->status;
            $advanceEntry->budget_amt = $request->budget_amt;
            $advanceEntry->purpose = $request->purpose;
            $advanceEntry->organization_branch_id = $request->organization_branch_id;

            if ($this->kbModulePlural == 'project-cash-advances') {
                $advanceEntry->project_id = $request->project_id;
            }
            $advanceEntry->save();
            createSignatories($advanceEntry, $request);

            if ($request->status == 'draft') {
                $advanceEntry->drafted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                $this->setFlags($advanceEntry, $request, 'created',  $advanceEntry->drafted_date);
                tracelog($advanceEntry, 'drafted without breakdown');
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                $this->setFlags($advanceEntry, $request, 'created',  $advanceEntry->submitted_date);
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

            \Illuminate\Support\Facades\Log::error(
                "QuickStore Transaction Error: {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );
            report($e);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong while creating the entry. No changes were saved. Please contact your system administrator.");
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
            $advanceEntry->code_optional = $request->code_optional;
            $advanceEntry->request_date = $request->request_date;
            $advanceEntry->requestor = $request->requestor;
            // $advanceEntry->status = $request->status;
            $advanceEntry->budget_amt = $request->budget_amt;
            $advanceEntry->purpose = $request->purpose;
            $advanceEntry->organization_branch_id = $request->organization_branch_id;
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
                $this->setFlags($advanceEntry, $request, 'created',  $advanceEntry->drafted_date);
                tracelog($advanceEntry, 'drafted');
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                $this->setFlags($advanceEntry, $request, 'created',  $advanceEntry->submitted_date);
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

            \Illuminate\Support\Facades\Log::error(
                "Store Transaction Error: {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );
            report($e);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong while creating the entry. No changes were saved. Please contact your system administrator.");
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
                ['link' => route($this->getReturnPath('show'), encrypt($advanceEntry->code)), 'name' => "$this->ucModuleSingle Entry details"],
            ];

            $statuses = listStatuses($this->kbModulePlural, $advanceEntry);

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
                    'statuses',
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

        if ($advanceEntry && $advanceEntry->organization_id == auser()->active_organization_id) {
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

    public function update(Request $request, $cipher, bool $logActivity = true)
    {
        $request->validate((new $this->moduleRequestClass())->rules(), (new $this->moduleRequestClass())->messages());
        DB::beginTransaction();

        try {
            $organization = $this->getOrganization();
            $advanceEntry = $this->moduleClass::organizationWide()
                ->whereCode(decrypt($cipher))
                ->lockForUpdate()->first();
            $this->authorize('update', $advanceEntry, $this->moduleClass);
            $advanceEntry->code_optional = $request->code_optional;
            $advanceEntry->request_date = $request->request_date;
            $advanceEntry->requestor = $request->requestor;
            // $advanceEntry->status = $request->status;
            $advanceEntry->budget_amt = $request->budget_amt;
            $advanceEntry->purpose = $request->purpose;
            $advanceEntry->organization_branch_id = $request->organization_branch_id;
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
                // $this->setFlags($advanceEntry, $request, 'updated',  $advanceEntry->drafted_date);
                if ($logActivity) {
                    tracelog($advanceEntry, 'drafted');
                }
            } else {
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                // $this->setFlags($advanceEntry, $request, 'updated',  $advanceEntry->submitted_date);
                // Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
                if ($logActivity) {
                    tracelog($advanceEntry, 'submitted');
                }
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

            \Illuminate\Support\Facades\Log::error(
                "Update Transaction Error: {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );
            report($e);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong while updating the entry. No changes were saved. Please contact your system administrator.");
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

    public function submit(Request $request, $cipher)
    {
        $advanceEntry = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($advanceEntry) {
            // Review process is enabled
            if ($advanceEntry->isApprovalPolicyEnabled()) {
                $request->merge([
                    'status' => 'review'
                ]);
                tracelog($advanceEntry, 'reviewed');
                $this->setFlags($advanceEntry, $request, 'reviewed',  $advanceEntry->submitted_date);
            } else {
                $request->merge([
                    'status' => 'submitted'
                ]);
                $advanceEntry->submitted_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                tracelog($advanceEntry, 'submitted');
                $this->setFlags($advanceEntry, $request, 'submitted',  $advanceEntry->submitted_date);
            }
            Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
        }

        return redirect()
            ->route($this->getReturnPath('show'), encrypt($advanceEntry->code))
            ->withSuccess("$this->ucModuleSingle Entry has been submitted for printing.");
    }

    public function liquidize($cipher)
    {
        $organization = $this->getOrganization();
        $advanceEntry = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();

        if ($advanceEntry && $advanceEntry->organization_id == auser()->active_organization_id) {
            if (
                ($advanceEntry->latestStatus->name != 'uploaded' &&
                $advanceEntry->latestStatus->name != 'post-liquidated' &&
                $advanceEntry->latestStatus->name != 'liquidated') ||
                $advanceEntry->paymentRequest->latestStatus->name != 'Closed'
            ) {
                return redirect()
                    ->route($this->getReturnPath('show'), $cipher)
                    ->withDanger("Invalid $this->ucModuleSingle access..");
            }
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['link' => route($this->getReturnPath('show'), $cipher), 'name' => "$this->ucModuleSingle Details"],
                ['name' => "Attach Liquidation Form for $advanceEntry->code"],
            ];

            return view(
                $this->getReturnPath('liquidize', 1),
                compact('breadcrumbs', 'organization', 'advanceEntry')
            );
        } else {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }
    }

    public function close(Request $request,$cipher)
    {
        $advanceEntry = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($advanceEntry) {
            // $advanceEntry->status = 'approved';
            $request->merge([
                'status' => 'approved'
            ]);
            $advanceEntry->approved_date = date('Y-m-d H:i:s');
            $advanceEntry->save();
            $this->setFlags($advanceEntry, $request, 'locked',  $advanceEntry->approve_date);
            tracelog($advanceEntry, 'locked and closed for modification');
            Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle Entry has been locked and closed for modification.");
    }

    public function approve(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $user = auser();

        $verb = 'approved';
        $advanceEntry = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        $this->authorize('approve', $this->moduleClass);

        // If approval policy is enabled, check assignment
        if ($advanceEntry->isApprovalPolicyEnabled()) {
            if (! $advanceEntry->isAssignedApprover($user)) {
                throw ValidationException::withMessages([
                    'authorization' => 'You are not assigned to approve this document.',
                ]);
            }
        }

        if ($advanceEntry) {
            $review = new Review();
            $review->organization_id = $organization->id;
            $review->reviewer_id = $user->id;
            $review->creator_id = $user->id;
            $review->decision = 'approved';
            $review->reviewed_at = now();

            $advanceEntry->reviews()->save($review);

            // If approval policy is enabled, check if all approvers approved
            if ($advanceEntry->isApprovalPolicyEnabled()) {
                if (! $advanceEntry->allApproversApproved()) {
                    // Do NOT advance status yet
                } else {
                    $request->merge([
                        'status' => 'uploaded'
                    ]);
                    $advanceEntry->uploaded_date = date('Y-m-d H:i:s');
                    $advanceEntry->save();
                    $this->setFlags($advanceEntry, $request, 'approved',  $advanceEntry->approve_date);
                    Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
                }
            } else {
                // If policy is not enabled, proceed directly to uploaded status
                $request->merge([
                    'status' => 'uploaded'
                ]);
                $advanceEntry->uploaded_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                $this->setFlags($advanceEntry, $request, 'approved',  $advanceEntry->approve_date);
                Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
            }

            $advanceEntry->approved(); // Fire event approved for Observer class
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been $verb.");
    }

    public function batchApprove(BulkActionsRequest $request)
    {
        $this->authorize('approve', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $advanceEntries = $this->moduleClass::find($bulkids);

        $approvedCount = 0;
        $invalidStatusCount = 0;
        $notAssignedCount = 0;
        $user = auser();

        foreach ($advanceEntries as $advanceEntry) {

            // Check if document status is "submitted"
            if ($advanceEntry->latestStatus->name !== 'submitted') {
                $invalidStatusCount++;
                continue; // Skip this document
            }

            // Check if approval policy is enabled and user is not assigned approver
            if ($advanceEntry->isApprovalPolicyEnabled()) {
                if (! $advanceEntry->isAssignedApprover($user)) {
                    $notAssignedCount++;
                    continue; // Skip this document
                }
            }

            $review = new Review();
            $review->organization_id = $advanceEntry->organization_id;
            $review->reviewer_id = $user->id;
            $review->creator_id = $user->id;
            $review->decision = 'approved';
            $review->reviewed_at = now();

            $advanceEntry->reviews()->save($review);

            // If approval policy is enabled, check if all approvers approved
            if ($advanceEntry->isApprovalPolicyEnabled()) {
                if (! $advanceEntry->allApproversApproved()) {
                    // Do NOT advance status yet
                } else {
                    $request->merge([
                        'status' => 'uploaded'
                    ]);
                    $advanceEntry->uploaded_date = date('Y-m-d H:i:s');
                    $advanceEntry->save();
                    $this->setFlags($advanceEntry, $request, 'approved',  $advanceEntry->approve_date);
                    Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
                }
            } else {
                // If policy is not enabled, proceed directly to approved status
                $request->merge([
                    'status' => 'uploaded'
                ]);
                $advanceEntry->uploaded_date = date('Y-m-d H:i:s');
                $advanceEntry->save();
                $this->setFlags($advanceEntry, $request, 'approved',  $advanceEntry->approve_date);
                Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));
            }

            $approvedCount++;
            $advanceEntry->approved();
        }

        $message = "$this->ucModuleSingle entries approved: $approvedCount";
        $skippedDetails = [];
        if ($invalidStatusCount > 0) {
            $skippedDetails[] = "$invalidStatusCount (invalid status)";
        }
        if ($notAssignedCount > 0) {
            $skippedDetails[] = "$notAssignedCount (not assigned approver)";
        }
        if (!empty($skippedDetails)) {
            $message .= ", skipped: " . implode(", ", $skippedDetails);
        }

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo($message);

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
            ->whenUserHasAnyPermission(
                ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            )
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

        $startDate = '';
        $endDate = '';
        if ($request->daterange) {
            $ranges = explode(' - ', $request->daterange);
            $startDate = Carbon::createFromFormat('m/d/Y', $ranges[0])->startOfDay();
            $endDate = Carbon::createFromFormat('m/d/Y', $ranges[1])->endOfDay();
        }

        $startdate = $startDate;
        $enddate = $endDate;
        $search = $request->get('search', '');

        $status = $request->get('status', '');

        $has_journal_entry = $request->get('has_journal_entry');
        $selectedApprover = $request->get('approver_select', '');
        $selectedReviewer = $request->get('reviewer_select', '');
        $requirements_satisfied = $request->get('requirements_satisfied', '');

        $exportClass = new CashAdvanceExport(
            $organization->id,
            $search,
            $startdate,
            $enddate,
            $this->moduleClass,
            $status,
            $has_journal_entry,
            $selectedApprover,
            $selectedReviewer,
            $requirements_satisfied,
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function exportZip(ExportRequest $request)
    {
        $this->authorize('view-any', $this->moduleClass);
        $this->validate($request, [
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries..',
        ]);
        $organization = auser()->organization;

        $bulkids = explode(',', $request->bulkids);
        $entitiesIds = [];

        // If specific IDs are provided (for checked items), use them
        if ($request->has('bulkids')) {
            $entitiesIds = $bulkids;
        }

        // Gather PDF options from the modal (optional)
        $pdfOptions = $request->input('options', []);
        // The bulk modal posts its stamp controls as flat keys in the request BODY,
        // which getPdfRequestOptions() never sees: that reads the query string, the
        // per-document surface's channel. Normalise them to real booleans here so the
        // export classes and mergeStampConfig() never consume the raw "0"/"1" strings.
        $pdfOptions = normalizeStampFlatKeys(normalizeStampOptions($pdfOptions));

        if ($this->kbModulePlural == 'cash-advances') {
            $exportClass = new CashAdvanceZipExport(
                $organization->id,
                $entitiesIds,
                $pdfOptions
            );
        } else if ($this->kbModulePlural == 'project-cash-advances') {
            $exportClass = new ProjectCashAdvanceZipExport(
                $organization->id,
                $entitiesIds,
                $pdfOptions
            );
        } else {
            return redirect()
                ->route($this->getReturnPath('index'), array_merge(request()->all()))
                ->withDanger('Invalid export type..');
        }


        ProcessExportZip::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_pdf_zip_export');

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo('Your ZIP export has begun and will be processed in background.');
    }

    private function setFlags($module, $request, $action, $date = null)
    {
        if ($request->status == 'draft') {
            $status = new StatusFlag([
                'name' => 'draft',
                'date' => $date,
                'remarks' => "$this->ucModuleSingle draft $action",
            ]);
            $module->statusFlags()->save($status);
            // tracelog($module, "draft $action");
        } else if ($request->status == 'review') {
            $status = new StatusFlag([
                'name' => 'review',
                'date' => $date,
                'remarks' => "$this->ucModuleSingle review $action",
            ]);
            $module->statusFlags()->save($status);
        }
        else if ($request->status == 'submitted') {
            $status = new StatusFlag([
                'name' => 'submitted',
                'date' => $date,
                'remarks' => "$this->ucModuleSingle submitted $action",
            ]);
            $module->statusFlags()->save($status);
        }
        else if ($request->status == 'uploaded') {
            $status = new StatusFlag([
                'name' => 'uploaded',
                'date' => $date,
                'remarks' => "$this->ucModuleSingle approved $action",
            ]);
            $module->statusFlags()->save($status);
        }
        else if ($request->status == 'approved') {
            $status = new StatusFlag([
                'name' => 'approved',
                'date' => $date,
                'remarks' => "$this->ucModuleSingle closed $action",
            ]);
            $module->statusFlags()->save($status);
        }
    }
}
