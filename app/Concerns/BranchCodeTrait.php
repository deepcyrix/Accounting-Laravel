<?php

namespace App\Concerns;

use App\Models\OrganizationBranch;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BranchCodeTrait
{
    public function organizationBranch(): BelongsTo
    {
        return $this->belongsTo(OrganizationBranch::class, 'organization_branch_id');
    }

    /**
     * The branch to display/print for this document. Falls back to the
     * organization's active head-office branch (the same rule used by the
     * maxima:apply-branch-code command) when the document has no branch set.
     */
    public function resolvedOrganizationBranch(): ?OrganizationBranch
    {
        if ($this->organizationBranch) {
            return $this->organizationBranch;
        }

        return OrganizationBranch::where('organization_id', $this->organization_id)
            ->where('is_head_office', true)
            ->where('status', 'active')
            ->first();
    }

    public function getBranchCodeAttribute(): ?string
    {
        return $this->organizationBranch?->branch_code;
    }
}