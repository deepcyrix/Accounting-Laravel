<?php

namespace App\Models\Outflows;

use App\Models\Money;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AllocationItem extends Model
{
    use HasFactory;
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

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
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
            $baseCode = 'AI' . date('ymd');
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode . str_pad($num, 3, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode . str_pad($num, 3, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
