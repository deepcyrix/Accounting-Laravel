<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\GeneralLedgerDetail\DetailReport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Models\Core\ChartAccount;
use App\Policies\GeneralLedgerSummaryPolicy;
use App\Services\Reports\GeneralLedgerDetail\QueryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\LaravelPdf\Facades\Pdf;

class GeneralLedgerDetailController extends Controller
{
    public function index(Request $request)
    {
        // $this->authorize('view-any', GeneralLedgerSummaryPolicy::class);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'General Ledger Detail for '.$organization->name],
        ];

        $type = 'detail';

        $periodRange = $request->input('period_range')
            ?: now()->startOfYear()->format('m/d/Y').' - '.now()->endOfYear()->format('m/d/Y');
        $request->merge(['period_range' => $periodRange]);

        $request->validate([
            'period_range' => ['required', 'regex:/^\d{2}\/\d{2}\/\d{4} - \d{2}\/\d{2}\/\d{4}$/'],
            'chart_account_filter' => ['sometimes', 'boolean'],
            'chart_account_ids' => ['sometimes', 'array'],
            'chart_account_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('chart_accounts', 'id')->where('organization_id', $organization->id),
            ],
        ]);

        [$startDateInput, $endDateInput] = explode(' - ', $periodRange);
        $request->merge([
            'period_start' => $startDateInput,
            'period_end' => $endDateInput,
        ]);
        $request->validate([
            'period_start' => ['required', 'date_format:m/d/Y'],
            'period_end' => ['required', 'date_format:m/d/Y', 'after_or_equal:period_start'],
        ]);

        $startDate = Carbon::createFromFormat('m/d/Y', $startDateInput)->startOfDay();
        $endDate = Carbon::createFromFormat('m/d/Y', $endDateInput)->endOfDay();

        $encryptedIds = $request->get('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();
        $chartAccountIds = $request->boolean('chart_account_filter')
            ? array_map('intval', $request->input('chart_account_ids', []))
            : null;

        $prepareQuery = new QueryService;
        $summaryData = $prepareQuery->prepareShowData(
            organizationId: $organization->id,
            startDate: $startDate,
            endDate: $endDate,
            allCategoryIds: $allCategoryIds,
            chartAccountIds: $chartAccountIds,
        );
        $chartAccounts = ChartAccount::defaultOrder()
            ->where('organization_id', $organization->id)
            ->whereIsLeaf()
            ->get(['id', 'code', 'account_code', 'label_name']);

        return view('reports.general-ledger-details.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'chartAccounts' => $chartAccounts,
        ], $summaryData));
    }

    public function export(Request $request)
    {
        $this->authorize('export', GeneralLedgerSummaryPolicy::class);

        $periodRange = $request->input('period_range')
            ?: now()->startOfYear()->format('m/d/Y').' - '.now()->endOfYear()->format('m/d/Y');

        $request->merge([
            'period_range' => $periodRange,
        ]);

        $request->validate([
            'file_name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9][A-Za-z0-9 _.-]*$/'],
            'period_range' => ['required', 'regex:/^\d{2}\/\d{2}\/\d{4} - \d{2}\/\d{2}\/\d{4}$/'],
            'categories' => ['sometimes', 'array'],
            'categories.*' => ['string'],
            'chart_account_filter' => ['sometimes', 'boolean'],
            'chart_account_ids' => ['sometimes', 'array'],
            'chart_account_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('chart_accounts', 'id')->where('organization_id', auser()->organization->id),
            ],
        ]);

        [$startDateInput, $endDateInput] = explode(' - ', $periodRange);
        $request->merge([
            'period_start' => $startDateInput,
            'period_end' => $endDateInput,
        ]);
        $request->validate([
            'period_start' => ['required', 'date_format:m/d/Y'],
            'period_end' => ['required', 'date_format:m/d/Y', 'after_or_equal:period_start'],
        ]);

        $startDate = Carbon::createFromFormat('m/d/Y', $startDateInput)->startOfDay();
        $endDate = Carbon::createFromFormat('m/d/Y', $endDateInput)->endOfDay();
        $categoryCodes = $request->input('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $categoryCodes)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->values()
            ->all();
        $chartAccountIds = $request->boolean('chart_account_filter')
            ? array_map('intval', $request->input('chart_account_ids', []))
            : null;

        $export = new DetailReport(
            organizationId: auser()->organization->id,
            startDate: $startDate,
            endDate: $endDate,
            allCategoryIds: $allCategoryIds,
            chartAccountIds: $chartAccountIds,
        );

        ProcessExport::dispatch($export, $request->input('file_name'), auser(), 'local_public')
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        $filters = [
            'period_range' => $periodRange,
            'categories' => $categoryCodes,
        ];
        if ($chartAccountIds !== null) {
            $filters['chart_account_filter'] = 1;
            $filters['chart_account_ids'] = $chartAccountIds;
        }

        return redirect()
            ->route('portal.general-ledger-details.index', $filters)
            ->withInfo('Your export has begun and will be processed in the background.');
    }

    public function generatePdf(Request $request)
    {
        $this->authorize('export', GeneralLedgerSummaryPolicy::class);

        $organization = auser()->organization;
        $periodRange = $request->input('period_range')
            ?: now()->startOfYear()->format('m/d/Y').' - '.now()->endOfYear()->format('m/d/Y');

        $request->merge(['period_range' => $periodRange]);
        $request->validate([
            'period_range' => ['required', 'regex:/^\d{2}\/\d{2}\/\d{4} - \d{2}\/\d{2}\/\d{4}$/'],
            'categories' => ['sometimes', 'array'],
            'categories.*' => ['string'],
            'chart_account_filter' => ['sometimes', 'boolean'],
            'chart_account_ids' => ['sometimes', 'array'],
            'chart_account_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('chart_accounts', 'id')->where('organization_id', $organization->id),
            ],
        ]);

        [$startDateInput, $endDateInput] = explode(' - ', $periodRange);
        $request->merge([
            'period_start' => $startDateInput,
            'period_end' => $endDateInput,
        ]);
        $request->validate([
            'period_start' => ['required', 'date_format:m/d/Y'],
            'period_end' => ['required', 'date_format:m/d/Y', 'after_or_equal:period_start'],
        ]);

        $startDate = Carbon::createFromFormat('m/d/Y', $startDateInput)->startOfDay();
        $endDate = Carbon::createFromFormat('m/d/Y', $endDateInput)->endOfDay();
        $categoryCodes = $request->input('categories', []);
        $allCategoryIds = Category::with('descendants')
            ->whereIn('code', $categoryCodes)
            ->get()
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->values()
            ->all();
        $chartAccountIds = $request->boolean('chart_account_filter')
            ? array_map('intval', $request->input('chart_account_ids', []))
            : null;

        $reportData = (new QueryService)->prepareShowData(
            organizationId: $organization->id,
            startDate: $startDate,
            endDate: $endDate,
            allCategoryIds: $allCategoryIds,
            chartAccountIds: $chartAccountIds,
        );

        $fileName = \sprintf(
            'General_Ledger_Detail_%s_%s.pdf',
            $startDate->format('Ymd'),
            $endDate->format('Ymd'),
        );

        return Pdf::view('exports.reports.general-ledger-detail.pdf', array_merge([
            'organization' => $organization,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'isPdf' => true,
        ], $reportData))
            ->format('A3')
            ->landscape()
            ->margins(10, 10, 10, 10)
            ->inline($fileName);
    }
}
