<?php

namespace App\Services\Reports\FinancialStatements;

use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use LogicException;

class IncomeStatementService
{
    private const ROOT_SECTION_KEYS = ['revenue', 'expenses'];

    private const ACCOUNT_GROUP_KEYS = [
        'sales',
        'revenue',
        'direct_cost',
        'expense',
        'other_income',
        'overhead',
        'depreciation',
        'other_expense',
        'unclassified_income',
        'unclassified_expenses',
    ];

    public function generate(
        int $organizationId,
        int $coaLevel,
        array $periods,
        array $accountOrder = []
    ): array {
        $accountModels = ChartAccount::defaultOrder()
            ->where('organization_id', $organizationId)
            ->get();
        $accounts = $this->accountRows($accountModels);
        $balanceData = $this->getBalancesByPeriod(
            $organizationId,
            $accountModels->modelKeys(),
            $periods
        );

        return $this->buildSections(
            $accounts,
            $coaLevel,
            $balanceData['balances'],
            $accountOrder,
            $balanceData['accountIdsWithActivity']
        );
    }

    public function accountOrderOptions(int $organizationId, int $coaLevel): array
    {
        $accounts = ChartAccount::defaultOrder()
            ->where('organization_id', $organizationId)
            ->get();

        return $this->buildAccountTree($this->accountRows($accounts))
            ->filter(fn (array $account) => $account['level'] === $coaLevel
                && $this->sectionForRoot($account) !== null)
            ->map(fn (array $account) => [
                'id' => $account['id'],
                'label' => $account['label_name'],
                'account_code' => $account['account_code'],
                'section' => $this->sectionForRoot($account),
            ])
            ->sortBy(fn (array $account) => array_search($account['section'], self::ROOT_SECTION_KEYS, true))
            ->values()
            ->all();
    }

