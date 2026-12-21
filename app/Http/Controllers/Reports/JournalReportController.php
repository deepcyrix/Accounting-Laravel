<?php

namespace App\Http\Controllers\Reports;

use App\Exports\Reports\JournalReport\CashDisbursementJournalExport;
use App\Exports\Reports\JournalReport\CashReceiptJournalExport;
use App\Exports\Reports\JournalReport\ManualJournalExport;
use App\Exports\Reports\JournalReport\PurchasesJournalExport;
use App\Exports\Reports\JournalReport\SalesJournalExport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessExport;
use App\Models\Core\Category;
use App\Policies\CashDisbursementJournalPolicy;
use App\Policies\CashReceiptJournalPolicy;
use App\Policies\ManualJournalPolicy;
use App\Policies\PurchaseJournalPolicy;
use App\Policies\SalesJournalPolicy;
use App\Services\Reports\JournalReport\QueryService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JournalReportController extends Controller
{
    public function getPolicy($type = 'sales-journal')
    {
        $policyMap = [
            'sales-journal' => SalesJournalPolicy::class,
            'cash-receipts' => CashReceiptJournalPolicy::class,
            'purchase-journal' => PurchaseJournalPolicy::class,
            'cash-disbursements' => CashDisbursementJournalPolicy::class,
            'manual-journal' => ManualJournalPolicy::class,
        ];

        $policyClass = $policyMap[$type] ?? SalesJournalPolicy::class;

        return $policyClass;
    }

    public function salesJournal(Request $request)
    {
        $type = 'sales-journal';
        $request->merge(['type' => $type]);
        $this->authorize('view-any', $this->getPolicy($type));
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Sales Journal for '.$organization->name],
        ];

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

        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $encryptedIds = $request->get('categories', []);
        $selectedCategories = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get();
        $allCategoryIds = $selectedCategories
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();
        $categoryLabels = $selectedCategories->pluck('name', 'code')->toArray();

        $queryService = new QueryService;
        $journals = $queryService->getJournalEntriesByReportType(
            $organization->id,
            true,
            $type,
            $start,
            $end,
            $search ?: null,
            $status ?: null,
            ! empty($allCategoryIds) ? $allCategoryIds : null
        );

        return view('reports.journal-reports.sales-journal.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'startDate' => $start,
            'endDate' => $end,
            'journals' => $journals,
            'categoryLabels' => $categoryLabels,
        ]));
    }

    public function cashReceiptsJournal(Request $request)
    {
        $type = 'cash-receipts';
        $request->merge(['type' => $type]);
        $this->authorize('view-any', $this->getPolicy($type));
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Cash Receipts Journal for '.$organization->name],
        ];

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

        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $encryptedIds = $request->get('categories', []);
        $selectedCategories = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get();
        $allCategoryIds = $selectedCategories
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();
        $categoryLabels = $selectedCategories->pluck('name', 'code')->toArray();

        $queryService = new QueryService;
        $journals = $queryService->getJournalEntriesByReportType(
            $organization->id,
            true,
            $type,
            $start,
            $end,
            $search ?: null,
            $status ?: null,
            ! empty($allCategoryIds) ? $allCategoryIds : null
        );

        return view('reports.journal-reports.cash-receipt-journal.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'startDate' => $start,
            'endDate' => $end,
            'journals' => $journals,
            'categoryLabels' => $categoryLabels,
        ]));
    }

    public function purchasesJournal(Request $request)
    {
        $type = 'purchases-journal';
        $request->merge(['type' => $type]);
        $this->authorize('view-any', $this->getPolicy($type));
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Purchases Journal for '.$organization->name],
        ];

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

        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $encryptedIds = $request->get('categories', []);
        $selectedCategories = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get();
        $allCategoryIds = $selectedCategories
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();
        $categoryLabels = $selectedCategories->pluck('name', 'code')->toArray();

        $queryService = new QueryService;
        $journals = $queryService->getJournalEntriesByReportType(
            $organization->id,
            true,
            $type,
            $start,
            $end,
            $search ?: null,
            $status ?: null,
            ! empty($allCategoryIds) ? $allCategoryIds : null
        );

        return view('reports.journal-reports.purchases-journal.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'startDate' => $start,
            'endDate' => $end,
            'journals' => $journals,
            'categoryLabels' => $categoryLabels,
        ]));
    }

    public function cashDisbursementsJournal(Request $request)
    {
        $type = 'cash-disbursements';
        $request->merge(['type' => $type]);
        $this->authorize('view-any', $this->getPolicy($type));
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Cash Disbursement Journal for '.$organization->name],
        ];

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

        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $encryptedIds = $request->get('categories', []);
        $selectedCategories = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get();
        $allCategoryIds = $selectedCategories
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();
        $categoryLabels = $selectedCategories->pluck('name', 'code')->toArray();

        $queryService = new QueryService;
        $journals = $queryService->getJournalEntriesByReportType(
            $organization->id,
            true,
            $type,
            $start,
            $end,
            $search ?: null,
            $status ?: null,
            ! empty($allCategoryIds) ? $allCategoryIds : null
        );

        return view('reports.journal-reports.cash-disbursement.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'startDate' => $start,
            'endDate' => $end,
            'journals' => $journals,
            'categoryLabels' => $categoryLabels,
        ]));
    }

    public function manualJournal(Request $request)
    {
        $type = 'manual-journal';
        $request->merge(['type' => $type]);
        $this->authorize('view-any', $this->getPolicy($type));
        // Occurs because of the request->all() resetting _method hidden field
        $request->merge([
            '_method' => null,
        ]);
        $organization = auser()->organization;
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Reports'],
            ['name' => 'Manual Journal for '.$organization->name],
        ];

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

        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $encryptedIds = $request->get('categories', []);
        $selectedCategories = Category::with('descendants')
            ->whereIn('code', $encryptedIds)
            ->get();
        $allCategoryIds = $selectedCategories
            ->flatMap(fn ($category) => $category->descendants->pluck('id')->prepend($category->id))
            ->unique()
            ->toArray();
        $categoryLabels = $selectedCategories->pluck('name', 'code')->toArray();

        $queryService = new QueryService;
        $journals = $queryService->getJournalEntriesByReportType(
            $organization->id,
            true,
            $type,
            $start,
            $end,
            $search ?: null,
            $status ?: null,
            ! empty($allCategoryIds) ? $allCategoryIds : null
        );

        return view('reports.journal-reports.manual-journal.index', array_merge([
            'organization' => $organization,
            'breadcrumbs' => $breadcrumbs,
            'type' => $type,
            'startDate' => $start,
            'endDate' => $end,
            'journals' => $journals,
            'categoryLabels' => $categoryLabels,
        ]));
    }

    public function export(Request $request)
    {
        $request->validate([
            'file_name' => 'required|string|max:255', // Define the validation rule
        ]);

        $organization = auser()->organization;
        $user = auser();

        $type = $request->get('type', 'sales-journal');
        $this->authorize('export', $this->getPolicy($type));

        $period_range = request()->get('period_range');
        if (! $period_range) {
            $period_range = now()->startOfYear()->format('m/d/Y').' - '.now()->endOfYear()->format('m/d/Y');
        }

        $categories = request()->get('categories', []);

        $search = $request->get('search', '');
        $status = $request->get('status', '');

        switch ($type) {
            case 'sales-journal':
                $reportName = 'Sales Journal';
                $exportClass = new SalesJournalExport(
                    $organization->id,
                    $period_range,
                    $categories,
                    $search,
                    $status,
                );
                $returnRoute = 'portal.journal-reports.sales';
                break;
            case 'cash-receipts':
                $reportName = 'Cash Receipts Journal';
                $exportClass = new CashReceiptJournalExport(
                    $organization->id,
                    $period_range,
                    $categories,
                    $search,
                    $status,
                );
                $returnRoute = 'portal.journal-reports.cash-receipts';
                break;
            case 'purchases-journal':
                $reportName = 'Purchases Journal';
                $exportClass = new PurchasesJournalExport(
                    $organization->id,
                    $period_range,
                    $categories,
                    $search,
                    $status,
                );
                $returnRoute = 'portal.journal-reports.purchases';
                break;
            case 'cash-disbursements':
                $reportName = 'Cash Disbursements Journal';
                $exportClass = new CashDisbursementJournalExport(
                    $organization->id,
                    $period_range,
                    $categories,
                    $search,
                    $status,
                );
                $returnRoute = 'portal.journal-reports.cash-disbursements';
                break;
            case 'manual-journal':
                $reportName = 'Manual Journal';
                $exportClass = new ManualJournalExport(
                    $organization->id,
                    $period_range,
                    $categories,
                    $search,
                    $status,
                );
                $returnRoute = 'portal.journal-reports.manual';
                break;
            default:
                $reportName = 'Sales Journal';
                $exportClass = new SalesJournalExport(
                    $organization->id,
                    $period_range,
                    $categories,
                    $search,
                    $status,
                );
                $returnRoute = 'portal.journal-reports.sales';
                break;
        }

        ProcessExport::dispatch(
            $exportClass,
            $request->file_name,
            $user,
            'local_public'
        )
            ->onConnection('redis')
            ->onQueue(env('APP_ENV').'_'.env('APP_NAME_LOWERCASE').'_export');

        return redirect()
            ->route($returnRoute, array_merge(request()->all()))
            ->withInfo('Your Export has begun and will processed in background.');
    }
}
