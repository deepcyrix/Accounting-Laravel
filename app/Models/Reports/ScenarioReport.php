<?php

namespace App\Models\Reports;

use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowPeriod;
use App\Models\Organization;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Kyslik\ColumnSortable\Sortable;

class ScenarioReport extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use Sortable;
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'creator_id',
        'code',
        'name',
        'description',
        'notes',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function inflows()
    {
        return $this->morphedByMany(OtherInflow::class, 'scenarable')
                    ->withPivot(['included']);
    }

    public function inflowPeriods()
    {
        return $this->morphedByMany(OtherInflowPeriod::class, 'scenarable')
                    ->withPivot(['included']);
    }

    public function allocationPeriods()
    {
        return $this->morphedByMany(BudgetAllocationPeriod::class, 'scenarable')
                    ->withPivot(['included']);
    }

    public function allocations()
    {
        return $this->morphedByMany(BudgetAllocation::class, 'scenarable')
                    ->withPivot(['included']);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'SAR', false);
            });
        });

        static::forceDeleted(function ($model) {
            $model->allocations()->detach();
            $model->allocationPeriods()->detach();
            $model->inflows()->detach();
            $model->inflowPeriods()->detach();
        });
    }
}
