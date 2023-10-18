<?php

namespace App\Models\Inflows;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceItemBreakdown extends Model
{
    use HasFactory;

    protected $fillable = ['service_item_id', 'description', 'qty'];

    public function serviceItem()
    {
        return $this->belongsTo(ServiceItem::class);
    }
}
