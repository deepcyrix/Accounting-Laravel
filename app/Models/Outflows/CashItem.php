<?php

namespace App\Models\Outflows;

use App\Models\Money;
use App\Models\Outflows\Concerns\HasItemTaxCode;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashItem extends Model
{
    use HasFactory;
    use HasItemTaxCode;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'cash_voucher_id',
        'name',
        'amt',
        'uuid',
        'vat_type',
        'tax_code_id',
        'attachment',
        'organization_id',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'cash_items';

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function cashVoucher()
    {
        return $this->belongsTo(CashVoucher::class);
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
