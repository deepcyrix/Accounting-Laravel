<?php

namespace Database\Seeders\SampleData\Concerns;

use App\Models\User;
use App\Models\UserPosition;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection as BaseCollection;

trait GeneratesApprovals
{
    protected function orgActors(int $organizationId): BaseCollection
    {
        return User::query()
            ->whereExists(function ($query) use ($organizationId) {
                $query->selectRaw('1')
                    ->from('organization_user')
                    ->whereColumn('organization_user.user_id', 'users.id')
                    ->where('organization_user.organization_id', $organizationId);
            })
            ->get();
    }

    protected function resolvedActors(int $organizationId): array
    {
        return method_exists($this->config, 'actorsFor')
            ? $this->config->actorsFor($organizationId)
            : [];
    }

    protected function warn(string $message): void
    {
        if (is_object($this->command ?? null)) {
            $this->command->warn($message);
        }
    }

    protected function seedApprovalTrail(Model $doc, array $chain, int $organizationId): void
    {
        if (! $this->config->withApprovals) {
            return;
        }

        $this->backdatePreparerStamp($doc, $chain['dates'][0] ?? $this->randomDateTime());

        if (! method_exists($doc, 'assignees') || ! method_exists($doc, 'reviews')) {
            return;
        }

        $ladderKeys = array_map(fn ($s) => $s['key'], $chain['steps']);
        $hasReviewStep = count($ladderKeys) > 1 && $this->stepIndexInLadder($ladderKeys, ['For Review', 'review']) !== null;
        $hasApprovalStep = $this->stepIndexInLadder($ladderKeys, ['For Approval', 'submitted', 'Pending']) !== null
            || count($ladderKeys) >= 3;

        if (! $hasReviewStep && ! $hasApprovalStep) {
            return;
        }

        $actors = $this->resolvedActors($organizationId);
        $preparer = $actors['preparer'] ?? null;
        $reviewer = $actors['reviewer'] ?? null;
        $approver = $actors['approver'] ?? null;

        if (! $preparer || ! $reviewer || ! $approver) {
            $this->warn("SampleDataSeeder: organization {$organizationId} has no resolvable preparer, reviewer, and approver — approval trails are skipped.");

            return;
        }

        $fixedActorIds = [$reviewer->id, $approver->id];
        $doc->assignees()
            ->whereIn('type', ['reviewer', 'approver'])
            ->whereNotIn('assignee_id', $fixedActorIds)
            ->delete();
        $doc->reviews()->whereNotIn('reviewer_id', $fixedActorIds)->delete();
        $doc->reviews()->whereIn('reviewer_id', $fixedActorIds)->delete();
        $doc->approvers()
            ->whereIn('type', ['reviewer', 'approver'])
            ->whereNotIn('creator_id', $fixedActorIds)
            ->delete();
        $doc->approvers()
            ->where('type', 'preparer')
            ->whereNotIn('creator_id', [$preparer->id])
            ->delete();

        $approvers = collect([$approver]);

        $dates = $chain['dates'];
        $reviewDate = $dates[1] ?? $dates[0];
        $approveDate = $dates[min(2, count($dates) - 1)];

        if ($hasReviewStep && $reviewer) {
            [$reviewerAssignedAt, $reviewerReviewedAt] = $this->approvalTimestamps($reviewDate);
            $this->makeAssignee($doc, $reviewer, 'reviewer', $reviewerAssignedAt, $organizationId);

            $description = 'Sample data: reviewed';
            $review = $doc->reviews()->firstOrCreate(
                [
                    'reviewable_type' => $doc->getMorphClass(),
                    'reviewable_id' => $doc->getKey(),
                    'reviewer_id' => $reviewer->id,
                    'description' => $description,
                ],
                [
                    'organization_id' => $organizationId,
                    'creator_id' => $reviewer->id,
                    'decision' => 'reviewed',
                    'description' => $description,
                    'reviewed_at' => $reviewerReviewedAt,
                    'created_at' => $reviewerReviewedAt,
                    'updated_at' => $reviewerReviewedAt,
                ]
            );
            $this->backdateModel($review, $reviewerReviewedAt);

            $this->makeApprovable($doc, $reviewer, 'reviewer', $reviewerReviewedAt, $organizationId);
        }

        if ($hasApprovalStep) {
            foreach ($approvers as $approver) {
                if (! $approver) {
                    continue;
                }

                [$approverAssignedAt, $approverReviewedAt] = $this->approvalTimestamps($approveDate);
                $this->makeAssignee($doc, $approver, 'approver', $approverAssignedAt, $organizationId);

                $description = $chain['reachedApproved']
                    ? 'Sample data: approved'
                    : 'Sample data: pending approval';
                $review = $doc->reviews()->firstOrCreate(
                    [
                        'reviewable_type' => $doc->getMorphClass(),
                        'reviewable_id' => $doc->getKey(),
                        'reviewer_id' => $approver->id,
                        'description' => $description,
                    ],
                    [
                        'organization_id' => $organizationId,
                        'creator_id' => $approver->id,
                        'decision' => $chain['reachedApproved'] ? 'approved' : 'comment',
                        'description' => $description,
                        'reviewed_at' => $approverReviewedAt,
                        'created_at' => $approverReviewedAt,
                        'updated_at' => $approverReviewedAt,
                    ]
                );
                $this->backdateModel($review, $approverReviewedAt);

                if ($chain['reachedApproved']) {
                    $this->makeApprovable($doc, $approver, 'approver', $approverReviewedAt, $organizationId);
                }
            }
        }
    }

