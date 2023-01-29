<?php

namespace App\Models\Inflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoicePeriod extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql';
    protected $fillable = ['name'];

    protected $searchableFields = ['*'];

    protected $table = 'invoice_periods';

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
