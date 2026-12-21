<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\GeneralLedgerSummary\SummaryReport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Policies\GeneralLedgerSummaryPolicy;
use App\Services\Reports\GeneralLedgerSummary\QueryService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GeneralLedgerSummaryController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-any', GeneralLedgerSummaryPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'General Ledger Summary for '.$organization->name],
        ];

        $type = 'summary';
        $request->merge(['type' => $type]);

        // ==========================================================
        // Filter Request
        // ==========================================================
        if ($request->has('period_range')) {
            [$start, $end] = explode(' - ', $request->period_range);

            $start = Carbon::parse($start);
            $end = Carbon::parse($end);
        } else {
            // Default = Current Year
            $start = now()->startOfYear();
            $end = now()->endOfYear();

            // pre-fill a default set range
            $request->merge([
                'period_range' => $start->format('m/d/Y').' - '.$end->format('m/d/Y'),
            ]);
        }

        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();

        $prepareQuery = new QueryService;
        $summaryData = $prepareQuery->prepareShowData(
            organization_id: $organization->id,
            isPaginated: true,
            startDate: $start,
            endDate: $end,
            allCategoryIds: $allCategoryIds
        );

        return view('reports.general-ledger-summaries.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'startDate' => $start,
            'endDate' => $end,
        ], $summaryData));
    }

    public function export(Request $request)
    {
        $this->authorize('export', GeneralLedgerSummaryPolicy::class);
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);
        $organization = auser()->organization;
        $user = auser();

        $period_range = request()->get('period_range');
        if (! $period_range) {
            $period_range = now()->startOfYear()->format('m/d/Y').' - '.now()->endOfYear()->format('m/d/Y');
        }

        $categories = request()->get('categories', []);

        $is_excluded = request()->get('exclude_zero_amount_accounts', false);
        request()->request->remove('exclude_zero_amount_accounts');

        $exportClass = new SummaryReport(
            $organization->id,
            $period_range,
            $categories,
            $is_excluded
        );

        ProcessExport::dispatch($exportClass, $request->file_name, auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route('portal.general-ledger-summaries.index', array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
