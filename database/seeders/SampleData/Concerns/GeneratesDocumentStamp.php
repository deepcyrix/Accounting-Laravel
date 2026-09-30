<?php

namespace Database\Seeders\SampleData\Concerns;

use App\Models\Core\Settings\PdfDocumentSetting;
use App\Models\DefaultSignatory;
use App\Models\UserPosition;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

trait GeneratesDocumentStamp
{
    protected function ensurePdfDocumentSettings(int $organizationId, string $documentType, ?Carbon $at = null): void
    {
        $at ??= $this->rangeStart();
        $setting = PdfDocumentSetting::firstOrCreate(
            [
                'organization_id' => $organizationId,
                'document_type' => $documentType,
            ],
            [
                'show_document_stamp' => true,
                'show_prepared_by' => true,
                'show_reviewed_by' => true,
                'show_approved_by' => true,
                'show_received_by' => true,
                'show_manual_approver' => false,
                'creator_id' => $this->config->creatorId,
            ]
        );
        $this->backdateModel($setting, $at);
    }

    protected function attachSignatories(Model $doc, string $documentType, int $organizationId): void
    {
        if (! $this->config->withStamps || ! method_exists($doc, 'signatories')) {
            return;
        }

        $at = $doc->created_at instanceof Carbon ? $doc->created_at : $this->rangeStart();
        $defaults = DefaultSignatory::where('organization_id', $organizationId)
            ->typeWide($documentType)
            ->get();

        if ($defaults->isNotEmpty()) {
            foreach ($defaults as $i => $default) {
                $level = $default->level ?? ($i + 1);
                $signatory = $doc->signatories()->firstOrCreate(
                    ['level' => $level],
                    [
                        'title' => $default->title,
                        'name' => $default->name,
                        'position' => $default->position,
                    ]
                );
                $this->backdateModel($signatory, $at);
            }

            return;
        }

        $creator = auth()->user();
        $creatorPosition = $creator
            ? UserPosition::where('user_id', $creator->id)
                ->where('organization_id', $organizationId)
                ->value('position')
            : null;

        $preparer = $doc->signatories()->firstOrCreate(
            ['level' => 1],
            [
                'title' => 'Prepared by',
                'name' => $creator ? trim("{$creator->first_name} {$creator->last_name}") : 'Sample Preparer',
                'position' => $creatorPosition ?? 'Staff',
            ]
        );
        $this->backdateModel($preparer, $at);

        $approver = $doc->signatories()->firstOrCreate(
            ['level' => 2],
            [
                'title' => 'Approved by',
                'name' => 'Sample Approver',
                'position' => 'Approver',
            ]
        );
        $this->backdateModel($approver, $at);
    }
}
