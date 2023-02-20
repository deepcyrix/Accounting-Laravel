<?php

namespace App\Http\Controllers\Portal\Inflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\OtherInflowStoreRequest;
use App\Http\Requests\Portal\OtherInflowUpdateRequest;
use App\Models\Activity;
use App\Models\Inflows\OtherInflow;
use App\Models\MediaFile;
use App\Models\Project;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Str;

class OtherInflowController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //$this->authorize('view-any', SalesOrder::class);
        $org = auser()->organization;
        $breadcrumbs = [
            ['link'=>'/', 'name'=>'Home'],
            ['name'=>'Documents'],
            ['name'=>'Other Inflows for ' . $org->name],
        ];
        $search = $request->get('search', '');
        // $customers = Customer::clientWide()->get();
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
                ->whereBetween('date', [$startdate, $enddate])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        $request->session()->put('otherinflows', $otherinflows);


        if ($request->ajax()) {
            return view('portal.inflows.other-inflows.table', compact('otherinflows'));
        }
        $projects = Project::organizationWide()->get();

        return view('portal.inflows.other-inflows.index', compact('breadcrumbs', 'otherinflows','projects'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(OtherInflowStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $org = auser()->organization;
            $ot = new OtherInflow();
            $ot->organization_id = $org->id;
            $ot->description = $request->description;
            $ot->expected_date = $request->expected_date;
            $ot->expected_amt = $request->expected_amt;
            $ot->actual_amt = $request->actual_amt;
            $ot->frequency = $request->frequency;
            // $ot->received_date = $request->received_date;
            $ot->notes = $request->notes;
            $ot->project_id = $request->project_id;
            $ot->status = 'active';
            $ot->creator_id = auser()->id;
            $ot->save();

            DB::commit();
            // return redirect()->route('portal.other-inflows.show', vaultin($so->code))
            //     ->with('success', 'Other Inflow entry saved!');
            return redirect()->route('portal.other-inflows.index')
                    ->with('success', 'Other Inflow entry saved!');
        }catch (\Exception $e) {
            DB::rollback();

            return redirect()->route('portal.other-inflows.index')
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
        $org = auser()->organization;
        $decipher = vaultout($cipher);
        $ot = OtherInflow::where('code', $decipher)->first();
        //$this->authorize('view', $so, OtherInflow::class);

        if ($ot && $ot->organization_id == auser()->active_organization_id) {
            $breadcrumbs = [
                ['link'=> '/', 'name'=>'Home'],
                ['name'=> 'Documents'],
                ['link'=> route('portal.other-inflows.index'), 'name'=>'Other Inflows'],
                ['name'=>   'Other Inflow Entry details'],
            ];

            $activities = Activity::where('subject_type', OtherInflow::class)
                ->where('subject_id', $ot->id)
                ->get();

            return view('portal.inflows.other-inflows.show', compact('breadcrumbs', 'org', 'ot', 'activities'));
        } else {
            return redirect()->route('portal.other-inflows.index')
                ->with('danger', 'Invalid Other Inflow entry..');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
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
        //$this->authorize('delete', $salesOrder, SalesOrder::class);
        $ot->delete();

        return redirect()->route('portal.other-inflows.index')
                ->with('success', 'Other Inflow entry deleted!');
    }
}
