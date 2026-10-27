<?php

namespace App\Models\Outflows;

use App\Concerns\ApprovableTrait;
use App\Concerns\AssigneeAndReviewTrait;
use App\Concerns\BranchCodeTrait;
use App\Concerns\Core\HasPermissionTrait;
use App\Concerns\JournalEntryTrait;
use App\Concerns\PaymentRequestRequirementsTrait;
use App\Concerns\PdfDocumentSettingTrait;
use App\Concerns\StatusFlagTrait;
use App\Models\Address;
use App\Models\Approvable;
use App\Models\Core\Category;
use App\Models\Core\JournalEntry;
use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\StatusFlag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;
use stdClass;
use Illuminate\Support\Facades\DB;

class ProjectCashAdvance extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusSortable;
    use JournalEntryTrait;
    use AssigneeAndReviewTrait;
    use ApprovableTrait;
    use StatusFlagTrait;
    use PaymentRequestRequirementsTrait;
    use BranchCodeTrait;
    use HasPermissionTrait;
    use PdfDocumentSettingTrait;

    protected $fillable = [
        'organization_id',
        'organization_branch_id',
        'payment_request_id',
        'budget_amt',
        'actual_amt',
        'purpose',
        'code',
        'code_optional',
        'project_id',
        'creator_id',
        'requestor',
        'request_date',
        'drafted_date',
        'submitted_date',
        'variance',
        'variance_value',
        'uploaded_date',
        'approved_date',
        'address_id',
    ];

    protected $searchableFields = [
        'code',
        'budget_amt',
        'actual_amt',
        'purpose',
        'project.name',
        'requestor',
        'purpose',
        'variance',
        'variance_value',
        'request_date',
    ];

    public $sortable = [
        'organization_id',
        'payment_request_id',
        'budget_amt',
        'actual_amt',
        'purpose',
        'code',
        'project_id',
        'creator_id',
        'requestor',
        'request_date',
        'drafted_date',
        'submitted_date',
        'variance',
        'variance_value',
        'uploaded_date',
        'approved_date',
        'uuid',
        'attachment',
        'created_at',
        'updated_at',
    ];

    protected $table = 'project_cash_advances';

    protected $casts = [
        // 'request_date' => 'date',
        'drafted_date' => 'datetime',
        'submitted_date' => 'datetime',
        'uploaded_date' => 'datetime',
        'approved_date' => 'datetime',
    ];


    public function getJournalDescriptionAttribute()
    {
        return $this->purpose;
    }

    public function getJournalAmountColumnAttribute()
    {
        return 'actual_amt';
    }

    public function getClassNameAttribute(): string
    {
        return 'Project Cash Advance';
    }

    public function getRouteLinkAttribute()
    {
        return route('portal.project-cash-advances.show', encrypt($this->code));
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

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function hasFormFile()
    {
        return $this->attachments()->whereType('ff')->exists();
    }

    public function getDocumentTypeAttribute()
    {
        return "project-cash-advances";
    }

    public function getStatusAfterReviewAttribute()
    {
        return "submitted";
    }

    public function getCashAdvanceEntryAttribute()
    {
        return $this->code.'<'.$this->requestor.'>: '.$this->purpose;
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function getLiquidatedDateAttribute()
    {
        return $this->statusFlags()
            ->where('name', 'liquidated')
            ->latest('id')
            ->value('date');
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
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

    public function liquidations()
    {
        return $this->hasMany(ProjectLiquidation::class);
    }

    public function projectBudgetItems()
    {
        return $this->hasMany(ProjectBudgetItem::class);
    }

    public function paymentRequest()
    {
        return $this->belongsTo(PaymentRequest::class);
    }

    public function cashVouchers()
    {
        return $this->paymentRequest->cashVouchers();
    }

    public function checkVouchers()
    {
        return $this->paymentRequest->checkVouchers();
    }

    public function pettyCashVouchers()
    {
        return $this->paymentRequest->pettyCashVouchers();
    }

    public function telexVouchers()
    {
        return $this->paymentRequest->telexVouchers();
    }

    public function disbursementVouchers()
    {
        return $this->paymentRequest->disbursementVouchers();
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function reimbursement()
    {
        return $this->hasOne(ProjectReimbursement::class);
    }

    public function cashReturn()
    {
        return $this->hasOne(ProjectCashReturn::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    protected $observables = [
        'approved',
        'approvedReview',
        'revertAdvanceStatus',
        'mirrorCategory',
    ];

    public function approved()
    {
        $this->fireModelEvent('approved');
    }

    public function approvedReview()
    {
        $this->fireModelEvent('approvedReview');
    }

    public function revertAdvanceStatus()
    {
        $this->fireModelEvent('revertAdvanceStatus');
    }

    public function mirrorCategory()
    {
        $this->fireModelEvent('mirrorCategory');
    }

    public function hasExistingRelatedToPaymentRequest()
    {
        $pr = 0;
        if ($this->paymentRequest) {
            $pr = $this->paymentRequest->projectCashAdvance()->count();
        }

        return $pr > 0 ? true : false;
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'PCA', true);
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
        });

        static::deleting(function ($model) {
            foreach ($model->liquidations as $entry) {
                $entry->delete();
            }

            if ($model->paymentRequest) {
                // $paymentRequest = $model->paymentRequest;
                // $model->payment_request_id = null;
                // $model->save();

                // tracelog($paymentRequest, "unlinked to related project cash advance #$model->code");
                // tracelog($model, "unlinked to related Payment Request #$paymentRequest->code");
            }
        });

        static::forceDeleted(function ($model) {
            $model->attachments()->delete();

            foreach ($model->liquidations()->withTrashed()->get() as $entry) {
                $entry->forceDelete();
            }
        });

        static::restoring(function ($model) {
            foreach ($model->liquidations()->withTrashed()->get() as $entry) {
                $entry->restore();
            }
        });
    }
}
