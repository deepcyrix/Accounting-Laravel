<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

trait OrganizationTrait
{
    /**
     * Scope a query to the specified organization.
     *
     * @param Builder $query
     * @param int|null $orgId
     * @return Builder
     */
    public function scopeOrganizationWide(Builder $query, ?int $orgId = null): Builder
    {
        $orgId = $orgId ?? auser()->active_organization_id ?? null;

        if ($orgId === null) {
            throw new \Exception('Organization ID is not specified and no active organization is found.');
        }

        return $query->where('organization_id', $orgId);
    }

    /**
     * Scope a query to the active organization.
     *
     * @param Builder $query
     * @param int|null $orgId
     * @return Builder
     */
    public function scopeActiveOrganizationWide(Builder $query, ?int $orgId = null): Builder
    {
        $orgId = $orgId ?? auser()->active_organization_id ?? null;

        if ($orgId === null) {
            throw new \Exception('Active organization ID is not specified and no active organization is found.');
        }

        return $query->where('active_organization_id', $orgId);
    }
}
