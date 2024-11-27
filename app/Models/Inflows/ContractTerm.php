<?php

namespace App\Models\Inflows;

use App\Models\Money;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractTerm extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'project_id',
        'invoice_item_id',
        'remarks',
        'amount',
        'percentage',
        'term',
        'target_date',
    ];

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function invoiceItem()
    {
        return $this->belongsTo(InvoiceItem::class);
    }

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
