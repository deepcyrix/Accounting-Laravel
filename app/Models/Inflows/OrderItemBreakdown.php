<?php

namespace App\Models\Inflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderItemBreakdown extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $searchableFields = ['*'];

    protected $table = 'order_item_breakdowns';

    protected $fillable = ['sales_order_item_id', 'description', 'qty'];

    public function salesOrderItem()
    {
        return $this->belongsTo(SalesOrderItem::class);
    }
}
