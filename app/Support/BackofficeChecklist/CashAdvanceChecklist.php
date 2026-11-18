<?php

namespace App\Support\BackofficeChecklist;

use Illuminate\Database\Eloquent\Model;

/**
 * Cash Advance / Project Cash Advance activity checklist data.
 */
class CashAdvanceChecklist extends BackofficeChecklist
{
    private const FLOW = [
        ['label' => 'Draft', 'pattern' => '/\bdrafted\b/', 'status' => 'draft', 'description' => 'drafted'],
        ['label' => 'For Review', 'pattern' => '/\breviewed\b/', 'status' => 'review', 'requires_policy' => true, 'description' => 'reviewed'],
        ['label' => 'For Approval', 'pattern' => '/\bsubmitted\b|\bsaved for printing\b/', 'status' => 'submitted', 'description' => 'submitted'],
        ['label' => 'Pending Liquidation', 'pattern' => '/\buploaded\b/', 'status' => 'uploaded', 'description' => 'uploaded'],
        ['label' => 'Post Liquidation', 'pattern' => '/\bpost[- ]?liquidat/', 'status' => 'post-liquidated', 'description' => 'post-liquidated'],
        ['label' => 'Liquidated', 'pattern' => '/\battached with liquidations\b|\bliquidated\b/', 'status' => 'liquidated', 'description' => 'attached with liquidations'],
        ['label' => 'Closed', 'pattern' => '/\blocked and closed for modification\b/', 'status' => 'approved', 'description' => 'locked and closed for modification'],
    ];

    private const OPTIONAL = [
        'Drafted without breakdown' => 'drafted without breakdown',
        'Saved for printing' => 'saved for printing',
        'Saved for printing without breakdown' => 'saved for printing without breakdown',
        'Linked with payment request' => 'linked with payment request',
        'Updated with cash return/reimbursement' => 'updated with cash return/reimbursement',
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
