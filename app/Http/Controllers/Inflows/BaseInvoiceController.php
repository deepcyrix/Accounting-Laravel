<?php

namespace App\Http\Controllers\Inflows;

use App\Exports\Inflows\InvoiceExport;
use App\Exports\Inflows\InvoiceReconExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\Core\UploadFileRequest;
use App\Http\Requests\Invoices\InvoiceStoreRequest;
use App\Jobs\ProcessExport;
use App\Jobs\SendToClient;
use App\Mail\InvoiceEmail;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Inflows\DiscountItem;
use App\Models\User;
use App\Models\Core\Review;
use App\Models\Inflows\ContractTerm;
use App\Models\Inflows\Discount;
use App\Models\Inflows\EmailHistory;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\InvoiceItem;
use App\Models\Inflows\ItemBreakdown;
use App\Models\Inflows\SalesOrder;
use App\Models\MediaFile;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Notifications\StatusChangedNotification;
use App\Policies\ProgressBillingInvoicePolicy;
use App\Policies\SalesInvoicePolicy;
use App\Policies\ServiceInvoicePolicy;
use App\Rules\MultipleEmailArrayRule;
use Carbon\Carbon;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Browsershot\Browsershot;
use Throwable;

class BaseInvoiceController extends Controller
{
    protected $moduleClass = Invoice::class;

    protected $kbModulePlural;
    protected $ucModulePlural;
    protected $ucModuleSingle;
    protected $lcModuleSingle;
    protected $projectPercents = 0;

    protected function setModuleName($kbModulePlural)
    {
        $this->kbModulePlural = $kbModulePlural;
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
        $this->lcModuleSingle = strtolower($this->ucModuleSingle);
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userside = userside();
        if ($this->kbModulePlural == 'service-billings') {
            $routeModule = 'service-invoices';
        }
        else {
            $routeModule = $this->kbModulePlural;
        }
        $moduleGroup = $isView ? "inflows.$routeModule" : $routeModule;
        return "$userside.$moduleGroup.$redirect";
    }

    private function getOrganization()
    {
        return auser()->organization;
    }

    private function getCategory()
    {
        return moduleCategory($this->kbModulePlural);
    }

