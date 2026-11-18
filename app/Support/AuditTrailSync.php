<?php

namespace App\Support;

use App\Models\Activity;
use App\Models\Approvable;
use App\Models\Core\Assignee;
use App\Models\Core\Review;
use App\Models\StatusFlag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Shared audit-trail persistence for backoffice modules.
 *
 * Every backoffice document exposes the same tables shape
 * (assignees, reviews, approvers, activities, status flags), so the
 * sync methods are model-agnostic: callers resolve their entity and
 * hand it in. Controllers keep resolving/redirecting; this class owns
 * the actual writes so each module doesn't duplicate them.
 */
class AuditTrailSync
{
    /**
     * Names of users assigned as both reviewer and approver, if any.
     * Returns the error message to show the user, or null when clean.
     */
    public static function assigneeConflictMessage(Model $entity, Request $request): ?string
    {
        $reviewerUserIds = array_filter($request->input('reviewer', []));
        $approverUserIds = array_filter($request->input('approver', []));

        if ($conflicts = array_intersect($reviewerUserIds, $approverUserIds)) {
            $names = $entity->organization->users
                ->whereIn('id', $conflicts)
                ->pluck('full_name')
                ->implode(', ');

            return "The same user cannot be assigned as both Reviewer and Approver: {$names}.";
        }

        return null;
    }

    public static function syncStatus(Model $entity, string $status): void
    {
        $statusFlag = new StatusFlag([
            'name' => $status,
            'remarks' => '',
            'creator_id' => auser()->id,
        ]);
        $entity->statusFlags()->save($statusFlag);
    }

    public static function syncAssignees(Model $entity, Request $request): void
    {
        // Hidden through document-audit-trail ($hideReviewTrail): the form
        // posts no review-trail inputs, so skip instead of wiping the
        // existing assignees when only status/activity are saved.
        if (! $request->has('review_trail_present') && ! $request->has('reviewer') && ! $request->has('approver')) {
            return;
        }

        $organization = $entity->organization ?? auser()->organization;

        foreach (['reviewer', 'approver'] as $type) {
            $userIds = $request->input("{$type}", []);
            $notifieds = $request->input("{$type}_notified_on", []);
            $assigneeIds = $request->input("{$type}_assignee_id", []);

            $keptAssigneeIds = [];

            foreach ($userIds as $i => $userId) {
                if (empty($userId)) {
                    continue;
                }

                $notifiedOn = $notifieds[$i] ?? null;
                $assigneeId = $assigneeIds[$i] ?? null;

                $assignee = $assigneeId
                    ? Assignee::where('id', $assigneeId)->where('assigneable_id', $entity->id)->first()
                    : null;

                if (! $assignee) {
                    $assignee = Assignee::where('assigneable_type', get_class($entity))
                        ->where('assigneable_id', $entity->id)
                        ->where('assignee_id', $userId)
                        ->where('type', $type)
                        ->first();
                }

                if ($assignee) {
                    $assignee->assignee_id = $userId;
                    $assignee->assigned_date = $notifiedOn ? date('Y-m-d H:i:s', strtotime($notifiedOn)) : $assignee->assigned_date;
                    $assignee->save();
                } else {
                    $assignee = new Assignee;
                    $assignee->organization_id = $entity->organization_id ?? $organization->id;
                    $assignee->assignee_id = $userId;
                    $assignee->creator_id = auser()->id;
                    $assignee->assigned_date = $notifiedOn ? date('Y-m-d H:i:s', strtotime($notifiedOn)) : now();
                    $assignee->type = $type;
                    $entity->assignees()->save($assignee);
                }

                $keptAssigneeIds[] = $assignee->id;
            }

            $entity->assignees()
                ->where('type', $type)
                ->whereNotIn('id', $keptAssigneeIds)
                ->get()
                ->each(function ($assignee) {
                    if (! $assignee->latestReview) {
                        $assignee->delete();
                    }
                });
        }
    }

