<?php 

namespace App\Models\Core;

use App\Concerns\StatusFlagTrait;
use App\Models\MediaFile;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\StatusFlag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

class JournalEntry extends Model
{

    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use StatusSortable;
    use StatusFlagTrait;

    protected $fillable = [
        'organization_id',
        'code',
        'project_id',

        'description',
        'journal_date',
        'posting_date',
        'posting_status',
        'debit_amount',
        'credit_amount',
        'ledger_amount',

        'journable_id',
        'journable_type',
        'remarks',

        // Optional Fields Inflows
        'government_number',

        // Optional fields Outflows
        'vat_category',
        'deductibility',
        'tax_date',
        'supporting_document',
        'vat_quarter_filled',
        'itr_quarter',
        'ewt_quarter',
        'expense_type',
        'receipt_date',
    ];

    protected $casts = [
        'journal_date' => 'datetime',
        'tax_date' => 'date',
        'receipt_date' => 'date',
    ];

    /**
     * Define which columns should be tracked in activity log
     * format: 'column_name' => ['label' => 'Display Label', 'type' => 'string|int|decimal|date|boolean']
     */
    protected $loggable = [
        'description' => ['label' => 'Description', 'type' => 'string'],
        'journal_date' => ['label' => 'Transaction Date', 'type' => 'date'],
        'project_id' => [
            'label' => 'Project',
            'type' => 'int',
            'relation' => 'project',
            'attribute' => 'name',
        ],
        'debit_amount' => ['label' => 'Total Debit Amount', 'type' => 'decimal'],
        'credit_amount' => ['label' => 'Total Credit Amount', 'type' => 'decimal'],

        // Optional Fields
        'tax_date' => ['label' => 'Tax Date', 'type' => 'date'],
        'supporting_document' => ['label' => 'Supporting Document', 'type' => 'string'],
        'vat_quarter_filled' => [
            'label' => 'VAT Quarter Filled',
            'type' => 'option',
            'options' => [
                'q1' => 'Q1 (Jan - Mar)',
                'q2' => 'Q2 (Apr - Jun)',
                'q3' => 'Q3 (Jul - Sep)',
                'q4' => 'Q4 (Oct - Dec)',
            ]
        ],
        'itr_quarter' => [
            'label' => 'ITR Quarter Filled',
            'type' => 'option',
            'options' => [
                'q1' => 'Q1 (Jan - Mar)',
                'q2' => 'Q2 (Apr - Jun)',
                'q3' => 'Q3 (Jul - Sep)',
                'q4' => 'Q4 (Oct - Dec)',
            ]
        ],
        'ewt_quarter' => [
            'label' => 'EWT Quarter Filled',
            'type' => 'option',
            'options' => [
                'q1' => 'Q1 (Jan - Mar)',
                'q2' => 'Q2 (Apr - Jun)',
                'q3' => 'Q3 (Jul - Sep)',
                'q4' => 'Q4 (Oct - Dec)',
            ]
        ],
        'remarks' => ['label' => 'Remarks', 'type' => 'string'],

        // Optional Fields Inflows
        'government_number' => ['label' => 'Government Number', 'type' => 'string'],

        // Optional fields Outflows
        'vat_category' => [
            'label' => 'VAT Category',
            'type' => 'option',
            'options' => [
                'domestic_purchase_of_goods' => 'Domestic Purchase of Goods',
                'domestic_purchase_of_services' => 'Domestic Purchase of Services',
                'purchases_not_qualified_for_input_vat' => 'Purchases Not Qualified For Input VAT',
                'importations_of_goods' => 'Importation of Goods',
                'others' => 'others',
                'non_deductible' => 'Non-Deductible'
            ]
        ],
        'deductibility' => [
            'label' => 'Deductibility',
            'type' => 'option',
            'options' => [
                'deductible' => 'Deductible',
                'non_deductible' => 'Non-Deductible'
            ]
        ],
        'expense_type' => [
            'label' => 'Expense Type',
            'type' => 'string'
        ],
        'receipt_date' => ['label' => 'Receipt Date', 'type' => 'date'],
    ];

    protected $searchableFields = [
        'code',
        'description',
        'journable.code',
        'debit_amount',
        'credit_amount',
    ];

    public function getLoggable(): array
    {
        return property_exists($this, 'loggable')
            ? $this->loggable
            : [];
    }


    public function getRouteJeidLinkAttribute()
    {
        if ($this->journable) {
            return route(
                'portal.journal-entries.show',
                [
                    'journal_entry' => $this,
                    'model' => encrypt(get_class($this->journable)),
                    'id' => encrypt($this->journable->code)
                ]
            );
        } else {
            return route(
                'portal.manual-journals.show',
                [
                    'journal_entry' => $this,
                ]
            );
        }

    }

