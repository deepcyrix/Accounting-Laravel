<?php

namespace App\Models\Inflows;

use App\Models\Money;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MiscInvoiceItem extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'invoice_id',
        'service_item_id',
        'notes',
        'vat_type',
        'qty',
        'item',
        'description',
        'unit_cost',
        'subtotal',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'misc_invoice_items';

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function serviceItem()
    {
        return $this->belongsTo(ServiceItem::class);
    }

    public function itemBreakdowns()
    {
        return $this->hasMany(ItemBreakdown::class);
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

        static::forceDeleting(function ($model) {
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
