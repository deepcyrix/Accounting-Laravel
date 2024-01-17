<?php

namespace App\Models\Outflows;

use App\Models\MediaFile;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Scopes\Searchable;
use App\Models\Signatory;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

use function PHPSTORM_META\map;

class BudgetAllocation extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'creator_id',
        'project_id',
        'payee_id',
        'code',
        'requestor',
        'purpose',
        'request_date',
        'frequency',
        'approx_date',
        'start_date',
        'end_date',
        'processed_date',
        'total_amt',
        'status',
        'notes',
    ];

    protected $searchableFields = [
        'code',
        'project.name',
        'requestor',
        'purpose',
        'frequency',
        'approx_date',
        'start_date',
        'end_date',
        'request_date',
        'total_amt'
    ];

    protected $sortable = [
        'organization_id',
        'creator_id',
        'project_id',
        'payee_id',
        'code',
        'requestor',
        'purpose',
        'request_date',
        'frequency',
        'approx_date',
        'start_date',
        'end_date',
        'processed_date',
        'total_amt',
        'status',
        'notes',
    ];

    public function hasFormFile()
    {
        return $this->attachments()->whereType('ff')->first() ? true : false;
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()->uuid;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function signatories()
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
    }

    public function allocationItems()
    {
        return $this->hasMany(AllocationItem::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function payee()
    {
        return $this->belongsTo(Vendor::class, 'payee_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });

        //observer for model after soft deleting will also delete the child related data
        static::deleting(function ($model) {
            foreach ($model->allocationItems as $entry) {
                $entry->delete();
            }
        });

        static::forceDeleted(function ($model) {
            $model->attachments()->delete();

            foreach ($model->allocationItems()->withTrashed()->get() as $entry) {
                $entry->forceDelete();
            }
        });
        //observer for model after restoring will also restore the child related data
        static::restoring(function ($model) {
            foreach ($model->allocationItems()->withTrashed()->get() as $entry) {
                $entry->restore();
            }
        });
    }
}
