<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\ScenarioReportStoreRequest;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowPeriod;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\Reports\ScenarioReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScenarioAnalysisReportController extends Controller
{

    public function prepareIndexData(Request $request, $isPaginated = true)
    {
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Scenario Analysis for '.$organization->name],
        ];

        $scenarios = ScenarioReport::organizationWide()
            ->orderBy('created_at')
            ->get();

        $period = $request->period ?? 'daily';
        $report_date = request()->report_date ?
            date('Y-m-d', strtotime(request()->report_date)) : date('Y-m-d');
        $titleRange = getTitleRangeRolling($report_date, $period);
        $rangeBefore = $titleRange['rangeBefore'];
        $rangeFromNow = $titleRange['rangeFromNow'];

        return compact(
            'breadcrumbs', 
            'organization',
            'scenarios',
            'period',
            'report_date',
            'rangeFromNow',
        );
    }

    public function index(Request $request)
    {
        $this->authorize('view-any', \App\Policies\ScenarioAnalysisReportPolicy::class);

        $data = $this->prepareIndexData($request);
        
        return view('reports.scenario-analysis.index', $data);
    }

    public function store(ScenarioReportStoreRequest $request)
    {
        DB::beginTransaction();

        $organization = auser()->organization;
        $scenarios = ScenarioReport::organizationWide()->get();

        // Temporary max scenario can create
        if ($scenarios->count() == 5) {
            return redirect()
                ->route('portal.scenario-analysis.index')
                ->withWarning('Maximum Scenarios has been reached.');
        }
        try {

            $scenario = new ScenarioReport;
            $scenario->organization_id = $organization->id;
            $scenario->name = $request->name;
            $scenario->description = $request->description;
            $scenario->creator_id = auser()->id;
            $scenario->save();

            // Attach all Other Inflows
            $inflowPeriods = OtherInflowPeriod::where('organization_id', $organization->id)
                ->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Active');
                })
                ->get();
            foreach ($inflowPeriods as $period) {
                $scenario->inflowPeriods()->attach($period->id, ['included' => true]);
                foreach ($period->otherInflows as $inflow) {
                    $scenario->inflows()->attach($inflow->id, ['included' => true]);
                }
            }

            // Attach all Budget Allocations
            $allocationPeriods = BudgetAllocationPeriod::where('organization_id', $organization->id)
                ->whereHas('latestStatus', function ($query_status) {
                    $query_status->where('name', 'Active');
                })
                ->get();
            foreach ($allocationPeriods as $period) {
                $scenario->allocationPeriods()->attach($period->id, ['included' => true]);
                foreach ($period->budgetAllocations as $allocation) {
                    $scenario->allocations()->attach($allocation->id, ['included' => true]);
                }
            }

            DB::commit();
            return redirect()
                ->route('portal.scenario-analysis.index')
                ->withSuccess('Successfully created a scenario.');
        } catch (\Exception $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error("Error Creating Scenario Analysis Report {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route('portal.scenario-analysis.index')
                ->withDanger(
                    "Scenario could not be saved. No changes were made. 
                    Please contact your system administrator if the issue continues."
                );
        }
}


    public function edit($id)
    {
        $cipher = decrypt($id);
        $scenario = ScenarioReport::organizationWide()
            ->where('id', $cipher)->firstOrFail();
        
        return response()->json([
            'scenario' => $scenario
        ]);
    }

    public function update(ScenarioReportStoreRequest $request, $id)
    {
        DB::beginTransaction();

        $organization = auser()->organization;
        try {

            $cipher = decrypt($id);
            $scenario = ScenarioReport::findOrFail($cipher);
            $scenario->name = $request->name;
            $scenario->description = $request->description;
            $scenario->save();

            DB::commit();
            return redirect()
                ->route('portal.scenario-analysis.index')
                ->withSuccess('Successfully updated a scenario.');
        } catch (\Exception $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error("Error Updating Scenario Analysis Report {$e->getMessage()}", [
                'stack' => $e->getTraceAsString()
            ]);

            return redirect()
                ->route('portal.scenario-analysis.index')
                ->withDanger(
                    "Scenario could not be updated. No changes were made. 
                    Please contact your system administrator if the issue continues."
                );
        }
}

    public function destroy($id)
    {
        $cipher = decrypt($id);
        $scenario = ScenarioReport::organizationWide()
            ->where('id', $cipher)->firstOrFail();
        // $this->authorize('delete', $allocation, $this->moduleClass);
        $scenario->delete();
        // tracelog($allocation, 'deleted');

        return redirect()
            ->route('portal.scenario-analysis.index')
            ->withSuccess("Scenario entry deleted!");
    }

    public function preparePdf($request)
    {
        $scenario = ScenarioReport::findOrFail(decrypt(request()->get('scenario')));

        $data = $this->prepareIndexData(request(), false);
        $documentView = "reports.scenario-analysis.document-table";
        $filename = "{$data['organization']->name} Scenario Analysis Report";
        $reportTitle = "Scenario Analysis Report ({$scenario->name})";
        $orientation = 'portrait';
        $period = ucfirst($data['period']);
        $date = date('M d Y', strtotime($data['report_date']));
        request()->merge([
            'scenario_id' => decrypt(request()->get('scenario')),
            'extra_details' => [
                "date" => "As of {$date}",
                "period" => "({$period})",
            ]
        ]);

        $html = view('reports._partials.report-layout', $data + [
            'documentView' => $documentView,
            'reportTitle' => $reportTitle,
        ])->render();

        $fullHtml = $html;

        $pdf = Pdf::loadHTML($fullHtml);

        $pdf->setPaper('A2', $orientation);


        $pdf->setOptions([
            'margin-top' => 8,
            'margin-right' => 8,
            'margin-bottom' => 10,
            'margin-left' => 8,
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);

        // Render the PDF
        $pdfContent = $pdf->output();

        return [
            'pdfContent' => $pdfContent,
            'filename' => $filename
        ];
    }

    public function generatePdf(Request $request)
    {
        // $this->authorize('export', \App\Policies\ScenarioAnalysisReportPolicy::class);
        $data = $this->preparePdf($request);

        return response($data['pdfContent'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=".$data['filename'].".pdf",
        ]);
    }
}
