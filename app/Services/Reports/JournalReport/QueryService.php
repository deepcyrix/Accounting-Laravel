<?php

namespace App\Services\Reports\JournalReport;

use App\Helpers\CollectionHelper;
use App\Models\Core\Category;
use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use App\Models\Core\JournalEntry;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class QueryService
{
    /**
     * Get journal entries based on model classes and filters
     *
     * @param string $organizationId
     * @param bool $isPaginated
     * @param array|string $modelClasses Single model class or array of model classes
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @param string|null $search
     * @param array|null $categoryIds Optional: Filter by chart account IDs
     * @param bool $isTrashed
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getJournalEntries(
        string $organizationId,
        $isPaginated = false,
        array|string $modelClasses,
        Carbon $startDate,
        Carbon $endDate,
        ?string $search = null,
        ?string $status = null,
        ?array $categoryIds = null,
        ?bool $isTrashed = false
    ) {
        // Ensure modelClasses is an array
        $modelClasses = is_array($modelClasses) ? $modelClasses : [$modelClasses];

        if (in_array('App\Models\Core\JournalEntry', $modelClasses, true)) {
            // contains JournalEntry
            $query = JournalEntry::query()
                ->where('organization_id', $organizationId)
                ->whereBetween('journal_date', [$startDate, $endDate])
                ->whereNull('journable_type')
                ->whereNull('journable_id')
                ;
        } else {
            // does not contain JournalEntry
            $query = JournalEntry::query()
                ->where('organization_id', $organizationId)
                ->whereBetween('journal_date', [$startDate, $endDate])
                ->whereIn('journable_type', $modelClasses);
        }

        // Apply search filter if provided
        if (!empty($search)) {
            $query->where(function (Builder $q) use ($search) {
                $q->search($search);
            });
        }

        if (!empty($status)) {
            $query->whereHas('latestStatus', function (Builder $statusQuery) use ($status) {
                $statusQuery->where('name', $status);
            });
        }

        // Apply chart account filter if provided
        // if (!empty($chartAccountIds)) {
        //     $query->whereHas('lines', function (Builder $q) use ($chartAccountIds) {
        //         $q->whereIn('chart_of_account_id', $chartAccountIds);
        //     });
        // }

        if ($isTrashed) {
            $query->onlyTrashed();
        }

        $results = $query->with(['journable', 'lines.chartOfAccount'])
                ->orderBy('journal_date', 'desc')
                ->get();

        if ($isPaginated) {
            $results = CollectionHelper::paginate($results, 25);
        }

        return $results;
    }

    /**
     * Get journal entries by report type
     * This method maps report types to their corresponding model classes
     *
     * @param string $organizationId
     * @param bool $isPaginated
     * @param string $reportType (sales-journal, cash-receipts, purchases-journal, cash-disbursements, manual-journal)
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @param string|null $search
     * @param array|null $categoryIds
     * @param bool $isTrashed
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getJournalEntriesByReportType(
        string $organizationId,
        $isPaginated = false,
        string $reportType,
        Carbon $startDate,
        Carbon $endDate,
        ?string $search = null,
        ?string $status = null,
        ?array $categoryIds = null,
        ?bool $isTrashed = false
    ) {
        $modelClasses = $this->getModelClassesByReportType($reportType);

        return $this->getJournalEntries(
            $organizationId,
            $isPaginated,
            $modelClasses,
            $startDate,
            $endDate,
            $search,
            $status,
            $categoryIds,
            $isTrashed
        );
    }

    /**
     * Map report types to their corresponding model classes
     *
     * @param string $reportType
     * @return array
     */
    protected function getModelClassesByReportType(string $reportType): array
    {
        $typeMapping = [
            'sales-journal' => [
                'App\Models\Inflows\Invoice',
                // Add other sales-related modules as needed
            ],
            'cash-receipts' => [
                'App\Models\Inflows\AcknowledgementReceipt',
                'App\Models\Inflows\OtherInflow',
                // Add other cash receipt-related modules as needed
            ],
            'purchases-journal' => [
                'App\Models\Outflows\PaymentRequest',
                // Add other purchase-related modules as needed
            ],
            'cash-disbursements' => [
                'App\Models\Outflows\CashAdvance',
                'App\Models\Outflows\ProjectCashAdvance',
                'App\Models\Outflows\CashVoucher',
                'App\Models\Outflows\CheckVoucher',
                'App\Models\Outflows\PettyCashVoucher',
                'App\Models\Outflows\TelexVoucher',
                'App\Models\Outflows\Voucher',
                'App\Models\Outflows\BudgetAllocation',
                // Add other cash disbursement-related modules as needed
            ],
            'manual-journal' => [
                'App\Models\Core\JournalEntry',
                // Manual journal entries only
            ],
        ];

        return $typeMapping[$reportType] ?? [];
    }

    /**
     * Get journal entries summary (totals by status)
     *
     * @param string $organizationId
     * @param array|string $modelClasses
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return array
     */
    public function getJournalEntriesSummary(
        string $organizationId,
        array|string $modelClasses,
        Carbon $startDate,
        Carbon $endDate
    ): array {
        $modelClasses = is_array($modelClasses) ? $modelClasses : [$modelClasses];

        $summary = JournalEntry::query()
            ->where('organization_id', $organizationId)
            ->whereBetween('journal_date', [$startDate, $endDate])
            ->whereIn('journable_type', $modelClasses)
            ->select(
                DB::raw('COUNT(*) as total_entries'),
                DB::raw('SUM(debit_amount) as total_debit'),
                DB::raw('SUM(credit_amount) as total_credit')
            )
            ->first();

        return $summary ? $summary->toArray() : [
            'total_entries' => 0,
            'total_debit' => 0,
            'total_credit' => 0,
        ];
    }
}
