<?php

namespace App\Models\Core;

use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Kyslik\ColumnSortable\Sortable;

class Assignee extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use Sortable;

    protected $searchableFields = ['*'];

    protected $connection = 'mysql';

    protected $fillable = [
        'organization_id',
        'code',

        'assignee_id',
        'creator_id',
        'assigned_date',
        'assigneable_type',
        'assigneable_id',
        'type', // e.g., 'approver', 'reviewer', 'endorser', etc.
    ];

    protected $dates = ['assigned_date'];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function assigneable()
    {
        return $this->morphTo();
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function latestReview(): HasOne
    {
        return $this->hasOne(Review::class, 'reviewer_id', 'assignee_id')
            ->where('reviews.reviewable_id', $this->assigneable_id)
            ->where('reviews.reviewable_type', $this->assigneable_type)
            ->where('reviews.decision', '!=', 'comment')
            ->latest('reviewed_at');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $user = $model->assignee
                ->select('first_name', 'last_name', 'id')
                ->where('id', $model->assignee_id)
                ->first();
            if ($user) {
                $prefix = substr($user->first_name, 0, 1).
                    substr($user->last_name, 0, 3).
                    str_pad(date('y', strtotime($model->assigned_date)), STR_PAD_LEFT).
                    str_pad(date('m', strtotime($model->assigned_date)), STR_PAD_RIGHT);
                    $count = static::where('organization_id', $model->organization_id)
                        ->where('assignee_id', $model->assignee_id)
                        ->count();
                    $approvalId = strtoupper($prefix).str_pad($count, STR_PAD_LEFT).generateShortUUID();
            }
            else {
                $prefix = 'UNK'. // Abbreviation for Unknown
                    str_pad(date('y', strtotime($model->assigned_date)), STR_PAD_LEFT).
                    str_pad(date('m', strtotime($model->assigned_date)), STR_PAD_RIGHT); 
                $count = static::where('organization_id', $model->organization_id)->count();  // A general count if no user exists
                $approvalId = strtoupper($prefix).str_pad($count, STR_PAD_LEFT).generateShortUUID();
            }

            $model->code = $approvalId;
        });
    }

}
