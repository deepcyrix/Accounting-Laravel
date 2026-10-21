<?php

namespace App\Models\Inflows;

use App\Models\Money;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
        'item_id',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'sales_order_items';

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function itemBreakdowns(): HasMany
    {
        return $this->hasMany(OrderItemBreakdown::class);
    }

    //For Livewire component used
    public function breakdowns()
    {
        return $this->hasMany(OrderItemBreakdown::class);
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            createMoneyable($model);
        });

        //observer for model after soft deleting will also delete the child related data
        static::deleting(function ($model) {
            foreach ($model->itemBreakdowns as $entry) {
                $entry->delete();
            }
        });

        static::forceDeleted(function ($model) {
            foreach ($model->itemBreakdowns()->withTrashed()->get() as $entry) {
                $entry->forceDelete();
            }
        });

        //observer for model after restoring will also restore the child related data
        static::restoring(function ($model) {
            foreach ($model->itemBreakdowns()->withTrashed()->get() as $entry) {
                $entry->restore();
            }
        });
    }
}
