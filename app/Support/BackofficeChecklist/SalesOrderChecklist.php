<?php

namespace App\Support\BackofficeChecklist;

use Illuminate\Database\Eloquent\Model;

/**
 * Sales Order activity checklist data.
 */
class SalesOrderChecklist extends BackofficeChecklist
{
    private const FLOW = [
        ['label' => 'Drafted', 'pattern' => '/drafted/', 'status' => 'Draft', 'description' => 'drafted'],
        ['label' => 'Sent to client', 'pattern' => '/sent to client/', 'status' => 'Sent to client', 'description' => 'sent to client'],
        ['label' => 'Approved by client', 'pattern' => '/approved by client/', 'status' => 'Approved by client', 'description' => 'approved by client'],
        ['label' => 'With invoice', 'pattern' => '/marked with invoice/', 'status' => 'With invoice', 'description' => 'marked with invoice'],
        ['label' => 'Fulfilled', 'pattern' => '/marked as (fulfilled|served)/', 'status' => 'Fulfilled', 'description' => 'marked as fulfilled'],
    ];

    private const OPTIONAL = [
        'Uploaded with form file' => 'uploaded with form file',
        'Deleted' => 'deleted',
        'Restored' => 'restored',
        'Unlinked to related invoice' => 'unlinked to related invoice',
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