<?php

namespace App\Http\Controllers\Outflows;

use App\Helpers\BIR2307Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Outflows\AttachPrfRequest;
use App\Http\Requests\Vouchers\BaseVoucherFormRequest;
use App\Models\Activity;
use App\Models\Approver;
use App\Models\Bank;
use App\Models\DefaultSignatory;
use App\Models\DisbursementSetting;
use App\Models\MediaFile;
use App\Models\Core\Review;
use App\Models\Funds\Custodian;
use App\Models\Outflows\PaymentRequest;
use App\Models\StatusFlag;
use App\Models\User;
use App\Models\Vendor;
use App\Notifications\StatusChangedNotification;
use App\Rules\DecryptAndCheckIfExists;
use App\Services\PdfCacheManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;
use Spatie\LaravelPdf\Facades\Pdf;

class BaseVoucherController extends Controller
{
    protected $moduleClass;

    protected $subModuleClass;

    protected $moduleRequestClass;

    protected $kbModulePlural;

    protected $ucModulePlural;

    protected $ucModuleSingle;

    protected $mop; // Mode Of Payment

    protected function setModuleName($kbModulePlural)
    {
        $classPrefix = 'App\Models\Outflows\\';
        $requestClassPrefix = 'App\Http\Requests\Vouchers\\';
        $this->kbModulePlural = $kbModulePlural;
        $this->moduleClass = $classPrefix.kebabToPascal($this->kbModulePlural);
        $this->subModuleClass = $classPrefix.kebabToSubModule($this->kbModulePlural).'Item';
        $this->moduleRequestClass = $requestClassPrefix.
            kebabToPascal($this->kbModulePlural).'StoreRequest';
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);

        switch ($this->ucModuleSingle) {
            case "Check Voucher":
                $this->mop = 'chv';
                break;
            case "Petty Cash Voucher":
                $this->mop = "pcv";
                break;
            case "Telex Voucher":
                $this->mop = "txv";
                break;
            case "Voucher":
                $this->mop = "wt";
                break;
            default:
                $this->mop = "cav";
        }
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

    private function getVoucherField()
    {
        return kebabToSnake($this->kbModulePlural).'_id';
    }

