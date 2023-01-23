<?php

namespace App\Models\Outflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Liquidation extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'cash_advance_id',
        'supplier',
        'date',
        'budget_amt',
        'actual_amt',
        'uuid',
        'attachment',
        'ref_no',
        'budget_item',
        'variance',
        'variance_value',
        'purpose',
        'organization_id',
    ];

    protected $searchableFields = ['*'];

    protected $casts = [
        // 'date' => 'date',
    ];

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function cashAdvance()
    {
        return $this->belongsTo(CashAdvance::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $num = self::withTrashed()->where('cash_advance_id', $model->cash_advance_id)->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = $model->cash_advance_id . str_pad($num, 3, '0', STR_PAD_LEFT);
        });
    }
}
