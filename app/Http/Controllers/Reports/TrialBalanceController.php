<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\TrialBalance\AnnuallyForPosting;
use App\Exports\Reports\TrialBalance\MonthlyForPosting;
use App\Exports\Reports\TrialBalance\MonthlyPosted;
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
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate)->endOfDay();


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
            reportDate: $reportDate,
            allCategoryIds: $allCategoryIds,
            isPaginated:true,
            status: 'Posted',
        );


        return view('reports.trial-balance.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'reportDate' => $reportDate,
        ], $totals));
    }

    public function annuallyForPosting(Request $request)
    {
        $this->authorize('view-any', \App\Policies\TrialBalancePolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Trial Balance for '.$organization->name],
        ];

        $type = 'annually-for-posting';
        $request->merge(['type' => $type]);

        // ==========================================================
        // Filter Request
        // ==========================================================
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate)->endOfDay();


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
            reportDate: $reportDate,
            allCategoryIds: $allCategoryIds,
            isPaginated:true,
            status: 'For Posting'
        );

        return view('reports.trial-balance.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'reportDate' => $reportDate,
        ], $totals));
    }

    public function monthlyPosted(Request $request)
    {
        $this->authorize('view-any', \App\Policies\TrialBalancePolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => "Trial Balance for {$organization->name}"]
        ];

        $type = 'monthly-posted';
        $request->merge(['type' => $type]);

        // ==========================================================
        // Filter Request
        // ==========================================================
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate)->endOfDay();


        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $prepareQuery = new QueryService();
        $totals = $prepareQuery->prepareMonthlyData(
            organization_id: $organization->id,
            reportDate: $reportDate,
            allCategoryIds: $allCategoryIds,
            isPaginated:true,
            status: 'Posted'
        );

        return view('reports.trial-balance.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'reportDate' => $reportDate,
        ], $totals));
    }

    public function monthlyForPosting(Request $request)
    {
        $this->authorize('view-any', \App\Policies\TrialBalancePolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => "Trial Balance for {$organization->name}"]
        ];

        $type = 'monthly-for-posting';
        $request->merge(['type' => $type]);

        // ==========================================================
        // Filter Request
        // ==========================================================
        $reportDate = request()->reportDate ? date('Y-m-d', strtotime(request()->reportDate)) : date('Y-m-d');
        $reportDate = Carbon::parse($reportDate)->endOfDay();


        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $prepareQuery = new QueryService();
        $totals = $prepareQuery->prepareMonthlyData(
            organization_id: $organization->id,
            reportDate: $reportDate,
            allCategoryIds: $allCategoryIds,
            isPaginated:true,
            status: 'For Posting'
        );

        return view('reports.trial-balance.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'reportDate' => $reportDate,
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
        $reportDate = request()->get('reportDate');

        $start_year = request()->get('start_year');
        $categories = request()->get('categories', []);

        switch ($type) {
            case 'summary':
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request
                $exportClass = new SummaryReport(
                    $organization->id,
                    $reportDate,
                    $has_breakdowns,
                    $categories
                );
                $returnRoute = "portal.trial-balances.index";
                break;

            case 'annually-for-posting':
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request
                $exportClass = new AnnuallyForPosting(
                    $organization->id,
                    $reportDate,
                    $has_breakdowns,
                    $categories
                );

                $returnRoute = "portal.trial-balances.annually-for-posting";
                break;

            case 'monthly-posted':
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request
                $exportClass = new MonthlyPosted(
                    $organization->id,
                    $reportDate,
                    $has_breakdowns,
                    $categories,
                );

                $returnRoute = "portal.trial-balances.monthly-posted";
                break;

            case 'monthly-for-posting':
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel');
                $exportClass = new MonthlyForPosting(
                    $organization->id,
                    $reportDate,
                    $has_breakdowns,
                    $categories,
                );

                $returnRoute = "portal.trial-balances.monthly-for-posting";
                break;

            default:
                $has_breakdowns = request()->get('has_breakdowns_excel') ?? false;
                request()->request->remove('has_breakdowns_excel'); // Resets has_breakdown request
                $exportClass = new SummaryReport(
                    $organization->id,
                    $reportDate,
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
            ->onQueue(env('APP_ENV') . '_' . env('APP_NAME_LOWERCASE') . '_export');

        return redirect()
            ->route($returnRoute, array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
