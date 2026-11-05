<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\PaymentRequestExport;
use App\Exports\Outflows\PaymentRequestReconExport;
use App\Exports\Outflows\Zip\PaymentRequestZipExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Services\PdfCacheManager;
use App\Http\Requests\PaymentRequest\PrfReviewRequest;
use App\Http\Requests\PaymentRequest\PrfStoreRequest;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessExportZip;
use App\Models\Activity;
use App\Models\Core\Review;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
use App\Models\User;
use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\PaymentBreakdown;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PaymentRequestItem;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Notifications\StatusChangedNotification;
use App\Rules\DecryptAndCheckIfExists;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\LaravelPdf\Facades\Pdf;

class PaymentRequestController extends Controller
{
    private $moduleClass = PaymentRequest::class;

    private $kbModulePlural = 'payment-requests';

    private $ucModulePlural;

    private $ucModuleSingle;

    public function __construct()
    {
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

    public function index(Request $request)
    {
        $this->authorize('view-any', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => "$this->ucModulePlural for $organization->name"],
        ];

        $listedStatus = listStatuses('prf', null);

        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $selectedApprover = $request->get('approver_select', '');
        $selectedReviewer = $request->get('reviewer_select', '');
        $has_voucher = $request->get('has_voucher', '');
        $requirements_satisfied = $request->get('requirements_satisfied', '');
        $has_reviewer = $request->get('has_reviewer', '');
        $has_approver = $request->get('has_approver', '');
        $has_tax_code = $request->get('has_tax_code', '');

        $paymentRequests = $this->moduleClass::organizationWide()
            ->with([
                // 'moneyable.currency',
                'payee',
                // 'statusFlags',
                'project',
                'creator',
            ])
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->when($has_voucher, function ($query) use ($request) {
                if ($request->get('has_voucher') === 'with voucher') {
                    $query->hasRelatedVoucher();
                } else {
                    $query->doesntHaveRelatedVoucher();
                }
            })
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
            ->when($has_tax_code, function ($query) use ($has_tax_code) {
                $has_tax_code === 'with tax code'
                    ? $query->whereNotNull('tax_code_id')
                    : $query->whereNull('tax_code_id');
            })
            ->journalEntryFilter($request->has_journal_entry, 'total_amt')
            ->bankReconStatus($request->get('recon_status'), 'total_amt')
            ->whenUserHasAnyPermission(
                ['review payment-requests', 'approver payment-requests']
            )
            ->when($selectedApprover, function ($query) use($selectedApprover) {
                $user = User::findOrFail($selectedApprover);
                $query->assignedToUser($user, 'approver');
            })
            ->when($selectedReviewer, function ($query) use($selectedReviewer) {
                $user = User::findOrFail($selectedReviewer);
                $query->assignedToUser($user, 'reviewer');
            })
            ->search($search)
            ->latest();

        $paymentRequests = setSessionDateRangePaginate($request, 'paymentRequests', $paymentRequests, 'req_payment_date');

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('paymentRequests'));
        }

        return view(
            $this->getReturnPath('index', 1),
            compact('breadcrumbs', 'paymentRequests', 'search', 'listedStatus')
        );
    }

    public function create(Request $request)
    {
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Create PRF for $organization->name"],
        ];

        $taxCodes = TaxCode::all();
        $cashAdvances = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status){
                $query_status->where('name', 'uploaded');
            })
            ->whereNull('payment_request_id')->get();
        $projectCashAdvances = ProjectCashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status){
                $query_status->where('name', 'uploaded');
            })
            ->whereNull('payment_request_id')->get();

        $branchOwner = null;
        if ($request->has('model_type') && $request->has('caid')) {
            $modelType = null;
            $code = null;
            try {
                $modelType = decrypt($request->get('model_type'));
                $code = decrypt($request->get('caid'));
            } catch (\Throwable $e) {
                $modelType = null;
                $code = null;
            }
            if ($code) {
                $branchOwner = match ($modelType) {
                    'CashAdvance' => CashAdvance::whereCode($code)->first(),
                    'ProjectCashAdvance' => ProjectCashAdvance::whereCode($code)->first(),
                    default => null,
                };
            }
        }

        return view(
            $this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'cashAdvances', 'projectCashAdvances', 'taxCodes', 'branchOwner')
        );
    }

    public function store(PrfStoreRequest $request)
    {
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
        DB::beginTransaction();

        try {

            $pr = new PaymentRequest();
            $pr->organization_id = $organization->id;
            $pr->creator_id = auser()->id;
            $pr->code_optional = $request->code_optional;
            $pr->organization_branch_id = $request->organization_branch_id;
            $pr->request_date = $request->request_date;
            $pr->mop = $request->mop;
            $pr->type = $request->request_type;
            $pr->req_payment_date = $request->req_payment_date;
            $pr->instructions = $request->instructions;
            $pr->payee_id = $request->vendor_id;
            $pr->tax_code_id = $request->tax_code_id;
            $pr->project_id = $request->project_id;
            // if ($request->tax_code_id) {
            //     $pr->ewt = $request->ewt;
            //     $pr->ewt_year = $request->ewt_year;
            //     $pr->ewt_quarter = $request->ewt_quarter;
            //     if ($request->ewt_period) {
            //         $dateRange = explode(' - ', $request->ewt_period);
            //         $pr->ewt_period_start = Carbon::parse($dateRange[0]);
            //         $pr->ewt_period_end = Carbon::parse($dateRange[1]);
            //     }
            // }
            $pr->save();
            createSignatories($pr, $request);

            if ($pr->project) {
                attachVendorToProject(project: $pr->project, vendorId: $request->vendor_id);
            }

            switch ($request->request_type) {
                case 'ca':
                    $advanceEntry = CashAdvance::find($request->cash_advance_id);
                    if ($advanceEntry->hasExistingRelatedToPaymentRequest()) {
                        return redirect()
                            ->route($this->getReturnPath('index'))
                            ->withDanger('Cash Advance already has payment request');
                    }
                    $advanceEntry->payment_request_id = $pr->id;
                    $advanceEntry->save();

                    $pr->total_amt = $advanceEntry->budget_amt;
                    // $pr->total_amt_lewt = $advanceEntry->budget_amt;
                    // if ($request->tax_code_id) {
                    //     $pr->ewt = $request->ewt;
                    //     $pr->total_amt_lewt = $request->total_amt_lewt;
                    // }
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->save();

                    tracelog($pr, 'created from cash advance');
                    tracelog($advanceEntry, 'linked with payment request');
                    break;
                case 'pca':
                    $advanceEntry = ProjectCashAdvance::find($request->project_cash_advance_id);
                    if ($advanceEntry->hasExistingRelatedToPaymentRequest()) {
                        return redirect()
                            ->route($this->getReturnPath('index'))
                            ->withDanger('Project Cash Advance already has payment request');
                    }
                    $advanceEntry->payment_request_id = $pr->id;
                    $advanceEntry->save();

                    $pr->total_amt = $advanceEntry->budget_amt;
                    // $pr->total_amt_lewt = $advanceEntry->budget_amt;
                    // if ($request->tax_code_id) {
                    //     $pr->ewt = $request->ewt;
                    //     $pr->total_amt_lewt = $request->total_amt_lewt;
                    // }
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->save();

                    tracelog($pr, 'created from project cash advance');
                    tracelog($advanceEntry, 'linked with payment request');
                    break;
                default:
                    if ($request->cash_voucher_id) {
                        $cv = CashVoucher::find($request->cash_voucher_id);
                        $cv->payment_request_id = $pr->id;
                        $cv->save();
                        tracelog($pr, 'created from cash voucher');
                        tracelog($cv, 'linked with payment request');
                    }
                    if ($request->check_voucher_id) {
                        $cv = CheckVoucher::find($request->check_voucher_id);
                        $cv->payment_request_id = $pr->id;
                        $cv->save();
                        tracelog($pr, 'created from check voucher');
                        tracelog($cv, 'linked with payment request');
                    }
                    if ($request->petty_cash_voucher_id) {
                        $cv = PettyCashVoucher::find($request->petty_cash_voucher_id);
                        $cv->payment_request_id = $pr->id;
                        $cv->save();
                        tracelog($pr, 'created from petty cash voucher');
                        tracelog($cv, 'linked with payment request');
                    }
                    if ($request->telex_voucher_id) {
                        $cv = TelexVoucher::find($request->telex_voucher_id);
                        $cv->payment_request_id = $pr->id;
                        $cv->save();
                        tracelog($pr, 'created from telex voucher');
                        tracelog($cv, 'linked with payment request');
                    }
                    if ($request->voucher_id) {
                        $voucher = Voucher::find($request->voucher_id);
                        $voucher->payment_request_id = $pr->id;
                        $voucher->save();
                        tracelog($pr, 'created from disbursement voucher');
                        tracelog($voucher, 'linked with payment request');
                    }
                    $pr->requestor = $request->requestor;
                    $pr->purpose = $request->purpose;
                    $pr->total_amt = $request->total_amt_breakdown_inp;
                    // $pr->total_amt_lewt = $request->total_amt_breakdown_inp;
                    // if ($request->tax_code_id) {
                    //     $pr->ewt = $request->ewt;
                    //     $pr->total_amt_lewt = $request->total_amt_lewt;
                    // }
                    $pr->save();

                    if ($request->request_type == 'ip') {
                        tracelog($pr, 'created from invoice payment');
                    }

                    if ($request->mop == 'wt') {
                        tracelog($pr, 'created from wire transfer');
                    }

                    $count = count($request->pr_item_group);
                    foreach ($request->pr_item_group as $index => $item) {
                        $pri = new PaymentRequestItem();
                        $pri->organization_id = $organization->id;
                        $pri->payment_request_id = $pr->id;
                        $pri->name = $item['expense_item'];
                        $pri->amt = $item['expense_item_amt'];
                        $pri->purpose = $item['expense_item_purpose'];
                        $pri->save();
                    }
                    break;
            }

            if ($request->status == 'draft') {
                $status = new StatusFlag([
                    'name' => 'Draft',
                    'remarks' => "$this->ucModuleSingle form saved as draft",
                ]);
                $pr->statusFlags()->save($status);
                DB::commit();
                tracelog($pr, 'drafted');

                return redirect()
                    ->route($this->getReturnPath('show'), encrypt($pr->code))
                    ->withSuccess($status->remarks);
            } else {
                DB::rollBack(); // Optional: make sure any previous changes are reverted

                return back()
                    ->withErrors(['status' => 'Invalid status provided. Only "draft" is allowed.'])
                    ->withInput();
            }
        } catch (\Exception $e) {
            DB::rollback();

            \Illuminate\Support\Facades\Log::error("Error Creating Payment Request {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger(
                    "$this->ucModuleSingle could not be saved. No changes were made.
                    Please contact your system administrator if the issue continues."
                );
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $pr = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $this->authorize('view', $pr, $this->moduleClass);

        if ($pr && $pr->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['link' => route($this->getReturnPath('show'), encrypt($pr->code)), 'name' => "$this->ucModuleSingle Form details"],
            ];

            if ($pr->signatories->count() > 0) {
                $signatories = $pr->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->typeWide($this->kbModulePlural)->get()->sortBy('level');
            }
            $statuses = listStatuses('prf', $pr);
            $currentStatus = $pr->latestStatus;

            //Preparing statuses for step progress display
            $steps = [];

            $statuses = [
                'Draft' => 'Draft',
            ];

            // Include only if approval policy is enabled
            if ($pr->isApprovalPolicyEnabled()) {
                $statuses['For Review'] = 'For Review';
            }

            $statuses += [
                'For Approval' => 'For Approval',
                'Approved' => 'Approved',
                'Closed' => 'Closed',
            ];

            foreach ($statuses as $status => $display) {
                $prCreated_date = $pr->getStatus($status)?->created_at;
                $steps[] = [
                    'status' => $status,
                    'date' => $prCreated_date ? $prCreated_date->format('M d, Y h:i A') : 'no time details..',
                    'display' => $display,
                ];
            }

            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $pr->id)->get();

            $model = $pr;
            $cashVouchers = CashVoucher::organizationWide()
                ->whereHas('latestStatus', function ($query_status){
                    $query_status->where('name', 'approved');
                })->get();
            $checkVouchers = CheckVoucher::organizationWide()
                ->whereHas('latestStatus', function ($query_status){
                    $query_status->where('name', 'approved');
                })->get();
            $pettyCashVouchers = PettyCashVoucher::organizationWide()
                ->whereHas('latestStatus', function ($query_status){
                    $query_status->where('name', 'approved');
                })->get();
            $telexVouchers = TelexVoucher::organizationWide()
                ->whereHas('latestStatus', function ($query_status){
                    $query_status->where('name', 'approved');
                })->get();

            return view($this->getReturnPath('show', 1), compact(
                'breadcrumbs',
                'organization',
                'signatories',
                'pr',
                'currentStatus',
                'cipher',
                'statuses',
                'activities',
                'cashVouchers',
                'checkVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'steps'
            ));
        } else {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Invalid payment request entry..');
        }
    }

    public function edit(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Edit $this->ucModuleSingle Entry for $organization->name"],
        ];

        $pr = $this->moduleClass::organizationWide()
            ->whereCode(decrypt($cipher))
            ->first();
        $this->authorize('update', $pr, $this->moduleClass);

        $taxCodes = TaxCode::all();
        $cashAdvances = CashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status){
                $query_status->where('name', 'uploaded');
            })
            ->get();
        $projectCashAdvances = ProjectCashAdvance::organizationWide()
            ->whereHas('latestStatus', function ($query_status){
                $query_status->where('name', 'uploaded');
            })
            ->get();
        if ($pr && $pr->organization_id == auser()->active_organization_id) {
            return view(
                $this->getReturnPath('edit', 1),
                compact('breadcrumbs', 'organization', 'pr', 'cashAdvances', 'projectCashAdvances', 'taxCodes')
            );
        } else {
            return redirect()
                ->back()
                ->withDanger('Invalid action..');
        }
    }

    private function signatoriesChanged(PaymentRequest $pr, PrfStoreRequest $request): bool
    {
        $existing = $pr->signatories()
            ->orderBy('level')
            ->get(['title', 'name', 'position', 'level'])
            ->map(fn ($signatory) => [
                $signatory->title,
                $signatory->name,
                $signatory->position,
                (int) $signatory->level,
            ])
            ->all();

        $requested = collect($request->input('signatories', []))
            ->filter(fn ($signatory) => ($signatory['sign_title'] ?? null) !== null
                && ($signatory['sign_name'] ?? null) !== null
                && ($signatory['sign_position'] ?? null) !== null)
            ->map(fn ($signatory, $index) => [
                $signatory['sign_title'],
                $signatory['sign_name'],
                $signatory['sign_position'],
                $index + 1,
            ])
            ->values()
            ->all();

        return $existing !== $requested;
    }

    public function update(PrfStoreRequest $request, $cipher, bool $recordUpdateActivity = true)
    {
        DB::beginTransaction();

        try {

            $organization = $this->getOrganization();
            $pr = $this->moduleClass::organizationWide()
                ->where('code', decrypt($cipher))
                ->lockForUpdate()->first();
            $this->authorize('update', $pr, $this->moduleClass);
            $pr->organization_id = $organization->id;
            $pr->code_optional = $request->code_optional;
            $pr->organization_branch_id = $request->organization_branch_id;
            $pr->request_date = $request->request_date;
            $pr->mop = $request->mop;
            $pr->type = $request->request_type;
            $pr->req_payment_date = $request->req_payment_date;
            $pr->instructions = $request->instructions;
            $pr->payee_id = $request->vendor_id;
            $pr->tax_code_id = $request->tax_code_id;
            $pr->project_id = $request->project_id;
            $pr->save();

            if ($this->signatoriesChanged($pr, $request)) {
                createSignatories($pr, $request);
            }

            if ($pr->project) {
                attachVendorToProject(project: $pr->project, vendorId: $request->vendor_id);
            }

            switch ($request->request_type) {
                case 'ca':
                    $previous_advanceEntry = CashAdvance::find($pr->cashAdvance->id);
                    $advanceEntry = CashAdvance::find($request->cash_advance_id);
                    if ($previous_advanceEntry->id !== $advanceEntry->id) {
                        $previous_advanceEntry->payment_request_id = null;
                        $previous_advanceEntry->save();

                        $advanceEntry->payment_request_id = $pr->id;
                        $advanceEntry->save();
                    }

                    $pr->total_amt = $advanceEntry->budget_amt;
                    // if ($request->tax_code_id) {
                    //     $pr->ewt = $request->ewt;
                    //     $pr->total_amt_lewt = $request->total_amt_lewt;
                    // }
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->save();

                    if ($recordUpdateActivity) {
                        tracelog($pr, 'created from cash advance');
                        tracelog($advanceEntry, 'linked with payment request');
                    }
                    break;
                case 'pca':
                    $previous_advanceEntry = ProjectCashAdvance::find($pr->projectCashAdvance->id);
                    $advanceEntry = ProjectCashAdvance::find($request->project_cash_advance_id);
                    if ($previous_advanceEntry->id !== $advanceEntry->id) {
                        $previous_advanceEntry->payment_request_id = null;
                        $previous_advanceEntry->save();

                        $advanceEntry->payment_request_id = $pr->id;
                        $advanceEntry->save();
                    }

                    $pr->total_amt = $advanceEntry->budget_amt;
                    // if ($request->tax_code_id) {
                    //     $pr->ewt = $request->ewt;
                    //     $pr->total_amt_lewt = $request->total_amt_lewt;
                    // }
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->save();

                    if ($recordUpdateActivity) {
                        tracelog($pr, 'created from project cash advance');
                        tracelog($advanceEntry, 'linked with payment request');
                    }
                    break;
                default:
                    $pr->requestor = $request->requestor;
                    $pr->purpose = $request->purpose;
                    $pr->total_amt = $request->total_amt_breakdown_inp;
                    // if ($request->tax_code_id) {
                    //     $pr->ewt = $request->ewt;
                    //     $pr->total_amt_lewt = $request->total_amt_lewt;
                    // }
                    $pr->save();

                    if ($recordUpdateActivity) {
                        if ($request->request_type == 'ip') {
                            tracelog($pr, 'created from invoice payment');
                        }

                        if ($request->mop == 'wt') {
                            tracelog($pr, 'created from wire transfer');
                        }
                    }

                    // Get the IDs of the PaymentRequestItem that are included in the request
                    $particularIds = collect($request->pr_item_group)
                        ->pluck('particular_id')
                        ->filter();

                    // Delete the PaymentRequestItem that are not in the request
                    $itemsToDelete = PaymentRequestItem::where('payment_request_id', $pr->id)
                        ->whereNotIn('id', $particularIds)
                        ->get();
                    foreach ($itemsToDelete as $item) {
                        $item->forceDelete(); // This will trigger forceDeleting and forceDeleted event
                    }
                    $count = count($request->pr_item_group);
                    foreach ($request->pr_item_group as $index => $item) {
                        $pri = PaymentRequestItem::updateOrCreate(
                            ['id' => $item['particular_id'] ?? ''],
                            [
                                'organization_id' => $organization->id,
                                'payment_request_id' => $pr->id,
                                'name' => $item['expense_item'],
                                'amt' => $item['expense_item_amt'],
                                'purpose' => $item['expense_item_purpose'],
                            ]
                        );
                    }
                    break;
            }

            if ($request->status == 'draft') {
                DB::commit();
                return redirect()
                    ->route($this->getReturnPath('show'), encrypt($pr->code))
                    ->withSuccess('');
            }

            // Review process is enabled
            else if ($pr->isApprovalPolicyEnabled() && $pr->latestStatus?->name == 'For Review') {
                // $status = new StatusFlag([
                //     'name' => 'For Review',
                //     'remarks' => "$this->ucModuleSingle form updated",
                // ]);
                // $pr->statusFlags()->save($status);
                $status = $pr->latestStatus;
                DB::commit();
                return redirect()
                    ->route($this->getReturnPath('show'), encrypt($pr->code))
                    ->withSuccess($status->remarks);
            }

            else if ($request->status == 'submitted') {
                // $status = new StatusFlag([
                //     'name' => 'For Approval',
                //     'remarks' => "$this->ucModuleSingle form updated",
                // ]);
                // $pr->statusFlags()->save($status);
                DB::commit();
                $status = $pr->latestStatus;
                return redirect()
                    ->route($this->getReturnPath('show'), encrypt($pr->code))
                    ->withSuccess($status->remarks);
            } else {
                DB::rollBack(); // Optional: make sure any previous changes are reverted

                return redirect()
                    ->route($this->getReturnPath('edit'), encrypt($pr->code))
                    ->withErrors(['status' => 'Invalid status provided. Only "draft" is allowed.'])
                    ->withInput();
            }
        } catch (\Exception $e) {
            DB::rollback();

            \Illuminate\Support\Facades\Log::error("Error Updating Payment Request {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger(
                    "$this->ucModuleSingle could not be updated.
                    Please contact your system administrator if the issue continues."
                );
        }
    }

    /**
     * Method that proceeds the PR to next step after Draft status
     * @param mixed $cipher
     */
    public function submit($cipher)
    {
        $pr = $this->moduleClass::whereCode(decrypt($cipher))
            ->with('paymentRequestItems')
            ->firstOrFail();
        $hasAnyAttachment = $pr->paymentRequestItems->some(function ($item) {
            return $item->attachments->count() > 0;
        });

        if (! $hasAnyAttachment && $pr->type !== 'ca' && $pr->type !== 'pca') {
            return redirect()
                ->route($this->getReturnPath('show'), encrypt($pr->code))
                ->withDanger('At least one item must have an uploaded attachment.');
        }

        if ($pr) {
            // Review process is enabled
            if ($pr->isApprovalPolicyEnabled()) {
                $status = new StatusFlag([
                    'name' => 'For Review',
                    'remarks' => "$this->ucModuleSingle form saved for review",
                ]);
            }
            else {
                $status = new StatusFlag([
                    'name' => 'For Approval',
                    'remarks' => "$this->ucModuleSingle form saved for review",
                ]);
            }

            $pr->statusFlags()->save($status);
            $pr->save();
            tracelog($pr, 'saved for approval');
            Notification::send($pr->creator, new StatusChangedNotification($pr));
        }

        return redirect()
            ->route($this->getReturnPath('show'), encrypt($pr->code))
            ->withSuccess("$this->ucModuleSingle Entry has been submitted for approval.");
    }


    public function uploadwt(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);

        DB::beginTransaction();

        try {

            $pr = $this->moduleClass::whereCode(decrypt($cipher))
                ->lockForUpdate()->firstOrFail();
            if ($pr) {
                $uuid = Str::uuid();
                $obfusedEntryCode = obfuscate($pr->code);
                if (request()->hasFile('entity_upload_file')) {
                    $prff = $pr->getWtFile();
                    if ($prff && sftpFileExists($prff->attachment)) {
                        deleteSftpFile($prff->attachment);
                    }
                    $file = request()->file('entity_upload_file');
                    $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                    $filename = obfuscate($pr->organization->code)."/payment-requests/$obfusedEntryCode/sf/".$basicName;
                    $path = $filename;
                    storeSftpFile($path, $file);

                    $media = new MediaFile([
                        'name' => $basicName,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'sf',
                        'remarks' => 'wt_doc',
                        'creator_id' => auser()->id,
                    ]);
                    $pr->attachments()->save($media);
                }
                DB::commit();

                $status = new StatusFlag([
                    'name' => 'WT File Uploaded',
                ]);
                $pr->statusFlags()->save($status);
                tracelog($pr, 'uploaded with bank/wire transfer document');
                Notification::send($pr->creator, new StatusChangedNotification($pr));
            }

            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withSuccess('Bank/Wire Transfer file has been uploaded.');
        } catch (\Exception $e) {
            DB::rollback();

            \Illuminate\Support\Facades\Log::error("Error Uploading WT File for Payment Request {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger(
                    "WT file could not be uploaded.
                    Please contact your system administrator if the issue continues."
                );
        }
    }

    public function release(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);

        DB::beginTransaction();

        try {

            $pr = $this->moduleClass::whereCode(decrypt($cipher))
                ->lockForUpdate()->firstOrFail();
            if ($pr) {
                $uuid = Str::uuid();
                $obfusedEntryCode = obfuscate($pr->code);
                if (request()->hasFile('entity_upload_file')) {
                    $prff = $pr->getEwtFile();
                    if ($prff && sftpFileExists($prff->attachment)) {
                        deleteSftpFile($prff->attachment);
                    }
                    $file = request()->file('entity_upload_file');
                    $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                    $filename = obfuscate($pr->organization->code)."/payment-requests/$obfusedEntryCode/sf/".$basicName;
                    $path = $filename;
                    storeSftpFile($path, $file);

                    $media = new MediaFile([
                        'name' => $basicName,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'sf',
                        'remarks' => 'ewt_doc',
                        'creator_id' => auser()->id,
                    ]);
                    $pr->attachments()->save($media);
                }
                DB::commit();

                $status = new StatusFlag([
                    'name' => 'EWT File Uploaded',
                ]);
                $pr->statusFlags()->save($status);
                tracelog($pr, 'uploaded with EWT document');
                Notification::send($pr->creator, new StatusChangedNotification($pr));
            }

            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withSuccess('EWT file has been uploaded.');
        } catch (\Exception $e) {
            DB::rollback();

            \Illuminate\Support\Facades\Log::error("Error Uploading EWT File for Payment Request {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger(
                    "EWT file could not be uploaded.
                    Please contact your system administrator if the issue continues."
                );
        }
    }

    public function approve(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $user = auser();

        $verb = 'approved';
        $pr = $this->moduleClass::whereCode(decrypt($cipher))
            ->with('paymentRequestItems')
            ->firstOrFail();
        $this->authorize('approve', $this->moduleClass);

        $hasAnyAttachment = $pr->paymentRequestItems->some(function ($item) {
            return $item->attachments->count() > 0;
        });

        if (! $hasAnyAttachment && $pr->type !== 'ca' && $pr->type !== 'pca') {
            return redirect()
                ->route($this->getReturnPath('show'), encrypt($pr->code))
                ->withDanger('At least one item must have an uploaded attachment.');
        }

        // If approval policy is enabled, check assignment
        if ($pr->isApprovalPolicyEnabled()) {
            if (! $pr->isAssignedApprover($user)) {
                throw ValidationException::withMessages([
                    'authorization' => 'You are not assigned to approve this document.',
                ]);
            }
        }

        if ($pr) {
            $review = new Review();
            $review->organization_id = $organization->id;
            $review->reviewer_id = $user->id;
            $review->creator_id = $user->id;
            $review->decision = 'approved';
            $review->reviewed_at = now();

            $pr->reviews()->save($review);

            // If approval policy is enabled, check if all approvers approved
            if ($pr->isApprovalPolicyEnabled()) {
                if (! $pr->allApproversApproved()) {
                    // Do NOT advance status yet
                } else {
                    $status = new StatusFlag([
                        'name' => ucfirst($verb),
                    ]);
                    $pr->statusFlags()->save($status);
                    Notification::send($pr->creator, new StatusChangedNotification($pr));
                }
            } else {
                // If policy is not enabled, proceed directly to uploaded status
                $status = new StatusFlag([
                    'name' => ucfirst($verb),
                ]);
                $pr->statusFlags()->save($status);
                Notification::send($pr->creator, new StatusChangedNotification($pr));
            }

            $pr->approved();

        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been $verb.");
    }

    public function batchApprove(BulkActionsRequest $request)
    {
        $this->authorize('approve', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $paymentRequests = $this->moduleClass::find($bulkids);

        $approvedCount = 0;
        $invalidStatusCount = 0;
        $notAssignedCount = 0;
        $noAttachmentFileCount = 0;
        $user = auser();

        foreach ($paymentRequests as $pr) {

            // Check if document status is "For Approval"
            if ($pr->latestStatus->name !== 'For Approval') {
                $invalidStatusCount++;
                continue; // Skip this document
            }

            // Check if approval policy is enabled and user is not assigned approver
            if ($pr->isApprovalPolicyEnabled()) {
                if (! $pr->isAssignedApprover($user)) {
                    $notAssignedCount++;
                    continue; // Skip this document
                }
            }

            $hasAnyAttachment = $pr->paymentRequestItems->some(function ($item) {
                return $item->attachments->count() > 0;
            });

            if (! $hasAnyAttachment && $pr->type !== 'ca' && $pr->type !== 'pca') {
                $noAttachmentFileCount++;
                continue; // Skip this document
            }

            $review = new Review();
            $review->organization_id = $pr->organization_id;
            $review->reviewer_id = $user->id;
            $review->creator_id = $user->id;
            $review->decision = 'approved';
            $review->reviewed_at = now();

            $pr->reviews()->save($review);

            // If approval policy is enabled, check if all approvers approved
            if ($pr->isApprovalPolicyEnabled()) {
                if (! $pr->allApproversApproved()) {
                    // Do NOT advance status yet
                } else {
                    $status = new StatusFlag([
                        'name' => 'Approved',
                    ]);
                    $pr->statusFlags()->save($status);
                    Notification::send($pr->creator, new StatusChangedNotification($pr));
                }
            } else {
                // If policy is not enabled, proceed directly to approved status
                $status = new StatusFlag([
                    'name' => 'Approved',
                ]);
                $pr->statusFlags()->save($status);
                Notification::send($pr->creator, new StatusChangedNotification($pr));
            }

            $approvedCount++;
            $pr->approved();
        }

        $message = "$this->ucModuleSingle entries approved: $approvedCount";
        $skippedDetails = [];
        if ($invalidStatusCount > 0) {
            $skippedDetails[] = "$invalidStatusCount (invalid status)";
        }
        if ($notAssignedCount > 0) {
            $skippedDetails[] = "$notAssignedCount (not assigned approver)";
        }
        if ($noAttachmentFileCount > 0) {
            $skippedDetails[] = "$noAttachmentFileCount no attachment file or link found in the document";
        }
        if (!empty($skippedDetails)) {
            $message .= ", skipped: " . implode(", ", $skippedDetails);
        }

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo($message);

    }

    public function close($cipher)
    {
        $verb = 'closed';
        $pr = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($pr) {
            $remarks = null;
            if (round($pr->relatedVoucher()->sum('pivot.amount'), 2) !== round(floatval($pr->total_amt), 2)){
                $remarks = "Closed Variance";
            }
            $status = new StatusFlag([
                'name' => ucfirst($verb),
                'remarks' => $remarks
            ]);
            $pr->review_notes = $remarks;
            $pr->save();
            $pr->statusFlags()->save($status);
            tracelog($pr, $verb);
            Notification::send($pr->creator, new StatusChangedNotification($pr));
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been $verb.");
    }

    public function review(PrfReviewRequest $request, $cipher)
    {
        $pr = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($pr) {
            $count = count($request->exp_item_group);
            switch ($pr->type) {
                case 'ca':
                    for ($i = 0; $i < $count; $i++) {
                        $pri = Liquidation::find($request->exp_item_group[$i]['pri_id']);
                        $pri->input_tax_type = $request->exp_item_group[$i]['input_tax_type'];
                        $pri->input_tax = $request->exp_item_group[$i]['input_tax'];
                        $pri->save();
                    }
                    break;
                case 'pca':
                    for ($i = 0; $i < $count; $i++) {
                        $pri = ProjectLiquidation::find($request->exp_item_group[$i]['pri_id']);
                        $pri->input_tax_type = $request->exp_item_group[$i]['input_tax_type'];
                        $pri->input_tax = $request->exp_item_group[$i]['input_tax'];
                        $pri->save();
                    }
                    break;
                default:
                    for ($i = 0; $i < $count; $i++) {
                        $pri = PaymentRequestItem::find($request->exp_item_group[$i]['pri_id']);
                        $pri->input_tax_type = $request->exp_item_group[$i]['input_tax_type'];
                        $pri->input_tax = $request->exp_item_group[$i]['input_tax'];
                        $pri->save();
                    }
                    break;
            }

            $pb = new PaymentBreakdown();
            $pb->payment_request_id = $pr->id;

            $pb->cgne = $request->cgne;
            $pb->cge = $request->cge;
            $pb->dpg = $request->dpg;
            $pb->ig = $request->ig;
            $pb->dps = $request->dps;
            $pb->srn = $request->srn;
            $pb->oth = $request->oth;
            $pb->total_purchases = $request->total_purchases;
            $pb->cgne_it = $request->cgne_it;
            $pb->cge_it = $request->cge_it;
            $pb->dpg_it = $request->dpg_it;
            $pb->ig_it = $request->ig_it;
            $pb->dps_it = $request->dps_it;
            $pb->srn_it = $request->srn_it;
            $pb->oth_it = $request->oth_it;
            $pb->total_taxes = $request->total_taxes;
            $pb->grand_total = $request->grand_total;
            if ($pr->tax_code_id) {
                $pb->ewt_amt = $request->ewt;
                $pb->total_lewt_amt = $request->lewt_amt;
                $pb->ewt_status = 'pending';
                if ($request->ewt_file) {
                    $pb->ewt_status = 'received';
                }
            }
            $pb->save();

            $status = new StatusFlag([
                'name' => 'Document Reviewed',
            ]);
            $pr->statusFlags()->save($status);
            tracelog($pr, 'reviewed');
            Notification::send($pr->creator, new StatusChangedNotification($pr));
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been reviewed");
    }

    public function destroy($id)
    {
        $pr = $this->moduleClass::organizationWide()
            ->where('id', $id)->firstOrFail();
        $this->authorize('delete', $pr, $this->moduleClass);
        $pr->delete();
        tracelog($pr, 'deleted');

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $paymentRequestss = $this->moduleClass::find($bulkids);
        foreach ($paymentRequestss as $pri) {
            if ($pri->paymentRequestItems) {
                $pri->paymentRequestItems()->delete();
            }
            $pri->delete();
            tracelog($pri, 'deleted');
        }

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function fetch(Request $request)
    {
        $entries = $this->moduleClass::organizationWide()
            ->where('type', 'ca')
            ->OrWhere('type', 'pca')
            ->doesntHave('projectCashAdvance')
            ->doesntHave('cashAdvance')
            ->get();

        return response()->json($entries);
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
        $paymentRequests = $this->moduleClass::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->whenUserHasAnyPermission(
                ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            )
            ->latest()
            ->paginate(50)
            ->withQueryString();

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('paymentRequests'));
        }

        return view(
            $this->getReturnPath('archives', 1),
            compact('breadcrumbs', 'paymentRequests')
        );
    }

    public function forceDelete($id)
    {
        $paymentRequest = $this->moduleClass::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('force-delete', $paymentRequest, $this->moduleClass);
        foreach ($paymentRequest->paymentRequestItems() as $pri) {
            $pri->withTrashed()->forceDelete();
        }
        $paymentRequest->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('force-delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $paymentRequests = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($paymentRequests as $pri) {
            $pri->paymentRequestItems()->forceDelete();
            $pri->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $pr = $this->moduleClass::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $pr, $this->moduleClass);
        $pr->restore();
        tracelog($pr, 'restored');

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry has been restored successfully!");
    }

    public function batchRestore(BulkActionsRequest $request)
    {
        $this->authorize('restore-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $paymentRequests = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($paymentRequests as $pri) {
            $pri->restore();
            tracelog($pri, 'restored');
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
        $has_voucher = $request->get('has_voucher', '');
        $has_tax_code = $request->get('has_tax_code', '');
        $requirements_satisfied = $request->get('requirements_satisfied', '');

        $exportClass = new PaymentRequestExport(
            $organization->id,
            $search,
            $startdate,
            $enddate,
            $status,
            $has_journal_entry,
            $selectedApprover,
            $selectedReviewer,
            $has_voucher,
            $has_tax_code,
            $requirements_satisfied,
            $request->get('recon_status'),
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function exportBankRecon(ExportRequest $request)
    {
        $organization = auser()->organization;

        // Filter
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

        $exportClass = new PaymentRequestReconExport(
            $organization->id,
            $search,
            $startdate,
            $enddate,
            $status
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auser(), 'local_public')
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
        $startdate = $request->get('startdate', '');
        $enddate = $request->get('enddate', '');
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $has_journal_entry = $request->get('has_journal_entry');
        $selectedApprover = $request->get('approver_select', '');
        $selectedReviewer = $request->get('reviewer_select', '');
        $has_voucher = $request->get('has_voucher', '');
        $has_tax_code = $request->get('has_tax_code', '');
        $requirements_satisfied = $request->get('requirements_satisfied', '');
        $paymentRequestIds = [];

        // If specific IDs are provided (for checked items), use them
        if ($request->has('bulkids')) {
            $paymentRequestIds = $bulkids;
        }

        // Gather PDF options from the modal (optional)
        $pdfOptions = $request->input('options', []);
        // The bulk modal posts its stamp controls as flat keys in the request BODY,
        // which getPdfRequestOptions() never sees: that reads the query string, the
        // per-document surface's channel. Normalise them to real booleans here so the
        // export classes and mergeStampConfig() never consume the raw "0"/"1" strings.
        $pdfOptions = normalizeStampFlatKeys(normalizeStampOptions($pdfOptions));

        $exportClass = new PaymentRequestZipExport(
            $organization->id,
            $search,
            $startdate,
            $enddate,
            $status,
            $has_journal_entry,
            $selectedApprover,
            $selectedReviewer,
            $has_voucher,
            $has_tax_code,
            $paymentRequestIds,
            $pdfOptions,
            $requirements_satisfied
        );

        ProcessExportZip::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_pdf_zip_export');

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo('Your ZIP export has begun and will be processed in background.');
    }

    protected function preparePdf($cipher)
    {
        $organization = $this->getOrganization();
        $pr = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->firstOrFail();
        $documentView = "portal.outflows.{$this->kbModulePlural}.document-pdf";
        $viewType = 'pdf';

        return compact('organization', 'pr', 'documentView', 'viewType');
    }

    /**
     * Generate PDF content for a payment request
     */
    private function generatePdfContent($cipher, array $pdfOptions = [])
    {
        $data = array_merge($this->preparePdf($cipher), $pdfOptions);

        // Create temporary file path
        $tempPdfPath = tempnam(sys_get_temp_dir(), 'pdf_');

        try {
            // Generate and save PDF to temporary location
            Pdf::view('_partials.displays.pdf-generation-template', $data)
                ->format('legal')
                ->margins(5, 5, 5, 5)
                ->save($tempPdfPath);

            // Read the PDF content
            $pdfContent = file_get_contents($tempPdfPath);

            return $pdfContent;
        } catch(\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error generating PDF for Payment Request {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            throw new \RuntimeException('PDF_GENERATION_FAILED');

        } finally {
            // Clean up temporary file
            if (file_exists($tempPdfPath)) {
                unlink($tempPdfPath);
            }
        }
    }

    public function viewPdf(Request $request, $cipher)
    {
        $pr = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->firstOrFail();
        $pdfOptions = getPdfRequestOptions($request, $pr);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($pr->id, $pr->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        $pdfPath = PdfCacheManager::getOrGenerate($pr->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Payment_Request-' . $pr->code . '.pdf"',
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $pr = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->firstOrFail();
        $pdfOptions = getPdfRequestOptions($request, $pr);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($pr->id, $pr->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($pr->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->download($pdfPath, "Payment_Request-{$pr->code}.pdf");
    }

    public function printPdf(Request $request, $cipher)
    {
        $pr = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->firstOrFail();
        $pdfOptions = getPdfRequestOptions($request, $pr);
        // Fold the resolved stamp config into the key. Two exports of the same
        // document that differ only in their stamp selection are different PDFs.
        $cacheKey = PdfCacheManager::getCacheKey($pr->id, $pr->updated_at)
            . '_stamp_' . $pdfOptions['stampFingerprint'];

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($pr->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher, $pdfOptions));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Payment_Request-' . $pr->code . '.pdf"',
        ]);
    }


    public function linkAdvance(Request $request, $cipher)
    {
        $pr = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        switch ($request->type) {
            case 'ca':
                $request->validate([
                    'cash_advance' => [
                        'required',
                        new DecryptAndCheckIfExists('cash_advances', 'code', 'Cash Advance not found.'),
                    ]
                ]);

                $advanceEntry = CashAdvance::where('code', decrypt($request->cash_advance))->firstOrFail();
                $advanceEntry->payment_request_id = $pr->id;
                $advanceEntry->save();

                $pr->total_amt = $advanceEntry->budget_amt;
                $pr->purpose = $advanceEntry->purpose;
                $pr->requestor = $advanceEntry->requestor;
                $pr->save();

                tracelog($pr, 'linked a cash advance');
                tracelog($advanceEntry, 'linked with payment request');
                break;
            case 'pca':
                $request->validate([
                    'cash_advance' => [
                        'required',
                        new DecryptAndCheckIfExists('project_cash_advances', 'code', 'Project Cash Advance not found.'),
                    ]
                ]);
                $advanceEntry = ProjectCashAdvance::where('code', decrypt($request->cash_advance))->firstOrFail();
                $advanceEntry->payment_request_id = $pr->id;
                $advanceEntry->save();

                $pr->total_amt = $advanceEntry->budget_amt;
                $pr->purpose = $advanceEntry->purpose;
                $pr->requestor = $advanceEntry->requestor;
                $pr->save();

                tracelog($pr, 'linked a cash advance');
                tracelog($advanceEntry, 'linked with payment request');
                break;
            default:
                return redirect()
                    ->route($this->getReturnPath('show'), $cipher)
                    ->withWarning("Invalid, type of Cash Advance.");
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been linked.");

    }

}
