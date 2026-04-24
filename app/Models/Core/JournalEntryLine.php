<?php

namespace App\Models\Core;

use App\Models\Customer;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class JournalEntryLine extends Model
{

    use OrganizationTrait;
    use Searchable;

    protected $fillable = [
        'code',
        'customer_id', 
        'organization_id',
        'journal_entry_id',
        'chart_of_account_id',

        'debit',
        'credit',
    ];

    protected $searchableFields = [
        'code',
        'journalEntry.code',
        'journalEntry.description',
        // 'journalEntry.journable.code'
    ];


    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartAccount::class, 'chart_of_account_id')->withTrashed();
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode(
                    model: $model, 
                    prefix: 'JEI', 
                    hasSoftDelete: false,
                );
            });
        });
    }
}