    public function buildSections(
        Collection $accounts,
        int $coaLevel,
        array $balancesByPeriod,
        array $accountOrder = [],
        ?array $accountIdsWithActivity = null
    ): array {
        $accounts = $this->buildAccountTree($accounts);
        $accountsById = $accounts->keyBy('id');
        $accountsWithActivity = $accountIdsWithActivity === null
            ? null
            : $this->accountsWithActivityInSubtree($accounts, $accountIdsWithActivity);
        $childrenByParent = [];
        $rootSections = [];
        $sections = array_fill_keys(self::ACCOUNT_GROUP_KEYS, []);

        foreach ($accounts as $account) {
            if ($accountsWithActivity !== null && ! isset($accountsWithActivity[$account['id']])) {
                continue;
            }

            $childrenByParent[$account['parent_id'] ?? 0][] = $account['id'];
            $rootSections[$account['id']] = $this->sectionForRoot($account);
        }

        $subtreeBalances = $this->buildSubtreeBalances($accounts, $balancesByPeriod);
        $sectionTotals = array_fill_keys(
            self::ACCOUNT_GROUP_KEYS,
            array_fill(0, \count($balancesByPeriod), 0.0)
        );
        $notes = [];
        $nextNoteNumber = 1;
        $accountOrderRanks = array_flip($accountOrder);
        $accountsAtLevel = $accounts
            ->filter(fn (array $account) => $account['level'] === $coaLevel
                && ($accountsWithActivity === null || isset($accountsWithActivity[$account['id']])))
            ->values();
        $defaultAccountRanks = $accountsAtLevel->pluck('id')->flip()->all();
        $accountsAtLevel = collect(self::ACCOUNT_GROUP_KEYS)->flatMap(
            fn (string $groupKey) => $accountsAtLevel
                ->filter(fn (array $account) => $this->accountGroupKey(
                    $account['account_type'],
                    $rootSections[$account['id']] ?? null
                ) === $groupKey)
                ->sortBy(
                    fn (array $account) => $accountOrderRanks[$account['id']]
                        ?? \count($accountOrderRanks) + $defaultAccountRanks[$account['id']]
                )
        );

        foreach ($accountsAtLevel as $account) {
            $rootSection = $rootSections[$account['id']] ?? null;
            $groupKey = $this->accountGroupKey($account['account_type'], $rootSection);

            if ($rootSection === null || $groupKey === null) {
                continue;
            }

            $hasBreakdown = ! empty($childrenByParent[$account['id']]);
            $noteNumber = $hasBreakdown ? $nextNoteNumber++ : null;
            $mainAccountRow = $this->formatAccountRow(
                $account,
                $rootSection,
                0,
                true,
                $subtreeBalances,
                $noteNumber
            );
            $sections[$groupKey][] = $mainAccountRow;

            foreach ($mainAccountRow['balances'] as $index => $balance) {
                $sectionTotals[$groupKey][$index] += $balance;
            }

            if ($hasBreakdown) {
                $notes[] = [
                    'number' => $noteNumber,
                    'label' => $account['label_name'],
                    'rows' => $this->buildBreakdownRows(
                        $account['id'],
                        $rootSection,
                        $childrenByParent,
                        $accountsById,
                        $rootSections,
                        $subtreeBalances
                    ),
                    'balances' => $mainAccountRow['balances'],
                ];
            }
        }

        $tradingIncome = [];
        $grossIncome = [];
        $incomeFromOperations = [];
        $otherExpenses = [];
        $netIncome = [];
        $periodIndexes = array_keys($balancesByPeriod);

        foreach ($periodIndexes as $index) {
            $tradingIncome[$index] = $sectionTotals['sales'][$index] + $sectionTotals['revenue'][$index];
            $grossIncome[$index] = $tradingIncome[$index] - $sectionTotals['direct_cost'][$index];
            $incomeFromOperations[$index] = $grossIncome[$index] - $sectionTotals['expense'][$index];
            $otherExpenses[$index] = $sectionTotals['other_expense'][$index]
                + $sectionTotals['overhead'][$index]
                + $sectionTotals['depreciation'][$index]
                + $sectionTotals['unclassified_expenses'][$index];
            $netIncome[$index] = $incomeFromOperations[$index]
                + $sectionTotals['other_income'][$index]
                + $sectionTotals['unclassified_income'][$index]
                - $otherExpenses[$index];
        }

        foreach ($sections as $sectionKey => $rows) {
            $sections[$sectionKey] = $this->addTradingIncomePercentages(
                $rows,
                $tradingIncome
            );
        }

        foreach ($notes as &$note) {
            foreach ($note['rows'] as &$row) {
                $row['percentage_of_note_total'] = $this->percentagesOf(
                    $row['balances'],
                    $note['balances']
                );
            }
            unset($row);
            $note['percentage_of_note_total'] = $this->percentagesOf(
                $note['balances'],
                $note['balances']
            );
        }
        unset($note);

        $percentagesOfTradingIncome = [];

        foreach ($sectionTotals as $sectionKey => $totals) {
            $percentagesOfTradingIncome[$sectionKey] = $this->percentagesOf(
                $totals,
                $tradingIncome
            );
        }

        $percentagesOfTradingIncome['gross_income'] = $this->percentagesOf(
            $grossIncome,
            $tradingIncome
        );
        $percentagesOfTradingIncome['income_from_operations'] = $this->percentagesOf(
            $incomeFromOperations,
            $tradingIncome
        );
        $percentagesOfTradingIncome['other_expenses'] = $this->percentagesOf(
            $otherExpenses,
            $tradingIncome
        );
        $percentagesOfTradingIncome['net_income'] = $this->percentagesOf(
            $netIncome,
            $tradingIncome
        );

        $incomeStatementTotals = $sectionTotals + [
            'gross_income' => $grossIncome,
            'income_from_operations' => $incomeFromOperations,
            'other_expenses' => $otherExpenses,
            'net_income' => $netIncome,
        ];

        return [
            'incomeStatementSections' => $sections,
            'incomeStatementSectionTotals' => $sectionTotals,
            'incomeStatementTotals' => $incomeStatementTotals,
            'incomeStatementTradingIncome' => $tradingIncome,
            'incomeStatementPercentagesOfTradingIncome' => $percentagesOfTradingIncome,
            'incomeStatementNotes' => $notes,
            'hasIncomeStatementAccounts' => collect($sections)->contains(fn (array $rows) => $rows !== []),
        ];
    }

    private function accountRows(Collection $accountModels): Collection
    {
        return $accountModels
            ->map(fn (ChartAccount $account) => [
                'id' => (int) $account->id,
                'parent_id' => $account->parent_id === null ? null : (int) $account->parent_id,
                'slug_name' => $account->slug_name,
                'label_name' => $account->label_name,
                'account_code' => $account->display_code ?: $account->code,
                'account_type' => $account->account_type,
            ]);
    }

