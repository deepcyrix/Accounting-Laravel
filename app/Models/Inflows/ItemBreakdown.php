<?php

namespace App\Models\Inflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemBreakdown extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $searchableFields = ['*'];

    protected $table = 'item_breakdowns';

    protected $fillable = ['invoice_item_id', 'description', 'qty'];

    public function invoiceItem()
    {
        return $this->belongsTo(InvoiceItem::class);
    }

    public function miscInvoiceItem()
    {
        return $this->belongsTo(MiscInvoiceItem::class, 'invoice_item_id');
    }
}