    private function getCategoryPolicy()
    {
        $policyMap = [
            'sales-invoices' => SalesInvoicePolicy::class,
            'service-billings' => ServiceInvoicePolicy::class,
            'progress-billing-invoices' => ProgressBillingInvoicePolicy::class,
        ];

        $policyClass = $policyMap[$this->kbModulePlural] ?? $this->moduleClass;

        return $policyClass;
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', $this->getCategoryPolicy());
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => "$this->ucModulePlural for $organization->name"],
        ];

        $listedStatus = listModuleStatuses($this->kbModulePlural);
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $is_tax_cert = $request->get('is_tax_cert', '');
        $selectedApprover = $request->get('approver_select', '');
        $selectedReviewer = $request->get('reviewer_select', '');

        $permissionName = $this->kbModulePlural;
        if ($permissionName == 'service-billings') {
            $permissionName = 'service-invoices';
        }

        $invoiceModel = new $this->moduleClass();
        $invoiceMorphClass = $invoiceModel->getMorphClass();
        $invoiceTable = $invoiceModel->getTable();
        $invoiceKey = $invoiceModel->getKeyName();

        $invoices = $this->moduleClass::organizationWide()
            ->with([
                'moneyable.currency',
                'customer',
                'statusFlags',
                'creator',
            ])
            ->categoryWide($this->getCategory())
            ->when($status === 'Partially collected', function ($query) use ($invoiceMorphClass, $invoiceTable, $invoiceKey, $listedStatus) {
                $query->where(function ($query) use ($invoiceMorphClass, $invoiceTable, $invoiceKey, $listedStatus) {
                    $query->statusSort('Partially collected', $listedStatus)
                        ->orWhere(function ($query) use ($invoiceMorphClass, $invoiceTable, $invoiceKey) {
                            $query->whereHas('statusFlags', function ($query) use ($invoiceMorphClass, $invoiceTable, $invoiceKey) {
                                $query->where('name', 'Tax certificate on-hand')
                                    ->where('id', function ($query) use ($invoiceMorphClass, $invoiceTable, $invoiceKey) {
                                        $query->selectRaw('MAX(id)')
                                            ->from('status_flags')
                                            ->whereColumn('flaggable_id', $invoiceTable.'.'.$invoiceKey)
                                            ->where('status_flags.flaggable_type', $invoiceMorphClass);
                                    });
                            })
                                ->whereDoesntHave('statusFlags', function ($query) {
                                    $query->where('name', 'Fully collected');
                                })
                                ->whereHas('statusFlags', function ($query) {
                                    $query->where('name', 'Partially collected');
                                });
                        });
                });
            }, function ($query) use ($status, $listedStatus) {
                $query->statusSort($status, $listedStatus);

                if ($status === 'Tax certificate on-hand') {
                    $query->whereHas('statusFlags', function ($query) {
                        $query->where('name', 'Fully collected');
                    });
                }
            })
            ->journalEntryFilter($request->has_journal_entry, 'total')
            ->bankReconStatus($request->get('recon_status'), 'total')
            ->whenUserHasAnyPermission(
                ["review {$permissionName}", "approver {$permissionName}"]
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
            ->sortable()
            ->latest();

        if ($is_tax_cert){
            if ($is_tax_cert == 'yes'){
                $invoices->where(function ($query) {
                    $query->whereNotNull('tax_code_id')
                        ->orWhere('ewt', '>', 0);
                });
                $invoices->statusSort('Fully collected', $listedStatus);
            }
            else{
                $invoices->whereNull('tax_code_id')
                    ->where(function ($query) {
                        $query->whereNull('ewt')
                            ->orWhere('ewt', '<=', 0);
                    });
            }
        }

        $invoices = setSessionDateRangePaginate($request, 'invoices', $invoices, 'inv_date');

        if ($request->ajax()) {
            return view($this->getReturnPath('table', true), compact('invoices',));
        }

        return view(
            $this->getReturnPath('index', true),
            compact('breadcrumbs', 'organization', 'invoices', 'listedStatus'),
        );
    }

    public function create(Request $request)
    {
        $this->authorize('create', $this->getCategoryPolicy());
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Create $this->ucModuleSingle for $organization->name"],
        ];

        $orders = SalesOrder::organizationWide()->get();
        $taxcodes = Taxcode::all();
        $taxcodes->prepend(['id' => 0, 'atc_entry' => 'Select..']);

        $request->merge([
            'customer_id' => $request->has('customer_id') ? decrypt($request->customer_id) : null,
            'project_id' => $request->has('project_id') ? decrypt($request->project_id) : null,
        ]);

        $soid_cipher = null;
        $order = null;

        $duplicate_invoice = null;
        // Duplicate invoice from same project and customer
        if ($request->has('cipher')) {
            $cipher = $request->cipher;
            $decipher = decrypt($cipher);

            $duplicate_invoice = $this->moduleClass::with('invoiceItems.itemBreakdowns')
                ->whereCode(decrypt($cipher))
                ->first();
        }

        if ($request->has('soid')) {
            $soid_cipher = $request->soid;
            $order = SalesOrder::with('salesOrderItems.itemBreakdowns')
                ->whereCode(decrypt($soid_cipher))
                ->first();
            $invoice = $this->moduleClass::where('sales_order_id', $order->id)->first();

            if ($invoice) {
                return redirect()
                    ->route($this->getReturnPath('show'), $soid_cipher)
                    ->withDanger("Cannot create $this->ucModuleSingle for this sales order entry.");
            } else {
                if ($order->currentStatus()->name !== 'Approved by client') {
                    return redirect()
                        ->back()
                        ->withDanger("Cannot create $this->ucModuleSingle for this sales order entry.");
                }
            }
        }

        return view(
            $this->getReturnPath('create', true),
            [
                'breadcrumbs' => $breadcrumbs,
                'organization' => $organization,
                'orders' => $orders,
                'taxcodes' => $taxcodes,
                'soid_cipher' => $soid_cipher,
                'order' => $order,
                'duplicate_invoice' => $duplicate_invoice,
            ]
        );
    }

    public function store(InvoiceStoreRequest $request)
    {
        $this->authorize('create', $this->getCategoryPolicy());

        if ($this->kbModulePlural == 'progress-billing-invoices') {
            $invoices = Invoice::categoryWide('progress-billing')
                ->with([
                    'invoiceItems'
                ])
                ->where('project_id', $request->project_id)->get();
            if ($invoices->count() > 0) {
                foreach ($invoices as $invoice) {
                    foreach ($invoice->invoiceItems as $item) {
                        $this->projectPercents += $item->contractTerm()->sum('percentage');
                    }
                    // $this->projectPercents += $invoice->invoiceItems()->sum('qty');
                }
            }
            if ($this->projectPercents > 100) {
                return redirect()
                    ->route($this->getReturnPath('index'))
                    ->withWarning("$this->ucModuleSingle percent complete will exceed 100%.");
            }
        }

        DB::beginTransaction();
        try {

            $invoice = new $this->moduleClass();
            $invoice->category = $this->getCategory();
            if ($this->getCategory() == 'progress-billing') {
                if (! $request->project_id) {
                    return redirect()
                        ->back()
                        ->withDanger('Project is required..');
                }
            }
            $invoice->remarks = $request->remarks;
            $this->storeInvoice($invoice, $request);
            createSignatories($invoice, $request);
            $this->setFlags($invoice, $request, 'created');
            $this->storeItemsAndBreakdowns($invoice, $request);

            if ($invoice->project) {
                attachCustomerToProject(project: $invoice->project, customerId: $request->customer_id);
            }

            // Triggers direct email invoice
            if($request->invStatus == 'direct'){
                $originalString = $request->subject;
                $invoiceCode = $invoice->code;

                // Replace [Invoice Code] with the actual value
                $request->subject = str_replace('[Invoice Code]', $invoiceCode, $originalString);
                $this->invoiceEmail($request, encrypt($invoice->code));
            }

            DB::commit();

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($invoice->code))
                ->withSuccess("$this->ucModuleSingle saved!");
        } catch (\Exception $e) {
            DB::rollback();

            \Illuminate\Support\Facades\Log::error("Error Creating Payment Request {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            report($e);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger(
            "$this->ucModuleSingle could not be saved. No changes were made.
            Please contact your system administrator if the issue continues."
        );
    }
}

    public function edit($cipher)
    {
        $organization = $this->getOrganization();
        $invoice = $this->moduleClass::with([
                'invoiceItems.itemBreakdowns',
                'invoiceItems.discountItems'
            ])
            ->where('organization_id', $organization->id)
            ->whereCode(decrypt($cipher))
            ->firstOrFail();
        $this->authorize('update', [$this->getCategoryPolicy(), $invoice]);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Update $this->ucModuleSingle for $organization->name"],
        ];

        // $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();
        $orders = SalesOrder::organizationWide()->get();
        $taxcodes = Taxcode::all();
        $taxcodes->prepend(['id' => 0, 'atc_entry' => 'Select..']);

        return view(
            $this->getReturnPath('edit', true),
            compact('breadcrumbs', 'organization', 'orders', 'taxcodes', 'projects', 'invoice')
        );
    }

    public function update(InvoiceStoreRequest $request, $cipher)
    {
        if ($this->kbModulePlural == 'progress-billing-invoices') {
            $invoices = Invoice::categoryWide('progress-billing')
                ->where('project_id', $request->project_id)->get();
            if ($invoices->count() > 0) {
                foreach ($invoices as $invoice) {
                    $this->projectPercents += $invoice->invoiceItems()->sum('qty');
                }
            }
            if ($this->projectPercents > 100) {
                return redirect()
                    ->back()
                    ->withWarning("$this->ucModuleSingle percent complete will exceed 100%.");
            }
        }

        DB::beginTransaction();

        try {

            $invoice = $this->moduleClass::whereCode(decrypt($cipher))
                ->lockForUpdate()->first();
            $this->authorize('update', [$this->getCategoryPolicy(), $invoice]);

            $this->storeInvoice($invoice, $request);
            createSignatories($invoice, $request);
            // $this->setFlags($invoice, $request, 'updated');
            $this->updateItemsAndBreakdowns($invoice, $request);

            if ($invoice->project) {
                attachCustomerToProject(project: $invoice->project, customerId: $request->customer_id);
            }

            // Triggers direct email invoice
            if($request->invStatus == 'direct'){
                $originalString = $request->subject;
                $invoiceCode = $invoice->code;

                // Replace [Invoice Code] with the actual value
                $request->subject = str_replace('[Invoice Code]', $invoiceCode, $originalString);
                $this->invoiceEmail($request, encrypt($invoice->code));
            }

            DB::commit();

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($invoice->code))
                ->withSuccess("$this->ucModuleSingle saved!");
        } catch (\Exception $e) {
            DB::rollback();

            \Illuminate\Support\Facades\Log::error("Error Creating Payment Request {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            report($e);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger(
                "$this->ucModuleSingle could not be updated.
                Please contact your system administrator if the issue continues."
            );
        }
    }

    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $decipher = decrypt($cipher);
        $invoice = $this->moduleClass::where('code', $decipher)
            ->with('histories')
            ->withSum('histories as total_paid', 'collection_history_invoice.amount')
            ->withSum(['invoiceItems as total_non_vat' => function($query){
                $query->where('vat_type', 'NVS');
            }], 'invoice_items.subtotal')
            ->withSum(['debitNotes as total_decrease' => function($query){
                $query->where('amount_type', 'decrease');
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->withSum(['debitNotes as total_increase' => function($query){
                $query->where('amount_type', 'increase');
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->firstOrFail();
        $project = $invoice->project;
        $for_unbilled = 0;
        $contractTerm = null;
        if ($this->kbModulePlural == 'progress-billing-invoices') {
            if ($project) {
                foreach ($project->invoices as $invoicex) {
                    $for_unbilled += $invoicex->invoiceItems->where('created_at', '<=', $invoice->created_at)->sum('subtotal');
                }
                $contractTerm = $project->terms->where('invoice_id', $invoice->id)->first();
            }
        }

        // $this->authorize('view',$invoice, $this->getCategoryPolicy());
        $this->authorize('view', [$this->getCategoryPolicy(), $invoice]);

        if ($invoice && $invoice->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['link' => route($this->getReturnPath('show'), encrypt($invoice->code)), 'name' => "$this->ucModuleSingle Entry details"],
            ];

            if ($invoice->signatories->count() > 0) {
                $signatories = $invoice->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->typeWide($this->kbModulePlural)
                    ->get()->sortBy('level');
            }

            $statuses = listStatuses($this->kbModulePlural, $invoice);
            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $invoice->id)
                ->get();

            return view(
                $this->getReturnPath('show', true),
                compact('breadcrumbs', 'organization', 'cipher', 'statuses', 'invoice', 'activities', 'signatories', 'project', 'for_unbilled', 'contractTerm')
            );
        } else {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }
    }

    public function destroy($id)
    {
        $invoice = $this->moduleClass::organizationWide()
            ->findOrFail($id);
        $this->authorize('delete', [$this->getCategoryPolicy(), $invoice]);
        $invoice->delete();
        tracelog($invoice, 'deleted');

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', $this->getCategoryPolicy());
        $bulkids = explode(',', $request->bulkids);
        $invoices = $this->moduleClass::find($bulkids);
        foreach ($invoices as $invoice) {
            $invoice->delete();
            tracelog($invoice, 'deleted');
        }

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function forApproval($cipher)
    {
        $verb = 'for-approved';
        $invoice = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        $this->authorize('update', [$this->getCategoryPolicy(), $invoice]);
        if ($invoice) {
            if ($invoice->isApprovalPolicyEnabled()) {
                $status = new StatusFlag([
                    'name' => ucfirst('For Review'),
                ]);
                $invoice->statusFlags()->save($status);
                tracelog($invoice, "updated for review");
                Notification::send($invoice->creator, new StatusChangedNotification($invoice));
            } else {
                $status = new StatusFlag([
                    'name' => ucfirst('For Approval'),
                ]);
                $invoice->statusFlags()->save($status);
                tracelog($invoice, "updated for approval");
                Notification::send($invoice->creator, new StatusChangedNotification($invoice));
            }
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been set For Approval.");
    }

    public function approve($cipher)
    {
        $organization = $this->getOrganization();
        $user = auser();

        $verb = 'approved';
        $invoice = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        $this->authorize('approve', $this->getCategoryPolicy());

        if ($invoice->isApprovalPolicyEnabled()) {
            if (! $invoice->isAssignedApprover($user)) {
                throw ValidationException::withMessages([
                    'authorization' => 'You are not assigned to approve this document.',
                ]);
            }
        }


        if ($invoice) {
            $review = new Review();
            $review->organization_id = $organization->id;
            $review->reviewer_id = $user->id;
            $review->creator_id = $user->id;
            $review->decision = 'approved';
            $review->reviewed_at = now();

            $invoice->reviews()->save($review);

            $invoice->reviews()->save($review);

            if ($invoice->isApprovalPolicyEnabled()) {
                if (! $invoice->allApproversApproved()) {
                    // Do NOT advance status yet
                } else {
                    $status = new StatusFlag([
                        'name' => ucfirst($verb),
                    ]);
                    $invoice->statusFlags()->save($status);
                    Notification::send($invoice->creator, new StatusChangedNotification($invoice));
                }
            } else {
                $status = new StatusFlag([
                    'name' => ucfirst($verb),
                ]);
                $invoice->statusFlags()->save($status);
                Notification::send($invoice->creator, new StatusChangedNotification($invoice));
            }


            $invoice->approved(); // Fire event approved for Observer class
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been $verb.");
    }

    public function batchApprove(BulkActionsRequest $request)
    {
        $this->authorize('approve', $this->getCategoryPolicy());
        $bulkids = explode(',', $request->bulkids);
        $invoices = $this->moduleClass::find($bulkids);



        $approvedCount = 0;
        $invalidStatusCount = 0;
        $notAssignedCount = 0;
        $user = auser();

        foreach ($invoices as $invoice) {

            // Check if document status is "For Approval"
            if ($invoice->latestStatus->name !== 'For Approval') {
                $invalidStatusCount++;
                continue; // Skip this document
            }

            // Check if approval policy is enabled and user is not assigned approver
            if ($invoice->isApprovalPolicyEnabled()) {
                if (! $invoice->isAssignedApprover($user)) {
                    $notAssignedCount++;
                    continue; // Skip this document
                }
            }

            $review = new Review();
            $review->organization_id = $invoice->organization_id;
            $review->reviewer_id = $user->id;
            $review->creator_id = $user->id;
            $review->decision = 'approved';
            $review->reviewed_at = now();

            $invoice->reviews()->save($review);

            // If approval policy is enabled, check if all approvers approved
            if ($invoice->isApprovalPolicyEnabled()) {
                if (! $invoice->allApproversApproved()) {
                    // Do NOT advance status yet
                } else {
                    $status = new StatusFlag([
                        'name' => 'Approved',
                    ]);
                    $invoice->statusFlags()->save($status);
                    Notification::send($invoice->creator, new StatusChangedNotification($invoice));
                }
            } else {
                // If policy is not enabled, proceed directly to approved status
                $status = new StatusFlag([
                    'name' => 'Approved',
                ]);
                $invoice->statusFlags()->save($status);
                Notification::send($invoice->creator, new StatusChangedNotification($invoice));
            }

            $approvedCount++;
            $invoice->approved();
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

    public function submit($cipher)
    {
        $invoice = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($invoice) {
            $status = new StatusFlag([
                'name' => 'Sent to client',
                'remarks' => "$this->ucModuleSingle sent to client for review",
            ]);
            $invoice->statusFlags()->save($status);
            Notification::send($invoice->creator, new StatusChangedNotification($invoice));
            tracelog($invoice, 'sent to client for review');
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle has been marked as sent to client.");
    }

    public function upload(UploadFileRequest $request, $cipher)
    {
        $this->uploadForm($cipher);

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle form file has been uploaded.");
    }

    protected function uploadForm($cipher, $isForm = true, $remarks = null)
    {
        $invoice = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($invoice) {
            $uuid = Str::uuid();
            $obfusedEntryCode = obfuscate($invoice->code);
            $path = null;
            $basicName = null;
            $ftype = $isForm ? 'ff' : 'sf';

            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $cleanFilename = Str::slug($originalFilename);
                $obfuscateFilename = obfuscate($originalFilename);
                $combinedName = $cleanFilename . '_' . $obfuscateFilename;
                $basicName = filePrefix($combinedName).$file->getClientOriginalExtension();
                $filename = obfuscate($invoice->organization->code)."/$this->kbModulePlural/$obfusedEntryCode/$ftype/".$basicName;
                $path = $filename;
                storeSftpFile($path, $file);
            }

            $media = new MediaFile([
                'name' => $basicName ?? "$invoice->code - Document Link",
                'uuid' => $uuid,
                'attachment' => $path,
                'document_link' => request()->get('entity_document_link'),
                'type' => $ftype,
                'remarks' => $remarks,
                'creator_id' => auser()->id,
            ]);
            $invoice->attachments()->save($media);
            tracelog($invoice, 'uploaded with form file');
        }
    }

    public function uploadCert(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => [
                'nullable',
                'required_without:entity_document_link',
                'file',
                'max:5120', // 10 MB
                'mimes:pdf,docx,doc,jpg,jpeg,png',
            ],
            'entity_document_link' => [
                'nullable',
                'required_without:entity_upload_file',
                'url',
            ],
            'transaction_date' => 'required|date',
        ], [
            'entity_upload_file.required_without' => 'You must either upload a file or provide a document link.',
            'entity_document_link.required_without' => 'You must either upload a file or provide a document link.',
        ]);
        $this->uploadForm($cipher, 0, 'CWT 2307 Tax certificate file');

        $invoice = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($invoice) {
            $status = new StatusFlag([
                'name' => 'Tax certificate on-hand',
                'date' => request()->get('transaction_date'),
                'remarks' => 'CWT 2307 Tax certificate file has been uploaded to invoice',
            ]);
            $invoice->statusFlags()->save($status);
            Notification::send($invoice->creator, new StatusChangedNotification($invoice));
            tracelog($invoice, 'uploaded CWT 2307 Tax certificate file');
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess('CWT 2307 Tax certificate file has been uploaded.');
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', $this->getCategoryPolicy());
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "$this->ucModuleSingle Archives for $organization->name"],
        ];
        $search = $request->get('search', '');

        $invoices = $this->moduleClass::organizationWide()
            ->onlyTrashed()
            ->whereCategory($this->getCategory())
            ->search($search)
            // ->whenUserHasAnyPermission(
            //     ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            // )
            ->sortable()
            ->latest()
            ->paginate(50)
            ->withQueryString();

        if ($request->ajax()) {
            return view($this->getReturnPath('table', true), compact('invoices'));
        }

        return view(
            $this->getReturnPath('archives', true),
            compact('breadcrumbs', 'invoices')
        );
    }

    public function forceDelete($id)
    {
        $invoice = $this->moduleClass::organizationWide()
            ->withTrashed()
            ->where('id', $id)->firstOrFail();
        $this->authorize('force-delete', [$this->getCategoryPolicy(), $invoice]);

        $invoice->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('force-delete-any', $this->getCategoryPolicy());
        $bulkids = explode(',', $request->bulkids);
        $invoices = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($invoices as $invoice) {
            $invoice->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $invoice = $this->moduleClass::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', [$this->getCategoryPolicy(), $invoice]);
        $invoice->restore();
        tracelog($invoice, 'restored');

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry has been restored successfully!");
    }

    public function batchRestore(BulkActionsRequest $request)
    {
        $this->authorize('restore-any', $this->getCategoryPolicy());
        $bulkids = explode(',', $request->bulkids);
        $invoices = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($invoices as $invoice) {
            $invoice->restore();
            tracelog($invoice, 'restored');
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been restored!');
    }

    private function storeInvoice($invoice, $request)
    {
        $decipher = isset($request->sales_order_id) ? decrypt($request->sales_order_id) : null;
        $order = SalesOrder::where('code', $decipher)->first();
        if ($order) {
            $invoice->sales_order_id = $order->id;
            $status = new StatusFlag([
                'name' => 'With invoice',
                'remarks' => 'Sales Order has been marked with invoice',
            ]);
            $order->statusFlags()->save($status);
            tracelog($order, 'marked with invoice created');
            Notification::send($order->creator, new StatusChangedNotification($order));
        }
        $invoice->organization_id = auser()->active_organization_id;
        $invoice->inv_date = $request->inv_date;
        $invoice->due_date = $request->due_date;
        $invoice->customer_id = $request->customer_id;
        $invoice->organization_branch_id = $request->organization_branch_id;

        $invoice->project_id = $request->project_id;
        $invoice->code_optional = $request->code_optional;

        $itemTaxCodeIds = collect($request->input('item_group', []))
            ->pluck('tax_code_id')
            ->filter()
            ->unique()
            ->values();
        $invoice->tax_code_id = $request->tax_code_id
            ?? ($itemTaxCodeIds->count() === 1 ? $itemTaxCodeIds->first() : null);
        $invoice->creator_id = auser()->id;

        $invoice->subtotal = $request->subtotal_amount;
        $invoice->discount = $request->discount_amount;
        $invoice->subtotal_sales = $request->subtotal_sales;

        $invoice->ewt = $request->ewt ?? 0;
        $invoice->total_lewt = $request->total_lewt ?? $request->discount_total_vat_inc;

        $invoice->vatable = $request->vat_sales;
        $invoice->vatx = $request->vat_exempt;
        $invoice->vatz = $request->vat_zero_rated;
        $invoice->vat = $request->vat;
        $invoice->total = $request->discount_total_vat_inc;
        $invoice->balance = $request->total_lewt != 0 ? $request->total_lewt : $request->discount_total_vat_inc;

        $invoice->private_notes = $request->private_notes;
        $invoice->public_notes = $request->public_notes;

        // Address
        $invoice->address_id = $request->selected_customer_address_id;
        $invoice->save();

        if ($request->discount_amount > 0) {
            Discount::updateOrCreate(
                ['invoice_id' => $invoice->id ?? ''],
                [
                    'invoice_id' => $invoice->id,
                    'amount' => $request->discount_value,
                    'type' => $request->discount_type ?? 'percent',
                    'document_type' => 'regular' // fix value at the moment
                ]
            );
        } else {
            if ($invoice->discounts) {
                $invoice->discounts()->delete();
            }
        }
    }

    private function setFlags($invoice, $request, $action)
    {
        if ($request->invStatus == 'draft') {
            $current_status = $invoice->currentStatus()?->name;
            if($current_status == 'For Approval'){
                $previous_status = $invoice->currentStatus();
                $previous_status->delete();
            }
            $current_status = $invoice->currentStatus()?->name;
            if ($current_status != 'Draft') {
                $status = new StatusFlag([
                    'name' => 'Draft',
                    'remarks' => "$this->ucModuleSingle draft $action",
                ]);
                $invoice->statusFlags()->save($status);
            }

            tracelog($invoice, "draft $action");
        } else {
            // $current_status = $invoice->currentStatus()?->name;
            // if($current_status == 'Draft'){
            //     $previous_status = $invoice->currentStatus();
            //     $previous_status->delete();
            // }
            $current_status = $invoice->currentStatus()?->name;
            if ($current_status != 'For Approval') {
                $status = new StatusFlag([
                    'name' => 'For Approval',
                    // 'remarks' => "$this->ucModuleSingle sent to client for review",
                ]);
                $invoice->statusFlags()->save($status);
            }
            tracelog($invoice, "{$action} for approval");
        }
    }

    private function storeItemsAndBreakdowns($invoice, $request)
    {
        $count = count($request->item_group);
        foreach ($request->item_group as $item) {

            if ($this->kbModulePlural == 'progress-billing-invoices') {
                $this->projectPercents += $item['quantity'];
                if ($this->projectPercents > 100) {
                    throw new \Exception("$this->ucModuleSingle percent complete will exceed 100%.");
                }

                $term = ContractTerm::find($item['percentage']);
                if ($term) {
                    $term->invoice_id = $invoice->id;
                    $term->save();
                }
            }

            $invi = new InvoiceItem();
            $invi->invoice_id = $invoice->id;
            $invi->item = $item['item_name'];
            $invi->description = $item['description'];
            $invi->qty = $item['quantity'];
            $invi->unit_cost = $item['unit_cost'];
            $invi->subtotal = $item['subtotal'];
            $invi->vat_type = $item['vat_type'];
            $invi->tax_code_id = $item['tax_code_id'] ?? null;
            $invi->item_id = $item['item_id'] ?? null;

            // Discount
            if (isset($item['discounts'])) {
                $invi->discount = array_sum(array_column($item['discounts'], 'discount_amount'));
            }

            $invi->save();

            if ($this->kbModulePlural == 'progress-billing-invoices') {
                if ($term) {
                    $term->invoice_item_id = $invi->id;
                    $term->save();
                }
            }
            $countBrk = isset($item['breakdowns']) ? count($item['breakdowns']) : 0;
            if ($countBrk > 0) {
                foreach ($item['breakdowns'] as $brk) {
                    if (isset($brk['description'])) {
                        $bri = new ItemBreakdown();
                        $bri->invoice_item_id = $invi->id;
                        $bri->description = $brk['description'];
                        $bri->qty = $brk['quantity'] ?? null;
                        $bri->save();
                    }
                }
            }

            $countDiscount = isset($item['discounts']) ? count($item['discounts']) : 0;
            if ($countDiscount > 0) {
                foreach ($item['discounts'] as $discount) {
                    $discountItem = new DiscountItem();
                    $discountItem->invoice_item_id = $invi->id;
                    $discountItem->amount = $discount['discount_amount'];
                    $discountItem->value = $discount['discount_value'];
                    $discountItem->type = $discount['discount_type'];
                    $discountItem->document_type = $discount['discount_name'];
                    $discountItem->save();
                }
            }
        }

    }

    private function updateItemsAndBreakdowns($invoice, $request)
    {
        $count = count($request->item_group);
        $existingIds = [];
        foreach ($request->item_group as $item) {
            if ($this->kbModulePlural == 'progress-billing-invoices') {
                $this->projectPercents += $item['quantity'];
                $this->projectPercents -= $invoice->invoiceItems()->sum('qty');
                if ($this->projectPercents > 100) {
                    throw new \Exception("$this->ucModuleSingle percent complete will exceed 100%.");
                }

                $projectTerm = Project::findOrFail($request->project_id);
                $currentTerm = $projectTerm
                    ->terms()
                    ->where('invoice_item_id', $item['id'])
                    ->first();
                if ($currentTerm) {
                    $currentTerm->invoice_item_id = null;
                    $currentTerm->invoice_id = null;
                    $currentTerm->save();
                }
            }

            // if (isset($item['discounts'])) {
            //     $invi->discount = array_sum(array_column($item['discounts'], 'discount_amount'));
            // }

            $invi = InvoiceItem::updateOrCreate(
                ['id' => $item['id'] ?? ''],
                [
                    'invoice_id' => $invoice->id,
                    'item' => $item['item_name'],
                    'description' => $item['description'],
                    'qty' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'subtotal' => $item['subtotal'],
                    'vat_type' => $item['vat_type'],
                    'tax_code_id' => $item['tax_code_id'] ?? null,
                    'discount' => isset($item['discounts']) ? array_sum(array_column($item['discounts'], 'discount_amount')) : null,
                    'item_id' => $item['item_id'] ?? null,
                ]
            );

            $existingIds[] = $invi->id;
            $existingIdsBreak = [];
            if ($this->kbModulePlural == 'progress-billing-invoices') {
                $term = ContractTerm::find($item['percentage']);
                $term->invoice_id = $invoice->id;
                $term->invoice_item_id = $invi->id;
                $term->save();
            }
            $countBrk = isset($item['breakdowns']) ? count($item['breakdowns']) : 0;
            if ($countBrk > 0) {
                foreach ($item['breakdowns'] as $brk) {
                    $bri = ItemBreakdown::updateOrCreate(
                        ['id' => $brk['id'] ?? ''],
                        [
                            'invoice_item_id' => $invi->id,
                            'description' => $brk['description'],
                            'qty' => $brk['quantity'] ?? null,
                        ]
                    );
                    $existingIdsBreak[] = $bri->id;
                }
            }
            ItemBreakdown::where('invoice_item_id', $invi->id)
                ->whereNotIn('id', $existingIdsBreak)
                ->forceDelete();

            $countDiscount = isset($item['discounts']) ? count($item['discounts']) : 0;
            $existingIdsDiscount = [];
            if ($countDiscount > 0) {
                foreach ($item['discounts'] as $discount) {
                    $discountItem = DiscountItem::updateOrCreate(
                        ['id' => $discount['id'] ?? ''],
                        [
                            'invoice_item_id' => $invi->id,
                            'amount' => $discount['discount_amount'],
                            'value' => $discount['discount_value'],
                            'type' => $discount['discount_type'],
                            'document_type' => $discount['discount_name'],
                        ]
                    );
                    $existingIdsDiscount[] = $discountItem->id;
                }
            }

            DiscountItem::where('invoice_item_id', $invi->id)
                ->whereNotIn('id', $existingIdsDiscount)
                ->forceDelete();
        }

        $items = InvoiceItem::where('invoice_id', $invoice->id)
                ->whereNotIn('id', $existingIds)
                ->get();
        //Forcedelete event is not being captured in model static observer
        foreach ($items as $item) {
            if ($this->kbModulePlural == 'progress-billing-invoices') {
                if ($item->contractTerm) {
                    $item->contractTerm->invoice_item_id = null;
                    $item->contractTerm->invoice_id = null;
                    $item->contractTerm->save();
                    $item->forceDelete();
                }
            } else {
                $item->forceDelete();
            }
        }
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

        $exportClass = new InvoiceExport(
            $organization->id,
            $search,
            $startdate,
            $enddate,
            $this->getCategory(),
            $status,
            $has_journal_entry,
            $selectedApprover,
            $selectedReviewer,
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
        $startdate = $request->get('startdate', '');
        $enddate = $request->get('enddate', '');
        $search = $request->get('search', '');

        $status = $request->get('status', '');

        $exportClass = new InvoiceReconExport(
            $organization->id,
            $search,
            $startdate,
            $enddate,
            $this->getCategory(),
            $status
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route($this->getReturnPath('index'), array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function invoiceInitial(Request $request, $cipher = null)
    {
        $isForm = $request->isForm;
        if ($isForm) {
            $organization = $this->getOrganization();
            $category = $this->getCategory();

            return view(
                'emails.invoices.previews.invoice-initial',
                compact(
                    'organization',
                    'category',
                )
            );
        } else {
            $invoice = $this->moduleClass::with('invoiceItems.itemBreakdowns')
            ->whereCode(decrypt($cipher))
            ->firstOrFail();
            $organization = $this->getOrganization();

            return view(
                'emails.invoices.invoice-initial',
                compact(
                    'invoice',
                    'organization'
                )
            );
        }
    }

    public function invoiceReminder(Request $request, $cipher = null)
    {
        $isForm = $request->isForm;
        if ($isForm) {
            $organization = $this->getOrganization();
            $category = $this->getCategory();

            return view(
                'emails.invoices.previews.invoice-reminder',
                compact(
                    'organization',
                    'category',
                )
            );
        } else {
            $invoice = $this->moduleClass::with('invoiceItems.itemBreakdowns')
                ->whereCode(decrypt($cipher))
                ->with('histories')
                ->withSum('histories as total_paid', 'collection_history_invoice.amount')
                ->withSum(['debitNotes as total_decrease' => function($query){
                    $query->where('amount_type', 'decrease');
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Approve');
                    });
                }], 'debit_notes.total_amount')
                ->withSum(['debitNotes as total_increase' => function($query){
                    $query->where('amount_type', 'increase');
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Approve');
                    });
                }], 'debit_notes.total_amount')
                ->first();
            $organization = $this->getOrganization();

            return view(
                'emails.invoices.invoice-reminder',
                compact(
                    'invoice',
                    'organization'
                )
            );
        }
    }

    public function invoiceTaxcert(Request $request, $cipher = null)
    {
        $isForm = $request->isForm;
        if ($isForm) {
            $organization = $this->getOrganization();
            $category = $this->getCategory();

            return view(
                'emails.invoices.previews.invoice-taxcert',
                compact(
                    'organization',
                    'category',
                )
            );
        } else {
            $invoice = $this->moduleClass::with('invoiceItems.itemBreakdowns')
                ->whereCode(decrypt($cipher))
                ->with('histories')
                ->withSum('histories as total_paid', 'collection_history_invoice.amount')
                ->withSum(['debitNotes as total_decrease' => function($query){
                    $query->where('amount_type', 'decrease');
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Approve');
                    });
                }], 'debit_notes.total_amount')
                ->withSum(['debitNotes as total_increase' => function($query){
                    $query->where('amount_type', 'increase');
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Approve');
                    });
                }], 'debit_notes.total_amount')
                ->first();
            $organization = $this->getOrganization();

            return view(
                'emails.invoices.invoice-taxcert',
                compact(
                    'invoice',
                    'organization'
                )
            );
        }
    }

    public function invoiceEmail(Request $request, $cipher)
    {
        $messages = [
            'subject.required' => 'Subject field is required.',
            'subject.string' => 'Subject field invalid format has been input.',
            'subject.max' => 'Subject field has reached maximum characters.',
            'template_option.required' => 'Please select one of the template option.',
            'template_option.in' => 'Invalid type of template has been selected.',
            'recipient_email.required' => 'At least 1 recipient is required.',
            'recipient_email.min' => 'At least 1 recipient is required.',
            'recipient_email.array'=> 'Invalid format of recipient.',
        ];
        $request->validate([
            'subject' => ['required','string','max:255'],
            'template_option' => ['required','in:initial,payment,taxcert'],
            'recipient_email' => ['required','array','min:1',new MultipleEmailArrayRule('To')],
            'cc_email' => ['nullable','array',new MultipleEmailArrayRule('CC')],
            'bcc_email' => ['nullable','array',new MultipleEmailArrayRule('BCC')],
        ],$messages);
        DB::beginTransaction();

        try{
            $invoice = $this->moduleClass::with('invoiceItems.itemBreakdowns')
                ->whereCode(decrypt($cipher))
                ->with('histories')
                ->withSum('histories as total_paid', 'collection_history_invoice.amount')
                ->withSum(['debitNotes as total_decrease' => function($query){
                    $query->where('amount_type', 'decrease');
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Approve');
                    });
                }], 'debit_notes.total_amount')
                ->withSum(['debitNotes as total_increase' => function($query){
                    $query->where('amount_type', 'increase');
                    $query->whereHas('latestStatus', function ($query_status) {
                        $query_status->where('name', 'Approve');
                    });
                }], 'debit_notes.total_amount')
                ->first();
            $organization = $this->getOrganization();
            $email_history = $this->storeEmailHistory($invoice, $organization, $request, 'sending');
            $batch = Bus::batch([
                new SendToClient(
                    $invoice,
                    $organization,
                    $request->template_option,
                    $request->subject,
                    $request->recipient_email,
                    $request->cc_email ?? [],
                    $request->bcc_email ?? [],
                )
            ])
            ->then(function (Batch $batch) use ($email_history) {
                $history = $email_history;
                $history->status = 'success';
                $history->save();
            })
            ->catch(function (Batch $batch, Throwable $e) use ($email_history) {
                $history = $email_history;
                $history->status = 'failed';
                $history->save();
            })
            ->onConnection('redis')
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_emails')
            ->dispatch();


            if ($invoice->currentStatus()->name == 'Draft'){
                $status = new StatusFlag([
                    'name' => 'Sent to client',
                    'remarks' => "$this->ucModuleSingle sent to client for review",
                ]);
                $invoice->statusFlags()->save($status);
                tracelog($invoice, 'sent to client for review');
            }

            DB::commit();

            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withSuccess('Successfully Sent to Client.');
        } catch (\Exception $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error("Error Creating Payment Request {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withDanger(
                "The email could not be sent.
                Please contact your system administrator if the issue continues."
            );
        }
    }

    /**
     * Summary of storeEmailHistory
     * @param \App\Models\Inflows\Invoice $invoice
     * @param \App\Models\Organization $organization
     * @param mixed $request
     * @param string $status
     * @return object
     */
    private function storeEmailHistory($invoice, $organization, $request, $status = 'sending')
    {
        $email_history = EmailHistory::create([
            'invoice_id' => $invoice->id,
            'organization_id' => $organization->id,
            'template' => $request->template_option,
            'subject' => $request->subject,
            'receiver' => $request->recipient_email,
            'cc_receiver' => $request->cc_email,
            'bcc_receiver' => $request->bcc_email,
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
            'status' => $status,
        ]);

        return $email_history;
    }

    public function document(Request $request, $cipher)
    {
        $decipher = decrypt($cipher);
        $invoice = $this->moduleClass::where('code', $decipher)
            ->with('histories')
            ->withSum('histories as total_paid', 'collection_history_invoice.amount')
            ->withSum(['invoiceItems as total_non_vat' => function($query){
                $query->where('vat_type', 'NVS');
            }], 'invoice_items.subtotal')
            ->withSum(['debitNotes as total_decrease' => function($query){
                $query->where('amount_type', 'decrease');
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->withSum(['debitNotes as total_increase' => function($query){
                $query->where('amount_type', 'increase');
                $query->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Approve');
                });
            }], 'debit_notes.total_amount')
            ->firstOrFail();
        $organization = $invoice->organization;
        $project = $invoice->project;
        $for_unbilled = 0;
        $contractTerm = null;
        if ($this->kbModulePlural == 'progress-billing-invoices') {
            if ($project) {
                foreach ($project->invoices as $invoicex) {
                    $for_unbilled += $invoicex->invoiceItems->where('created_at', '<=', $invoice->created_at)->sum('subtotal');
                }
                $contractTerm = $project->terms->where('invoice_id', $invoice->id)->first();
            }
        }

        if ($invoice) {

            if($invoice->tax_code){
                $statuses = [
                    'Approved' => 'Approved',
                    'Sent to client' => 'Sent to client',
                    'Partially collected' => 'Partially collected',
                    'Fully collected' => 'Fully collected',
                    'Tax certificate on-hand' => 'Tax certificate on-hand',
                ];
            }
            else{
                $statuses = [
                    'Approved' => 'Approved',
                    'Sent to client' => 'Sent to client',
                    'Partially collected' => 'Partially collected',
                    'Fully collected' => 'Fully collected',
                ];
            }


            return view(
                "portal.inflows.{$this->kbModulePlural}.document-guest",
                compact(
                    'organization',
                    'cipher',
                    'statuses',
                    'invoice',
                    'project',
                    'for_unbilled',
                    'contractTerm'
                )
            );
        } else {
            return abort(404);
        }
    }

    public function fetchDueDate(Request $request, $cipher)
    {
        $decipher = decrypt($cipher);
        $due_date = $this->moduleClass::where('code', $decipher)->pluck('due_date')->first();

        return response()->json([
            'due_date' => $due_date
        ]);
    }
}
