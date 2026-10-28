<?php

namespace App\Models\Inflows;

use App\Concerns\BranchCodeTrait;
use App\Concerns\Core\HasPermissionTrait;
use App\Concerns\JournalEntryTrait;
use App\Concerns\BankReconFilterable;
use App\Concerns\PdfDocumentSettingTrait;
use App\Concerns\StatusFlagTrait;
use App\Contracts\ReconTransactionDetails;
use App\Models\Address;
use App\Models\Customer;
use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Reports\ScenarioReport;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\StatusFlag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;
use stdClass;
use Illuminate\Support\Facades\DB;

class OtherInflow extends Model implements ReconTransactionDetails
{
    use HasFactory;
    use JournalEntryTrait;
    use BankReconFilterable;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusSortable;
    use StatusFlagTrait;
    use HasPermissionTrait;
    use BranchCodeTrait;
    use PdfDocumentSettingTrait;

    protected $fillable = [
        'organization_id',
        'organization_branch_id',
        'customer_id',
        'project_id',
        'creator_id',
        'other_inflow_period_id',
        'code',
        'code_optional',
        'description',
        'expected_date',
        'start_date',
        'end_date',
        'total_expected_amt',
        'frequency',
        'weekday',
        // 'status',
        'received_date',
        'notes',
        'address_id',
    ];

    protected $sortable = [
        'organization_id',
        'customer_id',
        'project_id',
        'creator_id',
        'other_inflow_period_id',
        'code',
        'description',
        'expected_date',
        'start_date',
        'end_date',
        'total_expected_amt',
        'frequency',
        // 'status',
        'received_date',
        'notes',
    ];

    protected $searchableFields = [
        'code',
        'project.name',
        // 'status',
        'description',
        'expected_date',
        'frequency',
        'total_expected_amt',
        'received_date',
    ];

    protected $table = 'other_inflows';

    //Custom Event observable
    protected $observables = [
        'uploaded',
        'submitted',
        'received',
        'setCompleted',
        'approvedChild',
        'revertStatus',
        'addToScenario',
    ];

    protected $appends = ['formattedExpDate', 'formattedRecDate', 'formattedReceivedDate'];

    public function getFormattedExpDateAttribute()
    {
        return date('Y-m-d', strtotime($this->expected_date));
    }

    public function getFormattedRngDateAttribute()
    {
        return date('m/d/Y', strtotime($this->start_date)).' - '.date('m/d/Y', strtotime($this->end_date));
    }

    public function getFormattedRecDateAttribute()
    {
        return date('Y-m-d', strtotime($this->received_date));
    }

    public function getFormattedReceivedDateAttribute($value)
    {
        return $this->received_date ? date('F, d Y', strtotime($this->received_date)) : null;
    }

    public function getJournalDescriptionAttribute()
    {
        return $this->description;
    }

    public function getJournalAmountColumnAttribute()
    {
        return 'total_expected_amt';
    }

    public function getTotalAttribute()
    {
        return $this->total_expected_amt;
    }

    public function getAmountAttribute()
    {
        return $this->total_expected_amt;
    }

    public function getDocumentTypeAttribute()
    {
        return "other-inflows";
    }

    public function journalRequiredTaxFields(): array
    {
        return [
            'government_number',
            'tax_date',
            'supporting_document',
            'vat_quarter_filled',
            'itr_quarter',
            'ewt_quarter'
        ];
    }

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function bankTransactions()
    {
        return $this->morphToMany(BankTransaction::class, 'transactable')
                    ->withPivot('outstanding_amount', 'allocated_amount')// Add pivot columns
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

    public function getRouteLinkAttribute()
    {
        return route('portal.other-inflows.show', encrypt($this->code));
    }

    public function items()
    {
        return $this->hasMany(OtherInflowItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function otherInflowPeriod()
    {
        return $this->belongsTo(OtherInflowPeriod::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    /**
     * Morph relationships
     */

    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable')
                    // ->withPivot('outstanding_amount', 'allocated_amount') // Add pivot columns
                    ->withTimestamps();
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

    public function attachmentFormFile()
    {
        return $this->morphOne(MediaFile::class, 'mediable')
            ->whereType('ff')
            ->latestOfMany();
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function signatories()
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
    }

    /**Start Custom Events here */
    public function uploaded()
    {
        $this->fireModelEvent('uploaded');
    }

    public function received()
    {
        $this->fireModelEvent('received');
    }

    public function submitted()
    {
        $this->fireModelEvent('submitted');
    }

    public function setCompleted()
    {
        $this->fireModelEvent('setCompleted');
    }

    public function approvedChild()
    {
        $this->fireModelEvent('approvedChild');
    }

    public function revertStatus()
    {
        $this->fireModelEvent('revertStatus');
    }

    public function addToScenario()
    {
        $this->fireModelEvent('addToScenario');
    }
    /**End Custom Events here */

    /**
     * RECON TRANSACTION INTERFACE CLASSES START
     */
    public function getCode() {
        return $this->code;
    }

    public function getAmount() {
        return floatval($this->total_expected_amt);
    }

    public function getDetails()
    {
        return [
            'url' => route(userSide().".other-inflows.show", encrypt($this->code)),
            'project' => $this->project->name ?? 'N/A',
            'customer' => $this->customer->entry ?? 'N/A',
            'description' => $this->description ?? 'N/A',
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
                $model->code = generateModelCode($model, 'OI', true);
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
            $model->addToScenario();
        });

        static::deleting(function ($model) {
            foreach ($model->items as $entry) {
                $entry->delete();
            }
        });
        static::forceDeleted(function ($model) {
            $model->attachments()->delete();
            $model->scenarios()->detach();
            foreach ($model->signatories as $entry) {
                $entry->forceDelete();
            }

            foreach ($model->items as $entry) {
                $entry->forceDelete();
            }
        });

        //observer for model after restoring will also restore the child related data
        static::restoring(function ($model) {
            foreach ($model->items()->withTrashed()->get() as $entry) {
                $entry->restore();
            }
        });
    }
}
