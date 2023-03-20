<?php

namespace App\Models\Inflows;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrderStatus extends Model
{
    use HasFactory;

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }
}
