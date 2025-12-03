<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\TrialBalance\AnnuallyReport;
use App\Exports\Reports\TrialBalance\MonthlyBreakdownReport;
use App\Exports\Reports\TrialBalance\SummaryReport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Models\Core\ChartAccount;
use App\Services\Reports\TrialBalance\QueryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrialBalanceController extends Controller
{
    
    public function index(Request $request)
    {
        $this->authorize('view-any', \App\Policies\TrialBalancePolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Trial Balance for '.$organization->name],
        ];

        $type = 'summary';
        $request->merge(['type' => $type]);
        // ==========================================================
        // Filter Request
        // ==========================================================
        if ($request->has('period_range')) {
            [$start, $end] = explode(' - ', $request->period_range);

            $start = Carbon::parse($start);
            $end   = Carbon::parse($end);
        } else {
            // Default = This Month
            $start = now()->startOfMonth();
            $end   = now()->endOfMonth();

            // pre-fill a default set range
            $request->merge([
                'period_range' => $start->format('m/d/Y') . ' - ' . $end->format('m/d/Y')
            ]);
        }

        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $prepareQuery = new QueryService();
        $totals = $prepareQuery->prepareSummaryData(
            organization_id: $organization->id,
            startDate: $start,
            endDate: $end,
            allCategoryIds: $allCategoryIds,
            isPaginated:true
        );


        return view('reports.trial-balance.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'startDate' => $start,
            'endDate' => $end,
        ], $totals));
    }

    public function monthlyBreakdown(Request $request)
    {
        $this->authorize('view-any', \App\Policies\TrialBalancePolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Trial Balance for '.$organization->name],
        ];

        $type = 'monthly-breakdown';
        $request->merge(['type' => $type]);

        // ==========================================================
        // Filter Request
        // ==========================================================
        $startYear = $request->start_year ?? now()->year;
        $year = Carbon::createFromFormat('Y', $startYear)->year;

        $start = Carbon::create($year, 1, 1)->startOfDay();
        $end   = Carbon::create($year, 12, 31)->endOfDay();

        $prepareQuery = new QueryService();

        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $totals = $prepareQuery->prepareMonthlyBreakdownData(
            organization_id: $organization->id,
            year: $year,
            has_breakdowns:true,
            allCategoryIds: $allCategoryIds,
            // endDate: $end,
            // isPaginated:false
        );

        return view('reports.trial-balance.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            // 'startDate' => $start,
            // 'endDate' => $end,
        ],[]));
    }

    public function annually(Request $request)
    {
        $this->authorize('view-any', \App\Policies\TrialBalancePolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Trial Balance for '.$organization->name],
        ];

        $type = 'annually';
        $request->merge(['type' => $type]);

        // ==========================================================
        // Filter Request
        // ==========================================================
        $startYear = $request->start_year ?? now()->year;
        $year = Carbon::createFromFormat('Y', $startYear)->year;

        $start = Carbon::create($year, 1, 1)->startOfDay();
        $end   = Carbon::create($year, 12, 31)->endOfDay();

        $request->merge([
            'period_range' => $start->format('m/d/Y') . ' - ' . $end->format('m/d/Y')
        ]);

        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $prepareQuery = new QueryService();
        $totals = $prepareQuery->prepareSummaryData(
            organization_id: $organization->id,
            startDate: $start,
            endDate: $end,
            allCategoryIds: $allCategoryIds,
            isPaginated:true
        );

        return view('reports.trial-balance.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
        ], $totals));
    }

    public function export(Request $request)
    {
        $this->authorize('export', \App\Policies\TrialBalancePolicy::class);
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);

        $organization = auser()->organization;
        $user = auser();

        $type = request()->get('type');

        $period_range = request()->get('period_range');
        
        $start_year = request()->get('start_year');
        $categories = request()->get('categories', []);

        switch ($type) {
            case 'summary':
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request
                $exportClass = new SummaryReport(
                    $organization->id, 
                    $period_range, 
                    $has_breakdowns,
                    $categories
                );
                $returnRoute = "portal.trial-balances.index";
                break;
            
            case 'monthly-breakdown':
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request
                $exportClass = new MonthlyBreakdownReport(
                    $organization->id, 
                    $start_year, 
                    $has_breakdowns,
                    $categories,
                );
                $returnRoute = "portal.trial-balances.monthly-breakdown";
                break;

            case 'annually':
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request
                $exportClass = new AnnuallyReport(
                    $organization->id, 
                    $start_year, 
                    $has_breakdowns,
                    $categories,
                );
                $returnRoute = "portal.trial-balances.annually";
                break;

            default:
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request
                $exportClass = new SummaryReport(
                    $organization->id, 
                    $period_range, 
                    $has_breakdowns,
                    $categories
                );
                $returnRoute = "portal.trial-balances.index";
        }

        ProcessExport::dispatch(
                $exportClass, 
                $request->file_name, 
                $user, 
                'local_public'
            )
            ->onConnection('redis')
            ->onQueue('export');

        return redirect()
            ->route($returnRoute, array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
