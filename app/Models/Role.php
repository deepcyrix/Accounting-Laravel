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

    /**
     * Custom Activity Log for Role Model "Updated" event
     * 
     */ 
    public function updateColumns($original = null, $permissions = null)
    {
        // Retrieve the old permissions if available
        $originalPermissions = collect($permissions ?? $original->permissions ?? [])
            ->toArray();

        // Retrieve the updated permissions
        $updatedPermissions = $this->permissions->pluck('name')->toArray();

        // Calculate added and revoked permissions
        $addedPermissions = array_diff($updatedPermissions, $originalPermissions);  // New permissions not in old
        $revokedPermissions = array_diff($originalPermissions, $updatedPermissions); // Old permissions no longer in new
        
        // Prepare activity log attributes        
        $updatedAttributes = collect([
            'role_name' => $this->name,  // New role name
            'permissions' => $updatedPermissions,  // New permissions
        ]);

        $originalAttributes = collect([
            'old_role_name' => $original['name'] ?? $this->getOriginal('name'),  // Old role name
            'old_permissions' => $originalPermissions,  // Old permissions
        ]);

        if ($updatedAttributes['role_name'] !== $originalAttributes['old_role_name'] || !empty($addedPermissions) || !empty($revokedPermissions))
        {
            // Log the activity with added and revoked permissions
            activity('updated')
            ->performedOn($this)
            ->useLog($this->getTable())
            ->causedBy(auser())
            ->event('updated')
            ->withProperties([
                'organization_id' => $this->organization->id,
                'column' => class_basename($this),
                'new' => $updatedAttributes,
                'old' => $originalAttributes,
                'added_permissions' => $addedPermissions,  // Only added permissions
                'revoked_permissions' => $revokedPermissions,  // Only revoked permissions
            ])
            ->log('updated');
        }
    }


    /**
     * Custom Activity Log for Role Model "Created" event
     * 
     */ 
    public function createColumns()
    {
        $attributes = collect([
            'role_name' => $this->name,
            'permissions' => $this->permissions->pluck('name')->toArray(),
        ]);
        activity('created')
            ->performedOn($this)
            ->useLog($this->getTable())
            ->causedBy(auser())
            ->event('created')
            ->withProperties([
                'organization_id' => $this->organization->id,
                'column' => class_basename( $this),
                'new' => $attributes,
                'old' => null,
            ])
            ->log('created');
    }

    public static function boot()
    {
        parent::boot();

        static::deleted(function ($model) {
            $attributes = collect([
                'role_name' => $model->name,
                'permissions' => $model->permissions->pluck('name')->toArray(),
            ]);
            activity('deleted')
                ->performedOn($model)
                ->useLog($model->getTable())
                ->causedBy(modelOrId: auser())
                ->event('deleted')
                ->withProperties([
                    'organization_id' => $model->organization->id,
                    'column' => class_basename( $model),
                    'new' => $attributes,
                    'old' => null,
                ])
                ->log('deleted');
        });
    }
}
