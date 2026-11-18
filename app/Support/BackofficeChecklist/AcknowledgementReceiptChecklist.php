<?php

namespace App\Support\BackofficeChecklist;

use Illuminate\Database\Eloquent\Model;

/**
 * Acknowledgement Receipt activity checklist data.
 */
class AcknowledgementReceiptChecklist extends BackofficeChecklist
{
    private const FLOW = [
        ['label' => 'Drafted', 'pattern' => '/draft/', 'status' => 'Draft', 'description' => 'drafted'],
        ['label' => 'Pending', 'pattern' => '/pending/', 'status' => 'Pending', 'description' => 'pending'],
        ['label' => 'Received', 'pattern' => '/received/', 'status' => 'Received', 'description' => 'received'],
    ];

    private const OPTIONAL = [
        'Updated' => 'updated',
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