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

    public function getBranchCodeAttribute(): ?string
    {
        return $this->organizationBranch?->branch_code;
    }
}