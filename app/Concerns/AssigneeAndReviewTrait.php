<?php

namespace App\Concerns;

use App\Models\Core\Assignee;
use App\Models\Core\Review;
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
     * Custom Observer events
     */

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
}