<?php

namespace App\Models;

use App\Models\Organization;
use App\Models\Scopes\Searchable;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use Searchable;

    protected $searchableFields = ['*'];

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'active_organization_id', 'id');
    }
}
