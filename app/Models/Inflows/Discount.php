<?php

namespace App\Models\Inflows;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'amount',
        'type',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
