<?php

namespace App\Services\Reports\TaxReports;

use App\Models\Core\JournalEntry;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Form1702qPrefillService
{
    /**
     * Build the prefill payload for Form 1702Q.
     *
     * The 1702Q needs *cumulative YTD* figures, not just the current quarter.
     * So `$from`/`$to` should be the *year-to-date* window (Jan 1 → as-of date),
     * and `$quarterFrom`/`$quarterTo` should be the specific quarter.
     */
    public function build(
        int $organizationId,
        Carbon $from,
        Carbon $to,
        ?Carbon $quarterFrom = null,
        ?Carbon $quarterTo = null,
        string $status = 'Posted'
    ): array {
        $quarterFrom = $quarterFrom ?? $from;
        $quarterTo = $quarterTo ?? $to;

        // YTD entries
        $ytdEntries = $this->entries($organizationId, $from, $to, $status);

        // Current quarter only
        $qEntries = $this->entries($organizationId, $quarterFrom, $quarterTo, $status);

        $ytdSchedule2 = $this->schedule2($ytdEntries);
        $qSchedule2 = $this->schedule2($qEntries);

        $schedule3 = $this->schedule3($ytdEntries, $quarterFrom);

        $credits = $this->schedule4($organizationId, $from, $to, $quarterFrom, $quarterTo, $status);

        $normalRate = 0.25;

        return [
            // Schedule 2 — regular / normal
            'schedule2' => $ytdSchedule2 + ['normal_rate' => $normalRate],
            'schedule2_q' => $qSchedule2,

            // Schedule 3 — MCIT
            'schedule3' => $schedule3,

            // Schedule 4 — tax credits
            'schedule4' => $credits,

            // Derived
            'derived' => $this->derive($qSchedule2, $ytdSchedule2, $schedule3, $credits, $normalRate),

            'meta' => [
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'quarter_from' => $quarterFrom->toDateString(),
                'quarter_to' => $quarterTo->toDateString(),
                'entry_count' => $qEntries->count(),
                'ytd_entry_count' => $ytdEntries->count(),
                'status' => $status,
                'normal_rate' => $normalRate,
            ],
        ];
    }

    protected function isInflowEntry(JournalEntry $entry): bool
    {
        return str_contains((string) $entry->journable_type, 'Models\\Inflows\\');
    }

    protected function isOutflowEntry(JournalEntry $entry): bool
    {
        return str_contains((string) $entry->journable_type, 'Models\\Outflows\\');
    }

    /* =========================================================
     * ENTRY FETCH
     * ========================================================= */
    protected function entries(int $organizationId, Carbon $from, Carbon $to, string $status): Collection
    {
        return JournalEntry::query()
            ->organizationWide($organizationId)
            ->whereBetween('journal_date', [$from->startOfDay(), $to->endOfDay()])
            ->whereHas('latestStatus', fn ($q) => $status === 'All' ? $q->whereIn('name', ['Posted', 'For Posting']) : $q->where('name', $status))
            ->with(['lines.chartOfAccount', 'journable'])
            ->get();
    }

    /* =========================================================
     * SCHEDULE 2 — Income statement lines
     * ========================================================= */
    protected function incomeStatement(Collection $entries): array
    {
        $revenue = 0.0;
        $cost = 0.0;
        $otherIncome = 0.0;
        $deductions = 0.0;

        foreach ($entries as $entry) {
            $isInflow = $this->isInflowEntry($entry);
            $isOutflow = $this->isOutflowEntry($entry);

            if ($isInflow) {
                $revenue += (float) ($entry->credit_amount ?? $entry->lines->sum('credit'));
            } elseif ($isOutflow) {
                $debit = (float) ($entry->debit_amount ?? $entry->lines->sum('debit'));
                $expenseType = data_get($entry, 'journable.expense_type')
                    ?? data_get($entry, 'expense_type');

                if (in_array($expenseType, ['cost_of_sales', 'cost_of_services', 'cogs'], true)) {
                    $cost += $debit;
                } elseif ($expenseType === 'other_income') {
                    $otherIncome += $debit;
                } else {
                    $deductions += $debit;
                }
            }
        }

        $grossIncome = $revenue - $cost;
        $totalGross = $grossIncome + $otherIncome;
        $taxableIncome = $totalGross - $deductions;

        return [
            'sales' => $revenue,
            'cost' => $cost,
            'gross_income' => $grossIncome,
            'other_income' => $otherIncome,
            'total_gross_income' => $totalGross,
            'deductions' => $deductions,
            'taxable_income' => $taxableIncome,
        ];
    }

    protected function schedule2(Collection $entries): array
    {
        return $this->incomeStatement($entries);
    }

    /* =========================================================
     * SCHEDULE 3 — MCIT (2% of Gross Income YTD)
     * ========================================================= */
    protected function schedule3(Collection $ytdEntries, Carbon $quarterFrom): array
    {
        $q1 = $q2 = $q3 = 0.0;
        $q1End = (clone $quarterFrom)->startOfYear()->endOfQuarter();          // Mar 31
        $q2End = (clone $quarterFrom)->startOfYear()->addQuarters(1)->endOfQuarter(); // Jun 30
        $q3End = (clone $quarterFrom)->startOfYear()->addQuarters(2)->endOfQuarter(); // Sep 30

        foreach ($ytdEntries as $entry) {
            $date = $entry->journal_date;
            $grossContribution = $this->grossIncomeContribution($entry);

            if ($grossContribution === 0.0) {
                continue;
            }

            if ($date <= $q1End) {
                $q1 += $grossContribution;
            } elseif ($date <= $q2End) {
                $q2 += $grossContribution;
            } elseif ($date <= $q3End) {
                $q3 += $grossContribution;
            }
        }

        $total = $q1 + $q2 + $q3;

        return [
            'q1' => round($q1, 2),
            'q2' => round($q2, 2),
            'q3' => round($q3, 2),
            'total_gross_income' => round($total, 2),
            'mcit_rate' => 0.02,
            'mcit' => round(max($total, 0) * 0.02, 2),
        ];
    }

    protected function grossIncomeContribution(JournalEntry $entry): float
    {
        if ($this->isInflowEntry($entry)) {
            return (float) ($entry->credit_amount ?? $entry->lines->sum('credit'));
        }

        if ($this->isOutflowEntry($entry)) {
            $debit = (float) ($entry->debit_amount ?? $entry->lines->sum('debit'));
            $expenseType = data_get($entry, 'journable.expense_type')
                ?? data_get($entry, 'expense_type');

            if (in_array($expenseType, ['cost_of_sales', 'cost_of_services', 'cogs'], true)) {
                return -$debit;
            }

            if ($expenseType === 'other_income') {
                return $debit;
            }
        }

        return 0.0;
    }

    /* =========================================================
     * SCHEDULE 4 — Tax Credits
     * ========================================================= */
    protected function schedule4(
        int $organizationId,
        Carbon $from,
        Carbon $to,
        Carbon $quarterFrom,
        Carbon $quarterTo,
        string $status
    ): array {
        // Item 5 — Creditable Tax Withheld for THIS quarter (BIR 2307 / SAWT source)
        $thisQuarterWithheld = $this->creditableWithheldFromJeBackedDocuments($organizationId, $quarterFrom, $quarterTo, $status);

        // Item 4 — prior quarters in the same tax year
        $priorQuartersWithheld = $quarterFrom->greaterThan($from)
            ? $this->creditableWithheldFromJeBackedDocuments($organizationId, $from, $quarterFrom->copy()->subDay(), $status)
            : 0.0;

        return [
            'prior_year_excess' => 0.0,
            'prior_quarter_tax_paid' => 0.0,
            'prior_quarter_mcit_paid' => 0.0,
            'prior_quarters_withheld' => $priorQuartersWithheld,
            'this_quarter_withheld' => $thisQuarterWithheld,
            'tax_paid_amended' => 0.0,
            'other_a' => 0.0,
            'other_b' => 0.0,
            'total_credits' => round($priorQuartersWithheld + $thisQuarterWithheld, 2),
        ];
    }

    protected function creditableWithheldFromJeBackedDocuments(int $organizationId, Carbon $from, Carbon $to, string $status): float
    {
        $entries = JournalEntry::query()
            ->organizationWide($organizationId)
            ->whereBetween('journal_date', [$from->startOfDay(), $to->endOfDay()])
            ->whereHas('latestStatus', fn ($q) => $status === 'All' ? $q->whereIn('name', ['Posted', 'For Posting']) : $q->where('name', $status))
            ->whereIn('journable_type', [Invoice::class, AcknowledgementReceipt::class])
            ->with(['journable'])
            ->get();

        $seen = [];
        $sum = 0.0;

        foreach ($entries as $entry) {
            $document = $entry->journable;

            if ((! $document instanceof Invoice && ! $document instanceof AcknowledgementReceipt) || isset($seen[class_basename($document).':'.$document->id])) {
                continue;
            }

            $seen[class_basename($document).':'.$document->id] = true;
            $sum += (float) ($document->ewt ?? 0);
        }

        return round($sum, 2);
    }

    /* =========================================================
     * DERIVED — Part II totals
     * ========================================================= */
    protected function derive(
        array $qSchedule2,
        array $ytdSchedule2,
        array $schedule3,
        array $schedule4,
        float $normalRate = 0.25
    ): array {
        $tax1 = 0.0;

        // Schedule 2 Item 11
        $taxable2 = $ytdSchedule2['taxable_income'] ?? 0;
        $tax2 = round($taxable2 * $normalRate, 2);

        // Schedule 2 Item 12 = MCIT from Schedule 3
        $mcit = $schedule3['mcit'] ?? 0;

        // Schedule 2 Item 13 = higher of 11 and 12
        $taxDueRegular = max($tax2, $mcit);

        return [
            'tax_due_special' => $tax1,
            'tax_due_regular' => $taxDueRegular,
            'aggregate_tax_due' => $tax1 + $taxDueRegular,
            'total_credits' => $schedule4['total_credits'] ?? 0,
        ];
    }
}
