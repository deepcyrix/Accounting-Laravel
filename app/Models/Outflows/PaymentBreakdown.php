<?php

namespace App\Models\Outflows;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentBreakdown extends Model
{
    use HasFactory;

    protected $fillable = ['payment_request_id', 'vatable', 'vatz', 'vatx', 'subtotal_sales', 'vat', 'total', 'ewt', 'ewt_status', 'total_lewt',
    ];

    public function paymentRequest()
    {
        return $this->belongsTo(PaymentRequest::class);
    }
}