    public static function syncReviews(Model $entity, Request $request): void
    {
        // Hidden through document-audit-trail ($hideReviewTrail): the form
        // posts no review-trail inputs, so skip instead of wiping existing
        // reviews when only status/activity are saved.
        if (! $request->has('review_trail_present') && ! $request->has('history_reviewer')) {
            return;
        }

        $organization = $entity->organization ?? auser()->organization;

        $historyIds = $request->input('history_id', []);
        $historyReviewers = $request->input('history_reviewer', []);
        $historyReviewed = $request->input('history_reviewed_on', []);
        $historyDecisions = $request->input('history_decision', []);
        $historyNotes = $request->input('history_description', []);

        $keptReviewIds = [];

        foreach ($historyReviewers as $i => $reviewerId) {
            if (empty($reviewerId)) {
                continue;
            }

            $reviewId = $historyIds[$i] ?? null;
            $review = $reviewId
                ? Review::where('id', $reviewId)->where('reviewable_id', $entity->id)->first()
                : null;

            if (! $review) {
                $review = new Review;
                $review->organization_id = $organization->id;
                $review->creator_id = $reviewerId;
                $review->reviewer_id = $reviewerId;
                $review->decision = $historyDecisions[$i] ?? 'comment';
                $entity->reviews()->save($review);
            }

            $review->reviewer_id = $reviewerId;
            $review->decision = $historyDecisions[$i] ?? $review->decision;
            $review->description = $historyNotes[$i] ?? null;
            $review->reviewed_at = ! empty($historyReviewed[$i]) ? date('Y-m-d H:i:s', strtotime($historyReviewed[$i])) : $review->reviewed_at;
            $review->save();

            $keptReviewIds[] = $review->id;
        }

        $entity->reviews()->whereNotIn('id', $keptReviewIds)->delete();
    }

    public static function syncSignatories(Model $entity, Request $request): void
    {
        // Hidden through document-audit-trail ($hideSignatoryTrail): the form
        // posts no signatory inputs, so skip instead of wiping signatories.
        if (! $request->has('signatory_user_id')) {
            return;
        }

        $organization = $entity->organization ?? auser()->organization;

        $ids = $request->input('signatory_id', []);
        $types = $request->input('signatory_type', []);
        $users = $request->input('signatory_user_id', []);
        $dates = $request->input('signatory_date_approved', []);

        $keptIds = [];

        foreach ($users as $i => $userId) {
            if (empty($userId)) {
                continue;
            }

            $signatoryId = $ids[$i] ?? null;

            $approvable = $signatoryId
                ? $entity->approvers()->where('id', $signatoryId)->first()
                : null;

            if (! $approvable) {
                $approvable = new Approvable;
                $approvable->organization_id = $organization->id;
            }

            $approvable->type = $types[$i] ?? $approvable->type;
            $approvable->creator_id = $userId;
            $approvable->date_approved = ! empty($dates[$i])
                ? date('Y-m-d H:i:s', strtotime($dates[$i]))
                : ($approvable->date_approved ?? now());

            $entity->approvers()->save($approvable);

            $keptIds[] = $approvable->id;
        }

        $entity->approvers()->whereNotIn('id', $keptIds)->delete();
    }

    public static function syncActivities(Model $entity, Request $request): void
    {
        $orgUserIds = $entity->organization->users->pluck('id')->map(fn ($id) => (int) $id)->all();

        $ids = $request->input('activity_id', []);
        $createdAts = $request->input('activity_created_at', []);
        $causerIds = $request->input('activity_causer_id', []);
        $descriptions = $request->input('activity_description', []);

        $keptIds = [];

        foreach ($descriptions as $i => $description) {
            $activityId = $ids[$i] ?? null;
            $createdAt = $createdAts[$i] ?? null;
            $causerId = $causerIds[$i] ?? null;

            if ($causerId !== null && ! in_array((int) $causerId, $orgUserIds, true)) {
                $causerId = null;
            }

            if ($activityId) {
                $activity = Activity::where('subject_type', get_class($entity))
                    ->where('subject_id', $entity->id)
                    ->where('id', $activityId)
                    ->first();

                if (! $activity) {
                    continue;
                }

                if ($createdAt) {
                    $activity->created_at = date('Y-m-d H:i:s', strtotime($createdAt));
                }
                if ($causerId) {
                    $activity->causer_type = User::class;
                    $activity->causer_id = $causerId;
                }
                $activity->description = $description ?? $activity->description;
                $activity->log_name ??= $entity->getTable();
                $activity->properties = self::defaultActivityProperties($entity, $activity);
                if (self::isApprovalActivity($activity->description)) {
                    $activity->properties = self::withApprovalId(
                        $entity,
                        $activity,
                        $causerId ?: $activity->causer_id ?: auser()->id
                    );
                }
                $activity->save();

                $keptIds[] = $activity->id;

                continue;
            }

            if (trim((string) $description) === '') {
                continue;
            }

            $activity = new Activity;
            $activity->subject_type = get_class($entity);
            $activity->subject_id = $entity->id;
            $activity->causer_type = User::class;
            $activity->causer_id = $causerId ?: auser()->id;
            $activity->description = $description;
            $activity->log_name = $entity->getTable();
            $activity->properties = self::defaultActivityProperties($entity);
            $activity->created_at = $createdAt
                ? date('Y-m-d H:i:s', strtotime($createdAt))
                : now();
            if (self::isApprovalActivity($description)) {
                $activity->properties = self::withApprovalId(
                    $entity,
                    $activity,
                    $causerId ?: auser()->id
                );
            }
            $activity->save();

            $keptIds[] = $activity->id;
        }

        Activity::where('subject_type', get_class($entity))
            ->where('subject_id', $entity->id)
            ->whereNotIn('id', $keptIds)
            ->delete();
    }

