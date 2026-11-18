<?php

namespace App\Http\Controllers\Inflows;

use App\Exports\Inflows\OtherInflowExport;
use App\Exports\Inflows\OtherInflowReconExport;
use App\Exports\Inflows\Zip\OtherInflowZipExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\Core\UploadFileRequest;
use App\Http\Requests\OtherInflowStoreRequest;
use App\Http\Requests\OtherInflowUpdateRequest;
use App\Jobs\ProcessExport;
use App\Jobs\ProcessExportZip;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowItem;
use App\Models\Inflows\OtherInflowPeriod;
use App\Models\MediaFile;
use App\Models\Project;
use App\Models\StatusFlag;
use App\Notifications\OtherInflowReceivedNotification;
use App\Services\PdfCacheManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Browsershot\Browsershot;
use Spatie\LaravelPdf\Facades\Pdf;

class OtherInflowController extends Controller
{
    private $moduleClass = OtherInflow::class;

    private $kbModulePlural = 'other-inflows'; //kebab-case

    private $ucModulePlural; //upper-case words plural form

    private $ucModuleSingle; //upper-case words singular for

    protected $moduleSlug; // e.g. sales-invoices
    protected $moduleTitlePlural; // e.g. Sales Invoices
    protected $moduleTitleSingular; // e.g. Sales Invoice
    protected $moduleLowercaseSingular; // e.g. sales invoicem

    public function __construct()
    {
        $this->moduleSlug = 'other-inflows'; // e.g. sales-invoices
        $this->moduleTitlePlural = ucwords(kebabToWords($this->moduleSlug)); // e.g. Sales Invoices
        $this->moduleTitleSingular = singularize($this->moduleTitlePlural); // e.g. Sales Invoice
        $this->moduleLowercaseSingular = strtolower($this->moduleTitleSingular); // e.g. sales invoice
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userside = userside();
        $moduleGroup = $isView ? "inflows.$this->moduleSlug" : $this->moduleSlug;

        return "$userside.$moduleGroup.$redirect";
    }

