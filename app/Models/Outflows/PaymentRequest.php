<?php

namespace App\Models\Outflows;

use App\Concerns\ApprovableTrait;
use App\Concerns\AssigneeAndReviewTrait;
use App\Concerns\BranchCodeTrait;
use App\Concerns\Core\HasPermissionTrait;
use App\Concerns\JournalEntryTrait;
use App\Concerns\BankReconFilterable;
use App\Concerns\PdfDocumentSettingTrait;
use App\Concerns\StatusFlagTrait;
use App\Contracts\ReconTransactionDetails;
use App\Models\Address;
use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\TaxCode;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Support\Facades\DB;

/**
 * @property \App\Models\Outflows\CashVoucher|null $cashVoucher
 * @property \App\Models\Outflows\CheckVoucher|null $checkVoucher
 * @property \App\Models\Outflows\PettyCashVoucher|null $pettyCashVoucher
 * @property \App\Models\Outflows\TelexVoucher|null $telexVoucher
 * @property \App\Models\Outflows\Voucher|null $disbursementVoucher
 */
class PaymentRequest extends Model implements ReconTransactionDetails
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusSortable;
    use StatusFlagTrait;
    use JournalEntryTrait;
    use BankReconFilterable;
    use AssigneeAndReviewTrait;
    use ApprovableTrait;
    use HasPermissionTrait;
    use BranchCodeTrait;
    use PdfDocumentSettingTrait;

    protected $fillable = [
        'organization_id',
        'organization_branch_id',
        'code',
        'code_optional',
        'requestor',
        'type',
        'mop',
        'purpose',
        'req_payment_date',
        'payee_id',
        'total_amt',
        'project_id',
        'instructions',
        'status',
        'creator_id',
        'request_date',
        'ewt',
        'total_amt_lewt',
        'ewt_year',
        'ewt_quarter',
        'ewt_period_start',
        'ewt_period_end',
        'address_id'
    ];

    public $sortable = [
        'organization_id',
        'code',
        'requestor',
        'type',
        'mop',
        'purpose',
        'req_payment_date',
        'payee_id',
        'total_amt',
        'instructions',
        'status',
        'request_date',
        'created_at',
        'paymentBreakdown',
        'project',
    ];

    protected $searchableFields = [
        'code',
        'statusFlags.name',
        'requestor',
        'type',
        'mop',
        'purpose',
        'req_payment_date',
        'total_amt',
        'project.name',
        'payee.first_name',
        'payee.middle_name',
        'payee.last_name',
        'payee.company_name',
    ];

    protected $table = 'payment_requests';

    /**
     * Mode of payment to the voucher relationship that satisfies its PRF closing requirements.
     */
    public const CLOSING_REQUIREMENT_RELATIONS = [
        'cav' => 'cashVouchers',
        'chv' => 'checkVouchers',
        'pcv' => 'pettyCashVouchers',
        'txv' => 'telexVouchers',
        'wt' => 'disbursementVouchers',
    ];

    protected $casts = [
        'request_date' => 'datetime',
        'req_payment_date' => 'date',
        'ewt_period_start' => 'date',
        'ewt_period_end' => 'date'
    ];


    public function hasFormFile()
    {
        return $this->attachments()->whereType('ff')->exists();
    }

    public function hasVoucherFile()
    {
        $voucherFlag = false;
        if ($this->cashVoucher ||
            $this->checkVoucher ||
            $this->pettyCashVoucher ||
            $this->telexVoucher ||
            $this->disbursementVoucher ||
            $this->hasWtFile()) {
            $voucherFlag = true;
        }

        return $voucherFlag;
    }

    public function hasApprovedVoucherFile()
    {
        return
            $this->cashVouchers->isNotEmpty() && $this->cashVouchers->every(fn($cashVoucher) => $cashVoucher->latestStatus->name == 'approved') ||
            // $this->cashVoucher?->status === 'approved' ||
            $this->checkVouchers->isNotEmpty() && $this->checkVouchers->every(fn($checkVoucher) => $checkVoucher->latestStatus->name == 'approved') ||
            $this->pettyCashVouchers->isNotEmpty() && $this->pettyCashVouchers->every(fn($pettyCashVoucher) => $pettyCashVoucher->latestStatus->name == 'approved') ||
            $this->telexVouchers->isNotEmpty() && $this->telexVouchers->every(fn($telexVoucher) => $telexVoucher->latestStatus->name === 'approved') ||
            $this->disbursementVouchers->isNotEmpty() && $this->disbursementVouchers->every(fn($disbursementVoucher) => $disbursementVoucher->latestStatus->name === 'approved') ||
            // $this->disbursementVouchers->status === 'approved' ||
            $this->hasWtFile();
    }

    public function getStatusAttribute()
    {
        return $this->currentStatus()?->name;
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function getJournalDescriptionAttribute()
    {
        return $this->purpose;
    }

    public function getJournalAmountColumnAttribute()
    {
        return 'total_amt';
    }

    public function getClassNameAttribute(): string
    {
        return 'Payment Request';
    }

    public function journalRequiredTaxFields(): array
    {
        return [
            'vat_category',
            'deductibility',
            'tax_date',
            'supporting_document',
            'vat_quarter_filled',
            'itr_quarter',
            'ewt_quarter',
            'expense_type',
            'receipt_date'
        ];
    }

    public function hasWtFile()
    {
        return $this->attachments()->whereRemarks('wt_doc')->exists();
    }

    public function getWtFile()
    {
        return $this->attachments()->whereRemarks('wt_doc')->first();
    }


    public function getDocumentTypeAttribute()
    {
        return "payment-requests";
    }

    public function getStatusAfterReviewAttribute()
    {
        return "For Approval";
    }

    public function getWtUuidAttribute()
    {
        return $this->attachments()->whereRemarks('wt_doc')->first()?->uuid;
    }

    public function hasEWtFile()
    {
        return $this->attachments()->whereRemarks('ewt_doc')->exists();
    }

    public function getEwtFile()
    {
        return $this->attachments()->whereRemarks('ewt_doc')->first();
    }

    public function getEwtUuidAttribute()
    {
        return $this->attachments()->whereRemarks('ewt_doc')->first()?->uuid;
    }

    public function getRouteLinkAttribute()
    {
        return route('portal.payment-requests.show', encrypt($this->code));
    }


    public function payee()
    {
        return $this->belongsTo(Vendor::class, 'payee_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function paymentRequestItems()
    {
        return $this->hasMany(PaymentRequestItem::class);
    }

    public function paymentBreakdown()
    {
        return $this->hasOne(PaymentBreakdown::class);
    }

    public function taxCode()
    {
        return $this->belongsTo(TaxCode::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function cashAdvance()
    {
        return $this->hasOne(CashAdvance::class);
    }

    public function projectCashAdvance()
    {
        return $this->hasOne(ProjectCashAdvance::class);
    }

    public function cashVouchers()
    {
        return $this->belongsToMany(CashVoucher::class)->withPivot('amount');
    }

    public function checkVouchers()
    {
        return $this->belongsToMany(CheckVoucher::class)->withPivot('amount');
    }

    public function pettyCashVouchers()
    {
        return $this->belongsToMany(PettyCashVoucher::class)->withPivot('amount');
    }

    public function disbursementVouchers()
    {
        return $this->belongsToMany(Voucher::class)->withPivot('amount');
    }

    public function telexVouchers()
    {
        return $this->belongsToMany(TelexVoucher::class)->withPivot('amount');
    }

    public function budgetAllocations()
    {
        return $this->belongsToMany(BudgetAllocation::class)->withPivot('amount');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // MORPH RELATIONSHIPS START
    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable')
                    // ->withPivot('outstanding_amount', 'allocated_amount') // Add pivot columns
                    ->withTimestamps();
    }

    public function bankTransactions()
    {
        return $this->morphToMany(BankTransaction::class, 'transactable')
                    ->withPivot('outstanding_amount', 'allocated_amount') // Add pivot columns
                    ->withTimestamps();
    }

    public function signatories()
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }



     // MORPH RELATIONSHIPS END

    protected $observables = [
        'approved',
        'approvedReview',
        'revertStatus',
        'mirrorCategory'
    ];

    public function approved()
    {
        $this->fireModelEvent('approved');
    }
    public function approvedReview()
    {
        $this->fireModelEvent('approvedReview');
    }
    public function revertStatus()
    {
        $this->fireModelEvent('revertStatus');
    }

    public function mirrorCategory()
    {
        $this->fireModelEvent('mirrorCategory');
    }

    public function relatedManyToMany()
    {
        $relationships = [
            'budgetAllocations',
            // Add other child models here
        ];

        foreach ($relationships as $relationship) {

            $relationshipData = $this->$relationship;
            // dump($relationshipData);
            if ($relationshipData && $relationshipData->isNotEmpty()) {
                return $relationshipData;
            }
        }

        return collect([]);
    }

    public function scopeHasRelatedVoucher(Builder $query)
    {
        return $query->where(function ($q) {
            $q->whereHas('checkVouchers')
            ->orWhereHas('cashVouchers')
            ->orWhereHas('pettyCashVouchers')
            ->orWhereHas('telexVouchers')
            ->orWhereHas('disbursementVouchers');
        });
    }

    public function scopeDoesntHaveRelatedVoucher(Builder $query)
    {
        return $query->where(function ($q) {
            $q->whereDoesntHave('checkVouchers')
            ->whereDoesntHave('cashVouchers')
            ->whereDoesntHave('pettyCashVouchers')
            ->whereDoesntHave('telexVouchers')
            ->whereDoesntHave('disbursementVouchers');
        });
    }

    public function relatedVoucher()
    {
        $relationships = [
            'checkVouchers',
            'cashVouchers',
            'pettyCashVouchers',
            'telexVouchers',
            'disbursementVouchers'
            // Add other child models here
        ];

        foreach ($relationships as $relationship) {
            $relationshipData = $this->$relationship;  // This will trigger lazy loading if not eager-loaded

            if ($relationshipData && $relationshipData->isNotEmpty()) {
                return $relationshipData;
            }
        }

        return collect([]);
    }

    public function closingRequirementRelation(): ?string
    {
        return self::CLOSING_REQUIREMENT_RELATIONS[$this->mop] ?? null;
    }

    /**
     * A PRF's closing requirements are satisfied when the voucher for its mode of payment
     * exists and every related voucher's latest status is approved (the app treats an
     * approved voucher as closed).
     */
    public function hasSatisfiedClosingRequirements(): bool
    {
        $relation = $this->closingRequirementRelation();

        if (! $relation) {
            return false;
        }

        $vouchers = $this->{$relation};

        return $vouchers->isNotEmpty()
            && $vouchers->every(fn ($voucher) => $voucher->latestStatus?->name === 'approved');
    }

    public function scopeRequirementsSatisfied(Builder $query): Builder
    {
        return $query->where(function (Builder $query) {
            foreach (self::CLOSING_REQUIREMENT_RELATIONS as $mop => $relation) {
                $query->orWhere(function (Builder $query) use ($mop, $relation) {
                    $query->where('mop', $mop)
                        ->whereHas('latestStatus', fn (Builder $statusQuery) => $statusQuery->where('name', 'Closed'))
                        ->whereHas($relation)
                        ->whereDoesntHave($relation, function (Builder $voucherQuery) {
                            $voucherQuery->whereDoesntHave(
                                'latestStatus',
                                fn (Builder $statusQuery) => $statusQuery->where('name', 'approved')
                            );
                        });
                });
            }
        });
    }

    public function scopeRequirementsNotSatisfied(Builder $query): Builder
    {
        return $query->where(function (Builder $query) {
            foreach (self::CLOSING_REQUIREMENT_RELATIONS as $mop => $relation) {
                $query->orWhere(function (Builder $query) use ($mop, $relation) {
                    $query->where('mop', $mop)
                        ->where(function (Builder $query) use ($relation) {
                            $query->whereDoesntHave($relation)
                                ->orWhereHas($relation, function (Builder $voucherQuery) {
                                    $voucherQuery->whereDoesntHave(
                                        'latestStatus',
                                        fn (Builder $statusQuery) => $statusQuery->where('name', 'approved')
                                    );
                                });
                        })
                        ->orWhere(function (Builder $query) {
                            // PR is not Closed (Approved, Draft, etc.)
                            $query->whereDoesntHave('latestStatus', fn (Builder $statusQuery) => $statusQuery->where('name', 'Closed'));
                        });
                });
            }

            $query->orWhereNotIn('mop', array_keys(self::CLOSING_REQUIREMENT_RELATIONS));
        });
    }

    /**
     * RECON TRANSACTION INTERFACE CLASSES START
     */
    public function getCode() {
        return $this->code;
    }

    public function getAmount()
    {
        $vouchers = $this->relatedVoucher()
            ->filter(function ($voucher) {
                if ($voucher->latestStatus->name == 'uploaded') {
                    return true;
                }
                else if ($voucher->latestStatus->name == 'approved') {
                    return true;
                }
                else {
                    false;
                }
            })
            ;

        if ($vouchers->isEmpty()) {
            return 0;
        }

        $totalNetAmount = $vouchers->sum(function ($voucher) {
            // Get voucher total (fallback to 0 if not defined)
            $grossAmount = floatval($voucher->total_amt ?? 0);

            $ewtAmount = floatval($voucher->ewt ?? 0);

            $netAmount = $grossAmount - $ewtAmount;

            return $netAmount;
        });

        return round($totalNetAmount, 2);
        // return floatval($this->total_amt);
    }

    public function getDetails()
    {
        return [
            'url' => route(userSide().".payment-requests.show", encrypt($this->code)),
            'project' => $this->project->name ?? 'N/A',
            'vendor' => $this->payee->entry ?? 'N/A',
            'purpose' => $this->purpose ?? 'N/A',
        ];
    }

    public function getVouchers()
    {
        if ($this->relatedVoucher()->count() > 0){
            return $this->relatedVoucher()
                ->filter(function($voucher){
                    if ($voucher->latestStatus->name == 'uploaded') {
                        return true;
                    }
                    else if ($voucher->latestStatus->name == 'approved') {
                        return true;
                    }
                    else {
                        false;
                    }
                })
                ->map(function($voucher){
                    $amount = $voucher->total_amt - $voucher?->ewt;
                    // $allocated_amount = $voucher?->bankTransactions ? format2Dec($voucher?->bankTransactions->sum('pivot.allocated_amount')) : 0;
                    return [
                        'code' => $voucher->code,
                        'amount' => $amount,
                        'details' => [
                            // 'project' => $voucher->project->name ?? 'N/A',
                            'vendor' => $voucher->payee->entry ?? 'N/A',
                            // 'Allocated Amount' => $allocated_amount
                        ],
                    ];
                })
                ;
        }
        else {
            return [];
        }
    }

    public function getAcknowledgementReceipts()
    {
        return [];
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

        //observer for model after soft deleting will also delete the child related data
        static::deleting(function ($model) {
            foreach ($model->paymentRequestItems as $entry) {
                $entry->delete();
            }

            // BelongsToMany Relation only
            $relationships = [
                'checkVouchers',
                'cashVouchers',
                'pettyCashVouchers',
                'telexVouchers',
                'disbursementVouchers',
                // Add other child models here
            ];

            foreach ($relationships as $relationship) {
                if (method_exists($model, $relationship)) {
                    $relatedModels = $model->{$relationship};

                    if ($relatedModels) {
                        foreach($relatedModels as $voucher) {
                            if ($model->latestStatus->name == "Closed") {
                                $model->revertStatus();
                            }
                            $relation_singularize = singularize($relationship);
                            tracelog($model, "unlinked to related $relation_singularize #$voucher->code");
                            tracelog($voucher, "unlinked to related Payment Request #$model->code");
                        }
                    }
                }
            }
        });

        static::deleted(function ($model) {
            // HasOne Relationship only
            $relationships = [
                'cashAdvance',
                'projectCashAdvance',
            ];

            foreach ($relationships as $relationship) {
                if (method_exists($model, $relationship)) {
                    $relatedModel = $model->{$relationship};
                    if ($relatedModel) {
                        $relatedModel->payment_request_id = null;
                        $relatedModel->save();
                        if (method_exists($relatedModel, 'revertAdvanceStatus')) {
                            $relatedModel->revertAdvanceStatus();
                        }
                    }
                }
            }
        });

        static::forceDeleted(function ($model) {
            $model->attachments()->delete();
            //applicable for Has Many
            foreach ($model->paymentRequestItems()->withTrashed()->get() as $entry) {
                $entry->forceDelete();
            }
            $model->cashVouchers()->detach();
            $model->checkVouchers()->detach();
            $model->pettyCashVouchers()->detach();
            $model->telexVouchers()->detach();
            $model->disbursementVouchers()->detach();
            $model->budgetAllocations()->detach();
        });

        //observer for model after restoring will also restore the child related data
        static::restoring(function ($model) {
            foreach ($model->paymentRequestItems()->onlyTrashed()->get() as $entry) {
                $entry->restore();
            }

            $relationships = [
                'checkVoucher',
                'cashAdvance',
                'cashVoucher',
                'pettyCashVoucher',
                'projectCashAdvance',
                'telexVoucher',
                'disbursementVoucher',
                // Add other child models here
            ];

            foreach ($relationships as $relationship) {
                if (method_exists($model, $relationship)) {
                    $relatedModel = $model->{$relationship}()->onlyTrashed()->first();

                    if ($relatedModel) {
                        $relatedModel->restore();
                    }
                }
            }
        });

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'PR', true);
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
