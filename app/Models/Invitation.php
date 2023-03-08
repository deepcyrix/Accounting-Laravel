<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Invitation extends Model
{
    use HasFactory,LogsActivity;
    use Searchable;

    protected $connection = 'mysql2';
    protected $fillable = [
        'email', 'first_name', 'last_name', 'position', 'token', 'roles', 'organizations',
    ];

    protected $searchableFields = ['*'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->setDescriptionForEvent(fn (string $eventName) => "This invitation has been {$eventName} by " . $this->full_name)
        ->useLogName('invitations')
        ->logOnly([
            'email',
            'first_name',
            'last_name',
            'token',
            'roles',
            'team_id',
            'organization_id',
        ])
        ->dontLogIfAttributesChangedOnly(['token'])
        ->logOnlyDirty();
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }
}
