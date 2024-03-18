<?php

namespace App\Models\Outflows;

use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentRequestItem extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'payment_request_id',
        'code',
        'uuid',
        'name',
        'amt',
        'attachment',
        'purpose',
        'organization_id',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'payment_request_items';

    public function getTypeAttribute()
    {
        $types = [
            'vatable' => 'VAT Purchases',
            'vatx' => 'VAT Exempt',
            'vatz' => 'VAT Zero-Rated',
            'nqv' => 'Not Qualified for VAT',
        ];

        return $types[$this->vat_type];
    }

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

    public function paymentRequest()
    {
        return $this->belongsTo(PaymentRequest::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public static function boot()
    {
        parent::boot();

        static::forceDeleted(function ($model) {
            $model->attachments()->delete();
        });

        static::creating(function ($model) {
            $baseCode = 'CR' . $model->payment_request_id;
            $num = self::withTrashed()->where('payment_request_id', $model->payment_request_id)->whereDate('created_at', '=', date('Y-m-d'))->count() + 1;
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
