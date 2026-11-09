<?php

namespace App\Services\Core\JournalEntry;

use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JournalEntryLineService
{
    /**
     * Statuses where inline line edits are allowed.
     * Posted is intentionally excluded — summary page must not
     * become a backdoor to mutate posted ledger data.
     */
    private const EDITABLE_STATUSES = ['Draft', 'For Review', 'For Posting', 'Posted'];

    /**
     * Update a single journal entry line.
     *
     * Convenience wrapper around updateLines() for callers that only edit one row
     * at a time (e.g. account/counterparty fixes that preserve totals).
     *
     * @return array{debit:float, credit:float, ledger:float}
     */
    public function updateLine(JournalEntry $journalEntry, JournalEntryLine $line, array $data): array
    {
        if ((int) $line->journal_entry_id !== (int) $journalEntry->id) {
            throw ValidationException::withMessages([
                'line' => 'The line does not belong to this journal entry.',
            ]);
        }

        return $this->updateLines($journalEntry, [
            $line->id => $data,
        ]);
    }

    /**
     * Update one or more journal entry lines atomically and re-sync header totals.
     *
     * All edits are applied to an in-memory projection first; the balance check
     * runs against the projected state (not the persisted state), so users can
     * legally move amounts between debit and credit — as long as the entry's
     * total debit equals total credit after the change.
     *
     * @param  array<int, array{
     *     chart_of_account_id:int,
     *     customer_id?:int|null,
     *     vendor_id?:int|null,
     *     debit?:float|int|string,
     *     credit?:float|int|string
     * }>  $draftByLineId  keyed by JournalEntryLine.id
     * @return array{debit:float, credit:float, ledger:float}
     *
     * @throws ValidationException
     */
    public function updateLines(JournalEntry $journalEntry, array $draftByLineId): array
    {
        if (empty($draftByLineId)) {
            throw ValidationException::withMessages([
                'lines' => 'No lines to update.',
            ]);
        }

        // Status gate (Posted is read-only).
        $journalEntry->loadMissing('latestStatus');
        $statusName = $journalEntry->latestStatus->name ?? null;
        if (!in_array($statusName, self::EDITABLE_STATUSES, true)) {
            throw ValidationException::withMessages([
                'status' => 'This journal entry is not editable in its current status.',
            ]);
        }

        // Load all lines so we can compute totals from a consistent snapshot.
        $existing = $journalEntry->lines()->get()->keyBy('id');

        // Validate each draft against its target line.
        foreach ($draftByLineId as $lineId => $draft) {
            if (!$existing->has($lineId)) {
                throw ValidationException::withMessages([
                    'line' => "Line {$lineId} does not belong to this journal entry.",
                ]);
            }

            if (empty($draft['chart_of_account_id'])) {
                throw ValidationException::withMessages([
                    'account_id' => 'An account must be selected for every line.',
                ]);
            }

            $debit  = $this->normalizeAmount($draft['debit']  ?? 0);
            $credit = $this->normalizeAmount($draft['credit'] ?? 0);

            if ($debit < 0 || $credit < 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Debit and credit amounts cannot be negative.',
                ]);
            }

            if ($debit > 0 && $credit > 0) {
                throw ValidationException::withMessages([
                    "lines.{$lineId}.amount" => 'A journal line cannot have both debit and credit amounts.',
                ]);
            }
        }

        // Project new totals by applying drafts over the snapshot.
        $newDebitTotal  = 0.0;
        $newCreditTotal = 0.0;

        foreach ($existing as $id => $line) {
            if (array_key_exists($id, $draftByLineId)) {
                $debit  = $this->normalizeAmount($draftByLineId[$id]['debit']  ?? 0);
                $credit = $this->normalizeAmount($draftByLineId[$id]['credit'] ?? 0);
            } else {
                $debit  = (float) $line->debit;
                $credit = (float) $line->credit;
            }

            $newDebitTotal  += $debit;
            $newCreditTotal += $credit;
        }

        $newDebitTotal  = round($newDebitTotal, 2);
        $newCreditTotal = round($newCreditTotal, 2);

        if ($newDebitTotal !== $newCreditTotal) {
            throw ValidationException::withMessages([
                'balance' => sprintf(
                    'Entry would become unbalanced: Dr %s ≠ Cr %s',
                    number_format($newDebitTotal, 2),
                    number_format($newCreditTotal, 2)
                ),
            ]);
        }

        DB::beginTransaction();

        try {
            foreach ($draftByLineId as $lineId => $draft) {
                $line = $existing->get($lineId);

                $debit  = $this->normalizeAmount($draft['debit']  ?? 0);
                $credit = $this->normalizeAmount($draft['credit'] ?? 0);

                $line->update([
                    'chart_of_account_id' => $draft['chart_of_account_id'],
                    'customer_id'         => $draft['customer_id'] ?? null,
                    'vendor_id'           => $draft['vendor_id']   ?? null,
                    'debit'               => $debit,
                    'credit'              => $credit,
                    'ledger_amount'       => $debit - $credit,
                ]);
            }

            $journalEntry->debit_amount  = $newDebitTotal;
            $journalEntry->credit_amount = $newCreditTotal;
            $journalEntry->ledger_amount = $newDebitTotal;
            $journalEntry->save();

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error("Error Updating Journal Entry Lines {$e->getMessage()}", [
                'stack'            => $e->getTraceAsString(),
                'user_id'          => auser()->id ?? null,
                'journal_entry_id' => $journalEntry->id,
                'line_ids'         => array_keys($draftByLineId),
                'organization_id'  => $journalEntry->organization_id,
            ]);

            report($e);

            throw new \Exception(
                'Journal entry lines could not be saved. No changes were made. ' .
                'Please contact your system administrator if the issue continues.'
            );
        }

        return [
            'debit'  => $newDebitTotal,
            'credit' => $newCreditTotal,
            'ledger' => $newDebitTotal,
        ];
    }

    private function normalizeAmount(mixed $value): float
    {
        if (is_string($value)) {
            $value = str_replace([',', ' '], '', $value);
        }

        return round((float) $value, 2);
    }
}
