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
        'vendor_id',
        'organization_id',
        'journal_entry_id',
        'chart_of_account_id',

        'debit',
        'credit',
        'ledger_amount',
    ];

    protected $searchableFields = [
        'code',
        'journalEntry.code',
        'journalEntry.description',
        // 'journalEntry.journable.code'
    ];

    /**
     * Define which columns should be tracked in activity log
     * format: 'column_name' => [
     *     'label' => 'Display Label',
     *     'type' => 'string|int|decimal|date|boolean',
     *     'relation' => 'relationMethod',  // optional: method name for relationship
     *     'attribute' => 'displayAttribute' // optional: attribute to display from related model
     * ]
     */
    protected $loggable = [
        'chart_of_account_id' => [
            'label' => 'Account',
            'type' => 'int',
            'relation' => 'chartOfAccount',
            'attribute' => 'label_name',
        ],
        'customer_id' => [
            'label' => 'Customer',
            'type' => 'int',
            'relation' => 'customer',
            'attribute' => 'entry',
        ],
        'vendor_id' => [
            'label' => 'Vendor',
            'type' => 'int',
            'relation' => 'vendor',
            'attribute' => 'entry',
        ],
        'debit' => ['label' => 'Debit Amount', 'type' => 'decimal'],
        'credit' => ['label' => 'Credit Amount', 'type' => 'decimal'],
    ];

    public function getLoggable(): array
    {
        return property_exists($this, 'loggable')
            ? $this->loggable
            : [];
    }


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
            DB::beginTransaction();

            try {
                $model->code = generateModelCode(
                    model: $model,
                    prefix: 'JEI',
                    hasSoftDelete: false,
                );
                DB::commit();
            } catch (\Throwable $exception) {
                DB::rollBack();
                report($exception);

                throw $exception;
            }
        });
    }
}
