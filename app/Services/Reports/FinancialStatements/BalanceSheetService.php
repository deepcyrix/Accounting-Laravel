<?php

namespace App\Services\Reports\FinancialStatements;

use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use LogicException;

class BalanceSheetService
{
    private const SECTION_KEYS = ['assets', 'liabilities', 'equity'];

    public function generate(int $organizationId, int $coaLevel, array $periods, array $accountOrder = []): array
    {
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
                && $this->sectionKey($account['root_slug']) !== null)
            ->map(fn (array $account) => [
                'id' => $account['id'],
                'label' => $account['label_name'],
                'account_code' => $account['account_code'],
                'section' => $this->sectionKey($account['root_slug']),
            ])
            ->values()
            ->all();
    }

    public function maxLevel(int $organizationId): int
    {
        $accounts = ChartAccount::defaultOrder()
            ->where('organization_id', $organizationId)
            ->get();

        return $this->buildAccountTree($this->accountRows($accounts))->max('level') ?? 0;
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
        $sections = array_fill_keys(self::SECTION_KEYS, []);

        foreach ($accounts as $account) {
            if ($accountsWithActivity !== null && ! isset($accountsWithActivity[$account['id']])) {
                continue;
            }

            $childrenByParent[$account['parent_id'] ?? 0][] = $account['id'];
            $rootSections[$account['id']] = $this->sectionKey($account['root_slug']);
        }

        $subtreeBalances = $this->buildSubtreeBalances($accounts, $balancesByPeriod);
        $sectionTotals = array_fill_keys(
            self::SECTION_KEYS,
            array_fill(0, count($balancesByPeriod), 0.0)
        );
        $notes = [];
        $nextNoteNumber = 1;
        $accountsAtLevel = $accounts
            ->filter(fn (array $account) => $account['level'] === $coaLevel
                && ($accountsWithActivity === null || isset($accountsWithActivity[$account['id']])))
            ->values();
        $accountOrderRanks = array_flip($accountOrder);
        $defaultAccountRanks = $accountsAtLevel->pluck('id')->flip()->all();
        $accountsAtLevel = $accountsAtLevel->sortBy(
            fn (array $account) => $accountOrderRanks[$account['id']]
                ?? count($accountOrderRanks) + $defaultAccountRanks[$account['id']]
        );

        foreach ($accountsAtLevel as $account) {
            $sectionKey = $rootSections[$account['id']] ?? null;

            if ($sectionKey === null) {
                continue;
            }

            $mainAccountRow = $this->formatAccountRow(
                $account,
                $sectionKey,
                0,
                true,
                $subtreeBalances
            );
            $sections[$sectionKey][] = $mainAccountRow;

            foreach ($mainAccountRow['balances'] as $index => $balance) {
                $sectionTotals[$sectionKey][$index] += $balance;
            }

            foreach ($childrenByParent[$account['id']] ?? [] as $childId) {
                $child = $accountsById->get($childId);
                $hasBreakdown = ! empty($childrenByParent[$childId]);
                $noteNumber = $hasBreakdown ? $nextNoteNumber++ : null;
                $childRow = $this->formatAccountRow(
                    $child,
                    $sectionKey,
                    1,
                    false,
                    $subtreeBalances,
                    $noteNumber
                );
                $sections[$sectionKey][] = $childRow;

                if ($hasBreakdown) {
                    $notes[] = [
                        'number' => $noteNumber,
                        'label' => $child['label_name'],
                        'rows' => $this->buildBreakdownRows(
                            $childId,
                            $sectionKey,
                            $childrenByParent,
                            $accountsById,
                            $rootSections,
                            $subtreeBalances
                        ),
                        'balances' => $childRow['balances'],
                    ];
                }
            }
        }

        $liabilitiesAndEquity = [];

        foreach ($sectionTotals['liabilities'] as $index => $liabilities) {
            $liabilitiesAndEquity[$index] = $liabilities + $sectionTotals['equity'][$index];
        }

        $balanceSheetVariances = [];
        $isBalanceSheetBalanced = true;

        foreach ($sectionTotals['assets'] as $index => $assets) {
            $balanceSheetVariances[$index] = round($assets - ($liabilitiesAndEquity[$index] ?? 0), 2);
            $isBalanceSheetBalanced = $isBalanceSheetBalanced && $balanceSheetVariances[$index] === 0.0;
        }

        return [
            'balanceSheetSections' => $sections,
            'balanceSheetSectionTotals' => $sectionTotals,
            'balanceSheetTotals' => [
                'assets' => $sectionTotals['assets'],
                'liabilities_and_equity' => $liabilitiesAndEquity,
            ],
            'balanceSheetVariances' => $balanceSheetVariances,
            'isBalanceSheetBalanced' => $isBalanceSheetBalanced,
            'balanceSheetNotes' => $notes,
            'hasBalanceSheetAccounts' => collect($sections)->contains(fn (array $rows) => $rows !== []),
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
            ]);
    }

    private function buildAccountTree(Collection $accounts): Collection
    {
        $childrenByParent = [];

        foreach ($accounts as $account) {
            $parentKey = $account['parent_id'] ?? 0;
            $childrenByParent[$parentKey][] = $account;
        }

        $orderedAccounts = collect();
        $visitedAccountIds = [];
        $visitChildren = function (int $parentId, int $level, ?string $rootSlug) use (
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
                $orderedAccounts->push($account);
                $visitChildren($account['id'], $level + 1, $account['root_slug']);
            }
        };

        $visitChildren(0, 1, null);

        if ($orderedAccounts->count() !== $accounts->count()) {
            throw new LogicException('A Chart of Accounts entry does not belong to a root account.');
        }

        return $orderedAccounts;
    }

    private function sectionKey(?string $rootSlug): ?string
    {
        return match (strtolower(trim((string) $rootSlug))) {
            'asset', 'assets' => 'assets',
            'liability', 'liabilities' => 'liabilities',
            'equity', 'equities' => 'equity',
            default => null,
        };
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
        $appendChildren = function (int $currentParentId, int $indent) use (
            &$appendChildren,
            &$rows,
            $sectionKey,
            $childrenByParent,
            $accountsById,
            $rootSections,
            $subtreeBalances
        ): void {
            foreach ($childrenByParent[$currentParentId] ?? [] as $childId) {
                if (($rootSections[$childId] ?? null) !== $sectionKey) {
                    continue;
                }

                $child = $accountsById->get($childId);
                $hasChildren = ! empty($childrenByParent[$childId]);
                $rows[] = $this->formatAccountRow(
                    $child,
                    $sectionKey,
                    $indent,
                    $hasChildren,
                    $subtreeBalances
                );
                $appendChildren($childId, $indent + 1);
            }
        };

        $appendChildren($parentId, 0);

        return $rows;
    }

    /**
     * @return array{balances: array<int, array<int, float>>, accountIdsWithActivity: list<int>}
     */
    private function getBalancesByPeriod(int $organizationId, array $accountIds, array $periods): array
    {
        if ($accountIds === [] || $periods === []) {
            return [
                'balances' => array_fill(0, count($periods), []),
                'accountIdsWithActivity' => [],
            ];
        }

        $latestPeriodEnd = collect($periods)
            ->sortByDesc(fn (array $period) => $period['end']->getTimestamp())
            ->first()['end'];

        $transactions = JournalEntryLine::query()
            ->join('journal_entries as balance_journals', 'balance_journals.id', '=', 'journal_entry_lines.journal_entry_id')
            ->where('journal_entry_lines.organization_id', $organizationId)
            ->whereIn('journal_entry_lines.chart_of_account_id', $accountIds)
            ->where('balance_journals.journal_date', '<=', $latestPeriodEnd)
            ->whereHas('journalEntry', function ($query) {
                $query->whereHas('latestStatus', fn ($statusQuery) => $statusQuery->where('name', 'Posted'));
            })
            ->select('journal_entry_lines.chart_of_account_id')
            ->selectRaw(
                'balance_journals.journal_date as balance_date, SUM(journal_entry_lines.debit) as debit_total, SUM(journal_entry_lines.credit) as credit_total'
            )
            ->groupBy('journal_entry_lines.chart_of_account_id', 'balance_journals.journal_date')
            ->orderBy('balance_journals.journal_date')
            ->get()
            ->map(fn ($transaction) => [
                'account_id' => (int) $transaction->chart_of_account_id,
                'date' => CarbonImmutable::parse($transaction->balance_date),
                'net' => (float) $transaction->debit_total - (float) $transaction->credit_total,
            ])
            ->all();
        $accountIdsWithActivity = array_values(array_unique(array_column($transactions, 'account_id')));

        $periodsInDateOrder = collect($periods)
            ->map(fn (array $period, int $index) => ['index' => $index, 'period' => $period])
            ->sortBy(fn (array $entry) => $entry['period']['end']->getTimestamp())
            ->values();
        $snapshots = array_fill(0, count($periods), []);
        $runningBalances = [];
        $transactionIndex = 0;

        foreach ($periodsInDateOrder as $entry) {
            $periodEnd = $entry['period']['end'];

            while (
                isset($transactions[$transactionIndex])
                && $transactions[$transactionIndex]['date']->lessThanOrEqualTo($periodEnd)
            ) {
                $transaction = $transactions[$transactionIndex];
                $accountId = $transaction['account_id'];
                $runningBalances[$accountId] = ($runningBalances[$accountId] ?? 0.0) + $transaction['net'];
                $transactionIndex++;
            }

            $snapshots[$entry['index']] = $runningBalances;
        }

        return [
            'balances' => $snapshots,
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
                if ($account['parent_id'] !== null && array_key_exists($account['parent_id'], $accountBalances)) {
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
            $balances[$periodIndex] = $sectionKey === 'assets' ? $rawBalance : -$rawBalance;
        }

        return [
            'label' => $account['label_name'],
            'account_code' => $account['account_code'],
            'indent' => $indent,
            'is_main' => $isMain,
            'note_number' => $noteNumber,
            'balances' => $balances,
        ];
    }
}
