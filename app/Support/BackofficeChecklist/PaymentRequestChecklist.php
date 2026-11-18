<?php

namespace App\Support\BackofficeChecklist;

use Illuminate\Database\Eloquent\Model;

/**
 * Payment Request activity checklist data.
 */
class PaymentRequestChecklist extends BackofficeChecklist
{
    private const FLOW = [
        ['label' => 'Drafted', 'pattern' => '/drafted/', 'status' => 'Draft', 'description' => 'drafted'],
        ['label' => 'Save for approval', 'pattern' => '/saved for approval/', 'status' => 'For Review', 'description' => 'saved for approval'],
        ['label' => 'Marked reviewed', 'pattern' => '/\breviewed\b/', 'status' => 'For Approval', 'requires_policy' => true, 'description' => 'marked reviewed'],
        ['label' => 'Marked approved', 'pattern' => '/\bapproved\b/', 'status' => 'Approved', 'description' => 'marked approved'],
        ['label' => 'Closed', 'pattern' => '/\bclosed\b/', 'status' => 'Closed', 'description' => 'closed'],
    ];

    private const OPTIONAL = [
        'Uploaded with bank/wire transfer document' => 'uploaded with bank/wire transfer document',
        'Uploaded with EWT document' => 'uploaded with ewt document',
        'Linked a cash advance' => 'linked a cash advance',
        'Attached document' => 'attached document',
        'Removed document' => 'removed document',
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