<?php

namespace App\Models\Inflows;

use App\Models\Money;
use App\Models\Scopes\Searchable;
use App\Models\TaxCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceItem extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'invoice_id',
        'service_item_id',
        'invoice_period_id',
        'notes',
        'vat_type',
        'tax_code_id',
        'qty',
        'item',
        'description',
        'unit_cost',
        'subtotal',
        'discount',
        'special_discount',
        'item_id',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'invoice_items';

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function taxCode(): BelongsTo
    {
        return $this->belongsTo(TaxCode::class, 'tax_code_id');
    }

    public function getEwtTaxableBaseAttribute(): float
    {
        $subtotal = max(0, (float) $this->subtotal);
        $taxableBase = $this->vat_type === 'VATable'
            ? $subtotal / 1.12
            : $subtotal;

        return round($taxableBase, 2);
    }

    public function getEwtAmountAttribute(): float
    {
        return round(
            $this->ewt_taxable_base * (float) ($this->taxCode?->decimal_rate ?? 0),
            2
        );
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

    public function discountItems()
    {
        return $this->hasMany(DiscountItem::class);
    }

    public function contractTerm()
    {
        return $this->hasOne(ContractTerm::class);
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
            $model->load('contractTerm');

            if ($model->contractTerm) {
                $contractTerm = $model->contractTerm;
                $contractTerm->invoice_id = null;
                $contractTerm->invoice_item_id = null;
                $contractTerm->save();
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
