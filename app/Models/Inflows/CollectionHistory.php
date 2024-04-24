<?php

namespace App\Models\Inflows;

use App\Models\Customer;
use App\Models\MediaFile;
use App\Models\Money;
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

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
