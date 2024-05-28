<?php

namespace App\Models\Outflows;

use App\Models\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentBreakdown extends Model
{
    use HasFactory;

    protected $fillable = ['payment_request_id', 'cgne', 'cge', 'dpg', 'ig', 'dps', 'srn', 'oth', 'cgne_it', 'cge_it', 'dpg_it', 'ig_it', 'dps_it', 'srn_it', 'oth_it', 'total_purchases', 'total_taxes', 'grand_total', 'ewt_amt', 'total_lewt_amt', 'ewt_status',
    ];

    public static function statusDisplay($status)
    {
        switch ($status) {
            case 'pending':
                return 'Tax Certificate Receivable (TCR)';
            case 'received':
                return 'Tax Certificate on-hand (TCOH)';
            default:
                return $status;
        }
    }

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function scopeFilterByEwtStatus($query, $ewtStatus)
    {
        return $query->where('ewt_status', $ewtStatus);
    }

    public function scopeSumInputTax($query, $taxType)
    {
        return $query->selectRaw("SUM(CASE WHEN input_tax_type = '$taxType' THEN input_tax ELSE 0 END) as sum_$taxType");
    }

    public function paymentRequest() : BelongsTo
    {
        return $this->belongsTo(PaymentRequest::class);
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
