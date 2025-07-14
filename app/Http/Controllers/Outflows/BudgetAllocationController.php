<?php

namespace App\Http\Controllers\Outflows;

use App\Exports\Outflows\BudgetAllocationExport;
use App\Exports\Outflows\BudgetAllocationReconExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\AllocationStoreRequest;
use App\Http\Requests\AllocationUpdateRequest;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\Outflows\AttachPrfRequest;
use App\Jobs\ProcessExport;
use App\Models\Activity;
use App\Models\DefaultSignatory;
use App\Models\MediaFile;
use App\Models\StatusFlag;
use App\Models\Outflows\AllocationItem;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\Outflows\PaymentRequest;
use App\Notifications\BudgetAllocationProcessedNotification;
use App\Notifications\StatusChangedNotification;
use App\Rules\DecryptAndCheckIfExists;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;

class BudgetAllocationController extends Controller
{
    private $moduleClass = BudgetAllocation::class;

    private $kbModulePlural = 'budget-allocations';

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
            ['name' => 'Documents'],
            ['name' => "$this->ucModulePlural for $organization->name"],
        ];

        $listedStatus = listStatuses('budget-allocations', null);

        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $allocations = BudgetAllocationPeriod::organizationWide()
            ->with([
                'vendor',
                'creator',
                'project',
            ])
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->search($search)
            ->latest();

        $allocations = setSessionDateRangePaginate($request, 'allocations', $allocations, 'request_date');

        if ($request->ajax()) {
            return view($this->getReturnPath('new-table', 1), compact('allocations'));
        }

        return view(
            $this->getReturnPath('index', 1),
            compact('breadcrumbs', 'allocations', 'search', 'listedStatus')
        );
    }

    public function create($type)
    {
        $frequencies = [
            'onetime' => 'create-onetime',
            'daily' => 'create-daily',
            'weekly' => 'create-weekly',
            'monthly' => 'create-monthly',
            'quarterly' => 'create-quarterly',
            'yearly' => 'create-yearly',
        ];

        if (! array_key_exists($type, $frequencies)) {
            abort(404); // or handle invalid types as needed
        }
        $frequency = ucfirst($type);
        $this->authorize('create', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Create $frequency $this->ucModuleSingle Entry for $organization->name"],
        ];
        $signatories = DefaultSignatory::organizationWide()
            ->typeWide($this->kbModulePlural)
            ->get()->sortBy('level');
        // $projects = Project::organizationWide()->get();

        request()->merge([
            'type' => $type
        ]);

        return view(
            $this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'signatories')
        );
    }

    public function storePeriod($request, $startDate = null, $endDate = null)
    {
        $period = new BudgetAllocationPeriod;
        $period->organization_id = auser()->active_organization_id;
        $period->project_id = $request->project_id;
        $period->vendor_id = $request->vendor_id;
        $period->creator_id = auser()->id;

        $period->period = $request->frequency;
        $period->start_date = $startDate;
        $period->end_date = $endDate;
        $period->weekday = $request->weekday;
        $period->grand_total = 0;
        $period->purpose = $request->purpose;
        $period->requestor = $request->requestor;
        $period->notes = $request->notes;

        $period->save();
        tracelog($period, 'created');
        createSignatories($period, $request);
        $this->setFlags($period, $request, 'created');

        return $period;
    } 

    public function storeAllocation($request, $approxDate, $parent_period, $startDate = null, $endDate = null)
    {
        $ba = new $this->moduleClass();
        $ba->organization_id = auser()->active_organization_id;
        $ba->creator_id = auser()->id;
        $ba->project_id = $request->project_id;
        $ba->payee_id = $request->vendor_id;
        $ba->budget_allocation_period_id = $parent_period->id;

        $ba->requestor = $request->requestor;
        $ba->purpose = $request->purpose;
        $ba->request_date = $request->request_date;

        $ba->frequency = $request->frequency;

        $ba->approx_date = $approxDate;
        $ba->start_date = $startDate;
        $ba->end_date = $endDate;

        $ba->total_amt = $request->total_amt_breakdown_inp;
        $ba->notes = $request->notes;
        $ba->save();
        tracelog($ba, 'created');
        createSignatories($ba, $request);
        $this->setFlags($ba, $request, 'created');
        $items = json_decode($request->so_lines);
        $count = count($items);
        if ($count > 0) {
            foreach ($items as $item) {
                $soi = new AllocationItem();
                $soi->budget_allocation_id = $ba->id;
                $soi->allocation_item = $item->budget_item;
                $soi->approx_amt = $item->budget_amt;
                $soi->organization_id = auser()->active_organization_id;
                $soi->save();
                tracelog($soi, 'created');
            }
        }
        $parent_period->grand_total += $ba->total_amt;
        $parent_period->saveQuietly();
    }

    public function store(AllocationStoreRequest $request)
    {
        $this->authorize('create', $this->moduleClass);
        $isValidJson = Str::isJson($request->so_lines);
        if (! $isValidJson) {
            return redirect()->back()
                ->withDanger("$this->ucModuleSingle items contain invalid format");
        }

        DB::beginTransaction();
        try {
            // Check if request_date is within range_date if provided
            $startDate = null;
            $endDate = null;
            $approxDate = Carbon::now()->format('Y-m-d');
            if (! empty($request->range_date)) {
                $rangeParts = getRangePeriod($request->range_date);
                $startDate = Carbon::parse($rangeParts[0]);
                $endDate = Carbon::parse($rangeParts[1]);

                $approxDate = $startDate;

                if (! $approxDate->between($startDate, $endDate)) {
                    return redirect()->back()
                        ->withDanger('Expected date should be within the range date.');
                }
            }

            if (! empty($request->request_date)) {
                $approxDate = Carbon::parse($request->request_date);
            }

            switch ($request->frequency) {
                case 'onetime':
                    $parent_period = $this->storePeriod(
                        $request,
                        $approxDate,
                        $approxDate
                    );
                    $this->storeAllocation($request, $request->request_date, $parent_period);
                    break;
                case 'daily':
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $interval = $startDate->diffInDays($endDate);
                    $entriesCount = $interval + 1;

                    for ($i = 0; $i < $entriesCount; $i++) {
                        $currentDate = $startDate->copy()->addDays($i);
                        $this->storeAllocation($request, $currentDate, $parent_period ,$startDate, $endDate);
                    }
                    break;
                case 'weekly':
                    $currentDate = $startDate->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $selectedWeekday = $request->weekday;

                    while ($currentDate->lte($endDate)) {
                        if ($currentDate->format('N') == $selectedWeekday) {
                            $this->storeAllocation($request, $currentDate, $parent_period , $startDate, $endDate);
                        }
                        $currentDate->addDay();
                    }
                    break;
                case 'monthly':
                    $currentDate = Carbon::parse($request->request_date)->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $selectedDay = $currentDate->day;

                    while ($currentDate->lte($endDate)) {
                        if ($currentDate->day === $selectedDay) {
                            $this->storeAllocation($request, $currentDate, $parent_period,$startDate, $endDate);
                        }
                        $currentDate->addMonth();
                    }
                    break;
                case 'quarterly':
                    $approxDate = Carbon::parse($request->request_date);
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $recurrences = getQuarterlyRecurrences($startDate, $endDate, $approxDate);
                    foreach ($recurrences as $recurrence) {
                        $this->storeAllocation($request, $recurrence, $parent_period,$startDate, $endDate);
                    }
                    break;
                case 'yearly':
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $startYear = Carbon::parse($startDate)->year;
                    $endYear = Carbon::parse($endDate)->year;
                    $approxDate = Carbon::parse($request->request_date)->copy();
                    $currentDate = Carbon::parse($approxDate)->setYear($startYear);

                    while ($currentDate->year <= $endYear) {
                        $this->storeAllocation($request, $currentDate, $parent_period, $startDate, $endDate);
                        $currentDate->addYear();
                    }
                    break;
                default:
                    break;
            }
            DB::commit();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withSuccess("$this->ucModuleSingle entries created!");
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
        }
    }

    public function destroy($id)
    {
        $allocation = BudgetAllocationPeriod::organizationWide()
            ->where('id', $id)->firstOrFail();
        // $this->authorize('delete', $allocation, $this->moduleClass);
        $allocation->delete();
        tracelog($allocation, 'deleted');

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $allocations = BudgetAllocationPeriod::find($bulkids);
        foreach ($allocations as $ba) {
            $ba->delete();
            tracelog($ba, 'deleted');
        }

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess('Selected entries have been deleted!');
    }


    public function showPeriod(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $decipher = decrypt($cipher);
        $period = BudgetAllocationPeriod::where('code', $decipher)
            ->with('budgetAllocations')
            ->firstOrFail();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            [
                'link' => route($this->getReturnPath('index')),
                'name' => $this->ucModulePlural,
            ],
            ['name' => "$this->ucModuleSingle details"],
        ];

        $activities = Activity::where('subject_type', BudgetAllocationPeriod::class)
            ->where('subject_id', $period->id)->get();

        return view(
            $this->getReturnPath('show-period', 1),
            compact(
                'breadcrumbs',
                'organization',
                'period',
                'activities',
                'cipher'
            )
        );

    }

    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $allocation = $this->moduleClass::organizationWide()
            ->with([
                'paymentRequests',
                'bankTransactions',
            ])
            ->whereCode(decrypt($cipher))
            ->first();
        $this->authorize('view', $allocation, $this->moduleClass);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            [
                'link' => route($this->getReturnPath('index')),
                'name' => $this->ucModulePlural,
            ],
            ['name' => "$this->ucModuleSingle details"],
        ];

        if ($allocation->signatories->count() > 0) {
            $signatories = $allocation->signatories->sortBy('level');
        } else {
            $signatories = DefaultSignatory::organizationWide()
                ->typeWide($this->kbModulePlural)->get()->sortBy('level');
        }
        $activities = Activity::where('subject_type', $this->moduleClass)
            ->where('subject_id', $allocation->id)->get();

        $statuses = listStatuses($this->kbModulePlural, $allocation);

        $paymentRequests = PaymentRequest::organizationWide()
            // ->where('mop', $this->mop)
            ->whereHas('latestStatus', function ($query_status) {
                $query_status->where('name', 'Approved');
            })
            ->orderBy('created_at','desc')
            ->get();

        return view(
            $this->getReturnPath('show', 1),
            compact(
                'breadcrumbs',
                'organization',
                'signatories',
                'allocation',
                'activities',
                'statuses',
                'paymentRequests',
                'cipher'
            )
        );
    }

    public function submit(Request $request, $cipher)
    {
        $ba = BudgetAllocationPeriod::whereCode(decrypt($cipher))->firstOrFail();
        if ($ba) {
            $this->setFlags($ba, $request, 'updated');
            tracelog($ba, 'approved');
            Notification::send($ba->creator, new StatusChangedNotification($ba));
            $budget_allocations = $ba->budgetAllocations;
            foreach ($budget_allocations as $allocation) {
                $this->setFlags($allocation, $request, 'updated');
                $allocation->approved();
                // $allocation->approvedChild();
            }
        }

        return redirect()
            ->route($this->getReturnPath('showPeriod'), $cipher)
            ->withSuccess("$this->ucModuleSingle Entry has been submitted for printing.");
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            [
                'link' => route($this->getReturnPath('index')),
                'name' => $this->ucModulePlural,
            ],
            ['name' => "$this->ucModuleSingle Archives for $organization->name"],
        ];
        $search = $request->get('search', '');

        $allocations = BudgetAllocationPeriod::organizationWide()
            ->onlyTrashed()
            ->sortable()
            ->search($search)
            ->latest()
            ->paginate(50)
            ->withQueryString();

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('allocations'));
        }

        return view(
            $this->getReturnPath('archives', 1),
            compact('breadcrumbs', 'allocations')
        );
    }

    public function forceDelete($id)
    {
        $allocation = BudgetAllocationPeriod::organizationWide()
            ->withTrashed()
            ->where('id', $id)->firstOrFail();
        $this->authorize('force-delete', $allocation, $this->moduleClass);
        $allocation->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('force-delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $allocations = BudgetAllocationPeriod::withTrashed()->find($bulkids);
        foreach ($allocations as $order) {
            $order->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $ba = BudgetAllocationPeriod::organizationWide()->withTrashed()->find($id);
        // $this->authorize('restore', $ba, $this->moduleClass);
        $ba->restore();
        tracelog($ba, 'restored');

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry has been restored successfully!");
    }

    public function batchRestore(BulkActionsRequest $request)
    {
        $this->authorize('restore-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $allocations = BudgetAllocationPeriod::withTrashed()->find($bulkids);
        foreach ($allocations as $ba) {
            $ba->restore();
            tracelog($ba, 'restored');
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been restored!');
    }

    public function edit($cipher, $type)
    {
        $frequencies = [
            'onetime' => 'edit-onetime',
            'daily' => 'edit-daily',
            'weekly' => 'edit-weekly',
            'monthly' => 'edit-monthly',
            'quarterly' => 'edit-quarterly',
            'yearly' => 'edit-yearly',
        ];

        if (! array_key_exists($type, $frequencies)) {
            abort(404); // or handle invalid types as needed
        }
        $frequency = ucfirst($type);

        $organization = $this->getOrganization();
        $ba = $this->moduleClass::with('allocationItems')
            ->whereCode(decrypt($cipher))
            ->first();
        $this->authorize('update', $ba, $this->moduleClass);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            [
                'link' => route($this->getReturnPath('index')),
                'name' => $this->ucModulePlural,
            ],
            ['name' => "Edit $this->ucModuleSingle Entry for $organization->name #$ba->code"],
        ];

        $viewPath = $frequencies[$type];

        return view(
            $this->getReturnPath($viewPath, 1),
            compact('breadcrumbs', 'organization', 'ba')
        );
    }

    public function update(AllocationUpdateRequest $request, $cipher)
    {
        $isValidJson = Str::isJson($request->so_lines);
        if (! $isValidJson) {
            return redirect()
                ->back()
                ->withDanger('Budget allocations items contain invalid format.');
        }

        $organization = $this->getOrganization();
        $validated = $request->validated();
        DB::beginTransaction();
        try {
            $decipher = decrypt($cipher);
            $ba = $this->moduleClass::organizationWide()
                ->whereCode($decipher)
                ->lockForUpdate()->first();
            $this->authorize('update', $ba, $this->moduleClass);
            $ba->organization_id = $organization->id;
            $ba->requestor = $request->requestor;
            $ba->purpose = $request->purpose;
            $ba->request_date = $request->request_date;

            $ba->payee_id = $request->vendor_id;
            $ba->frequency = $request->frequency;

            if ($request->frequency == 'onetime') {
                $ba->approx_date = $request->approx_date;
            } else {
                $ranges = explode(' - ', $request->range_date);
                $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
                $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);

                $ba->start_date = $startdate;
                $ba->end_date = $enddate;
                $ba->approx_date = $request->approx_date;
            }

            $ba->total_amt = $request->total_amt_breakdown_inp;
            $ba->project_id = $request->project_id;
            $ba->creator_id = auser()->id;
            $ba->notes = $request->notes;
            $ba->status = $request->status;
            $ba->save();
            createSignatories($ba, $request);

            $items = json_decode($request->so_lines);
            $count = count($items);
            if ($count > 0) {
                foreach ($items as $item) {
                    $soi = AllocationItem::updateOrCreate(
                        ['id' => $item->id],
                        [
                            'budget_allocation_id' => $ba->id,
                            'allocation_item' => $item->budget_item,
                            'approx_amt' => $item->budget_amt,
                            'organization_id' => $organization->id,
                        ]
                    );
                    $existingIds[] = $soi->id;
                }
                AllocationItem::where('budget_allocation_id', $ba->id)
                    ->whereNotIn('id', $existingIds)
                    ->delete();
            }
            DB::commit();

            if ($ba->status == 'draft') {
                tracelog($ba, 'drafted');
            } else {
                tracelog($ba, 'active');
            }

            $status_msg = [
                'draft' => "$this->ucModuleSingle form saved as draft!",
                'active' => "$this->ucModuleSingle form saved for printing!",
            ];

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($ba->code))
                ->withSuccess($status_msg[$request->status]);
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
        }
    }

    public function removeItem($id)
    {
        $item = AllocationItem::find($id);
        $item->delete();

        return response()->json('success');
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
        $status = session('status') ?? '';

        ProcessExport::dispatch(new BudgetAllocationExport($organization->id, $startdate, $enddate, $status), $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function exportBankRecon(ExportRequest $request)
    {
        $organization = auser()->organization;

        // Filter
        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }

        $status = session('status') ?? '';

        ProcessExport::dispatch(new BudgetAllocationReconExport($organization->id, $startdate, $enddate, $status), $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    public function attachPrf(AttachPrfRequest $request, $cipher) 
    {
        $allocation = $this->moduleClass::organizationWide()
                ->with('bankTransactions')
                ->whereCode(decrypt($cipher))
                ->lockForUpdate()->firstOrFail();

        $paymentRequest = PaymentRequest::whereCode(decrypt($request->payment_request))->firstOrFail();

        $remaining_balance = $paymentRequest->total_amt - $paymentRequest->relatedManyToMany()->sum('pivot.amount');

        // Prevent duplicate attach: check if already exists in pivot
        $alreadyAttached = $allocation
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
                ->withWarning("$this->ucModuleSingle amount exceeded the Remaining amount to be attached.");
        }

        if (($allocation->paymentRequests->sum('pivot.amount') + floatval($request->amount_allocate)) < floatval($allocation->total_amt)) {

        } else {
            $allocation->processed_date = date('Y-m-d H:i:s');
            $allocation->save();
            $request->merge([
                'status' => 'payment_request_initiated',
                'transaction_date' => $allocation->processed_date
            ]);

            $this->setflags($allocation, $request, '');
        }   

        
        $allocation->paymentRequests()->attach($paymentRequest->id, [
            'amount' => $request->amount_allocate ?? $allocation->total_amt
        ]);
        $allocation->approvedChild();

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been attached to a Payment Request.");
    }

    protected function preparePdf($cipher)
    {
        $organization = $this->getOrganization();
        $allocation = $this->moduleClass::organizationWide()
            ->whereCode(decrypt($cipher))->first();

        $documentView = "portal.outflows.{$this->kbModulePlural}.document";

        $html = view('_partials.displays.pdf-generation-template', compact('organization', 'allocation', 'documentView'))->render();

        $pdfContent = Browsershot::html($html)
            ->format('A4')
            ->showBackground()
            ->margins(10, 10, 10, 10)
            ->noSandbox()
            ->timeout(30)
            ->disableJavascript()
            ->pdf();

        return [
            'allocation' => $allocation,
            'pdfContent' => $pdfContent,
        ];
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Budget_Allocation-{$data['allocation']->code}.pdf",
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Budget_Allocation-{$data['allocation']->code}.pdf",
        ]);
    }

    public function printPdf($cipher)
    {
        $data = $this->preparePdf($cipher);

        $pdfPath = storage_path("app/public/{$data['allocation']->code}.pdf");

        file_put_contents($pdfPath, $data['pdfContent']); 
        
        $pdfUrl = asset("storage/{$data['allocation']->code}.pdf");

        return view('_partials.functions.pdf-print', compact('pdfUrl'));
    }

    private function setFlags($module, $request, $action)
    {
        if ($request->status == 'draft') {
            $status = new StatusFlag([
                'name' => 'Draft',
                'remarks' => "$this->ucModuleSingle draft $action",
            ]);
            $module->statusFlags()->save($status);
            tracelog($module, "draft $action");
        } 
        else if ($request->status == 'active') {
            $status = new StatusFlag([
                'name' => 'Active',
                'remarks' => "$this->ucModuleSingle save as active",
            ]);
            $module->statusFlags()->save($status);
            tracelog($module, 'save as active');
        } 
        else if ($request->status == 'processed') {
            $status = new StatusFlag([
                'name' => 'Processed',
                'date' => $request->transaction_date,
                'remarks' => "$this->ucModuleSingle set as processed",
            ]);
            $module->statusFlags()->save($status);
            tracelog($module, 'set as processed');
        } else if ($request->status == 'payment_request_initiated') {
            $status = new StatusFlag([
                'name' => 'Payment Request Initiated',
                // 'date' => $request->transaction_date,
                'remarks' => "$this->ucModuleSingle attached to a payment request",
            ]);
            $module->statusFlags()->save($status);
            tracelog($module, 'attached to a payment request');
        } else {
            $status = new StatusFlag([
                'name' => 'None',
                'remarks' => "",
            ]);
            $module->statusFlags()->save($status);
            tracelog($module, '');
        }
    }
}
