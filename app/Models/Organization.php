<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $connection = 'mysql2';
    protected $fillable = ['uuid', 'logo', 'icon_uuid', 'icon_logo', 'code', 'name', 'parent_id'];
    protected $searchableFields = ['code', 'name', 'type', 'status', 'platforms.name', 'parent.name'];

    public function platforms()
    {
        return $this->belongsToMany(Platform::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(Organization::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Organization::class, 'parent_id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });

        // here assign this organization to a global user with global default role
        self::created(function ($model) {
           // get session organization_id for restore it later
           $session_organization_id = getPermissionsTeamId();
           // set actual new organization_id to package instance
           setPermissionsTeamId($model->id);
           // get the admin user and assign roles/permissions on new organization model
           $user = User::find(1)->assignRole('Administrator');
           // restore session organization_id to package instance
           setPermissionsTeamId($session_organization_id);
        });
    }
}
