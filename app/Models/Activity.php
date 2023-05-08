<?php

namespace App\Models;

use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\PaymentRequest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Models\Activity as SpatieActivity;

class Activity extends SpatieActivity
{
    use HasFactory;

    public function getGroupAttribute()
    {
        return $this->getExtraProperty('group');
    }

    public function scopeOrganizationWide($query)
    {
        $organizationId = auser()->active_organization_id;
        return $query->whereJsonContains('properties', ['organization_id' => $organizationId]);
    }

}
