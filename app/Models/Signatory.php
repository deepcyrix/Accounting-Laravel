<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signatory extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'organization_id', 'title', 'name', 'position',
        'signatoryable_id', 'signatoryable_type', 'level',
    ];

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function signatoryable()
    {
        return $this->morphTo();
    }

    public static function boot()
    {
        parent::boot();
    }
}
