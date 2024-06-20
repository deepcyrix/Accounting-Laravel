<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Models\Activity as SpatieActivity;

class Activity extends SpatieActivity
{
    use HasFactory;

    protected $connection = 'mysql';

    public function getGroupAttribute()
    {
        return $this->getExtraProperty('group');
    }

    public function scopeWhereGroupIn($query, array $groupValues)
    {
        return $query->where(function ($query) use ($groupValues) {
            foreach ($groupValues as $groupValue) {
                $query->orWhereJsonContains('properties->group', $groupValue);
            }
        });
    }

    public function scopeOrganizationWide($query, $orgId = null)
    {
        $organizationId = $orgId ?? auser()->active_organization_id;

        return $query->whereJsonContains('properties', ['organization_id' => $organizationId]);
    }
}
