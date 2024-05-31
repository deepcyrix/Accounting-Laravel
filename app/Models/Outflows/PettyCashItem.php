<?php

namespace App\Models\Outflows;

use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PettyCashItem extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;
    use OrganizationTrait;

    protected $fillable = [
        'petty_cash_voucher_id',
        'name',
        'amt',
        'uuid',
        'attachment',
        'organization_id',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'petty_cash_items';

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function pettyCashVoucher()
    {
        return $this->belongsTo(PettyCashVoucher::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public static function boot()
    {
        parent::boot();

        static::forceDeleted(function ($model) {
            $model->attachments()->delete();
        });

        static::creating(function ($model) {
            $baseCode = 'PCI' . $model->petty_cash_voucher_id;
            $num = self::withTrashed()->where('petty_cash_voucher_id', $model->petty_cash_voucher_id)->whereDate('created_at', '=', date('Y-m-d'))->count() + 1;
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
