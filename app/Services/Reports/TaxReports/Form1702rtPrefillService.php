<?php

namespace App\Services\Reports\TaxReports;

use App\Models\Core\JournalEntry;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Form1702rtPrefillService
{
    /**
     * Build prefill payload for BIR Form 1702-RT (Annual, Regular/Normal Rate).
     */
    public function build(
        int $organizationId,
        Carbon $from,
        Carbon $to,
        string $status = 'Posted',
        string $deductionMethod = 'itemized'
    ): array {
        $entries = $this->entries($organizationId, $from, $to, $status);
        $income = $this->incomeStatement($entries);
        $credits = $this->taxCredits($organizationId, $from, $to, $status);

        $normalRate = 0.25;
        $mcitRate = 0.02;

        $sales = (float) ($income['sales'] ?? 0);
        $salesReturns = 0.0;
        $netSales = $sales - $salesReturns;
        $cost = (float) ($income['cost'] ?? 0);
        $grossFromOps = $netSales - $cost;
        $otherTaxableIncome = (float) ($income['other_income'] ?? 0);
        $totalTaxableIncome = $grossFromOps + $otherTaxableIncome;

        $ordinaryDeductions = (float) ($income['deductions'] ?? 0);
        $specialDeductions = 0.0;
        $nolco = 0.0;
        $totalItemizedDeductions = $ordinaryDeductions + $specialDeductions + $nolco;
        $osd = round($totalTaxableIncome * 0.40, 2);
        $deductionMethod = in_array($deductionMethod, ['itemized', 'osd'], true) ? $deductionMethod : 'itemized';
        $netTaxableIncome = $deductionMethod === 'osd'
            ? max($totalTaxableIncome - $osd, 0)
            : ($totalTaxableIncome - $totalItemizedDeductions);

        $incomeTaxDueNormal = round(max($netTaxableIncome, 0) * $normalRate, 2);
        $mcit = round(max($totalTaxableIncome, 0) * $mcitRate, 2);
        $incomeTaxDue = max($incomeTaxDueNormal, $mcit);
        $taxRelief = 0.0;
        $incomeTaxDueAfterRelief = $incomeTaxDue - $taxRelief;
        $priorQuarterIncomeTaxDue = 0.0;
        $incomeTaxDue47 = $incomeTaxDueAfterRelief + $priorQuarterIncomeTaxDue;
        $priorQuarterCredits = 0.0;
        $netTaxDue = $incomeTaxDue47 - $priorQuarterCredits;
        $specialRateTax = 0.0;
        $aggregateIncomeTaxDue = $netTaxDue + $specialRateTax;
        $totalCredits = (float) ($credits['total_credits'] ?? 0);
        $otherCredit53 = 0.0;
        $otherCredit54 = 0.0;
        $netTaxPayable55 = $aggregateIncomeTaxDue - $totalCredits - $otherCredit53 - $otherCredit54;
        $overpaymentAppliedNext = 0.0;
        $netTaxPayable57 = $netTaxPayable55 - $overpaymentAppliedNext;
        $penalties = 0.0;
        $totalAmountPayable59 = $netTaxPayable57 + $penalties;

        // Part II mapping (BIR 1702-RT Jan 2018 ENCS)
        $item14 = $incomeTaxDue; // Item 43: Income Tax Due - Regular/Normal Rate (higher of RCIT or MCIT)
        $item15 = 0.0; // Unexpired excess of prior year's MCIT over normal rate (manual/not prefilled)
        $item16 = $item14 - $item15;
        $item17 = $specialRateTax; // Item 50
        $item18 = $item16 + $item17;
        $item19 = $totalCredits + $otherCredit53 + $otherCredit54; // Items 52 + 53 + 54
        $item20 = $item18 - $item19;
        $item21 = 0.0;
        $item22 = 0.0;
        $item23 = 0.0;
        $item24 = $item21 + $item22 + $item23;
        $item25 = $item20 + $item24;

        return [
            'deduction_method' => $deductionMethod,
            'part2' => [
                'item_14' => $item14,
                'item_15' => $item15,
                'item_16' => $item16,
                'item_17' => $item17,
                'item_18' => $item18,
                'item_19' => $item19,
                'item_20' => $item20,
                'item_21' => $item21,
                'item_22' => $item22,
                'item_23' => $item23,
                'item_24' => $item24,
                'item_25' => $item25,
            ],
            'part4' => [
                'item_27' => $sales,
                'item_28' => $salesReturns,
                'item_29' => $netSales,
                'item_30' => $cost,
                'item_31' => $grossFromOps,
                'item_32' => $otherTaxableIncome,
                'item_33' => $totalTaxableIncome,
                'item_34' => $ordinaryDeductions,
                'item_35' => $specialDeductions,
                'item_36' => $nolco,
                'item_37' => $totalItemizedDeductions,
                'item_38' => $osd,
                'item_39' => $netTaxableIncome,
                'item_40' => $normalRate * 100,
                'item_41' => $incomeTaxDueNormal,
                'item_42' => $mcit,
                'item_43' => $incomeTaxDue,
                'item_44' => $taxRelief,
                'item_45' => $incomeTaxDueAfterRelief,
                'item_46' => $priorQuarterIncomeTaxDue,
                'item_47' => $incomeTaxDue47,
                'item_48' => $priorQuarterCredits,
                'item_49' => $netTaxDue,
                'item_50' => $specialRateTax,
                'item_51' => $aggregateIncomeTaxDue,
                'item_52' => $totalCredits,
                'item_53' => $otherCredit53,
                'item_54' => $otherCredit54,
                'item_55' => $netTaxPayable55,
                'item_56' => $overpaymentAppliedNext,
                'item_57' => $netTaxPayable57,
                'item_58' => $penalties,
                'item_59' => $totalAmountPayable59,
            ],
            'meta' => [
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'entry_count' => $entries->count(),
                'status' => $status,
                'normal_rate' => $normalRate,
                'mcit_rate' => $mcitRate,
                'deduction_method' => $deductionMethod,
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

    protected function entries(int $organizationId, Carbon $from, Carbon $to, string $status): Collection
    {
        return JournalEntry::query()
            ->organizationWide($organizationId)
            ->whereBetween('journal_date', [$from->startOfDay(), $to->endOfDay()])
            ->whereHas('latestStatus', fn ($q) => $status === 'All' ? $q->whereIn('name', ['Posted', 'For Posting']) : $q->where('name', $status))
            ->with(['lines.chartOfAccount', 'journable'])
            ->get();
    }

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

        return [
            'sales' => $revenue,
            'cost' => $cost,
            'other_income' => $otherIncome,
            'deductions' => $deductions,
        ];
    }

    protected function taxCredits(int $organizationId, Carbon $from, Carbon $to, string $status): array
    {
        $withheld = $this->creditableWithheldFromJeBackedDocuments($organizationId, $from, $to, $status);

        return [
            'this_year_withheld' => $withheld,
            'total_credits' => $withheld,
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
}
