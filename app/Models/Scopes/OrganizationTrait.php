<?php

namespace App\Models\Scopes;

trait OrganizationTrait
{
    public function scopeOrganizationWide($query, $orgId = null)
    {
        return $query->where('organization_id', $orgId ?? auser()->active_organization_id);
    }

    public function scopeActiveOrganizationWide($query, $orgId = null)
    {
        return $query->where('active_organization_id', $orgId ?? auser()->active_organization_id);
    }
}
