<?php

namespace App\Models\Inflows;

use App\Models\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Downpayment extends Model
{
    use HasFactory;

    protected $fillable = ['invoice_id', 'description', 'amount', 'amt_percentage', 'wth', 'wth_rate'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
