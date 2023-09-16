<?php

namespace App\Http\Controllers\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\PrfReviewRequest;
use App\Http\Requests\PrfStoreRequest;
use App\Models\Activity;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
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
use App\Models\Project;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Models\Vendor;
use App\Notifications\StatusChangedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        $userSide = userSide();
        $moduleGroup = $isView ? "outflows.$this->kbModulePlural" : $this->kbModulePlural;

        return "$userSide.$moduleGroup.$redirect";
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

        $search = $request->get('search', '');
        $paymentRequests = $this->moduleClass::organizationWide()
            ->search($search)
            ->latest();

        $paymentRequests = setSessionDateRangePaginate($request, 'paymentRequests', $paymentRequests, 'request_date');

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('paymentRequests'));
        }

        return view(
            $this->getReturnPath('index', 1),
            compact('breadcrumbs', 'paymentRequests', 'search')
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

        $signatories = DefaultSignatory::organizationWide()
                ->typeWide($this->kbModulePlural)
                ->get()->sortBy('level');
        $payees = Vendor::organizationWide()->get();
        $projects = Project::all();
        $taxCodes = TaxCode::all();
        $cashAdvances = CashAdvance::organizationWide()
            ->whereStatus('uploaded')
            ->where('payment_request_id', null)->get();
        $projectCashAdvances = ProjectCashAdvance::organizationWide()
            ->whereStatus('uploaded')->get();

        if ($request->has('caid')) {
            $advanceEntry = CashAdvance::whereCode(vaultout($request->caid))->first();
            $advanceEntry = ProjectCashAdvance::whereCode(vaultout($request->caid))->first();
            $cv = CashVoucher::whereCode(vaultout($request->caid))->first();
            $chv = CheckVoucher::whereCode(vaultout($request->caid))->first();
            $pcv = PettyCashVoucher::whereCode(vaultout($request->caid))->first();
            $txv = TelexVoucher::whereCode(vaultout($request->caid))->first();
            if ($advanceEntry && $advanceEntry->payment_request_id == null) {
                if ($advanceEntry->status == 'submitted' ||
                    $advanceEntry->status == 'uploaded') {
                    $caid = $request->caid;

                    return view(
                        $this->getReturnPath('wca', 1),
                        compact('breadcrumbs', 'payees', 'caid', 'ca', 'organization', 'projects', 'signatories')
                    );
                }
            }
            if ($advanceEntry && $advanceEntry->payment_request_id == null) {
                if ($advanceEntry->status == 'submitted' || $advanceEntry->status == 'uploaded') {
                    $pcaid = $request->caid;

                    return view(
                        $this->getReturnPath('wpca', 1),
                        compact('breadcrumbs', 'pcaid', 'payees', 'pca', 'organization', 'projects', 'signatories')
                    );
                }
            }
            if ($cv && $cv->payment_request_id == null) {
                if ($cv->status == 'submitted' || $cv->status == 'uploaded') {
                    $cvid = $request->caid;

                    return view(
                        $this->getReturnPath('wcv', 1),
                        compact('breadcrumbs', 'cvid', 'payees', 'cv', 'organization', 'projects', 'cashAdvances', 'projectCashAdvances', 'taxCodes', 'signatories')
                    );
                }
            }
            if ($chv && $chv->payment_request_id == null) {
                if ($chv->status == 'submitted' || $chv->status == 'uploaded') {
                    $chvid = $request->caid;

                    return view(
                        $this->getReturnPath('wchv', 1),
                        compact('breadcrumbs', 'chvid', 'payees', 'chv', 'organization', 'projects', 'cashAdvances', 'projectCashAdvances', 'taxCodes', 'signatories')
                    );
                }
            }
            if ($pcv && $pcv->payment_request_id == null) {
                if ($pcv->status == 'submitted' || $pcv->status == 'uploaded') {
                    $pcvid = $request->caid;

                    return view(
                        $this->getReturnPath('wpcv', 1),
                        compact('breadcrumbs', 'pcvid', 'payees', 'pcv', 'organization', 'projects', 'cashAdvances', 'projectCashAdvances', 'taxCodes', 'signatories')
                    );
                }
            }
            if ($txv && $txv->payment_request_id == null) {
                if ($txv->status == 'uploaded') {
                    $txvid = $request->caid;
                }

                return view(
                    $this->getReturnPath('wyv', 1),
                    compact('breadcrumbs', 'txvid', 'payees', 'txv', 'organization', 'projects', 'cashAdvances', 'projectCashAdvances', 'taxCodes', 'signatories')
                );
            }
            if (!$advanceEntry && !$advanceEntry && !$cv && !$chv && !$pcv && !$txv) {
                return redirect()->route($this->getReturnPath('show'), $request->caid)->withDanger('Cannot create payment request for this entry.');
            }
        }

        return view(
            $this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'payees', 'cashAdvances', 'projectCashAdvances', 'taxCodes', 'projects', 'signatories')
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
            $pr->request_date = $request->request_date;
            $pr->mop = $request->mop;
            $pr->type = $request->request_type;
            $pr->req_payment_date = $request->req_payment_date;
            $pr->instructions = $request->instructions;
            $pr->payee_id = $request->vendor_id;
            $pr->tax_code_id = $request->tax_code_id;
            $pr->save();
            createSignatories($pr, $request);

            if (is_numeric($request->project)) {
                $project = Project::find($request->project);
                if (!$project) {
                    return redirect()
                        ->route($this->getReturnPath('index'))
                        ->withDanger('Invalid Project ID received');
                }
            } else {
                $project = Project::create([
                    'name' => $request->project,
                ]);
            }

            switch($request->request_type) {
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
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->project_id = $project->id;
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
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->project_id = $project->id;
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
                    $pr->requestor = $request->requestor;
                    $pr->purpose = $request->purpose;
                    $pr->project_id = $project->id;
                    $pr->total_amt = $request->total_amt_breakdown_inp;
                    $pr->save();

                    if ($request->request_type == 'ip') {
                        tracelog($pr, 'created from invoice payment');
                    }

                    if ($request->mop == 'wt') {
                        tracelog($pr, 'created from wire transfer');
                    }

                    $count = count($request->pr_item_group);
                    for ($i = 0; $i < $count; $i++) {
                        $pri = new PaymentRequestItem();
                        $pri->organization_id = $organization->id;
                        $pri->payment_request_id = $pr->id;
                        $pri->name = $request->pr_item_group[$i]['expense_item'];
                        $pri->amt = $request->pr_item_group[$i]['expense_item_amt'];
                        $pri->purpose = $request->pr_item_group[$i]['expense_item_purpose'];
                        $strFile = 'pr_item_group.' . $i . '.expense_item_file';

                        $uuid = Str::uuid();
                        $pri->save();
                        if (request()->hasFile($strFile)) {
                            $file = request()->file($strFile);
                            $filename = $pri->organization->code . '/payment-request-items/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                            $path = $filename;
                            $path = $file->storeAs('prf-items', $path);
                            $media = new MediaFile([
                                'name' => $filename,
                                'uuid' => $uuid,
                                'attachment' => $path,
                                'type' => 'ff',
                                'creator_id' => auser()->id,
                            ]);
                            $pri->attachments()->save($media);
                        }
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
                    ->route($this->getReturnPath('show'), vaultin($pr->code))
                    ->withSuccess($status->remarks);
            } else {
                $status = new StatusFlag([
                    'name' => 'For Printing',
                    'remarks' => "$this->ucModuleSingle form saved for printing",
                ]);
                $pr->statusFlags()->save($status);
                DB::commit();
                tracelog($pr, 'saved for printing');

                return redirect()
                    ->route($this->getReturnPath('show'), vaultin($pr->code))
                    ->withSuccess($status->remarks);
            }
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $pr = $this->moduleClass::organizationWide()->whereCode(vaultout($cipher))->first();
        $this->authorize('view', $pr, $this->moduleClass);

        if ($pr && $pr->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name' => 'Home'],
                ['name'=> 'Documents'],
                ['link'=> route($this->getReturnPath('index')), 'name' => "$this->ucModuleSingle Forms"],
                ['name'=>   "$this->ucModuleSingle Form details"],
            ];

            if ($pr->signatories->count() > 0) {
                $signatories = $pr->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->typeWide($this->kbModulePlural)->get()->sortBy('level');
            }
            $statuses = listStatuses('prf', $pr);
            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $pr->id)->get();

            $model = $pr;
            $cashVouchers = CashVoucher::organizationWide()->whereStatus('approved')->get();
            $checkVouchers = CheckVoucher::organizationWide()->whereStatus('approved')->get();
            $pettyCashVouchers = PettyCashVoucher::organizationWide()->whereStatus('approved')->get();
            $telexVouchers = TelexVoucher::organizationWide()->whereStatus('approved')->get();

            return view($this->getReturnPath('show', 1), compact(
                'breadcrumbs',
                'organization',
                'signatories',
                'pr',
                'cipher',
                'statuses',
                'activities',
                'cashVouchers',
                'checkVouchers',
                'pettyCashVouchers',
                'telexVouchers'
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
            ['link'=> '/', 'name' => 'Home'],
            ['name'=> 'Documents'],
            ['link'=> route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name'=> "Edit $this->ucModuleSingle Entry for $organization->name"],
        ];

        $payees = Vendor::organizationWide()->get();
        $projects = Project::all();
        $pr = $this->moduleClass::organizationWide()
            ->whereCode(vaultout($cipher))
            ->lockForUpdate()->first();
        $this->authorize('update', $pr, $this->moduleClass);

        $taxCodes = TaxCode::all();
        $cashAdvances = CashAdvance::organizationWide()->whereStatus('uploaded')->get();
        $projectCashAdvances = ProjectCashAdvance::organizationWide()->whereStatus('uploaded')->get();
        if ($pr && $pr->organization_id == auser()->active_organization_id) {
            return view(
                $this->getReturnPath('edit', 1),
                compact('breadcrumbs', 'organization', 'pr', 'payees', 'projects', 'cashAdvances', 'projectCashAdvances', 'taxCodes')
            );
        } else {
            return redirect()
                ->back()
                ->withDanger('Invalid action..');
        }
    }

    //////////////////////////////////////
    //DIFFERENT EDIT THAT RETAINS STATUS//
    //////////////////////////////////////
    public function editx(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link'=> '/', 'name' => 'Home'],
            ['name'=> 'Documents'],
            ['link'=> route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name'=> "Edit $this->ucModuleSingle Entry for $organization->name"],
        ];

        $payees = Vendor::organizationWide()->get();
        $projects = Project::all();
        $pr = $this->moduleClass::organizationWide()
            ->whereCode(vaultout($cipher))->first();
        $this->authorize('update', $pr, $this->moduleClass);

        $taxCodes = TaxCode::all();
        $cashAdvances = CashAdvance::organizationWide()
            ->whereStatus('uploaded')->get();
        $projectCashAdvances = ProjectCashAdvance::organizationWide()
            ->whereStatus('uploaded')->get();
        if ($pr && $pr->organization_id == auser()->active_organization_id) {
            return view(
                $this->getReturnPath('editx', 1),
                compact('breadcrumbs', 'organization', 'pr', 'payees', 'projects', 'cashAdvances', 'projectCashAdvances', 'taxCodes')
            );
        } else {
            return redirect()->back()
                ->withDanger('Invalid action..');
        }
    }

    public function update(PrfStoreRequest $request, $cipher)
    {
        DB::beginTransaction();
        try {
            $organization = $this->getOrganization();
            $pr = $this->moduleClass::organizationWide()
                ->where('code', vaultout($cipher))->first();
            $this->authorize('update', $pr, $this->moduleClass);
            $pr->organization_id = $organization->id;
            $pr->creator_id = auser()->id;
            $pr->request_date = $request->request_date;
            $pr->mop = $request->mop;
            $pr->type = $request->request_type;
            // $pr->status = $request->status;
            $pr->req_payment_date = $request->req_payment_date;
            $pr->instructions = $request->instructions;
            $pr->payee_id = $request->vendor_id;
            $pr->tax_code_id = $request->tax_code_id;
            $pr->save();

            if (is_numeric($request->project)) {
                $project = Project::find($request->project);
                if (!$project) {
                    return redirect()
                        ->route($this->getReturnPath('index'))
                        ->withDanger('Invalid Project ID received');
                }
            } else {
                $project = Project::create([
                    'name' => $request->project,
                ]);
            }

            switch($request->request_type) {
                case 'ca':
                    $advanceEntry = CashAdvance::find($request->cash_advance_id);
                    $advanceEntry->payment_request_id = $pr->id;
                    $advanceEntry->save();

                    $pr->total_amt = $advanceEntry->budget_amt;
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->project_id = $project->id;
                    $pr->save();

                    tracelog($pr, 'created from cash advance');
                    tracelog($advanceEntry, 'linked with payment request');
                    break;
                case 'pca':
                    $advanceEntry = ProjectCashAdvance::find($request->project_cash_advance_id);
                    $advanceEntry->payment_request_id = $pr->id;
                    $advanceEntry->save();

                    $pr->total_amt = $advanceEntry->budget_amt;
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->project_id = $project->id;
                    $pr->save();

                    tracelog($pr, 'created from project cash advance');
                    tracelog($advanceEntry, 'linked with payment request');
                    break;
                default:
                    $pr->requestor = $request->requestor;
                    $pr->purpose = $request->purpose;
                    $pr->project_id = $project->id;
                    $pr->total_amt = $request->total_amt_breakdown_inp;
                    $pr->save();

                    if ($request->request_type == 'ip') {
                        tracelog($pr, 'created from invoice payment');
                    }

                    if ($request->mop == 'wt') {
                        tracelog($pr, 'created from wire transfer');
                    }

                    // Get the IDs of the PaymentRequestItem that are included in the request
                    $particularIds = collect($request->pr_item_group)
                        ->pluck('particular_id')
                        ->filter();

                    // Delete the PaymentRequestItem that are not in the request
                    PaymentRequestItem::where('payment_request_id', $pr->id)
                        ->whereNotIn('id', $particularIds)
                        ->delete();
                    $count = count($request->pr_item_group);
                    for ($i = 0; $i < $count; $i++) {
                        $pri = PaymentRequestItem::updateOrCreate(
                            ['id' => $request->pr_item_group[$i]['particular_id'] ?? ''],
                            [
                                'organization_id' => $organization->id,
                                'payment_request_id' => $pr->id,
                                'name' => $request->pr_item_group[$i]['expense_item'],
                                'amt' => $request->pr_item_group[$i]['expense_item_amt'],
                                'purpose' => $request->pr_item_group[$i]['expense_item_purpose'],
                            ]
                        );

                        $strFile = 'pr_item_group.' . $i . '.expense_item_file';
                        $uuid = Str::uuid();
                        $pri->save();
                        if ($request->has($strFile)) {
                            $file = request()->file($strFile);
                            $filename = $pri->organization->code . '/payment-request-items/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                            $path = $filename;
                            $path = $file->storeAs('prf-items', $path);
                            $media = new MediaFile([
                                'name' => $filename,
                                'uuid' => $uuid,
                                'attachment' => $path,
                                'type' => 'ff',
                                'creator_id' => auser()->id,
                            ]);
                            $pri->attachments()->save($media);
                        }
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
                    ->route($this->getReturnPath('show'), vaultin($pr->code))
                    ->withSuccess($status->remarks);
            } else {
                $status = new StatusFlag([
                    'name' => 'For Printing',
                    'remarks' => "$this->ucModuleSingle form saved for printing",
                ]);
                $pr->statusFlags()->save($status);
                DB::commit();
                tracelog($pr, 'saved for printing');

                return redirect()
                    ->route($this->getReturnPath('show'), vaultin($pr->code))
                    ->withSuccess($status->remarks);
            }
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    //////////////////////////////////////
    //DIFFERENT EDIT THAT RETAINS STATUS//
    //////////////////////////////////////
    public function updatex(PrfStoreRequest $request, $cipher)
    {
        DB::beginTransaction();
        try {
            $organization = $this->getOrganization();
            $pr = $this->moduleClass::organizationWide()
                ->where('code', vaultout($cipher))->first();
            $this->authorize('update', $pr, $this->moduleClass);
            $pr->organization_id = $organization->id;
            $pr->creator_id = auser()->id;
            $pr->request_date = $request->request_date;
            $pr->mop = $request->mop;
            $pr->type = $request->request_type;
            $pr->req_payment_date = $request->req_payment_date;
            $pr->instructions = $request->instructions;
            $pr->payee_id = getPayee($request->payee);
            $pr->tax_code_id = $request->tax_code_id;
            $pr->save();

            if (is_numeric($request->project)) {
                $project = Project::find($request->project);
                if (!$project) {
                    return redirect()
                        ->route($this->getReturnPath('index'))
                        ->withDanger('Invalid Project ID received');
                }
            } else {
                $project = Project::create([
                    'name' => $request->project,
                ]);
            }

            switch($request->request_type) {
                case 'ca':
                    $advanceEntry = CashAdvance::find($request->cash_advance_id);
                    $advanceEntry->payment_request_id = $pr->id;
                    $advanceEntry->save();

                    $pr->total_amt = $advanceEntry->budget_amt;
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->project_id = $project->id;
                    $pr->save();

                    tracelog($pr, 'created from cash advance');
                    tracelog($advanceEntry, 'linked with payment request');
                    break;
                case 'pca':
                    $advanceEntry = ProjectCashAdvance::find($request->project_cash_advance_id);
                    $advanceEntry->payment_request_id = $pr->id;
                    $advanceEntry->save();

                    $pr->total_amt = $advanceEntry->budget_amt;
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->project_id = $project->id;
                    $pr->save();

                    tracelog($pr, 'created from project cash advance');
                    tracelog($advanceEntry, 'linked with payment request');
                    break;
                default:
                    $pr->requestor = $request->requestor;
                    $pr->purpose = $request->purpose;
                    $pr->project_id = $project->id;
                    $pr->total_amt = $request->total_amt_breakdown_inp;
                    $pr->save();

                    if ($request->request_type == 'ip') {
                        tracelog($pr, 'created from invoice payment');
                    }

                    if ($request->mop == 'wt') {
                        tracelog($pr, 'created from wire transfer');
                    }

                    // Get the IDs of the PaymentRequestItem that are included in the request
                    $particularIds = collect($request->pr_item_group)
                        ->pluck('particular_id')
                        ->filter();

                    // Delete the PaymentRequestItem that are not in the request
                    PaymentRequestItem::where('payment_request_id', $pr->id)
                        ->whereNotIn('id', $particularIds)
                        ->delete();
                    $count = count($request->pr_item_group);
                    for ($i = 0; $i < $count; $i++) {
                        $pri = PaymentRequestItem::updateOrCreate(
                            ['id' => $request->pr_item_group[$i]['particular_id'] ?? ''],
                            [
                                'organization_id' => $organization->id,
                                'payment_request_id' => $pr->id,
                                'name' => $request->pr_item_group[$i]['expense_item'],
                                'amt' => $request->pr_item_group[$i]['expense_item_amt'],
                                'purpose' => $request->pr_item_group[$i]['expense_item_purpose'],
                            ]
                        );

                        $strFile = 'pr_item_group.' . $i . '.expense_item_file';
                        $uuid = Str::uuid();
                        $pri->save();
                        if ($request->has($strFile)) {
                            $file = request()->file($strFile);
                            $filename = $pri->organization->code . '/payment-request-items/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                            $path = $filename;
                            $path = $file->storeAs('prf-items', $path);
                            $media = new MediaFile([
                                'name' => $filename,
                                'uuid' => $uuid,
                                'attachment' => $path,
                                'type' => 'ff',
                                'creator_id' => auser()->id,
                            ]);
                            $pri->attachments()->save($media);
                        }
                    }
                    break;
            }
            DB::commit();

            return redirect()
                ->route($this->getReturnPath('show'), vaultin($pr->code))
                ->withSuccess("Successfully updated the $this->ucModuleSingle entry");
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function submit($cipher)
    {
        $pr = $this->moduleClass::whereCode(vaultout($cipher))->firstOrFail();
        if ($pr && $pr->creator_id == auser()->id) {
            $status = new StatusFlag([
                'name' => 'For Printing',
                'remarks' => "$this->ucModuleSingle form saved for printing",
            ]);
            $pr->statusFlags()->save($status);
            $pr->save();
            tracelog($pr, 'saved for printing');
            Notification::send($pr->creator, new StatusChangedNotification($pr));
        }

        return redirect()
            ->route($this->getReturnPath('show'), vaultin($pr->code))
            ->withSuccess("$this->ucModuleSingle Entry has been submitted for printing.");
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        DB::beginTransaction();
        try {
            $pr = $this->moduleClass::whereCode(vaultout($cipher))->firstOrFail();
            if ($pr && $pr->creator_id == auser()->id) {
                $uuid = Str::uuid();
                if (request()->hasFile('entity_upload_file')) {
                    $prff = $pr->attachments()->whereType('ff')->first();
                    if ($prff && Storage::disk('attachments')->exists($prff->attachment)) {
                        Storage::disk('attachments')->delete($prff->attachment);
                    }

                    $file = request()->file('entity_upload_file');
                    $filename = $pr->organization->code . '/payment-requests/ff/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'ff',
                        'creator_id' => auser()->id,
                    ]);
                    $pr->attachments()->save($media);
                }
                $pr->save();
                DB::commit();

                $status = new StatusFlag([
                    'name' => 'Approved/Uploaded PDF',
                ]);
                $pr->statusFlags()->save($status);
                tracelog($pr, 'uploaded with form pdf');
                Notification::send($pr->creator, new StatusChangedNotification($pr));
            }

            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withSuccess("$this->ucModuleSingle form file has been uploaded.");
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function uploadwt(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);

        DB::beginTransaction();
        try {
            $pr = $this->moduleClass::whereCode(vaultout($cipher))->firstOrFail();
            if ($pr && $pr->creator_id == auser()->id) {
                $uuid = Str::uuid();
                if (request()->hasFile('entity_upload_file')) {
                    $prff = $pr->getWtFile();
                    if ($prff && Storage::disk('attachments')->exists($prff->attachment)) {
                        Storage::disk('attachments')->delete($prff->attachment);
                    }

                    $file = request()->file('entity_upload_file');
                    $filename = $pr->organization->code . '/payment-requests/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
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

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function release(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);

        DB::beginTransaction();
        try {
            $pr = $this->moduleClass::whereCode(vaultout($cipher))->firstOrFail();
            if ($pr && $pr->creator_id == auser()->id) {
                $uuid = Str::uuid();
                if (request()->hasFile('entity_upload_file')) {
                    $prff = $pr->getEwtFile();
                    if ($prff && Storage::disk('attachments')->exists($prff->attachment)) {
                        Storage::disk('attachments')->delete($prff->attachment);
                    }

                    $file = request()->file('entity_upload_file');
                    $filename = $pr->organization->code . '/payment-requests/sf/' . str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                    $path = $filename;
                    $path = $file->storeAs('attachments', $path);
                    $media = new MediaFile([
                        'name' => $filename,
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

            return redirect()->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function approve($cipher)
    {
        $pr = $this->moduleClass::whereCode(vaultout($cipher))->firstOrFail();
        if ($pr) {
            $status = new StatusFlag([
                'name' => 'Closed',
            ]);
            $pr->statusFlags()->save($status);
            tracelog($pr, 'approved and closed');
            Notification::send($pr->creator, new StatusChangedNotification($pr));
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been approved.");
    }

    public function review(PrfReviewRequest $request, $cipher)
    {
        $pr = $this->moduleClass::whereCode(vaultout($cipher))->firstOrFail();
        if ($pr) {
            $count = count($request->exp_item_group);
            switch($pr->type) {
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
                ->where('id', $id)->first();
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

    public function archives(Request $request)
    {
        $this->authorize('archive', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link'=> route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "$this->ucModuleSingle Archives for $organization->name"],
        ];
        $search = $request->get('search', '');
        $paymentRequests = $this->moduleClass::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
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
}
