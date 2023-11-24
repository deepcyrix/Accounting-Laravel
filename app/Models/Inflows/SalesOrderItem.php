<?php

namespace App\Models\Inflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesOrderItem extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'sales_order_id',
        'item',
        'description',
        'qty',
        'unit_type',
        'unit_cost',
        'amount',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'sales_order_items';

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function itemBreakdowns()
    {
        return $this->hasMany(OrderItemBreakdown::class);
    }

    //For Livewire component used
    public function breakdowns()
    {
        return $this->hasMany(OrderItemBreakdown::class);
    }
}
