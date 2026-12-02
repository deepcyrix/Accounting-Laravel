<?php

namespace App\Models\Outflows;

use App\Concerns\ApprovableTrait;
use App\Concerns\AssigneeAndReviewTrait;
use App\Concerns\BankReconFilterable;
use App\Concerns\BranchCodeTrait;
use App\Concerns\Core\HasPermissionTrait;
use App\Concerns\JournalEntryTrait;
use App\Concerns\PdfDocumentSettingTrait;
use App\Concerns\StatusFlagTrait;
use App\Contracts\ReconTransactionDetails;
use App\Models\Address;
use App\Models\Approvable;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Reports\ScenarioReport;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Kyslik\ColumnSortable\Sortable;

class BudgetAllocation extends Model implements ReconTransactionDetails
{
    use ApprovableTrait;
    use AssigneeAndReviewTrait;
    use BankReconFilterable;
    use BranchCodeTrait;
    use HasFactory;
    use HasPermissionTrait;
    use JournalEntryTrait;
    use OrganizationTrait;
    use PdfDocumentSettingTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusFlagTrait;
    use StatusSortable;

    protected $fillable = [
        'organization_id',
        'organization_branch_id',
        'creator_id',
        'project_id',
        'payee_id',
        'budget_allocation_period_id',
        'code',
        'code_optional',
        'requestor',
        'purpose',
        'request_date',
        'frequency',
        'weekday',
        'approx_date',
        'start_date',
        'end_date',
        'processed_date',
        'total_amt',
        'notes',
        'address_id',
    ];

    protected $searchableFields = [
        'code',
        'project.name',
        'requestor',
        'purpose',
        'frequency',
        'approx_date',
        'start_date',
        'end_date',
        'request_date',
        'total_amt',
    ];

    protected $sortable = [
        'organization_id',
        'creator_id',
        'project_id',
        'payee_id',
        'code',
        'requestor',
        'purpose',
        'request_date',
        'frequency',
        'approx_date',
        'start_date',
        'end_date',
        'processed_date',
        'total_amt',
        'notes',
    ];

    protected $observables = [
        'approved',
        'approvedReview',
        'revertStatus',
        'approvedChild',
        'setCompleted',
        'addToScenario',
    ];

    protected $casts = [
        'request_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'approx_date' => 'date',
    ];

    public function getJournalDescriptionAttribute()
    {
        return $this->purpose;
    }

    public function getJournalAmountColumnAttribute()
    {
        return 'total_amt';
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
            'receipt_date',
        ];
    }

    public function getDocumentTypeAttribute()
    {
        return 'budget-allocations';
    }

    public function getRouteLinkAttribute()
    {
        return route('portal.budget-allocations.show', encrypt($this->code));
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

    public function hasFormFile()
    {
        return $this->attachments()->whereType('ff')->exists();
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function budgetAllocationPeriod()
    {
        return $this->belongsTo(BudgetAllocationPeriod::class);
    }

    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable')
                    // ->withPivot('outstanding_amount', 'allocated_amount') // Add pivot columns
            ->withTimestamps();
    }

    public function signatories()
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
    }

    public function allocationItems()
    {
        return $this->hasMany(AllocationItem::class);
    }

    public function scenarios()
    {
        return $this->morphToMany(ScenarioReport::class, 'scenarable')
            ->withPivot(['included']);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function payee()
    {
        return $this->belongsTo(Vendor::class, 'payee_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function paymentRequests()
    {
        return $this->belongsToMany(PaymentRequest::class)->withPivot('amount');
    }

    public function approvers()
    {
        return $this->morphMany(Approvable::class, 'approvable');
    }

    /**
     * Custom Events
     */
    public function approved()
    {
        $this->fireModelEvent('approved');
    }

    public function approvedReview()
    {
        $this->fireModelEvent('approvedReview');
    }

    public function setCompleted()
    {
        $this->fireModelEvent('setCompleted');
    }

    public function approvedChild()
    {
        $this->fireModelEvent('approvedChild');
    }

    public function addToScenario()
    {
        $this->fireModelEvent('addToScenario');
    }

    public function revertStatus()
    {
        $this->fireModelEvent('revertStatus');
    }

    /**
     * RECON TRANSACTION INTERFACE CLASSES START
     */
    public function getCode()
    {
        return $this->code;
    }

    public function getAmount()
    {
        return floatval($this->total_amt);
    }

    public function getDetails()
    {
        return [
            'url' => route(userSide().'.budget-allocations.show', encrypt($this->code)),
            'project' => $this->project->name ?? 'N/A',
            'vendor' => $this->payee->entry ?? 'N/A',
            'purpose' => $this->purpose ?? 'N/A',
        ];
    }

    public function getVouchers()
    {
        return [];
    }

    public function getAcknowledgementReceipts()
    {
        return [];
    }

    public function getBankTransactions()
    {
        return $this->bankTransactions()
            ->select('bank_transactions.id', 'bank_transactions.balance', 'bank_account_id', 'deposit', 'withdrawal', 'date', 'desc', 'reference', 'remarks') // Adjust columns as needed
            ->with(['bankAccount' => function ($query) {
                // $query->select('id'); // Specify columns for bankAccount here
            }])
            ->get()->toArray();
    }

    public function getOutstandingAmount()
    {
        return $this->bankTransactions->sum('pivot.outstanding_amount');
    }

    public function getAllocatedAmount()
    {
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
                $model->code = generateModelCode($model, 'BA', true);
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
            $model->addToScenario();
        });

        // observer for model after soft deleting will also delete the child related data
        static::deleting(function ($model) {
            foreach ($model->allocationItems as $entry) {
                $entry->delete();
            }
        });

        static::forceDeleted(function ($model) {
            $model->scenarios()->detach();
            $model->attachments()->delete();

            foreach ($model->allocationItems()->withTrashed()->get() as $entry) {
                $entry->forceDelete();
            }
        });
        // observer for model after restoring will also restore the child related data
        static::restoring(function ($model) {
            foreach ($model->allocationItems()->withTrashed()->get() as $entry) {
                $entry->restore();
            }
        });
    }
}
