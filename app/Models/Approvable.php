<?php

namespace App\Models;

use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;

class Approvable extends Model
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
        'first_name',
        'last_name',
        'position',
        'remarks',
        'creator_id',
        'date_approved',
        'approvable_type',
        'approvable_id',
        'type',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function approvable()
    {
        return $this->morphTo();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->code = static::generateCode($model);
        });

        static::updating(function ($model) {
            if ($model->isDirty('creator_id')) {
                $model->code = static::generateCode($model);
            }
        });
    }

    public static function generateCode($model): string
    {
        $user = User::select('first_name', 'last_name', 'id')
            ->where('id', $model->creator_id)
            ->first();

        $dateApproved = $model->date_approved ?? now();

        if ($user) {
            $first = normalizeName($user->first_name);
            $last  = normalizeName($user->last_name);

            $prefix = substr($first, 0, 1)
                . substr($last, 0, 3)
                . str_pad(date('y', strtotime($dateApproved)), 2, '0', STR_PAD_LEFT)
                . str_pad(date('m', strtotime($dateApproved)), 2, '0', STR_PAD_RIGHT);

            $count = static::where('organization_id', $model->organization_id)
                ->where('creator_id', $model->creator_id)
                ->when($model->exists, fn ($q) => $q->where('id', '!=', $model->id))
                ->count();
        } else {
            $prefix = 'UNK'
                . str_pad(date('y', strtotime($dateApproved)), 2, '0', STR_PAD_LEFT)
                . str_pad(date('m', strtotime($dateApproved)), 2, '0', STR_PAD_RIGHT);

            $count = static::where('organization_id', $model->organization_id)
                ->when($model->exists, fn ($q) => $q->where('id', '!=', $model->id))
                ->count();
        }

        return strtoupper($prefix) . str_pad($count, 3, '0', STR_PAD_LEFT) . generateShortUUID();
    }
}
