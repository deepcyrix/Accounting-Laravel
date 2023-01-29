<?php

namespace App\Models\Inflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InflowStatus extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql';
    protected $fillable = ['type', 'name'];

    protected $searchableFields = ['*'];

    protected $table = 'inflow_statuses';

    public function salesOrders()
    {
        return $this->hasMany(SalesOrder::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function scopeSalesOrderStatus($query)
    {
        return $query->where('type', 'so');
    }

    public function scopeInvoiceStatus($query)
    {
        return $query->where('type', 'inv');
    }
}
