<?php

namespace App\Services\Reports\TaxReports;

use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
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
        $quarterTo   = $quarterTo   ?? $to;

        // YTD entries
        $ytdEntries = $this->entries($organizationId, $from, $to, $status);

        // Current quarter only
        $qEntries = $this->entries($organizationId, $quarterFrom, $quarterTo, $status);

        $ytdSchedule2 = $this->schedule2($ytdEntries);
        $qSchedule2   = $this->schedule2($qEntries);

        $ytdSchedule1 = $this->schedule1($ytdEntries);
        $qSchedule1   = $this->schedule1($qEntries);

        $schedule3 = $this->schedule3($ytdEntries, $quarterFrom);

        $credits = $this->schedule4($organizationId, $from, $to, $quarterFrom, $quarterTo, $status);

        return [
            // Schedule 1 — exempt / special
            'schedule1' => $ytdSchedule1,
            'schedule1_q' => $qSchedule1,

            // Schedule 2 — regular / normal
            'schedule2' => $ytdSchedule2,
            'schedule2_q' => $qSchedule2,

            // Schedule 3 — MCIT
            'schedule3' => $schedule3,

            // Schedule 4 — tax credits
            'schedule4' => $credits,

            // Derived
            'derived' => $this->derive($qSchedule2, $qSchedule1, $ytdSchedule2, $schedule3, $credits),

            'meta' => [
                'from'          => $from->toDateString(),
                'to'            => $to->toDateString(),
                'quarter_from'  => $quarterFrom->toDateString(),
                'quarter_to'    => $quarterTo->toDateString(),
                'entry_count'   => $qEntries->count(),
                'ytd_entry_count' => $ytdEntries->count(),
                'status'        => $status,
            ],
        ];
    }

    /* =========================================================
     * ENTRY FETCH
     * ========================================================= */
    protected function entries(int $organizationId, Carbon $from, Carbon $to, string $status): Collection
    {
        return JournalEntry::query()
            ->organizationWide($organizationId)
            ->whereBetween('journal_date', [$from->startOfDay(), $to->endOfDay()])
            ->whereHas('latestStatus', fn ($q) => $q->where('name', $status))
            ->with(['lines.chartOfAccount', 'journable'])
            ->get();
    }

    /* =========================================================
     * SCHEDULE 1 & 2 — Income statement lines
     * ========================================================= */
    protected function schedule1(Collection $entries): array
    {
        $revenue = 0.0;
        $cost    = 0.0;
        $otherIncome = 0.0;
        $deductions  = 0.0;

        foreach ($entries as $entry) {
            $type = class_basename($entry->journable_type ?? '');
            $isInflow  = in_array($type, ['Invoice', 'AcknowledgementReceipt', 'OtherInflow', 'OtherInflowPeriod'], true);
            $isOutflow = in_array($type, [
                'PaymentRequest', 'CashVoucher', 'CheckVoucher', 'PettyCashVoucher',
                'TelexVoucher', 'Voucher', 'BudgetAllocation', 'BudgetAllocationPeriod',
                'CashAdvance', 'ProjectCashAdvance',
            ], true);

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
        $totalGross  = $grossIncome + $otherIncome;
        $taxableIncome = $totalGross - $deductions;

        return [
            'sales'            => $revenue,
            'cost'             => $cost,
            'gross_income'     => $grossIncome,
            'other_income'     => $otherIncome,
            'total_gross_income' => $totalGross,
            'deductions'       => $deductions,
            'taxable_income'   => $taxableIncome,
        ];
    }

    protected function schedule2(Collection $entries): array
    {
        // Same computation as Schedule 1 for regular/normal corporations.
        return $this->schedule1($entries);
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
            $type = class_basename($entry->journable_type ?? '');

            if (! in_array($type, ['Invoice', 'AcknowledgementReceipt', 'OtherInflow', 'OtherInflowPeriod'], true)) {
                continue;
            }
            $amount = (float) ($entry->credit_amount ?? $entry->lines->sum('credit'));

            if ($date <= $q1End) {
                $q1 += $amount;
            } elseif ($date <= $q2End) {
                $q2 += $amount;
            } elseif ($date <= $q3End) {
                $q3 += $amount;
            }
        }

        $total = $q1 + $q2 + $q3;

        return [
            'q1' => $q1,
            'q2' => $q2,
            'q3' => $q3,
            'total_gross_income' => $total,
            'mcit_rate' => 0.02,
            'mcit' => round($total * 0.02, 2),
        ];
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
        // Item 5 — Creditable Tax Withheld for THIS quarter (BIR 2307)
        $thisQuarterWithheld = (float) JournalEntryLine::query()
            ->where('organization_id', $organizationId)
            ->whereHas('journalEntry', function ($q) use ($quarterFrom, $quarterTo, $status) {
                $q->whereBetween('journal_date', [$quarterFrom->startOfDay(), $quarterTo->endOfDay()])
                  ->whereHas('latestStatus', fn ($s) => $s->where('name', $status));
            })
            ->whereHas('chartOfAccount', function ($q) {
                $q->where('label_name', 'like', '%creditable%')
                  ->orWhere('label_name', 'like', '%withholding%');
            })
            ->sum('debit');

        // Item 4 — prior quarters in the same tax year
        $priorQuartersWithheld = (float) JournalEntryLine::query()
            ->where('organization_id', $organizationId)
            ->whereHas('journalEntry', function ($q) use ($from, $quarterFrom, $status) {
                $q->whereBetween('journal_date', [$from->startOfDay(), $quarterFrom->copy()->subDay()->endOfDay()])
                  ->whereHas('latestStatus', fn ($s) => $s->where('name', $status));
            })
            ->whereHas('chartOfAccount', function ($q) {
                $q->where('label_name', 'like', '%creditable%')
                  ->orWhere('label_name', 'like', '%withholding%');
            })
            ->sum('debit');

        return [
            'prior_year_excess'        => 0.0,
            'prior_quarter_tax_paid'   => 0.0,
            'prior_quarter_mcit_paid'  => 0.0,
            'prior_quarters_withheld'  => $priorQuartersWithheld,
            'this_quarter_withheld'    => $thisQuarterWithheld,
            'tax_paid_amended'         => 0.0,
            'other_a'                  => 0.0,
            'other_b'                  => 0.0,
            'total_credits' => $priorQuartersWithheld + $thisQuarterWithheld,
        ];
    }

    /* =========================================================
     * DERIVED — Part II totals
     * ========================================================= */
    protected function derive(
        array $qSchedule2,
        array $qSchedule1,
        array $ytdSchedule2,
        array $schedule3,
        array $schedule4
    ): array {
        // Schedule 1 Item 13
        $taxable1 = $qSchedule1['taxable_income'] ?? 0;
        $tax1     = round($taxable1 * 0.10, 2); // special rate placeholder (varies by ATC)

        // Schedule 2 Item 11
        $taxable2 = $ytdSchedule2['taxable_income'] ?? 0;
        $tax2     = round($taxable2 * 0.30, 2); // 30% normal rate

        // Schedule 2 Item 12 = MCIT from Schedule 3
        $mcit = $schedule3['mcit'] ?? 0;

        // Schedule 2 Item 13 = higher of 11 and 12
        $taxDueRegular = max($tax2, $mcit);

        return [
            'tax_due_special'   => $tax1,
            'tax_due_regular'   => $taxDueRegular,
            'aggregate_tax_due' => $tax1 + $taxDueRegular,
            'total_credits'     => $schedule4['total_credits'] ?? 0,
        ];
    }
}