    private function buildAccountTree(Collection $accounts): Collection
    {
        $childrenByParent = [];

        foreach ($accounts as $account) {
            $childrenByParent[$account['parent_id'] ?? 0][] = $account;
        }

        $orderedAccounts = collect();
        $visitedAccountIds = [];
        $visitChildren = function (
            int $parentId,
            int $level,
            ?string $rootSlug,
            ?string $rootLabel,
            ?string $inheritedAccountType
        ) use (
            &$visitChildren,
            &$orderedAccounts,
            &$visitedAccountIds,
            $childrenByParent
        ): void {
            foreach ($childrenByParent[$parentId] ?? [] as $account) {
                if (isset($visitedAccountIds[$account['id']])) {
                    throw new LogicException('A Chart of Accounts tree contains a parent cycle.');
                }

                $visitedAccountIds[$account['id']] = true;
                $account['level'] = $level;
                $account['root_slug'] = $rootSlug ?? $account['slug_name'];
                $account['root_label'] = $rootLabel ?? $account['label_name'];
                $account['account_type'] = ($account['account_type'] ?? null) ?: $inheritedAccountType;
                $orderedAccounts->push($account);
                $visitChildren(
                    $account['id'],
                    $level + 1,
                    $account['root_slug'],
                    $account['root_label'],
                    $account['account_type']
                );
            }
        };

        $visitChildren(0, 1, null, null, null);

        if ($orderedAccounts->count() !== $accounts->count()) {
            throw new LogicException('A Chart of Accounts entry does not belong to a root account.');
        }

        return $orderedAccounts;
    }

    private function sectionForRoot(array $account): ?string
    {
        $rootNames = [
            strtolower(trim((string) $account['root_slug'])),
            strtolower(trim((string) $account['root_label'])),
        ];

        if (array_intersect($rootNames, ['sales', 'revenue']) !== []) {
            return 'revenue';
        }

        if (array_intersect($rootNames, ['expense', 'expenses']) !== []) {
            return 'expenses';
        }

        return null;
    }

    private function accountGroupKey(?string $accountType, ?string $rootSection): ?string
    {
        if ($rootSection === 'revenue') {
            return match ($accountType) {
                'Sales' => 'sales',
                'Revenue' => 'revenue',
                'Other Income' => 'other_income',
                default => 'unclassified_income',
            };
        }

        if ($rootSection === 'expenses') {
            return match ($accountType) {
                'Direct Cost' => 'direct_cost',
                'Expense' => 'expense',
                'Overhead' => 'overhead',
                'Depreciation' => 'depreciation',
                'Other Expense' => 'other_expense',
                default => 'unclassified_expenses',
            };
        }

        return null;
    }

    private function buildBreakdownRows(
        int $parentId,
        string $sectionKey,
        array $childrenByParent,
        Collection $accountsById,
        array $rootSections,
        array $subtreeBalances
    ): array {
        $rows = [];

        foreach ($childrenByParent[$parentId] ?? [] as $childId) {
            if (($rootSections[$childId] ?? null) !== $sectionKey) {
                continue;
            }

            $child = $accountsById->get($childId);
            $rows[] = $this->formatAccountRow(
                $child,
                $sectionKey,
                1,
                false,
                $subtreeBalances
            );
        }

        return $rows;
    }

