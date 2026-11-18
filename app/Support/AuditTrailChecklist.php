<?php

namespace App\Support;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class AuditTrailChecklist
{
    private const STATUS_RANKS = [
        'draft' => 1,
        'for review' => 2,
        'for approval' => 3,
        'approved' => 4,
        'closed' => 5,
        'sent to client' => 5,
    ];

    private const PR_SAVE_PATTERN = '/(^|\\W)(saved|save) for approval(\\W|$)/';

    private const INVOICE_SAVE_PATTERN = '/(^|\\W)(saved|save|updated|created) for (review|approval)(\\W|$)/';

    private const CLOSED_PATTERN = '/\\bclosed\\b/';

    private const SENT_TO_CLIENT_PATTERN = '/\\bsent to client for review\\b/';

    public static function for(Model $entity): array
    {
        $status = $entity->currentStatus()?->name ?? 'Draft';
        $rank = self::STATUS_RANKS[self::normalize($status)] ?? self::STATUS_RANKS['draft'];
        $policyEnabled = method_exists($entity, 'isApprovalPolicyEnabled')
            ? $entity->isApprovalPolicyEnabled()
            : true;
        $isInvoice = $entity->getTable() === 'invoices';

        $activities = self::activityDescriptions($entity);

        return [
            'status' => $status,
            'review' => self::reviewItems($entity, $rank, $policyEnabled),
            'activity' => self::activityItems($activities, $rank, $policyEnabled, $isInvoice),
            'signatory' => self::signatoryItems($entity, $rank, $policyEnabled),
        ];
    }

    private static function activityDescriptions(Model $entity): Collection
    {
        return Activity::where('subject_type', get_class($entity))
            ->where('subject_id', $entity->id)
            ->pluck('description')
            ->filter()
            ->map(fn ($description) => self::normalize($description))
            ->values();
    }

    private static function reviewItems(Model $entity, int $rank, bool $policyEnabled): array
    {
        // Checklists are rendered in full with min_rank thresholds and react
        // client-side to the selected status; only the approval policy filters
        // here (it changes which items exist, not when they appear).
        if (! $policyEnabled) {
            return [
                self::item('Approved decision by approver', $entity->reviews()->where('decision', 'approved')->exists(), self::STATUS_RANKS['approved']),
            ];
        }

        return [
            self::item('Reviewer assigned', $entity->assignees()->where('type', 'reviewer')->exists(), self::STATUS_RANKS['for review']),
            self::item('Approver assigned', $entity->assignees()->where('type', 'approver')->exists(), self::STATUS_RANKS['for review']),
            self::item('Reviewed decision by reviewer', $entity->reviews()->where('decision', 'reviewed')->exists(), self::STATUS_RANKS['for approval']),
            self::item('Approved decision by approver', $entity->reviews()->where('decision', 'approved')->exists(), self::STATUS_RANKS['approved']),
        ];
    }

    private static function activityItems(Collection $activities, int $rank, bool $policyEnabled, bool $isInvoice): array
    {
        $items = [];

        // Drafted - matches 'draft created' (invoice) or 'drafted' (pr)
        $items[] = self::item(
            $isInvoice ? 'draft created' : 'Drafted',
            self::matches($activities, $isInvoice ? '/draft created/' : '/drafted/')
        );

        // Save for approval - matches invoice-specific patterns or PR pattern
        if ($rank >= $isInvoice ? 2 : self::STATUS_RANKS['for review']) {
            $items[] = self::item(
                $isInvoice ? 'updated for review' : 'Save for approval',
                self::matches($activities, $isInvoice ? '/updated for review/' : '/saved for approval/')
            );
        }

        // Marked reviewed - appears when policy is enabled and rank >= for approval
        if ($policyEnabled && $rank >= ($isInvoice ? 3 : self::STATUS_RANKS['for approval'])) {
            $items[] = self::item(
                $isInvoice ? 'marked reviewed' : 'Marked reviewed',
                self::matches($activities, '/\breviewed\b/')
            );
        }

        // Marked approved - appears when rank >= approved
        if ($rank >= ($isInvoice ? 4 : self::STATUS_RANKS['approved'])) {
            $items[] = self::item(
                $isInvoice ? 'marked approved' : 'Marked approved',
                self::matches($activities, '/\bapproved\b/')
            );
        }

        // Closed / Sent to client - appears at the final rank
        if ($rank >= ($isInvoice ? 5 : self::STATUS_RANKS['closed'])) {
            $items[] = $isInvoice
                ? self::item('sent to client for review', self::matches($activities, '/\bsent to client for review\b/'))
                : self::item('Closed', self::matches($activities, '/\\bclosed\\b/'));
        }

        return $items;
    }

    private static function signatoryItems(Model $entity, int $rank, bool $policyEnabled): array
    {
        // Rendered in full with min_rank thresholds; gated client-side by the
        // selected status (only the approval policy filters "Reviewed by" here).
        $items = [
            self::item('Prepared by', $entity->approvers()->where('type', 'preparer')->exists(), self::STATUS_RANKS['draft']),
        ];

        if ($policyEnabled) {
            $items[] = self::item('Reviewed by', $entity->approvers()->where('type', 'reviewer')->exists(), self::STATUS_RANKS['for approval']);
        }

        $items[] = self::item('Approved by', $entity->approvers()->where('type', 'approver')->exists(), self::STATUS_RANKS['approved']);

        return $items;
    }

    private static function item(string $label, bool $checked, ?int $minRank = null): array
    {
        $item = [
            'label' => $label,
            'checked' => $checked,
        ];

        if ($minRank !== null) {
            $item['min_rank'] = $minRank;
        }

        return $item;
    }

    private static function matches(Collection $activities, string $pattern): bool
    {
        return $activities->contains(fn ($description) => (bool) preg_match($pattern, $description));
    }

    private static function normalize(?string $value): string
    {
        return strtolower(trim(preg_replace('/\s+/', ' ', $value ?? '')));
    }
}
