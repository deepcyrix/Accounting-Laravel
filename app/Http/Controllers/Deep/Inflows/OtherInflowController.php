<?php

namespace App\Http\Controllers\Deep\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Deep\OtherInflowStoreRequest;
use App\Http\Requests\Deep\OtherInflowUpdateRequest;
use App\Models\Activity;
use App\Models\Customer;
use App\Models\DefaultSignatory;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowItem;
use App\Models\MediaFile;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OtherInflowController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('view-any', OtherInflow::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Other Inflows for ' . $organization->name],
        ];
        $search = $request->get('search', '');
        $customers = Customer::organizationWide()->get();
        $otherinflows = OtherInflow::organizationWide()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $request->session()->forget('startdate');
        $request->session()->forget('enddate');

        if ($request->has('daterange')) {
            $ranges = explode(' - ', $request->daterange);
            $startdate = Carbon::createFromFormat('m/d/Y', $ranges[0]);
            $enddate = Carbon::createFromFormat('m/d/Y', $ranges[1]);
            $request->session()->put('startdate', $startdate->startOfDay());
            $request->session()->put('enddate', $enddate->endOfDay());
            $otherinflows = OtherInflow::organizationWide()
                ->search($search)
                ->sortable()
                ->whereBetween('expected_date', [$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        $request->session()->put('otherinflows', $otherinflows);

        if ($request->ajax()) {
            return view('deep.inflows.other-inflows.table', compact('otherinflows'));
        }
        $projects = Project::organizationWide()->get();

        return view('deep.inflows.other-inflows.index', compact('breadcrumbs', 'otherinflows', 'projects', 'customers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', OtherInflow::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('deep.other-inflows.index'), 'name'=>'Other Inflows'],
            ['name'=> 'Create Other Inflows Entry for ' . $organization->name],
        ];
        $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'other-inflows')->get()->sortBy('level');
        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();

        return view('deep.inflows.other-inflows.create', compact('breadcrumbs', 'organization', 'customers', 'projects', 'signatories'));
    }

    public function storeInflows($request, $expectedDate, $startDate = null, $endDate = null)
    {
        $ot = new OtherInflow();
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
        $ot->status = 'active';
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
        $this->authorize('create', OtherInflow::class);
        $isValidJson = Str::isJson($request->brk_lines);
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Other inflow items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            // Check if expected_date is within range_date if provided
            $startDate = null;
            $endDate = null;
            if (!empty($request->expected_date) && !empty($request->range_date)) {
                $rangeParts = getRangePeriod($request->range_date);
                $startDate = Carbon::parse($rangeParts[0]);
                $endDate = Carbon::parse($rangeParts[1]);
                $expectedDate = Carbon::parse($request->expected_date);

                if (!$expectedDate->between($startDate, $endDate)) {
                    return redirect()->back()
                        ->with('danger', 'Expected date should be within the range date.');
                }
            }
            // $project = Project::firstOrNew(['name' => $request->project]);
            // if (!$project->exists) {
            //     $project->save();
            //     tracelog($project, 'created');
            // }

            // $customer = Customer::firstOrNew(['name' => $request->customer]);
            // if (!$customer->exists) {
            //     $customer->save();
            //     tracelog($customer, 'created');
            // }
            switch($request->frequency) {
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
                    $x = $currentDate->addDay();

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

            return redirect()->route('deep.other-inflows.index')
                ->with('success', 'Other Inflow entries created!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.other-inflows.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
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
        $organization = auser()->organization;
        $decipher = vaultout($cipher);
        $ot = OtherInflow::where('code', $decipher)->first();
        $this->authorize('view', $ot, OtherInflow::class);

        if ($ot && $ot->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('deep.other-inflows.index'), 'name'=>'Other Inflows'],
                ['name'=>   'Other Inflow Entry details'],
            ];
            if ($ot->signatories->count() > 0) {
                $signatories = $ot->signatories->sortBy('level');
            } else {
                $signatories = DefaultSignatory::organizationWide()
                ->where('document_type', 'other-inflows')->get()->sortBy('level');
            }
            $projects = Project::organizationWide()->get();
            $activities = Activity::where('subject_type', OtherInflow::class)
                ->where('subject_id', $ot->id)
                ->get();

            return view(
                'deep.inflows.other-inflows.show',
                compact('breadcrumbs', 'organization', 'ot', 'activities', 'projects', 'signatories')
            );
        } else {
            return redirect()->route('deep.other-inflows.index')
                ->with('danger', 'Invalid Other Inflow entry..');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($cipher)
    {
        $organization = auser()->organization;
        $ot = OtherInflow::with('items')->whereCode(vaultout($cipher))->first();
        $this->authorize('update', $ot, OtherInflow::class);

        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('deep.other-inflows.index'), 'name'=>'Other Inflow'],
            ['name'=> 'Edit Other Inflow Entry for ' . $organization->name . ' #' . $ot->code],
        ];

        $customers = Customer::organizationWide()->get();
        $projects = Project::organizationWide()->get();

        return view(
            'deep.inflows.other-inflows.edit',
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
        if (!$isValidJson) {
            return redirect()->back()
                ->with('danger', 'Other inflow items contain invalid format.');
        }

        DB::beginTransaction();
        try {
            $organization = auser()->organization;
            $ot = OtherInflow::where('code', vaultout($cipher))->first();
            $this->authorize('update', $ot, OtherInflow::class);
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
                $ot->expected_date = null;
            }

            $ot->notes = $request->notes;
            $ot->project_id = $request->project_id;
            $ot->customer_id = $request->customer_id;
            $ot->status = 'active';
            $ot->creator_id = auser()->id;
            $ot->save();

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

            return redirect()->route('deep.other-inflows.show', vaultin($ot->code))
                ->with('success', 'Other Inflow entry Updated!');
            // return redirect()->route('deep.other-inflows.index')
            //         ->with('success', 'Other Inflow entry saved!');
        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('deep.other-inflows.index')
                ->with('danger', 'Something went wrong. Please try again.' . $e->getMessage());
        }
    }

    public function submit($cipher)
    {
        $ot = OtherInflow::whereCode(vaultout($cipher))->firstOrFail();
        if ($ot) {
            $ot->status = 'active';
            $ot->saveQuietly();
            $ot->submitted();
        }

        return redirect()->route('deep.other-inflows.show', vaultin($ot->code))->withSuccess('Other Inflow Entry has been submitted for printing.');
    }

    public function upload(Request $request, $cipher)
    {
        $request->validate([
            'entity_upload_file' => 'required|file|max:5120|mimes:pdf',
        ]);

        $ot = OtherInflow::whereCode(vaultout($cipher))->firstOrFail();
        if ($ot) {
            $ot->received_date = date('Y-m-d');
            $ot->status = 'received';

            $uuid = Str::uuid();
            //$ot->uuid = $uuid;
            if (request()->hasFile('entity_upload_file')) {
                $file = request()->file('entity_upload_file');
                $filename = str_replace(' ', '_', $uuid) . '_' . rand(10, 1000) . '.' . $file->getClientOriginalExtension();
                $path = $filename;
                $path = $file->storeAs('other-inflows/' . $ot->organization->code, $path);
                $media = new MediaFile([
                    'name' => $filename,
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

        return redirect()->route('deep.other-inflows.show', $cipher)->withSuccess('Other inflow offline file has been uploaded.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $ot = OtherInflow::organizationWide()
            ->where('id', $id)->first();
        $this->authorize('delete', $ot, OtherInflow::class);
        $ot->delete();

        return redirect()->route('deep.other-inflows.index')
                ->with('success', 'Other Inflow entry deleted!');
    }

    public function batchDelete(Request $request)
    {
        $this->authorize('delete-any', OtherInflow::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $ots = OtherInflow::find($bulkids);
        foreach ($ots as $ot) {
            $ot->delete();
        }

        return redirect()->route('deep.other-inflows.index')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function archives(Request $request)
    {
        $this->authorize('archive', OtherInflow::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['link'=> route('deep.other-inflows.index'), 'name'=>'Other Inflows'],
            ['name'=>'Other Inflow Archives for ' . $organization->name],
        ];
        $search = $request->get('search', '');

        $otherinflows = OtherInflow::organizationWide()
            ->onlyTrashed()
            ->search($search)
            ->sortable()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('deep.inflows.other-inflows.table', compact('otherinflows'));
        }

        return view('deep.inflows.other-inflows.archives', compact('breadcrumbs', 'otherinflows'));
    }

    public function forceDelete($id)
    {
        $otherinflow = OtherInflow::organizationWide()
            ->withTrashed()
            ->where('id', $id)->first();
        $this->authorize('force-delete', $otherinflow, OtherInflow::class);
        $otherinflow->forceDelete();

        return redirect()->route('deep.other-inflows.archives')
                ->with('success', 'Other Inflow entry deleted!');
    }

    public function batchForceDelete(Request $request)
    {
        $this->authorize('force-delete-any', OtherInflow::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $otherinflows = OtherInflow::withTrashed()->find($bulkids);
        foreach ($otherinflows as $so) {
            $so->forceDelete();
        }

        return redirect()->route('deep.other-inflows.archives')
            ->with('success', 'Selected entries have been deleted!');
    }

    public function restore($id)
    {
        $ot = OtherInflow::organizationWide()->withTrashed()->find($id);
        $this->authorize('restore', $ot, OtherInflow::class);
        $ot->restore();

        session()->flash('success', 'Other Inflow entry has been restored successfully!');

        return redirect()->route('deep.other-inflows.archives');
    }

    public function batchRestore(Request $request)
    {
        $this->authorize('restore-any', OtherInflow::class);
        $request->validate([
            'bulkids' => 'required',
        ], [
            'bulkids.required' => 'No selected entries to delete.',
        ]);

        $bulkids = explode(',', $request->bulkids);
        $otherinflows = OtherInflow::withTrashed()->find($bulkids);
        foreach ($otherinflows as $so) {
            $so->restore();
        }

        return redirect()->route('deep.other-inflows.archives')
            ->with('success', 'Selected entries have been restored!');
    }
}
