<?php

namespace App\Http\Controllers\Inflows;

use App\Exports\Inflows\OtherInflowExport;
use App\Exports\Inflows\OtherInflowReconExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Http\Requests\Core\ExportRequest;
use App\Http\Requests\OtherInflowStoreRequest;
use App\Http\Requests\OtherInflowUpdateRequest;
use App\Jobs\ProcessExport;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowItem;
use App\Models\MediaFile;
use App\Models\Project;
use App\Notifications\OtherInflowReceivedNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;

class OtherInflowController extends Controller
{
    private $moduleClass = OtherInflow::class;

    private $kbModulePlural = 'other-inflows'; //kebab-case

    private $ucModulePlural; //upper-case words plural form

    private $ucModuleSingle; //upper-case words singular form

    public function __construct()
    {
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userside = userside();
        $moduleGroup = $isView ? "inflows.$this->kbModulePlural" : $this->kbModulePlural;

        return "$userside.$moduleGroup.$redirect";
    }

    private function getOrganization()
    {
        return auser()->organization;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', $this->moduleClass);
        $organization = $this->getOrganization();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['name' => "$this->ucModulePlural for $organization->name"],
        ];
        $listedStatus = listStatuses($this->kbModulePlural, null);

        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $otherinflows = $this->moduleClass::organizationWide()
            ->with([
                'moneyable.currency',
                'project',
                'creator',
            ])
            ->search($search)
            ->sortable()
            ->statusSort($status, $listedStatus)
            ->latest()
            ->paginate(50)
            ->withQueryString();
        $request->session()->forget('startdate');
        $request->session()->forget('enddate');

        if ($request->has('daterange')) {
            $ranges = explode(' - ', $request->daterange);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
            $request->session()->put('startdate', $startdate->startOfDay());
            $request->session()->put('enddate', $enddate->endOfDay());
            $otherinflows = $this->moduleClass::organizationWide()
                ->search($search)
                ->sortable()
                ->whereBetween('expected_date', [$startdate, $enddate])
                ->latest()
                ->paginate(50)
                ->withQueryString();
        }

