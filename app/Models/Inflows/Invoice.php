<?php

namespace App\Models\Inflows;

use App\Concerns\ApprovableTrait;
use App\Concerns\AssigneeAndReviewTrait;
use App\Concerns\Core\HasPermissionTrait;
use App\Concerns\BranchCodeTrait;
use App\Concerns\JournalEntryTrait;
use App\Concerns\BankReconFilterable;
use App\Concerns\PdfDocumentSettingTrait;
use App\Concerns\StatusFlagTrait;
use App\Contracts\ReconTransactionDetails;
use App\Models\Address;
use App\Models\Approvable;
use App\Models\Customer;
use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Core\JournalEntry;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Models\User;
use App\Policies\ProgressBillingInvoicePolicy;
use App\Policies\SalesInvoicePolicy;
use App\Policies\ServiceInvoicePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Support\Facades\DB;

class Invoice extends Model implements ReconTransactionDetails
{
    use HasFactory, OrganizationTrait, Searchable, SoftDeletes, Sortable, StatusSortable;
    use JournalEntryTrait;
    use BankReconFilterable;
    use AssigneeAndReviewTrait;
    use ApprovableTrait;
    use StatusFlagTrait;
    use HasPermissionTrait;
    use BranchCodeTrait;
    use PdfDocumentSettingTrait;

    protected $fillable = [
        'organization_id', 'organization_branch_id', 'customer_id', 'sales_order_id', 'code', 'code_optional', 'inv_date', 'due_date', 'vatable',
        'exvat', 'vat', 'vatz', 'vatx', 'wth', 'subtotal', 'subtotal_sales', 'total', 'ewt',
        'partial_payment', 'ptd', 'balance', 'status', 'public_notes', 'private_notes', 'project_id',
        'attachment', 'uploaded_date', 'uuid', 'category',
        'address_id',
        'discount', 'special_discount', 'senior_citizen_amount', 'pwd_amount'
    ];

    protected $searchableFields = [
        'code', 'total', 'created_at', 'inv_date', 'due_date', 'project.name', 'customer.first_name',
        'customer.middle_name', 'customer.last_name', 'customer.company_name', 'collection_status', 'statusFlags.name',
    ];

    protected $sortable = [
        'organization_id', 'organization_branch_id', 'customer_id', 'sales_order_id', 'code', 'inv_date', 'due_date', 'vatable',
        'exvat', 'vat', 'vatz', 'vatx', 'wth', 'subtotal', 'subtotal_sales', 'total', 'ewt',
        'partial_payment', 'ptd', 'balance', 'status', 'public_notes', 'private_notes', 'project_id',
        'attachment', 'uploaded_date', 'uuid', 'created_at',
    ];

    protected $casts = [
        'inv_date' => 'date',
        'due_date' => 'datetime',
        'uploaded_date' => 'datetime',
    ];

    protected $appends = ['viewProject', 'viewCustomer'];


    public function getFirstDiscountAttribute()
    {
        return $this->discounts->first();
    }

    public function getViewProjectAttribute()
    {
        return $this->project?->name;
    }

    public function getViewCustomerAttribute()
    {
        return $this->customer?->entry;
    }

    public function getExVatValueAttribute()
    {
        return round($this->calculateVat('exvat'), 2);
    }

    public function getVatValueAttribute()
    {
        return round($this->calculateVat('vat'), 2);
    }

    public function getRouteLinkAttribute()
    {
        return match($this->category) {
            'sales' => route('portal.sales-invoices.show', encrypt($this->code)),
            'service' => route('portal.service-invoices.show', encrypt($this->code)),
            'progress-billing' => route('portal.progress-billing-invoices.show', encrypt($this->code)),
        };
    }

    public function getJournalDescriptionAttribute()
    {
        return $this->invoiceItems->first()?->description ?? '';
    }

    public function getJournalAmountColumnAttribute()
    {
        return 'total';
    }

    public function journalRequiredTaxFields(): array
    {
        
        $arrrayField = [
            'government_number',
            'supporting_document',
        ];

        // Add additional fields based on conditions
        // If document has ewt
        if ($this->tax_code_id || $this->ewt > 0 || $this->vat > 0 || $this->vatz > 0 || $this->vatx > 0) {
            $arrrayField = array_merge($arrrayField, [
                'tax_date',
                'ewt_quarter',
                'itr_quarter',
                'vat_quarter_filled'
            ]);
        }

        return $arrrayField;
    }

    public function getClassNameAttribute(): string
    {
        return match($this->category) {
            'sales' => 'Sales Invoice',
            'service' => 'Service Billing',
            'progress-billing' => 'Progress-Billing',
        };
    }

    public function getCategoryFolderAttribute(): string
    {
        return match($this->category) {
            'sales' => 'sales-invoices',
            'service' => 'service-invoices',
            'progress-billing' => 'progress-billing-invoices',
        };
    }

