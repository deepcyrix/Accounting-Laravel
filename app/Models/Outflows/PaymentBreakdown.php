<?php

namespace App\Models\Outflows;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentBreakdown extends Model
{
    use HasFactory;

    protected $fillable = ['payment_request_id', 'cgne', 'cge', 'dpg', 'ig', 'dps', 'srn', 'oth', 'cgne_it', 'cge_it', 'dpg_it', 'ig_it', 'dps_it', 'srn_it', 'oth_it', 'total_purchases', 'total_taxes', 'grand_total', 'ewt_amt', 'total_lewt_amt', 'ewt_status',
    ];

    public function paymentRequest()
    {
        return $this->belongsTo(PaymentRequest::class);
    }
}
