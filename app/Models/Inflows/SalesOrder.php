<?php

namespace App\Models\Inflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;
use App\Models\Customer;
use App\Models\Organization;

class SalesOrder extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'code',
        'date',
        'amount',
        'inflow_status_id',
        'customer_id',
        'attachment',
        'uploaded_date',
        'uuid'
    ];

    protected $searchableFields = ['*'];
    protected $sortable = [
        'organization_id',
        'code',
        'date',
        'amount',
        'inflow_status_id',
        'customer_id',
        'attachment',
        'uploaded_date',
        'uuid'
    ];

    protected $table = 'sales_orders';

    protected $casts = [
        'date' => 'date',
        'uploaded_date' => 'datetime',
    ];

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }


    public function inflowStatus()
    {
        return $this->belongsTo(InflowStatus::class);
    }

    public function salesOrderItems()
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });
    }
}
