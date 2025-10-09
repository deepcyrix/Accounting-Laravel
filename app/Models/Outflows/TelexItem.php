<?php

namespace App\Models\Outflows;

use App\Models\Money;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TelexItem extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'telex_voucher_id',
        'name',
        'amt',
        'uuid',
        'vat_type',
        'attachment',
        'organization_id',
    ];

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    protected $searchableFields = ['*'];

    protected $table = 'telex_items';

    public function telexVoucher()
    {
        return $this->belongsTo(TelexVoucher::class);
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
