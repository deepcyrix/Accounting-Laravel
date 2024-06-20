<?php

namespace App\Models;

use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;

    protected $searchableFields = ['*'];

    protected $connection = 'mysql';
    // protected $fillable = ['name', 'guard', 'active_organization_id'];

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'active_organization_id', 'id');
    }
}