        $request->session()->put('otherinflows', $otherinflows);

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('otherinflows'));
        }

        return view(
            $this->getReturnPath('index', 1),
            compact('breadcrumbs', 'otherinflows', 'listedStatus')
        );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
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
            ['name' => "Create $frequency $this->ucModulePlural Entry for $organization->name"],
        ];
        $signatories = DefaultSignatory::organizationWide()
            ->typeWide($this->kbModulePlural)
            ->get()->sortBy('level');
        $projects = Project::organizationWide()->get();

        $viewPath = $frequencies[$type];

        return view(
            $this->getReturnPath($viewPath, 1),
            compact('breadcrumbs', 'organization', 'projects', 'signatories')
        );
    }

    public function storeInflows($request, $expectedDate, $startDate = null, $endDate = null)
    {
        $ot = new $this->moduleClass();
        $ot->organization_id = auser()->active_organization_id;
        $ot->description = $request->description;
        $ot->total_expected_amt = $request->total_amt_breakdown_inp;
        $ot->frequency = $request->frequency;
        $ot->expected_date = $expectedDate;
        $ot->start_date = $startDate;
        $ot->end_date = $endDate;
        $ot->project_id = $request->project_id;
        $ot->customer_id = $request->customer_id;
        $ot->notes = $request->notes;
        $ot->status = $request->status;
        $ot->creator_id = auser()->id;
        $ot->save();
        tracelog($ot, 'created');
        createSignatories($ot, $request);

        $inflowItems = json_decode($request->brk_lines);
        $count = count($inflowItems);
        if ($count > 0) {
            foreach ($inflowItems as $oi) {
                $oii = new OtherInflowItem();
                $oii->organization_id = auser()->active_organization_id;
                $oii->other_inflow_id = $ot->id;
                $oii->inflow_item = $oi->inflow_item;
                $oii->expected_amt = $oi->expected_amt;
                $oii->save();
                tracelog($oii, 'created');
            }
        }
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
        $isValidJson = Str::isJson($request->brk_lines);
        if (! $isValidJson) {
            return redirect()->back()
                ->withDanger("$this->ucModuleSingle items contain invalid format.");
        }

        DB::beginTransaction();
        try {
            // Check if expected_date is within range_date if provided
            $startDate = null;
            $endDate = null;
            if (! empty($request->range_date)) {
                $rangeParts = getRangePeriod($request->range_date);
                $startDate = Carbon::parse($rangeParts[0]);
                $endDate = Carbon::parse($rangeParts[1]);

                $expectedDate = $startDate;
                if (! empty($request->expected_date)) {
                    $expectedDate = Carbon::parse($request->expected_date);
                }
            }

            switch ($request->frequency) {
                case 'onetime':
                    $this->storeInflows($request, $request->expected_date);
                    break;
                case 'daily':
                    $interval = $startDate->diffInDays($endDate);
                    $entriesCount = $interval + 1;

                    for ($i = 0; $i < $entriesCount; $i++) {
                        $currentDate = $startDate->copy()->addDays($i);
                        $this->storeInflows($request, $currentDate, $startDate, $endDate);
                    }
                    break;
                case 'weekly':
                    $currentDate = $startDate->copy();
                    $selectedWeekday = $request->weekday;

                    while ($currentDate->lte($endDate)) {
                        if ($currentDate->format('N') == $selectedWeekday) {
                            $this->storeInflows($request, $currentDate, $startDate, $endDate);
                        }
                        $currentDate->addDay();
                    }
                    break;
                case 'monthly':
                    $currentDate = Carbon::parse($request->expected_date)->copy();
                    $selectedDay = $currentDate->day;

                    while ($currentDate->lte($endDate)) {
                        if ($currentDate->day === $selectedDay) {
                            $this->storeInflows($request, $currentDate, $startDate, $endDate);
                        }
                        $currentDate->addMonth();
                    }
                    break;
                case 'quarterly':
                    $expectedDate = Carbon::parse($request->expected_date);
                    $recurrences = getQuarterlyRecurrences($startDate, $endDate, $expectedDate);
                    foreach ($recurrences as $recurrence) {
                        $this->storeInflows($request, $recurrence, $startDate, $endDate);
                    }
                    break;
                case 'yearly':
                    $startYear = Carbon::parse($startDate)->year;
                    $endYear = Carbon::parse($endDate)->year;
                    $expectedDate = Carbon::parse($request->expected_date)->copy();
                    $currentDate = Carbon::parse($expectedDate)->setYear($startYear);

                    while ($currentDate->year <= $endYear) {
                        $this->storeInflows($request, $currentDate, $startDate, $endDate);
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $cipher)
    {
        $organization = $this->getOrganization();
        $decipher = decrypt($cipher);
        $ot = $this->moduleClass::where('code', $decipher)->first();
        $this->authorize('view', $ot, $this->moduleClass);

        if ($ot && $ot->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['name' => "$this->ucModuleSingle Entry details"],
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

            return view(
                $this->getReturnPath('show', 1),
                compact('breadcrumbs', 'organization', 'ot', 'activities', 'projects', 'signatories', 'cipher')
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
     * @return \Illuminate\Http\Response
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
        ];

        if (! array_key_exists($type, $frequencies)) {
            abort(404); // or handle invalid types as needed
        }
        $frequency = ucfirst($type);
        $organization = $this->getOrganization();
        $ot = $this->moduleClass::with('items')
            ->whereCode(decrypt($cipher))
            ->first();
        $this->authorize('update', $ot, $this->moduleClass);

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Documents'],
            ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
            ['name' => "Edit $this->ucModuleSingle Entry for $organization->name #$ot->code"],
        ];

        $viewPath = $frequencies[$type];

        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();

        return view(
            $this->getReturnPath($viewPath, 1),
            compact('breadcrumbs', 'organization', 'projects', 'ot', 'customers')
        );
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(OtherInflowUpdateRequest $request, $cipher)
    {
        $isValidJson = Str::isJson($request->brk_lines);
        if (! $isValidJson) {
            return redirect()->back()
                ->withDanger("$this->ucModuleSingle items contain invalid format.");
        }

        DB::beginTransaction();
        try {
            $organization = $this->getOrganization();
            $ot = $this->moduleClass::where('code', decrypt($cipher))
                ->lockForUpdate()->first();
            $this->authorize('update', $ot, $this->moduleClass);
            $ot->organization_id = $organization->id;
            $ot->description = $request->description;

            $ot->total_expected_amt = $request->total_amt_breakdown_inp;
            $ot->frequency = $request->frequency;

            if ($request->frequency == 'onetime') {
                $ot->expected_date = $request->expected_date;
                $ot->start_date = null;
                $ot->end_date = null;
            } else {
                $ranges = explode(' - ', $request->range_date);
                $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
                $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);

                $ot->start_date = $startdate;
                $ot->end_date = $enddate;
                $ot->expected_date = $request->expected_date;
            }

            $ot->notes = $request->notes;
            $ot->project_id = $request->project_id;
            $ot->customer_id = $request->customer_id;
            $ot->status = $request->status;
            $ot->creator_id = auser()->id;
            $ot->save();
            createSignatories($ot, $request);

            $items = json_decode($request->brk_lines);
            $count = count($items);
            if ($count > 0) {
                $existingIds = [];
                foreach ($items as $item) {
                    $soi = OtherInflowItem::updateOrCreate(
                        ['id' => $item->id],
                        [
                            'other_inflow_id' => $ot->id,
                            'inflow_item' => $item->inflow_item,
                            'expected_amt' => $item->expected_amt,
                            'organization_id' => $organization->id,
                        ]
                    );
                    $existingIds[] = $soi->id;
                }
                OtherInflowItem::where('other_inflow_id', $ot->id)
                    ->whereNotIn('id', $existingIds)
                    ->delete();
            }

            DB::commit();
            tracelog($ot, 'updated');

            return redirect()
                ->route($this->getReturnPath('show'), encrypt($ot->code))
                ->withSuccess("$this->ucModuleSingle entry Updated!");
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger('Something went wrong. Please try again.'.$e->getMessage());
        }
    }

    public function submit($cipher)
    {
        $ot = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($ot) {
            $ot->status = 'active';
            $ot->saveQuietly();
            $ot->submitted();
        }

        return redirect()
            ->route($this->getReturnPath('show'), encrypt($ot->code))
            ->withSuccess("$this->ucModuleSingle Entry has been submitted for printing.");
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        /** @var \App\Models\Inflows\OtherInflow $ot */
        $ot = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();
        if ($ot) {
            // $ot->received_date = date('Y-m-d');
            $ot->status = 'received';

            $uuid = Str::uuid();
            $obfusedEntryCode = obfuscate($ot->code);
            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                $filename = obfuscate($ot->organization->code)."/other-inflows/$obfusedEntryCode/ff/".$basicName;
                $path = $filename;
                storeSftpFile($path, $file);

                $media = new MediaFile([
                    'name' => $basicName,
                    'uuid' => $uuid,
                    'attachment' => $path,
                    'type' => 'ff',
                    'creator_id' => auser()->id,
                ]);
                $ot->attachments()->save($media);
            }
            $ot->saveQuietly();
            $ot->uploaded();
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle offline file has been uploaded.");
    }

    public function received(Request $request, $cipher)
    {
        $request->validate([
            'received_date' => 'required|date',
        ]);

        $ot = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();

        if ($ot) {
            $ot->received_date = $request->received_date;
            $ot->saveQuietly();
            $ot->received();

            Notification::send($ot->creator, new OtherInflowReceivedNotification($ot));
        }

        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle has been mark as received.");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $ot = $this->moduleClass::organizationWide()
            ->where('id', $id)->firstOrFail();
        $this->authorize('delete', $ot, $this->moduleClass);
        $ot->delete();

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $this->authorize('delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $ots = $this->moduleClass::find($bulkids);
        foreach ($ots as $ot) {
            $ot->delete();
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

        $otherinflows = $this->moduleClass::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(50)
            ->withQueryString();

        if ($request->ajax()) {
            return view($this->getReturnPath('table', 1), compact('otherinflows'));
        }

        return view(
            $this->getReturnPath('archives', 1),
            compact('breadcrumbs', 'otherinflows')
        );
    }

    public function forceDelete($id)
    {
        $otherinflow = $this->moduleClass::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('force-delete', $otherinflow, $this->moduleClass);
        $otherinflow->forceDelete();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry deleted!");
    }

    public function batchForceDelete(BulkActionsRequest $request)
    {
        $this->authorize('force-delete-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $otherinflows = $this->moduleClass::withTrashed()->find($bulkids);
        foreach ($otherinflows as $order) {
            $order->forceDelete();
        }

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess('Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $ot = $this->moduleClass::organizationWide()->withTrashed()->findOrFail($id);
        $this->authorize('restore', $ot, $this->moduleClass);
        $ot->restore();

        return redirect()
            ->route($this->getReturnPath('archives'))
            ->withSuccess("$this->ucModuleSingle entry has been restored successfully!");
    }

    public function batchRestore(BulkActionsRequest $request)
    {
        $this->authorize('restore-any', $this->moduleClass);
        $bulkids = explode(',', $request->bulkids);
        $otherinflows = $this->moduleClass::withTrashed()->find($bulkids);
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

        if (session('startdate') && session('enddate')) {
            $startdate = session('startdate');
            $enddate = session('enddate');
        } else {
            $startdate = Carbon::now()->startOfMonth()->toDateString();
            $enddate = Carbon::now()->endOfMonth()->toDateString();
        }
        $status = session('status') ?? '';

        ProcessExport::dispatch(new OtherInflowExport($organization->id, $startdate, $enddate, $status), $request->file_name, auth()->user(), 'local_public')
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

        ProcessExport::dispatch(new OtherInflowReconExport($organization->id, $startdate, $enddate, $status), $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route($this->getReturnPath('index'))
            ->withInfo('Your Export has begun and will processed in background.');
    }

    protected function preparePdf($cipher)
    {
        $organization = $this->getOrganization();
        $decipher = decrypt($cipher);
        $ot = $this->moduleClass::where('code', $decipher)->first();

        $documentView = "portal.inflows.{$this->kbModulePlural}.document";

        $html = view('_partials.displays.pdf-generation-template', compact('organization', 'ot', 'documentView', 'cipher'))->render();

        $pdfContent = Browsershot::html($html)
            ->format('A4')
            ->showBackground()
            ->margins(10, 10, 10, 10)
            ->noSandbox()
            ->timeout(30)
            ->disableJavascript()
            ->pdf();

        return [
            'ot' => $ot,
            'pdfContent' => $pdfContent,
        ];
    }

    public function printPdf($cipher)
    {
        $data = $this->preparePdf($cipher);

        $pdfPath = storage_path("app/public/{$data['ot']->code}.pdf");

        file_put_contents($pdfPath, $data['pdfContent']); 
        
        $pdfUrl = asset("storage/{$data['ot']->code}.pdf");

        return view('_partials.functions.pdf-print', compact('pdfUrl'));
    }

    public function viewPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=Other-Inflow-{$data['ot']->code}.pdf",
        ]);

    }

    public function downloadPdf(Request $request, $cipher)
    {
        $data = $this->preparePdf($cipher);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=Other-Inflow-{$data['ot']->code}.pdf",
        ]);

    }
}
