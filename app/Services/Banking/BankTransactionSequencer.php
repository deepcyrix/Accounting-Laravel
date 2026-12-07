<?php

namespace App\Services\Banking;

use InvalidArgumentException;
use OverflowException;

class BankTransactionSequencer
{
    private const MAX_BALANCE_MINOR_UNITS = 99999999999999999;

    /**
     * Return transaction IDs in balance progression order, or null if the order is ambiguous.
     */
    public function order(array $transactions, mixed $startingBalance = null): ?array
    {
        if (count($transactions) <= 1) {
            return array_column($transactions, 'id');
        }

        $entries = [];
        foreach ($transactions as $transaction) {
            $balance = $this->toMinorUnits($transaction['balance'] ?? null);
            $deposit = $this->toMinorUnits($transaction['deposit'] ?? null);
            $withdrawal = $this->toMinorUnits($transaction['withdrawal'] ?? null);

            if ($balance === null || $deposit === null || $withdrawal === null) {
                return null;
            }

            $entries[] = [
                'id' => $transaction['id'],
                'start_balance' => $balance - $deposit + $withdrawal,
                'end_balance' => $balance,
            ];
        }

        if ($startingBalance !== null) {
            $startingBalance = $this->toMinorUnits($startingBalance);
            if ($startingBalance === null) {
                return null;
            }

            $orders = [];
            $this->findOrders($entries, $startingBalance, [], [], $orders);

            return count($orders) === 1 ? $orders[0] : null;
        }

        $startIndexes = [];
        foreach ($entries as $index => $entry) {
            $hasPredecessor = false;
            foreach ($entries as $otherIndex => $otherEntry) {
                if ($index !== $otherIndex && $otherEntry['end_balance'] === $entry['start_balance']) {
                    $hasPredecessor = true;
                    break;
                }
            }

            if (! $hasPredecessor) {
                $startIndexes[] = $index;
            }
        }

        if (count($startIndexes) !== 1) {
            return null;
        }

        $orderedIds = [];
        $visited = [];
        $currentIndex = $startIndexes[0];

        while (true) {
            $visited[$currentIndex] = true;
            $orderedIds[] = $entries[$currentIndex]['id'];

            $nextIndexes = [];
            foreach ($entries as $index => $entry) {
                if (! isset($visited[$index]) && $entry['start_balance'] === $entries[$currentIndex]['end_balance']) {
                    $nextIndexes[] = $index;
                }
            }

            if (count($nextIndexes) > 1) {
                return null;
            }

            if ($nextIndexes === []) {
                break;
            }

            $currentIndex = $nextIndexes[0];
        }

        return count($orderedIds) === count($entries) ? $orderedIds : null;
    }

    /**
     * Recalculate running balances and levels for transactions ordered by date, level, then ID.
     */
    public function recalculate(array $transactions, mixed $startingBalance = null): array
    {
        $startingBalance = $this->toMinorUnits($startingBalance ?? 0);
        if ($startingBalance === null) {
            throw new InvalidArgumentException('The starting balance must have no more than two decimal places.');
        }

        usort($transactions, function (array $left, array $right): int {
            return strcmp((string) $left['date'], (string) $right['date'])
                ?: ((int) $left['level'] <=> (int) $right['level'])
                ?: ((int) $left['id'] <=> (int) $right['id']);
        });

        $updates = [];
        $runningBalance = $startingBalance;
        $currentDate = null;
        $level = 0;

        foreach ($transactions as $transaction) {
            $date = (string) $transaction['date'];
            if ($date !== $currentDate) {
                $currentDate = $date;
                $level = 0;
            }
            $level++;

            if (($transaction['recon_status'] ?? null) === 'reconciled') {
                $balance = $this->toMinorUnits($transaction['balance'] ?? null);
                if ($balance === null) {
                    throw new InvalidArgumentException('A reconciled transaction must have a valid balance.');
                }

                $runningBalance = $balance;
            } else {
                $deposit = $this->toMinorUnits($transaction['deposit'] ?? null);
                $withdrawal = $this->toMinorUnits($transaction['withdrawal'] ?? null);
                if ($deposit === null || $withdrawal === null) {
                    throw new InvalidArgumentException('Transaction amounts must have no more than two decimal places.');
                }

                $runningBalance += $deposit - $withdrawal;
                if ($runningBalance > self::MAX_BALANCE_MINOR_UNITS || $runningBalance < -self::MAX_BALANCE_MINOR_UNITS) {
                    throw new OverflowException('The calculated balance exceeds the bank transaction balance limit.');
                }
            }

            $updates[] = [
                'id' => $transaction['id'],
                'level' => $level,
                'balance' => $this->fromMinorUnits($runningBalance),
            ];
        }

        return $updates;
    }