    /**
     * Accessors for counterparty presence
     */
    public function getHasCustomerAttribute(): bool
    {
        $line = $this->lines()->select('customer_id')->first();

        return $line && !is_null($line->customer_id);
    }

    public function getHasVendorAttribute(): bool
    {
        $line = $this->lines()->select('vendor_id')->first();

        return $line && !is_null($line->vendor_id);
    }

    public function getDocumentTypeAttribute()
    {
        if ($this->journable) {
            $className = class_basename($this->journable_type);

            $model = $this->journable;

            return match ($className) {
                // Inflows
                'SalesOrder' => match ($model->category) {
                    'sales'    => 'Sales Order',
                    'service' => 'Job Order',
                    default    => 'Sales Order',
                },

                'Invoice' => match ($model->category) {
                    'sales'             => 'Sales Invoice',
                    'service'           => 'Service Billing',
                    'progress-billing'  => 'Progress Billing Invoice',
                    default             => 'Invoice',
                },
                'AcknowledgementReceipt'=> 'Acknowledgement Receipt',
                'OtherInflowPeriod'     => 'Other Inflow',

                // Outflows
                'PaymentRequest'        => 'Payment Request',
                'CashAdvance'           => 'Cash Advance',
                'ProjectCashAdvance'    => 'Project Cash Advance',
                'CashVoucher'           => 'Cash Voucher',
                'CheckVoucher'          => 'Check Voucher',
                'PettyCashVoucher'      => 'Petty Cash Voucher',
                'TelexVoucher'          => 'Telex Voucher',
                'Voucher'               => 'Disbursement Voucher',
                'BudgetAllocationPeriod'=> 'Budget Allocation',

                // Banking
                'BankTransaction'       => 'Bank Transaction',
                default                 => Str::headline($className),
            };
        }

        return null;
    }


    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Polymorphic relation to any document model (Invoice, PaymentRequest, etc.)
     */
    public function journable()
    {
        return $this->morphTo();
    }

    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable')
                    ->withTimestamps();
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function latestForPostingStatus()
    {
        return $this->morphOne(StatusFlag::class, 'flaggable')
            ->where('name', 'For Posting')
            ->latest();
    }

    public function latestPostedStatus()
    {
        return $this->morphOne(StatusFlag::class, 'flaggable')
            ->where('name', 'Posted')
            ->latest();
    }

    public function lines()
    {
        return $this->hasMany(JournalEntryLine::class);
    }

    /**
     * Get all bank reconciliations linked to this journal entry's document
     * Handles polymorphic relations - returns recons from documents that have bankTransactions
     */
    public function getBankReconsAttribute()
    {
        if (!$this->journable || !method_exists($this->journable, 'bankTransactions')) {
            return collect();
        }

        // Get all bank transactions for this document
        $transactions = $this->journable->bankTransactions()->get();

        // Extract unique bank recons from transactions
        return $transactions
            ->filter(fn($transaction) => $transaction->bankRecon)
            ->pluck('bankRecon')
            ->unique('id');
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject');
    }

    public function hasFormFile()
    {
        return $this->attachments()->whereType('ff')->exists();
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function getTableName()
    {
        return $this->category.'_'.$this->getTable();
    }

    public function getReviewers()
    {
        $latestReviews = $this->reviews()
            ->select('id','reviewer_id','decision','reviewed_at')
            ->orderBy('reviewed_at', 'desc')
            ->whereIn('decision', ['approved', 'needs_revision'])
            ->get()
            ->groupBy('reviewer_id')
            ->map->first(); // each reviewer → latest review

        return $latestReviews;
    }

    public function allReviewersApproved(): bool
    {
        // 1. Get all reviews grouped by reviewer
        $latestReviews = $this->getReviewers();

        // If no reviewers exist, return false
        if ($latestReviews->count() === 0) {
            return false;
        }

        // All latest decisions must be "approved"
        return $latestReviews->every(function ($review) {
            return $review->decision === 'approved';
        });
    }


    /**
     * Custom Events
     */
    protected $observables = [
        'mirrorSourceDocCategory',
    ];

    public function mirrorSourceDocCategory()
    {
        $this->fireModelEvent('mirrorSourceDocCategory');
    }


    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::beginTransaction();

            try {
                $model->code = generateModelCode(
                    model: $model,
                    prefix: 'JE',
                    hasSoftDelete: false,
                );
                DB::commit();
            } catch (\Throwable $exception) {
                DB::rollBack();
                report($exception);

                throw $exception;
            }
        });

        static::created(function ($model){
            $model->mirrorSourceDocCategory();
        });
    }



}
