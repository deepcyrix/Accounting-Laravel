<?php

namespace App\Models\Inflows;

use App\Models\Money;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtherInflowItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'other_inflow_id',
        'code',
        'ref_no',
        'inflow_item',
        'expected_amt',
        'variance',
        'variance_value',
        'notes',
    ];

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function inflow()
    {
        return $this->belongsTo(OtherInflow::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $baseCode = 'OI' . $model->other_inflow_id . date('ymd');
            $num = self::withTrashed()->where('other_inflow_id', $model->other_inflow_id)
                ->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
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
