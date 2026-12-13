<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reports\ManagementReportRequest;
use App\Models\Core\Category;
use App\Policies\GeneralLedgerSummaryPolicy;
use App\Services\Reports\ManagementReport\ManagementReportService;
use Carbon\Carbon;

class ManagementReportController extends Controller
{
    public function index(
        ManagementReportRequest $request,
        ManagementReportService $reportService
    ) {
        $this->authorize('view-any', GeneralLedgerSummaryPolicy::class);

        $organization = auser()->organization;
        $filters = $request->validated();
        $startDate = Carbon::parse($filters['start_date'])->startOfDay();
        $endDate = Carbon::parse($filters['end_date'])->endOfDay();
        $selectedCategories = $filters['categories'] ?? [];
        $categoryIds = Category::organizationWide($organization->id)
            ->whereIn('code', $selectedCategories)
            ->with('descendants')
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->values()
            ->all();

        $report = $reportService->generate(
            organizationId: $organization->id,
            startDate: $startDate,
            endDate: $endDate,
            categoryIds: $categoryIds,
        );

        return view('reports.management-report.index', [
            'organization' => $organization,
            'breadcrumbs' => [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Reports'],
                ['name' => 'Management Report for '.$organization->name],
            ],
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedCategories' => $selectedCategories,
            'report' => $report,
        ]);
    }
}
