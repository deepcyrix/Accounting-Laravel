<?php

namespace App\Models\Outflows;

use App\Models\Money;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class AllocationItem extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'budget_allocation_id',
        'code',
        'ref_no',
        'allocation_item',
        'approx_amt',
    ];

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function budgetAllocation()
    {
        return $this->belongsTo(BudgetAllocation::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'AI', true);
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