    private function getBalancesByPeriod(int $organizationId, array $accountIds, array $periods): array
    {
        if ($accountIds === [] || $periods === []) {
            return [
                'balances' => array_fill(0, \count($periods), []),
                'accountIdsWithActivity' => [],
            ];
        }

        $orderedPeriods = collect($periods)
            ->map(fn (array $period, int $index) => ['index' => $index, 'period' => $period])
            ->sortBy(fn (array $entry) => $entry['period']['start']->getTimestamp())
            ->values();
        $firstPeriodStart = $orderedPeriods->first()['period']['start'];
        $lastPeriodEnd = collect($periods)
            ->sortByDesc(fn (array $period) => $period['end']->getTimestamp())
            ->first()['end'];
        $transactions = JournalEntryLine::query()
            ->join('journal_entries as income_journals', 'income_journals.id', '=', 'journal_entry_lines.journal_entry_id')
            ->where('journal_entry_lines.organization_id', $organizationId)
            ->whereIn('journal_entry_lines.chart_of_account_id', $accountIds)
            ->whereBetween('income_journals.journal_date', [$firstPeriodStart, $lastPeriodEnd])
            ->whereHas('journalEntry', function ($query) {
                $query->whereHas('latestStatus', fn ($statusQuery) => $statusQuery->where('name', 'Posted'));
            })
            ->select('journal_entry_lines.chart_of_account_id')
            ->selectRaw(
                'income_journals.journal_date as income_date, SUM(journal_entry_lines.debit) as debit_total, SUM(journal_entry_lines.credit) as credit_total'
            )
            ->groupBy('journal_entry_lines.chart_of_account_id', 'income_journals.journal_date')
            ->orderBy('income_journals.journal_date')
            ->get()
            ->map(fn ($transaction) => [
                'account_id' => (int) $transaction->chart_of_account_id,
                'date' => CarbonImmutable::parse($transaction->income_date),
                'net' => (float) $transaction->debit_total - (float) $transaction->credit_total,
            ])
            ->all();

        $accountIdsWithActivity = collect($transactions)
            ->filter(fn (array $transaction) => $orderedPeriods->contains(
                fn (array $entry) => $transaction['date']->greaterThanOrEqualTo($entry['period']['start'])
                    && $transaction['date']->lessThanOrEqualTo($entry['period']['end'])
            ))
            ->pluck('account_id')
            ->unique()
            ->values()
            ->all();
        $balances = array_fill(0, \count($periods), []);
        $transactionIndex = 0;

        foreach ($orderedPeriods as $entry) {
            $periodStart = $entry['period']['start'];
            $periodEnd = $entry['period']['end'];

            while (
                isset($transactions[$transactionIndex])
                && $transactions[$transactionIndex]['date']->lessThan($periodStart)
            ) {
                $transactionIndex++;
            }

            while (
                isset($transactions[$transactionIndex])
                && $transactions[$transactionIndex]['date']->lessThanOrEqualTo($periodEnd)
            ) {
                $transaction = $transactions[$transactionIndex];
                $accountId = $transaction['account_id'];
                $balances[$entry['index']][$accountId] =
                    ($balances[$entry['index']][$accountId] ?? 0.0) + $transaction['net'];
                $transactionIndex++;
            }
        }

        return [
            'balances' => $balances,
            'accountIdsWithActivity' => $accountIdsWithActivity,
        ];
    }

    /**
     * @param  list<int>  $accountIdsWithActivity
     * @return array<int, true>
     */
    private function accountsWithActivityInSubtree(Collection $accounts, array $accountIdsWithActivity): array
    {
        $accountsWithActivity = array_fill_keys($accountIdsWithActivity, true);

        foreach ($accounts->sortByDesc('level') as $account) {
            if (
                isset($accountsWithActivity[$account['id']])
                && $account['parent_id'] !== null
            ) {
                $accountsWithActivity[$account['parent_id']] = true;
            }
        }

        return $accountsWithActivity;
    }

    private function buildSubtreeBalances(Collection $accounts, array $balancesByPeriod): array
    {
        $accountsByLevel = $accounts->sortByDesc('level');
        $subtreeBalances = [];

        foreach ($balancesByPeriod as $periodIndex => $accountBalances) {
            foreach ($accounts as $account) {
                $accountBalances[$account['id']] = (float) ($accountBalances[$account['id']] ?? 0);
            }

            foreach ($accountsByLevel as $account) {
                if ($account['parent_id'] !== null && \array_key_exists($account['parent_id'], $accountBalances)) {
                    $accountBalances[$account['parent_id']] += $accountBalances[$account['id']];
                }
            }

            $subtreeBalances[$periodIndex] = $accountBalances;
        }

        return $subtreeBalances;
    }

    private function formatAccountRow(
        array $account,
        string $sectionKey,
        int $indent,
        bool $isMain,
        array $subtreeBalances,
        ?int $noteNumber = null
    ): array {
        $balances = [];

        foreach ($subtreeBalances as $periodIndex => $periodBalances) {
            $rawBalance = $periodBalances[$account['id']] ?? 0;
            $balances[$periodIndex] = $sectionKey === 'revenue' ? -$rawBalance : $rawBalance;
        }

        return [
            'label' => $account['label_name'],
            'account_code' => $account['account_code'],
            'account_type' => $account['account_type'],
            'indent' => $indent,
            'is_main' => $isMain,
            'note_number' => $noteNumber,
            'balances' => $balances,
        ];
    }

    private function addTradingIncomePercentages(array $rows, array $revenueByPeriod): array
    {
        foreach ($rows as &$row) {
            $row['percentage_of_trading_income'] = $this->percentagesOf(
                $row['balances'],
                $revenueByPeriod
            );
        }
        unset($row);

        return $rows;
    }

    private function percentagesOf(array $balances, array $denominatorByPeriod): array
    {
        $percentages = [];

        foreach ($balances as $periodIndex => $balance) {
            $denominator = (float) ($denominatorByPeriod[$periodIndex] ?? 0);

            $percentages[$periodIndex] = $denominator === 0.0
                ? 0.0
                : ((float) $balance / $denominator) * 100;
        }

        return $percentages;
    }
}
