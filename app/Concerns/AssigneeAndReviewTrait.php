<?php

namespace App\Concerns;

use App\Models\Core\Assignee;
use App\Models\Core\Review;
use App\Models\Core\Settings\ApprovalPolicy;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait AssigneeAndReviewTrait
{
    /**
     * Polymorphic relationship to Assignees.
     */
    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function assignees()
    {
        return $this->morphMany(Assignee::class, 'assigneable');
    }

    /**
     * Get the approval policy for this document
     * Requires the model to have 'document_type' and 'organization_id' attributes
     */
    public function approvalPolicy()
    {
        // Get the organization ID (from model or current user's organization)
        $organizationId = $this->organization_id ?? auser()->organization->id;

        // Get the document type from the model
        $documentType = $this->document_type;

        // If document type is not available, return null
        if (!$documentType) {
            return null;
        }

        return ApprovalPolicy::where('organization_id', $organizationId)
            ->where('document_type', $documentType)
            ->first();
    }

    /**
     * Check if the approval policy is enabled for this document
     * default value is true even if no policy yet is created
     */
    public function isApprovalPolicyEnabled(): bool
    {
        $policy = $this->approvalPolicy();

        // No policy yet but return default enabled
        if (!$policy) {
            return true;
        }

        return $policy && $policy->is_enabled == true;
    }

    /**
     * Get approval policy details (convenience method)
     */
    public function getApprovalPolicyStatus(): array
    {
        $policy = $this->approvalPolicy();

        if (!$policy) {
            return [
                'enabled' => false,
                'policy' => null,
                'message' => 'No approval policy configured for this document type.',
            ];
        }

        return [
            'enabled' => $policy->is_enabled,
            'policy' => $policy,
            'message' => $policy->is_enabled
                ? 'Approval policy is active.'
                : 'Approval policy is disabled.',
        ];
    }

    /**
     * Get approved reviewers (latest review per reviewer with 'reviewed' decision).
     */
    public function approvedReviewers()
    {
        return $this->reviews()
            ->where('decision', 'reviewed')
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('reviews')
                    ->where('reviewable_id', $this->id)
                    ->where('reviewable_type', get_class($this))
                    ->whereNot('decision', 'comment')
                    ->groupBy('reviewer_id');
            });
    }

    /**
     * Check if all assigned reviewers have accepted.
     */
    public function allApprovedReviewer(): bool
    {
        $totalAssigned = $this->assignees->where('type', 'reviewer')->count();

        $totalApproved = $this->approvedReviewers()
            ->whereIn(
                'reviewer_id',
                $this->assignees->where('type', 'reviewer')->pluck('assignee_id')
            )
            ->count();

        return $totalAssigned > 0 && $totalAssigned === $totalApproved;
    }

    /**
     * Get approved approvers (latest review per approver with 'approved' decision).
     */

    public function approvedApprovers()
    {
        return $this->reviews()
            ->where('decision', 'approved')
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('reviews')
                    ->groupBy('reviewer_id');
            });
    }

    /**
     * Check if a specific user is an assigned approver.
     */
    public function isAssignedApprover(User $user): bool
    {
        return $this->assignees()
            ->where('assignee_id', $user->id)
            ->where('type', 'approver')
            ->exists();
    }

    /**
     * Check if all assigned approvers have approved.
     */
    public function allApproversApproved(): bool
    {
        $totalAssigned = $this->assignees->where('type', 'approver')->count();

        $totalApproved = $this->approvedApprovers()
            ->whereIn(
                'reviewer_id',
                $this->assignees->where('type', 'approver')->pluck('assignee_id')
            )
            ->count();

        return $totalAssigned > 0 && $totalAssigned === $totalApproved;
    }

    /**
     * Scope: only records assigned to the given user (default: current user)
     */
    public function scopeAssignedToUser(Builder $query, $user = null, $assigneeType = 'approver'): Builder
    {
        $user ??= auser();

        return $query->whereHas('assignees', function ($q) use ($assigneeType, $user) {
            $q->where('assignee_id', $user->id)
                ->where('type', "{$assigneeType}");
        });
    }

    /**
     * Scope: only records where the given user has already reviewed/approved
     */
    public function scopeAlreadyActedByUser(Builder $query, $user = null, $actionType = 'approver'): Builder
    {
        $user ??= auser();

        // Determine the decision based on action type
        $decision = $actionType === 'reviewer' ? 'reviewed' : 'approved';

        return $query->whereHas('reviews', function ($q) use ($user, $decision) {
            $q->where('reviewer_id', $user->id)
                ->where('decision', $decision)
                ->whereIn('id', function ($subQuery) {
                    // Get the latest review per reviewer
                    $subQuery->selectRaw('MAX(id)')
                        ->from('reviews')
                        ->groupBy('reviewer_id');
                });
        });
    }

    /**
     * Scope: only records where the given user has NOT yet completed their action (approved/reviewed)
     * Includes records where user hasn't reviewed yet OR requested revision (needs_revision)
     */
    public function scopePendingActionByUser(Builder $query, $user = null, $actionType = 'approver'): Builder
    {
        $user ??= auser();

        // Determine the decision based on action type (the "completed" state)
        $completedDecision = $actionType === 'reviewer' ? 'reviewed' : 'approved';

        return $query
            ->where(function ($q) use ($user, $completedDecision) {
                // Either they have no review yet
                $q->whereDoesntHave('reviews', function ($subQ) use ($user) {
                    $subQ->where('reviewer_id', $user->id);
                })
                // Or their latest review is NOT the completed decision (e.g., needs_revision, comment, etc.)
                ->orWhere(function ($orQ) use ($user, $completedDecision) {
                    $orQ->whereHas('reviews', function ($subQ) use ($user, $completedDecision) {
                        $subQ->where('reviewer_id', $user->id)
                            ->where('decision', '!=', $completedDecision)
                            ->whereIn('id', function ($innerQ) {
                                $innerQ->selectRaw('MAX(id)')
                                    ->from('reviews')
                                    ->groupBy('reviewer_id');
                            });
                    });
                });
            });
    }

    /**
     * Scope: only records where ALL assigned reviewers have reviewed
     */
    public function scopeAllReviewersApproved(Builder $query): Builder
    {
        return $query->whereHas('assignees', function ($q) {
                $q->where('type', 'reviewer');
            })
            ->whereRaw('
                (
                    SELECT COUNT(*)
                    FROM assignees a
                    WHERE a.assigneable_id = ' . $query->getModel()->getTable() . '.id
                    AND a.assigneable_type = ?
                    AND a.type = "reviewer"
                ) = (
                    SELECT COUNT(DISTINCT r.reviewer_id)
                    FROM reviews r
                    WHERE r.reviewable_id = ' . $query->getModel()->getTable() . '.id
                    AND r.reviewable_type = ?
                    AND r.decision = "reviewed"
                    AND r.id IN (
                        SELECT MAX(id)
                        FROM reviews
                        GROUP BY reviewer_id
                    )
                )
            ', [
                get_class($query->getModel()),
                get_class($query->getModel()),
            ]);
    }


    /**
     * Check if a specific user has already acted (approved or reviewed) on this document
     */
    public function hasAlreadyActed(User $user = null, $actionType = 'approver'): bool
    {
        $user ??= auser();

        // Determine the decision based on action type
        $decision = $actionType === 'reviewer' ? 'reviewed' : 'approved';

        return $this->reviews()
            ->where('reviewer_id', $user->id)
            ->where('decision', $decision)
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('reviews')
                    ->where('reviewable_id', $this->id)
                    ->where('reviewable_type', get_class($this))
                    ->groupBy('reviewer_id');
            })
            ->exists();
    }

    /**
     * Scope: only records that have at least one reviewer or approver assigned
     * @param $assigneeType 'reviewer', 'approver', or 'both' (default: 'both')
     */
    public function scopeHasReviewerOrApprover(Builder $query, $assigneeType = 'both'): Builder
    {
        return $query->whereHas('assignees', function ($q) use ($assigneeType) {
            if ($assigneeType === 'both') {
                $q->where(function ($subQ) {
                    $subQ->where('type', 'reviewer')
                        ->orWhere('type', 'approver');
                });
            } else {
                $q->where('type', $assigneeType);
            }
        });
    }

    /**
     * Scope: only records that do NOT have any reviewer or approver assigned
     * @param $assigneeType 'reviewer', 'approver', or 'both' (default: 'both')
     */
    public function scopeDoesntHaveReviewerOrApprover(Builder $query, $assigneeType = 'both'): Builder
    {
        return $query->whereDoesntHave('assignees', function ($q) use ($assigneeType) {
            if ($assigneeType === 'both') {
                $q->where(function ($subQ) {
                    $subQ->where('type', 'reviewer')
                        ->orWhere('type', 'approver');
                });
            } else {
                $q->where('type', $assigneeType);
            }
        });
    }
}
