<?php

namespace App\Models\Inflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemBreakdown extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql';
    protected $searchableFields = ['*'];
    protected $table = 'item_breakdowns';
    protected $fillable = ['invoice_item_id', 'description', 'qty'];

    public function invoiceItem()
    {
        return $this->belongsTo(InvoiceItem::class);
    }
}
