<?php

namespace App\Support\BackofficeChecklist;

use Illuminate\Database\Eloquent\Model;

/**
 * Other Inflow activity checklist data.
 */
class OtherInflowChecklist extends BackofficeChecklist
{
    private const FLOW = [
        ['label' => 'Drafted', 'pattern' => '/draft/', 'status' => 'Draft', 'description' => 'draft created'],
        ['label' => 'Active', 'pattern' => '/save as active/', 'status' => 'Active', 'description' => 'save as active'],
        ['label' => 'Received', 'pattern' => '/set as received/', 'status' => 'Received', 'description' => 'set as received'],
    ];

    private const OPTIONAL = [
        'Created' => 'created',
        'Set as completed' => 'set as completed',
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