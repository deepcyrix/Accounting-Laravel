<?php

namespace App\Models\Inflows;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Downpayment extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $fillable = ['invoice_id', 'description', 'amount', 'amt_percentage', 'wth', 'wth_rate'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