    protected function stepIndexInLadder(array $keys, array $candidates): ?int
    {
        foreach ($keys as $i => $key) {
            if (in_array($key, $candidates, true)) {
                return $i;
            }
        }

        return null;
    }

    protected function approverCount(Model $doc): int
    {
        $default = 2;

        if (method_exists($doc, 'approvalPolicy')) {
            $policy = $doc->approvalPolicy();
            if ($policy && $policy->max_assignable !== null) {
                return max(1, min(6, (int) $policy->max_assignable));
            }
        }

        return $default;
    }

    protected function approvalTimestamps(Carbon $at): array
    {
        $reviewedAt = $at->copy()->addMinute();

        if ($reviewedAt->greaterThan($this->rangeEnd())) {
            return [$at->copy()->subMinute(), $at->copy()];
        }

        return [$at->copy(), $reviewedAt];
    }

    protected function makeAssignee(Model $doc, User $user, string $type, Carbon $at, int $organizationId): void
    {
        $assignee = $doc->{'assignees'}()->firstOrCreate(
            [
                'assigneable_type' => $doc->getMorphClass(),
                'assigneable_id' => $doc->getKey(),
                'assignee_id' => $user->id,
                'type' => $type,
            ],
            [
                'organization_id' => $organizationId,
                'creator_id' => $this->config->creatorId,
                'assigned_date' => $at,
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($assignee, $at);
    }

    protected function makeApprovable(Model $doc, User $user, string $type, Carbon $at, int $organizationId): void
    {
        $position = UserPosition::where('user_id', $user->id)
            ->where('organization_id', $organizationId)
            ->value('position');

        $stamp = $doc->{'approvers'}()->firstOrCreate(
            [
                'approvable_type' => $doc->getMorphClass(),
                'approvable_id' => $doc->getKey(),
                'type' => $type,
                'creator_id' => $user->id,
            ],
            [
                'organization_id' => $organizationId,
                'date_approved' => $at,
                'position' => $position,
                'remarks' => 'Sample data',
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($stamp, $at);
    }

    protected function backdatePreparerStamp(Model $doc, Carbon $at): void
    {
        if (! method_exists($doc, 'approvers')) {
            return;
        }

        $stamp = $doc->approvers()->firstOrCreate(
            [
                'type' => 'preparer',
                'creator_id' => $this->config->creatorId,
            ],
            [
                'organization_id' => $doc->organization_id,
                'date_approved' => $at,
                'position' => null,
                'remarks' => 'Sample data',
                'created_at' => $at,
                'updated_at' => $at,
            ]
        );
        $this->backdateModel($stamp, $at);
    }
}