    public function getPurposeAttribute()
    {
        return $this->invoiceItems->first()?->description;
    }

    public function getDocumentTypeAttribute()
    {
        return match($this->category) {
            'sales' => 'sales-invoices',
            'service' => 'service-invoices',
            'progress-billing' => 'progress-billing-invoices',
        };
    }

    public function getStatusAfterReviewAttribute()
    {
        return "For Approval";
    }

    private function calculateVat($type)
    {
        $amount = $this->histories?->sum('amount');
        $vatRate = 12 / 112;
        $vat = $amount * $vatRate;

        return $type === 'exvat' ? $amount - $vat : $vat;
    }

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function bankTransactions()
    {
        return $this->morphToMany(BankTransaction::class, 'transactable')
                    ->withPivot('outstanding_amount', 'allocated_amount') // Add pivot columns
                    ->withTimestamps();
    }

    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable')
                    // ->withPivot('outstanding_amount', 'allocated_amount') // Add pivot columns
                    ->withTimestamps();
    }


    public function hasFormFile()
    {
        return $this->attachments()->whereType('ff')->exists();
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function hasEwtFile()
    {
        return $this->attachments()->where('remarks', 'LIKE', '%Tax certificate%')->exists();
    }

    public function userFacingStatus(): ?StatusFlag
    {
        $statusFlags = $this->statusFlags;
        $latestStatus = $statusFlags->sortByDesc('id')->first();

        // Keep the on-hand flag for reporting without advancing the UI before full collection.
        if (
            $latestStatus?->name === 'Tax certificate on-hand'
            && ! $statusFlags->contains('name', 'Fully collected')
        ) {
            return $statusFlags->where('name', 'Partially collected')->sortByDesc('id')->first()
                ?? $latestStatus;
        }

        return $latestStatus;
    }

    public function getEwtUuidAttribute()
    {
        return $this->attachments()->where('remarks', 'LIKE', '%Tax certificate%')->first()?->uuid;
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function signatories()
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function taxCode()
    {
        return $this->belongsTo(TaxCode::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function histories()
    {
        return $this->belongsToMany(CollectionHistory::class)->withPivot('amount');
    }

    public function emailHistories()
    {
        return $this->hasMany(EmailHistory::class);
    }

    public function overpayment()
    {
        return $this->hasOne(Overpayment::class);
    }

    public function term()
    {
        return $this->hasOne(ContractTerm::class);
    }

    public function discounts()
    {
        return $this->hasMany(Discount::class);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function debitNotes()
    {
        return $this->hasMany(DebitNote::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function attachmentFormFile()
    {
        return $this->morphOne(MediaFile::class, 'mediable')
            ->ofMany([
                'created_at' => 'max'
            ], function ($query) {
                $query->where('type', 'ff');
            });
    }

    public function attachmentEwtFile()
    {
        return $this->morphOne(MediaFile::class, 'mediable')
            ->ofMany([
                'created_at' => 'max'
            ], function ($query) {
                $query->where('type', 'sf');
                $query->where('remarks', 'LIKE', '%Tax certificate%');
            });
    }

    public function scopeCategoryWide($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeRangeWide($query, $start, $end)
    {
        return $query->whereBetween('created_at', [$start, $end]);
    }

    public function scopeWithValidStatus($query, $reportDate)
    {
        return $query->where(function ($query) use ($reportDate) {
            $query->whereHas('statusFlags', function ($q) {
                $q->whereIn('name', ['Sent to client', 'Partially collected', 'Fully collected'])
                    ->where('id', function ($q) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                    });
            })
            ->orWhereHas('statusFlags', function ($q) use ($reportDate) {
                $q->where('name', 'Tax certificate on-hand')
                    ->where('id', function ($q) use ($reportDate) {
                        $q->selectRaw('MAX(id)')
                            ->from('status_flags')
                            ->whereColumn('flaggable_id', 'invoices.id')
                            ->where('status_flags.created_at', '>=', $reportDate)
                            ->where('status_flags.flaggable_type', 'App\Models\Inflows\Invoice');
                    });
            });
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Custom Events
     */
    protected $observables = [
        'received',
        'approved',
        'approvedReview',
        'mirrorCategory',
    ];

    public function received()
    {
        $this->fireModelEvent('received');
    }

    public function approved()
    {
        $this->fireModelEvent('approved');
    }

    public function approvedReview()
    {
        $this->fireModelEvent('approvedReview');
    }

    public function mirrorCategory()
    {
        $this->fireModelEvent('mirrorCategory');
    }

    public function getTableName()
    {
        return $this->category.'_'.$this->getTable();
    }

    protected function getPolicyFor($ability)
    {
        return match ($this->category) {
            'sales' => SalesInvoicePolicy::class,
            'service' => ServiceInvoicePolicy::class,
            'progress-billing' => ProgressBillingInvoicePolicy::class,
            // default => InvoicePolicy::class,
        };
    }

    /**
     * RECON TRANSACTION INTERFACE CLASSES START
     */
    public function getCode() {
        return $this->code;
    }

    public function getAmount() {
        $amount = $this->total;
        if ($this->tax_code_id || $this->ewt > 0) {
            $amount = $this->total_lewt;
        }
        return floatval($amount);
    }

    public function getWithholdingAtcLabelAttribute(): string
    {
        $atcEntries = $this->invoiceItems
            ->loadMissing('taxCode')
            ->map(fn ($item) => $item->taxCode?->atc_entry)
            ->filter()
            ->unique()
            ->values();

        return $atcEntries->isNotEmpty()
            ? $atcEntries->join(', ')
            : ($this->taxCode?->atc_entry ?? '');
    }

    public function getDetails()
    {
        $categoryMap = [
            'sales' => 'sales-invoices',
            'service' => 'service-invoices',
            'progress-billing' => 'progress-billing-invoices',
        ];
        return [
            'url' => route(userSide().".{$categoryMap[$this->category]}.show", encrypt($this->code)),
            'project' => $this->project->name ?? 'N/A',
            'customer' => $this->customer->entry ?? 'N/A',
            // 'purpose' => $this->purpose ?? 'N/A',
        ];
    }

    public function getVouchers()
    {
        return [];
    }

    public function getAcknowledgementReceipts()
    {
        // Eager-load relationships to minimize queries
        $this->loadMissing('histories.acknowledgementReceipts.project');

        // Flatten all receipts from all histories
        $receipts = $this->histories
            ->flatMap(function ($history) {
                return $history->acknowledgementReceipts->map(function ($receipt) use ($history) {
                    return [
                        'id' => $receipt->id,
                        'code' => $receipt->code,
                        'amount' => (float) $receipt->pivot->amount, // individual pivot amount
                        'project' => $receipt->project->name ?? 'N/A',
                        'history_id' => $history->id,
                    ];
                });
            });

        if ($receipts->isEmpty()) {
            return [];
        }

        // Group by AR ID, sum their pivot amounts
        $grouped = $receipts->groupBy('id')->map(function ($group) {
            return [
                'code' => $group->first()['code'],
                'amount' => $group->sum('amount'),
                'details' => [
                    'project' => $group->first()['project'],
                ],
            ];
        });

        return $grouped->values(); // or ->toArray() if you prefer
    }


    public function getBankTransactions()
    {
        return $this->bankTransactions()
                ->select('bank_transactions.id', 'bank_transactions.balance', 'bank_account_id','deposit','withdrawal','date', 'desc', 'reference', 'remarks') // Adjust columns as needed
                ->with(['bankAccount' => function ($query) {
                    // $query->select('id'); // Specify columns for bankAccount here
                }])
                ->get()->toArray();
    }

    public function getOutstandingAmount() {
        return $this->bankTransactions->sum('pivot.outstanding_amount');
    }

    public function getAllocatedAmount() {
        return $this->bankTransactions->sum('pivot.allocated_amount');
    }
    /**
     * RECON TRANSACTION INTERFACE CLASSES END
     */

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $categoryMap = [
                    'sales' => 'SLI',
                    'service' => 'SB',
                    'progress-billing' => 'PBI',
                ];
                $model->code = generateModelCode(
                    $model,
                    $categoryMap[$model->category],
                    true,
                    'category',
                    $model->category
                );
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
        });

        static::deleted(function ($model) {
            foreach ($model->invoiceItems as $entry) {
                $entry->delete();
            }
            $model->handleDeleting();
        });

        static::forceDeleting(function ($model) {
            $model->handleForceDeleting();
            $model->attachments()->delete();

            foreach ($model->invoiceItems()->withTrashed()->get() as $entry) {
                $entry->forceDelete();
            }

            foreach ($model->debitNotes as $entry) {
                $entry->delete();
            }

            foreach ($model->signatories as $entry) {
                $entry->forceDelete();
            }

            foreach ($model->statusFlags as $entry) {
                $entry->delete();
            }
        });

        static::restoring(function ($model) {
            $model->handleRestoring();
        });
    }

    private function handleDeleting()
    {

        if ($this->sales_order_id !== null) {
            $order = $this->salesOrder;
            $status = new StatusFlag([
                'name' => 'Approved by client',
                'remarks' => 'Sales Order has been marked approved by client',
            ]);
            $order->statusFlags()->save($status);
            $this->sales_order_id = null;
            $this->save();

            tracelog($this, "unlinked to related order #$order->code");
            tracelog($order, "unlinked to related invoice #$this->code");
        }
    }

    private function handleForceDeleting()
    {

    }

    private function handleRestoring()
    {
        foreach ($this->invoiceItems()->withTrashed()->get() as $entry) {
            $entry->restore();
        }
    }
}
