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
use App\Models\Approvable;
use App\Models\Bank;
use App\Models\Banking\BankTransaction;
use App\Models\Core\Category;
use App\Models\Core\JournalEntry;
use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\StatusFlag;
use App\Models\TaxCode;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;
use stdClass;
use Illuminate\Support\Facades\DB;

class CheckVoucher extends Model implements ReconTransactionDetails
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusSortable;
    use JournalEntryTrait;
    use BankReconFilterable;
    use AssigneeAndReviewTrait;
    use ApprovableTrait;
    use StatusFlagTrait;
    use BranchCodeTrait;
    use HasPermissionTrait;
    use PdfDocumentSettingTrait;

    protected $fillable = [
        'payment_request_id',
        'organization_id',
        'organization_branch_id',
        'code',
        'code_optional',
        'date',
        'invoice_date',
        'payee_id',
        'bank_id',
        'check_num',
        'check_date',
        'receiver',
        'received_from',
        'total_amt',
        'ewt',
        'remarks',

        // VAT Breakdown
        'total_vat_inc',
        'total_vat_ex',
        'vat',
        'vatz',
        'vatable',
        'vatx',
        'non_vat',
        'total_lewt',

        // 'total_debit',
        // 'total_credit',
        'address_id',
        'prep',
        'certifier',
        'tax_code_id',
        'creator_id',
        'drafted_date',
        'submitted_date',
        'uploaded_date',
        'approved_date',
    ];

    public $sortable = [
        'payment_request_id',
        'organization_id',
        'code',
        'date',
        'payee_id',
        'bank_id',
        'check_num',
        'check_date',
        'receiver',
        'received_from',
        'total_amt',
        // 'total_debit',
        // 'total_credit',
        'prep',
        'certifier',
        'tax_code_id',
        'creator_id',
        'drafted_date',
        'submitted_date',
        'uploaded_date',
        'approved_date',
        'created_at',
    ];

    protected $searchableFields = [
        'code',
        'payee.first_name',
        'payee.middle_name',
        'payee.last_name',
        'payee.company_name',
        'total_amt',
        'receiver',
        'received_from',
    ];

    protected $table = 'check_vouchers';

    protected $casts = [
        'date' => 'date',
        'invoice_date' => 'date',
        'check_date' => 'date',
        'drafted_date' => 'datetime',
        'submitted_date' => 'datetime',
        'uploaded_date' => 'datetime',
        'approved_date' => 'datetime',
    ];


    public function getJournalDescriptionAttribute()
    {
        return $this->checkItems->first()?->name ?? '';
    }

    public function getJournalAmountColumnAttribute()
    {
        return 'total_amt';
    }

    public function getClassNameAttribute(): string
    {
        return 'Check Voucher';
    }

    public function getRouteLinkAttribute()
    {
        return route('portal.check-vouchers.show', encrypt($this->code));
    }

    public function journalRequiredTaxFields(): array
    {
        $arrayField = [
            'deductibility',
            'supporting_document',
            'vat_category',
            'expense_type',
            'receipt_date'
        ];

        // Add additional fields based on conditions
        // If document has ewt
        if ($this->tax_code_id || $this->ewt > 0 || $this->vat > 0 || $this->vatz > 0 || $this->vatx > 0) {
            $arrayField = array_merge($arrayField, [
                'tax_date',
                'ewt_quarter',
                'itr_quarter',
                'vat_quarter_filled'
            ]);
        }

        return $arrayField;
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
        return "check-vouchers";
    }

    public function getStatusAfterReviewAttribute()
    {
        return "submitted";
    }


    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function getVoucherEntryAttribute()
    {
        return $this->code.'<'.$this->payee?->entry.'>: '.monefy($this->total_amt);
    }

    public function getVoucherDetailAttribute()
    {
        return '<'.$this->payee?->entry.'>: '.monefy($this->total_amt);
    }

    public function getPurposeAttribute()
    {
        return $this->checkItems->first()?->name;
    }


    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function taxCode()
    {
        return $this->belongsTo(TaxCode::class);
    }

    public function signatories()
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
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

    public function paymentRequests()
    {
        return $this->belongsToMany(PaymentRequest::class)->withPivot('amount');
    }

    public function cashAdvances()
    {
        return $this->belongsToMany(
            CashAdvance::class,
            'check_voucher_payment_request',
            'check_voucher_id',
            'payment_request_id',
            'id',
            'payment_request_id'
        )->withPivot('amount');
    }

    public function projectCashAdvances()
    {
        return $this->belongsToMany(
            ProjectCashAdvance::class,
            'check_voucher_payment_request',
            'check_voucher_id',
            'payment_request_id',
            'id',
            'payment_request_id'
        )->withPivot('amount');
    }

    public function payee()
    {
        return $this->belongsTo(Vendor::class, 'payee_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function checkItems()
    {
        return $this->hasMany(CheckItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    protected $observables = [
        'approved',
        'approvedReview',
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

    public function mirrorCategory()
    {
        $this->fireModelEvent('mirrorCategory');
    }

    /**
     * RECON TRANSACTION INTERFACE CLASSES START
     */
    public function getCode() {
        return $this->code;
    }

    public function getAmount() {
        $amount = $this->total_amt - $this?->ewt;
        return floatval($amount);
    }

    public function getDetails() {
        return [
            'url' => route(userSide().".check-vouchers.show", encrypt($this->code)),
            // 'project' => $this->project->name ?? 'N/A',
            'vendor' => $this->payee->entry ?? 'N/A',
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

    public function hasExistingRelatedToPaymentRequest()
    {
        $pr = 0;
        if ($this->paymentRequest) {
            $pr = $this->paymentRequest->checkVoucher()->count();
        }

        return $pr > 0 ? true : false;
    }

    public static function boot()
    {
        parent::boot();

        static::deleted(function ($model) {
            foreach ($model->checkItems as $entry) {
                $entry->delete();
            }

            if ($model->paymentRequest) {
                $paymentRequest = $model->paymentRequest;
                $model->payment_request_id = null;
                $model->save();
                if($paymentRequest->currentStatus()->name == "Closed"){
                    $status = new StatusFlag([
                        'name' => 'Approved',
                    ]);
                    $paymentRequest->statusFlags()->save($status);
                }

                tracelog($paymentRequest, "unlinked to related check voucher #$model->code");
                tracelog($model, "unlinked to related Payment Request #$paymentRequest->code");
            }
        });

        static::forceDeleted(function ($model) {
            $model->attachments()->delete();

            foreach ($model->checkItems()->withTrashed()->get() as $entry) {
                $entry->forceDelete();
            }
        });

        static::restoring(function ($model) {
            foreach ($model->checkItems()->withTrashed()->get() as $entry) {
                $entry->restore();
            }
        });

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'CHV', true);
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
