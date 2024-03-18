<?php

namespace App\Models\Outflows;

use App\Models\Money;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CheckItem extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'check_voucher_id',
        'name',
        'amt',
        'uuid',
        'attachment',
        'organization_id',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'check_items';

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function checkVoucher()
    {
        return $this->belongsTo(CheckVoucher::class);
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
