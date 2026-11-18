<?php

namespace App\Support\BackofficeChecklist;

use Illuminate\Database\Eloquent\Model;

/**
 * Voucher activity checklist data (cash, check, petty cash, telex, disbursement).
 */
class VoucherChecklist extends BackofficeChecklist
{
    private const FLOW = [
        ['label' => 'Drafted', 'pattern' => '/drafted/', 'status' => 'draft', 'description' => 'drafted'],
        ['label' => 'Review', 'pattern' => '/review/', 'status' => 'review', 'description' => 'review'],
        ['label' => 'Submitted', 'pattern' => '/submitted/', 'status' => 'submitted', 'description' => 'submitted'],
        ['label' => 'Uploaded', 'pattern' => '/uploaded/', 'status' => 'uploaded', 'description' => 'uploaded'],
        ['label' => 'Approved', 'pattern' => '/\bapproved\b/', 'status' => 'approved', 'description' => 'approved'],
    ];

    private const OPTIONAL = [
        'Set for review' => 'set for review',
        'Closed' => 'closed',
        'Used in generating Single 2307 form' => 'used in generating single 2307 form',
        'Deleted' => 'deleted',
        'Restored' => 'restored',
    ];

    public static function build(Model $entity, ?string $status = null): array
    {
        return parent::buildChecklist($entity, $status, self::FLOW, self::OPTIONAL);
    }

    public static function descriptions(array $extra = []): array
    {
        return parent::descriptionOptions(self::FLOW, self::OPTIONAL, $extra);
    }
}