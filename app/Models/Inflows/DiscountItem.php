<?php

namespace App\Models\Inflows;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DiscountItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_item_id',
        'amount',
        'value',
        'type',
        'document_type',
    ];

    public function invoiceItem()
    {
        return $this->belongsTo(InvoiceItem::class);
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            // createMoneyable($model);
        });
    }
}
