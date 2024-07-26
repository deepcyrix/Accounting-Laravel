<?php

namespace App\Models\Inflows;

use App\Models\Money;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class OtherInflowItem extends Model
{
    use HasFactory;
    use OrganizationTrait;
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

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $prefix = 'OI'.$model->other_inflow_id;
                $tableField = 'other_inflow_id';
                $fieldId = $model->other_inflow_id;
                $model->code = generateModelCode($model, $prefix, true, $tableField, $fieldId);
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
