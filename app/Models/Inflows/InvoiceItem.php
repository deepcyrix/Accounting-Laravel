<?php

namespace App\Models\Inflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceItem extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $fillable = [
        'invoice_id',
        'service_item_id',
        'invoice_period_id',
        'notes',
        'qty',
        'item',
        'description',
        'unit_cost',
        'subtotal',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'invoice_items';

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function serviceItem()
    {
        return $this->belongsTo(ServiceItem::class);
    }

    public function invoicePeriod()
    {
        return $this->belongsTo(InvoicePeriod::class);
    }

    public function itemBreakdowns()
    {
        return $this->hasMany(ItemBreakdown::class);
    }
}
