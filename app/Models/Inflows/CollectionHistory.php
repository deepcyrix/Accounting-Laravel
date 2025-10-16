<?php

namespace App\Models\Inflows;

use App\Models\Customer;
use App\Models\MediaFile;
use App\Models\Money;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectionHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        // 'invoice_id',
        'date', 'type', 'amount', 'reference', 'remarks',
        'collectible_type', 'collectible_id',
        'customer_id', 'credit',
        'other_notes',
        'creator_id'
    ];

    public const ALLOWED_COLLECTIBLE_TYPES = [
        'cash',
        'credit_card',
        'debit_card',
        'bank_transfer',
        'check',
        'mobile_payment',
        'online_payment',
        'gift_card_/_voucher',
        'direct_debit',
        'cryptocurrency',
        'wire_transfer',
        'cash_on_delivery_(COD)',
        'prepaid_card',
        'e-check',
        'automated_clearing_house_(ACH)_transfer',
        'money_order',
        'invoice_financing',
        'others',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function scopeTypeWide($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    public function invoice()
    {
        return $this->belongsToMany(Invoice::class)->withPivot('amount');
    }

    public function acknowledgementReceipts()
    {
        return $this->belongsToMany(AcknowledgementReceipt::class)->withPivot('amount');
    }

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function creator()
    {
        return $this->belongsTo(User::class);
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