    /**
     * Recalculate balances for transactions following a corrected balance without changing their levels.
     */
    public function recalculateBalances(array $transactions, mixed $startingBalance): array
    {
        $startingBalance = $this->toMinorUnits($startingBalance);
        if ($startingBalance === null) {
            throw new InvalidArgumentException('The starting balance must have no more than two decimal places.');
        }

        usort($transactions, function (array $left, array $right): int {
            return strcmp((string) $left['date'], (string) $right['date'])
                ?: ((int) $left['level'] <=> (int) $right['level'])
                ?: ((int) $left['id'] <=> (int) $right['id']);
        });

        $updates = [];
        $runningBalance = $startingBalance;

        foreach ($transactions as $transaction) {
            if (($transaction['recon_status'] ?? null) === 'reconciled') {
                $balance = $this->toMinorUnits($transaction['balance'] ?? null);
                if ($balance === null) {
                    throw new InvalidArgumentException('A reconciled transaction must have a valid balance.');
                }

                $runningBalance = $balance;
            } else {
                $deposit = $this->toMinorUnits($transaction['deposit'] ?? null);
                $withdrawal = $this->toMinorUnits($transaction['withdrawal'] ?? null);
                if ($deposit === null || $withdrawal === null) {
                    throw new InvalidArgumentException('Transaction amounts must have no more than two decimal places.');
                }

                $runningBalance += $deposit - $withdrawal;
                if ($runningBalance > self::MAX_BALANCE_MINOR_UNITS || $runningBalance < -self::MAX_BALANCE_MINOR_UNITS) {
                    throw new OverflowException('The calculated balance exceeds the bank transaction balance limit.');
                }
            }

            $updates[] = [
                'id' => $transaction['id'],
                'balance' => $this->fromMinorUnits($runningBalance),
            ];
        }

        return $updates;
    }

    private function findOrders(array $entries, int $currentBalance, array $visited, array $path, array &$orders): void
    {
        if (count($orders) > 1) {
            return;
        }

        if (count($path) === count($entries)) {
            $orders[] = array_map(fn ($index) => $entries[$index]['id'], $path);

            return;
        }

        foreach ($entries as $index => $entry) {
            if (isset($visited[$index]) || $entry['start_balance'] !== $currentBalance) {
                continue;
            }

            $nextVisited = $visited;
            $nextVisited[$index] = true;
            $nextPath = $path;
            $nextPath[] = $index;

            $this->findOrders($entries, $entry['end_balance'], $nextVisited, $nextPath, $orders);
            if (count($orders) > 1) {
                return;
            }
        }
    }

    private function toMinorUnits(mixed $amount): ?int
    {
        $amount = trim((string) ($amount ?? '0'));

        if (! preg_match('/^([+-]?)(\d+)(?:\.(\d{0,2}))?$/', $amount, $matches)) {
            return null;
        }

        $whole = (int) $matches[2];
        $fraction = (int) str_pad($matches[3] ?? '', 2, '0');
        $minorUnits = ($whole * 100) + $fraction;

        return ($matches[1] ?? '') === '-' ? -$minorUnits : $minorUnits;
    }

    private function fromMinorUnits(int $amount): string
    {
        $absoluteAmount = abs($amount);
        $formatted = intdiv($absoluteAmount, 100).'.'.str_pad((string) ($absoluteAmount % 100), 2, '0', STR_PAD_LEFT);

        return $amount < 0 ? '-'.$formatted : $formatted;
    }
}
