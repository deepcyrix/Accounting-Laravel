<?php

namespace App\Support;

final class BankReconStatus
{
    public const UNRECONCILED = 'unreconciled';

    public const PARTIALLY_RECONCILED = 'partially_reconciled';

    public const FULLY_RECONCILED = 'fully_reconciled';

    /**
     * Normalize a user supplied reconciliation status into one of the
     * canonical values, or null when no filtering should be applied.
     */
    public static function normalize(mixed $status): ?string
    {
        $status = is_null($status) ? '' : trim((string) $status);
        $status = strtolower(str_replace([' ', '-'], '_', $status));

        return match ($status) {
            'unreconciled' => self::UNRECONCILED,
            'partially', 'partially_reconciled' => self::PARTIALLY_RECONCILED,
            'fully', 'fully_reconciled' => self::FULLY_RECONCILED,
            default => null,
        };
    }
}