    public function index(Request $request)
    {
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => "$this->ucModulePlural for $organization->name"],
        ];

        $listedStatus = listStatuses('cash-vouchers', null);

        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $selectedApprover = $request->get('approver_select', '');
        $selectedReviewer = $request->get('reviewer_select', '');
        $has_reviewer = $request->get('has_reviewer', '');
        $has_approver = $request->get('has_approver', '');

        $vouchers = $this->moduleClass::organizationWide()
            ->with([
                'moneyable.currency',
                'payee',
                'creator',
                'organization',
            ])
            ->sortable()
            ->search($search)
            ->statusSort($status, $listedStatus)
            ->journalEntryFilter($request->has_journal_entry, 'total_amt')
            ->bankReconStatus($request->get('recon_status'), 'total_amt')
            ->whenUserHasAnyPermission(
                ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            )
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
            ->when($selectedApprover, function ($query) use($selectedApprover) {
                $user = User::findOrFail($selectedApprover);
                $query->assignedToUser($user, 'approver');
            })
            ->when($selectedReviewer, function ($query) use($selectedReviewer) {
                $user = User::findOrFail($selectedReviewer);
                $query->assignedToUser($user, 'reviewer');
            })
            ->latest();

        $vouchers = setSessionDateRangePaginate($request, 'vouchers', $vouchers, 'date');

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('vouchers'));
        }

        return view(
            $this->getReturnPath('index', 1),
            compact('breadcrumbs', 'vouchers', 'search', 'listedStatus')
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
            ['name' => "Create $this->ucModuleSingle Entry for $organization->name"],
        ];
        // $payees = Vendor::organizationWide()->get();

        $payees = collect([]);

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode(decrypt($request->prid))->first();
            $prid = $pr->id;
        }

        $banks = null;
        if ($this->kbModulePlural == 'check-vouchers') {
            $banks = Bank::all()
                ->mapWithKeys(fn($b) => [$b->id => $b->name])->toArray();
        }

        $maxAmounts = [
            'cash-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'cav')->first()?->amount,
            'check-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'chv')->first()?->amount,
            'petty-cash-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'pcv')->first()?->amount,
            'telex-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'txv')->first()?->amount,
            'vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'dbv')->first()?->amount,
        ];

        $maxDisbursementAmt = $maxAmounts[$this->kbModulePlural] ?? 999999;

        $approvers = null;
        $custodians = null;
        $receivers = null;
        if ($this->kbModulePlural == 'petty-cash-vouchers') {
            $approvers = Approver::organizationWide()
                ->select(['id', 'name'])->get();
            $custodians = Custodian::organizationWide()
                ->select(['id', 'name'])->get();
            $receivers = $organization->users()->get();
        }

        return view(
            $this->getReturnPath('create', 1),
            compact(
                'breadcrumbs',
                'organization',
                'payees',
                'prid',
                'pr',
                'banks',
                'approvers',
                'custodians',
                'receivers',
                'maxDisbursementAmt'
            )
        );
    }

    public function store(BaseVoucherFormRequest $request)
    {
        // $request->validate((new $this->moduleRequestClass())->rules($request), (new $this->moduleRequestClass())->messages());
        $this->authorize('create', $this->moduleClass);
        DB::beginTransaction();

        try {

            $organization = $this->getOrganization();
            $voucher = new $this->moduleClass();

            // $voucher->payment_request_id = $request->prid ?? null;

            $voucher->organization_id = $organization->id;
            $voucher->creator_id = auser()->id;
            $voucher->code_optional = $request->code_optional;
            $voucher->date = $request->request_date;
            $voucher->invoice_date = $request->invoice_date;

            if ($request->payor) {
                $voucher->payor = $request->payor;
            }

            if ($this->kbModulePlural == 'petty-cash-vouchers') {
                $voucher->payor = $request->payment_releaser;

                $voucher->payment_releaser = $request->payment_releaser;
                $voucher->released_payment_by = ($request->released_payment_by === 'custom'
                    && !is_null($request->released_payment_by))
                    ? null
                    : deobfuscate($request->released_payment_by);

                $voucher->payment_approver = $request->payment_approver;
                $voucher->approved_payment_by = ($request->approved_payment_by === 'custom'
                    && !is_null($request->approved_payment_by))
                    ? null
                    : deobfuscate($request->approved_payment_by);

                $voucher->payment_receiver = $request->payment_receiver;
                $voucher->received_payment_by = ($request->received_payment_by === 'custom'
                    && !is_null($request->received_payment_by))
                    ? null
                    : deobfuscate($request->received_payment_by);
            }

            if (Schema::hasColumn($voucher->getTable(), 'receiver')) {
                $voucher->receiver = $request->receiver;
            }

            if (Schema::hasColumn($voucher->getTable(), 'received_from')) {
                $voucher->received_from = $request->received_from;
            }

            if ($request->address) {
                $voucher->address = $request->address;
            }

            $voucher->payee_id = $request->vendor_id;

            // Special conditions and columns for check vouchers
            if ($this->kbModulePlural == 'check-vouchers') {
                $voucher->bank_id = $request->bank_id;
                $voucher->check_num = $request->check_num;
                $voucher->check_date = $request->check_date;

                // if ($request->status === 'submitted') {
                //     if (
                //         empty($voucher->bank_id) ||
                //         empty($voucher->check_num) ||
                //         empty($voucher->check_date) ||
                //         empty($voucher->receiver)
                //     ) {
                //         throw \Illuminate\Validation\ValidationException::withMessages([
                //             'bank_id'    => 'Bank is required before setting to For Approval.',
                //             'check_num'  => 'Check number is required before setting to For Approval.',
                //             'check_date' => 'Check date is required before setting to For Approval.',
                //             'receiver'   => 'Receiver is required before setting to For Approval.',
                //         ]);
                //     }
                // }
            }

            $voucher->total_amt = $request->total_amt;
            $voucher->ewt = $request->ewt ?? 0;
            $voucher->remarks = $request->remarks;
            $itemTaxCodeIds = collect($request->input('cv_item_group', []))
                ->pluck('tax_code_id')
                ->filter()
                ->unique()
                ->values();
            $voucher->tax_code_id = $request->tax_code_id
                ?? ($itemTaxCodeIds->count() === 1 ? $itemTaxCodeIds->first() : null);
            $voucher->organization_branch_id = $request->organization_branch_id;
            // $voucher->status = $request->status;

            // VAT Breakdown
            $voucher->total_vat_inc = $request->subtotal_amount;
            $voucher->vatable = $request->vat_sales;
            $voucher->vatz = $request->vat_zero_rated;
            $voucher->vatx = $request->vat_exempt;
            $voucher->non_vat = $request->non_vat;
            $voucher->total_vat_ex = $request->subtotal_sales;
            $voucher->vat = $request->vat;
            $voucher->less_adjustment = $request->less_adjustment;
            $voucher->total_lewt = $request->total_lewt;

            // Address
            $voucher->address_id = $request->selected_vendor_address_id;
            $voucher->save();
            $this->setFlags($voucher, $request, '', date('Y-m-d H:i:s'));
            createSignatories($voucher, $request);

            if ($request->prid) {
                $paymentRequest = PaymentRequest::findOrFail($request->prid);
                $voucher->paymentRequests()->attach($request->prid, ['amount' => $voucher->total_amt]);
                // if ($paymentRequest->bankTransactions->count() > 0) {
                //     foreach ($paymentRequest->bankTransactions as $bankTransaction) {
                //         $allocatedAmount = min($bankTransaction->pivot->allocated_amount, floatval($voucher->getAmount()));

                //         $voucher->bankTransactions()->attach(
                //             $bankTransaction,
                //             [
                //                 'outstanding_amount' => $bankTransaction->pivot->outstanding_amount,
                //                 'allocated_amount' => $allocatedAmount
                //             ]
                //         );
                //     }
                // }
            }

            $voucherField = $this->getVoucherField();
            $count = count($request->cv_item_group);

            foreach ($request->cv_item_group as $item) {
                $ci = new $this->subModuleClass();
                $ci->organization_id = $organization->id;
                $ci->$voucherField = $voucher->id;
                $ci->name = $item['particular_item'];
                $ci->amt = $item['particular_amt'];
                $ci->vat_type = $item['vat_type'];
                $ci->tax_code_id = $item['tax_code_id'] ?? null;
                $ci->save();
            }

            if ($voucher->latestStatus->name == 'draft') {
                $voucher->drafted_date = date('Y-m-d H:i:s');
                $voucher->save();
                tracelog($voucher, 'drafted');
            } else {
                // $voucher->submitted_date = date('Y-m-d H:i:s');
                // $voucher->save();
                tracelog($voucher, 'review');
            }
            DB::commit();
            $status_msg = [
                'draft' => "$this->ucModuleSingle entry saved as draft!",
                'submitted' => "$this->ucModuleSingle entry saved and is saved for printing!",
            ];

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($voucher->code))
                ->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            \Illuminate\Support\Facades\Log::error(
                "Voucher Store Transaction Error: {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );
            report($e);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong while creating the entry. No changes were saved. Please contact your system administrator.");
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

        // $payees = Vendor::organizationWide()->get();

        $payees = collect([]);

        $pr = null;
        $prid = null;
        if ($request->prid) {
            $pr = PaymentRequest::whereCode(decrypt($request->prid))->first();
            $prid = $pr->id;
        }

        $banks = null;
        if ($this->kbModulePlural == 'check-vouchers') {
            $banks = Bank::all()
                ->mapWithKeys(fn($b) => [$b->id => $b->name])->toArray();
        }

        $maxAmounts = [
            'cash-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'cav')->first()?->amount,
            'check-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'chv')->first()?->amount,
            'petty-cash-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'pcv')->first()?->amount,
            'telex-vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'txv')->first()?->amount,
            'vouchers' => DisbursementSetting::organizationWide()
                ->where('type', 'dbv')->first()?->amount,
        ];

        $maxDisbursementAmt = $maxAmounts[$this->kbModulePlural] ?? 999999;

        $approvers = null;
        $custodians = null;
        $receivers = null;
        if ($this->kbModulePlural == 'petty-cash-vouchers') {
            $approvers = Approver::organizationWide()
                ->select(['id', 'name'])->get();
            $custodians = Custodian::organizationWide()
                ->select(['id', 'name'])->get();
            $receivers = $organization->users()->get();
        }

        $voucher = $this->moduleClass::organizationWide()
            ->whereCode(decrypt($cipher))
            ->first();
        $this->authorize('update', $voucher, $this->moduleClass);

        if ($voucher && $voucher->organization_id == auser()->active_organization_id) {
            return view(
                $this->getReturnPath('edit', 1),
                compact('breadcrumbs', 'organization', 'payees', 'prid', 'pr', 'banks', 'voucher', 'approvers', 'custodians', 'receivers', 'maxDisbursementAmt')
            );
        } else {
            return redirect()->back()
                ->withDanger('Invalid action..');
        }
    }

    public function update(BaseVoucherFormRequest $request, $cipher, bool $logActivity = true)
    {
        session()->forget('voucherType');
        session(['voucherType' => $this->kbModulePlural]);
        // $request->validate((new $this->moduleRequestClass())->rules($request), (new $this->moduleRequestClass())->messages());
        DB::beginTransaction();

        try {
            $organization = $this->getOrganization();
            $voucher = $this->moduleClass::organizationWide()
                ->whereCode(decrypt($cipher))
                ->lockForUpdate()->first();
            $this->authorize('update', $voucher, $this->moduleClass);
            // $voucher->payment_request_id = $request->prid ?? null;

            $voucher->organization_id = $organization->id;
            // $voucher->creator_id = auser()->id;
            $voucher->code_optional = $request->code_optional;
            $voucher->date = $request->request_date;
            $voucher->invoice_date = $request->invoice_date;

            if ($request->payor) {
                $voucher->payor = $request->payor;
            }

            if ($this->kbModulePlural == 'petty-cash-vouchers') {
                $voucher->payor = $request->payment_releaser;

                $voucher->payment_releaser = $request->payment_releaser;
                $voucher->released_payment_by = ($request->released_payment_by === 'custom'
                    && !is_null($request->released_payment_by))
                    ? null
                    : deobfuscate($request->released_payment_by);

                $voucher->payment_approver = $request->payment_approver;
                $voucher->approved_payment_by = ($request->approved_payment_by === 'custom'
                    && !is_null($request->approved_payment_by))
                    ? null
                    : deobfuscate($request->approved_payment_by);

                $voucher->payment_receiver = $request->payment_receiver;
                $voucher->received_payment_by = ($request->received_payment_by === 'custom'
                    && !is_null($request->received_payment_by))
                    ? null
                    : deobfuscate($request->received_payment_by);
            }

            if (Schema::hasColumn($voucher->getTable(), 'receiver')) {
                $voucher->receiver = $request->receiver;
            }

            if (Schema::hasColumn($voucher->getTable(), 'received_from')) {
                $voucher->received_from = $request->received_from;
            }

            if ($request->address) {
                $voucher->address = $request->address;
            }
            $voucher->payee_id = $request->vendor_id;

            if ($this->kbModulePlural == 'check-vouchers') {
                $voucher->bank_id = $request->bank_id;
                $voucher->check_num = $request->check_num;
                $voucher->check_date = $request->check_date;
            }

            $voucher->total_amt = $request->total_amt;
            $voucher->ewt = $request->ewt ?? 0;
            $voucher->remarks = $request->remarks;
            $itemTaxCodeIds = collect($request->input('cv_item_group', []))
                ->pluck('tax_code_id')
                ->filter()
                ->unique()
                ->values();
            $voucher->tax_code_id = $request->tax_code_id
                ?? ($itemTaxCodeIds->count() === 1 ? $itemTaxCodeIds->first() : null);
            $voucher->organization_branch_id = $request->organization_branch_id;

            // VAT Breakdown
            $voucher->total_vat_inc = $request->subtotal_amount;
            $voucher->vatable = $request->vat_sales;
            $voucher->vatz = $request->vat_zero_rated;
            $voucher->vatx = $request->vat_exempt;
            $voucher->non_vat = $request->non_vat;
            $voucher->total_vat_ex = $request->subtotal_sales;
            $voucher->vat = $request->vat;
            $voucher->less_adjustment = $request->less_adjustment;
            $voucher->total_lewt = $request->total_lewt;


            $voucher->save();
            // $this->setFlags($voucher, $request, '', date('Y-m-d H:i:s'));
            createSignatories($voucher, $request);

            if ($request->prid) {
                $paymentRequest = PaymentRequest::findOrFail($request->prid);
                $voucher->paymentRequests()->syncWithoutDetaching([
                    $request->prid => ['amount' => $voucher->total_amt],
                ]);
                if ($paymentRequest->bankTransactions->count() > 0) {
                    foreach ($paymentRequest->bankTransactions as $bankTransaction) {
                        $allocatedAmount = min(
                            $bankTransaction->pivot->allocated_amount,
                            floatval($voucher->getAmount())
                        );

                        $voucher->bankTransactions()->updateExistingPivot(
                            $bankTransaction->id,
                            [
                                'outstanding_amount' => $bankTransaction->pivot->outstanding_amount,
                                'allocated_amount'   => $allocatedAmount,
                            ]
                        );
                    }
                }
            }

            $voucherField = $this->getVoucherField();
            $count = count($request->cv_item_group);

            // Get the IDs of the CashItems that are included in the request
            $particularIds = collect($request->cv_item_group)->pluck('particular_id')->filter();

            // Delete the CashItems that are not in the request
            $itemsToDelete = $this->subModuleClass::where($voucherField, $voucher->id)
                ->whereNotIn('id', $particularIds)
                ->get();
            foreach ($itemsToDelete as $item) {
                $item->forceDelete(); // This will trigger forceDeleting and forceDeleted event
            }
            foreach ($request->cv_item_group as $item) {
                $ci = $this->subModuleClass::updateOrCreate(
                    ['id' => $item['particular_id'] ?? ''],
                    [
                        'organization_id' => $organization->id,
                        $voucherField => $voucher->id,
                        'name' => $item['particular_item'],
                        'amt' => $item['particular_amt'],
                        'vat_type' => $item['vat_type'],
                        'tax_code_id' => $item['tax_code_id'] ?? null,
                    ]
                );
            }

            if ($voucher->latestStatus->name == 'draft') {
                $voucher->drafted_date = date('Y-m-d H:i:s');
                $voucher->save();
                if ($logActivity) {
                    tracelog($voucher, 'drafted');
                }
            } else {
                $voucher->submitted_date = date('Y-m-d H:i:s');
                $voucher->save();
                if ($logActivity) {
                    tracelog($voucher, 'submitted');
                }
            }
            DB::commit();
            $status_msg = [
                'draft' => "$this->ucModuleSingle entry updated as draft!",
                'submitted' => "$this->ucModuleSingle entry updated and is saved for printing!",
            ];

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($voucher->code))
                ->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            \Illuminate\Support\Facades\Log::error(
                "Voucher Update Transaction Error: {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );
            report($e);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong while updating the entry. No changes were saved. Please contact your system administrator.");
        }

    }

    public function show($cipher)
    {
        $organization = $this->getOrganization();
        $voucher = $this->moduleClass::organizationWide()
            ->whereCode(decrypt($cipher))->first();
        $this->authorize('view', $voucher, $this->moduleClass);

        if ($voucher && $voucher->organization_id == auser()->active_organization_id) {
            $vendorBankNumber = (string) ($voucher->payee?->bank_number ?? '');
            $vendorBankDetails = [
                'bankName' => $voucher->payee?->bank_name,
                'accountNumber' => $vendorBankNumber,
                'maskedAccountNumber' => $vendorBankNumber === ''
                    ? ''
                    : str_repeat('*', max(strlen($vendorBankNumber) - 4, 0)) . substr($vendorBankNumber, -4),
                'hasDetails' => filled($voucher->payee?->bank_name) || $vendorBankNumber !== '',
            ];

            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['link' => route($this->getReturnPath('show'), encrypt($voucher->code)), 'name' => "$this->ucModuleSingle Entry details"],
            ];

            // $taxCode = $voucher->taxCode?->id ?? null;

            $paymentRequests = PaymentRequest::organizationWide()
                ->where('mop', $this->mop)
                ->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approved');
                })
                // ->when($taxCode, function($query) use($taxCode) {
                //     $query->where('tax_code_id', $taxCode);
                // })
                ->orderBy('created_at','desc')
                ->get();
            if ($voucher->signatories->count() > 0) {
                $signatories = $voucher->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->typeWide($this->kbModulePlural)
                    ->get()->sortBy('level');
            }
            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $voucher->id)
                ->orderBy('created_at')
                ->orderBy('id')
                ->get();

            $model = $voucher;
            $statuses = listStatuses($this->kbModulePlural, $model);

            return view(
                $this->getReturnPath('show', 1),
                compact(
                    'breadcrumbs',
                    'organization',
                    'signatories',
                    'voucher',
                    'cipher',
                    'statuses',
                    'paymentRequests',
                    'activities',
                    'vendorBankDetails'
                )
            );
        } else {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }
    }

    public function showByCode($code)
    {
        $voucher = $this->moduleClass::organizationWide()
            ->whereCode($code)->first();

        if (! $voucher) {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }

        $this->authorize('view', $voucher, $this->moduleClass);

        return redirect()->route($this->getReturnPath('show'), encrypt($voucher->code));
    }

    public function destroy($id)
    {
        $voucher = $this->moduleClass::findOrFail($id);
        $this->authorize('delete', $voucher, $this->moduleClass);
        $voucher->delete();
        tracelog($voucher, 'delete');

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function approve(Request $request    , $cipher)
    {
        $organization = $this->getOrganization();
        $user = auser();

        $verb = 'approved';
        $voucher = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        $this->authorize('approve', $this->moduleClass);

        // If approval policy is enabled, check assignment
        if ($voucher->isApprovalPolicyEnabled()) {
            if (! $voucher->isAssignedApprover($user)) {
                throw ValidationException::withMessages([
                    'authorization' => 'You are not assigned to approve this document.',
                ]);
            }
        }

        if ($voucher) {
            $review = new Review();
            $review->organization_id = $organization->id;
            $review->reviewer_id = $user->id;
            $review->creator_id = $user->id;
            $review->decision = 'approved';
            $review->reviewed_at = now();

            $voucher->reviews()->save($review);

            // If approval policy is enabled, check if all approvers approved
            if ($voucher->isApprovalPolicyEnabled()) {
                if (! $voucher->allApproversApproved()) {
                    // Do NOT advance status yet
                } else {
                    $request->merge([
                        'status' => 'uploaded'
                    ]);
                    $voucher->save();
                    $this->setFlags($voucher, $request, '', date('Y-m-d H:i:s'));
                    Notification::send($voucher->creator, new StatusChangedNotification($voucher));
                }
            } else {
                // If policy is not enabled, proceed directly to uploaded status
                $request->merge([
                    'status' => 'uploaded'
                ]);

                $voucher->save();
                $this->setFlags($voucher, $request, '',  date('Y-m-d H:i:s'));
                Notification::send($voucher->creator, new StatusChangedNotification($voucher));
            }


            $voucher->approved(); // Fire event approved for Observer class
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been $verb.");
    }

    public function batchApprove(BulkActionsRequest $request)
    {
        $this->authorize('approve', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $vouchers = $this->moduleClass::find($bulkids);

        $approvedCount = 0;
        $invalidStatusCount = 0;
        $notAssignedCount = 0;
        $user = auser();

        foreach ($vouchers as $voucher) {

            // Check if document status is "submitted"
            if ($voucher->latestStatus->name !== 'submitted') {
                $invalidStatusCount++;
                continue; // Skip this document
            }

            // Check if approval policy is enabled and user is not assigned approver
            if ($voucher->isApprovalPolicyEnabled()) {
                if (! $voucher->isAssignedApprover($user)) {
                    $notAssignedCount++;
                    continue; // Skip this document
                }
            }

            $review = new Review();
            $review->organization_id = $voucher->organization_id;
            $review->reviewer_id = $user->id;
            $review->creator_id = $user->id;
            $review->decision = 'approved';
            $review->reviewed_at = now();

            $voucher->reviews()->save($review);

            // If approval policy is enabled, check if all approvers approved
            if ($voucher->isApprovalPolicyEnabled()) {
                if (! $voucher->allApproversApproved()) {
                    // Do NOT advance status yet
                } else {
                    $status = new StatusFlag([
                        'name' => 'uploaded',
                    ]);
                    $voucher->statusFlags()->save($status);
                    Notification::send($voucher->creator, new StatusChangedNotification($voucher));
                }
            } else {
                // If policy is not enabled, proceed directly to approved status
                $status = new StatusFlag([
                    'name' => 'uploaded',
                ]);
                $voucher->statusFlags()->save($status);
                Notification::send($voucher->creator, new StatusChangedNotification($voucher));
            }

            $approvedCount++;
            $voucher->approved();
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

    public function close(Request $request, $cipher)
    {
        $voucher = $this->moduleClass::whereCode(decrypt($cipher))
            ->with('paymentRequests')
            ->firstOrFail();

        if ($voucher) {
            // mark the voucher as approved/closed first
            $request->merge(['status' => 'approved']);
            $voucher->approved_date = date('Y-m-d H:i:s');
            $voucher->save();
            $this->setFlags($voucher, $request, '', date('Y-m-d H:i:s'));
            tracelog($voucher, 'closed');
            Notification::send($voucher->creator, new StatusChangedNotification($voucher));

            // for each related payment request, check if ALL of its related vouchers are closed/approved
            foreach ($voucher->paymentRequests as $paymentRequest) {
                // gather all voucher relations for the payment request
                $related = collect([]);
                $related = $related->merge($paymentRequest->checkVouchers ?? collect());
                $related = $related->merge($paymentRequest->cashVouchers ?? collect());
                $related = $related->merge($paymentRequest->pettyCashVouchers ?? collect());
                $related = $related->merge($paymentRequest->telexVouchers ?? collect());
                $related = $related->merge($paymentRequest->disbursementVouchers ?? collect());

                // if there are no related vouchers, skip
                if ($related->isEmpty()) {
                    continue;
                }

                // consider a voucher "closed" when its latest status name is 'approved' (adjust if your workflow uses a different terminal status)
                $allClosed = $related->every(function ($v) {
                    return optional($v->latestStatus)->name === 'approved';
                });

                $allocatedAmount = $related->sum(function ($v) {
                    return floatval($v->pivot->amount ?? 0);
                });

                $requestAmount = floatval($paymentRequest->total_amt ?? 0);
                $amountMatches = abs($allocatedAmount - $requestAmount) < 0.01;

                // if all related vouchers are closed and allocation matches the request amount, close the payment request
                if ($allClosed && $amountMatches && optional($paymentRequest->latestStatus)->name !== 'Closed') {

                    $status = new StatusFlag([
                        'name' => 'Closed',
                        'remarks' => "Payment Request closed because all related vouchers closed and allocation matches request amount",
                    ]);
                    $paymentRequest->statusFlags()->save($status);
                    tracelog($paymentRequest, 'closed');
                    Notification::send($paymentRequest->creator, new StatusChangedNotification($paymentRequest));
                }
            }
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been approved.");
    }

    public function submit(Request $request, $cipher)
    {
        $voucher = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($voucher) {
            if ($this->kbModulePlural == 'petty-cash-vouchers') {
                $missingAttachments = $voucher->pettyCashItems->filter(function ($item) {
                    return $item->attachments->count() == 0; // Adjust based on how you store them
                });

                if ($missingAttachments->isNotEmpty()) {
                    return redirect()
                        ->route($this->getReturnPath('show'), encrypt($voucher->code))
                        ->withDanger('Each item must have an uploaded attachment.');
                }
            }

            if ($this->kbModulePlural == 'check-vouchers') {
                if (
                    empty($voucher->bank_id) ||
                    empty($voucher->check_num) ||
                    empty($voucher->check_date) ||
                    empty($voucher->receiver)
                ) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'bank_id'    => 'Bank is required before setting to For Approval.',
                        'check_num'  => 'Check number is required before setting to For Approval.',
                        'check_date' => 'Check date is required before setting to For Approval.',
                        'receiver'   => 'Receiver is required before setting to For Approval.',
                    ]);
                }
            }

            // Review process is enabled
            if ($voucher->isApprovalPolicyEnabled()) {
                $request->merge([
                    'status' => 'review'
                ]);
                $this->setFlags($voucher, $request, '', date('Y-m-d H:i:s'));
                tracelog($voucher, 'set for review');
                Notification::send($voucher->creator, new StatusChangedNotification($voucher));
            }
            else {
                $request->merge([
                    'status' => 'submitted'
                ]);
                $voucher->submitted_date = date('Y-m-d H:i:s');
                $voucher->save();
                $this->setFlags($voucher, $request, '', date('Y-m-d H:i:s'));
                tracelog($voucher, 'approved');
                Notification::send($voucher->creator, new StatusChangedNotification($voucher));
            }
        }

        return redirect()
            ->route($this->getReturnPath('show'), encrypt($voucher->code))
            ->withSuccess("$this->ucModuleSingle entry has been submitted for printing.");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $entries = $this->moduleClass::find($bulkids);
        foreach ($entries as $voucher) {
            if ($voucher->cashItems) {
                $voucher->cashItems()->delete();
            }
            $voucher->delete();
            tracelog($voucher, 'deleted');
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
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "$this->ucModuleSingle Archives for $organization->name"],
        ];
        $search = $request->get('search', '');

        $vouchers = $this->moduleClass::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->whenUserHasAnyPermission(
                ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            )
            ->latest()
            ->paginate(50)
            ->withQueryString();

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('vouchers'));
        }

        return view(
            $this->getReturnPath('archives', 1),
            compact('breadcrumbs', 'vouchers')
        );
    }

    public function forceDelete($id)
    {
        $voucher = $this->moduleClass::organizationWide()
            ->withTrashed()
            ->where('id', $id)->firstOrFail();
        $this->authorize('force-delete', $voucher, $this->moduleClass);

        $voucher->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('force-delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $vouchers = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($vouchers as $lq) {
            $lq->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $voucher = $this->moduleClass::organizationWide()->withTrashed()->findOrFail($id);
        $this->authorize('restore', $voucher, $this->moduleClass);
        if ($voucher->hasExistingRelatedToPaymentRequest()) {
            return redirect()
                ->route($this->getReturnPath('archives'))
                ->withWarning("$this->ucModuleSingle entry cannot be restored!");
        }
        $voucher->restore();
        tracelog($voucher, 'restored');

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry has been restored successfully!");
    }

    public function batchRestore(BulkActionsRequest $request)
    {
        $this->authorize('restore-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $vouchers = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($vouchers as $lq) {
            if ($lq->hasExistingRelatedToPaymentRequest()) {
                return redirect()
                    ->route($this->getReturnPath('archives'))
                    ->withWarning("$this->ucModuleSingle entry $lq->code cannot be restored!");
            }
            $lq->restore();
            tracelog($lq, 'restored');
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been restored!');
    }

    public function attachPrf(AttachPrfRequest $request, $cipher)
    {
        $voucher = $this->moduleClass::organizationWide()
                ->with('bankTransactions')
                ->whereCode(decrypt($cipher))
                ->lockForUpdate()->firstOrFail();

        $paymentRequest = PaymentRequest::whereCode(decrypt($request->payment_request))->firstOrFail();

        // Restriction for Voucher to Attach PRF w/ different ATC Code
        // if ($paymentRequest && $paymentRequest->tax_code_id != $voucher->tax_code_id) {
        //     throw \Illuminate\Validation\ValidationException::withMessages([
        //         'tax_code_id' => 'The selected Payment Request does not match the Voucher’s ATC.',
        //     ]);
        // }

        $remaining_balance = $paymentRequest->total_amt - $paymentRequest->relatedVoucher()->sum('pivot.amount');

        // Prevent duplicate attach: check if already exists in pivot
        $alreadyAttached = $voucher
            ->paymentRequests() // assuming the reverse side is defined
            ->where('payment_requests.id', $paymentRequest->id)
            ->exists();

        if ($alreadyAttached) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withWarning("This $this->ucModuleSingle is already attached to the selected Payment Request.");
        }
        if ($request->amount_allocate > $remaining_balance) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withWarning("$this->ucModuleSingle amount exceeded the Remaining amount to be vouchered.");
        }
        if ($voucher->bankTransactions->count() > 0) {
            foreach ($voucher->bankTransactions as $bankTransaction) {

                $existingPivot = $paymentRequest->bankTransactions()
                    ->where('bank_transactions.id', $bankTransaction->id)
                    ->where('bank_transactions.bank_recon_id', $bankTransaction->bank_recon_id)
                    ->first();

                if ($existingPivot) {
                    // Merge amounts
                    $currentPivot = $existingPivot->pivot;
                    $newAllocated = $currentPivot->allocated_amount + $bankTransaction->pivot->allocated_amount;
                    $newOutstanding = $currentPivot->outstanding_amount + $bankTransaction->pivot->outstanding_amount;

                    // Update the pivot record instead of attaching
                    $paymentRequest->bankTransactions()->updateExistingPivot(
                        $bankTransaction->id,
                        [
                            'allocated_amount' => $newAllocated,
                            'outstanding_amount' => $newOutstanding,
                        ]
                    );

                    continue;
                }

                $paymentRequest->bankTransactions()->attach(
                    $bankTransaction,
                    [
                        'outstanding_amount' => $bankTransaction->pivot->outstanding_amount,
                        'allocated_amount' => $bankTransaction->pivot->allocated_amount
                    ]
                );
            }
        }

        $voucher->paymentRequests()->attach($paymentRequest->id, [
            'amount' => $request->amount_allocate
        ]);

        $prBranch = $paymentRequest->organizationBranch?->branch_code;
        $voucherBranch = $voucher->organizationBranch?->branch_code;

        $redirect = redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been attached to a Payment Request.");

        if ($prBranch && $voucherBranch && $prBranch !== $voucherBranch) {
            $redirect->withWarning(
                "Linked PR {$paymentRequest->code} is on branch {$prBranch} while this $this->ucModuleSingle is branch {$voucherBranch}."
            );
        }

        return $redirect;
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
            ]);
            $module->statusFlags()->save($status);
        } else if ($request->status == 'submitted') {
            $status = new StatusFlag([
                'name' => 'submitted',
                'date' => $date,
                'remarks' => "$this->ucModuleSingle draft $action",
            ]);
            $module->statusFlags()->save($status);
        } else if ($request->status == 'uploaded') {
            $status = new StatusFlag([
                'name' => 'uploaded',
                'date' => $date,
                'remarks' => "$this->ucModuleSingle draft $action",
            ]);
            $module->statusFlags()->save($status);
        } else if ($request->status == 'approved') {
            $status = new StatusFlag([
                'name' => 'approved',
                'date' => $date,
                'remarks' => "$this->ucModuleSingle draft $action",
            ]);
            $module->statusFlags()->save($status);
        }
    }

    public function generateBir2307(Request $request, $cipher)
    {
        $voucher = $this->moduleClass::organizationWide()
            ->with([
                'payee.addresses',
                'taxCode',
                'organizationBranch',
                'organization.profile',
                'organization.addresses',
            ])
            ->whereCode(decrypt($cipher))->firstOrFail();
        $this->authorize('view', $voucher, $this->moduleClass);
        $this->authorize('export', \App\Policies\BirForm2307Policy::class);

        if (! $voucher->ewt || $voucher->ewt <= 0) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withDanger('BIR Form 2307 can only be generated for documents with an EWT value.');
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'payee_representative' => 'required|string|max:100',
            'payee_title' => 'nullable|string|max:100',
            'payor_representative' => 'required|string|max:100',
            'payor_title' => 'nullable|string|max:100',
        ]);

        try {
            $filename = "BIR_2307_{$voucher->code}.pdf";
            $outputPath = storage_path("app/public/prints/pdf/{$filename}");

            Storage::disk('local_public')->makeDirectory('prints/pdf');

            BIR2307Helper::generate($this->buildBir2307Data($voucher, $validated, Carbon::parse($validated['date'])), $outputPath);

            tracelog($voucher, 'used in generating Single 2307 form');

            return response()->file($outputPath, [
                'Content-Disposition' => 'inline; filename="'.$filename.'"',
            ]);
        } catch (\Exception $e) {
            Log::error("BIR Form 2307 generation failed for {$voucher->code}: {$e->getMessage()}", [
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withDanger('Failed to generate BIR Form 2307. Please try again.');
        }
    }

    private function buildBir2307Data($voucher, array $signatories, ?Carbon $date = null): array
    {
        $date = $date ?? Carbon::parse($voucher->date);
        $formatDate = fn ($d) => Carbon::parse($d)->format('mdY');
        $formatAmount = fn ($value) => ($value === null || $value == 0) ? '' : number_format((float) $value, 2);

        $payee = $voucher->payee;
        $payeeAddress = $payee?->activeAddress() ?? $payee?->primaryAddress() ?? $payee?->addresses()->first();

        $organization = $voucher->organization ?? $this->getOrganization();
        $payorAddress = $organization->primary;

        // The three payment columns are the 1st, 2nd and 3rd month of the quarter.
        $monthInQuarter = (($date->month - 1) % 3) + 1;
        // Income payments are reported net of VAT (Subtotal Sales) — the same
        // base the EWT is computed on. Fall back to the gross total for
        // vouchers without a VAT breakdown.
        $amount = (float) ($voucher->total_vat_ex > 0 ? $voucher->total_vat_ex : $voucher->total_amt);
        $taxWithheld = (float) $voucher->ewt;
        $taxCode = $voucher->taxCode;

        $firstMonth = $monthInQuarter === 1 ? $amount : 0;
        $secondMonth = $monthInQuarter === 2 ? $amount : 0;
        $thirdMonth = $monthInQuarter === 3 ? $amount : 0;

        return [
            'period_from' => $formatDate($date->copy()->startOfQuarter()),
            'period_to' => $formatDate($date->copy()->endOfQuarter()),

            'supplier_name' => $payee?->entry ?? '',
            'payee_company_name' => $payee?->company_name ?? '',
            'payee_first_name' => $payee?->first_name ?? '',
            'payee_middle_name' => $payee?->middle_name ?? '',
            'payee_last_name' => $payee?->last_name ?? '',
            'tin' => $payee?->tin ?? '',
            'address' => $payeeAddress?->entry_display_for_form ?? '',
            'zip_code' => $payeeAddress?->zip ?? '',
            'foreign_address' => '',

            'payor_name' => $organization->name ?? '',
            'payor_tin' => $organization->profile?->tin ?? '',
            'payor_branch_code' => $voucher->resolvedOrganizationBranch()?->branch_code ?? '00000',
            'payor_address' => $payorAddress?->entry_display_for_form ?? '',
            'payor_zip_code' => $payorAddress?->zip ?? '',

            'nature_of_payment1' => $taxCode?->description ?? '',
            'atc1' => $taxCode?->code ?? '',
            '1stQtr' => $formatAmount($firstMonth),
            '2ndQtr' => $formatAmount($secondMonth),
            '3rdQtr' => $formatAmount($thirdMonth),
            'amount' => $formatAmount($amount),
            'tax_withheld' => $formatAmount($taxWithheld),

            'total1st' => $formatAmount($firstMonth),
            'total2nd' => $formatAmount($secondMonth),
            'total3rd' => $formatAmount($thirdMonth),
            'totalAmount' => $formatAmount($amount),
            'total_tax_withheld' => $formatAmount($taxWithheld),

            'payor_tax_acc_no' => '',
            'payor_signatory_name' => $signatories['payor_representative'] ?? '',
            'payor_signatory_designation' => $signatories['payor_title'] ?? '',
            'payor_doi' => '',
            'payor_doe' => '',

            'payee_tax_acc_no' => '',
            'payee_signatory_name' => $signatories['payee_representative'] ?? '',
            'payee_signatory_designation' => $signatories['payee_title'] ?? '',
            'payee_doi' => '',
            'payee_doe' => '',
        ];
    }
}
