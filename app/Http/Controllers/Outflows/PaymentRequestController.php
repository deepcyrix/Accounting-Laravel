<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\PaymentRequestExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\PrfReviewRequest;
use App\Http\Requests\PrfStoreRequest;
use App\Jobs\ProcessExport;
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
use App\Models\Outflows\Voucher;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Notifications\StatusChangedNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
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
        $paymentRequests = $this->moduleClass::organizationWide()
            ->with([
                'moneyable.currency',
                'payee',
                'statusFlags',
                'project',
                'creator',
            ])
            ->sortable()
            ->statusSort($status, $listedStatus)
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
            ->whereStatus('uploaded')
            ->whereNull('payment_request_id')->get();
        $projectCashAdvances = ProjectCashAdvance::organizationWide()
            ->whereStatus('uploaded')
            ->whereNull('payment_request_id')->get();

        if ($request->has('caid') && $request->has('model_type')) {
            $code = decrypt($request->caid);
            $modelType = $request->model_type ? decrypt($request->model_type) : null;

            $modelTypeMapping = [
                'CashAdvance' => CashAdvance::class,
                'ProjectCashAdvance' => ProjectCashAdvance::class,
                'CashVoucher' => CashVoucher::class,
                'CheckVoucher' => CheckVoucher::class,
                'PettyCashVoucher' => PettyCashVoucher::class,
                'TelexVoucher' => TelexVoucher::class,
                'Voucher' => Voucher::class,
            ];

            if (array_key_exists($modelType, $modelTypeMapping)) {
                $model = $modelTypeMapping[$modelType]::whereCode($code)->first();
                $kebab = Str::kebab($modelType);

                if ($model && $model->payment_request_id == null) {
                    if ($model->status == 'submitted' || $model->status == 'uploaded') {
                        return view(
                            $this->getReturnPath("with-$kebab", 1),
                            compact('breadcrumbs', 'model', 'cashAdvances', 'projectCashAdvances', 'taxCodes', 'organization')
                        );
                    }
                }
            } else {
                return redirect()
                    ->back()
                    ->withDanger("Cannot create $this->ucModuleSingle for this entry.");
            }
        }

        return view(
            $this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'cashAdvances', 'projectCashAdvances', 'taxCodes')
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
            $pr->project_id = $request->project_id;
            $pr->save();
            createSignatories($pr, $request);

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
                        $pri->save();

                        $uuid = Str::uuid();
                        $obfusedEntryCode = obfuscate($pr->code);
                        $strFile = 'pr_item_group.'.$i.'.expense_item_file';
                        if (request()->hasFile($strFile)) {
                            $file = request()->file($strFile);
                            $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                            $filename = obfuscate($pr->organization->code)."/payment-request-items/$obfusedEntryCode/sf/".$basicName;
                            $path = $filename;
                            storeSftpFile($path, $file);

                            $media = new MediaFile([
                                'name' => $basicName,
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
                    ->route($this->getReturnPath('show'), encrypt($pr->code))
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
                    ->route($this->getReturnPath('show'), encrypt($pr->code))
                    ->withSuccess($status->remarks);
            }
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->back()
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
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
                ['name' => "$this->ucModuleSingle Form details"],
            ];

            if ($pr->signatories->count() > 0) {
                $signatories = $pr->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->typeWide($this->kbModulePlural)->get()->sortBy('level');
            }
            $statuses = listStatuses('prf', $pr);
            $currentStatus = $pr->currentStatus();

            //Preparing statuses for step progress display
            $steps = [];
            $statuses = [
                'Draft' => 'Draft',
                'For Printing' => 'For Approval',
                'Uploaded PDF' => 'Uploaded PDF',
                'Approved' => 'Approved',
                'Closed' => 'Closed',
            ];

            foreach ($statuses as $status => $display) {
                $steps[] = [
                    'status' => $status,
                    'date' => humanify($pr->getStatus($status)?->created_at),
                    'display' => $display,
                ];
            }

            if (auser()->type == 'deepend') {
                $additionalSteps = [
                    ['status' => 'Document Reviewed', 'display' => 'Doc reviewed'],
                    ['status' => 'EWT File Uploaded', 'display' => 'With EWT File'],
                ];

                foreach ($additionalSteps as $step) {
                    $step['date'] = humanify($pr->getStatus($step['status'])?->created_at);
                    $steps[] = $step;
                }
            }

            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $pr->id)->get();

            $model = $pr;
            $cashVouchers = CashVoucher::organizationWide()
                ->whereStatus('approved')->get();
            $checkVouchers = CheckVoucher::organizationWide()
                ->whereStatus('approved')->get();
            $pettyCashVouchers = PettyCashVoucher::organizationWide()
                ->whereStatus('approved')->get();
            $telexVouchers = TelexVoucher::organizationWide()
                ->whereStatus('approved')->get();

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
        $cashAdvances = CashAdvance::organizationWide()->whereStatus('uploaded')->get();
        $projectCashAdvances = ProjectCashAdvance::organizationWide()->whereStatus('uploaded')->get();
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

    //////////////////////////////////////
    //DIFFERENT EDIT THAT RETAINS STATUS//
    //////////////////////////////////////
    public function editx(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Edit $this->ucModuleSingle Entry for $organization->name"],
        ];

        $pr = $this->moduleClass::organizationWide()
            ->whereCode(decrypt($cipher))->first();
        $this->authorize('update', $pr, $this->moduleClass);

        $taxCodes = TaxCode::all();
        $cashAdvances = CashAdvance::organizationWide()
            ->whereStatus('uploaded')->get();
        $projectCashAdvances = ProjectCashAdvance::organizationWide()
            ->whereStatus('uploaded')->get();
        if ($pr && $pr->organization_id == auser()->active_organization_id) {
            return view(
                $this->getReturnPath('editx', 1),
                compact('breadcrumbs', 'organization', 'pr', 'cashAdvances', 'projectCashAdvances', 'taxCodes')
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
                ->where('code', decrypt($cipher))
                ->lockForUpdate()->first();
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
            $pr->project_id = $request->project_id;
            $pr->save();
            createSignatories($pr, $request);

            switch ($request->request_type) {
                case 'ca':
                    $advanceEntry = CashAdvance::find($request->cash_advance_id);
                    $advanceEntry->payment_request_id = $pr->id;
                    $advanceEntry->save();

                    $pr->total_amt = $advanceEntry->budget_amt;
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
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
                    $pr->save();

                    tracelog($pr, 'created from project cash advance');
                    tracelog($advanceEntry, 'linked with payment request');
                    break;
                default:
                    $pr->requestor = $request->requestor;
                    $pr->purpose = $request->purpose;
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

                        $strFile = 'pr_item_group.'.$i.'.expense_item_file';
                        $uuid = Str::uuid();
                        $obfusedEntryCode = obfuscate($pr->code);
                        $pri->save();
                        if ($request->has($strFile)) {
                            $file = request()->file($strFile);
                            $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                            $filename = obfuscate($pr->organization->code)."/payment-request-items/$obfusedEntryCode/sf/".$basicName;
                            $path = $filename;
                            storeSftpFile($path, $file);

                            $media = new MediaFile([
                                'name' => $basicName,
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
                    ->route($this->getReturnPath('show'), encrypt($pr->code))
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
                    ->route($this->getReturnPath('show'), encrypt($pr->code))
                    ->withSuccess($status->remarks);
            }
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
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
                ->where('code', decrypt($cipher))
                ->lockForUpdate()->first();
            $this->authorize('update', $pr, $this->moduleClass);
            $pr->organization_id = $organization->id;
            $pr->creator_id = auser()->id;
            $pr->request_date = $request->request_date;
            $pr->mop = $request->mop;
            $pr->type = $request->request_type;
            $pr->req_payment_date = $request->req_payment_date;
            $pr->instructions = $request->instructions;
            $pr->payee_id = $request->vendor_id;
            $pr->tax_code_id = $request->tax_code_id;
            $pr->project_id = $request->project_id;
            $pr->save();
            createSignatories($pr, $request);

            switch ($request->request_type) {
                case 'ca':
                    $advanceEntry = CashAdvance::find($request->cash_advance_id);
                    $advanceEntry->payment_request_id = $pr->id;
                    $advanceEntry->save();

                    $pr->total_amt = $advanceEntry->budget_amt;
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->save();

                    tracelog($pr, 'created from cash advance');
                    tracelog($advanceEntry, 'inked with payment request');
                    break;
                case 'pca':
                    $advanceEntry = ProjectCashAdvance::find($request->project_cash_advance_id);
                    $advanceEntry->payment_request_id = $pr->id;
                    $advanceEntry->save();

                    $pr->total_amt = $advanceEntry->budget_amt;
                    $pr->purpose = $advanceEntry->purpose;
                    $pr->requestor = $advanceEntry->requestor;
                    $pr->save();

                    tracelog($pr, 'created from project cash advance');
                    tracelog($advanceEntry, 'linked with payment request');
                    break;
                default:
                    $pr->requestor = $request->requestor;
                    $pr->purpose = $request->purpose;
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

                        $strFile = 'pr_item_group.'.$i.'.expense_item_file';
                        $uuid = Str::uuid();
                        $obfusedEntryCode = obfuscate($pr->code);
                        $pri->save();
                        if ($request->has($strFile)) {
                            $file = request()->file($strFile);
                            $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                            $filename = obfuscate($pr->organization->code)."/payment-request-items/$obfusedEntryCode/sf/".$basicName;
                            $path = $filename;
                            storeSftpFile($path, $file);

                            $media = new MediaFile([
                                'name' => $basicName,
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
                ->route($this->getReturnPath('show'), encrypt($pr->code))
                ->withSuccess("Successfully updated the $this->ucModuleSingle entry");
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
        }
    }

    public function submit($cipher)
    {
        $pr = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($pr) {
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
            ->route($this->getReturnPath('show'), encrypt($pr->code))
            ->withSuccess("$this->ucModuleSingle Entry has been submitted for printing.");
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        DB::beginTransaction();
        try {
            $pr = $this->moduleClass::whereCode(decrypt($cipher))
                ->lockForUpdate()->firstOrFail();
            if ($pr) {
                $uuid = Str::uuid();
                $obfusedEntryCode = obfuscate($pr->code);
                if (request()->hasFile('entity_upload_file')) {
                    $prff = $pr->attachments()->whereType('ff')->first();
                    if ($prff && sftpFileExists($prff->attachment)) {
                        deleteSftpFile($prff->attachment);
                    }
                    $file = request()->file('entity_upload_file');
                    $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                    $filename = obfuscate($pr->organization->code)."/payment-requests/$obfusedEntryCode/ff/".$basicName;
                    $path = $filename;
                    storeSftpFile($path, $file);

                    $media = new MediaFile([
                        'name' => $basicName,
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
                    'name' => 'Uploaded PDF',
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
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
        }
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

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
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

            return redirect()->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
        }
    }

    public function approve($cipher)
    {
        $verb = 'approved';
        $pr = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($pr) {
            $status = new StatusFlag([
                'name' => ucfirst($verb),
            ]);
            $pr->statusFlags()->save($status);
            $pr->approved(); // Fire event approved for Observer class
            Notification::send($pr->creator, new StatusChangedNotification($pr));
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been $verb.");
    }

    public function close($cipher)
    {
        $verb = 'closed';
        $pr = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($pr) {
            $remarks = null;
            if ($pr->relatedVoucher()->sum('pivot.amount') !== $pr->total_amt){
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

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }
        $status = session('status') ?? null;

        ProcessExport::dispatch(new PaymentRequestExport($organization->id, $startdate, $enddate, $status), $request->file_name, auth()->user(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
