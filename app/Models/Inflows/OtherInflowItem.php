<?php

namespace App\Models\Inflows;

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
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });
    }
}
