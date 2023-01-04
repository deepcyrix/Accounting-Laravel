<?php

namespace App\Models;

use App\Models\Outflows\CashAdvance;
use App\Models\Outflows\PaymentRequest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Models\Activity as SpatieActivity;

class Activity extends SpatieActivity
{
    use HasFactory;

    public function users()
    {
        return $this->belongsTo(User::class, 'causer_id', 'id');
    }

    public function cashAdvance()
    {
        return $this->belongsTo(CashAdvance::class, 'subject_id', 'id');
    }

    public function paymentRequest()
    {
        return $this->belongsTo(PaymentRequest::class, 'subject_id', 'id');
    }
}