    private function getOrganization()
    {
        return auser()->organization;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => "$this->moduleTitlePlural for $organization->name"],
        ];
        $listedStatus = listStatuses($this->moduleSlug, null);

        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $otherinflows = OtherInflowPeriod::organizationWide()
            ->with([
                'otherInflows',
                'project',
                'customer',
                'creator',
            ])
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->bankReconStatus($request->get('recon_status'))
            // ->journalEntryFilter($request->has_journal_entry, 'grand_total')
            // ->whenUserHasAnyPermission(
            //     ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            // )
            ->latest();

        $otherinflows = setSessionDateRangePaginate($request, 'otherinflows', $otherinflows, 'start_date');


        return view(
            $this->getReturnPath('index', 1),
            compact('breadcrumbs', 'otherinflows', 'listedStatus')
        );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create($type)
    {
        $frequencies = [
            'onetime' => 'create-onetime',
            'daily' => 'create-daily',
            'weekly' => 'create-weekly',
            'monthly' => 'create-monthly',
            'quarterly' => 'create-quarterly',
            'yearly' => 'create-yearly',
            'custom' => 'create',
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
            ['link' => route($this->getReturnPath('index')), 'name' => $this->moduleTitlePlural],
            ['name' => "Create $frequency $this->moduleTitlePlural Entry for $organization->name"],
        ];
        $signatories = DefaultSignatory::organizationWide()
            ->typeWide($this->kbModulePlural)
            ->get()->sortBy('level');

        request()->merge([
            'type' => $type
        ]);

        return view(
            $this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'signatories')
        );
    }


    public function storePeriod($request, $startDate = null , $endDate = null, $period = null, bool $logActivity = true)
    {
        if ($period == null) {
            $period = new OtherInflowPeriod;
            $period->organization_id = auser()->active_organization_id;
            $period->creator_id = auser()->id;
            $log = "created";
        }
        else {
            $period = OtherInflowPeriod::where('code', decrypt($period))
                ->firstOrFail();
            $log = "updated";
        }

        $period->project_id = $request->project_id;
        $period->customer_id = $request->customer_id;
        $period->organization_branch_id = $request->organization_branch_id;

        $period->period = $request->type;
        $period->start_date = $startDate;
        $period->end_date = $endDate;
        $period->weekday = $request->weekday;
        $period->grand_total = 0;
        $period->description = $request->description;
        $period->notes = $request->notes;

        // Address
        $period->address_id = $request->selected_customer_address_id;
        $period->save();
        if ($logActivity) {
            tracelog($period, $log);
        }
        createSignatories($period, $request);
        $this->setFlags($period, $request, $log, $logActivity);

        if ($period->project_id) {
            attachCustomerToProject(project: $period->project, customerId: $request->customer_id);
        }

        return $period;
    }

    public function storeInflows($request, $expectedDate, $parent_period, $startDate = null, $endDate = null, ?array $block = null, bool $logActivity = true)
    {
        // 1. Try to find the existing inflow: by submitted id first (custom re-dating),
        //    else by date as today. Note: this module intentionally does NOT use withTrashed().
        $ot = null;

        if ($block !== null && ! empty($block['id'])) {
            $ot = OtherInflow::where('other_inflow_period_id', $parent_period->id)
                ->where('id', $block['id'])
                ->first();
        }

        if (! $ot) {
            $ot = OtherInflow::where('other_inflow_period_id', $parent_period->id)
                ->whereDate('expected_date', $expectedDate)
                ->first();
        }

        if (!$ot) {
            $ot = new $this->moduleClass();
            $ot->organization_id = auser()->active_organization_id;
            $ot->creator_id = auser()->id;
            $log = 'created';
        } else {
            $log = 'updated';
        }

        // 2. Fill attributes
        $ot->description = $request->description;
        $ot->frequency = $request->type;
        $ot->expected_date = $expectedDate;
        $ot->start_date = $startDate;
        $ot->end_date = $endDate;
        $ot->weekday = $request->weekday;
        $ot->project_id = $request->project_id;
        $ot->customer_id = $request->customer_id;
        $ot->organization_branch_id = $request->organization_branch_id;
        $ot->notes = $request->notes;
        $ot->other_inflow_period_id = $parent_period->id;

        // Address
        $ot->address_id = $request->selected_customer_address_id;

        if ($block !== null) {
            $ot->total_expected_amt = collect($block['items'] ?? [])->sum(function ($item) {
                return floatval(str_replace(',', '', $item['expected_amt'] ?? 0));
            });
        } else {
            $ot->total_expected_amt = $request->total_amt_breakdown_inp;
        }

        $ot->save();
        if ($logActivity) {
            tracelog($ot, $log);
        }
        createSignatories($ot, $request);
        $this->setFlags($ot, $request, $log, $logActivity);

        // 3. Handle inflow items
        if ($block !== null) {
            $inflowItems = collect($block['items'] ?? [])->map(fn ($i) => (object) $i);
        } else {
            $inflowItems = collect(json_decode($request->brk_lines));
        }

        $existingIds = [];

        if ($inflowItems->isNotEmpty()) {
            foreach ($inflowItems as $oi) {
                $oii = OtherInflowItem::updateOrCreate(
                    ['id' => $oi->id ?? null], // only updates if id is provided
                    [
                        'organization_id' => auser()->active_organization_id,
                        'other_inflow_id' => $ot->id,
                        'inflow_item' => $oi->inflow_item,
                        'expected_amt' => $oi->expected_amt,
                    ]
                );
                $existingIds[] = $oii->id;
            }

            // delete items that are not in the new payload
            OtherInflowItem::where('other_inflow_id', $ot->id)
                ->whereNotIn('id', $existingIds)
                ->delete();
        }

        return $ot;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(OtherInflowStoreRequest $request)
    {
        $this->authorize('create', $this->moduleClass);

        if ($request->type !== 'custom') {
            $isValidJson = Str::isJson($request->brk_lines);
            if (! $isValidJson) {
                return redirect()->back()
                    ->withDanger("$this->ucModuleSingle items contain invalid format.");
            }
        }

        DB::beginTransaction();

        try {
            // Check if expected_date is within range_date if provided
            $startDate = null;
            $endDate = null;
            $expectedDate = Carbon::now()->format('Y-m-d');
            if (! empty($request->range_date)) {
                $rangeParts = getRangePeriod($request->range_date);
                $startDate = Carbon::parse($rangeParts[0]);
                $endDate = Carbon::parse($rangeParts[1]);

                $expectedDate = $startDate;
            }

            if (! empty($request->expected_date)) {
                $expectedDate = Carbon::parse($request->expected_date);
            }

            switch ($request->type) {
                case 'onetime':
                    $parent_period = $this->storePeriod(
                        $request,
                        $expectedDate,
                        $expectedDate
                    );
                    $this->storeInflows(request: $request, expectedDate: $request->expected_date, parent_period: $parent_period);

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();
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
                        $this->storeInflows(
                            request: $request,
                            expectedDate: $currentDate,
                            parent_period: $parent_period,
                            startDate: $startDate,
                            endDate: $endDate);
                    }

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();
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
                            $this->storeInflows(
                                request: $request,
                                expectedDate: $currentDate,
                                parent_period: $parent_period,
                                startDate: $startDate,
                                endDate: $endDate);
                        }
                        $currentDate->addDay();
                    }

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();
                    break;
                case 'monthly':
                    $currentDate = Carbon::parse($startDate->copy())->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $selectedDay = $currentDate->day;

                    while ($currentDate->lte($endDate)) {
                        $targetDate = $currentDate->copy()->day(
                            min($selectedDay, $currentDate->daysInMonth) // handles months with < 31 days
                        );
                        // if ($currentDate->day === $selectedDay) {
                        if ($targetDate->between($startDate, $endDate)) {
                            $this->storeInflows(
                                request: $request,
                                expectedDate: $currentDate,
                                parent_period: $parent_period,
                                startDate: $startDate,
                                endDate: $endDate);
                        }
                        $currentDate->addMonth();
                    }

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();
                    break;
                case 'quarterly':
                    $expectedDate = Carbon::parse($startDate->copy())->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $recurrences = getQuarterlyRecurrences($startDate, $endDate, $expectedDate);
                    foreach ($recurrences as $recurrence) {
                        $this->storeInflows(
                            request: $request,
                            expectedDate: $recurrence,
                            parent_period: $parent_period,
                            startDate: $startDate,
                            endDate: $endDate);
                    }

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();
                    break;
                case 'yearly':
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate
                    );
                    $startYear = Carbon::parse($startDate)->year;
                    $endYear = Carbon::parse($endDate)->year;
                    $expectedDate = Carbon::parse($startDate->copy())->copy();
                    $currentDate = Carbon::parse($expectedDate)->setYear($startYear);

                    while ($currentDate->year <= $endYear) {
                        $this->storeInflows(
                            request: $request,
                            expectedDate: $currentDate,
                            parent_period: $parent_period,
                            startDate: $startDate,
                            endDate: $endDate);
                        $currentDate->addYear();
                    }

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();
                    break;
                case 'custom':
                    $blocks = json_decode($request->entries, true) ?: [];
                    $dates  = collect($blocks)->pluck('date')->map(fn ($d) => Carbon::parse($d))->sort()->values();
                    $rangeStart = $dates->first();
                    $rangeEnd   = $dates->last();

                    $parent_period = $this->storePeriod($request, $rangeStart, $rangeEnd);

                    foreach ($blocks as $block) {
                        $this->storeInflows(
                            request: $request,
                            expectedDate: Carbon::parse($block['date']),
                            parent_period: $parent_period,
                            startDate: $rangeStart,
                            endDate: $rangeEnd,
                            block: $block
                        );
                    }

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();
                    break;
                default:
                    break;
            }

            DB::commit();

            return redirect()
                ->route($this->getReturnPath('showPeriod'), encrypt($parent_period->code))
                ->withSuccess("$this->ucModuleSingle entries created!");
        } catch (\Exception $e){
            DB::rollback();

            \Illuminate\Support\Facades\Log::error(
                "OtherInflow Store Transaction Error: {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );
            report($e);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong while creating the entries. No changes were saved. Please contact your system administrator.");
        }

    }


    public function showPeriod(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $decipher = decrypt($cipher);
        $period = OtherInflowPeriod::where('code', $decipher)
            ->with('otherInflows')
            ->firstOrFail();
        // $this->authorize('view', $ot, $this->moduleClass);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->moduleTitlePlural],
            ['link' => route($this->getReturnPath('showPeriod'), encrypt($period->code)), 'name' => "$this->moduleTitleSingular Entry details"],
        ];

        $activities = Activity::where('subject_type', OtherInflowPeriod::class)
                ->where('subject_id', $period->id)
                ->get();

        return view(
            $this->getReturnPath('show-period', 1),
            compact(
                'breadcrumbs',
                'organization',
                'period',
                'activities',
                // 'signatories',
                'cipher'
            )
        );
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\View\View
     */
    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $decipher = decrypt($cipher);
        $ot = $this->moduleClass::where('code', $decipher)
            ->with('otherInflowPeriod')
            ->first();
        $this->authorize('view', $ot, $this->moduleClass);

        if ($ot && $ot->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->moduleTitlePlural],
                ['link' => route($this->getReturnPath('show'), encrypt($ot->code)), 'name' => "$this->moduleTitleSingular Entry details"],
            ];
            if ($ot->signatories->count() > 0) {
                $signatories = $ot->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                    ->typeWide($this->kbModulePlural)
                    ->get()->sortBy('level');
            }
            $projects = Project::organizationWide()->get();
            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $ot->id)
                ->get();

            $statuses = listStatuses($this->moduleSlug, $ot);
            return view(
                $this->getReturnPath('show', 1),
                compact(
                    'breadcrumbs',
                    'organization',
                    'ot',
                    'activities',
                    'projects',
                    'signatories',
                    'cipher',
                    'statuses'
                )
            );
        } else {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($cipher, $type)
    {
        $frequencies = [
            'onetime' => 'edit-onetime',
            'daily' => 'edit-daily',
            'weekly' => 'edit-weekly',
            'monthly' => 'edit-monthly',
            'quarterly' => 'edit-quarterly',
            'yearly' => 'edit-yearly',
            'custom' => 'edit',
        ];

        if (! array_key_exists($type, $frequencies)) {
            abort(404); // or handle invalid types as needed
        }
        $frequency = ucfirst($type);
        $organization = $this->getOrganization();
        $ot = OtherInflowPeriod::with([
                'otherInflows',
                'otherInflows.items'
            ])
            ->whereCode(decrypt($cipher))
            ->first();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->moduleTitlePlural],
            ['name' => "Edit $this->moduleTitleSingular Entry for $organization->name #$ot->code"],
        ];

        request()->merge([
            'type' => $type
        ]);

        return view(
            $this->getReturnPath('edit', 1),
            compact('breadcrumbs', 'organization', 'ot')
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(OtherInflowStoreRequest $request, $cipher, bool $logActivity = true)
    {
        if ($request->type !== 'custom') {
            $isValidJson = Str::isJson($request->brk_lines);
            if (! $isValidJson) {
                return redirect()->back()
                    ->withDanger("$this->ucModuleSingle items contain invalid format.");
            }
        }

        DB::beginTransaction();

        try {
            // Check if expected_date is within range_date if provided
            $startDate = null;
            $endDate = null;
            $expectedDate = Carbon::now()->format('Y-m-d');
            if (! empty($request->range_date)) {
                $rangeParts = getRangePeriod($request->range_date);
                $startDate = Carbon::parse($rangeParts[0]);
                $endDate = Carbon::parse($rangeParts[1]);

                $expectedDate = $startDate;
            }

            if (! empty($request->expected_date)) {
                $expectedDate = Carbon::parse($request->expected_date);
            }

            switch ($request->type) {
                case 'onetime':
                    $parent_period = $this->storePeriod(
                        $request,
                        $expectedDate,
                        $expectedDate,
                        $cipher,
                        $logActivity
                    );
                    $otherInflow = $this->storeInflows(request: $request, expectedDate: $expectedDate, parent_period: $parent_period, logActivity: $logActivity);

                    $parent_period->otherInflows()
                        ->whereNotIn('id', [$otherInflow->id])
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();
                    break;
                case 'daily':
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate,
                        $cipher,
                        $logActivity
                    );
                    $interval = $startDate->diffInDays($endDate);
                    $entriesCount = $interval + 1;

                    $validInflows = [];
                    for ($i = 0; $i < $entriesCount; $i++) {
                        $currentDate = $startDate->copy()->addDays($i);
                        $inflow = $this->storeInflows(
                            request: $request,
                            expectedDate: $currentDate,
                            parent_period: $parent_period,
                            startDate: $startDate,
                            endDate: $endDate, logActivity: $logActivity
                        );
                        $validInflows[] = $inflow->id;
                    }

                    $parent_period->otherInflows()
                        ->whereNotIn('id', $validInflows)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'weekly':
                    $currentDate = $startDate->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate,
                        $cipher,
                        $logActivity
                    );

                    $selectedWeekday = $request->weekday;

                    $validInflows = [];
                    while ($currentDate->lte($endDate)) {
                        if ($currentDate->format('N') == $request->weekday) {
                            $inflow = $this->storeInflows(
                                request: $request,
                                expectedDate: $currentDate,
                                parent_period: $parent_period,
                                startDate: $startDate,
                                endDate: $endDate, logActivity: $logActivity
                            );
                            $validInflows[] = $inflow->id;
                        }
                        $currentDate->addDay();
                    }

                    $parent_period->otherInflows()
                        ->whereNotIn('id', $validInflows)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'monthly':
                    $currentDate = Carbon::parse($startDate->copy())->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate,
                        $cipher,
                        $logActivity
                    );
                    $selectedDay = $currentDate->day;
                    $validInflows = [];
                    while ($currentDate->lte($endDate)) {
                        $targetDate = $currentDate->copy()->day(
                            min($selectedDay, $currentDate->daysInMonth) // handles months with < 31 days
                        );
                        // if ($currentDate->day === $selectedDay) {
                        if ($targetDate->between($startDate, $endDate)) {
                            $inflow = $this->storeInflows(
                                request: $request,
                                expectedDate: $currentDate,
                                parent_period: $parent_period,
                                startDate: $startDate,
                                endDate: $endDate);

                            $validInflows[] = $inflow->id;
                        }
                        $currentDate->addMonth();
                    }

                    $parent_period->otherInflows()
                        ->whereNotIn('id', $validInflows)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'quarterly':
                    $expectedDate = Carbon::parse($startDate->copy())->copy();
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate,
                        $cipher,
                        $logActivity
                    );
                    $recurrences = getQuarterlyRecurrences($startDate, $endDate, $expectedDate);

                    $validInflows = [];
                    foreach ($recurrences as $recurrence) {
                        $inflow = $this->storeInflows(
                            request: $request,
                            expectedDate: $recurrence,
                            parent_period: $parent_period,
                            startDate: $startDate,
                            endDate: $endDate, logActivity: $logActivity
                        );

                        $validInflows[] = $inflow->id;
                    }

                    $parent_period->otherInflows()
                        ->whereNotIn('id', $validInflows)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'yearly':
                    $parent_period = $this->storePeriod(
                        $request,
                        $startDate,
                        $endDate,
                        $cipher,
                        $logActivity
                    );
                    $startYear = Carbon::parse($startDate)->year;
                    $endYear = Carbon::parse($endDate)->year;
                    $expectedDate = Carbon::parse($startDate->copy())->copy();
                    $currentDate = Carbon::parse($expectedDate)->setYear($startYear);

                    $validInflows = [];
                    while ($currentDate->year <= $endYear) {
                        $inflow = $this->storeInflows(
                            request: $request,
                            expectedDate: $currentDate,
                            parent_period: $parent_period,
                            startDate: $startDate,
                            endDate: $endDate, logActivity: $logActivity
                        );

                        $validInflows[] = $inflow->id;
                        $currentDate->addYear();
                    }

                    $parent_period->otherInflows()
                        ->whereNotIn('id', $validInflows)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();

                    break;
                case 'custom':
                    $blocks = json_decode($request->entries, true) ?: [];
                    $dates  = collect($blocks)->pluck('date')->map(fn ($d) => Carbon::parse($d))->sort()->values();
                    $rangeStart = $dates->first();
                    $rangeEnd   = $dates->last();

                    $parent_period = $this->storePeriod($request, $rangeStart, $rangeEnd, $cipher, $logActivity);

                    $validInflows = [];
                    foreach ($blocks as $block) {
                        $inflow = $this->storeInflows(
                            request: $request,
                            expectedDate: Carbon::parse($block['date']),
                            parent_period: $parent_period,
                            startDate: $rangeStart,
                            endDate: $rangeEnd,
                            block: $block,
                            logActivity: $logActivity
                        );
                        $validInflows[] = $inflow->id;
                    }

                    $parent_period->otherInflows()
                        ->whereNotIn('id', $validInflows)
                        ->forceDelete();

                    $parent_period->grand_total = $parent_period->otherInflows()->sum('total_expected_amt');
                    $parent_period->saveQuietly();

                    break;
            }

            if (! empty($request->expected_date)) {
                $expectedDate = Carbon::parse($request->expected_date);
            }



            DB::commit();
            return redirect()
                ->route($this->getReturnPath('showPeriod'), encrypt($parent_period->code))
                ->withSuccess("$this->ucModuleSingle entries updated!");
        } catch (\Exception $e){
            DB::rollback();

            \Illuminate\Support\Facades\Log::error(
                "OtherInflow Update Transaction Error: {$e->getMessage()}",
                ['stack' => $e->getTraceAsString()]
            );
            report($e);

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Something went wrong while updating the entries. No changes were saved. Please contact your system administrator.");
        }

    }

    public function submit(Request $request, $cipher)
    {
        $period = OtherInflowPeriod::whereCode(decrypt($cipher))
            ->with('otherInflows')
            ->firstOrFail();
        if ($period) {
            $this->setFlags($period, $request, 'updated');
            $other_inflows = $period->otherInflows;
            foreach ($other_inflows as $ot) {
                $this->setFlags($ot, $request, 'updated');
            }
        }

        return redirect()
            ->route($this->getReturnPath('showPeriod'), encrypt($period->code))
            ->withSuccess("$this->ucModuleSingle Entry has been submitted for printing.");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $ot = OtherInflowPeriod::organizationWide()
            ->where('id', $id)->firstOrFail();
        // $this->authorize('delete', $ot, $this->moduleClass);
        $ot->delete();

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("$this->moduleTitleSingular entry deleted!");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', $this->moduleClass);
        $bulkids = array_filter(explode(',', $request->bulkids));
        $modelType = $request->get('model_type', 'period');

        if ($modelType === 'allocation') {
            // Delete BudgetAllocation models
            $allocations = OtherInflow::find($bulkids);
            foreach ($allocations as $ba) {
                $ba->delete();
                tracelog($ba, 'deleted');
            }
        } elseif ($modelType === 'mixed') {
            // Mixed selection of Periods and Allocations is not allowed for batch delete.
            throw ValidationException::withMessages([
                'message' => 'Batch delete failed: mixed selection detected. Please select only Other Inflow Periods OR Budget Inflows, not both.'
            ]);
        } else {
            // Default: delete BudgetAllocationPeriod models
            $allocations = OtherInflowPeriod::find($bulkids);
            foreach ($allocations as $ba) {
                $ba->delete();
                tracelog($ba, 'deleted');
            }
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
            ['link' => route($this->getReturnPath('index')), 'name' => $this->moduleTitlePlural],
            ['name' => "$this->ucModuleSingle Archives for $organization->name"],
        ];
        $search = $request->get('search', '');

        $otherinflows = OtherInflowPeriod::organizationWide()
            // ->onlyTrashed()
            ->withTrashed()
            ->search($search)
            ->sortable()
            ->whenUserHasAnyPermission(
                ["review {$this->kbModulePlural}", "approver {$this->kbModulePlural}"]
            )
            ->where(function ($query) {
                $query->onlyTrashed() // periods that are deleted
                    ->orWhereHas('otherInflows', function ($sub) {
                        $sub->onlyTrashed(); // periods that have deleted allocations
                    })
                    ;
            })
            ->latest()
            ->paginate(50)
            ->withQueryString();

        if ($request->ajax()) {
            return view($this->getReturnPath('new-table', 1), compact('otherinflows'));
        }

        return view(
            $this->getReturnPath('archives', 1),
            compact('breadcrumbs', 'otherinflows')
        );
    }

    public function forceDelete($id)
    {
        $otherinflow = OtherInflowPeriod::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        // $this->authorize('force-delete', $otherinflow, $this->moduleClass);
        $otherinflow->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('force-delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $otherinflows = OtherInflowPeriod::withTrashed()->find($bulkids);
        foreach ($otherinflows as $order) {
            $order->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $ot = OtherInflowPeriod::organizationWide()->withTrashed()->findOrFail($id);
        // $this->authorize('restore', $ot, $this->moduleClass);
        $ot->restore();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry has been restored successfully!");
    }

    public function batchRestore(BulkActionsRequest $request)
    {
        $this->authorize('restore-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $otherinflows = OtherInflowPeriod::withTrashed()->find($bulkids);
        foreach ($otherinflows as $order) {
            $order->restore();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been restored!');
    }

    public function export(ExportRequest $request)
    {
        // $this->authorize('export', $this->getCategoryPolicy());
        $organization = auser()->organization;

        $startdate = $request->get('startdate', '');
        $enddate = $request->get('enddate', '');
        $search = $request->get('search', '');

        $status = $request->get('status', '');

        $exportClass = new OtherInflowExport(
            $organization->id,
            $search,
            $startdate,
            $enddate,
            $status,
            $request->get('recon_status')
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

        $exportClass = new OtherInflowReconExport(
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
        $modelType = $request->model_type ?? 'period';

        $bulkids = explode(',', $request->bulkids);
        $entitiesIds = [];

        // If specific IDs are provided (for checked items), use them
        if ($request->has('bulkids')) {
            $entitiesIds = $bulkids;
        }

        if ($modelType === 'allocation') {

            $model_type = 'allocation';
        } elseif ($modelType === 'mixed') {
            // Mixed selection of Periods and Other Inflows is not allowed for batch delete.
            throw ValidationException::withMessages([
                'message' => 'Batch export failed: mixed selection detected. Please select only Other Inflow Periods OR Other Inflow, not both.'
            ]);
        } else {
            $model_type = 'period';
        }

        $exportClass = new OtherInflowZipExport(
            $organization->id,
            $entitiesIds,
            $model_type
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
        $ot = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $documentView = "portal.inflows.{$this->kbModulePlural}.document";

        return compact('organization', 'ot', 'documentView');
    }

    /**
     * Generate PDF content for a other inflow
     */
    private function generatePdfContent($cipher)
    {
        $data = $this->preparePdf($cipher);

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
            \Illuminate\Support\Facades\Log::error("Error generating PDF for Other Inflow {$e->getMessage()}", [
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
        $ot = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $cacheKey = PdfCacheManager::getCacheKey($ot->id, $ot->updated_at);

        // Get or generate cached PDF
        $pdfPath = PdfCacheManager::getOrGenerate($ot->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher));

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Other_Inflow-' . $ot->code . '.pdf"',
        ]);
    }

    public function downloadPdf(Request $request, $cipher)
    {
        $ot = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $cacheKey = PdfCacheManager::getCacheKey($ot->id, $ot->updated_at);

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($ot->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->download($pdfPath, "Other_Inflow-{$ot->code}.pdf");
    }

    public function printPdf($cipher)
    {
        $ot = $this->moduleClass::organizationWide()->whereCode(decrypt($cipher))->first();
        $cacheKey = PdfCacheManager::getCacheKey($ot->id, $ot->updated_at);

        // Get or generate cached PDF
        try {
            $pdfPath = PdfCacheManager::getOrGenerate($ot->organization->code, $cacheKey, fn() => $this->generatePdfContent($cipher));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route($this->getReturnPath('show'), $cipher)
                ->withDanger(
                    "An error occurred while generating the PDF for printing. Please try again or contact your system administrator if the issue continues."
                );
        }

        return response()->file($pdfPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Other_Inflow-' . $ot->code . '.pdf"',
        ]);
    }

    private function setFlags($module, $request, $action, bool $logActivity = true)
    {
        if ($request->status == 'draft') {
            $status = new StatusFlag([
                'name' => 'Draft',
                'remarks' => "$this->moduleTitleSingular draft $action",
            ]);
            $module->statusFlags()->save($status);
            if ($logActivity) {
                tracelog($module, "draft $action");
            }
        } else if ($request->status == 'active') {
            $status = new StatusFlag([
                'name' => 'Active',
                'remarks' => "$this->moduleTitleSingular save as active",
            ]);
            $module->statusFlags()->save($status);
            if ($logActivity) {
                tracelog($module, 'save as active');
            }
        } else if ($request->status == 'received') {
            $status = new StatusFlag([
                'name' => 'Received',
                'date' => $request->transaction_date,
                'remarks' => "$this->moduleTitleSingular set as received",
            ]);
            $module->statusFlags()->save($status);
            if ($logActivity) {
                tracelog($module, 'set as received');
            }
        } else {
            $status = new StatusFlag([
                'name' => 'None',
                'remarks' => "",
            ]);
            $module->statusFlags()->save($status);
            if ($logActivity) {
                tracelog($module, '');
            }
        }
    }
}
