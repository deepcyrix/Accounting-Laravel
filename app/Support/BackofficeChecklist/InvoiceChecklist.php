<?php

namespace App\Support\BackofficeChecklist;

use Illuminate\Database\Eloquent\Model;

/**
 * Invoice activity checklist data (sales, service, and progress-billing).
 */
class InvoiceChecklist extends BackofficeChecklist
{
    private const FLOW = [
        ['label' => 'Draft created', 'pattern' => '/draft/', 'status' => 'Draft', 'description' => 'draft created'],
        ['label' => 'Updated for review', 'pattern' => '/updated for review/', 'status' => 'For Review', 'description' => 'updated for review'],
        ['label' => 'Marked reviewed', 'pattern' => '/\breviewed\b/', 'status' => 'For Approval', 'requires_policy' => true, 'description' => 'marked reviewed'],
        ['label' => 'Marked approved', 'pattern' => '/\bapproved\b/', 'status' => 'Approved', 'description' => 'marked approved'],
        ['label' => 'Sent to client for review', 'pattern' => '/sent to client for review/', 'status' => 'Sent to client', 'description' => 'sent to client for review'],
    ];

    private const OPTIONAL = [
        'Uploaded with form file' => 'uploaded with form file',
        'Uploaded CWT 2307 Tax certificate file' => 'uploaded cwt 2307 tax certificate file',
        'Set to partially collected' => 'set to partially collected',
        'Set to fully collected' => 'set to fully collected',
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