    private static function activityGroup(string $table): string
    {
        $groups = [
            'inflows' => ['sales_orders', 'invoices', 'acknowledgement_receipts', 'other_inflows'],
            'outflows' => ['cash_advances', 'project_cash_advances', 'payment_requests', 'cash_vouchers', 'petty_cash_vouchers', 'check_vouchers', 'telex_vouchers', 'budget_allocations'],
            'funds' => ['custodians', 'fund_accounts', 'fund_balances', 'fund_transactions'],
            'banks' => ['bank_accounts', 'bank_balances', 'bank_statements', 'bank_transactions'],
            'databases' => ['projects', 'vendors', 'customers'],
        ];

        foreach ($groups as $group => $tables) {
            if (in_array($table, $tables, true)) {
                return $group;
            }
        }

        return 'others';
    }

    private static function defaultActivityProperties(Model $entity, ?Activity $activity = null): Collection
    {
        $properties = $activity?->properties instanceof Collection
            ? $activity->properties
            : collect($activity?->properties ?? []);

        $organizationId = $entity->organization_id ?? auser()?->active_organization_id;
        $group = self::activityGroup($entity->getTable());

        if (! $properties->has('organization_id')) {
            $properties->put('organization_id', $organizationId);
        }

        if (! $properties->has('group')) {
            $properties->put('group', $group);
        }

        if (! $properties->has('approval_id')) {
            $properties->put('approval_id', null);
        }

        return $properties;
    }

    private static function isApprovalActivity(?string $description): bool
    {
        $normalized = strtolower(trim(preg_replace('/\s+/', ' ', $description ?? '')));

        return (bool) preg_match('/\bapproved\b/', $normalized);
    }

    private static function withApprovalId(Model $entity, Activity $activity, ?int $actorId): Collection
    {
        $properties = $activity->properties instanceof Collection
            ? $activity->properties
            : collect($activity->properties ?? []);

        $creatorId = $actorId ?: auser()->id;
        $creator = User::find($creatorId);
        $position = $creator?->userPosition?->select('position')
            ->where('organization_id', $entity->organization_id)
            ->first()?->position;

        $date = $activity->created_at ? Carbon::parse($activity->created_at) : now();
        $existingApprovalId = $properties->get('approval_id');

        if ($existingApprovalId) {
            $approver = $entity->approvers()
                ->where('type', 'approver')
                ->where('code', $existingApprovalId)
                ->first();

            if ($approver) {
                $changed = false;

                if ((int) $approver->creator_id !== (int) $creatorId) {
                    $approver->creator_id = $creatorId;
                    $changed = true;
                }

                $existingDate = $approver->date_approved ? Carbon::parse($approver->date_approved) : null;

                if ($existingDate?->format('Y-m-d H:i:s') !== $date->format('Y-m-d H:i:s')) {
                    $approver->date_approved = $date;
                    $changed = true;
                }

                if ($changed) {
                    $approver->organization_id = $entity->organization_id;
                    $approver->position = $position;
                    $approver->code = Approvable::generateCode($approver);
                    $approver->save();

                    return $properties->merge([
                        'organization_id' => $entity->organization_id,
                        'approval_id' => $approver->code,
                    ]);
                }

                return $properties;
            }
        }

        $approver = $entity->approvers()->create([
            'organization_id' => $entity->organization_id,
            'creator_id' => $creatorId,
            'date_approved' => $date,
            'position' => $position,
            'type' => 'approver',
        ]);

        return $properties->merge([
            'organization_id' => $entity->organization_id,
            'approval_id' => $approver->code,
        ]);
    }
}
